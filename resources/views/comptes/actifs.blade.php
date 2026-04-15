@extends('layouts.app')

@section('title','Utilisateurs connectés')

@section('content')
<div class="container-fluid px-3">
    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Utilisateurs connectés</h5>
            <small class="text-muted">Liste des sessions actives</small>
        </div>

        @if($sessions->isEmpty())
            <div class="alert alert-secondary">Aucune session active trouvée.</div>
        @else
            <table class="table table-striped">
                <thead>
                    <tr><th>Nom</th><th>Email</th><th>IP</th><th>Navigateur</th><th>Dernière activité</th><th>Session</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @foreach($sessions as $s)
                        <tr>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->email }}</td>
                            <td>{{ $s->ip_address ?: '—' }}</td>
                            <td style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $s->user_agent }}</td>
                            <td>{{ $s->last_seen }}</td>
                            <td style="font-family:monospace;font-size:0.9rem">{{ $s->session_id }}</td>
                            <td>
                                @if($s->session_id === session()->getId())
                                    <span class="badge bg-secondary">Votre session</span>
                                @else
                                    <button class="btn btn-sm btn-outline-danger ajax-terminate" data-session-id="{{ $s->session_id }}">Terminer</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
<div id="ajax-alert-container" style="position:fixed;right:20px;bottom:20px;z-index:1200"></div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    document.querySelectorAll('.ajax-terminate').forEach(btn => {
        btn.addEventListener('click', async function(){
            if (!confirm('Terminer cette session ?')) return;
            const sessionId = btn.dataset.sessionId;
            btn.disabled = true;
            const urlTemplate = "{{ route('comptes.users.terminate_session', ['session' => 'SESSION_ID']) }}";
            const url = urlTemplate.replace('SESSION_ID', sessionId);
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({})
                });
                if (!res.ok) throw new Error('Erreur réseau');
                // remove row
                const row = btn.closest('tr');
                if (row) row.remove();
                showAjaxAlert('Session terminée', 'success');
            } catch (e) {
                btn.disabled = false;
                showAjaxAlert('Échec de la terminaison', 'danger');
            }
        });
    });

    function showAjaxAlert(message, type='info'){
        const container = document.getElementById('ajax-alert-container');
        const el = document.createElement('div');
        el.className = `alert alert-${type} alert-dismissible fade show`;
        el.style.minWidth = '220px';
        el.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        container.appendChild(el);
        setTimeout(()=>{ if (el) { bootstrap.Alert.getOrCreateInstance(el).close(); } }, 4000);
    }
});
</script>
</push>
@endsection
