@extends('layouts.admin')
les leix
@section('title', 'Gérer les lieux')

@section('admin_content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
    <div>
        <h1 style="font-family:'Playfair Display', serif; font-size:2rem; margin-bottom:8px;">📍 Gestion des Lieux</h1>
        <p style="color:var(--text-secondary);">Gérez les destinations et les points d'intérêt disponibles sur la plateforme.</p>
    </div>
    <a href="{{ route('admin.lieux.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i> Ajouter un lieu
    </a>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:var(--surface-dim); text-align:left; font-size:0.85rem; color:var(--text-muted);">
                <th style="padding:16px 24px;">Nom</th>
                <th style="padding:16px 24px;">Destination</th>
                <th style="padding:16px 24px;">Catégorie</th>
                <th style="padding:16px 24px;">Prix</th>
                <th style="padding:16px 24px;">Statut</th>
                <th style="padding:16px 24px; text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lieux as $lieu)
            <tr style="border-bottom:1px solid var(--border-light); font-size:0.95rem;">
                <td style="padding:16px 24px; font-weight:600; color:var(--accent);">{{ $lieu->nom }}</td>
                <td style="padding:16px 24px; color:var(--text-secondary);">{{ $lieu->destination }}</td>
                <td style="padding:16px 24px;">
                    <span class="badge-cat cat-{{ $lieu->categorie }}">{{ ucfirst($lieu->categorie) }}</span>
                </td>
                <td style="padding:16px 24px; color:var(--success); font-weight:700;">
                    {{ $lieu->prix == 0 ? 'Gratuit' : $lieu->prix.' €' }}
                </td>
                <td style="padding:16px 24px;">
                    @if($lieu->est_actif)
                        <span style="color:var(--success); font-weight:600; font-size:0.85rem;">Actif</span>
                    @else
                        <span style="color:var(--danger); font-weight:600; font-size:0.85rem;">Inactif</span>
                    @endif
                </td>
                <td style="padding:16px 24px; text-align:right;">
                    <div style="display:flex; gap:8px; justify-content:flex-end;">
                        <a href="{{ route('admin.lieux.edit', $lieu) }}" class="btn btn-ghost btn-sm" title="Modifier">
                            <i data-lucide="edit-2" style="width:16px; height:16px;"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.lieux.toggle', $lieu) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-ghost btn-sm" title="{{ $lieu->est_actif ? 'Désactiver' : 'Activer' }}">
                                <i data-lucide="{{ $lieu->est_actif ? 'eye-off' : 'eye' }}" style="width:16px; height:16px;"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.lieux.destroy', $lieu) }}"
                            onsubmit="return confirm('Supprimer {{ $lieu->nom }} ?')"
                            style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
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
    {{ $lieux->links() }}
</div>
@endsection