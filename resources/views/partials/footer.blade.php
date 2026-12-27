<footer class="kts-footer">
    <div class="kts-container">
        <div class="kts-footer-grid">
            <!-- Column 1: Our Links -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Our Links</h3>
                <ul class="kts-footer-list">
                    <li><a href="{{ route('home') }}" class="kts-footer-link">Home</a></li>
                    <li><a href="{{ route('about') }}" class="kts-footer-link">About Us</a></li>
                    <li><a href="{{ route('trainings') }}" class="kts-footer-link">Campus Training</a></li>
                    <li><a href="{{ route('services') }}" class="kts-footer-link">Services</a></li>
                    <li><a href="{{ route('contact') }}" class="kts-footer-link">Contact Us</a></li>
                </ul>
            </div>

            <!-- Column 2: Our Services -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Our Services</h3>
                <ul class="kts-footer-list">
                    <li><a href="{{ route('services') }}#automation-ai" class="kts-footer-link">AI Services</a></li>
                    <li><a href="{{ route('services') }}#web-apps" class="kts-footer-link">Web App Development</a></li>
                    <li><a href="{{ route('services') }}#custom-software" class="kts-footer-link">Mobile App Development</a></li>
                    <li><a href="{{ route('services') }}#cloud-devops" class="kts-footer-link">Cloud Services</a></li>
                    <li><a href="{{ route('services') }}#digital-marketing" class="kts-footer-link">Digital Marketing</a></li>
                    <li><a href="{{ route('services') }}#consulting" class="kts-footer-link">Customer Engagement</a></li>
                </ul>
            </div>

            <!-- Column 3: Trainings -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Trainings</h3>
                <ul class="kts-footer-list">
                    <li><a href="{{ route('programs.ai-data-science') }}" class="kts-footer-link">Data Science with AI</a></li>
                    <li><a href="{{ route('programs.full-stack') }}" class="kts-footer-link">Full Stack Development</a></li>
                    <li><a href="{{ route('programs.ai-testing') }}" class="kts-footer-link">AI Powered Software Testing</a></li>
                    <li><a href="{{ route('programs.devops-cloud') }}" class="kts-footer-link">AI-Powered DevOps &amp; Cloud</a></li>
                    <li><a href="{{ route('programs.python-automation') }}" class="kts-footer-link">AI-Powered Python &amp; Automation</a></li>
                    <li><a href="{{ route('programs.other-it') }}" class="kts-footer-link">Other IT Trainings</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Details -->
            <div class="kts-footer-col">
                <h3 class="kts-footer-heading">Contact Details</h3>
                <ul class="kts-contact-list">
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                                <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </span>
                        <a href="mailto:info@ktstechai.com">info@ktstechai.com</a>
                    </li>
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                                <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
                            </svg>
                        </span>
                        <a href="tel:+917048993705">+91 7048993705</a>
                    </li>
                    <li class="kts-contact-item">
                        <span class="kts-footer-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFFFFF" aria-hidden="true">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>
                            </svg>
                        </span>
                        <span>Shop No - 02 , Shahmal Pahalwan Complex, Near Gaur City, Sector-4, Greater Noida West, Gautam Buddha Nagar, UP &ndash;201301 </span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="kts-footer-bottom">
            <div class="kts-footer-bottom-inner">
                <div class="kts-footer-legal-row">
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

                <div class="kts-social-row kts-footer-legal-row" aria-label="Social Media">
                    <!-- <span>Devloped by- Eng_Ayush_Rauniyar</span> -->
                    <!-- <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="kts-social-circle" aria-label="Facebook">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>
                        </svg>
                    </a>
                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="kts-social-circle" aria-label="LinkedIn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                        </svg>
                    </a>
                    <a href="https://x.com/" target="_blank" rel="noopener noreferrer" class="kts-social-circle" aria-label="X">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="kts-social-circle" aria-label="Instagram">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </a>
                    <a href="https://www.pinterest.com/" target="_blank" rel="noopener noreferrer" class="kts-social-circle" aria-label="Pinterest">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.78-.17-1.98.04-2.83.18-.77 1.18-5.01 1.18-5.01s-.3-.6-.3-1.49c0-1.4.81-2.44 1.82-2.44.86 0 1.27.64 1.27 1.41 0 .86-.55 2.15-.83 3.34-.24 1 .5 1.81 1.48 1.81 1.78 0 3.14-1.88 3.14-4.59 0-2.4-1.72-4.08-4.18-4.08-2.85 0-4.52 2.14-4.52 4.35 0 .86.33 1.78.75 2.28.08.1.09.19.07.29-.08.31-.25 1-.28 1.14-.04.18-.15.22-.34.13-1.25-.58-2.03-2.41-2.03-3.88 0-3.16 2.3-6.06 6.62-6.06 3.48 0 6.18 2.48 6.18 5.79 0 3.45-2.18 6.23-5.2 6.23-1.01 0-1.97-.53-2.3-1.15l-.63 2.38c-.23.87-.84 1.96-1.25 2.63.94.29 1.94.45 2.98.45 5.52 0 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</footer>
