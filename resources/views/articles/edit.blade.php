@extends("layout")
@section('content')

<x-app-layout>
<h2>Modifier l’article</h2>
<form method="POST" action="{{ route('articles.update',$article) }}">
@csrf
@method('PUT')

<input name="titre" class="form-control mb-2" value="{{ $article->titre }}">
<textarea name="contenu" class="form-control mb-2">{{ $article->contenu }}</textarea>

<button class="btn btn-warning">Mettre à jour</button>
</form>
</x-app-layout>
@endsection