@extends('layouts.app')

@section('title', 'About Us | KtsTechAi')

@section('content')
    <section class="kts-page-hero">
        <div class="kts-container">
            <h1>About KtsTechAi</h1>
            <p>
                Empowering learners and businesses with practical training in AI, Data Science, Full Stack Engineering, PHP &amp; Laravel, and scalable digital solutions.
            </p>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-contact-layout">
                <div class="kts-surface-card">
                    <span class="kts-tag-pill">Who We Are</span>
                    <h2 class="kts-modal-title">Bridging Classroom Concepts &amp; Industry Reality</h2>
                    <p class="kts-text-muted">
                        KtsTechAi is a technology training and software consulting organization headquartered in Greater Noida West. We prepare students, fresh graduates, and working professionals for high-growth roles through real-world projects, clean engineering practices, and one-on-one mentorship.
                    </p>
                    <p class="kts-text-muted">
                        Alongside specialized career tracks in AI, Data Science, Full Stack Development, PHP/Laravel, and AI-Powered Testing, our engineering team partners with startups and enterprises to build secure web platforms, automation workflows, and cloud systems.
                    </p>
                    <ul class="kts-check-list">
                        <li><span>&#10004;</span><span>Hands-on lab sessions led by practicing software &amp; AI engineers</span></li>
                        <li><span>&#10004;</span><span>Production-grade capstone projects, code reviews, and Git workflows</span></li>
                        <li><span>&#10004;</span><span>Dedicated resume building, mock technical interviews, and placement guidance</span></li>
                    </ul>
                    <div class="kts-mt-6">
                        <button type="button" class="kts-btn-primary" data-open-enquiry>Talk to an Advisor</button>
                    </div>
                </div>

                <div>
                    <div class="kts-logo-showcase kts-mb-4">
                        <img src="{{ asset('images/kts-logo.png') }}" alt="KTS Official Brand Logo">
                        <h3 class="kts-trust-title">KtsTechAi Identity</h3>
                        <p class="kts-trust-desc">
                            Innovation, technical mastery, and learner-first mentorship at Greater Noida West.
                        </p>
                    </div>

                    <div class="kts-info-card">
                        <h3>Visit Our Center</h3>
                        <p>
                            KtsTechAi, Shahmal Pahalwan Complex, Near Gaur City, Sector-4, Greater Noida West, Gautam Buddha Nagar, UP-201301
                        </p>
                        <p><strong>Email:</strong> info@ktstechai.com</p>
                        <p><strong>Phone:</strong> +91 98765 43210</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
