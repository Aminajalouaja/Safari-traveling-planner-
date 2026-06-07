@extends('layouts.admin')

@section('title', 'Gérer les activités')
add activites
@section('admin_content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
    <div>
        <h1 style="font-family:'Playfair Display', serif; font-size:2rem; margin-bottom:8px;">🎯 Gestion des Activités</h1>
        <p style="color:var(--text-secondary);">Gérez les activités suggérées aux utilisateurs.</p>
    </div>
    <a href="{{ route('admin.activites.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i> Ajouter une activité
    </a>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:var(--surface-dim); text-align:left; font-size:0.85rem; color:var(--text-muted);">
                <th style="padding:16px 24px;">Nom</th>
                <th style="padding:16px 24px;">Destination</th>
                <th style="padding:16px 24px;">Type</th>
                <th style="padding:16px 24px;">Prix</th>
                <th style="padding:16px 24px; text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activites as $activite)
            <tr style="border-bottom:1px solid var(--border-light); font-size:0.95rem;">
                <td style="padding:16px 24px; font-weight:600; color:var(--accent);">{{ $activite->nom }}</td>
                <td style="padding:16px 24px; color:var(--text-secondary);">{{ $activite->destination }}</td>
                <td style="padding:16px 24px;">
                    <span style="font-size:0.8rem; font-weight:700; text-transform:uppercase; color:var(--text-muted);">{{ $activite->type }}</span>
                </td>
                <td style="padding:16px 24px; color:var(--success); font-weight:700;">
                    {{ $activite->prix == 0 ? 'Gratuit' : $activite->prix.' €' }}
                </td>
                
                
                <td style="padding:16px 24px; text-align:right;">
                    <div style="display:flex; gap:8px; justify-content:flex-end;">
                        <a href="{{ route('admin.activites.edit', $activite) }}" class="btn btn-ghost btn-sm">
                            <i data-lucide="edit-2" style="width:16px; height:16px;"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.activites.destroy', $activite) }}"
                            onsubmit="return confirm('Supprimer {{ $activite->nom }} ?')"
                            style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i data-lucide="trash-2" style="width:16px; height:16px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div style="margin-top:24px;">
    {{ $activites->links() }}
</div>
@endsection
