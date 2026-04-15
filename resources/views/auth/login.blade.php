<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Maison Kalia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(180deg,#f8fafc 0%, #eef2ff 100%); font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; height:100vh; }
        .login-card { max-width: 420px; margin: 6vh auto; background: #fff; border-radius:14px; box-shadow: 0 10px 30px rgba(2,6,23,0.08); padding:28px; }
        .brand { font-weight:700; letter-spacing:0.4px; font-size:1.3rem; color:#111 }
        .sub { color:#6b7280 }
        .hero { text-align:center; margin-bottom:18px }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="hero">
                <div class="brand">Maison Kalia</div>
                <div class="sub">Salon & Boutique</div>
            </div>
            <h5 class="mb-3">Se connecter</h5>
            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email ou nom d'utilisateur</label>
                    <input type="text" name="login" value="{{ old('login') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Se souvenir</label>
                    </div>
                    <a href="#" class="small text-muted">Mot de passe oublié ?</a>
                </div>
                <div class="d-grid">
                    <button class="btn btn-dark">Se connecter</button>
                </div>
            </form>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
