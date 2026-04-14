@extends('layouts.app')
@section('title', 'Utilisateurs — ' . $organization->name)

@section('content')

{{-- Breadcrumb --}}
<div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem;font-size:.8rem;flex-wrap:wrap;">
    <a href="{{ route('admin.dashboard') }}" style="color:#6366f1;text-decoration:none;font-weight:500;display:flex;align-items:center;gap:.35rem;"
       onmouseover="this.style.color='#4f46e5'" onmouseout="this.style.color='#6366f1'">
        <svg style="width:.9rem;height:.9rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('admin.organizations.index') }}" style="color:#6366f1;text-decoration:none;font-weight:500;"
       onmouseover="this.style.color='#4f46e5'" onmouseout="this.style.color='#6366f1'">Établissements</a>
    <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    <span style="color:#64748b;font-weight:600;">{{ $organization->name }}</span>
</div>

{{-- Page header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:3.5rem;height:3.5rem;border-radius:1rem;background:linear-gradient(135deg,#6366f1,#818cf8);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.125rem;font-weight:800;color:#fff;box-shadow:0 4px 14px rgba(99,102,241,.35);">
            {{ strtoupper(substr($organization->name,0,2)) }}
        </div>
        <div>
            <div style="display:flex;align-items:center;gap:.625rem;flex-wrap:wrap;">
                <h1 style="font-size:1.375rem;font-weight:800;color:#0f172a;margin:0;">{{ $organization->name }}</h1>
                @if($organization->is_blocked)
                    <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .75rem;background:#fee2e2;border-radius:999px;font-size:.75rem;font-weight:600;color:#dc2626;">
                        <span style="width:.45rem;height:.45rem;border-radius:50%;background:#ef4444;"></span>Bloqué
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.375rem;padding:.2rem .75rem;background:#dcfce7;border-radius:999px;font-size:.75rem;font-weight:600;color:#16a34a;">
                        <span style="width:.45rem;height:.45rem;border-radius:50%;background:#22c55e;"></span>Actif
                    </span>
                @endif
            </div>
            <div style="display:flex;align-items:center;gap:.5rem;margin-top:.35rem;flex-wrap:wrap;">
                <span style="font-family:monospace;font-size:.75rem;color:#6366f1;font-weight:600;background:#eef2ff;padding:.15rem .5rem;border-radius:.4rem;border:1px solid #e0e7ff;">{{ $organization->code }}</span>
                <span style="font-size:.75rem;color:#64748b;background:#f8fafc;padding:.15rem .5rem;border-radius:.4rem;border:1px solid #f1f5f9;">
                    {{ $organization->subsystem === 'anglophone' ? '🇬🇧 Anglophone' : '🇫🇷 Francophone' }}
                </span>
                <span style="font-size:.75rem;color:#64748b;background:#f8fafc;padding:.15rem .5rem;border-radius:.4rem;border:1px solid #f1f5f9;">
                    {{ $organization->sector === 'les_deux' ? '📚 Prim. + Sec.' : '📚 ' . ucfirst($organization->sector) }}
                </span>
            </div>
        </div>
    </div>

    <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;">
        <form action="{{ route('admin.organizations.toggle-block', $organization) }}" method="POST" style="display:inline;">
            @csrf @method('PATCH')
            @if($organization->is_blocked)
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#15803d;cursor:pointer;transition:all .15s;"
                    onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Débloquer
                </button>
            @else
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#fffbeb;border:1.5px solid #fde68a;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#92400e;cursor:pointer;transition:all .15s;"
                    onmouseover="this.style.background='#fef3c7'" onmouseout="this.style.background='#fffbeb'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Bloquer l'étab.
                </button>
            @endif
        </form>

        <a href="{{ route('admin.organizations.users.create', $organization) }}"
            style="display:inline-flex;align-items:center;gap:.5rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#6366f1,#818cf8);border-radius:.875rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(99,102,241,.35);transition:all .15s;"
            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(99,102,241,.45)'"
            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(99,102,241,.35)'">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Créer un utilisateur
        </a>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">
    @php
        $totalUsers = $users->count();
        $activeUsers = $users->where('is_blocked', false)->count();
        $blockedUsers = $users->where('is_blocked', true)->count();
    @endphp
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:1.25rem 1.5rem;">
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
            <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;">
                <svg style="width:1.1rem;height:1.1rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 6a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 .25rem;">Total</p>
        <p style="font-size:2rem;font-weight:800;color:#0f172a;margin:0;line-height:1;">{{ $totalUsers }}</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:.2rem 0 0;">utilisateur(s)</p>
    </div>
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:1.25rem 1.5rem;">
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
            <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#d1fae5,#a7f3d0);display:flex;align-items:center;justify-content:center;">
                <svg style="width:1.1rem;height:1.1rem;color:#059669;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 .25rem;">Actifs</p>
        <p style="font-size:2rem;font-weight:800;color:#059669;margin:0;line-height:1;">{{ $activeUsers }}</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:.2rem 0 0;">comptes actifs</p>
    </div>
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:1.25rem 1.5rem;">
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
            <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;">
                <svg style="width:1.1rem;height:1.1rem;color:#dc2626;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
        </div>
        <p style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 .25rem;">Bloqués</p>
        <p style="font-size:2rem;font-weight:800;color:#dc2626;margin:0;line-height:1;">{{ $blockedUsers }}</p>
        <p style="font-size:.75rem;color:#94a3b8;margin:.2rem 0 0;">comptes bloqués</p>
    </div>
</div>

{{-- Table utilisateurs --}}
<div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;margin-bottom:1.5rem;">
    @if($users->isEmpty())
        <div style="padding:4rem 2rem;display:flex;flex-direction:column;align-items:center;text-align:center;">
            <div style="width:4rem;height:4rem;border-radius:1.25rem;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;border:2px dashed #c7d2fe;">
                <svg style="width:1.75rem;height:1.75rem;color:#6366f1;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"/></svg>
            </div>
            <p style="font-size:.9375rem;font-weight:700;color:#1e293b;margin:0 0 .4rem;">Aucun utilisateur</p>
            <p style="font-size:.8125rem;color:#94a3b8;margin:0 0 1.5rem;max-width:20rem;">Créez le premier compte utilisateur pour cet établissement.</p>
            <a href="{{ route('admin.organizations.users.create', $organization) }}"
                style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.125rem;background:linear-gradient(135deg,#6366f1,#818cf8);border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(99,102,241,.3);">
                <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Créer le premier utilisateur
            </a>
        </div>
    @else
        {{-- Table header --}}
        <div style="display:grid;grid-template-columns:2fr 1.5fr 2fr 1fr 1fr 1.5fr;gap:0;padding:.75rem 1.5rem;background:#f8fafc;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Nom</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Login</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Email</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Rôle</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;">Statut</span>
            <span style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;text-align:right;">Actions</span>
        </div>
        @foreach($users as $user)
        @php
            $colors = ['#6366f1','#0ea5e9','#10b981','#f59e0b','#ec4899','#8b5cf6'];
            $uColor = $colors[crc32($user->name) % count($colors)];
        @endphp
        <div style="display:grid;grid-template-columns:2fr 1.5fr 2fr 1fr 1fr 1.5fr;gap:0;padding:.875rem 1.5rem;border-top:1px solid #f1f5f9;align-items:center;transition:background .15s;{{ $user->is_blocked ? 'opacity:.7;' : '' }}"
             onmouseover="this.style.background='rgba(99,102,241,.03)'" onmouseout="this.style.background='transparent'">

            {{-- Nom --}}
            <div style="display:flex;align-items:center;gap:.625rem;">
                <div style="width:2rem;height:2rem;border-radius:50%;background:{{ $uColor }};display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:#fff;flex-shrink:0;">
                    {{ strtoupper(substr($user->name,0,2)) }}
                </div>
                <span style="font-weight:700;color:#0f172a;font-size:.875rem;">{{ $user->name }}</span>
            </div>

            {{-- Login --}}
            <div>
                <span style="font-family:monospace;font-size:.8rem;color:#475569;background:#f8fafc;padding:.2rem .5rem;border-radius:.4rem;border:1px solid #f1f5f9;">{{ $user->login }}</span>
            </div>

            {{-- Email --}}
            <div style="font-size:.8125rem;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $user->email }}</div>

            {{-- Rôle --}}
            <div>
                @if($user->role === 'super_admin')
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#eef2ff;border-radius:999px;font-size:.7rem;font-weight:600;color:#4f46e5;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#6366f1;"></span>Super Admin
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#f1f5f9;border-radius:999px;font-size:.7rem;font-weight:600;color:#64748b;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#94a3b8;"></span>Utilisateur
                    </span>
                @endif
            </div>

            {{-- Statut --}}
            <div>
                @if($user->is_blocked)
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#fee2e2;border-radius:999px;font-size:.7rem;font-weight:600;color:#dc2626;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#ef4444;"></span>Bloqué
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .625rem;background:#dcfce7;border-radius:999px;font-size:.7rem;font-weight:600;color:#16a34a;">
                        <span style="width:.4rem;height:.4rem;border-radius:50%;background:#22c55e;"></span>Actif
                    </span>
                @endif
            </div>

            {{-- Actions --}}
            <div style="display:flex;justify-content:flex-end;">
                @if($user->role !== 'super_admin')
                    <form action="{{ route('admin.organizations.users.toggle-block', [$organization, $user]) }}" method="POST" style="display:inline;">
                        @csrf @method('PATCH')
                        @if($user->is_blocked)
                            <button type="submit"
                                style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#15803d;cursor:pointer;transition:all .15s;"
                                onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                Débloquer
                            </button>
                        @else
                            <button type="submit"
                                style="display:inline-flex;align-items:center;gap:.25rem;padding:.3rem .625rem;background:#fffbeb;border:1.5px solid #fde68a;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#92400e;cursor:pointer;transition:all .15s;"
                                onmouseover="this.style.background='#fef3c7'" onmouseout="this.style.background='#fffbeb'">
                                <svg style="width:.7rem;height:.7rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Bloquer
                            </button>
                        @endif
                    </form>
                @else
                    <span style="font-size:.75rem;color:#94a3b8;font-style:italic;">Protégé</span>
                @endif
            </div>
        </div>
        @endforeach

        <div style="padding:.75rem 1.5rem;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:.5rem;">
            <svg style="width:.875rem;height:.875rem;color:#94a3b8;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p style="font-size:.75rem;color:#94a3b8;margin:0;">{{ $users->count() }} utilisateur(s)</p>
        </div>
    @endif
</div>

{{-- Footer actions --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
    <a href="{{ route('admin.organizations.index') }}"
        style="display:inline-flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;padding:.5rem .875rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.75rem;transition:all .15s;"
        onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'"
        onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
        <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Retour aux établissements
    </a>
    <form action="{{ route('admin.organizations.destroy', $organization) }}" method="POST"
          onsubmit="return confirm('Supprimer définitivement « {{ addslashes($organization->name) }} » et TOUS ses utilisateurs ? Cette action est irréversible.');">
        @csrf @method('DELETE')
        <button type="submit"
            style="display:inline-flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#dc2626;text-decoration:none;padding:.5rem .875rem;background:#fff5f5;border:1.5px solid #fecaca;border-radius:.75rem;cursor:pointer;transition:all .15s;"
            onmouseover="this.style.background='#fee2e2';this.style.borderColor='#fca5a5'"
            onmouseout="this.style.background='#fff5f5';this.style.borderColor='#fecaca'">
            <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Supprimer l'établissement
        </button>
    </form>
</div>

@endsection
