<div id="enquiryModal" class="kts-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle" aria-hidden="true">
    <div class="kts-modal-dialog">
        <button type="button" id="closeEnquiryModal" class="kts-modal-close" aria-label="Close Enquiry Form">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <!-- Left Info Panel -->
        <div class="kts-modal-info-panel">
            <div>
                <h2 id="enquiryModalTitle" class="kts-modal-hero-heading">Let&rsquo;s Talk About Your Career Goals</h2>
                <p class="kts-modal-hero-sub">
                    Fill in the details and our team will get back to you shortly with the right guidance.
                </p>

                <ul class="kts-modal-features">
                    <li>
                        <span class="kts-modal-feat-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/>
                            </svg>
                        </span>
                        <span>Explore Training Programs</span>
                    </li>
                    <li>
                        <span class="kts-modal-feat-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                        <span>Get Expert Guidance</span>
                    </li>
                    <li>
                        <span class="kts-modal-feat-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="#0D9488"/><path d="M17 7l4-4"/>
                            </svg>
                        </span>
                        <span>Choose the Right Career Path</span>
                    </li>
                    <li>
                        <span class="kts-modal-feat-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0D9488" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                            </svg>
                        </span>
                        <span>Know About Job Assistance</span>
                    </li>
                </ul>
            </div>

            <svg class="kts-modal-wave" viewBox="0 0 360 54" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,26 C80,6 150,44 230,24 C290,10 330,30 360,44 L360,54 L0,54 Z" fill="#14B8A6" opacity="0.75"/>
                <path d="M0,36 C95,18 175,48 270,32 C315,24 342,36 360,48 L360,54 L0,54 Z" fill="#0D9488"/>
            </svg>
        </div>

        <!-- Right Form Panel -->
        <div class="kts-modal-form-panel">
            <div id="modalFormAlert" class="kts-form-alert" role="status" aria-live="polite"></div>

            <form id="modalEnquiryForm" method="POST" action="{{ route('enquiries.store') }}" novalidate>
                @csrf
                <input type="hidden" name="source" value="popup_modal">
                <div class="hp-field" aria-hidden="true">
                    <label for="modal_website">Website</label>
                    <input type="text" id="modal_website" name="website" value="" tabindex="-1" autocomplete="off">
                </div>

                <div class="kts-modal-grid-2">
                    <div class="kts-form-group">
                        <label for="modal_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input type="text" id="modal_full_name" name="full_name" class="kts-input" placeholder="Enter your full name" maxlength="100" required>
                        </div>
                        <span class="kts-field-error" data-error-for="full_name"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="modal_email" class="kts-form-label">Email Address</label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <input type="email" id="modal_email" name="email" class="kts-input" placeholder="Enter your email address" maxlength="150">
                        </div>
                        <span class="kts-field-error" data-error-for="email"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="modal_mobile" class="kts-form-label">Phone Number <span class="kts-required-star">*</span></label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                            </span>
                            <input type="tel" id="modal_mobile" name="mobile" class="kts-input" placeholder="Enter your phone number" maxlength="10" inputmode="numeric" required>
                        </div>
                        <span class="kts-field-error" data-error-for="mobile"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="modal_qualification" class="kts-form-label">Highest Qualification</label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/></svg>
                            </span>
                            <select id="modal_qualification" name="qualification" class="kts-input kts-select">
                                <option value="">Select qualification</option>
                                <option value="B.Tech / B.E.">B.Tech / B.E.</option>
                                <option value="BCA / MCA">BCA / MCA</option>
                                <option value="B.Sc / M.Sc">B.Sc / M.Sc</option>
                                <option value="BBA / MBA">BBA / MBA</option>
                                <option value="Diploma">Diploma</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <span class="kts-field-error" data-error-for="qualification"></span>
                    </div>
                </div>

                <div class="kts-form-group">
                    <label for="modal_course" class="kts-form-label">Training Program of Interest <span class="kts-required-star">*</span></label>
                    <div class="kts-input-wrap">
                        <span class="kts-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                        </span>
                        <select id="modal_course" name="course" class="kts-input kts-select" required>
                            <option value="">Select training program</option>
                            <option value="AI &amp; Data Science">AI &amp; Data Science</option>
                            <option value="Full Stack Development">Full Stack Development</option>
                            <option value="AI-Powered Software Testing">AI-Powered Software Testing</option>
                            <option value="AI-Powered DevOps &amp; Cloud Engineering">AI-Powered DevOps &amp; Cloud Engineering</option>
                            <option value="AI-Powered Python &amp; Intelligent Automation">AI-Powered Python &amp; Intelligent Automation</option>
                            <option value="AI-Powered Cyber Security">AI-Powered Cyber Security</option>
                            <option value="AI Security &amp; LLM Protection">AI Security &amp; LLM Protection</option>
                            <option value="AI-Enabled Java Full Stack Development">AI-Enabled Java Full Stack Development</option>
                            <option value="Generative AI &amp; AI Application Development">Generative AI &amp; AI Application Development</option>
                            <option value="AI-Powered Software Testing &amp; Automation">AI-Powered Software Testing &amp; Automation</option>
                            <option value="Python for AI &amp; Machine Learning">Python for AI &amp; Machine Learning</option>
                            <option value="Coding &amp; Placement Readiness">Coding &amp; Placement Readiness</option>
                            <option value="Faculty Tech Transformation Program">Faculty Tech Transformation Program</option>
                            <option value="Six Months Live Projects">Six Months Live Projects</option>
                            <option value="PHP &amp; Laravel Development">PHP &amp; Laravel Development</option>
                            <option value="Other IT Trainings">Other IT Trainings</option>
                        </select>
                    </div>
                    <span class="kts-field-error" data-error-for="course"></span>
                </div>

                <div class="kts-form-group">
                    <label for="modal_message" class="kts-form-label">Message (Optional)</label>
                    <div class="kts-input-wrap kts-textarea-icon-wrap">
                        <span class="kts-input-icon kts-textarea-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </span>
                        <textarea id="modal_message" name="message" class="kts-textarea kts-textarea-with-icon" placeholder="Tell us your query or career goal..." maxlength="1000"></textarea>
                    </div>
                    <span class="kts-field-error" data-error-for="message"></span>
                </div>

                <div class="kts-form-group">
                    <div class="kts-captcha-row">
                        <label for="modal_captcha" class="kts-captcha-label">Enter Captcha <span class="kts-required-star">*</span></label>
                        <img
                            id="modalCaptchaImg"
                            src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='166' height='46'%3E%3Crect width='166' height='46' rx='8' fill='%23E0F2FE'/%3E%3C/svg%3E"
                            alt="Security Captcha"
                            class="kts-captcha-img"
                            data-captcha-img
                        >
                        <button type="button" class="kts-captcha-refresh" data-refresh-captcha aria-label="Refresh Captcha" title="Refresh Captcha">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                            </svg>
                        </button>
                        <input type="text" id="modal_captcha" name="captcha" class="kts-input kts-input-noicon kts-captcha-input" placeholder="Enter captcha" maxlength="5" autocomplete="off" required>
                    </div>
                    <span class="kts-field-error" data-error-for="captcha"></span>
                </div>

                <button type="submit" id="modalSubmitBtn" class="kts-btn-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                    <span id="modalSubmitText">Submit Enquiry</span>
                </button>
            </form>
        </div>
    </div>
</div>
