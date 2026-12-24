@extends('layouts.app')

@section('title', 'Contact Us | KtsTechAi')

@section('content')
    <!-- Contact Hero Banner -->
    <section class="kts-photo-hero kts-contact-hero">
        <div class="kts-container">
            <div class="kts-photo-hero-inner">
                <div class="kts-hero-kicker">
                    <span class="kts-accent-slash" aria-hidden="true"></span>
                    <span>WE&rsquo;RE HERE TO HELP</span>
                </div>
                <h1 class="kts-photo-hero-title">
                    Let&rsquo;s Build Your <span class="text-lime">Next Opportunity</span><br>
                    With <span class="text-lime">Expert Guidance.</span>
                </h1>
                <p class="kts-photo-hero-sub">
                    Talk to KtsTechAi about training programs, campus partnerships, and technology services for your career or organization.
                </p>
            </div>
        </div>
    </section>

    <section class="kts-section kts-section-tight">
        <div class="kts-container">
            <div class="kts-contact-layout">
                <!-- Left Column: Send Us a Message -->
                <div class="kts-surface-card kts-contact-form-card">
                    <div class="kts-card-title-header">
                        <span class="kts-card-icon-badge" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </span>
                        <div>
                            <h2 class="kts-card-title-heading">Send Us a Message</h2>
                            <p class="kts-card-title-sub">Share your requirements and our team will get back to you.</p>
                        </div>
                    </div>

                    @if (session('contact_success'))
                        <div class="kts-form-alert kts-form-alert-success is-visible" role="status">
                            {{ session('contact_success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="kts-form-alert kts-form-alert-error is-visible" role="alert">
                            Please review the highlighted fields below and enter a valid captcha code.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="kts-enquiry-form" novalidate>
                        @csrf
                        <div class="hp-field" aria-hidden="true">
                            <label for="contact_website">Website</label>
                            <input type="text" id="contact_website" name="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="kts-modal-grid-2">
                            <div class="kts-form-group">
                                <label for="contact_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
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
                                    <span class="kts-input-icon kts-prefix-phone" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                        <span>+91</span>
                                    </span>
                                    <input type="tel" id="contact_mobile" name="mobile" value="{{ old('mobile') }}" class="kts-input kts-input-phone-prefix @error('mobile') is-invalid @enderror" placeholder="Enter 10-digit mobile number" maxlength="10" inputmode="numeric" required>
                                </div>
                                @error('mobile')
                                    <span class="kts-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="contact_email" class="kts-form-label">Email Address</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <input type="email" id="contact_email" name="email" value="{{ old('email') }}" class="kts-input @error('email') is-invalid @enderror" placeholder="Enter your email address" maxlength="150">
                                </div>
                                @error('email')
                                    <span class="kts-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="contact_enquiry_type" class="kts-form-label">Enquiry Type <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                    </span>
                                    <select id="contact_enquiry_type" name="enquiry_type" class="kts-input kts-select @error('enquiry_type') is-invalid @enderror" required>
                                        <option value="">Select enquiry type</option>
                                        @foreach (\App\Http\Requests\StoreContactRequest::ENQUIRY_TYPES as $type)
                                            <option value="{{ $type }}" @selected(old('enquiry_type') === $type)>{{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('enquiry_type')
                                    <span class="kts-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="contact_course" class="kts-form-label">Program or Service of Interest <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/></svg>
                                    </span>
                                    <select id="contact_course" name="course" class="kts-input kts-select @error('course') is-invalid @enderror" required>
                                        <option value="">Select program / service</option>
                                        @foreach (\App\Http\Requests\StoreContactRequest::PROGRAMS_AND_SERVICES as $programOrService)
                                            <option value="{{ $programOrService }}" @selected(old('course', request('program')) === $programOrService)>{{ $programOrService }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('course')
                                    <span class="kts-field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="contact_preferred_mode" class="kts-form-label">Preferred Contact Mode</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
                                    </span>
                                    <select id="contact_preferred_mode" name="preferred_contact_mode" class="kts-input kts-select @error('preferred_contact_mode') is-invalid @enderror">
                                        <option value="">Select preferred mode</option>
                                        @foreach (\App\Http\Requests\StoreContactRequest::CONTACT_MODES as $mode)
                                            <option value="{{ $mode }}" @selected(old('preferred_contact_mode') === $mode)>{{ $mode }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('preferred_contact_mode')
                                    <span class="kts-field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="kts-form-group kts-contact-msg-group">
                            <label for="contact_message" class="kts-form-label">Message</label>
                            <div class="kts-input-wrap kts-textarea-icon-wrap">
                                <span class="kts-input-icon kts-textarea-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </span>
                                <textarea id="contact_message" name="message" class="kts-textarea kts-textarea-with-icon @error('message') is-invalid @enderror" placeholder="Tell us your requirements, questions or any specific query..." maxlength="1000">{{ old('message') }}</textarea>
                            </div>
                            @error('message')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-form-group">
                            <label for="contact_captcha" class="kts-form-label">Captcha Verification <span class="kts-required-star">*</span></label>
                            <div class="kts-captcha-row kts-contact-captcha-row">
                                <div class="kts-input-wrap kts-captcha-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    </span>
                                    <input type="text" id="contact_captcha" name="captcha" class="kts-input kts-captcha-input @error('captcha') is-invalid @enderror" placeholder="Enter CAPTCHA" maxlength="5" autocomplete="off" required>
                                </div>
                                <img src="{{ route('captcha.image') }}" alt="Security Captcha" class="kts-captcha-img" data-captcha-img>
                                <button type="button" class="kts-captcha-refresh" data-refresh-captcha aria-label="Refresh Captcha" title="Refresh Captcha">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                                    </svg>
                                </button>
                            </div>
                            @error('captcha')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="kts-btn-submit kts-mt-4">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>
                            <span>Submit Enquiry</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>
                </div>

                <!-- Right Column: Contact Information, Admissions & Support, Live Google Map -->
                <div class="kts-contact-sidebar">
                    <div class="kts-surface-card kts-contact-side-card">
                        <div class="kts-side-card-head">
                            <span class="kts-card-icon-badge kts-card-icon-badge-soft" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="10" cy="10" r="2.2"/><path d="M6.5 16c.8-1.6 2-2.2 3.5-2.2s2.7.6 3.5 2.2"/><line x1="16" y1="9" x2="19" y2="9"/><line x1="16" y1="13" x2="19" y2="13"/></svg>
                            </span>
                            <h2>Contact Information</h2>
                        </div>

                        <div class="kts-contact-info-list">
                            <div class="kts-contact-info-row">
                                <span class="kts-contact-row-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                </span>
                                <strong class="kts-contact-info-label">Call Us</strong>
                                <a href="tel:+917048993705" class="kts-contact-info-val">+91 70489 93705</a>
                            </div>

                            <div class="kts-contact-info-row">
                                <span class="kts-contact-row-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                                </span>
                                <strong class="kts-contact-info-label">Email Us</strong>
                                <a href="mailto:info@ktstechai.com" class="kts-contact-info-val">info@ktstechai.com</a>
                            </div>

                            <div class="kts-contact-info-row kts-contact-info-row-top">
                                <span class="kts-contact-row-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                </span>
                                <strong class="kts-contact-info-label">Visit Us</strong>
                                <span class="kts-contact-info-val">
                                    KtsTechAi, Shahmal Pahalwan Complex, Near Gaur City, Sector-4, Greater Noida West, Gautam Buddha Nagar, UP - 201301
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="kts-surface-card kts-contact-side-card">
                        <div class="kts-side-card-head">
                            <span class="kts-card-icon-badge kts-card-icon-badge-soft" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><rect x="8" y="14" width="3" height="3" rx="0.5" fill="currentColor"/></svg>
                            </span>
                            <h2>Admissions &amp; Support</h2>
                        </div>

                        <ul class="kts-support-list">
                            <li>
                                <span class="kts-apart-check" aria-hidden="true">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span>Monday to Saturday, 10:00 AM &ndash; 7:00 PM IST</span>
                            </li>
                            <li>
                                <span class="kts-apart-check" aria-hidden="true">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span>Classroom sessions at Greater Noida West &amp; Live Online</span>
                            </li>
                            <li>
                                <span class="kts-apart-check" aria-hidden="true">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span>Response within 24 hours</span>
                            </li>
                        </ul>
                    </div>

                    <div class="kts-map-card">
                        <div class="kts-map-frame-wrap">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3502.3297317721135!2d77.41375067550021!3d28.619878175671822!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjjCsDM3JzExLjYiTiA3N8KwMjQnNTguOCJF!5e0!3m2!1sen!2sin!4v1798028687368!5m2!1sen!2sin"
                                class="kts-contact-map-frame"
                                title="KtsTechAi Office Location Map"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                            ></iframe>
                        </div>
                        <div class="kts-map-footer">
                            <span class="kts-map-pin-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/>
                                </svg>
                                <span>Greater Noida West &ndash; 201301</span>
                            </span>
                            <a
                                href="https://maps.app.goo.gl/FFV3PcSzD3w8wTBh6"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="kts-map-share-btn"
                            >
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                                </svg>
                                <span>Our Location</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
