@extends('layouts.app')

@section('title', 'Page Not Found | KtsTechAi')

@section('content')
    <div class="kts-container">
        <div class="kts-error-box">
            <div class="kts-error-code">404</div>
            <h1 class="kts-error-title">Page Not Found</h1>
            <p class="kts-error-desc">The page you are looking for does not exist or may have moved.</p>
            <a href="{{ route('home') }}" class="kts-btn-primary">Back to Home</a>
        </div>
    </div>
@endsection
