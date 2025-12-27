@extends("layout")
@section('content')
<x-app-layout>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h1 class="text-danger fw-bold mb-0" style="letter-spacing: -1px;">Tous les articles</h1>
                <p class="text-secondary small">Gérez vos publications récentes</p>
            </div>
            <a class="btn btn-red shadow-sm fw-semibold" href="{{ route('articles.create') }}">
                <i class="bi bi-plus-lg me-2"></i>Nouvel article
            </a>
        </div>

        <div class="row g-4">
            @foreach($articles as $article)
                <div class="col-12 col-lg-10 mx-auto">
                    <div class="card card-modern bg-dark shadow-lg">
                        
                        <div class="nav-minimal d-flex justify-content-between align-items-center px-4 py-2">
                            <span class="text-danger fw-bold small text-uppercase tracking-wider">Publication</span>
                            <div class="d-flex gap-3">
                                <a href="{{ route('articles.show', $article) }}" class="text-secondary text-decoration-none small hover-red"><i class="bi bi-eye"></i> Voir</a>
                                <a href="#" class="text-secondary text-decoration-none small"><i class="bi bi-pencil"></i> Modifier</a>
                                <button class="btn btn-link text-danger p-0 small text-decoration-none fw-bold"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <h2 class="h4 mb-2">
                                <a href="{{ route('articles.show', $article) }}" class="text-white text-decoration-none fw-semibold">
                                    {{ $article->titre }}
                                </a>
                            </h2>
                            <div class="d-flex align-items-center pt-2">
                                <div class="bg-danger rounded-circle me-2" style="width: 8px; height: 8px;"></div>
                                <span class="text-secondary small">
                                    {{ $article->user->name }} • {{ $article->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>

<style>
    body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
    .card-modern { border: none; border-radius: 12px; transition: transform 0.2s; overflow: hidden; }
    .card-modern:hover { transform: translateY(-5px); }
    .nav-minimal { background: #ffffff; border-bottom: 2px solid #dc3545; }
    .btn-red { background-color: #dc3545; color: white; border-radius: 8px; border: none; padding: 10px 20px; }
    .btn-red:hover { background-color: #b02a37; }
</style>
@endsection