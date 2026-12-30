@extends('layouts.app')

@section('content')
<h1>Modifier l'auteur</h1>
<form action="{{ route('authors.update', $author) }}" method="POST">
    @include('authors._form')
</form>
@endsection