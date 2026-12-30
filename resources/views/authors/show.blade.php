@extends('layouts.app')

@section('content')
<h1>{{ $author->name }}</h1>

@if($author->biography)
    <p>{{ $author->biography }}</p>
@endif

<a href="{{ route('authors.index') }}" class="btn btn-secondary">Retour à la liste</a>
@endsection