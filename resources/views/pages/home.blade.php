@extends('layouts.app')

@section('title', 'KtsTechAi | Build a Future-Ready Career in AI, Data Science & Software Development')

@section('content')
    <!-- Hero Section -->
    <section class="kts-hero">
        <div class="kts-container">
            <div class="kts-hero-inner">
                <p class="kts-hero-welcome">
                    Welcome to <span class="brand-word-hero"><span class="brand-kts">Kts</span><span class="brand-techai">TechAi</span></span>
                </p>
                <h1 class="kts-hero-title">
                    Build a Future-Ready Career in <span class="text-gold">AI, Data Science</span> &amp; <span class="text-gold">Software Development</span>
                </h1>
                <p class="kts-hero-subtitle">
                    Industry-aligned Programs &nbsp;|&nbsp; Real-World Projects &nbsp;|&nbsp; Career Growth Support
                </p>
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
                                        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.44 1.07H21a2 2 0 1 1 0 4h-.09c-.65.07-1.18.47-1.51 1z"/>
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
                                        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">End-to-End Delivery</h2>
                                        @else
                                            <p class="kts-trust-title">End-to-End Delivery</p>
                                        @endif
                                        <p class="kts-trust-desc">From strategy to deployment</p>
                                    </div>
                                </div>

                                <div class="kts-trust-item">
                                    <div class="kts-trust-icon" aria-hidden="true">
                                        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/><polyline points="12 12 12 17"/><polyline points="9.5 14.5 12 12 14.5 14.5"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">Digital Transformation</h2>
                                        @else
                                            <p class="kts-trust-title">Digital Transformation</p>
                                        @endif
                                        <p class="kts-trust-desc">AI, automation &amp; cloud</p>
                                    </div>
                                </div>

                                <div class="kts-trust-item">
                                    <div class="kts-trust-icon" aria-hidden="true">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 17l-1.5 1.5a2.12 2.12 0 0 1-3-3L8 14"/>
                                            <path d="M14 14l1.5 1.5a2.12 2.12 0 0 0 3-3L16 10l-3.5 3.5a2 2 0 0 1-2.83 0L8 12"/>
                                            <path d="M2 12l4-4 4 2 4-2 4 4"/>
                                            <path d="M2 12l5 5"/>
                                            <path d="M22 12l-5 5"/>
                                        </svg>
                                    </div>
                                    <div>
                                        @if ($groupIndex === 0)
                                            <h2 class="kts-trust-title">Client Success</h2>
                                        @else
                                            <p class="kts-trust-title">Client Success</p>
                                        @endif
                                        <p class="kts-trust-desc">Reliable support &amp; partnership</p>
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
                <h2 class="kts-section-heading">Our Solutions &amp; Offerings</h2>
                <p class="kts-section-sub">
                    Industry-aligned programs designed to build in-demand skills and make you job ready.
                </p>
            </div>

            <div class="kts-offerings-grid">
                <!-- Card 1: Data Science with AI -->
                <article class="kts-offering-card kts-card-lavender">
                    <div class="kts-offering-icon" aria-hidden="true">
                        <svg width="82" height="58" viewBox="0 0 82 58" fill="none">
                            <rect x="4" y="4" width="74" height="50" rx="6" fill="#FFFFFF" stroke="#94A3B8" stroke-width="2"/>
                            <rect x="4" y="4" width="74" height="10" rx="5" fill="#E2E8F0"/>
                            <circle cx="11" cy="9" r="1.8" fill="#64748B"/>
                            <circle cx="17" cy="9" r="1.8" fill="#64748B"/>
                            <circle cx="23" cy="9" r="1.8" fill="#64748B"/>
                            <rect x="12" y="34" width="6" height="13" rx="1.5" fill="#3B82F6"/>
                            <rect x="21" y="27" width="6" height="20" rx="1.5" fill="#60A5FA"/>
                            <rect x="30" y="21" width="6" height="26" rx="1.5" fill="#7C3AED"/>
                            <rect x="39" y="29" width="6" height="18" rx="1.5" fill="#F59E0B"/>
                            <circle cx="60" cy="32" r="11" fill="#FACC15"/>
                            <path d="M60 32 L60 21 A11 11 0 0 1 71 32 Z" fill="#EF4444"/>
                            <path d="M60 32 L71 32 A11 11 0 0 1 60 43 Z" fill="#7C3AED"/>
                        </svg>
                    </div>
                    <h3 class="kts-offering-title">Data Science with AI</h3>
                    <p class="kts-offering-desc">
                        Python, SQL, Excel, Power BI, ML, Generative AI &amp; Agentic AI
                    </p>
                    <a href="{{ route('trainings') }}#data-science" class="kts-btn-know-more">
                        <span>Know More</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </article>

                <!-- Card 2: Full Stack Development -->
                <article class="kts-offering-card kts-card-sky">
                    <div class="kts-offering-icon" aria-hidden="true">
                        <svg width="82" height="58" viewBox="0 0 82 58" fill="none">
                            <rect x="11" y="5" width="60" height="40" rx="4" fill="#1D4ED8" stroke="#1E3A8A" stroke-width="2"/>
                            <rect x="15" y="9" width="52" height="32" rx="2" fill="#2563EB"/>
                            <polyline points="32 20 26 25 32 30" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <polyline points="50 20 56 25 50 30" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="43" y1="18" x2="39" y2="32" stroke="#93C5FD" stroke-width="2.4" stroke-linecap="round"/>
                            <path d="M4 46 H78 L73 53 H9 Z" fill="#64748B" stroke="#334155" stroke-width="1.5"/>
                            <rect x="33" y="47" width="16" height="3" rx="1.5" fill="#CBD5E1"/>
                        </svg>
                    </div>
                    <h3 class="kts-offering-title">Full Stack Development</h3>
                    <p class="kts-offering-desc">
                        Build end-to-end web applications with modern technologies.
                    </p>
                    <a href="{{ route('trainings') }}#full-stack" class="kts-btn-know-more">
                        <span>Know More</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </article>

                <!-- Card 3: AI-Powered Software Testing -->
                <article class="kts-offering-card kts-card-peach">
                    <div class="kts-offering-icon" aria-hidden="true">
                        <svg width="82" height="58" viewBox="0 0 82 58" fill="none">
                            <rect x="8" y="6" width="58" height="42" rx="5" fill="#FFFFFF" stroke="#1E3A8A" stroke-width="2.2"/>
                            <rect x="8" y="6" width="58" height="9" rx="4" fill="#CBD5E1"/>
                            <polyline points="15 22 17.5 24.5 21.5 20.5" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="26" y1="22.5" x2="54" y2="22.5" stroke="#94A3B8" stroke-width="2.4" stroke-linecap="round"/>
                            <polyline points="15 30 17.5 32.5 21.5 28.5" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="26" y1="30.5" x2="48" y2="30.5" stroke="#94A3B8" stroke-width="2.4" stroke-linecap="round"/>
                            <polyline points="15 38 17.5 40.5 21.5 36.5" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="26" y1="38.5" x2="44" y2="38.5" stroke="#94A3B8" stroke-width="2.4" stroke-linecap="round"/>
                            <circle cx="62" cy="36" r="13" fill="#22C55E" stroke="#FFFFFF" stroke-width="2.5"/>
                            <polyline points="56.5 36 60.5 40 67.5 32" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="kts-offering-title">AI-Powered Software Testing</h3>
                    <p class="kts-offering-desc">
                        Manual &amp; API Testing, Selenium, Playwright, JMeter, and AI Test Automation.
                    </p>
                    <a href="{{ route('trainings') }}#testing-other" class="kts-btn-know-more">
                        <span>Know More</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </article>

                <!-- Card 4: Other IT Trainings -->
                <article class="kts-offering-card kts-card-mint">
                    <div class="kts-offering-icon" aria-hidden="true">
                        <svg width="82" height="58" viewBox="0 0 82 58" fill="none">
                            <rect x="11" y="5" width="60" height="40" rx="4" fill="#15803D" stroke="#14532D" stroke-width="2"/>
                            <rect x="15" y="9" width="52" height="32" rx="2" fill="#16A34A"/>
                            <polyline points="32 20 26 25 32 30" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <polyline points="50 20 56 25 50 30" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="43" y1="18" x2="39" y2="32" stroke="#BBF7D0" stroke-width="2.4" stroke-linecap="round"/>
                            <path d="M4 46 H78 L73 53 H9 Z" fill="#64748B" stroke="#334155" stroke-width="1.5"/>
                            <rect x="33" y="47" width="16" height="3" rx="1.5" fill="#CBD5E1"/>
                        </svg>
                    </div>
                    <h3 class="kts-offering-title">Other IT Trainings</h3>
                    <p class="kts-offering-desc">
                        Frontend, Backend, Testing, Automation and more industry skills.
                    </p>
                    <a href="{{ route('trainings') }}#php-laravel" class="kts-btn-know-more">
                        <span>Know More</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- Our Learning Advantage -->
    <section class="kts-why-section">
        <div class="kts-container">
            <div class="kts-section-heading-wrap">
                <h2 class="kts-section-heading">Our Learning Advantage</h2>
            </div>

            <div class="kts-why-grid">
                <div class="kts-why-item">
                    <div class="kts-why-icon" aria-hidden="true">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="5"/>
                            <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                            <path d="M17 7l4-4m0 0h-3m3 0v3"/>
                        </svg>
                    </div>
                    <h3 class="kts-why-title">Industry-Relevant Curriculum</h3>
                </div>

                <div class="kts-why-item">
                    <div class="kts-why-icon" aria-hidden="true">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="12" rx="2"/>
                            <path d="M2 19h20"/>
                        </svg>
                    </div>
                    <h3 class="kts-why-title">Practical &amp; Project-Based Learning</h3>
                </div>

                <div class="kts-why-item">
                    <div class="kts-why-icon" aria-hidden="true">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 17 9 11 13 15 21 7"/>
                            <polyline points="15 7 21 7 21 13"/>
                        </svg>
                    </div>
                    <h3 class="kts-why-title">Career Growth Support</h3>
                </div>

                <div class="kts-why-item">
                    <div class="kts-why-icon" aria-hidden="true">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="kts-why-title">Learner-Centric Approach</h3>
                </div>
            </div>
        </div>
    </section>
@endsection
