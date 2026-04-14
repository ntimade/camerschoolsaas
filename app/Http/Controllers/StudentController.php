<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    protected function getOrganization()
    {
        return auth()->user()->organization;
    }

    public function index(Request $request)
    {
        $organization = $this->getOrganization();
        $query = $organization->students()->with('classroom');

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }

        $students  = $query->orderBy('last_name')->orderBy('first_name')->get();
        $classrooms = $organization->classrooms()->orderBy('name')->get();

        return view('students.index', compact('organization', 'students', 'classrooms'));
    }

    public function create(Request $request)
    {
        $organization = $this->getOrganization();
        $classrooms   = $organization->classrooms()->where('is_active', true)->orderBy('name')->get();
        $preselectedClassroom = $request->get('classroom_id');

        return view('students.create', compact('organization', 'classrooms', 'preselectedClassroom'));
    }

    public function store(Request $request)
    {
        $organization = $this->getOrganization();

        $data = $request->validate([
            'first_name'    => ['required', 'string', 'max:255'],
            'last_name'     => ['required', 'string', 'max:255'],
            'student_code'  => ['nullable', 'string', 'max:64'],
            'date_of_birth' => ['nullable', 'date'],
            'gender'        => ['nullable', 'string', 'in:male,female,other'],
            'classroom_id'  => ['nullable', 'exists:classrooms,id'],
            'place_of_birth'=> ['nullable', 'string', 'max:255'],
            'photo'         => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        if (! empty($data['classroom_id'])) {
            $classroom = Classroom::find($data['classroom_id']);
            if ($classroom && $classroom->organization_id !== $organization->id) {
                abort(403);
            }
        } else {
            $data['classroom_id'] = null;
        }

        // Upload photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store("students/{$organization->id}", 'public');
        } else {
            unset($data['photo']);
        }

        $organization->students()->create($data);

        return redirect()->route('students.index')->with('status', 'Élève enregistré avec succès.');
    }

    public function show(Student $student)
    {
        $this->authorizeOrganization($student);
        $student->load('classroom.educationLevel', 'organization');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $this->authorizeOrganization($student);
        $organization = $this->getOrganization();
        $classrooms   = $organization->classrooms()->where('is_active', true)->orderBy('name')->get();

        return view('students.edit', compact('student', 'classrooms'));
    }

    public function update(Request $request, Student $student)
    {
        $this->authorizeOrganization($student);

        $data = $request->validate([
            'first_name'    => ['required', 'string', 'max:255'],
            'last_name'     => ['required', 'string', 'max:255'],
            'student_code'  => [
                'nullable', 'string', 'max:64',
                Rule::unique('students', 'student_code')
                    ->where('organization_id', $student->organization_id)
                    ->ignore($student->id),
            ],
            'date_of_birth' => ['nullable', 'date'],
            'gender'        => ['nullable', 'string', 'in:male,female,other'],
            'classroom_id'  => ['nullable', 'exists:classrooms,id'],
            'place_of_birth'=> ['nullable', 'string', 'max:255'],
            'photo'         => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'remove_photo'  => ['nullable', 'boolean'],
        ]);

        if (! empty($data['classroom_id'])) {
            $classroom = Classroom::find($data['classroom_id']);
            if (! $classroom || $classroom->organization_id !== $student->organization_id) {
                abort(403);
            }
        } else {
            $data['classroom_id'] = null;
        }

        // Supprimer la photo existante si demandé
        if ($request->boolean('remove_photo') && $student->photo) {
            Storage::disk('public')->delete($student->photo);
            $data['photo'] = null;
        } elseif ($request->hasFile('photo')) {
            // Supprimer l'ancienne avant d'uploader la nouvelle
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')
                ->store("students/{$student->organization_id}", 'public');
        } else {
            unset($data['photo']);
        }

        unset($data['remove_photo']);
        $student->update($data);

        return redirect()->route('students.index')->with('status', 'Élève mis à jour.');
    }

    public function destroy(Student $student)
    {
        $this->authorizeOrganization($student);

        // Supprimer la photo du disque
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();
        return redirect()->route('students.index')->with('status', 'Élève supprimé.');
    }

    /**
     * Déplace un élève d'une classe à une autre (transfert individuel).
     * PATCH /students/{student}/changer-classe
     */
    public function moveClassroom(Request $request, Student $student)
    {
        $this->authorizeOrganization($student);
        $organization = $this->getOrganization();

        $data = $request->validate([
            'new_classroom_id' => ['required', 'integer'],
        ]);

        $newClassroom = Classroom::where('id', $data['new_classroom_id'])
            ->where('organization_id', $organization->id)
            ->firstOrFail();

        $oldName = $student->classroom?->name ?? 'Sans classe';
        $student->update(['classroom_id' => $newClassroom->id]);

        return redirect()
            ->route('students.show', $student)
            ->with('status', "Élève transféré de « {$oldName} » vers « {$newClassroom->name} ».");
    }

    protected function authorizeOrganization(Student $student): void
    {
        if ($student->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }
}
