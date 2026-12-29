@extends('layouts.app')

@section('title', 'Professional & Campus Training Programs | KtsTechAi')

@section('content')
    <!-- Hero Banner -->
    <section class="kts-photo-hero kts-trainings-landing-hero">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <h1 class="kts-photo-hero-title">
                    Professional &amp;<br>
                    <span class="text-lime">Campus Training Programs</span>
                </h1>
                <p class="kts-photo-hero-sub">
                    Industry-aligned learning, real-world projects and upskilling programs for students and professionals.
                </p>
            </div>
        </div>
    </section>

    <section class="kts-section kts-section-tight">
        <div class="kts-container kts-landing-stack">
            <!-- Section 1: Professional Training -->
            <div class="kts-landing-group">
                <div class="kts-section-bar-head">
                    <span class="kts-pill-badge-head">
                        <span class="kts-pill-badge-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'briefcase'])
                        </span>
                        <h2>Professional Training</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <div class="kts-offerings-grid">
                    <article class="kts-offering-card kts-card-sky">
                        <div class="kts-offering-icon kts-icon-tint-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'bars'])
                        </div>
                        <h3 class="kts-offering-title">AI Powered Data Science</h3>
                        <p class="kts-offering-desc">
                            Python, SQL, Power BI, Machine Learning &amp; Generative AI.
                        </p>
                        <a href="{{ route('programs.ai-data-science') }}" class="kts-btn-explore kts-btn-explore-blue">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <article class="kts-offering-card kts-card-cream">
                        <div class="kts-offering-icon kts-icon-tint-blue" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'cloud'])
                        </div>
                        <h3 class="kts-offering-title">AI Powered DevOps with Azure/AWS</h3>
                        <p class="kts-offering-desc">
                            DevOps, CI/CD, Docker, Kubernetes with AI, on Azure/AWS.
                        </p>
                        <a href="{{ route('programs.devops-cloud') }}" class="kts-btn-explore kts-btn-explore-gold">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <article class="kts-offering-card kts-card-lavender">
                        <div class="kts-offering-icon kts-icon-tint-purple" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'code'])
                        </div>
                        <h3 class="kts-offering-title">AI Powered Software Testing</h3>
                        <p class="kts-offering-desc">
                            Manual &amp; Automation Testing with Selenium, Playwright &amp; AI.
                        </p>
                        <a href="{{ route('programs.ai-testing') }}" class="kts-btn-explore kts-btn-explore-purple">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                </div>
            </div>

            <!-- Section 2: Campus / College Training Program -->
            <div class="kts-landing-group">
                <div class="kts-section-bar-head">
                    <span class="kts-pill-badge-head">
                        <span class="kts-pill-badge-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'cap'])
                        </span>
                        <h2>Campus / College Training Program</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <div class="kts-campus-featured-split">
                    <!-- Left Six-Month Live Project Tracks Box -->
                    <div class="kts-live-project-box">
                        <div class="kts-live-project-icon-col" aria-hidden="true">
                            <span class="kts-live-laptop-circle">
                                @include('partials.kts-program-icon', ['name' => 'laptop'])
                            </span>
                        </div>
                        <div class="kts-live-project-body">
                            <h3>Six-Month Industry-Oriented Live Project Program | Internship</h3>
                            <div class="kts-live-track-list">
                                <a href="{{ route('campus.java-full-stack') }}" class="kts-live-track-link">
                                    <span class="kts-live-track-ico" aria-hidden="true">
                                        @include('partials.kts-program-icon', ['name' => 'java'])
                                    </span>
                                    <div class="kts-live-track-copy">
                                        <strong>AI-Enabled Java Full Stack Development</strong>
                                        <span>From Core Java to AI-Powered Enterprise Applications.</span>
                                    </div>
                                    <span class="kts-live-track-arrow" aria-hidden="true">&rarr;</span>
                                </a>

                                <a href="{{ route('programs.python-automation') }}" class="kts-live-track-link">
                                    <span class="kts-live-track-ico" aria-hidden="true">
                                        @include('partials.kts-program-icon', ['name' => 'python'])
                                    </span>
                                    <div class="kts-live-track-copy">
                                        <strong>AI-Enabled Python Full Stack Development</strong>
                                        <span>From Python Fundamentals to AI-Powered Web Applications.</span>
                                    </div>
                                    <span class="kts-live-track-arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Register Card -->
                    <aside class="kts-live-register-box">
                        <span class="kts-live-reg-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'calendar'])
                        </span>
                        <h3>Register for Six Month Live Project</h3>
                        <p>Apply now to join our industry-oriented live project program with real-world exposure and mentorship.</p>
                        <a href="{{ route('campus.six-months') }}" class="kts-btn-reg-green">
                            <span>Register Now</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </aside>
                </div>
            </div>

            <!-- Section 3: Skill Development -->
            <div class="kts-landing-group">
                <div class="kts-section-bar-head kts-section-bar-with-sub">
                    <span class="kts-pill-badge-head kts-pill-badge-mint">
                        <span class="kts-pill-badge-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'users'])
                        </span>
                        <h2>Skill Development</h2>
                    </span>
                    <span class="kts-bar-sub-text">Focused, industry-relevant training programs to build job-ready skills.</span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <!-- Row 1: 3 Cards -->
                <div class="kts-offerings-grid kts-mb-4">
                    <article class="kts-offering-card kts-card-sky">
                        <div class="kts-offering-icon kts-icon-tint-blue" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'ai'])
                        </div>
                        <h3 class="kts-offering-title">Generative AI &amp; AI Application Development</h3>
                        <p class="kts-offering-desc">
                            Build real-world GenAI applications using modern tools and frameworks.
                        </p>
                        <a href="{{ route('campus.generative-ai') }}" class="kts-btn-explore kts-btn-explore-blue">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <article class="kts-offering-card kts-card-lavender">
                        <div class="kts-offering-icon kts-icon-tint-purple" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'gear-check'])
                        </div>
                        <h3 class="kts-offering-title">AI-Powered Software Testing &amp; Automation</h3>
                        <p class="kts-offering-desc">
                            Learn manual and automation testing with AI tools, Selenium and Playwright.
                        </p>
                        <a href="{{ route('campus.testing-automation') }}" class="kts-btn-explore kts-btn-explore-purple">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <article class="kts-offering-card kts-card-cream">
                        <div class="kts-offering-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'python'])
                        </div>
                        <h3 class="kts-offering-title">Python for AI &amp; Machine Learning</h3>
                        <p class="kts-offering-desc">
                            Master Python, data analysis, ML algorithms and real-world AI use cases.
                        </p>
                        <a href="{{ route('campus.python-ml') }}" class="kts-btn-explore kts-btn-explore-gold">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                </div>

                <!-- Row 2: 2 Equal Wide Cards -->
                <div class="kts-card-grid-2">
                    <article class="kts-wide-skill-card kts-card-mint">
                        <div class="kts-wide-skill-icon kts-icon-tint-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'laptop'])
                        </div>
                        <div class="kts-wide-skill-body">
                            <h3>Coding &amp; Placement Readiness</h3>
                            <p>Strengthen coding skills, problem solving, DSA and interview preparation.</p>
                            <a href="{{ route('campus.coding-placement') }}" class="kts-btn-explore kts-btn-explore-green kts-btn-explore-auto">
                                <span>Explore More</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>

                    <article class="kts-wide-skill-card kts-card-sky">
                        <div class="kts-wide-skill-icon kts-icon-tint-teal" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'cap'])
                        </div>
                        <div class="kts-wide-skill-body">
                            <h3>Faculty Tech Transformation Program</h3>
                            <p>A specialized upskilling program for faculty on emerging technologies, tools and industry practices.</p>
                            <a href="{{ route('campus.faculty-transformation') }}" class="kts-btn-explore kts-btn-explore-cyan kts-btn-explore-auto">
                                <span>Explore More</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
