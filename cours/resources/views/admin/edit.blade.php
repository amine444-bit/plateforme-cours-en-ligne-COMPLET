@extends('layouts.app')
@section('title', isset($user) ? 'Modifier le compte' : 'Ajouter un compte')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">{{ isset($user) ? '✏️ Modifier le compte' : '➕ Ajouter un compte' }}</h4>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <form action="{{ isset($user) ? route('admin.update', $user->id) : route('admin.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nom complet *</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $user->name ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $user->email ?? '') }}" required>
                    </div>

                    @if(!isset($user))
                    <div class="mb-3">
                        <label class="form-label">Mot de passe *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmer le mot de passe *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Rôle *</label>
                        <select name="role" class="form-select" required>
                            @foreach(['etudiant' => 'Étudiant', 'enseignant' => 'Enseignant', 'admin' => 'Admin'] as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('role', $user->role ?? 'etudiant') == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statut *</label>
                        <select name="statu" class="form-select" required>
                            @foreach(['actif' => 'Actif', 'suspendu' => 'Suspendu', 'inactif' => 'Inactif'] as $val => $label)
                            <option value="{{ $val }}"
                                {{ old('statu', $user->statu ?? 'actif') == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($user) ? 'Enregistrer' : 'Créer le compte' }}
                        </button>
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
