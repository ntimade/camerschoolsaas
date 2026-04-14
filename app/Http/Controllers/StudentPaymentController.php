<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\EducationLevel;
use App\Models\FeeSetting;
use App\Models\ExtraFeeType;
use App\Models\Organization;
use App\Models\PensionTranche;
use App\Models\Student;
use App\Models\StudentPayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StudentPaymentController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    protected function authorizeStudent(Student $student): void
    {
        if ($student->organization_id !== $this->orgId()) {
            abort(403);
        }
    }

    protected function authorizePayment(StudentPayment $payment): void
    {
        if ($payment->organization_id !== $this->orgId()) {
            abort(403);
        }
    }

    /**
     * Dashboard financier global.
     */
    public function dashboard(Request $request)
    {
        $orgId = $this->orgId();

        // Filtres
        $levelId   = $request->query('level_id');
        $classId   = $request->query('class_id');
        $statusFilter = $request->query('status'); // 'paid_all', 'late', 'partial', 'none'
        $year      = $request->query('year', $this->currentAcademicYear());

        // Niveaux et classes pour les filtres
        $levels = EducationLevel::where('organization_id', $orgId)->orderBy('sort_order')->get();
        $classrooms = Classroom::where('organization_id', $orgId)
            ->when($levelId, fn($q) => $q->where('education_level_id', $levelId))
            ->orderBy('name')
            ->get();

        // FeeSettings de l'année
        $feeSettings = FeeSetting::where('organization_id', $orgId)
            ->where('academic_year', $year)
            ->with('tranches', 'educationLevel')
            ->get()
            ->keyBy('education_level_id');

        // Totaux globaux attendus (basés sur le nb d'élèves par niveau)
        $totalInscriptionExpected = 0;
        $totalInscriptionPaid     = 0;
        $totalPensionExpected     = 0;
        $totalPensionPaid         = 0;

        // Élèves avec leurs données financières
        $studentsQuery = Student::where('organization_id', $orgId)
            ->with(['classroom.educationLevel', 'payments' => fn($q) => $q->whereHas('pensionTranche.feeSetting', fn($q2) => $q2->where('academic_year', $year))->orWhere(fn($q2) => $q2->where('payment_type', 'inscription'))])
            ->when($levelId, fn($q) => $q->whereHas('classroom', fn($q2) => $q2->where('education_level_id', $levelId)))
            ->when($classId, fn($q) => $q->where('classroom_id', $classId))
            ->orderBy('last_name')
            ->orderBy('first_name');

        $allStudents = $studentsQuery->get();

        // Calcul des stats financières par élève
        $studentsData = [];
        foreach ($allStudents as $student) {
            $levelId2 = $student->classroom?->education_level_id;
            $fee = $levelId2 ? ($feeSettings[$levelId2] ?? null) : null;

            $inscPaid    = $student->payments->where('payment_type', 'inscription')->sum('amount_paid');
            $inscExpected = $fee ? (float)$fee->inscription_fee : 0;
            $inscPaidBool = $inscPaid >= $inscExpected && $inscExpected > 0;

            $pensionPaid     = $student->payments->where('payment_type', 'pension')->sum('amount_paid');
            $pensionExpected = $fee ? (float)$fee->pension_total : 0;

            // Tranches en retard
            $lateCount = 0;
            if ($fee) {
                foreach ($fee->tranches as $tranche) {
                    if ($tranche->due_date && $tranche->due_date->isPast()) {
                        $trancheAmt = round($pensionExpected * $tranche->percentage / 100, 2);
                        $tranchePaid = $student->payments
                            ->where('payment_type', 'pension')
                            ->where('pension_tranche_id', $tranche->id)
                            ->sum('amount_paid');
                        if ($tranchePaid < $trancheAmt) {
                            $lateCount++;
                        }
                    }
                }
            }

            $totalInscriptionExpected += $inscExpected;
            $totalInscriptionPaid     += $inscPaid;
            $totalPensionExpected     += $pensionExpected;
            $totalPensionPaid         += $pensionPaid;

            $studentsData[] = [
                'student'          => $student,
                'fee'              => $fee,
                'insc_expected'    => $inscExpected,
                'insc_paid'        => $inscPaid,
                'insc_done'        => $inscPaidBool,
                'pension_expected' => $pensionExpected,
                'pension_paid'     => $pensionPaid,
                'pension_pct'      => $pensionExpected > 0 ? min(100, round($pensionPaid / $pensionExpected * 100)) : 0,
                'late_count'       => $lateCount,
            ];
        }

        // Filtrage par statut
        if ($statusFilter === 'paid_all') {
            $studentsData = array_filter($studentsData, fn($d) => $d['insc_done'] && $d['pension_paid'] >= $d['pension_expected'] && $d['pension_expected'] > 0);
        } elseif ($statusFilter === 'late') {
            $studentsData = array_filter($studentsData, fn($d) => $d['late_count'] > 0);
        } elseif ($statusFilter === 'partial') {
            $studentsData = array_filter($studentsData, fn($d) => $d['pension_paid'] > 0 && $d['pension_paid'] < $d['pension_expected']);
        } elseif ($statusFilter === 'none') {
            $studentsData = array_filter($studentsData, fn($d) => !$d['insc_done'] && $d['pension_paid'] == 0);
        }

        $globalRecoveryRate = ($totalInscriptionExpected + $totalPensionExpected) > 0
            ? round(($totalInscriptionPaid + $totalPensionPaid) / ($totalInscriptionExpected + $totalPensionExpected) * 100)
            : 0;

        $years = $this->academicYears();

        return view('payments.dashboard', compact(
            'studentsData', 'levels', 'classrooms', 'feeSettings',
            'totalInscriptionExpected', 'totalInscriptionPaid',
            'totalPensionExpected', 'totalPensionPaid',
            'globalRecoveryRate', 'year', 'years',
            'levelId', 'classId', 'statusFilter'
        ));
    }

    /**
     * Fiche financière d'un élève.
     */
    public function student(Student $student)
    {
        $this->authorizeStudent($student);
        $student->load('classroom.educationLevel', 'organization');

        $year = $this->currentAcademicYear();

        $fee = $student->classroom?->educationLevel
            ? FeeSetting::where('organization_id', $this->orgId())
                ->where('education_level_id', $student->classroom->education_level_id)
                ->where('academic_year', $year)
                ->with('tranches')
                ->first()
            : null;

        $payments = StudentPayment::where('student_id', $student->id)
            ->where('organization_id', $this->orgId())
            ->with('pensionTranche', 'extraFeeType')
            ->orderBy('payment_date', 'desc')
            ->get();

        $inscPaid = $payments->where('payment_type', 'inscription')->sum('amount_paid');

        // Données de progression par tranche
        $tranchesData = [];
        if ($fee) {
            foreach ($fee->tranches as $tranche) {
                $amtDue  = round($fee->pension_total * $tranche->percentage / 100, 2);
                $amtPaid = $payments->where('payment_type', 'pension')
                    ->where('pension_tranche_id', $tranche->id)
                    ->sum('amount_paid');
                $tranchesData[] = [
                    'tranche'   => $tranche,
                    'amt_due'   => $amtDue,
                    'amt_paid'  => $amtPaid,
                    'remaining' => max(0, $amtDue - $amtPaid),
                    'pct'       => $amtDue > 0 ? min(100, round($amtPaid / $amtDue * 100)) : 0,
                    'done'      => $amtPaid >= $amtDue,
                    'late'      => $tranche->due_date && $tranche->due_date->isPast() && $amtPaid < $amtDue,
                ];
            }
        }

        // Autres frais disponibles pour cet élève (par niveau ou globaux)
        $levelIdExt = $student->classroom?->education_level_id;
        $extraFeeTypes = ExtraFeeType::where('organization_id', $this->orgId())
            ->where('is_active', true)
            ->where(function ($q) use ($levelIdExt) {
                $q->whereNull('education_level_id')
                  ->orWhere('education_level_id', $levelIdExt);
            })
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();

        $org          = Organization::findOrFail($this->orgId());
        $schoolMonths = $org->schoolYearMonthsCount();

        $extraFeesData = [];
        foreach ($extraFeeTypes as $eft) {
            $paidAmt = (float)$payments->where('payment_type', 'extra')->where('extra_fee_type_id', $eft->id)->sum('amount_paid');
            $amtDue  = $eft->frequency === 'monthly' ? (float)$eft->amount * $schoolMonths : (float)$eft->amount;
            $extraFeesData[] = [
                'type'      => $eft,
                'amt_due'   => $amtDue,
                'amt_paid'  => $paidAmt,
                'remaining' => max(0, $amtDue - $paidAmt),
                'pct'       => $amtDue > 0 ? min(100, round($paidAmt / $amtDue * 100)) : 0,
                'done'      => $paidAmt >= $amtDue && $amtDue > 0,
            ];
        }

        return view('payments.student', compact('student', 'fee', 'payments', 'inscPaid', 'tranchesData', 'year', 'extraFeeTypes', 'extraFeesData', 'org', 'schoolMonths'));
    }

    /**
     * Enregistrer un paiement.
     */
    public function store(Request $request, Student $student)
    {
        $this->authorizeStudent($student);

        $data = $request->validate([
            'payment_type'       => ['required', 'in:inscription,pension,extra'],
            'pension_tranche_id' => ['nullable', 'integer', 'exists:pension_tranches,id'],
            'extra_fee_type_id'   => ['nullable', 'integer', 'exists:extra_fee_types,id'],
            'amount_paid'        => ['required', 'numeric', 'min:1'],
            'payment_date'       => ['required', 'date'],
            'reference'          => ['nullable', 'string', 'max:100'],
            'note'               => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['payment_type'] === 'pension' && empty($data['pension_tranche_id'])) {
            return back()->withErrors(['pension_tranche_id' => 'Sélectionnez une tranche de pension.']);
        }

        // Vérifier que la tranche appartient bien à l'organisation (via feeSetting)
        if (!empty($data['pension_tranche_id'])) {
            $tranche = PensionTranche::with('feeSetting')->findOrFail($data['pension_tranche_id']);
            if ($tranche->feeSetting->organization_id !== $this->orgId()) {
                abort(403);
            }
        }

        // Vérifier que l'extra fee type appartient bien à l'organisation
        if (!empty($data['extra_fee_type_id'])) {
            $eft = ExtraFeeType::findOrFail($data['extra_fee_type_id']);
            if ($eft->organization_id !== $this->orgId()) {
                abort(403);
            }
        }

        if ($data['payment_type'] === 'extra' && empty($data['extra_fee_type_id'])) {
            return back()->withErrors(['extra_fee_type_id' => 'Sélectionnez un type de frais.']);
        }

        StudentPayment::create([
            'organization_id'    => $this->orgId(),
            'student_id'         => $student->id,
            'payment_type'       => $data['payment_type'],
            'pension_tranche_id' => $data['payment_type'] === 'pension' ? ($data['pension_tranche_id'] ?? null) : null,
            'extra_fee_type_id'  => $data['payment_type'] === 'extra' ? ($data['extra_fee_type_id'] ?? null) : null,
            'amount_paid'        => $data['amount_paid'],
            'payment_date'       => $data['payment_date'],
            'reference'          => $data['reference'] ?? null,
            'note'               => $data['note'] ?? null,
            'recorded_by'        => auth()->id(),
        ]);

        return redirect()->route('payments.student', $student)
            ->with('status', 'Paiement enregistré avec succès.');
    }

    /**
     * Générer la facture/reçu PDF d'un élève.
     */
    public function invoicePdf(Student $student)
    {
        $this->authorizeStudent($student);
        $student->load('classroom.educationLevel', 'organization');

        $year = $this->currentAcademicYear();
        $org  = Organization::findOrFail($this->orgId());

        $fee = $student->classroom?->educationLevel
            ? FeeSetting::where('organization_id', $this->orgId())
                ->where('education_level_id', $student->classroom->education_level_id)
                ->where('academic_year', $year)
                ->with('tranches')
                ->first()
            : null;

        $payments = StudentPayment::where('student_id', $student->id)
            ->where('organization_id', $this->orgId())
            ->with('pensionTranche', 'extraFeeType')
            ->orderBy('payment_date', 'desc')
            ->get();

        $inscPaid = $payments->where('payment_type', 'inscription')->sum('amount_paid');

        // Tranches pension
        $tranchesData = [];
        if ($fee) {
            foreach ($fee->tranches as $tranche) {
                $amtDue  = round($fee->pension_total * $tranche->percentage / 100, 2);
                $amtPaid = $payments->where('payment_type', 'pension')
                    ->where('pension_tranche_id', $tranche->id)
                    ->sum('amount_paid');
                $tranchesData[] = [
                    'tranche'  => $tranche,
                    'amt_due'  => $amtDue,
                    'amt_paid' => $amtPaid,
                    'remaining'=> max(0, $amtDue - $amtPaid),
                    'done'     => $amtPaid >= $amtDue,
                ];
            }
        }

        // Autres frais
        $levelIdExt = $student->classroom?->education_level_id;
        $extraFeeTypes = ExtraFeeType::where('organization_id', $this->orgId())
            ->where('is_active', true)
            ->where(function ($q) use ($levelIdExt) {
                $q->whereNull('education_level_id')->orWhere('education_level_id', $levelIdExt);
            })
            ->orderBy('sort_order')->orderBy('label')
            ->get();

        $schoolMonths  = $org->schoolYearMonthsCount();
        $extraFeesData = [];
        foreach ($extraFeeTypes as $eft) {
            $amtDue  = $eft->frequency === 'monthly' ? (float)$eft->amount * $schoolMonths : (float)$eft->amount;
            $amtPaid = (float)$payments->where('payment_type', 'extra')->where('extra_fee_type_id', $eft->id)->sum('amount_paid');
            $extraFeesData[] = [
                'type'      => $eft,
                'amt_due'   => $amtDue,
                'amt_paid'  => $amtPaid,
                'remaining' => max(0, $amtDue - $amtPaid),
                'done'      => $amtPaid >= $amtDue && $amtDue > 0,
            ];
        }

        $totalExpected = ($fee ? (float)$fee->inscription_fee + (float)$fee->pension_total : 0)
                       + collect($extraFeesData)->sum('amt_due');
        $totalPaid     = (float)$inscPaid
                       + $payments->where('payment_type', 'pension')->sum('amount_paid')
                       + collect($extraFeesData)->sum('amt_paid');

        $pdf = Pdf::loadView('payments.invoice_pdf', compact(
            'student', 'org', 'fee', 'payments', 'inscPaid',
            'tranchesData', 'extraFeesData', 'year',
            'totalExpected', 'totalPaid', 'schoolMonths'
        ))
        ->setPaper('a4', 'portrait')
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('isRemoteEnabled', false)
        ->setOption('defaultFont', 'DejaVu Sans')
        ->setOption('dpi', 96)
        ->setOption('margin_top', 15)
        ->setOption('margin_right', 15)
        ->setOption('margin_bottom', 15)
        ->setOption('margin_left', 15);

        $filename = 'Facture_' . str_replace(' ', '_', $student->full_name) . '_' . $year . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Annuler un paiement.
     */
    public function destroy(StudentPayment $payment)
    {
        $this->authorizePayment($payment);
        $payment->delete();

        return back()->with('status', 'Paiement annulé.');
    }

    protected function currentAcademicYear(): string
    {
        $m = (int) date('n');
        $y = (int) date('Y');
        // Année scolaire commence en septembre
        return $m >= 9 ? $y . '-' . ($y + 1) : ($y - 1) . '-' . $y;
    }

    protected function academicYears(): array
    {
        $currentYear = (int) date('Y');
        $years = [];
        for ($i = -2; $i <= 1; $i++) {
            $y = $currentYear + $i;
            $years[] = $y . '-' . ($y + 1);
        }
        return array_reverse($years);
    }
}
