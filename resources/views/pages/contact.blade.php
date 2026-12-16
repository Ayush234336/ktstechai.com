@extends('layouts.app')

@section('title', 'Contact Us | KtsTechAi')

@section('content')
    <section class="kts-page-hero">
        <div class="kts-container">
            <h1>Contact KtsTechAi</h1>
            <p>
                Reach out for program admissions, batch schedules, corporate training, or custom software consulting.
            </p>
        </div>
    </section>

    <section class="kts-section">
        <div class="kts-container">
            <div class="kts-contact-layout">
                <div class="kts-surface-card">
                    <span class="kts-enquiry-badge">Send Us a Message</span>
                    <h2 class="kts-modal-title">Get Training &amp; Career Guidance</h2>
                    <p class="kts-modal-sub">Fill in your details and our team will get back to you shortly.</p>

                    @if (session('enquiry_success'))
                        <div class="kts-form-alert kts-form-alert-success is-visible" role="status">
                            {{ session('enquiry_success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('enquiries.store') }}" class="kts-enquiry-form" novalidate>
                        @csrf
                        <input type="hidden" name="source" value="contact_page">
                        <div class="hp-field" aria-hidden="true">
                            <label for="contact_website">Website</label>
                            <input type="text" id="contact_website" name="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="kts-form-group">
                            <label for="contact_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
                                </span>
                                <input type="text" id="contact_full_name" name="full_name" value="{{ old('full_name') }}" class="kts-input @error('full_name') is-invalid @enderror" placeholder="Enter your full name" maxlength="100" required>
                            </div>
                            @error('full_name')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-form-group">
                            <label for="contact_mobile" class="kts-form-label">Mobile Number <span class="kts-required-star">*</span></label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                </span>
                                <input type="tel" id="contact_mobile" name="mobile" value="{{ old('mobile') }}" class="kts-input @error('mobile') is-invalid @enderror" placeholder="Enter 10-digit mobile number (e.g. 9876543210)" maxlength="10" inputmode="numeric" required>
                            </div>
                            @error('mobile')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-form-group">
                            <label for="contact_email" class="kts-form-label">Email Address</label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                                </span>
                                <input type="email" id="contact_email" name="email" value="{{ old('email') }}" class="kts-input @error('email') is-invalid @enderror" placeholder="Enter your email address" maxlength="150">
                            </div>
                            @error('email')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-form-group">
                            <label for="contact_course" class="kts-form-label">Program / Course of Interest <span class="kts-required-star">*</span></label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </span>
                                <input type="text" id="contact_course" name="course" list="kts-course-options" value="{{ old('course') }}" class="kts-input @error('course') is-invalid @enderror" placeholder="Enter the program or course you are interested in" maxlength="150" required>
                            </div>
                            @error('course')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-form-group">
                            <label for="contact_message" class="kts-form-label">Message (Optional)</label>
                            <textarea id="contact_message" name="message" class="kts-textarea @error('message') is-invalid @enderror" placeholder="Tell us about your learning goals or project requirements" maxlength="1000">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-form-group">
                            <div class="kts-captcha-row">
                                <label for="contact_captcha" class="kts-captcha-label">Captcha <span class="kts-required-star">*</span></label>
                                <img src="{{ route('captcha.image') }}" alt="Security Captcha" class="kts-captcha-img" data-captcha-img>
                                <button type="button" class="kts-captcha-refresh" data-refresh-captcha aria-label="Refresh Captcha" title="Refresh Captcha">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                                    </svg>
                                </button>
                                <input type="text" id="contact_captcha" name="captcha" class="kts-input kts-input-noicon kts-captcha-input @error('captcha') is-invalid @enderror" placeholder="Enter captcha code" maxlength="5" autocomplete="off" required>
                            </div>
                            @error('captcha')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="kts-btn-submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>
                            <span>Submit Enquiry</span>
                        </button>
                    </form>
                </div>

                <div>
                    <div class="kts-info-card kts-mb-4">
                        <h2>Office &amp; Training Center</h2>
                        <p>
                            <strong>Address:</strong><br>
                            KtsTechAi, Shahmal Pahalwan Complex, Near Gaur City, Sector-4, Greater Noida West, Gautam Buddha Nagar, UP-201301
                        </p>
                        <p>
                            <strong>Email:</strong><br>
                            info@ktstechai.com
                        </p>
                        <p>
                            <strong>Phone:</strong><br>
                            +91 98765 43210
                        </p>
                        <p>
                            <strong>Website:</strong><br>
                            https://www.ktstechai.com/
                        </p>
                    </div>

                    <div class="kts-logo-showcase" >
                        <img src="{{ asset('images/kts-logo.png') }}" alt="KtsTechAi Logo">
                         <!-- <div><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3553.789222359398!2d83.77658277402418!3d27.036825554748365!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3994092b8bad2ba1%3A0x2e20bee9f00e331b!2sRauniyar%20bhawan!5e0!3m2!1sen!2sin!4v1797264498663!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe></div> -->
                        <p class="kts-trust-desc">
                            Counseling hours: Monday to Saturday, 10:00 AM &ndash; 7:00 PM IST.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
