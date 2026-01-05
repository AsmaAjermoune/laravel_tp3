@extends('layout')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Ajouter Arrondissement</h2>

    <form method="POST" action="{{ route('arrondissements.store') }}" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            <label class="form-label">num Arrondissement</label>
            <input type="number" name="numArrond" class="form-control" placeholder="num Arrondissement">
        </div>

        <div class="mb-3">
            <label class="form-label">Superficie</label>
            <input type="text" name="superficie" class="form-control" placeholder="superficie">
        </div>

        <div class="mb-3">
            <label class="form-label">Nbr habitants</label>
            <input type="number" name="nbrHabitants" class="form-control">
        </div>


        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Enregistrer
            </button>
            <a href="{{ route('arrondissements.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>
@endsection