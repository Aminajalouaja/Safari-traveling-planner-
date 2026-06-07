@php
    $cat      = $lieu->categorie ?? 'loisir';
    $imgQuery = urlencode($lieu->nom . ' ' . $voyage->destination);
    $imgUrl   = $lieu->image_url
        ?? 'https://source.unsplash.com/144x144/?' . $imgQuery . '&sig=' . $lieu->id;
    $isRest   = isset($isRestaurant) && $isRestaurant;
@endphp

<div class="lieu-row" id="lieu-row-{{ $lieu->id }}-{{ $jour->id }}">

    {{-- Photo --}}
    <div class="lieu-img-wrap">
        <img src="{{ $imgUrl }}"
             class="lieu-img"
             alt="{{ $lieu->nom }}"
             onerror="this.src='https://source.unsplash.com/144x144/?travel,{{ urlencode($cat) }}'">
        <div class="lieu-num">{{ $ordre }}</div>
    </div>

    {{-- Info --}}
    <div class="lieu-body">
        <h4>{{ $lieu->nom }}</h4>
        <div class="lieu-meta">
            <span class="badge badge-{{ $cat }}">{{ ucfirst($cat) }}</span>
            @if($lieu->horaire_ouverture)
                <span style="font-size:0.78rem; color:var(--gray-text);">
                    🕐 {{ $lieu->horaire_ouverture }}
                    @if($lieu->horaire_fermeture) — {{ $lieu->horaire_fermeture }} @endif
                </span>
            @endif
        </div>
        @if($lieu->description)
        <div class="lieu-desc">{{ Str::limit($lieu->description, 90) }}</div>
        @endif
    </div>

    {{-- Right: price + actions --}}
    <div class="lieu-right">
        <div class="price-tag {{ $lieu->prix > 0 ? 'paid' : '' }}">
            {{ $lieu->prix == 0 ? 'Gratuit' : number_format($lieu->prix, 0, ',', ' ').' €' }}
        </div>

        <div class="lieu-actions">
            @if($isRest)
                <a href="https://www.tripadvisor.fr/Search?q={{ urlencode($lieu->nom . ' ' . $voyage->destination) }}"
                   target="_blank" class="btn-book tripadvisor">Réserver</a>
            @elseif(!empty($lieu->site_web))
                <a href="{{ $lieu->site_web }}" target="_blank" class="btn-book web">Site officiel</a>
            @endif

            <button class="btn-remove" title="Retirer"
                    onclick="supprimerLieu({{ $lieu->id }}, {{ $jour->id }})">🗑</button>
        </div>
    </div>

</div>