@extends('layouts.app')
@section('title', 'Mon Espace Étudiant')

@section('content')
<h2 class="mb-4">📋 Mes Cours inscrits</h2>

@if($inscriptions->isEmpty())
    <div class="alert alert-info">
        Vous n'êtes inscrit à aucun cours.
        <a href="{{ route('cours.index') }}">Consulter les cours disponibles</a>
    </div>
@else
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>Cours</th>
                <th>Date inscription</th>
                <th>Statut</th>
                <th>Certificat</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inscriptions as $ins)
            <tr>
                <td><strong>{{ $ins->cours->titre ?? '-' }}</strong></td>
                <td>{{ $ins->date_inscription }}</td>
                <td>
                    @php
                        $badge = match($ins->statut) {
                            'en_cours'  => 'bg-warning text-dark',
                            'termine'   => 'bg-success',
                            'abandonne' => 'bg-danger',
                            default     => 'bg-secondary',
                        };
                    @endphp
                    <span class="badge {{ $badge }}">{{ $ins->statut }}</span>
                </td>
                <td>
                    @if($ins->certificat_obtenu)
                        <a href="{{ route('etudiant.certificat', $ins->cours_id) }}"
                           class="btn btn-sm btn-outline-success">🏆 Voir</a>
                    @else
                        <span class="text-muted small">Non obtenu</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('cours.show', $ins->cours_id) }}"
                       class="btn btn-sm btn-outline-primary">Consulter</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $inscriptions->links() }}
@endif

<a href="{{ route('cours.index') }}" class="btn btn-primary mt-2">Voir tous les cours</a>
@endsection
