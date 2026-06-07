
@extends('layouts.app')

@push('styles')
<style>
    :root {
        --sidebar-width: 280px;
        --admin-bg: #f1f5f9;
        --admin-accent: #0f172a;
    }

    body { background-color: var(--admin-bg); }

    .admin-container {
        display: flex;
        min-height: calc(100vh - 68px);
        max-width: 100%;
        margin: 0;
    }

    .admin-sidebar {
        width: var(--sidebar-width);
        background: white;
        border-right: 1px solid var(--border);
        padding: 32px 16px;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
    }

    .admin-nav { display: flex; flex-direction: column; gap: 6px; }
    
    .admin-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 12px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }
    .admin-link:hover { background: var(--border-light); color: var(--text); }
    .admin-link.active { background: var(--admin-accent); color: white; }

    .admin-main { flex: 1; padding: 40px; overflow-y: auto; }
</style>
@endpush

panel 

@section('content')
<div class="admin-container">
    <aside class="admin-sidebar">
        <nav class="admin-nav">
            <div style="padding: 0 16px 16px; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">{{ __('Menu Admin') }}</div>
            <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i> <span>{{ __('Tableau de bord') }}</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i data-lucide="users"></i> <span>{{ __('Utilisateurs') }}</span>
            </a>
            <a href="{{ route('admin.lieux.index') }}" class="admin-link {{ request()->routeIs('admin.lieux.*') ? 'active' : '' }}">
                <i data-lucide="map-pin"></i> <span>{{ __('Lieux') }}</span>
            </a>
            <a href="{{ route('admin.activites.index') }}" class="admin-link {{ request()->routeIs('admin.activites.*') ? 'active' : '' }}">
                <i data-lucide="activity"></i> <span>{{ __('Activités') }}</span>
            </a>
            
            <div style="margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border-light);">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-link" style="width: 100%; background: none; border: none; cursor: pointer;">
                        <i data-lucide="log-out"></i> <span>{{ __('Logout') }}</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <main class="admin-main">
        @yield('admin_content')
    </main>
</div>
@endsection
