@extends('layouts.app')

@section('title', 'Éditer rôle')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Éditer rôle — {{ $role->name }}</h3>
            <a href="{{ route('comptes.index', ['tab' => 'roles']) }}" class="btn btn-outline-secondary">Retour</a>
        </div>

        <div class="card p-3">
            <form method="POST" action="{{ route('comptes.roles.update', $role) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nom du rôle</label>
                    <input name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Permissions</label>
                    <div class="mb-2 d-flex gap-2">
                        <input id="perm-search" class="form-control form-control-sm" placeholder="Rechercher une permission">
                        <button type="button" id="select-all" class="btn btn-sm btn-outline-primary">Tout cocher</button>
                        <button type="button" id="clear-all" class="btn btn-sm btn-outline-secondary">Tout décocher</button>
                    </div>

                    <div id="permissions-list" style="max-height:320px; overflow:auto; border:1px solid #eee; padding:10px; border-radius:8px;">
                        @foreach($permissions as $perm)
                            <div class="form-check permission-item">
                                <input class="form-check-input perm-checkbox" type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm_{{ $perm->id }}" {{ in_array($perm->name, $rolePermissions) ? 'checked' : '' }}>
                                <label class="form-check-label ms-2" for="perm_{{ $perm->id }}">{{ $perm->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('comptes.index', ['tab' => 'roles']) }}" class="btn btn-outline-secondary">Annuler</a>
                    <button class="btn btn-accent">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(function(){
        $('#perm-search').on('input', function(){
            const q = $(this).val().toLowerCase();
            $('.permission-item').each(function(){
                const txt = $(this).text().toLowerCase();
                $(this).toggle(txt.indexOf(q) !== -1);
            });
        });

        $('#select-all').on('click', function(){
            $('.perm-checkbox:visible').prop('checked', true);
        });
        $('#clear-all').on('click', function(){
            $('.perm-checkbox:visible').prop('checked', false);
        });
    });
</script>
@endpush

@endsection
