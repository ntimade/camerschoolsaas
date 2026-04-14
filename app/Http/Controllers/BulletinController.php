<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Sequence;
use App\Models\SequenceSetting;
use App\Models\Student;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BulletinController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    /**
     * Page d'index : toutes les séquences ayant été ouvertes au moins une fois,
     * groupées par niveau, avec pour chaque classe un bouton PDF Classe.
     * + Section bulletins trimestriels.
     */
    public function index()
    {
        $orgId = $this->orgId();

        $sequences = Sequence::where('organization_id', $orgId)
            ->where(function ($q) {
                $q->where('is_open', true)->orWhereNotNull('opened_at');
            })
            ->with(['sequenceSetting.educationLevel'])
            ->orderByDesc('opened_at')
            ->get();

        $classrooms = Classroom::where('organization_id', $orgId)
            ->where('is_active', true)
            ->withCount('students')
            ->with('educationLevel')
            ->orderBy('name')
            ->get();

        // Regrouper les séquences par SequenceSetting pour détecter les trimestres disponibles
        // Un trimestre est défini par le champ 'trimestre' (1, 2 ou 3) sur chaque séquence.
        // Fallback : si aucune séquence n'a de trimestre assigné, on groupe par paires (ancien comportement).
        $settingsWithTrimestres = [];
        $bySettingId = $sequences->groupBy('sequence_setting_id');
        foreach ($bySettingId as $settingId => $seqs) {
            $sorted = $seqs->sortBy('sequence_number')->values();

            // Vérifier si les séquences ont des trimestres explicitement assignés
            $hasExplicitTrimestres = $sorted->where('trimestre', '>', 0)->count() > 0;

            $trimestres = [];
            if ($hasExplicitTrimestres) {
                // Grouper par trimestre explicite (champ trimestre)
                $byTrim = $sorted->where('trimestre', '>', 0)->groupBy('trimestre');
                foreach ($byTrim->sortKeys() as $trimNum => $trimSeqs) {
                    $trimSeqsSorted = $trimSeqs->sortBy('sequence_number')->values();
                    if ($trimSeqsSorted->count() >= 2) {
                        $trimestres[] = [
                            'num'   => (int) $trimNum,
                            'seq1'  => $trimSeqsSorted[0],
                            'seq2'  => $trimSeqsSorted[1],
                            'label' => 'Trimestre ' . $trimNum,
                        ];
                    }
                }
            } else {
                // Fallback : grouper par paires selon l'ordre (seq 1+2 = T1, seq 3+4 = T2...)
                for ($i = 0; $i < $sorted->count(); $i += 2) {
                    if (isset($sorted[$i]) && isset($sorted[$i + 1])) {
                        $trimestres[] = [
                            'num'   => $i / 2 + 1,
                            'seq1'  => $sorted[$i],
                            'seq2'  => $sorted[$i + 1],
                            'label' => 'Trimestre ' . ($i / 2 + 1),
                        ];
                    }
                }
            }

            if (count($trimestres) > 0) {
                $setting = $sorted->first()->sequenceSetting;
                $setting->load('educationLevel');
                $settingsWithTrimestres[] = [
                    'setting'    => $setting,
                    'trimestres' => $trimestres,
                ];
            }
        }

        return view('bulletins.index', compact('sequences', 'classrooms', 'settingsWithTrimestres'));
    }

    /**
     * Génère et télécharge le PDF du bulletin d'un élève pour une séquence.
     */
    public function pdfStudent(Sequence $sequence, Student $student)
    {
        $orgId = $this->orgId();
        $this->authorizeSequenceAndStudent($sequence, $student, $orgId);

        $data = $this->buildBulletinData($student, $sequence);

        $pdf = Pdf::loadView('bulletins.pdf_sequence', $data)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false)
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('dpi', 96)
            ->setOption('margin_top', 18)
            ->setOption('margin_right', 20)
            ->setOption('margin_bottom', 16)
            ->setOption('margin_left', 20);

        $filename = 'bulletin_' . $sequence->label . '_' . $student->last_name . '_' . $student->first_name . '.pdf';
        $filename = $this->sanitizeFilename($filename);

        return $pdf->download($filename);
    }

    /**
     * Génère un PDF multi-pages pour toute une classe (1 élève par page).
     */
    public function pdfClassroom(Sequence $sequence, Classroom $classroom)
    {
        $orgId = $this->orgId();
        if ($sequence->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        $sequence->load('sequenceSetting.educationLevel');
        $students = $classroom->students()
            ->where('organization_id', $orgId)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        // Construire les données pour tous les élèves
        $bulletins = [];
        foreach ($students as $student) {
            $bulletins[] = $this->buildBulletinData($student, $sequence);
        }

        $pdf = Pdf::loadView('bulletins.pdf_classroom', [
            'bulletins' => $bulletins,
            'sequence'  => $sequence,
            'classroom' => $classroom,
        ])->setPaper('a4', 'portrait')
          ->setOption('isHtml5ParserEnabled', true)
          ->setOption('isRemoteEnabled', false)
          ->setOption('defaultFont', 'DejaVu Sans')
          ->setOption('dpi', 96)
          ->setOption('margin_top', 18)
          ->setOption('margin_right', 20)
          ->setOption('margin_bottom', 16)
          ->setOption('margin_left', 20);

        $filename = 'bulletins_classe_' . $classroom->name . '_' . $sequence->label . '.pdf';
        $filename = $this->sanitizeFilename($filename);

        return $pdf->download($filename);
    }

    /**
     * Génère le PDF du bulletin trimestriel pour une classe entière.
     * $trimestre = 1, 2, 3... (numéro du trimestre)
     */
    public function pdfTrimestre(SequenceSetting $setting, int $trimestre, Classroom $classroom)
    {
        $orgId = $this->orgId();
        if ($setting->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        $setting->load('educationLevel');

        // Récupérer les séquences du trimestre via le champ trimestre explicite
        $allSequences = $setting->sequences()
            ->where('organization_id', $orgId)
            ->orderBy('sequence_number')
            ->get();

        // Tenter de trouver les séquences via le champ trimestre (affectation explicite)
        $trimSeqs = $allSequences->where('trimestre', $trimestre)->sortBy('sequence_number')->values();

        if ($trimSeqs->count() >= 2) {
            // Affectation explicite : utiliser les séquences du trimestre
            $seq1 = $trimSeqs[0];
            $seq2 = $trimSeqs[1];
        } else {
            // Fallback : comportement par position (seq 1+2 = T1, seq 3+4 = T2...)
            $idx1 = ($trimestre - 1) * 2;
            $idx2 = $idx1 + 1;
            $seq1 = $allSequences->get($idx1);
            $seq2 = $allSequences->get($idx2);
        }

        if (!$seq1 || !$seq2) {
            abort(404, 'Les séquences de ce trimestre sont introuvables.');
        }

        $students = $classroom->students()
            ->where('organization_id', $orgId)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $subjects = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $classroom->education_level_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $bulletins = [];
        foreach ($students as $student) {
            $bulletins[] = $this->buildTrimestreData($student, $seq1, $seq2, $subjects, $classroom);
        }

        $pdf = Pdf::loadView('bulletins.pdf_trimestre', [
            'bulletins'  => $bulletins,
            'seq1'       => $seq1,
            'seq2'       => $seq2,
            'setting'    => $setting,
            'classroom'  => $classroom,
            'trimestre'  => $trimestre,
            'subjects'   => $subjects,
        ])->setPaper('a4', 'portrait')
          ->setOption('isHtml5ParserEnabled', true)
          ->setOption('isRemoteEnabled', false)
          ->setOption('defaultFont', 'DejaVu Sans')
          ->setOption('dpi', 96)
          ->setOption('margin_top', 18)
          ->setOption('margin_right', 20)
          ->setOption('margin_bottom', 16)
          ->setOption('margin_left', 20);

        $filename = 'bulletin_trimestre_' . $trimestre . '_' . $classroom->name . '.pdf';
        $filename = $this->sanitizeFilename($filename);

        return $pdf->download($filename);
    }

    // ────────────────────────────────────────────────────────────────────────
    // Méthodes privées
    // ────────────────────────────────────────────────────────────────────────

    /**
     * Construit toutes les données nécessaires pour le bulletin séquence d'un élève.
     */
    private function buildBulletinData(Student $student, Sequence $sequence): array
    {
        $orgId = $this->orgId();

        $sequence->loadMissing('sequenceSetting.educationLevel');
        $student->loadMissing('classroom.educationLevel');

        $classroom = $student->classroom;

        $subjects = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $classroom->education_level_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $gradesRow = Grade::where('sequence_id', $sequence->id)
            ->where('student_id', $student->id)
            ->get()
            ->keyBy('subject_id');

        $avgData = GradeController::calcAverage($gradesRow, $subjects);
        $rankData = $this->calcRank($student, $sequence, $classroom);
        $mention  = $avgData ? $this->getMention($avgData['avg']) : null;

        $org = auth()->user()->organization;

        return [
            'student'   => $student,
            'sequence'  => $sequence,
            'classroom' => $classroom,
            'subjects'  => $subjects,
            'grades'    => $gradesRow,
            'avgData'   => $avgData,
            'rank'      => $rankData['rank'],
            'total'     => $rankData['total'],
            'mention'   => $mention,
            'org'       => $org,
        ];
    }

    /**
     * Construit les données pour le bulletin trimestriel d'un élève.
     */
    private function buildTrimestreData(
        Student $student,
        Sequence $seq1,
        Sequence $seq2,
        $subjects,
        Classroom $classroom
    ): array {
        $orgId = $this->orgId();

        $gradesSeq1 = Grade::where('sequence_id', $seq1->id)
            ->where('student_id', $student->id)
            ->get()->keyBy('subject_id');

        $gradesSeq2 = Grade::where('sequence_id', $seq2->id)
            ->where('student_id', $student->id)
            ->get()->keyBy('subject_id');

        $avgSeq1 = GradeController::calcAverage($gradesSeq1, $subjects);
        $avgSeq2 = GradeController::calcAverage($gradesSeq2, $subjects);

        // Moyenne trimestrielle = moyenne arithmétique des deux moyennes
        $avgTrim = null;
        if ($avgSeq1 && $avgSeq2) {
            $avgTrim = round(($avgSeq1['avg'] + $avgSeq2['avg']) / 2, 2);
        } elseif ($avgSeq1) {
            $avgTrim = $avgSeq1['avg'];
        } elseif ($avgSeq2) {
            $avgTrim = $avgSeq2['avg'];
        }

        $rankData = $this->calcRankTrimestre($student, $seq1, $seq2, $classroom, $subjects);
        $mention  = $avgTrim !== null ? $this->getMention($avgTrim) : null;
        $org      = auth()->user()->organization;

        return [
            'student'    => $student,
            'classroom'  => $classroom,
            'subjects'   => $subjects,
            'gradesSeq1' => $gradesSeq1,
            'gradesSeq2' => $gradesSeq2,
            'avgSeq1'    => $avgSeq1,
            'avgSeq2'    => $avgSeq2,
            'avgTrim'    => $avgTrim,
            'rank'       => $rankData['rank'],
            'total'      => $rankData['total'],
            'mention'    => $mention,
            'org'        => $org,
        ];
    }

    /**
     * Calcule le rang d'un élève dans sa classe pour une séquence donnée.
     * Retourne ['rank' => int, 'total' => int]
     */
    private function calcRank(Student $student, Sequence $sequence, Classroom $classroom): array
    {
        $orgId = $this->orgId();

        $students = $classroom->students()
            ->where('organization_id', $orgId)
            ->orderBy('last_name')
            ->get();

        $subjects = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $classroom->education_level_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Calculer la moyenne de chaque élève
        $avgs = [];
        foreach ($students as $s) {
            $gr = Grade::where('sequence_id', $sequence->id)
                ->where('student_id', $s->id)
                ->get()->keyBy('subject_id');
            $data = GradeController::calcAverage($gr, $subjects);
            $avgs[$s->id] = $data ? $data['avg'] : -1; // -1 si aucune note
        }

        // Trier desc pour déterminer le rang
        arsort($avgs);
        $rank  = 1;
        $total = count($avgs);
        foreach ($avgs as $sid => $avg) {
            if ($sid == $student->id) break;
            $rank++;
        }

        return ['rank' => $rank, 'total' => $total];
    }

    /**
     * Calcule le rang trimestriel d'un élève dans sa classe.
     */
    private function calcRankTrimestre(
        Student $student,
        Sequence $seq1,
        Sequence $seq2,
        Classroom $classroom,
        $subjects
    ): array {
        $orgId = $this->orgId();

        $students = $classroom->students()
            ->where('organization_id', $orgId)
            ->orderBy('last_name')
            ->get();

        $avgs = [];
        foreach ($students as $s) {
            $gr1 = Grade::where('sequence_id', $seq1->id)->where('student_id', $s->id)->get()->keyBy('subject_id');
            $gr2 = Grade::where('sequence_id', $seq2->id)->where('student_id', $s->id)->get()->keyBy('subject_id');
            $a1  = GradeController::calcAverage($gr1, $subjects);
            $a2  = GradeController::calcAverage($gr2, $subjects);
            if ($a1 && $a2) {
                $avgs[$s->id] = ($a1['avg'] + $a2['avg']) / 2;
            } elseif ($a1) {
                $avgs[$s->id] = $a1['avg'];
            } elseif ($a2) {
                $avgs[$s->id] = $a2['avg'];
            } else {
                $avgs[$s->id] = -1;
            }
        }

        arsort($avgs);
        $rank  = 1;
        $total = count($avgs);
        foreach ($avgs as $sid => $avg) {
            if ($sid == $student->id) break;
            $rank++;
        }

        return ['rank' => $rank, 'total' => $total];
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
     * Vérifie que la séquence et l'élève appartiennent à l'organisation.
     */
    private function authorizeSequenceAndStudent(Sequence $sequence, Student $student, int $orgId): void
    {
        if ($sequence->organization_id !== $orgId || $student->organization_id !== $orgId) {
            abort(403);
        }
    }

    /**
     * Nettoie un nom de fichier pour le téléchargement PDF.
     */
    private function sanitizeFilename(string $name): string
    {
        $name = iconv('UTF-8', 'ASCII//TRANSLIT', $name);
        $name = preg_replace('/[^a-zA-Z0-9_\-.]/', '_', $name);
        return preg_replace('/_+/', '_', $name);
    }
}
