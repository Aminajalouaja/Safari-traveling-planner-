@extends('layouts.admin')

@section('title', 'Admin Dashboard')
dash

@section('admin_content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
        <div>
            <h1 style="font-family:'Playfair Display', serif; font-size:2rem; margin-bottom:8px;">Panel d'Administration</h1>
            <p style="color:var(--text-secondary);">Aperçu global de l'activité de la plateforme.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid-4" style="gap:24px; margin-bottom:40px;">
        <div class="card" style="padding:24px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted);">UTILISATEURS</span>
                <i data-lucide="users" style="color:var(--accent);"></i>
            </div>
            <div style="font-size:2rem; font-weight:800; font-family:'Playfair Display', serif;">{{ $stats['total_users'] }}</div>
        </div>
        <div class="card" style="padding:24px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted);">LIEUX</span>
                <i data-lucide="map-pin" style="color:#10b981;"></i>
            </div>
            <div style="font-size:2rem; font-weight:800; font-family:'Playfair Display', serif;">{{ $stats['total_lieux'] }}</div>
        </div>
        <div class="card" style="padding:24px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted);">VOYAGES</span>
                <i data-lucide="plane" style="color:#f59e0b;"></i>
            </div>
            <div style="font-size:2rem; font-weight:800; font-family:'Playfair Display', serif;">{{ $stats['total_voyages'] }}</div>
        </div>
        <div class="card" style="padding:24px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted);">ALERTS</span>
                <i data-lucide="alert-triangle" style="color:var(--danger);"></i>
            </div>
            <div style="font-size:2rem; font-weight:800; font-family:'Playfair Display', serif;">{{ $stats['lieux_inactifs'] }}</div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1.5fr; gap:32px;">
        <!-- New Users -->
        <div class="card" style="padding:32px;">
            <h3 style="font-family:'Playfair Display', serif; font-size:1.4rem; margin-bottom:24px;">Derniers inscrits</h3>
            <div style="display:flex; flex-direction:column; gap:16px;">
                @foreach($recentUsers as $user)
                    <div style="display:flex; align-items:center; gap:12px; padding-bottom:16px; border-bottom:1px solid var(--border-light);">
                        <div style="width:40px; height:40px; background:var(--surface-dim); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600;">{{ $user->name }}</div>
                            <div style="font-size:0.75rem; color:var(--text-secondary);">Rejoint {{ $user->created_at->diffForHumans() }}</div>
                        </div>
                        <span style="font-size:0.75rem; color:var(--text-muted);">{{ $user->email }}</span>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm" style="width:100%; margin-top:20px;">Gérer les utilisateurs</a>
        </div>

        <!-- Recent Voyages -->
        <div class="card" style="padding:32px;">
            <h3 style="font-family:'Playfair Display', serif; font-size:1.4rem; margin-bottom:24px;">Activité des voyages</h3>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left; border-bottom:2px solid var(--border-light); font-size:0.8rem; color:var(--text-muted);">
                        <th style="padding:12px 0;">Destination</th>
                        <th>Voyageur</th>
                        <th>Budget</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentVoyages as $voyage)
                        <tr style="border-bottom:1px solid var(--border-light); font-size:0.9rem;">
                            <td style="padding:16px 0; font-weight:600;">{{ $voyage->destination }}</td>
                            <td>{{ $voyage->user->name }}</td>
                            <td>{{ number_format($voyage->budget, 0, ',', ' ') }} €</td>
                            <td style="color:var(--text-muted);">{{ $voyage->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection