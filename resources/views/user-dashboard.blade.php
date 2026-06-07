user dashboard 
@extends('layouts.dashboard')

@section('title', 'Tableau de Bord')

@push('styles')
<style>
    /* Dashboard Header */
    .dash-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .dash-welcome h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        margin-bottom: 8px;
    }

    .dash-welcome p {
        color: var(--text-secondary);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-card-new {
        background: white;
        padding: 24px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        border: 1px solid var(--border-light);
        display: flex;
        flex-direction: column;
        gap: 16px;
        transition: var(--transition);
    }

    .stat-card-new:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .stat-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .icon-blue { background: #eff6ff; color: #3b82f6; }
    .icon-purple { background: #f5f3ff; color: #8b5cf6; }
    .icon-green { background: #ecfdf5; color: #10b981; }
    .icon-orange { background: #fff7ed; color: #f59e0b; }

    .stat-value {
        font-size: 2.25rem;
        font-weight: 800;
        font-family: 'Playfair Display', serif;
    }

    .stat-label-new {
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Layout Sections */
    .dashboard-sections {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
    }

    @media (max-width: 1200px) {
        .dashboard-sections {
            grid-template-columns: 1fr;
        }
    }

    .section-box {
        background: white;
        border-radius: 20px;
        padding: 32px;
        box-shadow: var(--shadow);
        border: 1px solid var(--border-light);
        margin-bottom: 32px;
    }

    .section-box h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Trip Cards */
    .trip-list-item {
        display: flex;
        gap: 20px;
        padding: 16px;
        border-radius: 16px;
        border: 1px solid var(--border-light);
        margin-bottom: 16px;
        transition: var(--transition);
        text-decoration: none;
        color: inherit;
    }

    .trip-list-item:hover {
        background: var(--border-light);
        transform: translateX(5px);
    }

    .trip-item-img {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--accent), #a78bfa);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
    }

    .trip-item-info {
        flex: 1;
    }

    .trip-item-info h4 {
        font-size: 1.1rem;
        margin-bottom: 4px;
    }

    .trip-item-meta {
        font-size: 0.85rem;
        color: var(--text-secondary);
        display: flex;
        gap: 12px;
    }

    /* Activity Feed */
    .activity-feed {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        position: relative;
    }

    .activity-item::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 28px;
        bottom: -12px;
        width: 2px;
        background: var(--border-light);
    }

    .activity-item:last-child::before {
        display: none;
    }

    .activity-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: white;
        border: 2px solid var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        z-index: 1;
    }

    .activity-content {
        flex: 1;
    }

    .activity-text {
        font-size: 0.9rem;
        margin-bottom: 2px;
    }

    .activity-time {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    /* Glass Action Card */
    .action-card {
        background: linear-gradient(135deg, #0f172a 0%, #312e81 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }

    .action-card::after {
        display: none;
    }

    .action-card h4 {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        margin-bottom: 12px;
    }

    .action-card p {
        opacity: 0.8;
        margin-bottom: 24px;
        max-width: 250px;
    }
</style>
@endpush

@section('dashboard_content')
    <!-- Header -->
    <header class="dash-header">
        <div class="dash-welcome">
            <h1>{{ __('Bonjour') }}, {{ auth()->user()->name }}</h1>
            <p>{{ __('C\'est un excellent jour pour préparer votre prochaine aventure.') }}</p>
        </div>
        <div class="dash-actions">
            <a href="{{ route('voyage.create') }}" class="btn btn-primary btn-lg">
                <i data-lucide="plus"></i> {{ __('New Trip') }}
            </a>
        </div>
    </header>
    

    <!-- Stats Grid -->
    <section class="stats-grid">
        <div class="stat-card-new animate-in">
            <div class="stat-head">
                <span class="stat-label-new">{{ __('Total Trips') }}</span>
                <div class="stat-icon-box icon-blue"><i data-lucide="map"></i></div>
            </div>
            <div class="stat-value">{{ $stats['total_trips'] }}</div>
        </div>
        <div class="stat-card-new animate-in" style="animation-delay: 0.1s;">
            <div class="stat-head">
                <span class="stat-label-new">{{ __('Travel Days') }}</span>
                <div class="stat-icon-box icon-purple"><i data-lucide="calendar"></i></div>
            </div>
            <div class="stat-value">{{ $stats['total_days'] }}</div>
        </div>
        <div class="stat-card-new animate-in" style="animation-delay: 0.2s;">
            <div class="stat-head">
                <span class="stat-label-new">{{ __('Destinations') }}</span>
                <div class="stat-icon-box icon-green"><i data-lucide="globe"></i></div>
            </div>
            <div class="stat-value">{{ $stats['destinations'] }}</div>
        </div>
        <div class="stat-card-new animate-in" style="animation-delay: 0.3s;">
            <div class="stat-head">
                <span class="stat-label-new">{{ __('Shares') }}</span>
                <div class="stat-icon-box icon-orange"><i data-lucide="heart"></i></div>
            </div>
            <div class="stat-value">{{ $stats['shared_trips'] }}</div>
        </div>
    </section>

    <!-- Two Column Sections -->
    <div class="dashboard-sections">
        <!-- Left Column: Recent Trips -->
        <div class="left-col">
            <div class="section-box animate-in">
                <h3>
                    {{ __('Recent Trips') }}
                    <a href="{{ route('voyage.index') }}" class="btn btn-ghost btn-sm">{{ __('See all') }}</a>
                </h3>
                
                @if($voyages->isEmpty())
                    <div class="text-center py-10">
                        <i data-lucide="map-pin" style="width: 48px; height: 48px; margin: 0 auto 16px; color: var(--text-muted);"></i>
                        <p>{{ __('Vous n\'avez pas encore de voyage planifié.') }}</p>
                        <a href="{{ route('voyage.create') }}" class="btn btn-outline btn-sm mt-4">{{ __('Commencer maintenant') }}</a>
                    </div>
                @else
                    <div class="trip-list">
                        @foreach($voyages->take(3) as $voyage)
                            <a href="{{ $voyage->programmeVisite ? route('programme.show', $voyage) : route('voyage.show', $voyage) }}" class="trip-list-item">
                                <div class="trip-item-img">
                                    {{ mb_substr($voyage->destination, 0, 1) }}
                                </div>
                                <div class="trip-item-info">
                                    <h4>{{ $voyage->destination }}</h4>
                                    <div class="trip-item-meta">
                                        <span style="display:flex;align-items:center;gap:4px;"><i data-lucide="calendar" style="width:14px;height:14px;"></i> {{ $voyage->nombre_jours }} {{ __('jours') }}</span>
                                        <span style="display:flex;align-items:center;gap:4px;"><i data-lucide="banknote" style="width:14px;height:14px;"></i> {{ number_format($voyage->budget, 0, ',', ' ') }} €</span>
                                        <span style="display:flex;align-items:center;gap:4px;"><i data-lucide="tag" style="width:14px;height:14px;"></i> {{ __($voyage->type_voyage) }}</span>
                                    </div>
                                </div>
                                <div class="trip-item-arrow">
                                    <i data-lucide="chevron-right"></i>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Quick Action Banner -->
            <div class="action-card animate-in">
                <i data-lucide="compass" style="position: absolute; right: -20px; bottom: -20px; width: 200px; height: 200px; opacity: 0.1; transform: rotate(-15deg); color: white; stroke-width: 1; pointer-events: none;"></i>
                <div style="position: relative; z-index: 2;">
                    <h4>{{ __('Need inspiration?') }}</h4>
                    <p>{{ __('Explore community shared itineraries.') }}</p>
                    <a href="{{ route('community.index') }}" class="btn btn-primary">{{ __('Explore destinations') }}</a>
                </div>
            </div>
        </div>

        
    </div>
@endsection
