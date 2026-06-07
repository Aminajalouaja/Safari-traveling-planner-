@extends('layouts.app')
@section('title', 'Mes voyages')
@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <h1 style="color:#1a5276;">🧳 Mes voyages</h1>
    <a href="{{ route('voyage.create') }}" class="btn btn-primary">➕ Nouveau voyage</a>
</div>

@if($voyages->isEmpty())
    <div class="card" style="text-align:center; padding:40px; color:#7f8c8d;">
        <p style="font-size:1.1rem; margin-bottom:16px;">Vous n'avez pas encore de voyage planifié.</p>
        <a href="{{ route('voyage.create') }}" class="btn btn-primary">Planifier mon premier voyage</a>
    </div>
@else
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:20px;">
        @foreach($voyages as $voyage)
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:start;">
                <div>
                    <h2 style="color:#1a5276; font-size:1.2rem;">📍 {{ $voyage->destination }}</h2>
                    <p style="color:#7f8c8d; font-size:0.85rem; margin-top:4px;">
                        {{ $voyage->nombre_jours }} jour(s) •
                        {{ number_format($voyage->budget, 0, ',', ' ') }} € •
                        {{ ucfirst($voyage->type_voyage) }}
                    </p>
                    <p style="color:#aab7b8; font-size:0.8rem; margin-top:4px;">
                        Créé le {{ $voyage->created_at->format('d/m/Y') }}
                    </p>
                </div>
                <form method="POST" action="{{ route('voyage.destroy', $voyage) }}"
                    onsubmit="return confirm('Supprimer ce voyage ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                </form>
            </div>
            <div style="display:flex; gap:10px; margin-top:16px;">
                <a href="{{ route('voyage.show', $voyage) }}" class="btn btn-primary btn-sm">🔍 Suggestions</a>
                @if($voyage->programmeVisite)
                    <a href="{{ route('programme.show', $voyage) }}" class="btn btn-success btn-sm">📅 Programme</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection