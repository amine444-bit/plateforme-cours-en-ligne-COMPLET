@extends('layouts.app')
@section('title', 'Liste des Cours')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📚 Cours disponibles</h2>
    @auth
        @if(auth()->user()->isEnseignant() || auth()->user()->isAdmin())
            <a href="{{ route('cours.create') }}" class="btn btn-success">+ Ajouter un cours</a>
        @endif
    @endauth
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    @forelse($cours as $c)
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $c->titre }}</h5>
                <p class="card-text text-muted small">{{ Str::limit($c->description, 80) }}</p>
                <div class="d-flex gap-2 mb-2">
                    <span class="badge bg-info text-dark">{{ $c->niveau }}</span>
                    <span class="badge {{ $c->prix == 0 ? 'bg-success' : 'bg-secondary' }}">
                        {{ $c->prix == 0 ? 'Gratuit' : number_format($c->prix, 2) . ' TND' }}
                    </span>
                    <span class="badge {{ $c->publie ? 'bg-primary' : 'bg-warning text-dark' }}">
                        {{ $c->publie ? 'Publié' : 'Brouillon' }}
                    </span>
                </div>
                <p class="card-text"><small class="text-muted">Enseignant : {{ $c->enseignant->name ?? '-' }}</small></p>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('cours.show', $c->id) }}" class="btn btn-sm btn-outline-primary">Consulter</a>

                @auth
                    @if(auth()->user()->isEtudiant())
                        <form action="{{ route('etudiant.sinscrire', $c->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-success">S'inscrire</button>
                        </form>
                    @endif

                    @if(auth()->user()->isEnseignant() && auth()->id() == $c->enseignant_id || auth()->user()->isAdmin())
                        <a href="{{ route('cours.edit', $c->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('cours.destroy', $c->id) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce cours ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">Aucun cours disponible pour le moment.</div>
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $cours->links() }}</div>
@endsection
