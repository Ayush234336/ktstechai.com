@extends('layouts.app')

@section('title', 'KtsTechAi | Technology Training & Digital Solutions for a Future-Ready Career')

@section('content')
    <!-- Hero Section -->
    <section class="kts-hero">
        <div class="kts-container">
            <div class="kts-hero-inner">
                <h1 class="kts-hero-title">
                    Technology Training &amp; Digital Solutions for a
                    <span class="text-lime">Future-Ready Career</span>
                </h1>
                <p class="kts-hero-subtitle">
                    Upskill with industry-focused programs in AI, Data Science, Software Development and AI-Powered Testing, and get ready for high-demand opportunities.
                </p>
                <div class="kts-hero-cta">
                    <a href="{{ route('trainings') }}" class="kts-btn-hero-white">
                        <span>Explore Trainings</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <button type="button" class="kts-btn-hero-outline" data-open-enquiry>
                        <span>Talk to Our Team</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating 4-Pillar Auto-Scrolling Trust Strip -->
    <section class="kts-trust-strip-wrap" aria-label="Core Strengths">
        <div class="kts-container">
            <div class="kts-trust-strip">
                <div class="kts-trust-marquee-viewport">
                    <div class="kts-trust-marquee-track">
                        @for ($groupIndex = 0; $groupIndex < 3; $groupIndex++)
                            <div class="kts-trust-group" @if ($groupIndex > 0) aria-hidden="true" @endif>
                                <div class="kts-trust-item">
                                    <div class="kts-trust-icon" aria-hidden="true">
                                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">Technology Expertise</h2>
                                        @else
                                            <p class="kts-trust-title">Technology Expertise</p>
                                        @endif
                                        <p class="kts-trust-desc">Modern, scalable solutions</p>
                                    </div>
                                </div>

                                <div class="kts-trust-item">
                                    <div class="kts-trust-icon" aria-hidden="true">
                                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">Practical Learning</h2>
                                        @else
                                            <p class="kts-trust-title">Practical Learning</p>
                                        @endif
                                        <p class="kts-trust-desc">Hands-on &amp; project-based</p>
                                    </div>
                                </div>

                                <div class="kts-trust-item">
                                    <div class="kts-trust-icon" aria-hidden="true">
                                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">End-to-End Support</h2>
                                        @else
                                            <p class="kts-trust-title">End-to-End Support</p>
                                        @endif
                                        <p class="kts-trust-desc">From learning to placement</p>
                                    </div>
                                </div>

                                <div class="kts-trust-item">
                                    <div class="kts-trust-icon" aria-hidden="true">
                                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 17 9 11 13 15 21 7"/><polyline points="15 7 21 7 21 13"/><rect x="4" y="19" width="3" height="2"/><rect x="10" y="17" width="3" height="4"/><rect x="16" y="14" width="3" height="7"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">Career Growth</h2>
                                        @else
                                            <p class="kts-trust-title">Career Growth</p>
                                        @endif
                                        <p class="kts-trust-desc">Build in-demand skills</p>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Solutions & Offerings -->
    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-section-heading-wrap">
                <div class="kts-ribbon-heading-row">
                    <span class="kts-ribbon-wing" aria-hidden="true"></span>
                    <h2 class="kts-ribbon-heading">Our Solutions &amp; Offerings</h2>
                    <span class="kts-ribbon-wing" aria-hidden="true"></span>
                </div>
                <p class="kts-section-sub">
                    Comprehensive training programs and technology services to build future-ready skills and digital solutions.
                </p>
            </div>

            <!-- Subsection 1: Training & Upskilling Programs -->
            <div class="kts-subsection-block">
                <div class="kts-section-bar-head">
                    <span class="kts-pill-badge-head">
                        <span class="kts-pill-badge-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'cap'])
                        </span>
                        <h3>Training &amp; Upskilling Programs</h3>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                @php
                    $homeTrainings = [
                        [
                            'title' => 'AI & Data Science',
                            'image' => 'images/cards/01_AI_Data_Science.webp',
                            'icon' => 'bars',
                            'tint' => 'blue',
                            'btn' => 'blue',
                            'url' => route('programs.ai-data-science'),
                        ],
                        [
                            'title' => 'Full Stack Development',
                            'image' => 'images/cards/02_Full_Stack_Development.webp',
                            'icon' => 'code',
                            'tint' => 'amber',
                            'btn' => 'gold',
                            'url' => route('programs.full-stack'),
                        ],
                        [
                            'title' => 'AI-Powered Software Testing',
                            'image' => 'images/cards/03_AI_Powered_Software_Testing.webp',
                            'icon' => 'gear-check',
                            'tint' => 'green',
                            'btn' => 'green',
                            'url' => route('programs.ai-testing'),
                        ],
                        [
                            'title' => 'AI-Powered DevOps & Cloud Engineering',
                            'image' => 'images/cards/04_AI_Powered_DevOps_Cloud_Engineering.webp',
                            'icon' => 'cloud',
                            'tint' => 'purple',
                            'btn' => 'purple',
                            'url' => route('programs.devops-cloud'),
                        ],
                        [
                            'title' => 'AI-Powered Python & Intelligent Automation',
                            'image' => 'images/cards/05_AI_Powered_Python_Intelligent_Automation.webp',
                            'icon' => 'python',
                            'tint' => 'none',
                            'btn' => 'cyan',
                            'url' => route('programs.python-automation'),
                        ],
                        [
                            'title' => 'AI Security & LLM Protection',
                            'image' => 'images/cards/06_AI_Security_LLM_Protection.webp',
                            'icon' => 'shield',
                            'tint' => 'green',
                            'btn' => 'green',
                            'url' => route('programs.ai-security'),
                        ],
                        [
                            'title' => 'AI-Powered Cybersecurity',
                            'image' => 'images/cards/07_AI_Powered_Cybersecurity.webp',
                            'icon' => 'shield',
                            'tint' => 'blue',
                            'btn' => 'blue',
                            'url' => route('programs.cyber-security'),
                        ],
                        [
                            'title' => 'Other IT Trainings',
                            'image' => 'images/cards/08_Other_IT_Trainings.webp',
                            'icon' => 'laptop',
                            'tint' => 'purple',
                            'btn' => 'purple',
                            'url' => route('programs.other-it'),
                        ],
                    ];
                @endphp

                <div class="kts-photo-programs-grid">
                    @foreach ($homeTrainings as $card)
                        <article class="kts-photo-program-card">
                            <div class="kts-card-thumb">
                                <img src="{{ asset($card['image']) }}" alt="{{ $card['title'] }}" loading="lazy">
                            </div>
                            <div class="kts-card-meta-row">
                                <span class="kts-card-meta-icon kts-icon-tint-{{ $card['tint'] }}" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $card['icon']])
                                </span>
                                <h4 class="kts-card-meta-title">{{ $card['title'] }}</h4>
                            </div>
                            <a href="{{ $card['url'] }}" class="kts-btn-explore kts-btn-explore-{{ $card['btn'] }}">
                                <span>Explore More</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Subsection 2: Our Technology Services -->
            <div class="kts-subsection-block kts-mt-8">
                <div class="kts-section-bar-head">
                    <span class="kts-pill-badge-head">
                        <span class="kts-pill-badge-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'gear'])
                        </span>
                        <h3>Our Technology Services</h3>
                    </span>
                    <span class="kts-section-line" aria-hidden="true"></span>
                </div>

                @php
                    $homeServices = [
                        [
                            'title' => 'Custom Software Development',
                            'image' => 'images/cards/01_Custom_Software_Development.webp',
                            'icon' => 'laptop',
                            'tint' => 'teal',
                            'btn' => 'blue',
                            'url' => route('services').'#web-apps',
                        ],
                        [
                            'title' => 'Mobile App Development',
                            'image' => 'images/cards/02_Mobile_App_Development.webp',
                            'icon' => 'phone',
                            'tint' => 'teal',
                            'btn' => 'gold',
                            'url' => route('services').'#custom-software',
                        ],
                        [
                            'title' => 'Cloud & DevOps Solutions',
                            'image' => 'images/cards/03_Cloud_DevOps_Solutions.webp',
                            'icon' => 'cloud',
                            'tint' => 'teal',
                            'btn' => 'green',
                            'url' => route('services').'#cloud-devops',
                        ],
                        [
                            'title' => 'Digital Marketing',
                            'image' => 'images/cards/04_Digital_Marketing.webp',
                            'icon' => 'megaphone',
                            'tint' => 'purple',
                            'btn' => 'purple',
                            'url' => route('services').'#digital-marketing',
                        ],
                    ];
                @endphp

                <div class="kts-services-grid">
                    @foreach ($homeServices as $srv)
                        <article class="kts-photo-program-card kts-photo-service-card">
                            <div class="kts-card-thumb kts-card-thumb-service">
                                <img src="{{ asset($srv['image']) }}" alt="{{ $srv['title'] }}" loading="lazy">
                            </div>
                            <div class="kts-card-meta-row">
                                <span class="kts-card-meta-icon kts-icon-tint-{{ $srv['tint'] }}" aria-hidden="true">
                                    @include('partials.kts-program-icon', ['name' => $srv['icon']])
                                </span>
                                <h4 class="kts-card-meta-title">{{ $srv['title'] }}</h4>
                            </div>
                            <a href="{{ $srv['url'] }}" class="kts-btn-explore kts-btn-explore-{{ $srv['btn'] }}">
                                <span>Explore More</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Teal CTA Banner -->
    <section class="kts-cta-banner-wrap">
        <div class="kts-container">
            <div class="kts-cta-banner">
                <div class="kts-cta-banner-left">
                    <div class="kts-cta-chat-icon" aria-hidden="true">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            <circle cx="9.5" cy="12" r="0.8" fill="#FFFFFF"/>
                            <circle cx="12.5" cy="12" r="0.8" fill="#FFFFFF"/>
                            <circle cx="15.5" cy="12" r="0.8" fill="#FFFFFF"/>
                        </svg>
                    </div>
                    <span class="kts-cta-divider" aria-hidden="true"></span>
                    <div>
                        <h2 class="kts-cta-title">Let&rsquo;s Discuss Your Training or Technology Needs</h2>
                        <p class="kts-cta-sub">
                            Get expert guidance and a personalized learning or solution plan.
                        </p>
                    </div>
                </div>
                <button type="button" class="kts-btn-cta-white" data-open-enquiry>
                    <span>Enquire Now</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </div>
    </section>
@endsection
