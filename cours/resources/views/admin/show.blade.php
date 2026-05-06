@extends('layouts.app')
@section('title', 'Détail du compte')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between">
                <h5 class="mb-0">👤 {{ $user->name }}</h5>
                <span class="badge bg-warning text-dark">{{ $user->role }}</span>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>ID</th><td>{{ $user->id }}</td></tr>
                    <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                    <tr><th>Rôle</th><td>{{ $user->role }}</td></tr>
                    <tr>
                        <th>Statut</th>
                        <td>
                            <span class="badge {{ $user->statu === 'actif' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $user->statu }}
                            </span>
                        </td>
                    </tr>
                    <tr><th>Tentatives connexion</th><td>{{ $user->nbtentative }}</td></tr>
                    <tr><th>Créé le</th><td>{{ $user->created_at->format('d/m/Y H:i') }}</td></tr>
                </table>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('admin.edit', $user->id) }}" class="btn btn-warning">✏️ Modifier</a>
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection
