@extends('layouts.app')
@section('title', 'Faire le Quiz : ' . $quiz->titre)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">📝 {{ $quiz->titre }}</h4>
                <small>Cours : {{ $quiz->cours->titre ?? '-' }} | Note de passage : {{ $quiz->note_passage }}/20</small>
            </div>
            <div class="card-body p-4">
                <p class="text-muted">Entrez votre note obtenue pour ce quiz :</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <form action="{{ route('etudiant.quiz.soumettre', $quiz->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Votre note (sur 20)</label>
                        <input type="number" name="note" class="form-control form-control-lg"
                               min="0" max="20" required placeholder="Ex: 15">
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold">
                        ✅ Soumettre le résultat
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
