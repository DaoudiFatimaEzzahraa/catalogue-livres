@extends('layouts.app')

@section('content')
<h1>Ajouter un auteur</h1>
<form action="{{ route('authors.store') }}" method="POST">
    @include('authors._form')
</form>
@endsection