@extends('layouts.app')

@section('title', 'AI-Enabled Java Full Stack Development | KtsTechAi')

@section('content')
    <!-- Hero Banner -->
    <section class="kts-photo-hero kts-skill-hero-java">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <h1 class="kts-photo-hero-title">
                    AI-Enabled Java<br>
                    <span class="text-lime">Full Stack Development</span>
                </h1>
                <div class="kts-hero-actions">
                    <a href="{{ route('campus.six-months', ['program' => 'AI-Enabled Java Full Stack Development']) }}" class="kts-btn-lime-cta">
                        <span>Register Now</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="kts-section kts-section-tight">
        <div class="kts-container kts-landing-stack">
            <!-- Section 1: Program at a Glance -->
            <div>
                <div class="kts-section-bar-head">
                    <span class="kts-inline-title-with-icon">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'layers'])
                        </span>
                        <h2>Program at a Glance</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <div class="kts-card-grid-3 kts-mb-4">
                    <article class="kts-glance-card kts-card-sky">
                        <span class="kts-glance-top-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'calendar'])
                        </span>
                        <h3>Six Months</h3>
                        <p>Structured, hands-on learning program</p>
                    </article>

                    <article class="kts-glance-card kts-card-cream">
                        <span class="kts-glance-top-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'users'])
                        </span>
                        <h3>Learning Approach</h3>
                        <p>Guided learning, practical assignments and team-based live project</p>
                    </article>

                    <article class="kts-glance-card kts-card-lavender">
                        <span class="kts-glance-top-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'code'])
                        </span>
                        <h3>Modern Stack</h3>
                        <p>HTML5, CSS3, JavaScript, TypeScript, React, Core Java, Spring Boot, REST APIs, SQL, JDBC, Hibernate/JPA</p>
                    </article>
                </div>

                <div class="kts-card-grid-2">
                    <article class="kts-wide-feature-card kts-card-mint">
                        <span class="kts-wide-feature-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'ai'])
                        </span>
                        <div>
                            <h3>Generative AI</h3>
                            <p>Generative AI fundamentals, prompt design and API-based AI integration</p>
                        </div>
                    </article>

                    <article class="kts-wide-feature-card kts-card-sky">
                        <span class="kts-wide-feature-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'gear'])
                        </span>
                        <div>
                            <h3>Development Tools</h3>
                            <p>Git/GitHub, Maven, IDE workflows, debugging, testing concepts, documentation and deployment basics</p>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Section 2: Six-Month Learning Roadmap -->
            <div>
                <div class="kts-section-bar-head">
                    <span class="kts-inline-title-with-icon">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'target'])
                        </span>
                        <h2>Six-Month Learning Roadmap</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                @php
                    $roadmap = [
                        ['num' => '1', 'label' => 'Month 1', 'title' => 'Web Foundations', 'tone' => 'mint', 'icon' => 'laptop'],
                        ['num' => '2', 'label' => 'Month 2', 'title' => 'Modern Frontend and React', 'tone' => 'sky', 'icon' => 'code'],
                        ['num' => '3', 'label' => 'Month 3', 'title' => 'Core Java', 'tone' => 'cream', 'icon' => 'java'],
                        ['num' => '4', 'label' => 'Month 4', 'title' => 'Database and Enterprise Foundations', 'tone' => 'sky', 'icon' => 'database'],
                        ['num' => '5', 'label' => 'Month 5', 'title' => 'Spring Boot and API Integration', 'tone' => 'mint', 'icon' => 'gear'],
                        ['num' => '6', 'label' => 'Month 6', 'title' => 'GenAI Integration, Deployment and Capstone', 'tone' => 'cream', 'icon' => 'ai'],
                    ];
                @endphp

                <div class="kts-roadmap-grid">
                    @foreach ($roadmap as $item)
                        <article class="kts-roadmap-card kts-card-{{ $item['tone'] }}">
                            <div class="kts-roadmap-head">
                                <span class="kts-roadmap-badge">{{ $item['num'] }}</span>
                                <strong>{{ $item['label'] }}</strong>
                            </div>
                            <div class="kts-roadmap-body">
                                <span class="kts-roadmap-icon" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $item['icon']])
                                </span>
                                <h3>{{ $item['title'] }}</h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Section 3: Live Project Experience -->
            <div>
                <div class="kts-section-bar-head kts-section-bar-with-sub">
                    <span class="kts-inline-title-with-icon">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'laptop'])
                        </span>
                        <h2>Live Project Experience</h2>
                    </span>
                    <span class="kts-bar-sub-text">Apply your learning in a real-world project with end-to-end development, teamwork and a working demonstration.</span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <div class="kts-card-grid-3">
                    <article class="kts-pill-feature-card kts-card-sky">
                        <span class="kts-pill-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'briefcase'])
                        </span>
                        <h3>E-Commerce<br>Web Application</h3>
                    </article>
                    <article class="kts-pill-feature-card kts-card-cream">
                        <span class="kts-pill-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'gear-check'])
                        </span>
                        <h3>Task &amp; Project<br>Management System</h3>
                    </article>
                    <article class="kts-pill-feature-card kts-card-mint">
                        <span class="kts-pill-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'cap'])
                        </span>
                        <h3>Student /<br>Campus Portal</h3>
                    </article>
                </div>
            </div>

            <!-- Section 4: What You Will Build -->
            <div>
                <div class="kts-section-bar-head">
                    <span class="kts-inline-title-with-icon">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'target'])
                        </span>
                        <h2>What You Will Build</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <div class="kts-card-grid-3">
                    <div class="kts-build-pill kts-card-sky">
                        <span class="kts-pill-feat-icon" aria-hidden="true">@include('partials.kts-program-icon', ['name' => 'laptop'])</span>
                        <span>Responsive Frontend</span>
                    </div>
                    <div class="kts-build-pill kts-card-sky">
                        <span class="kts-pill-feat-icon" aria-hidden="true">@include('partials.kts-program-icon', ['name' => 'database'])</span>
                        <span>Database-backed REST APIs</span>
                    </div>
                    <div class="kts-build-pill kts-card-lavender">
                        <span class="kts-pill-feat-icon" aria-hidden="true">@include('partials.kts-program-icon', ['name' => 'users'])</span>
                        <span>Role-based Workflows</span>
                    </div>
                    <div class="kts-build-pill kts-card-cream">
                        <span class="kts-pill-feat-icon" aria-hidden="true">@include('partials.kts-program-icon', ['name' => 'ai'])</span>
                        <span>Relevant AI-Powered Feature</span>
                    </div>
                    <div class="kts-build-pill kts-card-mint">
                        <span class="kts-pill-feat-icon" aria-hidden="true">@include('partials.kts-program-icon', ['name' => 'code'])</span>
                        <span>Organised GitHub Repository</span>
                    </div>
                    <div class="kts-build-pill kts-card-sky">
                        <span class="kts-pill-feat-icon" aria-hidden="true">@include('partials.kts-program-icon', ['name' => 'calendar'])</span>
                        <span>Documentation and Final Demo</span>
                    </div>
                </div>
            </div>

            <!-- Section 5: Who Should Apply -->
            <div>
                <div class="kts-section-bar-head">
                    <span class="kts-inline-title-with-icon">
                        <span class="kts-inline-icon-green" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'users'])
                        </span>
                        <h2>Who Should Apply</h2>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                <div class="kts-who-apply-box">
                    <span class="kts-who-apply-badge" aria-hidden="true">
                        @include('partials.kts-program-icon', ['name' => 'cap'])
                    </span>
                    <ul class="kts-check-list kts-check-green">
                        <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>B.Tech, BCA, MCA, B.Sc. (Computer Science/IT) and other students interested in software development.</span></li>
                        <li><span class="kts-green-check" aria-hidden="true">&#10004;</span><span>Especially suitable for final-year students and learners with basic programming knowledge who want to build a practical, end-to-end project.</span></li>
                    </ul>
                </div>
            </div>

            <!-- Section 6: Program Completion Certificate -->
            <div class="kts-certificate-banner">
                <span class="kts-certificate-icon" aria-hidden="true">
                    @include('partials.kts-program-icon', ['name' => 'badge'])
                </span>
                <div>
                    <h2>Program Completion Certificate</h2>
                    <p>Participants who successfully complete the program and meet the prescribed attendance and assessment requirements will receive a <strong>KtsTechAi Certificate of Completion</strong>.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
