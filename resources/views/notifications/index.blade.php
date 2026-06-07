@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<h1 style="color:#1a5276; margin-bottom:24px;">🔔 Notifications</h1>

@if($notifications->isEmpty())
    <div class="card" style="text-align:center; padding:40px; color:#7f8c8d;">
        Aucune notification pour le moment.
    </div>
@else
    @foreach($notifications as $notif)
    <div class="card" style="border-left: 4px solid {{ $notif->est_lue ? '#bdc3c7' : '#e74c3c' }}; margin-bottom:12px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <p style="font-weight: {{ $notif->est_lue ? '400' : '600' }}; color: {{ $notif->est_lue ? '#7f8c8d' : '#1a1a2e' }};">
                    {{ $notif->message }}
                </p>
                <p style="color:#aab7b8; font-size:0.8rem; margin-top:4px;">
                    {{ $notif->created_at->diffForHumans() }}
                </p>
            </div>
            @if(!$notif->est_lue)
            <form method="POST" action="{{ route('notifications.lire', $notif->id) }}">
                @csrf
                <button type="submit" class="btn btn-sm" style="background:#ecf0f1; color:#1a5276;">
                    ✓ Marquer lue
                </button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
@endif
@endsection