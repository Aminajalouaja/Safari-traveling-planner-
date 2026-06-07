@extends('layouts.app')
@section('title', __('Inspirations — Découvrez les voyages de la communauté'))
@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* ═══════════════════════════════════════
       INSPIRATIONS FEED — SAFARI PREMIUM
       ═══════════════════════════════════════ */

    .inspo-page {
        font-family: 'Outfit', 'Inter', sans-serif;
        background: #f8fafc;
        min-height: 80vh;
    }

    /* ── HERO BANNER ── */
    .inspo-hero {
        position: relative;
        background: #0b0f19;
        padding: 100px 32px 80px;
        text-align: center;
        color: white;
        overflow: hidden;
        border-radius: 0 0 40px 40px;
        margin-bottom: 60px;
    }

    .inspo-hero::before {
        content: 'EXPLORE';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: clamp(5rem, 16vw, 14rem);
        font-weight: 900;
        color: rgba(141, 251, 59, 0.03);
        letter-spacing: 0.08em;
        text-transform: uppercase;
        pointer-events: none;
        user-select: none;
        white-space: nowrap;
    }

    .inspo-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(141, 251, 59, 0.12);
        border: 1px solid rgba(141, 251, 59, 0.25);
        color: #8dfb3b;
        padding: 8px 22px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 24px;
        backdrop-filter: blur(8px);
    }

    .inspo-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.2rem, 5vw, 3.5rem);
        font-weight: 800;
        margin-bottom: 16px;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    .inspo-hero h1 span {
        background: linear-gradient(135deg, #ffffff 40%, #8dfb3b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .inspo-hero p {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.6);
        max-width: 560px;
        margin: 0 auto;
        line-height: 1.65;
    }

    /* Floating decorative orbs */
    .inspo-hero .orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(60px);
        opacity: 0.3;
    }
    .inspo-hero .orb-1 {
        width: 300px; height: 300px;
        background: #8dfb3b;
        top: -80px; right: -60px;
    }
    .inspo-hero .orb-2 {
        width: 200px; height: 200px;
        background: #6366f1;
        bottom: -60px; left: 10%;
    }

    /* ── CONTENT AREA ── */
    .inspo-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px 80px;
    }

    /* ── CARD GRID ── */
    .inspo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 28px;
    }

    @media (max-width: 420px) {
        .inspo-grid { grid-template-columns: 1fr; }
    }

    /* ── CARD ── */
    .inspo-card {
        position: relative;
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        color: inherit;
        transition: transform 0.35s cubic-bezier(.4,0,.2,1),
                    box-shadow 0.35s cubic-bezier(.4,0,.2,1),
                    border-color 0.35s ease;
    }

    .inspo-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 56px rgba(15, 23, 42, 0.1),
                    0 0 0 1px rgba(141, 251, 59, 0.35);
        border-color: rgba(141, 251, 59, 0.4);
    }

    /* Cover image area */
    .inspo-card-cover {
        position: relative;
        height: 220px;
        overflow: hidden;
    }

    .inspo-card-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .inspo-card:hover .inspo-card-cover img {
        transform: scale(1.08);
    }

    .inspo-card-cover::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top,
            rgba(11, 15, 25, 0.75) 0%,
            rgba(11, 15, 25, 0.25) 50%,
            transparent 100%);
        pointer-events: none;
    }

    /* Destination title on the image */
    .inspo-card-destination {
        position: absolute;
        bottom: 16px;
        left: 20px;
        z-index: 2;
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 800;
        color: #ffffff;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        line-height: 1.2;
    }

    /* Type badge on the image */
    .inspo-card-type {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 2;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        color: #0f172a;
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }

    /* Card body */
    .inspo-card-body {
        padding: 22px 24px 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* User row */
    .inspo-card-user {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .inspo-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #8dfb3b, #55b210);
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(141, 251, 59, 0.25);
    }

    .inspo-user-info {
        display: flex;
        flex-direction: column;
    }

    .inspo-username {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
    }

    .inspo-user-sub {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    /* Meta pills */
    .inspo-card-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .inspo-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #475569;
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .inspo-meta-pill i {
        width: 14px;
        height: 14px;
        color: #8dfb3b;
    }

    /* Share note */
    .inspo-card-note {
        font-size: 0.88rem;
        color: #64748b;
        font-style: italic;
        line-height: 1.55;
        border-left: 3px solid #8dfb3b;
        padding-left: 14px;
        margin-top: auto;
    }

    /* Bottom CTA indicator */
    .inspo-card-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px 0;
        border-top: 1px solid #f1f5f9;
        margin: 0 -24px;
        padding-left: 24px;
        padding-right: 24px;
    }

    .inspo-cta-text {
        font-size: 0.82rem;
        font-weight: 700;
        color: #55b210;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.2s ease;
    }

    .inspo-card:hover .inspo-cta-text {
        gap: 10px;
    }

    .inspo-cta-text i {
        width: 16px;
        height: 16px;
    }

    .inspo-date {
        font-size: 0.72rem;
        color: #94a3b8;
        font-weight: 500;
    }

    /* ── EMPTY STATE ── */
    .inspo-empty {
        text-align: center;
        padding: 80px 24px;
        background: white;
        border-radius: 24px;
        border: 2px dashed #e2e8f0;
    }

    .inspo-empty-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(141,251,59,0.15), rgba(141,251,59,0.05));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 2.4rem;
    }

    .inspo-empty h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .inspo-empty p {
        color: #64748b;
        font-size: 1rem;
        margin-bottom: 28px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .inspo-empty .btn-primary {
        background: #8dfb3b;
        color: #0f172a;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: 700;
        border: none;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(141,251,59,0.25);
        transition: all 0.3s ease;
    }

    .inspo-empty .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(141,251,59,0.35);
    }

    /* ── PAGINATION ── */
    .inspo-pagination {
        margin-top: 48px;
        display: flex;
        justify-content: center;
    }

    /* ── ANIMATIONS ── */
    @keyframes inspoFadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .inspo-animate {
        animation: inspoFadeUp 0.5s ease forwards;
    }
</style>

@endpush

@section('content')
<div class="inspo-page">

    {{-- ── HERO BANNER ── --}}
    <div class="inspo-hero inspo-animate">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>

        <div class="inspo-hero-badge">
            <i data-lucide="compass" style="width:14px;height:14px;"></i>
            {{ __('Community') }}
        </div>
        <h1><span>{{ __('Inspirations de la communauté') }}</span></h1>
        <p>{{ __("Découvrez les itinéraires créés et partagés par d'autres voyageurs. Trouvez l'inspiration pour votre prochaine aventure.") }}</p>
    </div>

    {{-- ── CONTENT ── --}}
    <div class="inspo-container">

        @if($plans->isEmpty())
            {{-- EMPTY STATE --}}
            <div class="inspo-empty inspo-animate">
                <div class="inspo-empty-icon">🌱</div>
                <h2>{{ __('Soyez le premier à partager !') }}</h2>
                <p>{{ __('Il n\'y a pas encore d\'itinéraires partagés publiquement.') }}</p>
                @auth
                    <a href="{{ route('voyage.index') }}" class="btn-primary">
                        <i data-lucide="share-2" style="width:18px;height:18px;"></i>
                        {{ __('Partager un de mes voyages') }}
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i data-lucide="user-plus" style="width:18px;height:18px;"></i>
                        {{ __('Rejoindre la communauté') }}
                    </a>
                @endauth
            </div>

        @else
            {{-- CARDS GRID --}}
            <div class="inspo-grid">
                @foreach($plans as $index => $plan)
                    <a href="{{ route('community.show', $plan) }}"
                       class="inspo-card inspo-animate"
                       style="animation-delay: {{ ($index % 9) * 0.07 }}s">

                        {{-- Cover Image --}}
                        <div class="inspo-card-cover">
                            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=800&auto=format&fit=crop"
                                 alt="{{ $plan->destination }}"
                                 loading="lazy"
                                 onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop'">
                            <div class="inspo-card-type">{{ __($plan->type_voyage) }}</div>
                            <div class="inspo-card-destination">{{ $plan->destination }}</div>
                        </div>

                        {{-- Body --}}
                        <div class="inspo-card-body">
                            {{-- User --}}
<div class="inspo-card-user">
    <div class="inspo-avatar">
        {{ mb_substr($plan->user->name, 0, 1) }}
    </div>

    <div class="inspo-user-info">
        <span class="inspo-username">
            {{ $plan->user->name }}
        </span>

        <span class="inspo-user-sub">
            {{ $plan->shared_at 
                ? \Carbon\Carbon::parse($plan->shared_at)->diffForHumans() 
                : '' }}
        </span>
    </div>
</div>

{{-- Meta pills --}}
<div class="inspo-card-meta">
    <span class="inspo-meta-pill">
        <i data-lucide="calendar-days"></i>
        {{ $plan->nombre_jours }} {{ __('jours') }}
    </span>

    <span class="inspo-meta-pill">
        <i data-lucide="wallet"></i>
        {{ number_format($plan->budget, 0, ',', ' ') }} €
    </span>
</div>

{{-- Share note --}}
@if($plan->share_note)
    <div class="inspo-card-note">
        "{{ Str::limit($plan->share_note, 90) }}"
    </div>
@endif

{{-- CTA --}}
<div class="inspo-card-cta">
    <span class="inspo-cta-text">
        {{ __('Voir l\'itinéraire') }}
        <i data-lucide="arrow-right"></i>
    </span>

    @if($plan->shared_at)
        <span class="inspo-date">
            {{ \Carbon\Carbon::parse($plan->shared_at)->isoFormat('D MMM YYYY') }}
        </span>
    @endif
</div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="inspo-pagination">
                {{ $plans->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
