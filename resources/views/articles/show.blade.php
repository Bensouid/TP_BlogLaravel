@extends("layout")
@section('content')

<x-app-layout>
<h2>{{ $article->titre }}</h2>
<p>{{ $article->contenu }}</p>
@can('update', $article)
<a href="{{ route('articles.edit',$article) }}" class="btn btn-warning">Modifier</a>
<form method="POST" action="{{ route('articles.destroy',$article) }}" style="display:inline;">
@csrf
@method('DELETE')
<button class="btn btn-danger">Supprimer</button>
</form>
@endcan
<hr>
<h3>Commentaires</h3>

@foreach($article->comments as $comment)
<p><b>{{ $comment->user->name }}</b> : {{ $comment->contenu }}</p>
@endforeach
<form method="POST" action="{{ route('comments.store',$article) }}">
@csrf
<textarea name="contenu" class="form-control mb-2" placeholder="Votre
commentaire"></textarea>
<button class="btn btn-primary">Commenter</button>

</form>
</x-app-layout>
@endsection
