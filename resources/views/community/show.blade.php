@extends('layouts.app')
insperation details
@section('title', 'Inspiration — ' . $voyage->destination)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* ═══════════════════════════════════════════
       SAFARI — INSPIRATION DETAIL + COMMENTS
       ═══════════════════════════════════════════ */

    .show-page {
        font-family: 'Outfit', 'Inter', sans-serif;
        background: #f8fafc;
    }

    /* ── HERO BANNER ── */
    .show-hero {
        position: relative;
        padding: 120px 32px 80px;
        background: #0b0f19;
        color: white;
        overflow: hidden;
        border-radius: 0 0 40px 40px;
        margin-bottom: 48px;
    }

    .show-hero-bg {
        position: absolute;
        inset: 0;
        z-index: 1;
    }

    .show-hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.35;
        filter: saturate(1.1) brightness(0.85);
    }

    .show-hero-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom,
            rgba(11,15,25,0.5) 0%,
            rgba(11,15,25,0.92) 100%);
    }

    .show-hero-content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
    }

    .show-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(141, 251, 59, 0.12);
        border: 1px solid rgba(141, 251, 59, 0.25);
        color: #8dfb3b;
        padding: 7px 20px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 20px;
        backdrop-filter: blur(8px);
    }

    .show-hero-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.4rem, 6vw, 4rem);
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .show-hero-content h1 span {
        background: linear-gradient(135deg, #ffffff 40%, #8dfb3b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Meta badges */
    .show-meta-row {
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 32px;
    }

    .show-meta-badge {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.1);
        padding: 10px 20px;
        border-radius: 14px;
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255,255,255,0.85);
    }

    .show-meta-badge i {
        width: 18px;
        height: 18px;
        color: #8dfb3b;
    }

    /* Author row */
    .show-author {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }

    .show-author-avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #8dfb3b, #55b210);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
        color: #0f172a;
        border: 3px solid rgba(255,255,255,0.2);
        box-shadow: 0 4px 12px rgba(141,251,59,0.3);
    }

    .show-author-info {
        text-align: left;
    }

    .show-author-label {
        font-size: 0.75rem;
        color: rgba(255,255,255,0.5);
        font-weight: 500;
    }

    .show-author-name {
        font-size: 1rem;
        font-weight: 700;
        color: white;
    }

    /* Share note */
    .show-hero-note {
        max-width: 600px;
        margin: 28px auto 0;
        font-style: italic;
        font-size: 1.05rem;
        line-height: 1.6;
        color: rgba(255,255,255,0.6);
        border-left: 3px solid rgba(141,251,59,0.4);
        padding-left: 16px;
        text-align: left;
    }

    /* Floating orbs */
    .show-hero .orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(80px);
        opacity: 0.2;
    }
    .show-hero .orb-1 {
        width: 350px; height: 350px;
        background: #8dfb3b;
        top: -100px; right: -80px;
    }
    .show-hero .orb-2 {
        width: 250px; height: 250px;
        background: #6366f1;
        bottom: -80px; left: 5%;
    }

    /* ── MAIN LAYOUT ── */
    .show-layout {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px 80px;
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 48px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .show-layout {
            grid-template-columns: 1fr;
        }
    }

    /* ── TIMELINE SECTION ── */
    .timeline-section h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 32px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .timeline-section h2 i {
        width: 24px;
        height: 24px;
        color: #8dfb3b;
    }

    .day-timeline {
        position: relative;
        padding-left: 36px;
    }

    .day-timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #8dfb3b, #e2e8f0);
        border-radius: 2px;
    }

    .day-block {
        position: relative;
        margin-bottom: 44px;
    }

    .day-marker {
        position: absolute;
        left: -36px;
        top: 3px;
        width: 22px;
        height: 22px;
        background: #8dfb3b;
        border: 4px solid #f8fafc;
        border-radius: 50%;
        box-shadow: 0 0 0 2px rgba(141,251,59,0.3), 0 2px 8px rgba(141,251,59,0.2);
        z-index: 2;
    }

    .day-label {
        font-family: 'Playfair Display', serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 18px;
    }

    /* Place cards */
    .place-card {
        background: white;
        border-radius: 18px;
        padding: 0;
        margin-bottom: 14px;
        box-shadow: 0 2px 8px rgba(15,23,42,0.04);
        border: 1px solid #e2e8f0;
        display: flex;
        gap: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .place-card:hover {
        transform: translateX(6px);
        box-shadow: 0 8px 24px rgba(15,23,42,0.06);
        border-color: rgba(141,251,59,0.3);
    }

    .place-card-img {
        width: 110px;
        height: 110px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .place-card-body {
        padding: 16px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .place-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 6px;
    }

    .place-card-name {
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
    }

    .place-card-desc {
        font-size: 0.84rem;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 8px;
    }

    .place-card-footer {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 0.82rem;
        font-weight: 600;
        color: #55b210;
    }

    .place-card-footer span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .place-card-footer i {
        width: 14px;
        height: 14px;
    }

    /* Empty programme */
    .empty-programme {
        text-align: center;
        padding: 48px 24px;
        background: white;
        border-radius: 20px;
        border: 2px dashed #e2e8f0;
    }

    .empty-programme i {
        width: 48px;
        height: 48px;
        color: #94a3b8;
        margin: 0 auto 16px;
    }

    .empty-programme p {
        color: #64748b;
        font-size: 1rem;
    }

    /* ── COMMENTS HUB ── */
    .comments-section {
        position: sticky;
        top: 88px;
    }

    .comments-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .comments-title i {
        width: 22px;
        height: 22px;
        color: #8dfb3b;
    }

    .comments-container {
        background: #0f172a;
        border-radius: 24px;
        padding: 0;
        overflow: hidden;
        border: 1px solid rgba(141,251,59,0.1);
        box-shadow: 0 12px 40px rgba(15,23,42,0.12);
    }

    /* Header bar */
    .comments-header {
        padding: 18px 24px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .comments-header-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: white;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .comments-header-title .dot {
        width: 8px;
        height: 8px;
        background: #8dfb3b;
        border-radius: 50%;
        animation: pulse-dot 2s infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    .comments-count {
        font-size: 0.75rem;
        color: rgba(255,255,255,0.4);
        font-weight: 500;
    }

    /* Messages feed */
    .comments-feed {
        padding: 20px 24px;
        max-height: 520px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,0.1) transparent;
    }

    .comments-feed::-webkit-scrollbar {
        width: 4px;
    }
    .comments-feed::-webkit-scrollbar-track {
        background: transparent;
    }
    .comments-feed::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
    }

    /* Comment bubble */
    .comment-item {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .comment-item.is-mine {
        flex-direction: row-reverse;
    }

    .comment-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.8rem;
        flex-shrink: 0;
        color: #0f172a;
    }

    .comment-avatar.avatar-other {
        background: linear-gradient(135deg, #6366f1, #a78bfa);
        color: white;
    }

    .comment-avatar.avatar-mine {
        background: linear-gradient(135deg, #8dfb3b, #55b210);
    }

    .comment-bubble {
        max-width: 80%;
        padding: 14px 18px;
        border-radius: 18px;
        font-size: 0.88rem;
        line-height: 1.55;
        position: relative;
    }

    .bubble-other {
        background: rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.85);
        border-bottom-left-radius: 4px;
    }

    .bubble-mine {
        background: linear-gradient(135deg, rgba(141,251,59,0.15), rgba(141,251,59,0.08));
        border: 1px solid rgba(141,251,59,0.2);
        color: rgba(255,255,255,0.9);
        border-bottom-right-radius: 4px;
    }

    .comment-user-name {
        font-weight: 700;
        font-size: 0.75rem;
        margin-bottom: 4px;
        display: block;
    }

    .bubble-other .comment-user-name {
        color: #a78bfa;
    }

    .bubble-mine .comment-user-name {
        color: #8dfb3b;
    }

    .comment-time {
        font-size: 0.68rem;
        color: rgba(255,255,255,0.3);
        margin-top: 6px;
        display: block;
        text-align: right;
    }

    .comment-reply-btn {
        background: none;
        border: none;
        color: rgba(255,255,255,0.3);
        font-size: 0.7rem;
        cursor: pointer;
        padding: 2px 0 0;
        text-decoration: underline;
        transition: color 0.2s;
    }

    .comment-reply-btn:hover {
        color: #8dfb3b;
    }

    /* Reply thread */
    .comment-replies {
        margin-left: 48px;
        padding-left: 16px;
        border-left: 2px solid rgba(141,251,59,0.12);
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 8px;
    }

    .comment-replies .comment-bubble {
        max-width: 100%;
    }

    /* Empty comments */
    .comments-empty {
        text-align: center;
        padding: 48px 24px;
        color: rgba(255,255,255,0.3);
    }

    .comments-empty i {
        width: 44px;
        height: 44px;
        margin: 0 auto 14px;
        opacity: 0.3;
        display: block;
    }

    .comments-empty p {
        font-size: 0.88rem;
        line-height: 1.5;
    }

    /* Reply indicator */
    .reply-indicator {
        padding: 10px 24px;
        background: rgba(141,251,59,0.06);
        border-top: 1px solid rgba(141,251,59,0.1);
        display: none;
        justify-content: space-between;
        align-items: center;
        font-size: 0.78rem;
        color: rgba(255,255,255,0.5);
    }

    .reply-indicator.active {
        display: flex;
    }

    .reply-indicator strong {
        color: #8dfb3b;
    }

    .reply-cancel {
        background: none;
        border: none;
        color: rgba(255,255,255,0.3);
        cursor: pointer;
        padding: 4px;
        display: flex;
        align-items: center;
        transition: color 0.2s;
    }

    .reply-cancel:hover {
        color: #ef4444;
    }

    .reply-cancel i {
        width: 14px;
        height: 14px;
    }

    /* Input area */
    .comments-input-area {
        padding: 16px 24px 20px;
        border-top: 1px solid rgba(255,255,255,0.06);
        background: rgba(255,255,255,0.02);
    }

    .comments-form {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .comments-input {
        flex: 1;
        background: rgba(255,255,255,0.06);
        border: 1.5px solid rgba(255,255,255,0.08);
        border-radius: 14px;
        padding: 12px 18px;
        font-size: 0.88rem;
        color: white;
        outline: none;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .comments-input::placeholder {
        color: rgba(255,255,255,0.25);
    }

    .comments-input:focus {
        border-color: rgba(141,251,59,0.4);
        box-shadow: 0 0 0 3px rgba(141,251,59,0.08);
        background: rgba(255,255,255,0.08);
    }

    .comments-send-btn {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, #8dfb3b, #55b210);
        border: none;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
        color: #0f172a;
        box-shadow: 0 4px 12px rgba(141,251,59,0.25);
    }

    .comments-send-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 20px rgba(141,251,59,0.35);
    }

    .comments-send-btn i {
        width: 18px;
        height: 18px;
    }

    /* Login prompt */
    .comments-login {
        padding: 20px 24px;
        border-top: 1px solid rgba(255,255,255,0.06);
        text-align: center;
    }

    .comments-login a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255,255,255,0.5);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 10px 24px;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .comments-login a:hover {
        border-color: #8dfb3b;
        color: #8dfb3b;
        background: rgba(141,251,59,0.05);
    }

    .comments-login a i {
        width: 16px;
        height: 16px;
    }

    /* ── BACK LINK ── */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #55b210;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 24px;
        transition: gap 0.2s ease;
    }

    .back-link:hover {
        gap: 12px;
        color: #0f172a;
    }

    .back-link i {
        width: 18px;
        height: 18px;
    }

    /* ── ANIMATIONS ── */
    @keyframes showFadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .show-animate {
        animation: showFadeUp 0.5s ease forwards;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 768px) {
        .show-hero {
            padding: 80px 20px 50px;
        }
        .show-layout {
            padding: 0 20px 60px;
        }
        .comments-section {
            position: static;
        }
        .place-card {
            flex-direction: column;
        }
        .place-card-img {
            width: 100%;
            height: 160px;
        }
    }
</style>
@endpush

@section('content')
<div class="show-page">

    {{-- ── HERO BANNER ── --}}
    <div class="show-hero show-animate">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>

        <div class="show-hero-bg">
            @php $firstLieu = $voyage->lieux()->first(); @endphp
            <img src="{{ $firstLieu->image_url ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=1400&auto=format' }}"
                 alt="{{ $voyage->destination }}" loading="eager">
        </div>

        <div class="show-hero-content">
            <div class="show-hero-badge">
                <i data-lucide="globe" style="width:14px;height:14px;"></i>
                {{ __('Shared Plan') }}
            </div>

            <h1><span>{{ $voyage->destination }}</span></h1>

            <div class="show-meta-row">
                <div class="show-meta-badge">
                    <i data-lucide="calendar-days"></i>
                    {{ $voyage->nombre_jours }} {{ __('jours') }}
                </div>
                <div class="show-meta-badge">
                    <i data-lucide="wallet"></i>
                    {{ number_format($voyage->budget, 0, ',', ' ') }} €
                </div>
                <div class="show-meta-badge">
                    <i data-lucide="compass"></i>
                    {{ __($voyage->type_voyage) }}
                </div>
            </div>

            <div class="show-author">
                <div class="show-author-avatar">{{ mb_substr($voyage->user->name, 0, 1) }}</div>
                <div class="show-author-info">
                    <div class="show-author-label">{{ __('Proposed by') }}</div>
                    <div class="show-author-name">{{ $voyage->user->name }}</div>
                </div>
            </div>

            @if($voyage->share_note)
                <div class="show-hero-note">
                    "{{ $voyage->share_note }}"
                </div>
            @endif
        </div>
    </div>

    {{-- ── MAIN LAYOUT ── --}}
    <div class="show-layout">

        {{-- LEFT: ITINERARY TIMELINE --}}
        <div class="timeline-section show-animate" style="animation-delay: 0.15s;">
            <a href="{{ route('community.index') }}" class="back-link">
                <i data-lucide="arrow-left"></i>
                {{ __('Retour aux inspirations') }}
            </a>

            <h2>
                <i data-lucide="map-pin"></i>
                {{ __('Itinerary for') }} {{ $voyage->destination }}
            </h2>

            <div class="day-timeline">
                @if(!$programme || $programme->jours->isEmpty())
                    <div class="empty-programme show-animate">
                        <i data-lucide="alert-circle"></i>
                        <p>{{ __('Le programme détaillé n\'a pas encore été généré.') }}</p>
                    </div>
                @else
                    @foreach($programme->jours as $i => $jour)
                        <div class="day-block show-animate" style="animation-delay: {{ 0.2 + $i * 0.08 }}s;">
                            <div class="day-marker"></div>
                            <h3 class="day-label">{{ __('Day') }} {{ $jour->numero_jour }}</h3>

                            @forelse($jour->lieux as $lieu)
                                <div class="place-card">
                                    <img src="{{ $lieu->image_url ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=300&auto=format&fit=crop' }}"
                                         class="place-card-img"
                                         alt="{{ $lieu->nom }}"
                                         loading="lazy"
                                         onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=300&auto=format&fit=crop'">
                                    <div class="place-card-body">
                                        <div>
                                            <div class="place-card-top">
                                                <span class="place-card-name">{{ $lieu->nom }}</span>
                                                <span class="badge-cat cat-{{ $lieu->categorie }}" style="font-size:0.72rem;">{{ __($lieu->categorie) }}</span>
                                            </div>
                                            <p class="place-card-desc">{{ Str::limit($lieu->description, 120) }}</p>
                                        </div>
                                        <div class="place-card-footer">
                                            <span>
                                                <i data-lucide="tag"></i>
                                                {{ $lieu->prix == 0 ? __('Gratuit') : $lieu->prix.' €' }}
                                            </span>
                                            @if($lieu->horaire_ouverture)
                                                <span>
                                                    <i data-lucide="clock"></i>
                                                    {{ $lieu->horaire_ouverture }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #94a3b8; font-size: 0.9rem; font-style: italic;">{{ __('Détente ou exploration libre.') }}</p>
                            @endforelse
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- RIGHT: COMMENTS HUB --}}
        <div class="comments-section show-animate" style="animation-delay: 0.25s;">
            <h3 class="comments-title">
                <i data-lucide="message-circle"></i>
                {{ __('Discussion') }}
            </h3>

            <div class="comments-container">
                {{-- Header --}}
                <div class="comments-header">
                    <span class="comments-header-title">
                        <span class="dot"></span>
                        {{ __('Discussion') }}
                    </span>
                    @php
                        $rootComments = $voyage->comments()->whereNull('parent_id')->oldest()->get();
                        $totalComments = $voyage->comments()->count();
                    @endphp
                    <span class="comments-count">{{ $totalComments }} {{ __('messages') }}</span>
                </div>

                {{-- Feed --}}
                <div class="comments-feed" id="comments-feed">
                    @forelse($rootComments as $comment)
                        {{-- Root Comment --}}
                        <div class="comment-item {{ $comment->user_id === auth()->id() ? 'is-mine' : '' }}">
                            <div class="comment-avatar {{ $comment->user_id === auth()->id() ? 'avatar-mine' : 'avatar-other' }}">
                                {{ mb_substr($comment->user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="comment-bubble {{ $comment->user_id === auth()->id() ? 'bubble-mine' : 'bubble-other' }}">
                                    <span class="comment-user-name">{{ $comment->user->name }}</span>
                                    {{ $comment->content }}
                                    <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                @auth
                                    <button class="comment-reply-btn" onclick="setReply({{ $comment->id }}, '{{ addslashes($comment->user->name) }}')">
                                        {{ __('Reply') }}
                                    </button>
                                @endauth

                                {{-- Threaded Replies --}}
                                @if($comment->replies->count() > 0)
                                    <div class="comment-replies">
                                        @foreach($comment->replies as $reply)
                                            <div class="comment-item {{ $reply->user_id === auth()->id() ? 'is-mine' : '' }}">
                                                <div class="comment-avatar {{ $reply->user_id === auth()->id() ? 'avatar-mine' : 'avatar-other' }}" style="width:28px;height:28px;font-size:0.7rem;">
                                                    {{ mb_substr($reply->user->name, 0, 1) }}
                                                </div>
                                                <div class="comment-bubble {{ $reply->user_id === auth()->id() ? 'bubble-mine' : 'bubble-other' }}">
                                                    <span class="comment-user-name">{{ $reply->user->name }}</span>
                                                    {{ $reply->content }}
                                                    <span class="comment-time">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="comments-empty">
                            <i data-lucide="message-square"></i>
                            <p>{{ __('Aucun message. Posez une question au créateur !') }}</p>
                        </div>
                    @endforelse
                </div>

                {{-- Reply indicator --}}
                @auth
                    <div id="reply-indicator" class="reply-indicator">
                        <span>{{ __('Réponse à') }} <strong id="reply-user"></strong></span>
                        <button class="reply-cancel" onclick="cancelReply()">
                            <i data-lucide="x"></i>
                        </button>
                    </div>
                @endauth

                {{-- Input area --}}
                @auth
                    <div class="comments-input-area">
                        <form action="{{ route('comments.store', $voyage) }}" method="POST" class="comments-form">
                            @csrf
                            <input type="hidden" name="parent_id" id="parent_id" value="">
                            <input type="text"
                                   name="content"
                                   class="comments-input"
                                   placeholder="{{ __('Écrire un message...') }}"
                                   required
                                   autocomplete="off">
                            <button type="submit" class="comments-send-btn" title="{{ __('Post comment') }}">
                                <i data-lucide="send"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="comments-login">
                        <a href="{{ route('login') }}">
                            <i data-lucide="log-in"></i>
                            {{ __('Connectez-vous pour discuter') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // Scroll comments feed to bottom on load
    const feed = document.getElementById('comments-feed');
    if (feed) feed.scrollTop = feed.scrollHeight;

    function setReply(commentId, userName) {
        document.getElementById('parent_id').value = commentId;
        document.getElementById('reply-user').innerText = userName;
        const indicator = document.getElementById('reply-indicator');
        indicator.classList.add('active');
        document.querySelector('.comments-input').focus();
    }

    function cancelReply() {
        document.getElementById('parent_id').value = '';
        const indicator = document.getElementById('reply-indicator');
        indicator.classList.remove('active');
    }
</script>
@endpush
