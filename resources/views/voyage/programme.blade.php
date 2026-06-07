@extends('layouts.dashboard')


@section('title', __('Mon programme') . ' — ' . $voyage->destination)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    .prog-header {
        margin-bottom: 32px;
    }
    .prog-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        margin-bottom: 8px;
    }
    
    .prog-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 32px;
        align-items: start;
    }
    @media (max-width: 1200px) {
        .prog-layout { grid-template-columns: 1fr; }
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 32px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 12px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--border);
    }

    .timeline-day {
        position: relative;
        margin-bottom: 48px;
    }
    .day-node {
        position: absolute;
        left: -32px;
        top: 0;
        width: 26px;
        height: 26px;
        background: var(--accent);
        border: 4px solid white;
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
        z-index: 2;
    }
    .day-title-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }
    .day-label-new {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 700;
    }

    /* Cards */
    .itinerary-card {
        background: white;
        border-radius: 20px;
        padding: 24px;
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow);
        margin-bottom: 20px;
        display: flex;
        gap: 20px;
        transition: var(--transition);
        position: relative;
    }
    .itinerary-card:hover {
        transform: translateX(10px);
        box-shadow: var(--shadow-lg);
    }
    .card-img {
        width: 120px;
        height: 120px;
        border-radius: 16px;
        object-fit: cover;
    }
    .card-content { flex: 1; }

    .creneau-badge {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.1em;
        margin-bottom: 8px;
        display: block;
    }

    /* Sidebar Panels */
    .side-panel {
        background: white;
        border-radius: 20px;
        padding: 24px;
        border: 1px solid var(--border-light);
        box-shadow: var(--shadow);
        margin-bottom: 24px;
        position: sticky;
        top: 24px;
    }
    .panel-h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    #map {
        height: 350px;
        border-radius: 16px;
        border: 1px solid var(--border-light);
        margin-bottom: 16px;
    }

    .edit-actions {
        position: absolute;
        top: 16px;
        right: 16px;
        display: none;
        gap: 8px;
    }
    body.edit-mode .edit-actions { display: flex; }

    /* Weather */
    .weather-row {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 8px;
        scrollbar-width: none;
    }
    .weather-card-sm {
        flex-shrink: 0;
        width: 80px;
        padding: 12px;
        text-align: center;
        background: var(--surface-dim);
        border-radius: 12px;
        border: 1px solid var(--border-light);
    }
</style>
@endpush

@section('dashboard_content')
<div class="prog-header">
    <div style="display:flex; justify-content:space-between; align-items:flex-end;">
        <div>
            <h1>{{ $voyage->destination }}</h1>
            <div style="display:flex; gap:16px; color:var(--text-secondary); font-size:0.95rem;">
                <span><i data-lucide="calendar" style="width:16px; height:16px; vertical-align:middle;"></i> {{ $voyage->nombre_jours }} {{ __('jours') }}</span>
                <span><i data-lucide="wallet" style="width:16px; height:16px; vertical-align:middle;"></i> {{ number_format($voyage->budget, 0, ',', ' ') }} €</span>
            </div>
        </div>
        <div class="flex gap-4">
            <button class="btn btn-outline" id="toggle-edit" onclick="toggleEditMode()">
                <i data-lucide="edit-3"></i> {{ __('Customize') }}
            </button>
            <a href="{{ route('voyage.show', $voyage) }}" class="btn btn-ghost">
                <i data-lucide="settings"></i> {{ __('Gérer les lieux') }}
            </a>
        </div>
    </div>
</div>

<div class="prog-layout">
    <div class="timeline">
        @foreach($programme->jours as $jour)
            <div class="timeline-day animate-in">
                <div class="day-node"></div>
                <div class="day-title-box">
                    <h2 class="day-label-new">{{ __('Day') }} {{ $jour->numero_jour }}</h2>
                    <div style="background:var(--surface-dim); padding:6px 16px; border-radius:30px; font-size:0.85rem; font-weight:600; color:var(--text-secondary);">
                        {{ $jour->lieux->count() }} {{ __('activités') }}
                    </div>
                </div>

                @forelse($jour->lieux->sortBy('pivot.ordre') as $lieu)
                    <div class="itinerary-card" id="lieu-{{ $lieu->id }}-{{ $jour->id }}">
                        <img src="{{ $lieu->image_url ?? 'https://source.unsplash.com/200x200/?travel,'.$lieu->categorie }}" class="card-img" alt="">
                        <div class="card-content">
                            <span class="creneau-badge">{{ $lieu->pivot->creneau ?? 'Matin' }}</span>
                            <h4 style="font-size:1.2rem; font-weight:700; margin-bottom:8px;">{{ $lieu->nom }}</h4>
                            <p style="font-size:0.9rem; color:var(--text-secondary); margin-bottom:16px; line-height:1.5;">
                                {{ Str::limit($lieu->description, 100) }}
                            </p>
                            <div style="display:flex; gap:16px; font-size:0.85rem; font-weight:600; color:var(--accent);">
                                <span><i data-lucide="tag" style="width:14px; height:14px; vertical-align:middle;"></i> {{ $lieu->prix == 0 ? __('Gratuit') : $lieu->prix.' €' }}</span>
                                @if($lieu->horaire_ouverture)
                                    <span><i data-lucide="clock" style="width:14px; height:14px; vertical-align:middle;"></i> {{ $lieu->horaire_ouverture }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="edit-actions">
                            <button class="btn btn-danger btn-sm" onclick="supprimerLieu({{ $lieu->id }}, {{ $jour->id }})">
                                <i data-lucide="trash-2" style="width:14px; height:14px;"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-muted" style="padding:20px; border:2px dashed var(--border); border-radius:16px; text-align:center;">
                        {{ __('Aucune activité planifiée.') }}
                    </div>
                @endforelse

                <!-- Hotel Suggestion for the night -->
                <div style="margin-top:24px; padding:16px; background:#f8fafc; border-radius:16px; display:flex; align-items:center; gap:16px; border:1px solid #e2e8f0;">
                    <div style="width:48px; height:48px; background:white; border-radius:12px; display:flex; align-items:center; justify-content:center; color:var(--accent); box-shadow:var(--shadow-sm);">
                        <i data-lucide="bed"></i>
                    </div>
                    <div>
                        <div style="font-size:0.8rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">{{ __('Hébergement recommandé') }}</div>
                        <div style="font-weight:600; font-size:0.95rem;">{{ __('Hôtel local à') }} {{ $voyage->destination }}</div>
                    </div>
                    <a href="https://www.booking.com/search.html?ss={{ urlencode($voyage->destination) }}" target="_blank" class="btn btn-ghost btn-sm" style="margin-left:auto;">{{ __('Réserver') }}</a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Sidebar Info -->
    <aside>
        <div class="side-panel">
            <h3 class="panel-h3"><i data-lucide="map-pin" style="color:var(--accent);"></i> {{ __('Carte du voyage') }}</h3>
            <div id="map"></div>
            <div class="flex gap-2 flex-wrap">
                <button class="btn btn-outline btn-sm" onclick="showAll()">{{ __('Voir tout') }}</button>
                @foreach($programme->jours as $jour)
                    <button class="btn btn-ghost btn-sm" onclick="showDay({{ $jour->id }})">{{ __('J') }}{{ $jour->numero_jour }}</button>
                @endforeach
            </div>
        </div>

        <div class="side-panel">
            <h3 class="panel-h3"><i data-lucide="sun" style="color:#f59e0b;"></i> {{ __('Weather Forecast') }}</h3>
            <div class="weather-row">
                @foreach($meteo as $dayNum => $m)
                    <div class="weather-card-sm">
                        <div style="font-size:0.7rem; font-weight:700; margin-bottom:4px;">{{ __('J') }}{{ $dayNum }}</div>
                        <div style="font-size:1.5rem; margin-bottom:4px;">{{ $m['icon'] }}</div>
                        <div style="font-size:0.8rem; font-weight:700;">{{ $m['temp_max'] }}°</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="side-panel">
            <h3 class="panel-h3"><i data-lucide="pie-chart" style="color:var(--success);"></i> {{ __('Budget utilisé') }}</h3>
            @php
                $totalCout = $programme->jours->flatMap->lieux->sum('prix');
                $percent = $voyage->budget > 0 ? min(100, round(($totalCout / $voyage->budget) * 100)) : 0;
            @endphp
            <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:0.9rem;">
                <span>{{ __('Dépenses estimées') }}</span>
                <span style="font-weight:700;">{{ number_format($totalCout, 0, ',', ' ') }} €</span>
            </div>
            <div style="height:10px; background:#f1f5f9; border-radius:5px; overflow:hidden; margin-bottom:12px;">
                <div style="height:100%; width:{{ $percent }}%; background:var(--accent); border-radius:5px;"></div>
            </div>
            <p style="font-size:0.8rem; color:var(--text-secondary);">
                Vous avez utilisé {{ $percent }}% de votre budget total de {{ number_format($voyage->budget, 0, ',', ' ') }} €.
            </p>
        </div>

            <div class="side-panel" style="background:var(--accent); color:white;">
                <h3 class="panel-h3" style="color:white;"><i data-lucide="share-2"></i> {{ __('Inspirer les autres') }}</h3>
                <p style="font-size:0.9rem; margin-bottom:20px; opacity:0.9;">{{ __('Partagez cet itinéraire pour que d'autres puissent en profiter.') }}</p>
                <form action="{{ route('voyage.share', $voyage) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-xl" style="background:white; color:var(--accent); width:100%;">{{ __('Share my plan') }}</button>
                </form>
            </div>
        @else
            <div class="side-panel" style="background:var(--success); color:white;">
                <h3 class="panel-h3" style="color:white;"><i data-lucide="check-circle"></i> {{ __('Trip shared') }}</h3>
                <p style="font-size:0.9rem; margin-bottom:20px; opacity:0.9;">{{ __('Votre itinéraire est visible par la communauté.') }}</p>
                <a href="{{ route('community.show', $voyage) }}" class="btn btn-xl" style="background:white; color:var(--success); width:100%; text-decoration:none; display:inline-block; text-align:center;">{{ __('Voir sur le feed') }}</a>
            </div>
        @endif
    </aside>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Data
    const joursData = @json($programme->jours->map(function($j) {
        return [
            'id' => $j->id,
            'lieux' => $j->lieux->map(fn($l) => [
                'lat' => (float)$l->latitude,
                'lng' => (float)$l->longitude,
                'nom' => $l->nom
            ])
        ];
    }));

    // Map Init
    let map = L.map('map', { scrollWheelZoom: false }).setView([{{ $voyage->lieux->first()->latitude ?? 0 }}, {{ $voyage->lieux->first()->longitude ?? 0 }}], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    
    let markers = [];
    function clearMap() {
        markers.forEach(m => map.removeLayer(m));
        markers = [];
    }

    function showAll() {
        clearMap();
        const points = [];
        joursData.forEach(j => {
            j.lieux.forEach(l => {
                const m = L.marker([l.lat, l.lng]).addTo(map).bindPopup(l.nom);
                markers.push(m);
                points.push([l.lat, l.lng]);
            });
        });
        if(points.length) map.fitBounds(L.latLngBounds(points).pad(0.1));
    }

    function showDay(id) {
        clearMap();
        const day = joursData.find(j => j.id == id);
        const points = [];
        day.lieux.forEach(l => {
            const m = L.marker([l.lat, l.lng]).addTo(map).bindPopup(l.nom);
            markers.push(m);
            points.push([l.lat, l.lng]);
        });
        if(points.length) map.fitBounds(L.latLngBounds(points).pad(0.2));
    }

    showAll();

    // Edit Mode
    function toggleEditMode() {
        document.body.classList.toggle('edit-mode');
        const btn = document.getElementById('toggle-edit');
        if(document.body.classList.contains('edit-mode')) {
            btn.innerHTML = '<i data-lucide="check"></i> Terminer';
            btn.classList.add('active');
        } else {
            btn.innerHTML = '<i data-lucide="edit-3"></i> Personnaliser';
            btn.classList.remove('active');
        }
        lucide.createIcons();
    }

    function supprimerLieu(lieuId, jourId) {
        if(!confirm('Voulez-vous retirer ce lieu ?')) return;
        fetch('{{ route("programme.supprimerLieu") }}', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ lieu_id: lieuId, jour_id: jourId })
        }).then(r => r.json()).then(d => {
            if(d.success) document.getElementById(`lieu-${lieuId}-${jourId}`).remove();
        });
    }
</script>
@endpush