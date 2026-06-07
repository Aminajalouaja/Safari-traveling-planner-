@extends('layouts.app')
contact 
@section('title', 'Contactez-nous')
@push('styles')
<style>
    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        max-width: 1000px;
        margin: 40px auto;
        align-items: start;
    }
    @media(max-width: 768px) {
        .contact-container { grid-template-columns: 1fr; }
    }

    .contact-info h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        color: var(--text);
        margin-bottom: 16px;
    }
    .contact-info p {
        color: var(--text-secondary);
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 40px;
    }

    .info-item {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        align-items: flex-start;
    }
    .info-icon {
        width: 48px;
        height: 48px;
        background: var(--surface);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: var(--accent);
        box-shadow: var(--shadow-sm);
        flex-shrink: 0;
    }
    .info-content h3 {
        font-size: 1.05rem;
        color: var(--text);
        margin-bottom: 4px;
    }
    .info-content p {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    .contact-card {
        background: var(--surface);
        padding: 40px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }
</style>
@endpush
@section('content')

<div class="contact-container">
    <div class="contact-info animate-in">
        <h1>Contactez-nous</h1>
        <p>Une question, une suggestion ou un problème technique ? Notre équipe est là pour vous aider à préparer le voyage parfait.</p>

        <div class="info-item mt-8">
            <div class="info-icon">📧</div>
            <div class="info-content">
                <h3>Email</h3>
                <p>hello@safari-travel.com</p>
                <p style="font-size: 0.85rem; margin-top: 4px;">Réponse sous 24h</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon">📍</div>
            <div class="info-content">
                <h3>Siège social</h3>
                <p>123 Avenue des Explorateurs<br>75000 Paris, France</p>
            </div>
        </div>
    </div>

    <div class="contact-form-wrapper animate-in animate-delay-1">
        <div class="contact-card">
            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Votre nom</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Jean Dupont" required>
                    @error('name') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="jean@exemple.com" required>
                    @error('email') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="message">Votre message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Comment pouvons-nous vous aider ?" required>{{ old('message') }}</textarea>
                    @error('message') <p class="error-msg">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                    Envoyer le message
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
