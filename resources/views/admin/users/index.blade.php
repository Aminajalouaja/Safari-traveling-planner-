@extends('layouts.admin')
see users 

@section('title', 'Gestion des Utilisateurs')

@section('admin_content')
    <div style="margin-bottom:32px;">
        <h1 style="font-family:'Playfair Display', serif; font-size:2rem; margin-bottom:8px;">👥 Gestion des Utilisateurs</h1>
        <p style="color:var(--text-secondary);">Supervisez et gérez les comptes utilisateurs de la plateforme.</p>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:var(--surface-dim); text-align:left; font-size:0.85rem; color:var(--text-muted);">
                    <th style="padding:16px 24px;">Utilisateur</th>
                    <th style="padding:16px 24px;">Rôle</th>
                    <th style="padding:16px 24px;">Date d'inscription</th>
                    <th style="padding:16px 24px;">Statut</th>
                    <th style="padding:16px 24px; text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr style="border-bottom:1px solid var(--border-light); font-size:0.95rem;">
                        <td style="padding:16px 24px;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:36px; height:36px; background:var(--accent); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;">{{ $user->name }}</div>
                                    <div style="font-size:0.75rem; color:var(--text-secondary);">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="padding:16px 24px;">
                            <span style="font-size:0.8rem; font-weight:700; text-transform:uppercase;">{{ $user->role }}</span>
                        </td>
                        <td style="padding:16px 24px; color:var(--text-secondary);">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td style="padding:16px 24px;">
                            @if($user->role === 'blocked')
                                <span style="display:inline-flex; align-items:center; gap:4px; color:var(--danger); font-weight:600; font-size:0.85rem;">
                                    <i data-lucide="shield-off" style="width:14px; height:14px;"></i> Bloqué
                                </span>
                            @else
                                <span style="display:inline-flex; align-items:center; gap:4px; color:var(--success); font-weight:600; font-size:0.85rem;">
                                    <i data-lucide="shield-check" style="width:14px; height:14px;"></i> Actif
                                </span>
                            @endif
                        </td>
                        <td style="padding:16px 24px; text-align:right;">
                            <form method="POST" action="{{ route('admin.users.block', $user) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn {{ $user->role === 'blocked' ? 'btn-success' : 'btn-danger' }} btn-sm">
                                    {{ $user->role === 'blocked' ? 'Débloquer' : 'Bloquer' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div style="margin-top:24px;">
        {{ $users->links() }}
    </div>
@endsection