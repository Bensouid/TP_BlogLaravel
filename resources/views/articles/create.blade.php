@extends("layout")
@section('content')
<x-app-layout>
<h2>Créer un article</h2>

<form method="POST" action="{{ route('articles.store') }}">
@csrf
<input name="titre" class="form-control mb-2" placeholder="Titre">
<textarea name="contenu" class="form-control mb-2" placeholder="Contenu"></textarea>

<button class="btn btn-success">Publier</button>
</form>
</x-app-layout>
@endsection