@extends('layouts.app')

@push('styles')
<style>
    :root {
        --sidebar-width: 280px;
        --dashboard-bg: #f8fafc;
    }

    body {
        background-color: var(--dashboard-bg);
    }

    /* Layout wrapper */
    .dashboard-container {
        display: flex;
        min-height: calc(100vh - 68px);
        max-width: 100%;
        margin: 0;
        padding: 0 !important;
    }

    /* Sidebar */
    .dashboard-sidebar {
        width: var(--sidebar-width);
        background: white;
        border-right: 1px solid var(--border);
        padding: 32px 16px;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }

    @media (max-width: 992px) {
        .dashboard-sidebar {
            position: fixed;
            left: 0;
            top: 68px;
            bottom: 0;
            z-index: 999;
            transform: translateX(-100%);
            box-shadow: 10px 0 30px rgba(0,0,0,0.05);
        }
        .dashboard-sidebar.open {
            transform: translateX(0);
        }
    }

    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sidebar-link {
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

    .sidebar-link:hover {
        background: var(--border-light);
        color: var(--text);
    }

    .sidebar-link.active {
        background: rgba(99, 102, 241, 0.08);
        color: var(--accent);
        font-weight: 600;
    }

    .sidebar-icon {
        width: 20px;
        height: 20px;
    }

    /* Main Content */
    .dashboard-main {
        flex: 1;
        min-width: 0;
        padding: 40px;
        overflow-y: auto;
    }

    @media (max-width: 768px) {
        .dashboard-main {
            padding: 24px 16px;
        }
    }

    /* Sidebar Toggle Button (Mobile) */
    .sidebar-toggle-btn {
        display: none;
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--accent);
        color: white;
        border: none;
        box-shadow: var(--shadow-xl);
        z-index: 1000;
        cursor: pointer;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 992px) {
        .sidebar-toggle-btn { display: flex; }
    }
</style>
@endpush



@section('content')
<div class="dashboard-container">
    <aside class="dashboard-sidebar" id="dashboard-sidebar">
        <nav class="sidebar-nav">
            <a href="{{ route('user.dashboard') }}" class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="sidebar-icon"></i>
                <span>{{ __('Dashboard') }}</span>
            </a>
            <a href="{{ route('voyage.index') }}" class="sidebar-link {{ request()->routeIs('voyage.*') ? 'active' : '' }}">
                <i data-lucide="map" class="sidebar-icon"></i>
                <span>{{ __('Mon Voyages') }}</span>
            </a>
            <a href="{{ route('community.index') }}" class="sidebar-link {{ request()->routeIs('community.*') ? 'active' : '' }}">
                <i data-lucide="users" class="sidebar-icon"></i>
                <span>{{ __('Communauté') }}</span>
            </a>
            
            <div style="margin-top: 32px; padding-top: 16px; border-top: 1px solid var(--border-light);">
                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i data-lucide="user" class="sidebar-icon"></i>
                    <span>{{ __(' mon Profile') }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link" style="width: 100%; background: none; border: none; cursor: pointer; text-align: left;">
                        <i data-lucide="log-out" class="sidebar-icon"></i>
                        <span>{{ __('Déconnexion') }}</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <main class="dashboard-main">
        @yield('dashboard_content')
    </main>

    <button class="sidebar-toggle-btn" id="sidebar-toggle-trigger">
        <i data-lucide="menu"></i>
    </button>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trigger = document.getElementById('sidebar-toggle-trigger');
        const sidebar = document.getElementById('dashboard-sidebar');
        
        if (trigger && sidebar) {
            trigger.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('open');
                const icon = trigger.querySelector('i');
                if (sidebar.classList.contains('open')) {
                    trigger.innerHTML = '<i data-lucide="x"></i>';
                } else {
                    trigger.innerHTML = '<i data-lucide="menu"></i>';
                }
                lucide.createIcons();
            });

            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 992 && !sidebar.contains(e.target) && !trigger.contains(e.target)) {
                    sidebar.classList.remove('open');
                    trigger.innerHTML = '<i data-lucide="menu"></i>';
                    lucide.createIcons();
                }
            });
        }
    });
</script>
@endpush
