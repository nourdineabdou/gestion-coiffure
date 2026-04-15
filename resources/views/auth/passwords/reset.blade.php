<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:linear-gradient(180deg,#fff,#f7f7fb);font-family:Poppins,Arial,Helvetica,sans-serif}</style>
</head>
<body>
<div class="container">
    <div class="card" style="max-width:520px;margin:6vh auto;padding:24px;">
        <h4>Créer un nouveau mot de passe</h4>
        <p class="text-muted">Choisissez un nouveau mot de passe pour votre compte.</p>

        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nouveau mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary">Annuler</a>
                <button class="btn btn-success">Réinitialiser le mot de passe</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
