<!-- Top Contact Utility Strip (Static, scrolls away naturally with page) -->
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

<header class="kts-site-header">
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

                <!-- Professional & Campus Training Mega Dropdown -->
                <div class="kts-dropdown {{ request()->routeIs(['campus.*', 'trainings', 'programs.*']) ? 'is-route-active' : '' }}" id="campusDropdown">
                    <a
                        href="{{ route('trainings') }}"
                        id="campusMenuBtn"
                        class="kts-nav-link kts-dropdown-trigger {{ request()->routeIs(['campus.*', 'trainings', 'programs.*']) ? 'is-active' : '' }}"
                        aria-expanded="false"
                        aria-controls="campusMegaMenu"
                    >
                        <span>Professional &amp; Campus Training</span>
                        <svg class="kts-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </a>

                    <div id="campusMegaMenu" class="kts-mega-menu kts-mega-menu-wide" role="region" aria-label="Professional and Campus Training Programs">
                        <div class="kts-mega-pointer" aria-hidden="true"></div>
                        <div class="kts-mega-tabbed-grid">
                            <!-- Left Category Selector Tabs -->
                            <div class="kts-mega-sidebar">
                                <div class="kts-mega-tabs">
                                    <button type="button" class="kts-mega-tab-btn is-active" data-mega-tab="professional" aria-pressed="true">
                                        <span class="kts-mega-tab-icon" aria-hidden="true">
                                            @include('partials.kts-program-icon', ['name' => 'cap'])
                                        </span>
                                        <span class="kts-mega-tab-label">Professional Training</span>
                                        <span class="kts-mega-tab-arrow" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                        </span>
                                    </button>

                                    <button type="button" class="kts-mega-tab-btn" data-mega-tab="campus" aria-pressed="false">
                                        <span class="kts-mega-tab-icon" aria-hidden="true">
                                            @include('partials.kts-program-icon', ['name' => 'users'])
                                        </span>
                                        <span class="kts-mega-tab-label">Campus / College Training Program</span>
                                        <span class="kts-mega-tab-arrow" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                        </span>
                                    </button>
                                </div>
                                <div class="kts-mega-sidebar-wave" aria-hidden="true"></div>
                            </div>

                            <!-- Right Program Panels -->
                            <div class="kts-mega-panels">
                                <!-- Panel 1: Professional Training -->
                                <div class="kts-mega-panel is-active" data-mega-panel="professional">
                                    <div class="kts-mega-panel-head">
                                        <span class="kts-mega-panel-head-icon" aria-hidden="true">
                                            @include('partials.kts-program-icon', ['name' => 'briefcase'])
                                        </span>
                                        <strong>Professional Training</strong>
                                        <span class="kts-mega-head-rule" aria-hidden="true"></span>
                                    </div>

                                    <div class="kts-mega-list-card">
                                        <a href="{{ route('programs.ai-data-science') }}" class="kts-mega-list-row">
                                            <span class="kts-mega-row-badge kts-badge-mint" aria-hidden="true">
                                                @include('partials.kts-program-icon', ['name' => 'bars'])
                                            </span>
                                            <span class="kts-mega-row-title">AI Powered Data Science</span>
                                            <span class="kts-mega-row-arrow" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                            </span>
                                        </a>
                                        <a href="{{ route('programs.devops-cloud') }}" class="kts-mega-list-row">
                                            <span class="kts-mega-row-badge kts-badge-sky" aria-hidden="true">
                                                @include('partials.kts-program-icon', ['name' => 'cloud'])
                                            </span>
                                            <span class="kts-mega-row-title">AI-Powered DevOps &amp; Cloud Engineering</span>
                                            <span class="kts-mega-row-arrow" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                            </span>
                                        </a>
                                        <a href="{{ route('programs.ai-testing') }}" class="kts-mega-list-row">
                                            <span class="kts-mega-row-badge kts-badge-lavender" aria-hidden="true">
                                                @include('partials.kts-program-icon', ['name' => 'code'])
                                            </span>
                                            <span class="kts-mega-row-title">AI Powered Software Testing</span>
                                            <span class="kts-mega-row-arrow" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                            </span>
                                        </a>
                                        <a href="{{ route('programs.cyber-security') }}" class="kts-mega-list-row">
                                            <span class="kts-mega-row-badge kts-badge-cream" aria-hidden="true">
                                                @include('partials.kts-program-icon', ['name' => 'shield'])
                                            </span>
                                            <span class="kts-mega-row-title">AI Powered Cyber Security</span>
                                            <span class="kts-mega-row-arrow" aria-hidden="true">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Panel 2: Campus / College Training Program -->
                                <div class="kts-mega-panel kts-mega-panel-compact" data-mega-panel="campus">
                                    <div class="kts-mega-panel-head">
                                        <span class="kts-mega-panel-head-icon" aria-hidden="true">
                                            @include('partials.kts-program-icon', ['name' => 'cap'])
                                        </span>
                                        <strong>Campus / College Training Program</strong>
                                        <span class="kts-mega-head-rule" aria-hidden="true"></span>
                                    </div>

                                    <!-- Group 1: Six-Month Live Project Program -->
                                    <div class="kts-mega-group-card">
                                        <div class="kts-mega-group-bar kts-group-bar-blue">
                                            <span class="kts-mega-group-icon" aria-hidden="true">
                                                @include('partials.kts-program-icon', ['name' => 'laptop'])
                                            </span>
                                            <strong>Six-Month Industry-Oriented Live Project Program | Internship</strong>
                                        </div>
                                        <div class="kts-mega-list-card kts-mega-list-attached">
                                            <a href="{{ route('campus.java-full-stack') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-sky" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'java'])
                                                </span>
                                                <span class="kts-mega-row-title">AI-Enabled Java Full Stack Development</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                            <a href="{{ route('programs.python-automation') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-cream" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'python'])
                                                </span>
                                                <span class="kts-mega-row-title">AI-Enabled Python Full Stack Development</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Group 2: Skill Development -->
                                    <div class="kts-mega-group-card">
                                        <div class="kts-mega-group-bar kts-group-bar-green">
                                            <span class="kts-mega-group-icon" aria-hidden="true">
                                                @include('partials.kts-program-icon', ['name' => 'users'])
                                            </span>
                                            <strong>Skill Development</strong>
                                            <span class="kts-mega-head-rule" aria-hidden="true"></span>
                                        </div>
                                        <div class="kts-mega-list-card kts-mega-list-attached">
                                            <a href="{{ route('campus.generative-ai') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-sky" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'ai'])
                                                </span>
                                                <span class="kts-mega-row-title">Generative AI &amp; AI Application Development</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                            <a href="{{ route('campus.testing-automation') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-lavender" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'gear-check'])
                                                </span>
                                                <span class="kts-mega-row-title">AI-Powered Software Testing &amp; Automation</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                            <a href="{{ route('campus.python-ml') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-mint" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'python'])
                                                </span>
                                                <span class="kts-mega-row-title">Python for AI &amp; Machine Learning</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                            <a href="{{ route('campus.coding-placement') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-mint" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'laptop'])
                                                </span>
                                                <span class="kts-mega-row-title">Coding &amp; Placement Readiness</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                            <a href="{{ route('campus.faculty-transformation') }}" class="kts-mega-list-row">
                                                <span class="kts-mega-row-badge kts-badge-cyan" aria-hidden="true">
                                                    @include('partials.kts-program-icon', ['name' => 'cap'])
                                                </span>
                                                <span class="kts-mega-row-title">Faculty Tech Transformation Program</span>
                                                <span class="kts-mega-row-arrow" aria-hidden="true">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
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
