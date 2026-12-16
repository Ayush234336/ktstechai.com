<footer class="kts-footer">
    <div class="kts-container">
        <div class="kts-footer-grid">
            <!-- Column 1: Brand & Socials -->
            <div class="kts-footer-col">
                <a href="{{ route('home') }}" class="kts-footer-brand-wrap" aria-label="KtsTechAi">
                    <div class="kts-footer-brand-name">
                        <span class="brand-kts">Kts</span><span class="brand-techai">TechAi</span>
                    </div>
                </a>
                <p class="kts-footer-desc">
                    Empowering learners and professionals with industry-relevant training and technology solutions in AI, Data Science, Full Stack Development and more.
                </p>
                <div class="kts-social-row" aria-label="Social Media">
                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="kts-social-link kts-social-linkedin" aria-label="LinkedIn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                        </svg>
                    </a>
                    <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" class="kts-social-link kts-social-youtube" aria-label="YouTube">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="kts-social-link kts-social-instagram" aria-label="Instagram">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="kts-social-link kts-social-facebook" aria-label="Facebook">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Quick Links</h3>
                <ul class="kts-footer-list">
                    <li>
                        <a href="{{ route('home') }}" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </span>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </span>
                            <span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings') }}" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </span>
                            <span>Trainings</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </span>
                            <span>Our Services</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </span>
                            <span>Contact Us</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Trainings -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Trainings</h3>
                <ul class="kts-footer-list">
                    <li>
                        <a href="{{ route('trainings') }}#data-science" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" aria-hidden="true">
                                    <ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>
                                </svg>
                            </span>
                            <span>Data Science with AI</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings') }}#full-stack" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="14" y1="4" x2="10" y2="20"/>
                                </svg>
                            </span>
                            <span>Full Stack Development</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings') }}#php-laravel" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <span class="kts-footer-php-badge">php</span>
                            </span>
                            <span>PHP Development</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings') }}#php-laravel" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="12 2 21 7 21 17 12 22 3 17 3 7 12 2"/><polyline points="3 7 12 12 21 7"/><line x1="12" y1="22" x2="12" y2="12"/>
                                </svg>
                            </span>
                            <span>Laravel Development</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('trainings') }}#testing-other" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.44 1.07H21a2 2 0 1 1 0 4h-.09c-.65.07-1.18.47-1.51 1z"/>
                                </svg>
                            </span>
                            <span>Other IT Trainings</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Our Services -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Our Services</h3>
                <ul class="kts-footer-list">
                    <li>
                        <a href="{{ route('services') }}#web-apps" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                                </svg>
                            </span>
                            <span>Web Application Development</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}#custom-software" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>
                                </svg>
                            </span>
                            <span>Custom Software Development</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}#cloud-devops" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>
                                </svg>
                            </span>
                            <span>Cloud &amp; DevOps Solutions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}#automation-ai" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M4.93 4.93l2.12 2.12m9.9 9.9 2.12 2.12M2 12h3m14 0h3M4.93 19.07l2.12-2.12m9.9-9.9 2.12-2.12"/>
                                </svg>
                            </span>
                            <span>Automation &amp; AI Solutions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}#consulting" class="kts-footer-link">
                            <span class="kts-footer-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </span>
                            <span>IT Consulting &amp; Support</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 5: Contact Us -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Contact Us</h3>
                <ul class="kts-contact-list">
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" aria-hidden="true">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>
                            </svg>
                        </span>
                        <span>KtsTechAi, Shahmal Pahalwan Complex, Near Gaur City, Sector-4, Greater Noida West, Gautam Buddha Nagar, UP-201301</span>
                    </li>
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" aria-hidden="true">
                                <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </span>
                        <a href="mailto:info@ktstechai.com">info@ktstechai.com</a>
                    </li>
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" aria-hidden="true">
                                <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
                            </svg>
                        </span>
                        <a href="tel:+919876543210">+91 98765 43210</a>
                    </li>
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FBBF24" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                            </svg>
                        </span>
                        <a href="https://www.ktstechai.com/" target="_blank" rel="noopener noreferrer">https://www.ktstechai.com/</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="kts-footer-bottom">
            <div class="kts-footer-bottom-inner">
                <span>&copy; {{ date('Y') }} KtsTechAi. All Rights Reserved.</span>
                <span class="kts-footer-sep kts-footer-sep-main">|</span>
                <div class="kts-footer-legal-links">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <span class="kts-footer-sep">|</span>
                    <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                    <span class="kts-footer-sep">|</span>
                    <a href="{{ route('disclaimer') }}">Disclaimer</a>
                </div>
            </div>
        </div>
    </div>
</footer>
