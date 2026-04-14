@extends('layouts.app')
@section('title', 'Demandes d\'établissements')

@section('content')

{{-- Header --}}
<div class="flex items-center gap-4 mb-8">
    <div class="w-11 h-11 rounded-2xl flex items-center justify-center flex-shrink-0"
         style="background:linear-gradient(135deg,#f59e0b,#fbbf24);box-shadow:0 6px 16px rgba(245,158,11,.35);">
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
    </div>
    <div>
        <h1 class="text-xl font-extrabold text-slate-900" style="letter-spacing:-.02em;">Demandes d'établissements</h1>
        <p class="text-sm text-slate-500 mt-0.5">Valider ou refuser les demandes d'inscription à la plateforme</p>
    </div>
</div>

@if($requests->where('status','pending')->count() > 0)
<div class="rounded-2xl p-4 mb-6 flex gap-3" style="background:#fffbeb;border:1px solid #fde68a;">
    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);">
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    </div>
    <div>
        <p class="text-sm font-bold text-amber-800">{{ $requests->where('status','pending')->count() }} demande(s) en attente de traitement</p>
        <p class="text-xs text-amber-700 mt-0.5">Approuvez ou refusez chaque demande après vérification.</p>
    </div>
</div>
@endif

<div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e2e8f0;box-shadow:0 4px 24px rgba(0,0,0,.04);">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Établissement</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Code demandé</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Système / Secteur</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Contact</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Date</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                    <th class="px-5 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr class="hover:bg-slate-50/40 transition" style="border-top:1px solid #f1f5f9;">

                    {{-- Nom --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                                 style="background:{{ $req->status === 'pending' ? 'linear-gradient(135deg,#f59e0b,#fbbf24)' : ($req->status === 'approved' ? 'linear-gradient(135deg,#10b981,#34d399)' : 'linear-gradient(135deg,#ef4444,#f87171)') }};">
                                {{ strtoupper(substr($req->name,0,2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $req->name }}</p>
                                @if($req->review_notes)
                                <p class="text-xs text-slate-400 truncate max-w-xs">{{ $req->review_notes }}</p>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Code --}}
                    <td class="px-5 py-4">
                        <span class="font-mono text-xs px-2 py-1 rounded-lg text-slate-600" style="background:#f1f5f9;">{{ $req->requested_code }}</span>
                    </td>

                    {{-- Système / Secteur --}}
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ $req->subsystem === 'anglophone' ? 'bg-teal-100 text-teal-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ ucfirst($req->subsystem) }}
                        </span>
                        <span class="text-xs text-slate-500 ml-1.5">
                            {{ $req->sector === 'les_deux' ? 'Prim.+Sec.' : ucfirst($req->sector) }}
                        </span>
                    </td>

                    {{-- Contact --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-1 text-xs text-slate-600">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $req->contact_email }}
                        </div>
                        @if($req->contact_phone)
                        <div class="flex items-center gap-1 text-xs text-slate-400 mt-0.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $req->contact_phone }}
                        </div>
                        @endif
                    </td>

                    {{-- Date --}}
                    <td class="px-5 py-4 text-xs text-slate-500">
                        <div class="flex items-center gap-1">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $req->created_at->format('d/m/Y') }}
                        </div>
                        <div class="text-slate-400 mt-0.5">{{ $req->created_at->format('H:i') }}</div>
                    </td>

                    {{-- Statut --}}
                    <td class="px-5 py-4">
                        @if($req->status === 'pending')
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#fef3c7;color:#92400e;">
                            <svg class="w-2.5 h-2.5 animate-pulse" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                            En attente
                        </span>
                        @elseif($req->status === 'approved')
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#d1fae5;color:#065f46;">
                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                            Approuvée
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold" style="background:#fee2e2;color:#991b1b;">
                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                            Refusée
                        </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-4 text-right">
                        @if($req->isPending())
                        <div class="flex items-center justify-end gap-2">
                            <form action="{{ route('admin.organization-requests.approve', $req) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold text-emerald-700 transition"
                                        style="background:#d1fae5;border:1px solid #6ee7b7;"
                                        onmouseover="this.style.background='#a7f3d0'"
                                        onmouseout="this.style.background='#d1fae5'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Approuver
                                </button>
                            </form>

                            <button type="button"
                                    onclick="document.getElementById('reject-panel-{{ $req->id }}').classList.toggle('hidden')"
                                    class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold text-red-700 transition"
                                    style="background:#fee2e2;border:1px solid #fca5a5;"
                                    onmouseover="this.style.background='#fecaca'"
                                    onmouseout="this.style.background='#fee2e2'">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                Refuser
                            </button>
                        </div>

                        {{-- Panneau refus --}}
                        <div id="reject-panel-{{ $req->id }}" class="hidden mt-3 text-left">
                            <div class="rounded-xl p-3" style="background:#fef2f2;border:1px solid #fecaca;">
                                <form action="{{ route('admin.organization-requests.reject', $req) }}" method="POST">
                                    @csrf
                                    <label class="block text-xs font-bold text-red-800 mb-1.5">Motif du refus (optionnel)</label>
                                    <textarea name="review_notes" rows="2" placeholder="Ex : informations incomplètes..."
                                              class="w-full px-3 py-2 text-xs rounded-lg outline-none transition resize-none mb-2"
                                              style="background:#fff;border:1.5px solid #fca5a5;"
                                              onfocus="this.style.borderColor='#ef4444'"
                                              onblur="this.style.borderColor='#fca5a5'"></textarea>
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 w-full justify-center rounded-lg px-3 py-1.5 text-xs font-bold text-white"
                                            style="background:linear-gradient(135deg,#ef4444,#f87171);">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Confirmer le refus
                                    </button>
                                </form>
                            </div>
                        </div>

                        @else
                        @if($req->reviewed_at)
                        <span class="text-xs text-slate-400 flex items-center gap-1 justify-end">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Traité le {{ $req->reviewed_at->format('d/m/Y') }}
                        </span>
                        @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="w-14 h-14 rounded-2xl mx-auto mb-3 flex items-center justify-center" style="background:#f1f5f9;">
                            <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-600">Aucune demande reçue</p>
                        <p class="text-xs text-slate-400 mt-1">Les demandes d'inscription apparaîtront ici</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
