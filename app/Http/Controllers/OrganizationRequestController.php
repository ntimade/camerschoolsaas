<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationRequest;
use Illuminate\Http\Request;

class OrganizationRequestController extends Controller
{
    /**
     * Formulaire public : demande d'inscription d'un nouvel établissement (automate).
     */
    public function create()
    {
        return view('organization-requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'requested_code' => ['required', 'string', 'max:64', 'unique:organizations,code', 'unique:organization_requests,requested_code'],
            'contact_email' => ['required', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
            'subsystem' => ['required', 'in:francophone,anglophone'],
            'sector' => ['required', 'in:primaire,secondaire,les_deux'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        OrganizationRequest::create(array_merge($data, ['status' => OrganizationRequest::STATUS_PENDING]));

        return redirect()->route('organization-requests.success')
            ->with('status', 'Votre demande a bien été enregistrée. Le super administrateur l’examinera sous peu.');
    }

    public function success()
    {
        return view('organization-requests.success');
    }

    /**
     * Super admin : liste des demandes (en attente en premier).
     */
    public function index(Request $request)
    {
        $query = OrganizationRequest::with('reviewer')->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->get();

        return view('admin.organization-requests.index', compact('requests'));
    }

    public function approve(OrganizationRequest $organizationRequest)
    {
        if ($organizationRequest->status !== OrganizationRequest::STATUS_PENDING) {
            return redirect()->route('admin.organization-requests.index')->with('error', 'Cette demande a déjà été traitée.');
        }

        if (Organization::where('code', $organizationRequest->requested_code)->exists()) {
            return redirect()->route('admin.organization-requests.index')->with('error', 'Le code demandé est déjà utilisé.');
        }

        Organization::create([
            'name' => $organizationRequest->name,
            'code' => $organizationRequest->requested_code,
            'subsystem' => $organizationRequest->subsystem,
            'sector' => $organizationRequest->sector,
        ]);

        $organizationRequest->update([
            'status' => OrganizationRequest::STATUS_APPROVED,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return redirect()->route('admin.organization-requests.index')->with('status', 'Demande approuvée. L’établissement a été créé.');
    }

    public function reject(Request $request, OrganizationRequest $organizationRequest)
    {
        if ($organizationRequest->status !== OrganizationRequest::STATUS_PENDING) {
            return redirect()->route('admin.organization-requests.index')->with('error', 'Cette demande a déjà été traitée.');
        }

        $organizationRequest->update([
            'status' => OrganizationRequest::STATUS_REJECTED,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'review_notes' => $request->input('review_notes'),
        ]);

        return redirect()->route('admin.organization-requests.index')->with('status', 'Demande refusée.');
    }
}
