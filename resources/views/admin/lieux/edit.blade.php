@extends('layouts.app')

@section('title', 'Modifier le lieu')

@section('content')
<div style="max-width:600px; margin:0 auto;">
    <h1 style="color:#1a5276; margin-bottom:24px;">✏️ Modifier : {{ $lieu->nom }}</h1>
    
    <div class="card">
        <form method="POST" action="{{ route('admin.lieux.update', $lieu) }}">
            @csrf
            @method('PUT')
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Nom du lieu</label>
                    <input type="text" name="nom" value="{{ old('nom', $lieu->nom) }}" required>
                    @error('nom') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label>Destination</label>
                    <input type="text" name="destination" value="{{ old('destination', $lieu->destination) }}" required>
                </div>

                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="categorie">
                        <option value="touristique" {{ $lieu->categorie == 'touristique' ? 'selected' : '' }}>Touristique</option>
                        <option value="restaurant" {{ $lieu->categorie == 'restaurant' ? 'selected' : '' }}>Restaurant</option>
                        <option value="musee" {{ $lieu->categorie == 'musee' ? 'selected' : '' }}>Musée</option>
                        <option value="loisir" {{ $lieu->categorie == 'loisir' ? 'selected' : '' }}>Loisir</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Prix (€)</label>
                    <input type="number" name="prix" value="{{ old('prix', $lieu->prix) }}" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Latitude</label>
                    <input type="number" name="latitude" value="{{ old('latitude', $lieu->latitude) }}" step="any" required>
                </div>

                <div class="form-group">
                    <label>Longitude</label>
                    <input type="number" name="longitude" value="{{ old('longitude', $lieu->longitude) }}" step="any" required>
                </div>

                <div class="form-group">
                    <label>Heure d'ouverture</label>
                    <input type="time" name="horaire_ouverture" value="{{ old('horaire_ouverture', $lieu->horaire_ouverture) }}">
                </div>

                <div class="form-group">
                    <label>Heure de fermeture</label>
                    <input type="time" name="horaire_fermeture" value="{{ old('horaire_fermeture', $lieu->horaire_fermeture) }}">
                </div>

                <div class="form-group" style="grid-column:1/-1;">
                    <label>Description</label>
                    <textarea name="description" rows="3" style="width:100%; padding:10px; border:1px solid #d5d8dc; border-radius:8px;">{{ old('description', $lieu->description) }}</textarea>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:16px;">
                <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
                <a href="{{ route('admin.lieux.index') }}" class="btn btn-outline">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
