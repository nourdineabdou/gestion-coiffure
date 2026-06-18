          <!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Maison Kalia')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        body { background: linear-gradient(180deg,#fbfbfb 0%, #f3f3f3 100%); font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        .sidebar { min-height: 100vh; background: #111; color: #fff; border-right:1px solid rgba(0,0,0,0.2) }
        .brand { font-weight:700; letter-spacing:0.2px; font-size:1.05rem }
        .card-pos { border-radius:14px; box-shadow:0 10px 30px rgba(2,6,23,0.08) }
        .btn-primary { background: #111; border-color: #111 }
        .btn-accent { background: #D4AF37; color:#080808; border:none }
        .currency { font-weight:700 }
        .small-muted { color:#9ca3af; font-size:.9rem }
        .table tbody tr td { vertical-align: middle }
        .sidebar .nav-link { color: rgba(255,255,255,0.9); }
        .sidebar .small-muted { color: rgba(255,255,255,0.65); }
        .sidebar { padding: 1.25rem; }
        .sidebar .nav-link { color: rgba(255,255,255,0.95); padding: .6rem .65rem; border-radius:12px; transition: all .18s ease; display:flex; align-items:center; gap:.5rem; }
        .sidebar .nav-link .icon { width:44px; height:44px; border-radius:10px; background: #D4AF37; color: #090909; font-size:1.2rem; display:flex; align-items:center; justify-content:center; box-shadow: 0 4px 14px rgba(212,175,55,0.18); }
        .sidebar .nav-link .icon i { font-size:1.25rem; color: #080808; }
        .sidebar .nav-link:hover { transform: translateX(6px); background: rgba(212,175,55,0.08); color: #fff; }
        .sidebar .nav-link.active { background: linear-gradient(90deg, rgba(212,175,55,0.22), rgba(212,175,55,0.08)); box-shadow: 0 6px 20px rgba(2,6,23,0.12); }
        .sidebar .nav-link span { font-weight:600; color:#fff }
        .sidebar .nav-link.active { position: relative; }
        .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 8px;
            bottom: 8px;
            width: 6px;
            background: #D4AF37;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(212,175,55,0.18);
        }
        .sidebar .nav-link.active .icon { background: #ffffff !important; }
        .sidebar .nav-link.active .icon i { color: #D4AF37 !important; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-12 col-md-3 col-lg-2 sidebar p-3">
            <div class="d-flex align-items-center mb-4">
                <div class="me-2">
                    <img src="/maison-kalia.jpeg" alt="Maison Kalia" style="width:56px;height:56px;object-fit:cover;border-radius:10px;border:2px solid #222">
                </div>
                <div>
                    <div class="brand">Maison Kalia</div>
                    <div class="small-muted">Salon & Boutique</div>
                </div>
            </div>
            <ul class="nav flex-column">
                <!-- Clients tab removed -->
                @can('services.voir')
                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('services*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-scissors"></i></span>
                        <span><strong>Services</strong></span>
                    </a>
                </li>
                @endcan
                <li class="nav-item mb-2">
                    @php
                        $rdvOverdue = \App\Models\Appointment::where('statut_paiement','en_attente')
                            ->where('statut','en_attente')
                            ->get()->filter(fn($a) => $a->isOverdue())->count();
                        $rdvSoon = \App\Models\Appointment::where('statut_paiement','en_attente')
                            ->where('statut','en_attente')
                            ->where('date', now()->toDateString())
                            ->get()->filter(fn($a) => $a->isSoon())->count();
                    @endphp
                    <a class="nav-link d-flex align-items-center {{ request()->is('appointments*') ? 'active' : '' }}" href="{{ route('appointments.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-calendar-check"></i></span>
                        <span>
                            Rendez-vous
                            @if($rdvOverdue > 0)
                                <span class="badge bg-danger ms-1">{{ $rdvOverdue }}</span>
                            @elseif($rdvSoon > 0)
                                <span class="badge bg-warning text-dark ms-1">{{ $rdvSoon }}</span>
                            @endif
                        </span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    @can('produits.voir')
                    <a class="nav-link d-flex align-items-center {{ request()->is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-box-open"></i></span>
                        <span><strong>Produits</strong></span>
                    </a>
                    @endcan
                </li>
                @can('ventes.voir')
                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('pos') ? 'active' : '' }}" href="/pos">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-receipt"></i></span>
                        <span>Ventes</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    @can('rapport_ventes.voir')
                    <a class="nav-link d-flex align-items-center {{ request()->is('sales/report') ? 'active' : '' }}" href="{{ route('sales.report') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-chart-bar"></i></span>
                        <span>Rapport ventes</span>
                    </a>
                    @endcan
                </li>
                <li class="nav-item mb-2">
                    @can('annulations.voir')
                    @php
                        $pendingCancels = \App\Models\CancellationRequest::where('status','pending')
                            ->when(!auth()->user()->hasRole('admin'), fn($q) => $q->where('requested_by', auth()->id()))
                            ->count();
                    @endphp
                    <a class="nav-link d-flex align-items-center {{ request()->is('cancellations*') ? 'active' : '' }}" href="{{ route('cancellations.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-ban"></i></span>
                        <span>Annulations @if($pendingCancels > 0)<span class="badge bg-danger ms-1">{{ $pendingCancels }}</span>@endif</span>
                    </a>
                    @endcan
                </li>
                <li class="nav-item mb-2">
                    @can('consommation.saisir')
                    <a class="nav-link d-flex align-items-center {{ request()->is('consumptions*') ? 'active' : '' }}" href="{{ route('consumptions.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-flask"></i></span>
                        <span>Consommation service</span>
                    </a>
                    @endcan
                </li>
                @endcan
                <li class="nav-item mb-2">
                    @can('tableau_de_bord.voir')
                    <a class="nav-link d-flex align-items-center {{ request()->is('dashboard*') ? 'active' : '' }}" href="/dashboard">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-chart-line"></i></span>
                        <span>Dashboard</span>
                    </a>
                    @endcan
                </li>

                @php
                    $canSeeComptes = auth()->check() && (
                        auth()->user()->can('utilisateurs.gerer') ||
                        auth()->user()->can('utilisateurs.voir.tous') ||
                        auth()->user()->can('utilisateurs.voir.soi') ||
                        auth()->user()->can('roles.gerer') ||
                        auth()->user()->can('permissions.gerer')
                    );
                @endphp

                @if($canSeeComptes)
                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('comptes*') ? 'active' : '' }}" href="{{ route('comptes.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-user-shield"></i></span>
                        <span>Comptes</span>
                    </a>
                </li>
                @endif

                @can('mouvements.voir')
                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('movements*') ? 'active' : '' }}" href="{{ route('movements.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-arrows-left-right"></i></span>
                        <span>Mouvements</span>
                    </a>
                </li>
                @endcan

                <!-- Packs & Subscriptions Menu -->
                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('packs') ? 'active' : '' }}" href="{{ route('packs.index') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-gift"></i></span>
                        <span>Packs</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('packs/manage') ? 'active' : '' }}" href="{{ route('packs.manage') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-sliders"></i></span>
                        <span>Gérer Packs</span>
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a class="nav-link d-flex align-items-center {{ request()->is('subscriptions') ? 'active' : '' }}" href="{{ route('packs.subscriptions') }}">
                        <span class="icon d-flex align-items-center justify-content-center me-2"><i class="fa-solid fa-clipboard-list"></i></span>
                        <span>Souscriptions</span>
                    </a>
                </li>
            </ul>
        </nav>

        <main class="col-12 col-md-9 col-lg-10 py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mx-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @auth
                <div class="d-flex justify-content-end align-items-center mx-3 mb-2">
                    @can('produits.voir')
                    <div class="me-2 dropdown">
                        <button class="btn btn-outline-light position-relative" id="lowStockMenuBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-bell"></i>
                            @php $lowCount = isset($lowStockProducts) ? $lowStockProducts->count() : 0; @endphp
                            @if($lowCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $lowCount }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="lowStockMenuBtn" style="min-width:320px;">
                            <li class="dropdown-header">Produits en stock bas</li>
                            @if(isset($lowStockProducts) && $lowStockProducts->count())
                                @foreach($lowStockProducts as $lp)
                                    <li class="d-flex align-items-center px-2 py-1">
                                        <div style="width:48px;height:48px;flex-shrink:0;margin-right:8px;">
                                            @php
                                                $img = !empty($lp->image) ? asset('storage/'.$lp->image) : ( !empty($lp->photo) ? asset('storage/'.$lp->photo) : asset('images/default-product.svg') );
                                            @endphp
                                            <img src="{{ $img }}" alt="{{ $lp->nom }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #eee" />
                                        </div>
                                        <div style="flex:1;min-width:0">
                                            <div class="fw-bold text-truncate">{{ $lp->nom }}</div>
                                            <div class="small-muted">Stock: <strong class="text-danger">{{ $lp->stock }}</strong></div>
                                        </div>
                                        <div class="ms-2">
                                            <a href="{{ route('products.edit', $lp) }}" class="btn btn-sm btn-outline-primary">Éditer</a>
                                        </div>
                                    </li>
                                @endforeach
                                <li><hr class="dropdown-divider"></li>
                                <li><a href="{{ route('products.index') }}" class="dropdown-item text-center small">Voir tous les produits</a></li>
                            @else
                                <li class="px-3 py-2 small-muted">Aucun produit en dessous du seuil.</li>
                            @endif
                        </ul>
                    </div>
                    @endcan
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle me-2" style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;background:#D4AF37;color:#080808;font-weight:700;font-size:1rem;">
                                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                            </div>
                            <div class="text-end me-2">
                                <div style="font-weight:600">{{ auth()->user()->name }}</div>
                                <div class="small text-muted">{{ auth()->user()->getRoleNames()->join(', ') ?: '—' }}</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fa fa-user me-2"></i>Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button class="dropdown-item text-danger d-flex align-items-center" type="submit"><i class="fa-solid fa-right-from-bracket me-2"></i>Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @endauth

            @yield('content')
        </main>
    </div>
 </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@auth
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Poll server to verify session still exists. If not, redirect to login.
    const checkUrl = '{{ route('session.check') }}';
    const pollInterval = 8000; // ms
    async function checkSession(){
        try{
            const res = await fetch(checkUrl, { credentials: 'same-origin' });
            if (res.status === 401) {
                // session removed -> force redirect to login
                window.location.href = '{{ route('login') }}';
            }
        } catch(e){
            // ignore network errors
            console.warn('session check failed', e);
        }
    }
    setInterval(checkSession, pollInterval);
});
</script>
@endauth
@stack('scripts')
</body>
</html>
