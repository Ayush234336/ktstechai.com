@extends('layouts.app')

@section('title', 'Server Error | KtsTechAi')

@section('content')
    <div class="kts-container">
        <div class="kts-error-box">
            <div class="kts-error-code">500</div>
            <h1 class="kts-error-title">Something Went Wrong</h1>
            <p class="kts-error-desc">We encountered an unexpected issue. Please try again shortly or contact info@ktstechai.com.</p>
            <a href="{{ route('home') }}" class="kts-btn-primary">Return Home</a>
        </div>
    </div>
@endsection
