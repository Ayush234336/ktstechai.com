<header class="kts-header">
    <div class="kts-container kts-header-inner">
        <a href="{{ route('home') }}" class="kts-brand" aria-label="KtsTechAi Home">
            <span class="kts-brand-wordmark">
                <span class="brand-kts">Kts</span><span class="brand-techai">TechAi</span>
            </span>
        </a>

        <nav id="primaryNav" class="kts-nav" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="kts-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="kts-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>
            <a href="{{ route('trainings') }}" class="kts-nav-link {{ request()->routeIs('trainings') ? 'is-active' : '' }}">Trainings</a>
            <a href="{{ route('services') }}" class="kts-nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}">Services</a>
            <a href="{{ route('contact') }}" class="kts-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact Us</a>
        </nav>

        <div class="kts-header-actions">
            <button type="button" class="kts-btn-enquire" data-open-enquiry>
                <span>Enquire Now</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                </svg>
            </button>

            <button type="button" class="kts-mobile-toggle" id="mobileNavToggle" aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle Menu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>
    </div>
</header>
