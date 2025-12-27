@extends("layout")
@section('content')
<div class="container mt-5">
    <div class="card bg-black text-light shadow-lg rounded-4">
        <div class="card-body p-4">
            <h2 class="text-warning fw-bold mb-3">Cours</h2>
            <ul class="list-unstyled ms-2">
                @foreach($crs as $X)
                <li class="mb-2">{{ $X->nom_cours }}</li>       
                @endforeach</ul>            
            <p class="text-secondary mt-3">
                Choisissez votre cours préféré et commencez votre apprentissage dès aujourd’hui !
            </p>
        </div>
    </div>
</div>
@endsection


