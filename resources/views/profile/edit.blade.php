@extends('layouts.dashboard')
edit  profile
@section('title', 'Mon Profil')

@section('dashboard_content')
    <div class="dash-header">
        <div class="dash-welcome">
            <h1>👤 Mon Profil</h1>
            <p>Gérez vos informations personnelles et la sécurité de votre compte.</p>
        </div>
    </div>

    <div class="dashboard-sections" style="grid-template-columns: 1fr;">
        <!-- Profile Info -->
        <div class="section-box animate-in">
            <h3 style="margin-bottom: 24px;">Informations du profil</h3>
            <div style="max-width: 600px;">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Password -->
        <div class="section-box animate-in" style="animation-delay: 0.1s;">
            <h3 style="margin-bottom: 24px;">Modifier le mot de passe</h3>
            <div style="max-width: 600px;">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="section-box animate-in" style="animation-delay: 0.2s; border-color: #fee2e2; background: #fffcfc;">
            <h3 style="margin-bottom: 24px; color: var(--danger);">Supprimer le compte</h3>
            <div style="max-width: 600px;">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
