<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin — School SaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300..900;1,14..32,300..900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            background: #0f0e2a;
        }

        /* LEFT panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #1a1647 0%, #16134a 40%, #1d1b5a 70%, #251f72 100%);
            position: relative;
            overflow: hidden;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }
        @media (min-width: 992px) { .left-panel { display: flex; } }

        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .blob {
            position: absolute; border-radius: 50%;
            filter: blur(80px); pointer-events: none;
        }
        .blob-1 { width:380px; height:380px; background:rgba(220,38,38,.2); top:-80px; left:-60px; }
        .blob-2 { width:300px; height:300px; background:rgba(239,68,68,.15); bottom:-60px; right:-40px; }
        .blob-3 { width:200px; height:200px; background:rgba(99,102,241,.12); top:45%; left:55%; transform:translate(-50%,-50%); }

        .left-content { position: relative; z-index: 1; text-align: center; max-width: 380px; }

        .left-logo {
            width: 68px; height: 68px; border-radius: 20px;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 8px 32px rgba(220,38,38,.45);
        }
        .left-logo svg { width: 36px; height: 36px; color: #fff; }

        .left-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: rgba(220,38,38,.2);
            border: 1px solid rgba(220,38,38,.3);
            border-radius: 100px;
            padding: .35rem .875rem;
            font-size: .75rem; font-weight: 700;
            color: #fca5a5;
            margin-bottom: 1.25rem;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .left-badge::before { content:''; width:6px; height:6px; border-radius:50%; background:#ef4444; display:block; animation: pulse-dot 1.8s ease-in-out infinite; }
        @keyframes pulse-dot { 0%,100%{opacity:1;} 50%{opacity:.4;} }

        .left-title {
            font-size: 1.9rem; font-weight: 800;
            color: #fff; line-height: 1.2;
            margin-bottom: 1rem; letter-spacing: -.02em;
        }
        .left-title em { color: #fca5a5; font-style: normal; }
        .left-sub {
            font-size: .875rem; color: rgba(252,165,165,.7);
            line-height: 1.65; margin-bottom: 2.5rem;
        }

        .stat-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: .75rem;
        }
        .stat-item {
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 14px; padding: 1rem;
            text-align: left;
        }
        .stat-label { font-size: .7rem; color: rgba(255,255,255,.45); font-weight: 600; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .25rem; }
        .stat-value { font-size: 1.4rem; font-weight: 800; color: #fff; }
        .stat-value.red { color: #fca5a5; }

        /* RIGHT panel */
        .right-panel {
            flex: 0 0 100%;
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1.25rem;
            background: #f1f5f9;
            position: relative; overflow-y: auto;
        }
        @media (min-width: 992px) { .right-panel { flex: 0 0 480px; } }

        .right-panel::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 500px 350px at 80% 20%, rgba(220,38,38,.05) 0%, transparent 70%),
                radial-gradient(ellipse 400px 300px at 20% 80%, rgba(239,68,68,.04) 0%, transparent 70%);
            pointer-events: none;
        }

        .form-card {
            position: relative;
            width: 100%; max-width: 400px;
            background: rgba(255,255,255,.97);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,.05), 0 20px 60px rgba(0,0,0,.08);
        }

        .admin-badge {
            display: inline-flex; align-items: center; gap: .4rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 100px;
            padding: .3rem .75rem;
            font-size: .7rem; font-weight: 700;
            color: #dc2626; margin-bottom: 1rem;
            letter-spacing: .04em; text-transform: uppercase;
        }
        .admin-badge svg { width: 12px; height: 12px; }

        .form-icon {
            width: 56px; height: 56px; border-radius: 16px;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 20px rgba(220,38,38,.35);
        }
        .form-icon svg { width: 28px; height: 28px; color: #fff; }

        .form-label {
            display: block; font-size: .775rem; font-weight: 600;
            color: #374151; margin-bottom: .4rem;
        }
        .form-label sup { color: #ef4444; }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: .875rem; top: 50%; transform: translateY(-50%);
            color: #94a3b8; pointer-events: none;
        }
        .input-icon svg { width: 16px; height: 16px; display: block; }

        .form-control-custom {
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
        .form-control-custom::placeholder { color: #94a3b8; }
        .form-control-custom:focus {
            border-color: #dc2626;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(220,38,38,.1);
        }

        .btn-submit-admin {
            width: 100%; padding: .8rem;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: #fff; font-family: inherit;
            font-size: .875rem; font-weight: 700;
            border: none; border-radius: 11px; cursor: pointer;
            box-shadow: 0 4px 14px rgba(220,38,38,.35);
            transition: transform .15s cubic-bezier(.4,0,.2,1), box-shadow .15s;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
        }
        .btn-submit-admin:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(220,38,38,.4); }
        .btn-submit-admin:active { transform: translateY(0); }
        .btn-submit-admin svg { width: 16px; height: 16px; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 10px; padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: .8rem; color: #b91c1c;
            display: flex; align-items: flex-start; gap: .5rem;
        }
        .alert-error svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }

        .form-footer {
            text-align: center; margin-top: 1.5rem;
            padding-top: 1.25rem; border-top: 1px solid #f1f5f9;
            font-size: .75rem; color: #94a3b8;
        }
        .form-footer a { color: #6366f1; text-decoration: none; font-weight: 600; }
        .form-footer a:hover { text-decoration: underline; }

        .security-note {
            margin-top: 1.25rem;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .75rem; color: #92400e;
            display: flex; align-items: center; gap: .5rem;
        }
        .security-note svg { width: 14px; height: 14px; flex-shrink: 0; color: #f97316; }
    </style>
</head>
<body>
<div class="auth-wrapper">

    {{-- LEFT decorative panel --}}
    <div class="left-panel">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div class="left-content">
            <div class="left-logo">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div class="left-badge">Super Administration</div>
            <h1 class="left-title">Tableau de bord<br><em>Super Admin</em></h1>
            <p class="left-sub">Accès restreint aux administrateurs de la plateforme. Gérez toutes les organisations, validez les demandes et supervisez la plateforme.</p>
            <div class="stat-grid">
                <div class="stat-item">
                    <div class="stat-label">Établissements</div>
                    <div class="stat-value">Multi</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Accès</div>
                    <div class="stat-value red">Restreint</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Gestion</div>
                    <div class="stat-value">Totale</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Sécurité</div>
                    <div class="stat-value">Haute</div>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT form panel --}}
    <div class="right-panel">
        <div class="form-card">
            <div class="text-center mb-4">
                <div class="form-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="admin-badge">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Accès restreint
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Connexion Super Admin</h1>
                <p class="text-sm text-slate-500 mt-1">Réservé aux administrateurs de la plateforme</p>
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

            <form method="POST" action="{{ url('/admin/login') }}" class="d-flex flex-column gap-3">
                @csrf

                <div>
                    <label class="form-label" for="email">Adresse e-mail <sup>*</sup></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <input id="email" name="email" type="email"
                            value="{{ old('email') }}" required autofocus
                            class="form-control-custom" placeholder="admin@schoolsaas.app">
                    </div>
                    @error('email')<p class="text-danger" style="font-size:.75rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label" for="password">Mot de passe <sup>*</sup></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input id="password" name="password" type="password" required
                            class="form-control-custom" placeholder="••••••••">
                    </div>
                    @error('password')<p class="text-danger" style="font-size:.75rem;margin-top:.25rem;">{{ $message }}</p>@enderror
                </div>

                <div class="d-flex align-items-center gap-2 mb-1">
                    <input id="remember" name="remember" type="checkbox"
                        class="form-check-input" style="accent-color:#dc2626;width:16px;height:16px;">
                    <label for="remember" class="form-check-label" style="font-size:.8rem;color:#64748b;cursor:pointer;">Se souvenir de moi</label>
                </div>

                <button type="submit" class="btn-submit-admin mt-1">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Accéder au panneau admin
                </button>
            </form>

            <div class="security-note">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Cette page est réservée aux super administrateurs. Accès non autorisé = blocage de compte.
            </div>

            <div class="form-footer">
                Connexion établissement ? <a href="{{ url('/login') }}">← Retour à la connexion normale</a>
            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
