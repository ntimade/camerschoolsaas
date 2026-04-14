<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — School SaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300..900;1,14..32,300..900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0f0e2a;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            display: none;
            flex: 1;
            background: linear-gradient(135deg, #1a1647 0%, #16134a 40%, #1d1b5a 70%, #251f72 100%);
            position: relative;
            overflow: hidden;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }
        @media (min-width: 900px) { .left-panel { display: flex; } }

        /* decorative blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .blob-1 { width: 400px; height: 400px; background: rgba(99,102,241,.25); top: -80px; left: -80px; }
        .blob-2 { width: 320px; height: 320px; background: rgba(139,92,246,.2); bottom: -60px; right: -40px; }
        .blob-3 { width: 200px; height: 200px; background: rgba(59,130,246,.15); top: 50%; left: 55%; transform: translate(-50%,-50%); }

        /* grid pattern overlay */
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .left-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 400px;
        }

        .left-logo {
            width: 64px; height: 64px;
            border-radius: 18px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 8px 32px rgba(99,102,241,.4);
        }
        .left-logo svg { width: 34px; height: 34px; color: #fff; }

        .left-title {
            font-size: 2rem; font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 1rem;
            letter-spacing: -.02em;
        }
        .left-title span { color: #a5b4fc; }

        .left-sub {
            font-size: .9rem; color: rgba(165,180,252,.75);
            line-height: 1.65;
            margin-bottom: 2.5rem;
        }

        .features {
            display: flex; flex-direction: column; gap: .75rem;
            text-align: left;
        }
        .feature-item {
            display: flex; align-items: center; gap: .875rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 12px;
            padding: .75rem 1rem;
        }
        .feature-icon {
            width: 34px; height: 34px; border-radius: 9px;
            background: rgba(99,102,241,.3);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .feature-icon svg { width: 16px; height: 16px; color: #a5b4fc; }
        .feature-text { font-size: .8rem; color: rgba(255,255,255,.75); font-weight: 500; }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 0 0 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            background: #f8f9fc;
            position: relative;
            overflow-y: auto;
        }
        @media (min-width: 900px) {
            .right-panel { flex: 0 0 460px; background: #f1f5f9; }
        }

        .right-panel::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 600px 400px at 80% 20%, rgba(99,102,241,.06) 0%, transparent 70%),
                radial-gradient(ellipse 400px 300px at 20% 80%, rgba(139,92,246,.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .form-card {
            position: relative;
            width: 100%; max-width: 400px;
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow:
                0 4px 6px -1px rgba(0,0,0,.05),
                0 20px 60px rgba(0,0,0,.08),
                0 0 0 1px rgba(255,255,255,.5) inset;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 20px rgba(99,102,241,.35);
        }
        .form-icon svg { width: 28px; height: 28px; color: #fff; }

        .form-title {
            font-size: 1.35rem; font-weight: 800;
            color: #0f172a;
            letter-spacing: -.02em;
            margin-bottom: .35rem;
        }
        .form-sub {
            font-size: .8rem; color: #64748b;
        }

        .form-group { margin-bottom: 1.1rem; }

        .form-label {
            display: block;
            font-size: .775rem; font-weight: 600;
            color: #374151;
            margin-bottom: .4rem;
            letter-spacing: .005em;
        }
        .form-label span { color: #ef4444; }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: .875rem; top: 50%; transform: translateY(-50%);
            color: #94a3b8; pointer-events: none;
        }
        .input-icon svg { width: 16px; height: 16px; display: block; }

        .form-input {
            width: 100%;
            padding: .7rem .875rem .7rem 2.625rem;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .875rem; color: #0f172a;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s, background .2s;
            outline: none;
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input:focus {
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }

        .form-error {
            font-size: .75rem; color: #dc2626;
            margin-top: .3rem; display: flex; align-items: center; gap: .3rem;
        }

        .remember-row {
            display: flex; align-items: center; gap: .625rem;
            margin-bottom: 1.5rem;
        }
        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: #6366f1;
            cursor: pointer;
        }
        .remember-row label {
            font-size: .8rem; color: #64748b; cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            padding: .8rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-family: inherit;
            font-size: .875rem; font-weight: 700;
            border: none; border-radius: 11px;
            cursor: pointer;
            letter-spacing: .01em;
            box-shadow: 0 4px 14px rgba(99,102,241,.35);
            transition: transform .15s cubic-bezier(.4,0,.2,1), box-shadow .15s;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99,102,241,.4);
        }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit svg { width: 16px; height: 16px; }

        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f1f5f9;
            font-size: .75rem; color: #94a3b8;
        }
        .form-footer a {
            color: #6366f1; text-decoration: none; font-weight: 600;
        }
        .form-footer a:hover { text-decoration: underline; }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: .8rem; color: #b91c1c;
            display: flex; align-items: flex-start; gap: .5rem;
        }
        .alert-error svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }
    </style>
</head>
<body>

    {{-- LEFT decorative panel --}}
    <div class="left-panel">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div class="left-content">
            <div class="left-logo">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <h1 class="left-title">School<span>SaaS</span><br>Management</h1>
            <p class="left-sub">Gérez votre établissement scolaire avec efficacité. Élèves, salles de classe, niveaux — tout en un seul endroit.</p>
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="feature-text">Gestion complète des élèves et enseignants</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <span class="feature-text">Niveaux et salles de classe configurables</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <span class="feature-text">Suivi des performances et séquences</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT form panel --}}
    <div class="right-panel">
        <div class="form-card">
            <div class="form-header">
                <div class="form-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h1 class="form-title">Connexion établissement</h1>
                <p class="form-sub">Entrez vos identifiants pour accéder à votre espace</p>
            </div>

            @if ($errors->any())
            <div class="alert-error">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="establishment_code">Code d'établissement <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        </span>
                        <input id="establishment_code" name="establishment_code" type="text"
                            value="{{ old('establishment_code') }}" required autocomplete="off"
                            class="form-input" placeholder="Ex: ECOLE-001">
                    </div>
                    @error('establishment_code')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="login">Identifiant (login) <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input id="login" name="login" type="text"
                            value="{{ old('login') }}" required autocomplete="username"
                            class="form-input" placeholder="Votre identifiant">
                    </div>
                    @error('login')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe <span>*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input id="password" name="password" type="password" required
                            autocomplete="current-password"
                            class="form-input" placeholder="••••••••">
                    </div>
                    @error('password')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="remember-row">
                    <input id="remember" name="remember" type="checkbox">
                    <label for="remember">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-submit">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Se connecter
                </button>
            </form>

            <div class="form-footer">
                Vous êtes administrateur ? <a href="{{ url('/admin/login') }}">Accès super admin →</a>
            </div>
        </div>
    </div>

</body>
</html>
