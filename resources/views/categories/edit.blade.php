@extends('layouts.app')

@section('content')
<h1>Modifier la catégorie</h1>
<form action="{{ route('categories.update', $category) }}" method="POST">
    @include('categories._form')
</form>
@endsection