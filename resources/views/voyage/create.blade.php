@extends('layouts.app')
@section('title', 'Nouveau voyage')
FORM CREATE
@section('content')
<div style="max-width:580px; margin:0 auto;">
    <h1 style="color:#1a5276; margin-bottom:8px;">✈️ Planifier un nouveau voyage</h1>
    <p style="color:#7f8c8d; margin-bottom:28px;">Remplissez les champs et on génère votre programme jour par jour.</p>

    <div class="card">
        <form method="POST" action="{{ route('voyage.store') }}">
            @csrf

            <div class="form-group">
                <label>📍 Destination</label>
                <input type="text" name="destination" value="{{ old('destination') }}"
                    placeholder="Ex: Paris, Marrakech, Barcelona..." required>
                @error('destination') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group">
                    <label>📅 Date de départ</label>
                    <input type="date" name="date_debut" value="{{ old('date_debut') }}"
                        min="{{ date('Y-m-d') }}" required>
                    @error('date_debut') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label>🌙 Nombre de jours</label>
                    <input type="number" name="nombre_jours" value="{{ old('nombre_jours') }}"
                        placeholder="1 - 30" min="1" max="30" required>
                    @error('nombre_jours') <p class="error-msg">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>💰 Budget total (€)</label>
                <input type="number" name="budget" value="{{ old('budget') }}"
                    placeholder="Ex: 500" min="1" required>
                @error('budget') <p class="error-msg">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label>🎯 Type de voyage</label>
                <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:10px; margin-top:8px;">
                    @foreach([
                        ['loisir',   '🏖️', 'Loisir'],
                        ['culturel', '🏛️', 'Culturel'],
                        ['aventure', '🏔️', 'Aventure'],
                        ['detente',  '🧘', 'Détente'],
                    ] as [$val, $icon, $label])
                    <label style="cursor:pointer;">
                        <input type="radio" name="type_voyage" value="{{ $val }}"
                            {{ old('type_voyage', 'loisir') == $val ? 'checked' : '' }}
                            style="display:none;" class="type-radio">
                        <div class="type-card" data-val="{{ $val }}"
                            style="border:2px solid {{ old('type_voyage', 'loisir') == $val ? '#1a5276' : '#ecf0f1' }};
                            background:{{ old('type_voyage', 'loisir') == $val ? '#d6eaf8' : 'white' }};
                            border-radius:10px; padding:14px 8px; text-align:center; transition:0.2s;">
                            <div style="font-size:1.6rem;">{{ $icon }}</div>
                            <div style="font-size:0.8rem; font-weight:600; margin-top:4px; color:#1a5276;">{{ $label }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-size:1rem;">
                🔍 Voir les suggestions
            </button>
        </form>
    </div>
</div>
@push('scripts')
<script>
document.querySelectorAll('.type-card').forEach(card => {
    card.addEventListener('click', () => {
        document.querySelectorAll('.type-card').forEach(c => {
            c.style.border = '2px solid #ecf0f1';
            c.style.background = 'white';
        });
        card.style.border = '2px solid #1a5276';
        card.style.background = '#d6eaf8';
        card.previousElementSibling.checked = true;
    });
});
</script>
@endpush
@endsection