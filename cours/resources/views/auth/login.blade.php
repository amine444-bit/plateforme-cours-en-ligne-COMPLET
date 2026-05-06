@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">🔐 S'authentifier</h4>
                <small>Diagramme : s'authentifier (<<include>>)</small>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- Classe "formulaire" : +soumettre() --}}
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    {{-- Classe "formulaire" : +id --}}
                    <div class="mb-3">
                        <label class="form-label">Email (identifiant)</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" required autofocus>
                    </div>

                    {{-- Classe "formulaire" : +motdepasse --}}
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>

                <hr>
                <p class="text-center mb-0">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}">Créer un compte</a>
                </p>
            </div>
        </div>

        {{-- Comptes de test --}}
        <div class="card mt-3 border-secondary">
            <div class="card-header">🧪 Comptes de test (après seeding)</div>
            <div class="card-body small">
                <p class="mb-1"><strong>Admin :</strong> admin@cours.tn / password</p>
                <p class="mb-1"><strong>Enseignant :</strong> enseignant@cours.tn / password</p>
                <p class="mb-0"><strong>Étudiant :</strong> etudiant@cours.tn / password</p>
            </div>
        </div>
    </div>
</div>
@endsection
