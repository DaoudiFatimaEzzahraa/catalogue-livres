@extends('layouts.app')

@section('content')
<h1>Liste des catégories</h1>
<a href="{{ route('categories.create') }}" class="btn btn-success mb-3">Ajouter une catégorie</a>

<table class="table">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>
                <a href="{{ route('categories.show', $category) }}" class="btn btn-info btn-sm">Consulter</a>
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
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