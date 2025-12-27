<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
public function __construct()
{
$this->middleware('auth'); // tout nécessite login
}

public function index()
{
$articles = Article::with('user')->latest()->get();
return view('articles.index', compact('articles'));
}
public function create()
{
return view('articles.create');
}

public function store(Request $request)
{
$request->validate([

'titre' => 'required',
'contenu' => 'required',
]);

Article::create([
'titre' => $request->titre,
'contenu' => $request->contenu,
'user_id' => auth()->id()
]);

return redirect()->route('articles.index');
}

public function show(Article $article)
{
$article->load('comments.user');
return view('articles.show', compact('article'));
}
public function edit(Article $article)
{
$this->authorize('update', $article);
return view('articles.edit', compact('article'));
}

public function update(Request $request, Article $article)
{
$this->authorize('update', $article);

$article->update($request->only('titre','contenu'));

return redirect()->route('articles.show', $article);

}

public function destroy(Article $article)
{
$this->authorize('delete', $article);

$article->delete();
return redirect()->route('articles.index');
}
}
