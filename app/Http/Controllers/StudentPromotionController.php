<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Sequence;
use App\Models\SequenceSetting;
use App\Models\Student;
use App\Models\StudentPromotion;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentPromotionController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    /**
     * Page principale : liste des paramétrages de séquences (= années scolaires)
     * pour choisir sur quelle année travailler les promotions.
     */
    public function index()
    {
        $orgId = $this->orgId();

        $settings = SequenceSetting::where('organization_id', $orgId)
            ->with(['educationLevel', 'sequences'])
            ->orderBy('academic_year', 'desc')
            ->get();

        return view('promotions.index', compact('settings'));
    }

    /**
     * Résultats annuels d'une classe pour un paramétrage donné.
     * Calcule : moyenne T1, T2, T3 et moyenne annuelle pour chaque élève.
     * Affiche le tableau avec les décisions (admis/redoublant/exclu).
     */
    public function classroomResults(SequenceSetting $setting, Classroom $classroom)
    {
        $orgId = $this->orgId();
        if ($setting->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        $setting->load(['educationLevel', 'sequences']);
        $classroom->load('educationLevel');

        $subjects = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $classroom->education_level_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $sequences = $setting->sequences->sortBy('sequence_number')->values();

        // Séparer les séquences par trimestre (explicit ou par paires)
        $seqsByTrim = $this->groupSequencesByTrimestre($sequences);

        $students = $classroom->students()
            ->where('organization_id', $orgId)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $rows = [];
        foreach ($students as $student) {
            $avgT1 = $this->calcAvgTrimestre($student, $seqsByTrim[1] ?? [], $subjects);
            $avgT2 = $this->calcAvgTrimestre($student, $seqsByTrim[2] ?? [], $subjects);
            $avgT3 = $this->calcAvgTrimestre($student, $seqsByTrim[3] ?? [], $subjects);

            $avgAnnual = $this->calcAnnualAvg($avgT1, $avgT2, $avgT3);

            // Récupérer ou créer la promotion
            $promotion = StudentPromotion::firstOrCreate(
                ['student_id' => $student->id, 'sequence_setting_id' => $setting->id],
                [
                    'organization_id' => $orgId,
                    'academic_year'   => $setting->academic_year,
                    'decision'        => 'pending',
                    'is_transferred'  => false,
                ]
            );

            // Mettre à jour les moyennes calculées
            $promotion->update([
                'avg_trim1'  => $avgT1,
                'avg_trim2'  => $avgT2,
                'avg_trim3'  => $avgT3,
                'avg_annual' => $avgAnnual,
            ]);

            $rows[] = [
                'student'   => $student,
                'promotion' => $promotion->fresh(),
                'avg_t1'    => $avgT1,
                'avg_t2'    => $avgT2,
                'avg_t3'    => $avgT3,
                'avg_annual'=> $avgAnnual,
                'mention'   => $avgAnnual !== null ? $this->getMention($avgAnnual) : null,
            ];
        }

        // Calculer le rang annuel (trier par moyenne annuelle)
        usort($rows, fn($a, $b) => ($b['avg_annual'] ?? -1) <=> ($a['avg_annual'] ?? -1));
        foreach ($rows as $i => &$row) {
            $row['rank'] = $i + 1;
        }
        unset($row);

        // Classrooms disponibles pour transfert (niveau supérieur)
        $nextLevelClassrooms = $this->getNextLevelClassrooms($classroom, $orgId);

        return view('promotions.classroom', compact(
            'setting', 'classroom', 'rows',
            'seqsByTrim', 'nextLevelClassrooms'
        ));
    }

    /**
     * Enregistre les décisions de promotion pour tous les élèves d'une classe.
     */
    public function saveDecisions(Request $request, SequenceSetting $setting, Classroom $classroom)
    {
        $orgId = $this->orgId();
        if ($setting->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        $data = $request->validate([
            'decisions'              => ['required', 'array'],
            'decisions.*.student_id' => ['required', 'integer'],
            'decisions.*.decision'   => ['required', 'in:admis,redoublant,exclus,pending'],
            'decisions.*.note'       => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($data['decisions'] as $dec) {
            $student = Student::where('id', $dec['student_id'])
                ->where('organization_id', $orgId)
                ->first();
            if (!$student) continue;

            StudentPromotion::where('student_id', $dec['student_id'])
                ->where('sequence_setting_id', $setting->id)
                ->update([
                    'decision' => $dec['decision'],
                    'note'     => $dec['note'] ?? null,
                ]);
        }

        return redirect()
            ->route('promotions.classroom', [$setting, $classroom])
            ->with('status', 'Décisions de promotion enregistrées.');
    }

    /**
     * Bouclage d'année (depuis index) : transfère tous les "admis" d'une classe → classe cible.
     */
    public function bulkTransfer(Request $request, SequenceSetting $setting, Classroom $classroom)
    {
        $orgId = $this->orgId();
        if ($setting->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        $data = $request->validate([
            'new_classroom_id' => ['required', 'integer'],
        ]);

        $newClassroom = Classroom::where('id', $data['new_classroom_id'])
            ->where('organization_id', $orgId)
            ->firstOrFail();

        $promotions = StudentPromotion::where('sequence_setting_id', $setting->id)
            ->where('decision', 'admis')
            ->where('is_transferred', false)
            ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))
            ->with('student')
            ->get();

        $count = 0;
        foreach ($promotions as $promo) {
            $promo->student->update(['classroom_id' => $newClassroom->id]);
            $promo->update([
                'is_transferred'   => true,
                'new_classroom_id' => $newClassroom->id,
            ]);
            $count++;
        }

        return redirect()
            ->route('promotions.index')
            ->with('status', "{$count} élève(s) de « {$classroom->name} » transféré(s) vers « {$newClassroom->name} ».");
    }

    /**
     * Transfère les élèves "admis" (depuis la page résultats de classe).
     */
    public function transferStudents(Request $request, SequenceSetting $setting, Classroom $classroom)
    {
        $orgId = $this->orgId();
        if ($setting->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        $data = $request->validate([
            'new_classroom_id' => ['required', 'integer'],
        ]);

        $newClassroom = Classroom::where('id', $data['new_classroom_id'])
            ->where('organization_id', $orgId)
            ->firstOrFail();

        $promotions = StudentPromotion::where('sequence_setting_id', $setting->id)
            ->where('decision', 'admis')
            ->where('is_transferred', false)
            ->whereHas('student', fn($q) => $q->where('classroom_id', $classroom->id))
            ->with('student')
            ->get();

        $count = 0;
        foreach ($promotions as $promo) {
            $promo->student->update(['classroom_id' => $newClassroom->id]);
            $promo->update([
                'is_transferred'   => true,
                'new_classroom_id' => $newClassroom->id,
            ]);
            $count++;
        }

        return redirect()
            ->route('promotions.classroom', [$setting, $classroom])
            ->with('status', "{$count} élève(s) transféré(s) vers « {$newClassroom->name} ».");
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Méthodes privées
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Groupe les séquences par trimestre.
     * Priorité au champ trimestre explicite, fallback par paires.
     */
    private function groupSequencesByTrimestre($sequences): array
    {
        $hasExplicit = $sequences->where('trimestre', '>', 0)->count() > 0;
        $result = [1 => [], 2 => [], 3 => []];

        if ($hasExplicit) {
            foreach ($sequences as $seq) {
                $t = (int) $seq->trimestre;
                if ($t >= 1 && $t <= 3) {
                    $result[$t][] = $seq;
                }
            }
        } else {
            // Fallback : paires
            $sorted = $sequences->sortBy('sequence_number')->values();
            for ($i = 0; $i < $sorted->count(); $i++) {
                $trimNum = (int) ceil(($i + 1) / 2);
                if ($trimNum >= 1 && $trimNum <= 3) {
                    $result[$trimNum][] = $sorted[$i];
                }
            }
        }

        return $result;
    }

    /**
     * Calcule la moyenne d'un élève sur un ensemble de séquences d'un trimestre.
     * Retourne null si aucune note.
     */
    private function calcAvgTrimestre(Student $student, array $seqs, $subjects): ?float
    {
        if (empty($seqs)) return null;

        $avgs = [];
        foreach ($seqs as $seq) {
            $gradesRow = Grade::where('sequence_id', $seq->id)
                ->where('student_id', $student->id)
                ->get()->keyBy('subject_id');
            $data = GradeController::calcAverage($gradesRow, $subjects);
            if ($data) {
                $avgs[] = $data['avg'];
            }
        }

        if (empty($avgs)) return null;

        return round(array_sum($avgs) / count($avgs), 2);
    }

    /**
     * Calcule la moyenne annuelle à partir des moyennes trimestrielles disponibles.
     */
    private function calcAnnualAvg(?float $t1, ?float $t2, ?float $t3): ?float
    {
        $values = array_filter([$t1, $t2, $t3], fn($v) => $v !== null);
        if (empty($values)) return null;
        return round(array_sum($values) / count($values), 2);
    }

    /**
     * Retourne la mention correspondant à une moyenne /20.
     */
    private function getMention(float $avg): string
    {
        if ($avg >= 18) return 'Excellent';
        if ($avg >= 16) return 'Très Bien';
        if ($avg >= 14) return 'Bien';
        if ($avg >= 12) return 'Assez Bien';
        if ($avg >= 10) return 'Passable';
        return 'Insuffisant';
    }

    /**
     * Retourne les classes du niveau supérieur pour le transfert.
     */
    private function getNextLevelClassrooms(Classroom $classroom, int $orgId): \Illuminate\Database\Eloquent\Collection
    {
        // Trouver le niveau supérieur (sort_order + 1)
        $currentLevel = $classroom->educationLevel;
        if (!$currentLevel) {
            return collect();
        }

        $nextLevel = \App\Models\EducationLevel::where('organization_id', $orgId)
            ->where('sort_order', '>', $currentLevel->sort_order)
            ->orderBy('sort_order')
            ->first();

        if (!$nextLevel) {
            // Si pas de niveau supérieur, proposer toutes les classes actives
            return Classroom::where('organization_id', $orgId)
                ->where('is_active', true)
                ->where('id', '!=', $classroom->id)
                ->orderBy('name')
                ->with('educationLevel')
                ->get();
        }

        return Classroom::where('organization_id', $orgId)
            ->where('education_level_id', $nextLevel->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->with('educationLevel')
            ->get();
    }
}
