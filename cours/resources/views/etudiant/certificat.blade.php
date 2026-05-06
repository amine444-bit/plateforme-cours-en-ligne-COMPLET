@extends('layouts.app')
@section('title', 'Certificat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-success" style="border-width: 3px !important;">
            <div class="card-body text-center p-5">
                <h1 class="display-6 text-success">🏆 Certificat de Réussite</h1>
                <hr>
                <p class="fs-5 mt-4">Ce certificat est décerné à</p>
                <h2 class="text-primary fw-bold my-3">{{ $inscription->etudiant->name }}</h2>
                <p class="fs-5">pour avoir complété avec succès le cours</p>
                <h3 class="fw-bold my-3">« {{ $inscription->cours->titre }} »</h3>
                <p class="text-muted">
                    Inscrit le : {{ $inscription->date_inscription->format('d/m/Y') }}
                </p>
                <hr>
                <p class="text-muted small">Plateforme de Cours en Ligne - {{ date('Y') }}</p>
                <button onclick="window.print()" class="btn btn-outline-success mt-2">🖨️ Imprimer</button>
                <a href="{{ route('etudiant.dashboard') }}" class="btn btn-primary mt-2">Retour au tableau de bord</a>
            </div>
        </div>
    </div>
</div>
@endsection
