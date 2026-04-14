<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'School SaaS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800;0,14..32,900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --sidebar-w: 258px; }
        *,*::before,*::after { box-sizing: border-box; margin: 0; padding: 0; }
        html,body { height:100%; font-family:'Inter',system-ui,sans-serif; }

        /* BG */
        .bg-app { background-color:#f0f2f8; background-image: radial-gradient(ellipse 700px 500px at 5% 5%, rgba(99,102,241,.07) 0%, transparent 65%), radial-gradient(ellipse 600px 400px at 90% 90%, rgba(124,58,237,.05) 0%, transparent 65%); }

        /* ── SIDEBAR ── */
        .sidebar { position:fixed; top:0; left:0; height:100vh; width:var(--sidebar-w); background:linear-gradient(175deg,#1a1647 0%,#16134a 40%,#1d1b5a 100%); display:flex; flex-direction:column; border-right:1px solid rgba(255,255,255,.06); z-index:100; box-shadow:4px 0 28px rgba(0,0,0,.2); transition:transform .25s cubic-bezier(.4,0,.2,1); }
        .sb-logo { padding:1.375rem 1.25rem 1.125rem; border-bottom:1px solid rgba(255,255,255,.06); display:flex; align-items:center; gap:.75rem; flex-shrink:0; }
        .sb-logo-icon { width:2.25rem; height:2.25rem; border-radius:.625rem; background:linear-gradient(135deg,#6366f1,#8b5cf6); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:.875rem; flex-shrink:0; box-shadow:0 4px 12px rgba(99,102,241,.4); }
        .sb-logo-name { font-size:.9375rem; font-weight:700; color:#fff; line-height:1.2; letter-spacing:-.01em; }
        .sb-logo-sub  { font-size:.59rem; color:#818cf8; text-transform:uppercase; letter-spacing:.1em; font-weight:600; }
        .sb-nav { flex:1; overflow-y:auto; padding:.5rem 0; scrollbar-width:none; }
        .sb-nav::-webkit-scrollbar { display:none; }
        .sb-section { padding:.875rem 1.25rem .2rem; font-size:.58rem; font-weight:700; color:#4f46e5; text-transform:uppercase; letter-spacing:.14em; }
        .nav-item { display:flex; align-items:center; gap:.625rem; margin:.08rem .7rem; padding:.585rem .875rem; border-radius:.5rem; font-size:.8rem; font-weight:500; color:#94a3b8; text-decoration:none; transition:all .14s; position:relative; cursor:pointer; border:none; background:none; width:calc(100% - 1.4rem); text-align:left; }
        .nav-item:hover { background:rgba(99,102,241,.12); color:#c7d2fe; }
        .nav-item.active { background:linear-gradient(90deg,rgba(99,102,241,.25),rgba(99,102,241,.07)); color:#fff; box-shadow:inset 3px 0 0 #6366f1; }
        .nav-item .ni { width:1rem; height:1rem; flex-shrink:0; opacity:.65; transition:opacity .14s; }
        .nav-item:hover .ni,.nav-item.active .ni { opacity:1; }
        .nav-badge { margin-left:auto; background:#ef4444; color:#fff; font-size:.6rem; font-weight:700; min-width:1.2rem; height:1.2rem; padding:0 .35rem; border-radius:9999px; display:flex; align-items:center; justify-content:center; animation:badge-pulse 2s infinite; }
        @keyframes badge-pulse { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.5)}50%{box-shadow:0 0 0 5px rgba(239,68,68,0)} }
        .sb-footer { padding:.875rem .7rem; border-top:1px solid rgba(255,255,255,.06); flex-shrink:0; }
        .sb-user-row { display:flex; align-items:center; gap:.625rem; padding:.5rem .625rem; border-radius:.5rem; background:rgba(255,255,255,.04); margin-bottom:.5rem; }
        .sb-avatar { width:2rem; height:2rem; border-radius:50%; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; font-size:.7rem; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .sb-username { font-size:.8rem; font-weight:600; color:#e2e8f0; line-height:1.2; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .sb-role { font-size:.67rem; color:#64748b; }

        /* ── MAIN ── */
        .main-shell { margin-left:var(--sidebar-w); min-height:100vh; display:flex; flex-direction:column; transition:margin-left .25s cubic-bezier(.4,0,.2,1); }

        /* ── TOPBAR ── */
        .topbar { height:60px; background:rgba(255,255,255,.88); backdrop-filter:blur(16px); -webkit-backdrop-filter:blur(16px); border-bottom:1px solid rgba(226,232,240,.75); display:flex; align-items:center; padding:0 1.875rem; justify-content:space-between; position:sticky; top:0; z-index:50; box-shadow:0 1px 0 rgba(0,0,0,.04),0 2px 12px rgba(0,0,0,.03); }
        .tb-title { font-size:.9375rem; font-weight:700; color:#0f172a; }
        .tb-pill { display:inline-flex; align-items:center; gap:.3rem; padding:.275rem .7rem; border-radius:9999px; font-size:.7rem; font-weight:600; background:#eef2ff; color:#4f46e5; }
        .menu-btn { display:none; align-items:center; justify-content:center; width:2.25rem; height:2.25rem; border-radius:.5rem; border:1.5px solid #e2e8f0; background:#fff; cursor:pointer; color:#64748b; transition:background .12s; }
        .menu-btn:hover { background:#f8fafc; }

        /* ── PAGE ── */
        .page-body { flex:1; padding:1.75rem 1.875rem 3rem; }

        /* ── BUTTONS ── */
        .btn { display:inline-flex; align-items:center; gap:.4rem; padding:.5rem 1rem; border-radius:.5rem; font-size:.8125rem; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all .14s; line-height:1; font-family:inherit; }
        .btn-primary { background:linear-gradient(135deg,#4f46e5,#6366f1); color:#fff; box-shadow:0 1px 2px rgba(79,70,229,.2),0 4px 12px rgba(79,70,229,.18); }
        .btn-primary:hover { background:linear-gradient(135deg,#4338ca,#4f46e5); box-shadow:0 2px 4px rgba(79,70,229,.25),0 8px 24px rgba(79,70,229,.22); transform:translateY(-1px); }
        .btn-primary:active { transform:translateY(0); }
        .btn-secondary { background:#fff; color:#475569; border:1.5px solid #e2e8f0; box-shadow:0 1px 2px rgba(0,0,0,.04); }
        .btn-secondary:hover { background:#f8fafc; border-color:#cbd5e1; color:#1e293b; }
        .btn-danger { background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; }
        .btn-danger:hover { background:#fee2e2; border-color:#fca5a5; }
        .btn-ghost { background:transparent; color:#64748b; }
        .btn-ghost:hover { background:#f1f5f9; color:#334155; }
        .btn-sm { padding:.35rem .75rem; font-size:.75rem; border-radius:.4rem; }
        .btn-xs { padding:.25rem .55rem; font-size:.69rem; border-radius:.375rem; }

        /* ── CARDS ── */
        .card { background:#fff; border-radius:1rem; border:1px solid rgba(226,232,240,.7); box-shadow:0 1px 3px rgba(0,0,0,.04),0 4px 16px rgba(0,0,0,.03); }
        .card-header { padding:1.125rem 1.5rem; border-bottom:1px solid #f3f4f6; display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .card-title { font-size:.9375rem; font-weight:700; color:#0f172a; }
        .card-body { padding:1.5rem; }

        /* stat card */
        .stat-card { background:#fff; border-radius:1rem; border:1px solid rgba(226,232,240,.7); padding:1.25rem 1.5rem; box-shadow:0 1px 3px rgba(0,0,0,.04),0 4px 16px rgba(0,0,0,.02); transition:transform .15s,box-shadow .15s; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 4px 16px rgba(0,0,0,.08),0 12px 36px rgba(0,0,0,.04); }
        .stat-icon { width:2.625rem; height:2.625rem; border-radius:.75rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .stat-val { font-size:2rem; font-weight:800; color:#0f172a; line-height:1; letter-spacing:-.02em; margin-top:.625rem; }
        .stat-lbl { font-size:.75rem; color:#94a3b8; margin-top:.2rem; font-weight:500; }

        /* ── FORM ── */
        .form-label { display:block; font-size:.8rem; font-weight:600; color:#374151; margin-bottom:.3rem; }
        .form-input { display:block; width:100%; padding:.625rem .9rem; border-radius:.5rem; border:1.5px solid #e5e7eb; color:#0f172a; font-size:.875rem; font-family:inherit; background:#fff; transition:border-color .14s,box-shadow .14s,background .14s; }
        .form-input::placeholder { color:#9ca3af; }
        .form-input:focus { outline:none; border-color:#6366f1; box-shadow:0 0 0 3.5px rgba(99,102,241,.13); background:#fdfcff; }
        .form-input:hover:not(:focus) { border-color:#c7d2fe; }
        .form-hint { font-size:.72rem; color:#9ca3af; margin-top:.25rem; }
        .form-error { font-size:.75rem; color:#dc2626; font-weight:500; margin-top:.3rem; }

        /* ── TABLE ── */
        .tbl { width:100%; border-collapse:collapse; }
        .tbl th { padding:.75rem 1.25rem; font-size:.685rem; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:.07em; background:#f9fafb; text-align:left; border-bottom:1px solid #f3f4f6; white-space:nowrap; }
        .tbl td { padding:.875rem 1.25rem; font-size:.8125rem; color:#374155; border-bottom:1px solid #f9fafb; vertical-align:middle; }
        .tbl tbody tr:last-child td { border-bottom:none; }
        .tbl tbody tr { transition:background .1s; }
        .tbl tbody tr:hover td { background:#fafbff; }

        /* ── BADGES ── */
        .badge { display:inline-flex; align-items:center; gap:.28rem; padding:.2rem .65rem; border-radius:9999px; font-size:.695rem; font-weight:600; white-space:nowrap; }
        .badge::before { content:''; width:.42rem; height:.42rem; border-radius:50%; background:currentColor; opacity:.75; flex-shrink:0; }
        .badge-green  { background:#dcfce7; color:#16a34a; }
        .badge-red    { background:#fee2e2; color:#dc2626; }
        .badge-slate  { background:#f1f5f9; color:#64748b; }
        .badge-indigo { background:#eef2ff; color:#4f46e5; }
        .badge-amber  { background:#fffbeb; color:#b45309; }
        .badge-purple { background:#f5f3ff; color:#7c3aed; }
        .badge-teal   { background:#f0fdfa; color:#0d9488; }

        /* ── ALERTS ── */
        .alert { display:flex; align-items:flex-start; gap:.75rem; padding:.875rem 1.125rem; border-radius:.75rem; font-size:.8125rem; line-height:1.55; }
        .alert svg { width:1.125rem; height:1.125rem; flex-shrink:0; margin-top:.05rem; }
        .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; }
        .alert-error   { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
        .alert-warn    { background:#fffbeb; border:1px solid #fde68a; color:#92400e; }

        /* ── EMPTY ── */
        .empty { text-align:center; padding:3.5rem 1.5rem; }
        .empty-icon { width:3.75rem; height:3.75rem; border-radius:1.125rem; display:flex; align-items:center; justify-content:center; margin:0 auto .875rem; }
        .empty h3 { font-size:.9375rem; font-weight:700; color:#1e293b; margin-bottom:.3rem; }
        .empty p  { font-size:.8125rem; color:#94a3b8; margin-bottom:1.25rem; }

        /* ── PAGE HEADER ── */
        .ph { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; margin-bottom:1.5rem; flex-wrap:wrap; }
        .ph h1 { font-size:1.3rem; font-weight:800; color:#0f172a; letter-spacing:-.02em; }
        .ph p  { font-size:.8rem; color:#94a3b8; margin-top:.2rem; }

        /* ── MOBILE ── */
        .sb-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:99; backdrop-filter:blur(2px); }
        @media(max-width:1024px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .sidebar.open ~ .sb-backdrop { display:block; }
            .main-shell { margin-left:0; }
            .menu-btn { display:flex; }
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width:6px; height:6px; }
        ::-webkit-scrollbar-thumb { background:#e2e8f0; border-radius:9999px; }
        ::-webkit-scrollbar-thumb:hover { background:#cbd5e1; }

        /* ── HOVER CARD ── */
        .hover-lift { transition:transform .15s,box-shadow .15s; }
        .hover-lift:hover { transform:translateY(-2px); box-shadow:0 4px 20px rgba(0,0,0,.08); }
    </style>
</head>
<body class="bg-app h-full">

@auth
<div style="display:flex;min-height:100vh;">

    {{-- ══════ SIDEBAR ══════ --}}
    <aside class="sidebar" id="sidebar">
        <div class="sb-logo">
            <div class="sb-logo-icon">S</div>
            <div>
                <div class="sb-logo-name">School SaaS</div>
                <div class="sb-logo-sub">Plateforme scolaire</div>
            </div>
        </div>

        <nav class="sb-nav">
            @if(auth()->user()->role === 'super_admin')
                <div class="sb-section">Plateforme</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Tableau de bord
                </a>
                <a href="{{ route('admin.organizations.index') }}" class="nav-item {{ request()->routeIs('admin.organizations.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1H4a1 1 0 01-1-1V10.5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/></svg>
                    Établissements
                </a>
                <a href="{{ route('admin.organization-requests.index') }}" class="nav-item {{ request()->routeIs('admin.organization-requests.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Demandes
                    @php $pc = \App\Models\OrganizationRequest::where('status','pending')->count(); @endphp
                    @if($pc > 0)<span class="nav-badge">{{ $pc }}</span>@endif
                </a>

            @elseif(auth()->user()->role === 'org_admin')
                <div class="sb-section">Établissement</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Accueil
                </a>
                <a href="{{ route('levels.index') }}" class="nav-item {{ request()->routeIs('levels.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Niveaux
                </a>
                <a href="{{ route('classrooms.index') }}" class="nav-item {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Salles de classe
                </a>
                <a href="{{ route('students.index') }}" class="nav-item {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Élèves
                </a>
                <div class="sb-section" style="margin-top:.5rem;">Académique</div>
                <a href="{{ route('sequences.index') }}" class="nav-item {{ request()->routeIs('sequences.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    Séquences
                </a>
                <a href="{{ route('grades.index') }}" class="nav-item {{ request()->routeIs('grades.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Compositions
                    @php $openSeqCount = \App\Models\Sequence::where('organization_id', auth()->user()->organization_id ?? 0)->where('is_open', true)->count(); @endphp
                    @if($openSeqCount > 0)
                        <span class="nav-badge">{{ $openSeqCount }}</span>
                    @endif
                </a>
                <a href="{{ route('bulletins.index') }}" class="nav-item {{ request()->routeIs('bulletins.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Bulletins
                </a>
                <a href="{{ route('promotions.index') }}" class="nav-item {{ request()->routeIs('promotions.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    Promotions
                </a>
                <div class="sb-section" style="margin-top:.5rem;">Finance</div>
                <a href="{{ route('fee-settings.index') }}" class="nav-item {{ request()->routeIs('fee-settings.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    Frais scolaires
                </a>
                <a href="{{ route('extra-fees.index') }}" class="nav-item {{ request()->routeIs('extra-fees.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Autres frais
                </a>
                <a href="{{ route('payments.dashboard') }}" class="nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Suivi financier
                </a>
                <div class="sb-section" style="margin-top:.5rem;">Établissement</div>
                <a href="{{ route('org.settings') }}" class="nav-item {{ request()->routeIs('org.settings*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Paramètres
                </a>

            @else
                <div class="sb-section">Navigation</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Tableau de bord
                </a>
                @if(auth()->user()->organization_id)
                    <a href="{{ route('classrooms.index') }}" class="nav-item {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
                        <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        Salles
                    </a>
                    <a href="{{ route('students.index') }}" class="nav-item {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7"/></svg>
                        Élèves
                    </a>
                    <a href="{{ route('payments.dashboard') }}" class="nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                        <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Suivi financier
                    </a>
                @endif
            @endif

            @if(auth()->user()->role !== 'super_admin')
                <div class="sb-section" style="margin-top:.5rem;">Compte</div>
                <a href="{{ route('plans.index') }}" class="nav-item {{ request()->routeIs('plans.*') ? 'active' : '' }}">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Plans & abonnements
                </a>
            @endif
        </nav>

        <div class="sb-footer">
            <div class="sb-user-row">
                <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
                <div style="min-width:0;">
                    <div class="sb-username">{{ auth()->user()->name }}</div>
                    <div class="sb-role">
                        @if(auth()->user()->role==='super_admin')Super Admin
                        @elseif(auth()->user()->role==='org_admin')Admin Établissement
                        @else Utilisateur @endif
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item" style="color:#f87171;width:100%;">
                    <svg class="ni" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>
    <div class="sb-backdrop" onclick="document.getElementById('sidebar').classList.remove('open')"></div>

    {{-- ══════ MAIN ══════ --}}
    <div class="main-shell" style="flex:1;min-width:0;">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:.875rem;">
                <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <svg style="width:.95rem;height:.95rem;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="tb-title">@yield('page-title', 'School SaaS')</span>
            </div>
            <div style="display:flex;align-items:center;gap:.75rem;">
                <span class="tb-pill">
                    <span style="width:.45rem;height:.45rem;border-radius:50%;background:#4f46e5;display:inline-block;"></span>
                    @if(auth()->user()->role==='super_admin')Super Admin
                    @elseif(auth()->user()->role==='org_admin')Admin Établissement
                    @else Utilisateur @endif
                </span>
            </div>
        </header>

        <div class="page-body">
            @if(session('status'))
                <div class="alert alert-success" style="margin-bottom:1.25rem;">
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error" style="margin-bottom:1.25rem;">
                    <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>

@else
{{-- ══════ GUEST ══════ --}}
<div style="min-height:100vh;">
    <nav style="height:64px;background:rgba(255,255,255,.9);backdrop-filter:blur(16px);border-bottom:1px solid rgba(226,232,240,.8);display:flex;align-items:center;padding:0 2rem;justify-content:space-between;position:sticky;top:0;z-index:50;box-shadow:0 1px 8px rgba(0,0,0,.04);">
        <a href="{{ url('/') }}" style="display:flex;align-items:center;gap:.625rem;text-decoration:none;">
            <div style="width:2.25rem;height:2.25rem;border-radius:.625rem;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;font-weight:800;font-size:.875rem;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(79,70,229,.3);">S</div>
            <span style="font-size:1rem;font-weight:700;color:#1e293b;">School <span style="color:#4f46e5;">SaaS</span></span>
        </a>
        <div style="display:flex;align-items:center;gap:.5rem;">
            <a href="{{ route('organization-requests.create') }}" class="btn btn-secondary btn-sm">Demande établissement</a>
            <a href="{{ route('admin.login') }}" class="btn btn-ghost btn-sm">Admin</a>
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Connexion</a>
        </div>
    </nav>
    <main style="max-width:1280px;margin:0 auto;padding:2.5rem 1.5rem;">
        @if(session('status'))<div class="alert alert-success" style="margin-bottom:1.5rem;">{{ session('status') }}</div>@endif
        @if(session('error'))<div class="alert alert-error" style="margin-bottom:1.5rem;">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>
@endauth
</body>
</html>
