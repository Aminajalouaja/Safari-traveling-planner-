@extends('layouts.app')

blog
@section('title', 'Blog — Conseils et Astuces de Voyage')
@push('styles')
<style>
    .page-header {
        text-align: center;
        padding: 80px 20px;
        background: var(--surface);
        border-bottom: 1px solid var(--border-light);
        margin: -32px -24px 40px;
    }
    .page-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        color: var(--text);
        margin-bottom: 16px;
    }
    .page-header p {
        font-size: 1.15rem;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
    }
    
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 32px;
    }
    
    .blog-card {
        background: var(--surface);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        transition: var(--transition);
        display: flex;
        flex-direction: column;
    }
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    .blog-img {
        height: 220px;
        background-color: #f1f5f9;
        object-fit: cover;
        width: 100%;
    }
    .blog-content {
        padding: 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .blog-category {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--accent);
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }
    .blog-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 12px;
        line-height: 1.3;
    }
    .blog-excerpt {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    .blog-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid var(--border-light);
        padding-top: 16px;
        font-size: 0.85rem;
        color: var(--text-muted);
    }
</style>
@endpush
@section('content')

<div class="page-header animate-in">
    <h1>Le Blog Safari</h1>
    <p>Conseils pratiques, guides de destinations et astuces pour voyager mieux et moins cher.</p>
</div>

<div class="blog-grid">
    <!-- Article: Website Creation -->
    <article class="blog-card animate-in animate-delay-1">
        <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Code" class="blog-img">
        <div class="blog-content">
            <span class="blog-category">Technique</span>
            <h2 class="blog-title">Comment nous avons créé Safari : Derrière les coulisses</h2>
            <p class="blog-excerpt">Découvrez les technologies et les choix de design qui ont permis de donner vie à cet outil de planification de voyage intelligent et intuitif.</p>
            <div class="blog-meta">
                <span>Par L'Équipe Safari</span>
                <span>14 Mai 2026</span>
            </div>
        </div>
    </article>

    <!-- Article 1 -->
    <article class="blog-card animate-in animate-delay-1">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Avion" class="blog-img">
        <div class="blog-content">
            <span class="blog-category">Astuces</span>
            <h2 class="blog-title">Comment trouver des vols pas chers en 2026</h2>
            <p class="blog-excerpt">Les techniques des experts pour dénicher les meilleurs tarifs, utiliser les alertes de prix et choisir le bon moment pour réserver.</p>
            <div class="blog-meta">
                <span>Par Lise Dubois</span>
                <span>8 Mai 2026</span>
            </div>
        </div>
    </article>

    <!-- Article 2 -->
    <article class="blog-card animate-in animate-delay-2">
        <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Dubaï" class="blog-img">
        <div class="blog-content">
            <span class="blog-category">Destinations</span>
            <h2 class="blog-title">3 jours à Dubaï : l'itinéraire parfait</h2>
            <p class="blog-excerpt">Que vous soyez en escale ou pour un court séjour, découvrez les incontournables de la ville du futur entre tradition et démesure.</p>
            <div class="blog-meta">
                <span>Par Thomas Martin</span>
                <span>2 Mai 2026</span>
            </div>
        </div>
    </article>

    <!-- Article 3 -->
    <article class="blog-card animate-in animate-delay-3">
        <img src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Café" class="blog-img">
        <div class="blog-content">
            <span class="blog-category">Budget</span>
            <h2 class="blog-title">Gérer son budget voyage sans se priver</h2>
            <p class="blog-excerpt">Voyager avec un petit budget ne signifie pas manger des pâtes tous les jours. Nos conseils pour se faire plaisir sans se ruiner.</p>
            <div class="blog-meta">
                <span>Par Emma Roux</span>
                <span>28 Avr 2026</span>
            </div>
        </div>
    </article>
</div>

@endsection
