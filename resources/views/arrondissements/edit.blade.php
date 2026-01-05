@extends('layout')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Modifier Arrondissement</h2>

    <form method="POST" action="{{ route('arrondissements.update', $arrondissements->numArrond) }}" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">num Arrondissement</label>
            <input type="number" name="numArrond" class="form-control" value="{{ $arrondissements->numArrond }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Superficie</label>
            <input type="text" name="superficie" class="form-control" value="{{ $arrondissements->superficie }}">
        </div>

        <div class="mb-3">
            <label class="form-label">nbr habitants</label>
            <input type="date" name="nbrHabitants" class="form-control" value="{{ $arrondissements->nbrHabitants }}">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">
                Modifier
            </button>
            <a href="{{ route('arrondissements.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>
@endsection