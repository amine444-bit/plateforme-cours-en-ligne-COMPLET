@extends('layouts.app')
@section('title', 'Gestion des Comptes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>👥 Gestion des Comptes</h2>
    <a href="{{ route('admin.create') }}" class="btn btn-primary">+ Ajouter un compte</a>
</div>

<div class="card shadow">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Tentatives</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @php
                            $roleBadge = match($user->role) {
                                'admin'      => 'bg-danger',
                                'enseignant' => 'bg-primary',
                                default      => 'bg-info text-dark',
                            };
                        @endphp
                        <span class="badge {{ $roleBadge }}">{{ $user->role }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $user->statu === 'actif' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $user->statu }}
                        </span>
                    </td>
                    <td>{{ $user->nbtentative }}</td>
                    <td>
                        <a href="{{ route('admin.show', $user->id) }}" class="btn btn-sm btn-info">Voir</a>
                        <a href="{{ route('admin.edit', $user->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.destroy', $user->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce compte ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
