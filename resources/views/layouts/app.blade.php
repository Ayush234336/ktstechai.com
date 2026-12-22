<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'KtsTechAi - Technology Training & Digital Solutions for a Future-Ready Career in AI, Data Science, Full Stack Development & AI-Powered Testing.')">
    <title>@yield('title', 'KtsTechAi | Technology Training & Digital Solutions')</title>

    <!-- Brand Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}?v={{ filemtime(public_path('images/favicon-32x32.png')) }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192x192.png') }}?v={{ filemtime(public_path('images/favicon-192x192.png')) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}?v={{ filemtime(public_path('images/apple-touch-icon.png')) }}">

    <!-- Typography & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body
    data-auto-enquiry="{{ request()->routeIs(['contact', 'career.registration', 'career.registration.view', 'campus.six-months']) ? '0' : '1' }}"
    data-enquiry-delay="3000"
    data-captcha-url="{{ route('captcha.image') }}"
>
    @include('partials.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.enquiry-modal')

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
