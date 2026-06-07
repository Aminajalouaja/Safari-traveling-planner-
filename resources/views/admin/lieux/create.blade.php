@extends('layouts.app')
@section('title', 'Ajouter un lieu')
@section('content')
<div style="max-width:600px; margin:0 auto;">
    <h1 style="color:#1a5276; margin-bottom:24px;">➕ Ajouter un lieu</h1>
    <div class="card">
        <form method="POST" action="{{ route('admin.lieux.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Nom du lieu</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required>
                    @error('nom') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label>Destination</label>
                    <input type="text" name="destination" value="{{ old('destination') }}" required>
                </div>
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="categorie">
                        <option value="touristique">Touristique</option>
                        <option value="restaurant">Restaurant</option>
                        <option value="musee">Musée</option>
                        <option value="loisir">Loisir</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix (€)</label>
                    <input type="number" name="prix" value="{{ old('prix', 0) }}" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="number" name="latitude" value="{{ old('latitude') }}" step="any" required>
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="number" name="longitude" value="{{ old('longitude') }}" step="any" required>
                </div>
                <div class="form-group">
                    <label>Heure d'ouverture</label>
                    <input type="time" name="horaire_ouverture" value="{{ old('horaire_ouverture') }}">
                </div>
                <div class="form-group">
                    <label>Heure de fermeture</label>
                    <input type="time" name="horaire_fermeture" value="{{ old('horaire_fermeture') }}">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label>Description</label>
                    <textarea name="description" rows="3" style="width:100%; padding:10px; border:1px solid #d5d8dc; border-radius:8px;">{{ old('description') }}</textarea>
                </div>
            </div>
            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="btn btn-success">💾 Enregistrer</button>
                <a href="{{ route('admin.lieux.index') }}" class="btn" style="background:#ecf0f1; color:#1a5276;">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection