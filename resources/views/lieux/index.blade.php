@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Liste des lieux</h1>

    @foreach($lieux as $lieu)
        <div style="border:1px solid #ccc; margin:10px; padding:10px;">
            <h3>{{ $lieu->nom }}</h3>
            <p>{{ $lieu->destination }}</p>
            <p>{{ $lieu->categorie }}</p>
            <p>{{ $lieu->prix }} DH</p>

            <a href="{{ route('lieux.show', $lieu->id) }}">
                Voir détails
            </a>
        </div>
    @endforeach

    {{ $lieux->links() }}

</div>
@endsection