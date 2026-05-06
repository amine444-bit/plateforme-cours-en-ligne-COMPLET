@extends('layouts.app')
@section('title', $cours->titre)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h4 class="mb-0">{{ $cours->titre }}</h4>
                <span class="badge bg-warning text-dark align-self-center">{{ $cours->niveau }}</span>
            </div>
            <div class="card-body">
                <p><strong>Enseignant :</strong> {{ $cours->enseignant->name ?? '-' }}</p>
                <p><strong>Prix :</strong> {{ $cours->prix == 0 ? 'Gratuit' : $cours->prix . ' TND' }}</p>
                <p><strong>Statut :</strong>
                    <span class="badge {{ $cours->publie ? 'bg-success' : 'bg-secondary' }}">
                        {{ $cours->publie ? 'Publié' : 'Brouillon' }}
                    </span>
                </p>
                <hr>
                <h6>Description</h6>
                <p>{{ $cours->description ?? 'Aucune description.' }}</p>
            </div>
            @auth
            <div class="card-footer">
                @if(auth()->user()->isEtudiant())
                    <form action="{{ route('etudiant.sinscrire', $cours->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-success">✅ S'inscrire à ce cours</button>
                    </form>
                @endif
                @if((auth()->user()->isEnseignant() && auth()->id() == $cours->enseignant_id) || auth()->user()->isAdmin())
                    <a href="{{ route('cours.edit', $cours->id) }}" class="btn btn-warning">✏️ Modifier</a>
                    <form action="{{ route('cours.destroy', $cours->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">🗑️ Supprimer</button>
                    </form>
                @endif
            </div>
            @endauth
        </div>

        {{-- Quiz liés à ce cours --}}
        @if($cours->quiz->count())
        <div class="card shadow">
            <div class="card-header"><h5 class="mb-0">📝 Quiz disponibles</h5></div>
            <ul class="list-group list-group-flush">
                @foreach($cours->quiz as $q)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $q->titre }}
                    @auth
                        @if(auth()->user()->isEtudiant())
                        <a href="{{ route('etudiant.quiz', $q->id) }}" class="btn btn-sm btn-outline-primary">
                            Faire le quiz
                        </a>
                        @endif
                    @endauth
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">👥 Étudiants inscrits ({{ $cours->inscriptions->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse($cours->inscriptions as $ins)
                <li class="list-group-item small">
                    {{ $ins->etudiant->name ?? '-' }}
                    <span class="badge bg-secondary float-end">{{ $ins->statut }}</span>
                </li>
                @empty
                <li class="list-group-item text-muted">Aucun inscrit.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
