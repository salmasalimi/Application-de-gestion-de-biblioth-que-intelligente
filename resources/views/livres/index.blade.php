@extends('layouts.app')

@section('title', 'Livres')

@section('contents')
<div class="container " >
    <div class="col-md-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="mb-0">Liste des Livres</h1>
            <a href="{{ route('livres.create') }}" class="btn btn-primary">Ajouter un Livre</a>
        </div>
        <hr />

        <!-- Formulaire de recherche -->
        <form action="{{ route('etudiant.livres.search') }}" method="GET" class="mb-4 d-flex">
            <input type="text" name="query" class="form-control mr-2" placeholder="Rechercher un livre..." value="{{ request('query') }}">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>

        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif

        <div class="table-responsive">

    
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Photo</th>
                        <th>Quantité</th>
                        <th>Disponible</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @if($livres->count() > 0)
                        @foreach($livres as $liv)
                            <tr>
                                <td class="align-middle">{{ $liv->titre }}</td>
                                <td class="align-middle">{{ $liv->auteur }}</td>

                         <td class="align-middle">
    <img src="{{ asset('storage/'.$liv->photo)  }}" 
         alt="Couverture {{ $liv->titre }}"
         width="50"
         class="img-thumbnail">
</td>

                                <td class="align-middle">{{ $liv->quantite }}</td>
                                <td class="align-middle">{{ $liv->disponible ? 'Oui' : 'Non' }}</td>

                                <td class="align-middle">
                                    <a href="{{ route('livres.edit', $liv->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                </td>

                                <td class="align-middle">
                                    <form action="{{ route('livres.destroy', $liv->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce livre ?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center">Aucun livre trouvé.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
