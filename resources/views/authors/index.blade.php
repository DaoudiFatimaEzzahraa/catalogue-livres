@extends('layouts.app')

@section('content')
<h1>Liste des auteurs</h1>
<a href="{{ route('authors.create') }}" class="btn btn-success mb-3">Ajouter un auteur</a>

<table class="table">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($authors as $author)
        <tr>
            <td>{{ $author->name }}</td>
            <td>
                <a href="{{ route('authors.show', $author) }}" class="btn btn-info btn-sm">Consulter</a>
                <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('authors.destroy', $author) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer cet auteur ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection