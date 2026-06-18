<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Maison Kalia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            background: #0d0d0d;
            overflow: hidden;
        }

        /* Background decorative circles */
        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
        }
        body::before {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(212,175,55,0.12) 0%, transparent 70%);
            top: -150px; left: -150px;
        }
        body::after {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(212,175,55,0.08) 0%, transparent 70%);
            bottom: -120px; right: -120px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
            padding: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: #1a1a1a;
            border: 1px solid rgba(212,175,55,0.18);
            border-radius: 20px;
            box-shadow: 0 32px 64px rgba(0,0,0,0.6), 0 0 0 1px rgba(212,175,55,0.06);
            padding: 2.5rem 2.2rem;
            animation: fadeUp .45s ease both;
        }

        @keyframes fadeUp {
            from { opacity:0; transform: translateY(24px); }
            to   { opacity:1; transform: translateY(0); }
        }

        /* Logo area */
        .login-logo {
            display: flex;
            align-items: center;
            gap: .9rem;
            margin-bottom: 2rem;
        }
        .login-logo-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            border: 2px solid #D4AF37;
            box-shadow: 0 8px 24px rgba(212,175,55,0.35);
            flex-shrink: 0;
            overflow: hidden;
        }
        .login-logo-icon img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .login-brand { font-weight: 700; font-size: 1.2rem; color: #fff; letter-spacing: .3px; }
        .login-sub   { font-size: .78rem; color: rgba(255,255,255,0.45); margin-top: 1px; }

        /* Heading */
        .login-heading { color: #fff; font-weight: 700; font-size: 1.45rem; margin-bottom: .35rem; }
        .login-desc    { color: rgba(255,255,255,0.4); font-size: .85rem; margin-bottom: 1.8rem; }

        /* Form controls */
        .form-label { color: rgba(255,255,255,0.75); font-size: .82rem; font-weight: 600; margin-bottom: .4rem; }
        .input-group-text {
            background: #252525;
            border: 1px solid rgba(255,255,255,0.1);
            border-right: none;
            color: rgba(255,255,255,0.4);
        }
        .form-control {
            background: #252525;
            border: 1px solid rgba(255,255,255,0.1);
            border-left: none;
            color: #fff;
            border-radius: 0 10px 10px 0 !important;
            padding: .65rem 1rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            background: #2c2c2c;
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212,175,55,0.15);
            color: #fff;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.2); }
        .input-group-text:first-child { border-radius: 10px 0 0 10px !important; }

        /* Toggle password */
        .toggle-pw {
            cursor: pointer;
            background: #252525;
            border: 1px solid rgba(255,255,255,0.1);
            border-left: none;
            color: rgba(255,255,255,0.35);
            border-radius: 0 10px 10px 0 !important;
            padding: 0 .85rem;
            transition: color .2s;
        }
        .toggle-pw:hover { color: #D4AF37; }

        /* Remember + forgot */
        .form-check-input {
            background-color: #333;
            border-color: rgba(255,255,255,0.2);
        }
        .form-check-input:checked {
            background-color: #D4AF37;
            border-color: #D4AF37;
        }
        .form-check-label { color: rgba(255,255,255,0.55); font-size: .82rem; }
        .forgot-link {
            color: #D4AF37;
            font-size: .82rem;
            text-decoration: none;
            transition: opacity .2s;
        }
        .forgot-link:hover { opacity: .75; color: #D4AF37; }

        /* Error */
        .alert-danger {
            background: rgba(220,38,38,0.12);
            border: 1px solid rgba(220,38,38,0.3);
            color: #fca5a5;
            border-radius: 10px;
            font-size: .85rem;
            padding: .75rem 1rem;
        }

        /* Submit button */
        .btn-login {
            background: linear-gradient(135deg, #D4AF37, #b8962e);
            color: #111;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: .75rem;
            font-size: .95rem;
            letter-spacing: .3px;
            width: 100%;
            transition: opacity .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 6px 20px rgba(212,175,55,0.3);
        }
        .btn-login:hover {
            opacity: .9;
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(212,175,55,0.4);
            color: #111;
        }
        .btn-login:active { transform: translateY(0); }

        /* Divider */
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: rgba(255,255,255,0.2);
            font-size: .75rem;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">

            {{-- Logo / Brand --}}
            <div class="login-logo">
                <div class="login-logo-icon">
                    <img src="/maison-kalia.jpeg" alt="Maison Kalia">
                </div>
                <div>
                    <div class="login-brand">Maison Kalia</div>
                    <div class="login-sub">Salon &amp; Boutique</div>
                </div>
            </div>

            <div class="login-heading">Bon retour 👋</div>
            <div class="login-desc">Connectez-vous à votre espace de gestion.</div>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf

                {{-- Login --}}
                <div class="mb-3">
                    <label class="form-label">Email ou nom d'utilisateur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="login" value="{{ old('login') }}"
                               class="form-control @error('login') is-invalid @enderror"
                               placeholder="votre identifiant" required autofocus>
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                        <button type="button" class="toggle-pw input-group-text" onclick="togglePw()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember / Forgot --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>
                    <a href="#" class="forgot-link">Mot de passe oublié ?</a>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                </button>
            </form>

            <div class="login-footer">&copy; {{ date('Y') }} Maison Kalia — Tous droits réservés</div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePw() {
        const inp = document.getElementById('password');
        const ico = document.getElementById('eyeIcon');
        if (inp.type === 'password') {
            inp.type = 'text';
            ico.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            inp.type = 'password';
            ico.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
</body>
</html>
