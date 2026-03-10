@extends('layouts.app')

@section('title', 'users')

@section('contents')
<div class="container d-flex justify-content-center align-items-center min-vh-100" style="margin-top: -8rem;">
    <div class="col-md-12">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="mb-0">Liste des utilisateurs</h1>
            <a href="{{ route('users.create') }}" class="btn btn-primary">Ajouter un utilisateur</a>
        </div>
        <hr />

        @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>name</th>
                        <th>email</th>
                        <th>password</th>
                        <th>type</th>
                        <th>Edit</th>
                        <th>delete</th>
                    </tr>
                </thead>
                <tbody>
    @if($users->count() > 0)
        @foreach($users as $user)
        <tr>
            <td class="align-middle">{{ $user->name ?? 'Nom non défini' }}</td>
            <td class="align-middle">{{ $user->email ?? 'Email non défini' }}</td>
            <td class="align-middle">Mot de passe masqué</td>
            <td class="align-middle">{{ $user->type ?? 'Type non défini' }}</td>
            <td class="align-middle">
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
            </td>    
            <td class="align-middle">
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    @else
        <tr>
            <td colspan="6" class="text-center">Aucun utilisateur trouvé.</td>
        </tr>
    @endif
</tbody>
            </table>
        </div>
    </div>
</div>
@endsection
