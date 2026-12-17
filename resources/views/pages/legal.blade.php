@extends('layouts.app')

@section('title', $title . ' | KtsTechAi')

@section('content')
    <section class="kts-page-hero">
        <div class="kts-container">
            <h1>{{ $title }}</h1>
            <p>{{ $subtitle }}</p>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <article class="kts-surface-card kts-legal-article">
                @if ($section === 'privacy')
                    <h2>1. Information We Collect</h2>
                    <p>When you submit an enquiry or contact form on KtsTechAi, we collect your full name, mobile number, optional email address, program or service of interest, and any message you choose to provide.</p>

                    <h2>2. How We Use &amp; Protect Your Data</h2>
                    <p>Your information is used strictly to respond to training or IT consulting requests, share batch schedules, and provide requested career guidance. All requests are protected with HTTPS-ready security headers, CSRF validation, encrypted sessions, and strict server-side sanitization.</p>

                    <h2>3. Data Retention &amp; Contact</h2>
                    <p>We never sell or rent learner details to third parties. To update or request deletion of your enquiry record, write to <a href="mailto:info@ktstechai.com" class="kts-inline-link">info@ktstechai.com</a>.</p>
                @elseif ($section === 'terms')
                    <h2>1. Program Enrollment &amp; Access</h2>
                    <p>Course syllabi, batch timings, and training delivery formats may be updated periodically by KtsTechAi to remain aligned with evolving industry standards.</p>

                    <h2>2. Acceptable Use</h2>
                    <p>Visitors agree not to automate spam submissions, attempt unauthorized access, or scrape content from this platform. Automated abuse triggers rate limiting and request blocking.</p>

                    <h2>3. Intellectual Property</h2>
                    <p>All training materials, curriculum blueprints, and brand assets on this website remain the intellectual property of KtsTechAi.</p>
                @else
                    <h2>Informational &amp; Career Outcome Disclaimer</h2>
                    <p>All training programs at KtsTechAi are designed to strengthen practical engineering, AI, data science, and testing skills. Career progression and job placement outcomes depend on individual learner effort, project execution, and employer hiring criteria.</p>
                    <p>For official curriculum verification or enterprise engagements, contact us directly at <a href="mailto:info@ktstechai.com" class="kts-inline-link">info@ktstechai.com</a> or call +91 70489 93705.</p>
                @endif
            </article>
        </div>
    </section>
@endsection
