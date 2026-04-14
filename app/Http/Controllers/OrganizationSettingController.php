<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrganizationSettingController extends Controller
{
    protected function org(): Organization
    {
        return Organization::findOrFail(auth()->user()->organization_id);
    }

    public function edit()
    {
        $org = $this->org();
        return view('organization.settings', compact('org'));
    }

    public function update(Request $request)
    {
        $org = $this->org();

        $data = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'logo'                    => ['nullable', 'image', 'max:2048'],
            'school_year_start_month' => ['required', 'integer', 'min:1', 'max:12'],
            'school_year_end_month'   => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo
            if ($org->logo) {
                Storage::disk('public')->delete($org->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        } else {
            unset($data['logo']);
        }

        $org->update($data);

        return back()->with('status', 'Paramètres mis à jour avec succès.');
    }

    public function destroyLogo()
    {
        $org = $this->org();
        if ($org->logo) {
            Storage::disk('public')->delete($org->logo);
            $org->update(['logo' => null]);
        }
        return back()->with('status', 'Logo supprimé.');
    }
}
