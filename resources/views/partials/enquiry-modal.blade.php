<datalist id="kts-course-options">
    <option value="Data Science with AI">
    <option value="Full Stack Development">
    <option value="AI-Powered Software Testing">
    <option value="PHP & Laravel Development">
    <option value="Other IT Trainings">
    <option value="Web Application Development">
    <option value="Automation & AI Solutions">
</datalist>

<div id="enquiryModal" class="kts-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle" aria-hidden="true">
    <div class="kts-modal-dialog">
        <button type="button" id="closeEnquiryModal" class="kts-modal-close" aria-label="Close Enquiry Form">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <!-- Left Form Panel -->
        <div class="kts-modal-left">
            <div class="kts-modal-ribbon" aria-hidden="true">
                <span class="kts-modal-ribbon-wordmark">
                    <span class="brand-kts">Kts</span><span class="brand-techai">TechAi</span>
                </span>
            </div>

            <span class="kts-enquiry-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/>
                </svg>
                <span>ENQUIRY FORM</span>
            </span>

            <h2 id="enquiryModalTitle" class="kts-modal-title">Get Training &amp; Career Guidance</h2>
            <p class="kts-modal-sub">Fill in your details and our team will get back to you shortly.</p>

            <div id="modalFormAlert" class="kts-form-alert" role="status" aria-live="polite"></div>

            <form id="modalEnquiryForm" method="POST" action="{{ route('enquiries.store') }}" novalidate>
                @csrf
                <input type="hidden" name="source" value="popup_modal">
                <div class="hp-field" aria-hidden="true">
                    <label for="modal_website">Website</label>
                    <input type="text" id="modal_website" name="website" value="" tabindex="-1" autocomplete="off">
                </div>

                <div class="kts-form-group">
                    <label for="modal_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                    <div class="kts-input-wrap">
                        <span class="kts-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
                        </span>
                        <input type="text" id="modal_full_name" name="full_name" class="kts-input" placeholder="Enter your full name" maxlength="100" required>
                    </div>
                    <span class="kts-field-error" data-error-for="full_name"></span>
                </div>

                <div class="kts-form-group">
                    <label for="modal_mobile" class="kts-form-label">Mobile Number <span class="kts-required-star">*</span></label>
                    <div class="kts-input-wrap">
                        <span class="kts-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                        </span>
                        <input type="tel" id="modal_mobile" name="mobile" class="kts-input" placeholder="Enter 10-digit mobile number (e.g. 9876543210)" maxlength="10" inputmode="numeric" required>
                    </div>
                    <span class="kts-field-error" data-error-for="mobile"></span>
                </div>

                <div class="kts-form-group">
                    <label for="modal_email" class="kts-form-label">Email Address</label>
                    <div class="kts-input-wrap">
                        <span class="kts-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </span>
                        <input type="email" id="modal_email" name="email" class="kts-input" placeholder="Enter your email address" maxlength="150">
                    </div>
                    <span class="kts-field-error" data-error-for="email"></span>
                </div>

                <div class="kts-form-group">
                    <label for="modal_course" class="kts-form-label">Program / Course of Interest <span class="kts-required-star">*</span></label>
                    <div class="kts-input-wrap">
                        <span class="kts-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        </span>
                        <input type="text" id="modal_course" name="course" list="kts-course-options" class="kts-input" placeholder="Enter the program or course you are interested in" maxlength="150" required>
                    </div>
                    <span class="kts-field-error" data-error-for="course"></span>
                </div>

                <div class="kts-form-group">
                    <div class="kts-captcha-row">
                        <label for="modal_captcha" class="kts-captcha-label">Captcha <span class="kts-required-star">*</span></label>
                        <img
                            id="modalCaptchaImg"
                            src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='166' height='46'%3E%3Crect width='166' height='46' rx='8' fill='%23DBEAFE'/%3E%3C/svg%3E"
                            alt="Security Captcha"
                            class="kts-captcha-img"
                            data-captcha-img
                        >
                        <button type="button" class="kts-captcha-refresh" data-refresh-captcha aria-label="Refresh Captcha" title="Refresh Captcha">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                            </svg>
                        </button>
                        <input type="text" id="modal_captcha" name="captcha" class="kts-input kts-input-noicon kts-captcha-input" placeholder="Enter captcha code" maxlength="5" autocomplete="off" required>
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

        <!-- Right Visual Side Panel (user-provided side image) -->
        <div class="kts-modal-right">
            <div class="kts-modal-side-card">
                <img src="{{ asset('images/enquiry-side.jpg') }}" alt="Join Our Industry-Focused Programs - KtsTechAi">
            </div>
            <p class="kts-modal-right-caption">
                Upgrade your skills with industry-relevant programs and get career-ready with
                <strong>Kts<span class="brand-techai">TechAi</span>.</strong>
            </p>
        </div>
    </div>
</div>
