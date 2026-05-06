@extends('layouts.app')
@section('title', isset($cours) ? 'Modifier le cours' : 'Ajouter un cours')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">{{ isset($cours) ? '✏️ Modifier le cours' : '➕ Ajouter un cours' }}</h4>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <form action="{{ isset($cours) ? route('cours.update', $cours->id) : route('cours.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($cours)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Titre du cours *</label>
                        <input type="text" name="titre" class="form-control"
                               value="{{ old('titre', $cours->titre ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $cours->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Niveau *</label>
                        <select name="niveau" class="form-select" required>
                            @foreach(['debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé'] as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('niveau', $cours->niveau ?? 'debutant') == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prix (TND) *</label>
                        <input type="number" name="prix" class="form-control" min="0" step="0.01"
                               value="{{ old('prix', $cours->prix ?? 0) }}" required>
                        <small class="text-muted">Mettre 0 pour un cours gratuit</small>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="publie" class="form-check-input" id="publie"
                               {{ old('publie', $cours->publie ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="publie">Publier ce cours</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            {{ isset($cours) ? 'Enregistrer les modifications' : 'Ajouter le cours' }}
                        </button>
                        <a href="{{ route('cours.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
