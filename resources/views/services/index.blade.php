@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Services</h3>
        <a href="{{ route('services.create') }}" class="btn btn-accent">Nouveau service</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive p-3">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($services as $s)
                    <tr>
                        <td>{{ $s->nom }}</td>
                        <td>{{ number_format($s->prix,2) }} MRU</td>
                        <td class="text-end">
                            <a href="{{ route('services.edit', $s) }}" class="btn btn-sm btn-outline-primary me-1">Éditer</a>
                            <form action="{{ route('services.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce service ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Suppr</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="p-3">{{ $services->links() }}</div>
        </div>
    </div>
</div>
@endsection
