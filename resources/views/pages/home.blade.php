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
                <div class="kts-subsection-pill">
                    <span class="kts-subsection-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/>
                        </svg>
                    </span>
                    <h3>Training &amp; Upskilling Programs</h3>
                </div>

                <div class="kts-offerings-grid">
                    <!-- Card 1: AI & Data Science -->
                    <article class="kts-offering-card kts-card-sky">
                        <div class="kts-offering-icon" aria-hidden="true">
                            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="14" width="3" height="6" rx="0.6"/>
                                <rect x="9" y="9" width="3" height="11" rx="0.6"/>
                                <circle cx="16.5" cy="10.5" r="4.5" fill="#DBEAFE"/>
                                <line x1="19.8" y1="13.8" x2="22" y2="16"/>
                            </svg>
                        </div>
                        <h4 class="kts-offering-title">AI &amp; Data Science</h4>
                        <p class="kts-offering-desc">
                            Learn Python, SQL, Excel, Power BI, ML, Generative AI &amp; Agentic AI with real-world projects.
                        </p>
                        <a href="{{ route('programs.ai-data-science') }}" class="kts-btn-explore kts-btn-explore-blue">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <!-- Card 2: Full Stack Development -->
                    <article class="kts-offering-card kts-card-cream">
                        <div class="kts-offering-icon" aria-hidden="true">
                            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="8 7 2 12 8 17"/>
                                <polyline points="16 7 22 12 16 17"/>
                                <line x1="13.5" y1="5" x2="10.5" y2="19"/>
                            </svg>
                        </div>
                        <h4 class="kts-offering-title">Full Stack Development</h4>
                        <p class="kts-offering-desc">
                            Build end-to-end web applications with modern technologies, frameworks and best practices.
                        </p>
                        <a href="{{ route('programs.full-stack') }}" class="kts-btn-explore kts-btn-explore-gold">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <!-- Card 3: AI-Powered Software Testing -->
                    <article class="kts-offering-card kts-card-mint">
                        <div class="kts-offering-icon" aria-hidden="true">
                            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="16" height="12" rx="2" fill="#DCFCE7"/>
                                <line x1="7" y1="8" x2="13" y2="8"/><line x1="7" y1="11" x2="11" y2="11"/>
                                <circle cx="17.5" cy="14.5" r="4" fill="#22C55E" stroke="#FFFFFF" stroke-width="1.5"/>
                                <path d="M16 14.5l1 1 2-2" stroke="#FFFFFF" stroke-width="1.8"/>
                            </svg>
                        </div>
                        <h4 class="kts-offering-title">AI-Powered Software Testing</h4>
                        <p class="kts-offering-desc">
                            Manual &amp; API Testing, Selenium, Playwright, JMeter and AI-driven test automation.
                        </p>
                        <a href="{{ route('programs.ai-testing') }}" class="kts-btn-explore kts-btn-explore-green">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <!-- Card 4: AI-Powered DevOps & Cloud Engineering -->
                    <article class="kts-offering-card kts-card-lavender">
                        <div class="kts-offering-icon" aria-hidden="true">
                            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#1E3A8A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18.178 8c5.096 0 5.096 8 0 8-5.095 0-7.133-8-12.739-8-4.585 0-4.585 8 0 8 5.606 0 7.644-8 12.74-8z"/>
                            </svg>
                        </div>
                        <h4 class="kts-offering-title">AI-Powered DevOps &amp; Cloud Engineering</h4>
                        <p class="kts-offering-desc">
                            Learn DevOps, CI/CD, Docker, Kubernetes, Terraform and cloud deployment with AI.
                        </p>
                        <a href="{{ route('programs.devops-cloud') }}" class="kts-btn-explore kts-btn-explore-purple">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <!-- Card 5: AI-Powered Python & Intelligent Automation -->
                    <article class="kts-offering-card kts-card-cyan">
                        <div class="kts-offering-icon" aria-hidden="true">
                            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M11.9 2C7.4 2 7.7 3.9 7.7 3.9v2h4.3v.6H6S2 6.1 2 11.7s3.4 5.4 3.4 5.4h1.9v-2.6s-.1-3.4 3.3-3.4h4.2s3.2.1 3.2-3.1V4.8S18.5 2 11.9 2zm-2.3 1.7a.85.85 0 1 1 0 1.7.85.85 0 0 1 0-1.7z" fill="#2563EB"/>
                                <path d="M12.1 22c4.5 0 4.2-1.9 4.2-1.9v-2h-4.3v-.6h6s4 .4 4-5.2-3.4-5.4-3.4-5.4h-1.9v2.6s.1 3.4-3.3 3.4H9.2s-3.2-.1-3.2 3.1v3.2S5.5 22 12.1 22zm2.3-1.7a.85.85 0 1 1 0-1.7.85.85 0 0 1 0 1.7z" fill="#FACC15"/>
                            </svg>
                        </div>
                        <h4 class="kts-offering-title">AI-Powered Python &amp; Intelligent Automation</h4>
                        <p class="kts-offering-desc">
                            Master Python, build intelligent applications and automate real-world workflows with AI.
                        </p>
                        <a href="{{ route('programs.python-automation') }}" class="kts-btn-explore kts-btn-explore-cyan">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <!-- Card 6: Other IT Trainings -->
                    <article class="kts-offering-card kts-card-lavender">
                        <div class="kts-offering-icon" aria-hidden="true">
                            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.44 1.07H21a2 2 0 1 1 0 4h-.09c-.65.07-1.18.47-1.51 1z"/>
                            </svg>
                        </div>
                        <h4 class="kts-offering-title">Other IT Trainings</h4>
                        <p class="kts-offering-desc">
                            Explore a wide range of industry-relevant IT programs to upgrade your skills and career opportunities.
                        </p>
                        <a href="{{ route('programs.other-it') }}" class="kts-btn-explore kts-btn-explore-purple">
                            <span>Explore More</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                </div>
            </div>

            <!-- Subsection 2: Our Technology Services -->
            <div class="kts-subsection-block kts-mt-8">
                <div class="kts-subsection-pill">
                    <span class="kts-subsection-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.44 1.07H21a2 2 0 1 1 0 4h-.09c-.65.07-1.18.47-1.51 1z"/>
                        </svg>
                    </span>
                    <h3>Our Technology Services</h3>
                </div>

                <div class="kts-services-grid">
                    <a href="{{ route('services') }}#web-apps" class="kts-service-card">
                        <div class="kts-service-icon" aria-hidden="true">
                            <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2"/><polyline points="8 8 6 10 8 12"/><polyline points="16 8 18 10 16 12"/><line x1="13" y1="7" x2="11" y2="13"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                            </svg>
                        </div>
                        <h4>Custom Software Development</h4>
                        <p>Build reliable, scalable and secure software solutions.</p>
                    </a>

                    <a href="{{ route('services') }}#custom-software" class="kts-service-card">
                        <div class="kts-service-icon" aria-hidden="true">
                            <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="11" y1="18" x2="13" y2="18"/>
                            </svg>
                        </div>
                        <h4>Mobile App Development</h4>
                        <p>Android &amp; iOS apps with a seamless user experience.</p>
                    </a>

                    <a href="{{ route('services') }}#cloud-devops" class="kts-service-card">
                        <div class="kts-service-icon" aria-hidden="true">
                            <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>
                            </svg>
                        </div>
                        <h4>Cloud &amp; DevOps Solutions</h4>
                        <p>Cloud deployment, CI/CD and infrastructure automation.</p>
                    </a>

                    <a href="{{ route('services') }}#digital-marketing" class="kts-service-card">
                        <div class="kts-service-icon" aria-hidden="true">
                            <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                            </svg>
                        </div>
                        <h4>Digital Marketing</h4>
                        <p>Boost your brand with result-driven digital marketing solutions.</p>
                    </a>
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
