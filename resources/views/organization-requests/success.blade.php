@extends('layouts.app')

@section('content')
    <div class="card p-10 max-w-lg mx-auto text-center">
        <div class="w-20 h-20 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-800 mb-2">Demande enregistrée</h1>
        <p class="text-slate-600 mb-8">
            @if(session('status'))
                {{ session('status') }}
            @else
                Votre demande d'inscription d'établissement a bien été reçue. Le super administrateur l'examinera et vous pourrez être contacté si besoin.
            @endif
        </p>
        <a href="{{ url('/') }}" class="btn-primary">Retour à l'accueil</a>
    </div>
@endsection
