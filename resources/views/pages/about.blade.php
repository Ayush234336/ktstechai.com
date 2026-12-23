@extends('layouts.app')

@section('title', 'About Us | KtsTechAi')

@section('content')
    <!-- Hero Banner -->
    <section class="kts-photo-hero kts-about-hero">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <div class="kts-hero-kicker">
                    <span class="kts-accent-slash" aria-hidden="true"></span>
                    <span>WHO WE ARE</span>
                </div>
                <h1 class="kts-photo-hero-title">
                    Technology That <span class="text-lime">Builds Skills.</span><br>
                    Solutions That <span class="text-lime">Move Business Forward.</span>
                </h1>
                <p class="kts-photo-hero-sub">
                    KtsTechAi empowers students, graduates, working professionals and businesses through practical training and software consulting for real-world impact.
                </p>
            </div>
        </div>
    </section>

    <!-- Floating 4-Pillar Strip -->
    <section class="kts-about-strip-wrap" aria-label="Core Highlights">
        <div class="kts-container">
            <div class="kts-about-strip">
                <div class="kts-about-strip-item">
                    <span class="kts-about-strip-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/>
                        </svg>
                    </span>
                    <strong>Hands-on<br>Learning</strong>
                </div>

                <div class="kts-about-strip-item">
                    <span class="kts-about-strip-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
                        </svg>
                    </span>
                    <strong>Industry<br>Projects</strong>
                </div>

                <div class="kts-about-strip-item">
                    <span class="kts-about-strip-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </span>
                    <strong>Expert<br>Mentorship</strong>
                </div>

                <div class="kts-about-strip-item">
                    <span class="kts-about-strip-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8.5" r="5.5"/><path d="M8.5 13.5 7 22l5-2.5L17 22l-1.5-8.5"/><polygon points="12 6.2 12.7 7.6 14.3 7.8 13.1 8.9 13.4 10.5 12 9.7 10.6 10.5 10.9 8.9 9.7 7.8 11.3 7.6" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <strong>Engineering<br>Excellence</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story & What Sets Us Apart -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-about-story-grid">
                <div>
                    <h2 class="kts-accent-heading">
                        <span class="kts-accent-slash" aria-hidden="true"></span>
                        <span>Our Story</span>
                    </h2>
                    <p class="kts-about-prose">
                        KtsTechAi is a technology training and software consulting organization based in Greater Noida West. We focus on developing industry-ready talent and delivering practical, business-oriented technology solutions.
                    </p>
                    <p class="kts-about-prose">
                        We work across AI, Data Science, Full Stack Engineering, PHP &amp; Laravel, AI-Powered Testing and build secure, scalable web platforms, automation workflows and cloud systems to help individuals and organizations achieve their goals.
                    </p>
                </div>

                <div class="kts-about-apart-card">
                    <h2 class="kts-accent-heading">
                        <span class="kts-accent-slash" aria-hidden="true"></span>
                        <span>What Sets Us Apart</span>
                    </h2>
                    <ul class="kts-apart-list">
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Practical coding labs with real-world scenarios and mentor feedback.</span>
                        </li>
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Production-grade capstone projects, code reviews and Git workflows.</span>
                        </li>
                        <li>
                            <span class="kts-apart-check" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span>Resume preparation, mock interviews and career guidance.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Learning & Technology Focus (5 Columns) -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-line-heading-row">
                <span class="kts-line-wing" aria-hidden="true"></span>
                <h2>Our Learning &amp; Technology Focus</h2>
                <span class="kts-line-wing" aria-hidden="true"></span>
            </div>

            <div class="kts-focus-grid">
                <article class="kts-focus-card">
                    <div class="kts-focus-icon" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 1v3m6-3v3M9 20v3m6-3v3M20 9h3m-3 6h3M1 9h3m-3 6h3"/>
                            <text x="12" y="14" text-anchor="middle" font-size="6.5" font-weight="800" fill="#0B6B73" stroke="none">AI</text>
                        </svg>
                    </div>
                    <h3>AI &amp;<br>Generative AI</h3>
                    <p>Build real-world applications using GenAI, LLMs and AI tools.</p>
                    <a href="{{ route('programs.ai-data-science') }}" class="kts-focus-explore">Explore <span aria-hidden="true">&rarr;</span></a>
                </article>

                <article class="kts-focus-card">
                    <div class="kts-focus-icon" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="15" width="3" height="5" rx="0.6"/><rect x="9" y="11" width="3" height="9" rx="0.6"/><rect x="14" y="6" width="3" height="14" rx="0.6"/><polyline points="3 12 10 6 14 9 20 3"/>
                        </svg>
                    </div>
                    <h3>Data<br>Science</h3>
                    <p>Learn data analysis, visualization, machine learning and AI applications.</p>
                    <a href="{{ route('programs.ai-data-science') }}" class="kts-focus-explore">Explore <span aria-hidden="true">&rarr;</span></a>
                </article>

                <article class="kts-focus-card">
                    <div class="kts-focus-icon" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="8 7 2 12 8 17"/><polyline points="16 7 22 12 16 17"/><line x1="13.5" y1="5" x2="10.5" y2="19"/>
                        </svg>
                    </div>
                    <h3>Full Stack<br>Development</h3>
                    <p>Build end-to-end, scalable and modern web applications.</p>
                    <a href="{{ route('programs.full-stack') }}" class="kts-focus-explore">Explore <span aria-hidden="true">&rarr;</span></a>
                </article>

                <article class="kts-focus-card">
                    <div class="kts-focus-icon" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10.5" cy="10.5" r="6.5"/><line x1="15.5" y1="15.5" x2="21" y2="21"/><circle cx="10.5" cy="10.5" r="2.2"/><path d="M10.5 6.8v1.1M10.5 13.1v1.1M6.8 10.5h1.1M13.1 10.5h1.1"/>
                        </svg>
                    </div>
                    <h3>AI-Powered<br>Software Testing</h3>
                    <p>Use AI and automation to deliver high-quality, reliable software.</p>
                    <a href="{{ route('programs.ai-testing') }}" class="kts-focus-explore">Explore <span aria-hidden="true">&rarr;</span></a>
                </article>

                <article class="kts-focus-card">
                    <div class="kts-focus-icon" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0B6B73" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>
                        </svg>
                    </div>
                    <h3>Digital<br>Solutions</h3>
                    <p>Web platforms, automation workflows and cloud solutions.</p>
                    <a href="{{ route('services') }}" class="kts-focus-explore">Explore <span aria-hidden="true">&rarr;</span></a>
                </article>
            </div>
        </div>
    </section>

    <!-- Our Approach (4 Connected Steps) -->
    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <h2 class="kts-accent-heading kts-mb-4">
                <span class="kts-accent-slash" aria-hidden="true"></span>
                <span>Our Approach</span>
            </h2>

            <div class="kts-approach-flow">
                <article class="kts-approach-card">
                    <span class="kts-approach-badge" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Learn</h3>
                        <p>Build a strong foundation with industry-relevant skills.</p>
                    </div>
                </article>

                <span class="kts-approach-arrow" aria-hidden="true">&rarr;</span>

                <article class="kts-approach-card">
                    <span class="kts-approach-badge" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/><polyline points="10 8 8 10 10 12"/><polyline points="14 8 16 10 14 12"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Build</h3>
                        <p>Work on real-world projects to gain practical experience.</p>
                    </div>
                </article>

                <span class="kts-approach-arrow" aria-hidden="true">&rarr;</span>

                <article class="kts-approach-card">
                    <span class="kts-approach-badge" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><polyline points="9 14 11 16 15 12"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Review</h3>
                        <p>Get expert feedback and improve with code reviews.</p>
                    </div>
                </article>

                <span class="kts-approach-arrow" aria-hidden="true">&rarr;</span>

                <article class="kts-approach-card">
                    <span class="kts-approach-badge" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="15" width="3" height="5" rx="0.5"/><rect x="10" y="11" width="3" height="9" rx="0.5"/><rect x="16" y="7" width="3" height="13" rx="0.5"/><polyline points="3 11 9 5 13 8 20 2"/><polyline points="16 2 20 2 20 6"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Grow</h3>
                        <p>Be career-ready with interview preparation and job support.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="kts-cta-banner-wrap">
        <div class="kts-container">
            <div class="kts-cta-banner kts-about-cta">
                <div class="kts-cta-banner-left">
                    <div class="kts-cta-target-icon" aria-hidden="true">
                        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#5CE635" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="#5CE635"/><path d="M16.5 7.5 21 3"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="kts-cta-title">Let&rsquo;s Build Your <span class="text-lime">Next Opportunity</span></h2>
                        <p class="kts-cta-sub">Explore our training programs or discuss your learning and business requirements.</p>
                    </div>
                </div>
                <button type="button" class="kts-btn-cta-white" data-open-enquiry>
                    <span>Talk to Our Team</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </div>
    </section>
@endsection
