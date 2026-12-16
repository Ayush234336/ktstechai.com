@extends('layouts.app')

@section('title', 'Too Many Requests | KtsTechAi')

@section('content')
    <div class="kts-container">
        <div class="kts-error-box">
            <div class="kts-error-code">429</div>
            <h1 class="kts-error-title">Too Many Requests</h1>
            <p class="kts-error-desc">Please wait a minute before submitting another request.</p>
            <a href="{{ route('home') }}" class="kts-btn-primary">Back to Home</a>
        </div>
    </div>
@endsection
