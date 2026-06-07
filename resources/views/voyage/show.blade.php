@extends('layouts.app')
@section('title', 'Voyage — ' . $voyage->destination)
THE PLANING 
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
:root { --map-h: 480px; }
/* ── Page layout ── */
.vpage { display:grid; grid-template-columns:1fr 420px; gap:32px; align-items:start; }
@media(max-width:1024px){ .vpage{ grid-template-columns:1fr; } }

/* ── Trip hero ── */
.trip-hero{
  background:linear-gradient(135deg,#0f172a,#312e81);
  border-radius:20px; padding:36px 40px; margin-bottom:28px;
  color:#fff; display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px;
}
.trip-hero h1{ font-family:'Playfair Display',serif; font-size:2rem; margin-bottom:8px; }
.trip-hero-meta{ display:flex; gap:20px; font-size:.95rem; opacity:.8; flex-wrap:wrap; }
.trip-hero-actions{ display:flex; gap:10px; }

/* ── Sticky right panel ── */
.right-panel{ position:sticky; top:88px; display:flex; flex-direction:column; gap:20px; }

/* ── Weather card ── */
.weather-card{
  background:var(--surface); border:1px solid var(--border-light);
  border-radius:16px; padding:20px; box-shadow:var(--shadow-sm);
}
.weather-card h3{ font-size:1rem; font-weight:700; margin-bottom:14px; color:var(--text); }
.weather-days{ display:flex; flex-direction:column; gap:10px; }
.weather-day{
  display:flex; align-items:center; justify-content:space-between;
  background:var(--surface-dim); border-radius:10px; padding:10px 14px;
}
.wd-left{ display:flex; align-items:center; gap:12px; }
.wd-icon{ font-size:1.4rem; }
.wd-info .wd-date{ font-size:.82rem; font-weight:700; color:var(--text); }
.wd-info .wd-desc{ font-size:.75rem; color:var(--text-muted); }
.wd-temp{ font-weight:800; font-size:1.1rem; color:var(--accent); }

/* ── Map card ── */
.map-card{
  background:var(--surface); border:1px solid var(--border-light);
  border-radius:16px; overflow:hidden; box-shadow:var(--shadow-sm);
}
.map-card-header{
  padding:14px 18px; border-bottom:1px solid var(--border-light);
  display:flex; gap:8px; overflow-x:auto; scrollbar-width:none;
}
.map-card-header::-webkit-scrollbar{ display:none; }
.map-tab{
  padding:5px 14px; border-radius:20px; border:1.5px solid var(--border);
  background:var(--surface); font-size:.8rem; font-weight:600;
  cursor:pointer; white-space:nowrap; transition:var(--transition); color:var(--text-secondary);
}
.map-tab.active{ background:var(--accent); color:#fff; border-color:var(--accent); }
#trip-map{ height:var(--map-h); width:100%; z-index:1; }
.leaflet-div-icon { background: transparent; border: none; }
.marker-pin {
    width: 30px; height: 30px; border-radius: 50% 50% 50% 0;
    background: var(--accent); position: absolute;
    transform: rotate(-45deg); left: 50%; top: 50%; margin: -15px 0 0 -15px;
}
.marker-pin::after {
    content: ''; width: 24px; height: 24px; margin: 3px 0 0 3px;
    background: #fff; position: absolute; border-radius: 50%;
}
.custom-div-icon span {
    width: 30px; position: absolute; left: 0; top: 3px;
    text-align: center; color: var(--accent); font-weight: 800; font-size: 12px; z-index: 10;
}

/* ── Day timeline ── */
.day-block{ margin-bottom:40px; }
.day-hdr{
  display:flex; align-items:center; gap:14px; margin-bottom:18px;
  background:var(--surface); border:1px solid var(--border-light);
  border-radius:14px; padding:14px 20px; box-shadow:var(--shadow-sm);
}
.day-num{
  width:44px; height:44px; border-radius:50%; flex-shrink:0;
  background:linear-gradient(135deg,var(--accent),#a78bfa);
  color:#fff; display:flex; align-items:center; justify-content:center;
  font-family:'Playfair Display',serif; font-weight:800; font-size:1.2rem;
  box-shadow:0 4px 10px var(--accent-glow);
}
.day-hdr-info{ flex-grow:1; }
.day-hdr-title{ font-size:1.2rem; font-weight:700; color:var(--text); }
.day-hdr-date{ font-size:.85rem; color:var(--text-secondary); margin-top:2px; }

/* ── Place card ── */
.place-row{
  display:flex; gap:0; background:var(--surface);
  border:1px solid var(--border-light); border-radius:14px;
  overflow:hidden; margin-bottom:14px; transition:var(--transition);
  box-shadow:var(--shadow-sm); position:relative;
}
.place-row:hover{ transform:translateX(4px); box-shadow:var(--shadow); }
.place-time{
  writing-mode:vertical-rl; text-orientation:mixed;
  padding:16px 10px; background:var(--surface-dim);
  font-weight:800; font-size:.8rem; color:var(--accent);
  letter-spacing:.05em; border-right:1px solid var(--border-light);
  min-width:42px; display:flex; align-items:center; justify-content:center;
}
.place-img{
  width:130px; height:130px; object-fit:cover; flex-shrink:0;
}
.place-body{ padding:16px 18px; flex-grow:1; display:flex; flex-direction:column; justify-content:space-between; }
.place-name{ font-size:1.05rem; font-weight:700; color:var(--text); margin-bottom:4px; }
.place-desc{ font-size:.88rem; color:var(--text-secondary); line-height:1.4; margin-bottom:10px; }
.place-footer{ display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; }
.place-price{ font-weight:800; color:var(--success); font-size:1rem; }
.place-btns{ display:flex; gap:8px; flex-wrap:wrap; }
.btn-booking{ background:#003580; color:#fff; }
.btn-booking:hover{ background:#001f57; }
.btn-tripadvisor{ background:#34e0a1; color:#000; }
.btn-tripadvisor:hover{ background:#1bc789; }

/* ── Remove btn (edit mode) ── */
.btn-remove{
  position:absolute; top:10px; right:10px;
  width:30px; height:30px; border-radius:50%;
  background:#fef2f2; color:var(--danger); border:none;
  cursor:pointer; display:none; align-items:center; justify-content:center;
  transition:var(--transition);
}
.edit-mode .btn-remove{ display:flex; }
.btn-remove:hover{ background:var(--danger); color:#fff; }

/* ── Empty state ── */
.no-programme{
  text-align:center; padding:60px 20px;
  background:var(--surface); border-radius:20px;
  border:2px dashed var(--border);
}
.no-programme h2{ font-family:'Playfair Display',serif; font-size:1.6rem; margin:16px 0 8px; }

/* ── Place selection (modal-style inline panel) ── */
.select-panel{
  background:var(--surface); border:1px solid var(--border-light);
  border-radius:20px; padding:28px; margin-top:24px; box-shadow:var(--shadow-lg);
}
.select-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:16px; margin-top:16px; }
.sel-card{
  border:2px solid var(--border); border-radius:12px; overflow:hidden;
  cursor:pointer; transition:all .3s; position:relative;
}
.sel-card.chosen{ border-color:var(--accent); box-shadow:0 0 0 3px var(--accent-glow); }
.sel-card img{ width:100%; height:120px; object-fit:cover; }
.sel-card-body{ padding:12px; }
.sel-card-name{ font-weight:700; font-size:.95rem; color:var(--text); margin-bottom:4px; }
.sel-card-price{ font-size:.85rem; color:var(--success); font-weight:700; }
.sel-card input{ position:absolute; opacity:0; }
.budget-bar-wrap{ background:var(--border); border-radius:10px; height:8px; margin:12px 0 6px; overflow:hidden; }
.budget-fill{ height:100%; border-radius:10px; background:var(--accent); transition:width .3s; }
</style>
@endpush

@section('content')
@php
  $weathers = [
    ['icon'=>'☀️','desc'=>'Ensoleillé','min'=>20,'max'=>29],
    ['icon'=>'⛅','desc'=>'Nuageux','min'=>17,'max'=>26],
    ['icon'=>'☁️','desc'=>'Couvert','min'=>15,'max'=>22],
    ['icon'=>'🌦️','desc'=>'Averses','min'=>13,'max'=>20],
    ['icon'=>'🌤️','desc'=>'Partiellement nuageux','min'=>18,'max'=>27],
  ];
  $seed = abs(crc32($voyage->destination.$voyage->id));
@endphp

{{-- ── HERO ── --}}
<div class="trip-hero animate-in">
  <div>
    <h1>📍 {{ $voyage->destination }}</h1>
    <div class="trip-hero-meta">
      @if($voyage->date_debut)
        <span>🗓️ {{ $voyage->date_debut->isoFormat('D MMM YYYY') }} → {{ $voyage->date_fin?->isoFormat('D MMM YYYY') }}</span>
      @endif
      <span>📅 {{ $voyage->nombre_jours }} jours</span>
      <span>💰 {{ number_format($voyage->budget,0,',',' ') }} €</span>
      <span>🎯 {{ ucfirst($voyage->type_voyage) }}</span>
    </div>
  </div>
  <div class="trip-hero-actions">
    @if($programme)
      <button class="btn btn-outline" id="btn-edit" onclick="toggleEdit()" style="color:#fff;border-color:rgba(255,255,255,.4);">
        ✏️ Personnaliser
      </button>
      @if(!$voyage->is_shared)
        <form method="POST" action="{{ route('voyage.share',$voyage) }}" style="display:inline">@csrf
          <button class="btn btn-success">🌍 Partager</button>
        </form>
      @else
        <span class="btn btn-success" style="cursor:default;">✅ Partagé</span>
      @endif
    @endif
    <a href="{{ route('user.dashboard') }}" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.4);">← Dashboard</a>
  </div>
</div>

{{-- ── MAIN LAYOUT ── --}}
<div class="vpage">

  {{-- LEFT: itinerary or selection --}}
  <div id="itinerary-wrap">

    @if($programme && $programme->jours->isNotEmpty())
      {{-- ── DAY-BY-DAY ITINERARY ── --}}
      <div id="itinerary-container">
        @foreach($programme->jours as $i => $jour)
          @php
            $dayDate = $voyage->date_debut
              ? $voyage->date_debut->copy()->addDays($i)->isoFormat('dddd D MMMM YYYY')
              : '';
            $w = $weathers[($seed+$i) % count($weathers)];
          @endphp
          <div class="day-block animate-in" style="animation-delay:{{ $i*0.08 }}s">
            <div class="day-hdr">
              <div class="day-num">{{ $jour->numero_jour }}</div>
              <div class="day-hdr-info">
                <div class="day-hdr-title">Jour {{ $jour->numero_jour }}</div>
                @if($dayDate)<div class="day-hdr-date">{{ ucfirst($dayDate) }}</div>@endif
              </div>
              <div style="display:flex;align-items:center;gap:8px;background:var(--surface-dim);padding:8px 14px;border-radius:12px;">
                <span style="font-size:1.3rem;">{{ $w['icon'] }}</span>
                <div>
                  <div style="font-weight:800;font-size:1rem;color:var(--accent);">{{ rand($w['min'],$w['max']) }}°C</div>
                  <div style="font-size:.75rem;color:var(--text-muted);">{{ $w['desc'] }}</div>
                </div>
              </div>
            </div>

            @if($jour->lieux->isEmpty())
              <div style="padding:24px;text-align:center;background:var(--surface-dim);border-radius:12px;color:var(--text-muted);">
                Aucun lieu prévu.
              </div>
            @else
              @php
                $times = ['10:00','13:00','15:00','17:00','20:00','21:00'];
                $catTimes = ['musee'=>'10:00','culturel'=>'10:00','restaurant'=>'13:00','loisir'=>'15:00','touristique'=>'15:00','sport'=>'16:00','detente'=>'17:00','hotel'=>'21:00'];
              @endphp
              @foreach($jour->lieux as $idx => $lieu)
                @php
                  $t = $catTimes[$lieu->categorie] ?? $times[min($idx,5)];
                  $imgKeyword = match($lieu->categorie){
                    'restaurant'=>'restaurant,food','hotel'=>'hotel,luxury',
                    'musee'=>'museum,art','loisir'=>'tourism,fun',
                    'detente'=>'spa,wellness','sport'=>'sport,activity',
                    default=>'travel,landmark'
                  };
                @endphp
                <div class="place-row" id="pr-{{ $lieu->id }}-{{ $jour->id }}">
                  <div class="place-time">{{ $t }}</div>
                  <img class="place-img"
                    src="{{ $lieu->image_url ?: 'https://source.unsplash.com/260x260/?'.$imgKeyword.'&sig='.$lieu->id }}"
                    alt="{{ $lieu->nom }}" loading="lazy"
                    onerror="this.src='https://source.unsplash.com/260x260/?city&sig={{ $lieu->id }}'">
                  <div class="place-body">
                    <div>
                      <div class="place-name">{{ $lieu->nom }}</div>
                      <span class="badge-cat cat-{{ $lieu->categorie }}" style="font-size:.75rem;">{{ ucfirst($lieu->categorie) }}</span>
                      <p class="place-desc">{{ Str::limit($lieu->description,100) }}</p>
                    </div>
                    <div class="place-footer">
                      <span class="place-price">{{ $lieu->prix == 0 ? 'Gratuit' : number_format($lieu->prix,0,',',' ').' €' }}</span>
                      <div class="place-btns">
                        @if($lieu->categorie==='hotel')
                          <a href="https://www.booking.com/searchresults.html?ss={{ urlencode($lieu->nom.' '.$voyage->destination) }}"
                             target="_blank" class="btn btn-sm btn-booking">🏨 Booking</a>
                        @elseif($lieu->categorie==='restaurant')
                          <a href="https://www.tripadvisor.com/Search?q={{ urlencode($lieu->nom.' '.$voyage->destination) }}"
                             target="_blank" class="btn btn-sm btn-tripadvisor">🍽️ Réserver</a>
                        @elseif($lieu->site_web)
                          <a href="{{ $lieu->site_web }}" target="_blank" class="btn btn-outline btn-sm">🌐 Site</a>
                        @endif
                      </div>
                    </div>
                  </div>
                  <button class="btn-remove" onclick="removeLieu({{ $lieu->id }},{{ $jour->id }})" title="Retirer">✕</button>
                </div>
              @endforeach
            @endif
          </div>
        @endforeach
      </div>

    @else
      {{-- ── NO PROGRAMME → SELECTION FORM ── --}}
      <div class="no-programme animate-in">
        <div style="font-size:3rem;">🗺️</div>
        <h2>{{ __('Select your activities') }} !</h2>
        <p style="color:var(--text-secondary);margin-bottom:24px;">
          Sélectionnez les lieux selon votre budget de <strong>{{ number_format($voyage->budget,0,',',' ') }} €</strong>
        </p>
      </div>

      <div class="select-panel animate-in animate-delay-1">
        <form method="POST" action="{{ route('programme.generer',$voyage) }}" id="sel-form">
          @csrf
          {{-- Budget progress --}}
          <div style="display:flex;justify-content:space-between;font-size:.9rem;font-weight:600;margin-bottom:4px;">
            <span>{{ __('Remaining budget') }} : <span id="sel-used">0 €</span></span>
            <span>{{ __('Total') }} : {{ number_format($voyage->budget,0,',',' ') }} €</span>
          </div>
          <div class="budget-bar-wrap"><div class="budget-fill" id="sel-bar" style="width:0%"></div></div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <span style="font-size:.85rem;color:var(--text-muted);"><span id="sel-count">0</span> lieu(x) sélectionné(s)</span>
            <button type="submit" class="btn btn-primary" id="sel-btn" disabled>✨ {{ __('Generate') }} {{ __('Itinerary') }}</button>
          </div>

          @if($lieux->isEmpty())
            <p style="color:var(--text-muted);text-align:center;padding:32px;">
              Aucun lieu trouvé pour <strong>{{ $voyage->destination }}</strong> dans ce budget.
            </p>
          @else
            <div class="select-grid">
              @foreach($lieux as $lieu)
                @php
                  $kw = match($lieu->categorie){
                    'restaurant'=>'restaurant','hotel'=>'hotel',
                    'musee'=>'museum','loisir'=>'tourism',default=>'travel'
                  };
                @endphp
                <label class="sel-card" id="sc-{{ $lieu->id }}"
                  onclick="toggleSel({{ $lieu->id }},{{ $lieu->prix }},this)">
                  <input type="checkbox" name="lieux_ids[]" value="{{ $lieu->id }}">
                  <img src="{{ $lieu->image_url ?: 'https://source.unsplash.com/400x240/?'.$kw.'&sig='.$lieu->id }}"
                       alt="{{ $lieu->nom }}" loading="lazy"
                       onerror="this.src='https://source.unsplash.com/400x240/?city&sig={{ $lieu->id }}'">
                  <div class="sel-card-body">
                    <span class="badge-cat cat-{{ $lieu->categorie }}" style="font-size:.72rem;">{{ ucfirst($lieu->categorie) }}</span>
                    <div class="sel-card-name">{{ $lieu->nom }}</div>
                    <div class="sel-card-price">{{ $lieu->prix==0?'Gratuit':number_format($lieu->prix,0,',',' ').' €' }}</div>
                  </div>
                </label>
              @endforeach
            </div>
          @endif
        </form>
      </div>
    @endif

  </div>

  {{-- RIGHT PANEL: weather + map --}}
  <div class="right-panel animate-in animate-delay-2">

    {{-- Weather --}}
    <div class="weather-card">
      <h3>🌦️ {{ __('Weather') }}</h3>
      <div class="weather-days">
        @for($d=0; $d<min($voyage->nombre_jours,7); $d++)
          @php
            $w = $weathers[($seed+$d) % count($weathers)];
            $dt = $voyage->date_debut
              ? $voyage->date_debut->copy()->addDays($d)->isoFormat('ddd D MMM')
              : 'Jour '.($d+1);
          @endphp
          <div class="weather-day">
            <div class="wd-left">
              <span class="wd-icon">{{ $w['icon'] }}</span>
              <div class="wd-info">
                <div class="wd-date">{{ ucfirst($dt) }}</div>
                <div class="wd-desc">{{ $w['desc'] }}</div>
              </div>
            </div>
            <div class="wd-temp">{{ rand($w['min'],$w['max']) }}°C</div>
          </div>
        @endfor
      </div>
    </div>

    {{-- Map --}}
    <div class="map-card">
      <div class="map-card-header">
        <button class="map-tab active" onclick="showAll(this)">🗺️ {{ __('Total') }}</button>
        @if($programme)
          @foreach($programme->jours as $jour)
            <button class="map-tab" onclick="showDay({{ $jour->id }},this)">Jour {{ $jour->numero_jour }}</button>
          @endforeach
        @endif
      </div>
      <div id="trip-map"></div>
    </div>

  </div>
</div>


@endsection

@push('scripts')



<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@if($programme)// see if we have prorammme genereated 
@php
// collect les anfos for each day and place to use for the map 
$daysData = $programme->jours 
->map(function($j) {

    return [
        'id' => $j->id,
        'num' => $j->numero_jour,

        'places' => $j->lieux->map(function($l) {

            return [
                'id' => $l->id,
                'nom' => $l->nom,
                'lat' => (float) ($l->latitude ?? 0),
                'lng' => (float) ($l->longitude ?? 0),
                'cat' => $l->categorie,
            ];

        })->toArray(),
    ];
                 // step 2 reate the array  and send it to js 
})->toArray();
@endphp

<script>
const DAYS = {{ Js::from($daysData) }};
</script>
@else
<script>const DAYS=[];</script>
@endif
<script>
/* ── Leaflet Map ── */
const COLORS=['#6366f1','#10b981','#f59e0b','#db2777','#3b82f6'];
let map, markerLayer, polylineLayer;

function initMap(){
    const el = document.getElementById('trip-map');
    if(!el) return;
// leaflet go to tripmap id and then create the map with the center of paris if no place set 
    let center = [48.8566, 2.3522];
    for(const d of DAYS){ 
        for(const p of d.places){ 
            if(p.lat && p.lng){ center = [p.lat, p.lng]; break; } 
        } 
        if(center[0] !== 48.8566) break; 
    }

    map = L.map('trip-map').setView(center, 13);// zoom 

    // tilelayes mean it bring the photos from open streetmap 
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

// create the makeer and line
    markerLayer = L.layerGroup().addTo(map);
    polylineLayer = L.layerGroup().addTo(map);
// show all the days on the map 
    showAll(document.querySelector('.map-tab.active'));
}

function clearMap(){
  // remove the markes and lines 
    markerLayer.clearLayers();
    polylineLayer.clearLayers();
}

function showAll(btn){
  // if no map retuern 
    if(!map) return;
    clearMap();
    document.querySelectorAll('.map-tab').forEach(b=>b.classList.remove('active'));
    if(btn) btn.classList.add('active');

    const bounds = [];
    DAYS.forEach((day, i) => {
        const color = COLORS[i % COLORS.length];
        const path = [];
        
        day.places.forEach(p => {
            if (!p.lat || !p.lng) return;
            const pos = [p.lat, p.lng];
            
            L.circleMarker(pos, {
                radius: 8,
                fillColor: color,
                color: "#fff",
                weight: 2,
                opacity: 1,
                fillOpacity: 1
            }).addTo(markerLayer).bindPopup(`<b>${p.nom}</b><br>Jour ${day.num}`);
            
            path.push(pos);
            bounds.push(pos);
        });

        if (path.length > 1) {
            L.polyline(path, {color: color, weight: 3, opacity: 0.7}).addTo(polylineLayer);
        }
    });

    if (bounds.length > 0) map.fitBounds(bounds, {padding: [50, 50]});
}

// show only one day on the map when click on the day tab 
function showDay(jourId, btn){
    if(!map) return;
    clearMap();
    document.querySelectorAll('.map-tab').forEach(b=>b.classList.remove('active'));
    if(btn) btn.classList.add('active');

    const day = DAYS.find(d=>d.id===jourId);
    if (!day) return;

    const bounds = [];
    const path = [];
    
    day.places.forEach((p, i) => {
        if (!p.lat || !p.lng) return;
        const pos = [p.lat, p.lng];
        
        const icon = L.divIcon({
            className: 'custom-div-icon',
            html: `<div class='marker-pin'></div><span>${i+1}</span>`,
            iconSize: [30, 42],
            iconAnchor: [15, 42]
        });

        L.marker(pos, {icon: icon}).addTo(markerLayer).bindPopup(`<b>${p.nom}</b>`);
        
        path.push(pos);
        bounds.push(pos);
    });

    if (path.length > 1) {
        L.polyline(path, {color: '#6366f1', weight: 4, opacity: 1}).addTo(polylineLayer);
    }

    if (bounds.length > 0) map.fitBounds(bounds, {padding: [50, 50]});
}

window.addEventListener('load', initMap);

/* ── Edit mode ── */

//
function toggleEdit(){
  const wrap=document.getElementById('itinerary-wrap');
  const btn=document.getElementById('btn-edit');
  const editing=wrap.classList.toggle('edit-mode');
  btn.innerHTML=editing?'✅ Terminer':'✏️ Personnaliser';
}

/* ── Remove lieu ── */
function removeLieu(lieuId,jourId){
  if(!confirm('Retirer ce lieu ?'))return;
  fetch('{{ route("programme.supprimerLieu") }}',{
    method:'DELETE',
    headers:{'Content-Type':'application/json',
      'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,
      'Accept':'application/json'},
    body:JSON.stringify({lieu_id:lieuId,jour_id:jourId})
  }).then(r=>r.json()).then(d=>{
    if(d.success){
      const el=document.getElementById(`pr-${lieuId}-${jourId}`);
      if(el){el.style.opacity='0';el.style.transform='translateX(20px)';
        setTimeout(()=>{el.remove();},280);}
    }
  });
}

/* ── Selection form ── */
let selTotal=0,selCount=0;
const budget={{ $voyage->budget }};
function toggleSel(id,prix,el){
  const cb=el.querySelector('input');
  cb.checked=!cb.checked;
  el.classList.toggle('chosen',cb.checked);
  selTotal+=cb.checked?prix:-prix;
  selCount+=cb.checked?1:-1;
  document.getElementById('sel-used').textContent=Math.round(selTotal)+' €';
  document.getElementById('sel-count').textContent=selCount;
  const pct=Math.min(100,(selTotal/budget)*100);
  const bar=document.getElementById('sel-bar');
  if(bar){bar.style.width=pct+'%';bar.style.background=pct>90?'var(--danger)':pct>70?'var(--warning)':'var(--accent)';}
  const sbtn=document.getElementById('sel-btn');
  if(sbtn)sbtn.disabled=selCount===0;
}
</script>
@endpush