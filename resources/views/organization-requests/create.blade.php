@extends('layouts.app')

@section('content')
    <div class="card p-8 sm:p-10 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">Demande d'inscription d'un établissement</h1>
        <p class="text-slate-500 mb-8">Remplissez le formulaire. Votre demande sera examinée par l'administrateur.</p>

        <form method="POST" action="{{ route('organization-requests.store') }}" class="space-y-5">
            @csrf

            <div class="border-b border-slate-200 pb-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">1. Sous-système et secteur</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="subsystem">Sous-système <span class="text-red-500">*</span></label>
                        <select id="subsystem" name="subsystem" required class="input-field">
                            <option value="francophone" {{ old('subsystem', 'francophone') === 'francophone' ? 'selected' : '' }}>Francophone</option>
                            <option value="anglophone" {{ old('subsystem') === 'anglophone' ? 'selected' : '' }}>Anglophone</option>
                        </select>
                        <p class="mt-1.5 text-xs text-slate-500">Niveaux et programmes suivront ce sous-système (ex. SIL/CP ou Class 1-6).</p>
                        @error('subsystem')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="sector">Secteur <span class="text-red-500">*</span></label>
                        <select id="sector" name="sector" required class="input-field">
                            <option value="primaire" {{ old('sector') === 'primaire' ? 'selected' : '' }}>Primaire uniquement</option>
                            <option value="secondaire" {{ old('sector') === 'secondaire' ? 'selected' : '' }}>Secondaire uniquement</option>
                            <option value="les_deux" {{ old('sector', 'les_deux') === 'les_deux' ? 'selected' : '' }}>Primaire et secondaire</option>
                        </select>
                        @error('sector')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="border-b border-slate-200 pb-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">2. Identification de l'établissement</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="name">Nom de l'établissement <span class="text-red-500">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="input-field" placeholder="Nom de l'école">
                        @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="requested_code">Code d'établissement souhaité <span class="text-red-500">*</span></label>
                        <input id="requested_code" name="requested_code" type="text" value="{{ old('requested_code') }}" required placeholder="ex: ECOLE-001" class="input-field">
                        <p class="mt-1.5 text-xs text-slate-500">Ce code sera utilisé pour la connexion des utilisateurs. Doit être unique.</p>
                        @error('requested_code')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="border-b border-slate-200 pb-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">3. Contact</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="contact_email">Email <span class="text-red-500">*</span></label>
                        <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" required class="input-field">
                        @error('contact_email')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700" for="contact_phone">Téléphone</label>
                        <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone') }}" class="input-field">
                        @error('contact_phone')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-semibold text-slate-700" for="message">Message (optionnel)</label>
                    <textarea id="message" name="message" rows="3" class="input-field">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ url('/') }}" class="btn-secondary">Annuler</a>
                <button type="submit" class="btn-primary">Envoyer la demande</button>
            </div>
        </form>
    </div>
@endsection
