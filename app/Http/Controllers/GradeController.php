<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Sequence;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    protected function orgId(): int
    {
        return auth()->user()->organization_id;
    }

    /**
     * Page d'accueil : toutes les séquences (ouvertes + fermées) groupées par niveau.
     */
    public function index()
    {
        $orgId = $this->orgId();

        // Toutes les séquences qui ont été ouvertes au moins une fois (opened_at non null)
        // + les séquences actuellement ouvertes
        $sequences = Sequence::where('organization_id', $orgId)
            ->where(function ($q) {
                $q->where('is_open', true)
                  ->orWhereNotNull('opened_at');  // déjà ouverte au moins une fois
            })
            ->with(['sequenceSetting.educationLevel'])
            ->orderByDesc('opened_at')
            ->get();

        // Toutes les classes actives avec leur niveau
        $classrooms = Classroom::where('organization_id', $orgId)
            ->where('is_active', true)
            ->withCount('students')
            ->with('educationLevel')
            ->orderBy('name')
            ->get();

        return view('grades.index', compact('sequences', 'classrooms'));
    }

    /**
     * Saisie des notes d'une classe pour une séquence donnée.
     * Autorisée même si la séquence est fermée (correction possible).
     */
    public function saisie(Request $request, Sequence $sequence, Classroom $classroom)
    {
        $orgId = $this->orgId();

        if ($sequence->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        // La séquence doit avoir été ouverte au moins une fois
        if (!$sequence->is_open && !$sequence->opened_at) {
            return redirect()->route('grades.index')
                ->with('error', 'Cette séquence n\'a pas encore été ouverte.');
        }

        $sequence->load('sequenceSetting.educationLevel');

        // Matières actives du niveau de la classe (triées par sort_order)
        $subjects = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $classroom->education_level_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Élèves de la classe triés alphabétiquement
        $students = $classroom->students()
            ->where('organization_id', $orgId)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        // Notes existantes indexées [student_id][subject_id]
        $existingGrades = Grade::where('sequence_id', $sequence->id)
            ->where('classroom_id', $classroom->id)
            ->get()
            ->groupBy('student_id')
            ->map(fn($grp) => $grp->keyBy('subject_id'));

        // Calcul des moyennes par élève (pour affichage initial)
        $averages = [];
        foreach ($students as $student) {
            $averages[$student->id] = $this->calcAverage(
                $existingGrades->get($student->id, collect()),
                $subjects
            );
        }

        return view('grades.saisie', compact(
            'sequence', 'classroom', 'subjects', 'students', 'existingGrades', 'averages'
        ));
    }

    /**
     * Enregistre (upsert) toutes les notes.
     * Autorisé même si la séquence est fermée (correction).
     */
    public function store(Request $request, Sequence $sequence, Classroom $classroom)
    {
        $orgId = $this->orgId();

        if ($sequence->organization_id !== $orgId || $classroom->organization_id !== $orgId) {
            abort(403);
        }

        if (!$sequence->is_open && !$sequence->opened_at) {
            return back()->with('error', 'Cette séquence n\'a jamais été ouverte.');
        }

        $gradesInput = $request->input('grades', []);

        // Charger les matières valides du niveau une seule fois
        $validSubjectIds = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $classroom->education_level_id)
            ->where('is_active', true)
            ->pluck('id')
            ->flip(); // pour isset() rapide

        // Charger les IDs d'élèves valides de la classe
        $validStudentIds = $classroom->students()
            ->where('organization_id', $orgId)
            ->pluck('id')
            ->flip();

        foreach ($gradesInput as $studentId => $subjectGrades) {
            if (!isset($validStudentIds[$studentId])) continue;

            foreach ($subjectGrades as $subjectId => $data) {
                if (!isset($validSubjectIds[$subjectId])) continue;

                // Lire le type d'absence : 'justified', 'unjustified', ou null (présent)
                $absenceType = isset($data['absence_type']) && in_array($data['absence_type'], ['justified', 'unjustified'])
                    ? $data['absence_type']
                    : null;

                // Compatibilité ancien champ "absent" : true si AJ ou ANJ
                $absent = ($absenceType !== null);

                // Note :
                // - Absent justifié (AJ)  → note = null (exclu de la moyenne)
                // - Absent non justifié (ANJ) → note = 0 stockée, comptée comme 0
                // - Présent → note saisie ou null si vide
                if ($absenceType === 'justified') {
                    $rawNote = null;
                } elseif ($absenceType === 'unjustified') {
                    $rawNote = 0; // force 0
                } else {
                    $rawNote = isset($data['note']) && $data['note'] !== '' ? (float) $data['note'] : null;
                }

                $comment = isset($data['comment']) ? trim($data['comment']) : null;

                Grade::updateOrCreate(
                    [
                        'sequence_id' => $sequence->id,
                        'student_id'  => $studentId,
                        'subject_id'  => $subjectId,
                    ],
                    [
                        'organization_id' => $orgId,
                        'classroom_id'    => $classroom->id,
                        'note'            => $rawNote,
                        'absent'          => $absent,
                        'absence_type'    => $absenceType,
                        'comment'         => $comment ?: null,
                        'entered_by'      => auth()->id(),
                    ]
                );
            }
        }

        return back()->with('status', 'Notes enregistrées avec succès !');
    }

    /**
     * Récapitulatif d'une séquence par classe.
     */
    public function recapSequence(Sequence $sequence)
    {
        $orgId = $this->orgId();
        if ($sequence->organization_id !== $orgId) abort(403);

        $sequence->load('sequenceSetting.educationLevel');

        $levelId = $sequence->sequenceSetting->education_level_id;

        $classrooms = Classroom::where('organization_id', $orgId)
            ->where('education_level_id', $levelId)
            ->where('is_active', true)
            ->withCount('students')
            ->get();

        $subjectsCount = Subject::where('organization_id', $orgId)
            ->where('education_level_id', $levelId)
            ->where('is_active', true)
            ->count();

        $stats = [];
        foreach ($classrooms as $cls) {
            $nb        = $cls->students_count;
            $filled    = Grade::where('sequence_id', $sequence->id)
                             ->where('classroom_id', $cls->id)
                             ->count();
            $expected  = $nb * $subjectsCount;
            $stats[$cls->id] = [
                'classroom'     => $cls,
                'nb_students'   => $nb,
                'nb_subjects'   => $subjectsCount,
                'grades_filled' => $filled,
                'expected'      => $expected,
                'pct'           => $expected > 0 ? min(100, round($filled / $expected * 100)) : 0,
            ];
        }

        return view('grades.recap', compact('sequence', 'classrooms', 'stats'));
    }

    /**
     * Calcule la moyenne pondérée /20 d'un élève pour une collection de notes + matières.
     *
     * Règles :
     *  - Absent justifié (AJ)        → matière EXCLUE de la moyenne (ni numérateur ni dénominateur)
     *  - Absent non justifié (ANJ)   → note = 0, coef compté dans le dénominateur
     *  - Présent avec note           → Σ(note/note_max * 20 * coef) / Σ(coef)
     *  - Présent sans note           → exclu (non encore saisi)
     *
     * @param  \Illuminate\Support\Collection  $gradesRow   collection de Grade pour un élève
     * @param  \Illuminate\Support\Collection  $subjects    collection de Subject du niveau
     * @return array|null  ['avg'=>float, 'sum_coef'=>int, 'nb_noted'=>int] ou null si aucune note
     */
    public static function calcAverage($gradesRow, $subjects): ?array
    {
        $sumPond = 0;
        $sumCoef = 0;
        $nbNoted = 0;

        foreach ($subjects as $subject) {
            $grade = $gradesRow->get($subject->id);
            if (!$grade) continue;

            $max  = $subject->note_max > 0 ? $subject->note_max : 20;
            $coef = $subject->coefficient > 0 ? $subject->coefficient : 1;

            // Absent justifié → on ignore complètement
            if ($grade->absence_type === 'justified' || ($grade->absent && $grade->absence_type === null && $grade->note === null)) {
                continue;
            }

            // Absent non justifié → 0
            if ($grade->absence_type === 'unjustified') {
                $sumPond += 0 * $coef; // 0 * coef = 0
                $sumCoef += $coef;
                $nbNoted++;
                continue;
            }

            // Présent : note saisie ?
            if ($grade->note === null) continue;

            $sur20    = ($grade->note / $max) * 20;
            $sumPond += $sur20 * $coef;
            $sumCoef += $coef;
            $nbNoted++;
        }

        if ($sumCoef === 0) return null;

        return [
            'avg'       => round($sumPond / $sumCoef, 2),
            'sum_coef'  => $sumCoef,
            'nb_noted'  => $nbNoted,
            'total_sub' => $subjects->count(),
        ];
    }
}
