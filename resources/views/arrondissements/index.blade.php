@extends('layout')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Liste des Arrondissements</h2>

    <a href="{{ route('arrondissements.create') }}" class="btn btn-primary mb-3">
        Ajouter Arrondissement
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Num Arrondissement</th>
                    <th>Superficie</th>
                    <th>Nombre habitants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($arrondissements as $arr)
                    <tr>
                        <td>{{ $arr->numArrond }}</td>
                        <td>{{ $arr->superficie }}</td>
                        <td>{{ $arr->nbrHabitants }}</td>
                        <td>
                            <a href="{{ route('arrondissements.edit', $arr->numArrond) }}"
                               class="btn btn-sm btn-warning me-1">
                                 Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('arrondissements.destroy', $arr->numArrond) }}"
                                  style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Êtes-vous sûr de supprimer cette arrondissement ?')">
                                     Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection