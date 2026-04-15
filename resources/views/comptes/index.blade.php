@extends('layouts.app')

@section('title', 'Comptes')

@section('content')
    <div class="container-fluid px-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Comptes</h3>
        </div>

        <ul class="nav nav-tabs mb-3">
            @if(auth()->check() && (auth()->user()->can('utilisateurs.voir.tous') || auth()->user()->can('utilisateurs.voir.soi') || auth()->user()->can('utilisateurs.gerer')))
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'utilisateurs' ? 'active' : '' }}" href="?tab=utilisateurs">Utilisateurs</a>
            </li>
            @endif

            @can('roles.gerer')
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'roles' ? 'active' : '' }}" href="?tab=roles">Rôles</a>
            </li>
            @endcan

            @can('permissions.gerer')
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'permissions' ? 'active' : '' }}" href="?tab=permissions">Permissions</a>
            </li>
            @endcan
        </ul>

        <div>
            @if($tab === 'utilisateurs')
                <div class="row">
                    @if(!empty($canManageUsers) && $canManageUsers)
                    <div class="col-md-6">
                        <div class="card p-3 mb-3">
                            <h5>Créer un utilisateur</h5>
                            <form action="{{ route('comptes.users.store') }}" method="post">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Nom</label>
                                    <input name="name" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Nom d'utilisateur (optionnel)</label>
                                    <input name="username" class="form-control">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Email</label>
                                    <input name="email" type="email" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Mot de passe (optionnel)</label>
                                    <input name="password" type="password" class="form-control">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Rôle</label>
                                    <select name="role" class="form-select">
                                        <option value="">— Aucun —</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button class="btn btn-primary">Créer</button>
                            </form>
                        </div>
                    </div>
                    @endif

                    <div class="col-md-6">
                        <div class="card p-3 mb-3">
                            <h5>Liste des utilisateurs</h5>
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            <script>
                                document.addEventListener('DOMContentLoaded', function(){
                                    try {
                                        const alerts = document.querySelectorAll('.alert-dismissible');
                                        alerts.forEach(a => {
                                            setTimeout(() => {
                                                if (window.bootstrap && bootstrap.Alert) {
                                                    const bs = bootstrap.Alert.getOrCreateInstance(a);
                                                    bs.close();
                                                } else {
                                                    a.classList.remove('show');
                                                    a.style.display = 'none';
                                                }
                                            }, 4000);
                                        });
                                    } catch(e) {
                                        console.warn('Auto-hide alerts failed', e);
                                    }
                                });
                            </script>
                            <!-- Reset password modal -->
                            <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Réinitialiser le mot de passe</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" id="resetPasswordForm">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="small text-muted">Utilisateur: <span id="resetUserEmail"></span></p>
                                                <div class="mb-2">
                                                    <input name="password" type="password" class="form-control" placeholder="Nouveau mot de passe" required>
                                                </div>
                                                <div class="mb-2">
                                                    <input name="password_confirmation" type="password" class="form-control" placeholder="Confirmer" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button class="btn btn-warning">Réinitialiser</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function(){
                                    const modalEl = document.getElementById('resetPasswordModal');
                                    const bsModal = modalEl ? new bootstrap.Modal(modalEl) : null;
                                    const emailSpan = document.getElementById('resetUserEmail');
                                    const form = document.getElementById('resetPasswordForm');
                                    const template = "{{ route('comptes.users.reset_password', ['user' => 'USER_ID']) }}";

                                    document.querySelectorAll('.reset-btn').forEach(btn => {
                                        btn.addEventListener('click', function(){
                                            const id = btn.dataset.userId;
                                            const email = btn.dataset.userEmail;
                                            if (emailSpan) emailSpan.textContent = email;
                                            if (form) form.action = template.replace('USER_ID', id);
                                            if (bsModal) bsModal.show();
                                        });
                                    });
                                });
                            </script>
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>Nom</th><th>Email</th><th>Rôles</th><th>Actions</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->getRoleNames()->join(', ') }}</td>
                                            <td class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-primary edit-btn" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}" data-user-email="{{ $user->email }}" data-user-username="{{ $user->username }}" data-user-role="{{ $user->getRoleNames()->first() }}">Éditer</button>
                                                <button type="button" class="btn btn-sm btn-warning reset-btn" data-user-id="{{ $user->id }}" data-user-email="{{ $user->email }}">Réinitialiser</button>
                                            </td>
                                            @if(!empty($canManageUsers) && $canManageUsers)
                                            <td>
                                                @if($user->suspended)
                                                    <button type="button" class="btn btn-sm btn-success action-btn" data-action="restore" data-user-id="{{ $user->id }}" data-user-email="{{ $user->email }}">Réactiver</button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-danger action-btn" data-action="suspend" data-user-id="{{ $user->id }}" data-user-email="{{ $user->email }}">Suspendre</button>
                                                @endif
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Edit user modal -->
                            <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Éditer l'utilisateur</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" id="editUserForm">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-2">
                                                    <label class="form-label">Nom</label>
                                                    <input name="name" type="text" class="form-control" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Nom d'utilisateur</label>
                                                    <input name="username" type="text" class="form-control">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Email</label>
                                                    <input name="email" type="email" class="form-control" required>
                                                </div>
                                                @if(!empty($canManageUsers) && $canManageUsers)
                                                <div class="mb-2">
                                                    <label class="form-label">Rôle</label>
                                                    <select name="role" class="form-select">
                                                        <option value="">— Aucun —</option>
                                                        @foreach($roles as $role)
                                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button class="btn btn-primary">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function(){
                                    const editModalEl = document.getElementById('editUserModal');
                                    const editBs = editModalEl ? new bootstrap.Modal(editModalEl) : null;
                                    const editForm = document.getElementById('editUserForm');
                                    const templateUpdate = "{{ route('comptes.users.update', ['user' => 'USER_ID']) }}";

                                    document.querySelectorAll('.edit-btn').forEach(btn => {
                                        btn.addEventListener('click', function(){
                                            const id = btn.dataset.userId;
                                            const name = btn.dataset.userName || '';
                                            const email = btn.dataset.userEmail || '';
                                            const username = btn.dataset.userUsername || '';
                                            const role = btn.dataset.userRole || '';

                                            if (editForm) {
                                                editForm.action = templateUpdate.replace('USER_ID', id);
                                                editForm.querySelector('input[name="name"]').value = name;
                                                editForm.querySelector('input[name="email"]').value = email;
                                                editForm.querySelector('input[name="username"]').value = username;
                                                const sel = editForm.querySelector('select[name="role"]');
                                                if (sel) { sel.value = role; }
                                            }
                                            if (editBs) editBs.show();
                                        });
                                    });
                                                                        // suspend/restore confirmation
                                                                        const confirmModalHtml = `
                                                                                <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-hidden="true">
                                                                                    <div class="modal-dialog modal-sm modal-dialog-centered">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header"><h5 class="modal-title">Confirmer l'action</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                                                            <form method="POST" id="confirmActionForm">
                                                                                                @csrf
                                                                                                <div class="modal-body"><p id="confirmMessage"></p></div>
                                                                                                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button><button class="btn btn-primary" id="confirmActionBtn">Confirmer</button></div>
                                                                                            </form>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>`;

                                                                        const container = document.createElement('div'); container.innerHTML = confirmModalHtml; document.body.appendChild(container);
                                                                        const confirmModalEl = document.getElementById('confirmActionModal');
                                                                        const confirmBs = confirmModalEl ? new bootstrap.Modal(confirmModalEl) : null;
                                                                        const confirmForm = document.getElementById('confirmActionForm');
                                                                        const confirmMessage = document.getElementById('confirmMessage');

                                                                        document.querySelectorAll('.action-btn').forEach(btn => {
                                                                                btn.addEventListener('click', function(){
                                                                                        const action = btn.dataset.action; // suspend | restore
                                                                                        const id = btn.dataset.userId;
                                                                                        const email = btn.dataset.userEmail;
                                                                                        const route = action === 'suspend' ? "{{ route('comptes.users.suspend', ['user' => 'USER_ID']) }}" : "{{ route('comptes.users.restore', ['user' => 'USER_ID']) }}";
                                                                                        if (confirmForm) {
                                                                                                confirmForm.action = route.replace('USER_ID', id);
                                                                                                confirmMessage.textContent = (action === 'suspend') ? `Suspendre l'utilisateur ${email} ?` : `Réactiver l'utilisateur ${email} ?`;
                                                                                        }
                                                                                        if (confirmBs) confirmBs.show();
                                                                                });
                                                                        });
                                });
                            </script>
                        </div>
                    </div>
                </div>

            @elseif($tab === 'roles')
                <div class="row">
                    <div class="col-md-6">
                        <div class="card p-3 mb-3">
                            <h5>Créer un rôle</h5>
                            <form action="{{ route('comptes.roles.store') }}" method="post">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Nom du rôle</label>
                                    <input name="name" class="form-control" required>
                                </div>
                                <button class="btn btn-primary">Créer</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card p-3 mb-3">
                            <h5>Liste des rôles</h5>
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>Nom</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td>{{ $role->name }}</td>
                                            <td>
                                                <a href="{{ route('comptes.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary me-1">Éditer</a>
                                                <form action="{{ route('comptes.roles.destroy', $role) }}" method="post" class="d-inline" onsubmit="return confirm('Supprimer ce rôle ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @elseif($tab === 'permissions')
                <div class="row">
                    <div class="col-md-6">
                        <div class="card p-3 mb-3">
                            <h5>Créer une permission</h5>
                            <form action="{{ route('comptes.permissions.store') }}" method="post">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label">Nom</label>
                                    <input name="name" class="form-control" required>
                                </div>
                                <button class="btn btn-primary">Créer</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card p-3 mb-3">
                            <h5>Liste des permissions</h5>
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>Nom</th><th></th></tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $permission)
                                        <tr>
                                            <td>{{ $permission->name }}</td>
                                            <td>
                                                <form action="{{ route('comptes.permissions.destroy', $permission) }}" method="post" onsubmit="return confirm('Supprimer cette permission ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
