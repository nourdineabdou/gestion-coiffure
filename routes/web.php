<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;
use App\Models\Product;
use App\Models\Service;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AccountUserController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController as PC;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/pos');
    }
    return redirect()->route('login');
});

// Auth routes (login/logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
// Password reset
Route::get('password/reset', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request')->middleware('guest');
Route::post('password/email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('guest');
Route::get('password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset')->middleware('guest');
Route::post('password/reset', [PasswordResetController::class, 'reset'])->name('password.update')->middleware('guest');

// POS interface (GET)
Route::get('/pos', function(){
    $products = Product::where('use_for_service', false)->orderBy('nom')->get();
    $services = Service::orderBy('nom')->get();
    return view('pos', compact('products','services'));
});

// AJAX search endpoint for products used by POS autocomplete
Route::get('/api/products', [PC::class, 'search'])->name('api.products');

// Route temporaire pour corriger les permissions (à supprimer après)
Route::get('/fix-permissions', function() {
    if (!auth()->check() || !auth()->user()->hasRole('admin')) {
        return 'Non autorisé';
    }

    // Créer les permissions manquantes
    $permissions = [
        'rapport_ventes.voir',
        'annulations.voir',
        'annulations.demander',
        'annulations.valider',
        'consommation.saisir',
    ];

    foreach ($permissions as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
    }

    // Obtenir le rôle admin et lui donner toutes les permissions
    $admin = Role::where('name', 'admin')->first();
    if ($admin) {
        $allPerms = Permission::all();
        $admin->syncPermissions($allPerms);
    }

    // Assigner les permissions au rôle caisse
    $caisse = Role::where('name', 'caisse')->first();
    if ($caisse) {
        $caissePerms = [
            'ventes.voir', 'ventes.creer', 'ventes.modifier',
            'rapport_ventes.voir',
            'annulations.voir', 'annulations.demander',
            'mouvements.voir', 'mouvements.creer',
            'tableau_de_bord.voir',
            'utilisateurs.voir.soi', 'utilisateurs.editer.soi', 'utilisateurs.reinitialiser.soi',
            'consommation.saisir',
        ];
        $permsToAssign = Permission::whereIn('name', $caissePerms)->get();
        $caisse->syncPermissions($permsToAssign);
    }

    return '✅ Permissions corrigées! Rechargez la page et vous verrez "Rapport ventes" et "Annulations".';
});

// POS sale route (protégée)
Route::post('/sales', [SalesController::class, 'store'])->name('sales.store')->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard-preview', [DashboardController::class, 'preview'])->name('dashboard.preview');

// CRUD routes for products and services (protégées)
Route::middleware('auth')->group(function(){
    Route::resource('products', ProductController::class);
    Route::resource('services', ServiceController::class);
});

// Comptes: utilisateurs, rôles, permissions
Route::prefix('comptes')->name('comptes.')->middleware('auth')->group(function(){
    Route::get('/', [AccountController::class, 'index'])->name('index');

    // Roles
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Permissions
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

    // Utilisateurs
    Route::post('/utilisateurs', [AccountUserController::class, 'store'])->name('users.store');
    Route::delete('/utilisateurs/{user}', [AccountUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/utilisateurs/{user}/reset-password', [AccountUserController::class, 'resetPassword'])->name('users.reset_password');
    Route::put('/utilisateurs/{user}', [AccountUserController::class, 'update'])->name('users.update');
    Route::post('/utilisateurs/{user}/suspend', [AccountUserController::class, 'suspend'])->name('users.suspend');
    Route::post('/utilisateurs/{user}/restore', [AccountUserController::class, 'restore'])->name('users.restore');
    Route::get('/actifs', [AccountUserController::class, 'activeSessions'])->name('users.active');
    Route::post('/actifs/{session}/terminate', [AccountUserController::class, 'terminateSession'])->name('users.terminate_session');
});

// Movements (produits)
Route::middleware('auth')->group(function(){
    Route::resource('movements', MovementController::class)->only(['index','store','destroy']);
});

// Rendez-vous
use App\Http\Controllers\AppointmentController;
Route::middleware('auth')->group(function(){
    Route::resource('appointments', AppointmentController::class)->only(['index','store','destroy']);
    Route::post('appointments/{appointment}/pay', [AppointmentController::class, 'pay'])->name('appointments.pay');
    Route::get('appointments/{appointment}/ticket', [AppointmentController::class, 'ticket'])->name('appointments.ticket');
    Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
});

// Sales report
use App\Http\Controllers\SalesReportController;
Route::middleware(['auth', 'can:rapport_ventes.voir'])->group(function(){
    Route::get('/sales/report', [SalesReportController::class, 'index'])->name('sales.report');
});

// Profile
Route::get('/profile', [AccountUserController::class, 'profile'])->name('profile')->middleware('auth');
// session check for client-side polling
Route::get('/session/check', [AccountUserController::class, 'checkSession'])->name('session.check');

// Stock alerts
use App\Http\Controllers\StockAlertController;
Route::middleware('auth')->group(function(){
    Route::get('/alerts', [StockAlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts/threshold', [StockAlertController::class, 'updateThreshold'])->name('alerts.threshold');
    Route::post('/alerts/scan', [StockAlertController::class, 'scan'])->name('alerts.scan');
    Route::post('/alerts/{alert}/ack', [StockAlertController::class, 'acknowledge'])->name('alerts.ack');
});

// Consumptions (usage service)
use App\Http\Controllers\ConsumptionController;
Route::middleware(['auth', 'can:consommation.saisir'])->group(function () {
    Route::get('/consumptions', [ConsumptionController::class, 'index'])->name('consumptions.index');
    Route::post('/consumptions', [ConsumptionController::class, 'store'])->name('consumptions.store');
});

// Cancellations
use App\Http\Controllers\CancellationController;
Route::middleware('auth')->group(function () {
    Route::get('/cancellations', [CancellationController::class, 'index'])->name('cancellations.index')->middleware('can:annulations.voir');
    Route::post('/cancellations', [CancellationController::class, 'store'])->name('cancellations.store')->middleware('can:annulations.demander');
    Route::patch('/cancellations/{cancellation}/approve', [CancellationController::class, 'approve'])->name('cancellations.approve')->middleware('can:annulations.valider');
    Route::patch('/cancellations/{cancellation}/reject', [CancellationController::class, 'reject'])->name('cancellations.reject')->middleware('can:annulations.valider');
});

// Packs & Subscriptions
use App\Http\Controllers\PackController;
Route::middleware('auth')->group(function(){
    // Pack selection and subscription
    Route::get('/packs', [PackController::class, 'index'])->name('packs.index');
    Route::post('/packs/subscribe', [PackController::class, 'subscribe'])->name('packs.subscribe');

    // Pack management
    Route::get('/packs/manage', [PackController::class, 'manage'])->name('packs.manage');
    Route::post('/packs/store', [PackController::class, 'storePack'])->name('packs.store');
    Route::put('/packs/{packId}/update', [PackController::class, 'updatePack'])->name('packs.update');
    Route::post('/packs/{packId}/toggle', [PackController::class, 'togglePack'])->name('packs.toggle');

    // Subscriptions
    Route::get('/subscriptions', [PackController::class, 'subscriptions'])->name('packs.subscriptions');
    Route::get('/api/subscriptions/search', [PackController::class, 'searchSubscriptions'])->name('api.subscriptions.search');

    // API
    Route::get('/api/packs', [PackController::class, 'getPacks'])->name('api.packs');
    Route::get('/api/packs/{packId}', [PackController::class, 'getPackDetails'])->name('api.packs.details');
});
