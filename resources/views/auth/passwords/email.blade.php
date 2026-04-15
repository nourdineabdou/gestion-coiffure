<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialiser le mot de passe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:linear-gradient(180deg,#f8fafc,#eef2ff);font-family:Poppins,Arial,Helvetica,sans-serif}</style>
</head>
<body>
<div class="container">
    <div class="card" style="max-width:520px;margin:6vh auto;padding:24px;">
        <h4>Réinitialisation du mot de passe</h4>
        <p class="text-muted">Entrez votre adresse email pour recevoir un lien de réinitialisation.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary">Retour</a>
                <button class="btn btn-primary">Envoyer le lien</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
