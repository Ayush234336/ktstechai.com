@extends('layouts.app')

@section('title', 'Session Expired | KtsTechAi')

@section('content')
    <div class="kts-container">
        <div class="kts-error-box">
            <div class="kts-error-code">419</div>
            <h1 class="kts-error-title">Session Expired</h1>
            <p class="kts-error-desc">Your security token expired for your protection. Please reload and try again.</p>
            <a href="{{ route('home') }}" class="kts-btn-primary">Return Home</a>
        </div>
    </div>
@endsection
