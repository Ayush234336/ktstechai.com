<header class="kts-site-header">
    <!-- Top Contact Utility Strip -->
    <div class="kts-topbar">
        <div class="kts-container kts-topbar-inner">
            <a href="tel:+917048993705" class="kts-topbar-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
                </svg>
                <span>+91 7048993705</span>
            </a>
            <span class="kts-topbar-sep" aria-hidden="true">|</span>
            <a href="mailto:info@ktstechai.com" class="kts-topbar-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
                <span>info@ktstechai.com</span>
            </a>
            <span class="kts-topbar-sep kts-topbar-hide-sm" aria-hidden="true">|</span>
            <span class="kts-topbar-item kts-topbar-hide-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>
                </svg>
                <span>Greater Noida West - 201301</span>
            </span>
        </div>
    </div>

    <!-- Main White Navbar -->
    <div class="kts-navbar">
        <div class="kts-container kts-header-inner">
            <a href="{{ route('home') }}" class="kts-brand" aria-label="KtsTechAi Home">
                <span class="kts-brand-wordmark">
                    <span class="brand-kts">Kts</span><span class="brand-techai">TechAi</span>
                </span>
            </a>

            <span class="kts-brand-divider" aria-hidden="true"></span>

            <nav id="primaryNav" class="kts-nav" aria-label="Main Navigation">
                <a href="{{ route('home') }}" class="kts-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="kts-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>

                <!-- Campus Training Mega Dropdown -->
                <div class="kts-dropdown {{ request()->routeIs(['campus.*', 'trainings', 'programs.*']) ? 'is-route-active' : '' }}" id="campusDropdown">
                    <button
                        type="button"
                        id="campusMenuBtn"
                        class="kts-nav-link kts-dropdown-trigger {{ request()->routeIs(['campus.*', 'trainings', 'programs.*']) ? 'is-active' : '' }}"
                        aria-expanded="false"
                        aria-controls="campusMegaMenu"
                    >
                        <span>Campus Training</span>
                        <svg class="kts-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>

                    <div id="campusMegaMenu" class="kts-mega-menu" role="region" aria-label="Campus Training Programs">
                        <div class="kts-mega-pointer" aria-hidden="true"></div>
                        <div class="kts-mega-grid">
                            <!-- Left Feature Card -->
                            <div class="kts-mega-left">
                                <span class="kts-mega-badge">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/>
                                    </svg>
                                    <span>CAMPUS TRAINING</span>
                                </span>
                                <h3>Industry-Focused Training for Students</h3>
                                <p>Build in-demand skills with hands-on training, live projects and real-world experience.</p>
                                <a href="{{ route('trainings') }}" class="kts-mega-cta">
                                    <span>Explore Campus Training</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                            <!-- Right Program Links -->
                            <div class="kts-mega-right">
                                <div class="kts-mega-right-title">
                                    <span>CAMPUS TRAINING PROGRAMS</span>
                                    <span class="kts-mega-title-line" aria-hidden="true"></span>
                                </div>

                                <div class="kts-mega-items">
                                    <a href="{{ route('programs.ai-data-science') }}" class="kts-mega-item">
                                        <span class="kts-mega-item-icon kts-icon-cyan" aria-hidden="true">
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0891B2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 1v3m6-3v3M9 20v3m6-3v3M20 9h3m-3 6h3M1 9h3m-3 6h3"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <strong>AI and GEN AI</strong>
                                            <span>Learn AI, Generative AI and real-world applications.</span>
                                        </div>
                                    </a>

                                    <a href="{{ route('campus.six-months') }}" class="kts-mega-item">
                                        <span class="kts-mega-item-icon kts-icon-amber" aria-hidden="true">
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 19h20"/><polyline points="10 8 8 10 10 12"/><polyline points="14 8 16 10 14 12"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <strong>Six Months Live Project</strong>
                                            <span>Work on an end-to-end, industry-relevant live project.</span>
                                        </div>
                                    </a>

                                    <a href="{{ route('programs.full-stack') }}" class="kts-mega-item">
                                        <span class="kts-mega-item-icon kts-icon-mint" aria-hidden="true">
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <strong>Full Stack Training</strong>
                                            <span>Build modern, end-to-end web applications with front-end and back-end.</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('services') }}" class="kts-nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}">Services</a>
                <a href="{{ route('contact') }}" class="kts-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact Us</a>
            </nav>

            <div class="kts-header-actions">
                <a href="{{ route('career.registration') }}" class="kts-btn-career">
                    <span>Career Transformation</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <button type="button" class="kts-mobile-toggle" id="mobileNavToggle" aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle Menu">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>
