@extends('layouts.app')

@section('title', 'Career Transformation Program - Student Registration | KtsTechAi')

@section('content')
    <section class="kts-reg-banner">
        <div class="kts-container kts-reg-banner-inner">
            <div class="kts-reg-banner-copy">
                <div class="kts-reg-title-row">
                    <span class="kts-reg-cap-icon" aria-hidden="true">
                        <svg width="38" height="38" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/>
                        </svg>
                    </span>
                    <h1>Career Transformation<br>Program &ndash; Student Registration</h1>
                </div>
                <p>Complete this common registration form to apply for your preferred KtsTechAi training program.</p>
            </div>
        </div>
    </section>

    <section class="kts-reg-section">
        <div class="kts-container">
            <div class="kts-reg-card">
                @if (session('registration_success'))
                    <div class="kts-form-alert kts-form-alert-success is-visible" role="status">
                        {{ session('registration_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="kts-form-alert kts-form-alert-error is-visible" role="alert">
                        Please review and fix the highlighted fields below before submitting.
                    </div>
                @endif

                <form method="POST" action="{{ route('career.registration.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="hp-field" aria-hidden="true">
                        <label for="reg_website">Website</label>
                        <input type="text" id="reg_website" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    @php
                        $selectedCourse = old('course', request('program', ''));
                        $courses = [
                            'AI-Powered Data Science',
                            'Full Stack Development',
                            'AI-Powered Software Testing',
                            'Six Months Live Projects',
                            'PHP & Laravel Development',
                            'Other IT Trainings',
                        ];
                    @endphp

                    <!-- Top Program + Photo Box -->
                    <div class="kts-reg-top-row">
                        <div class="kts-reg-top-left">
                            <label for="reg_course" class="kts-reg-section-label">
                                <span class="kts-reg-label-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                </span>
                                <span>Program / Course of Interest <span class="kts-required-star">*</span></span>
                            </label>
                            <select id="reg_course" name="course" class="kts-input kts-input-noicon kts-select @error('course') is-invalid @enderror" required>
                                <option value="">Select a Program / Course</option>
                                @foreach ($courses as $courseOption)
                                    <option value="{{ $courseOption }}" @selected($selectedCourse === $courseOption)>{{ $courseOption }}</option>
                                @endforeach
                            </select>
                            @error('course')
                                <span class="kts-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kts-reg-photo-box">
                            <div class="kts-photo-preview-frame">
                                <div id="regPhotoPlaceholder" class="kts-photo-placeholder" aria-hidden="true">
                                    <svg width="42" height="42" viewBox="0 0 24 24" fill="#94A3B8">
                                        <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
                                    </svg>
                                </div>
                                <img id="regPhotoPreview" src="" alt="Student Preview" class="kts-photo-preview-img is-hidden">
                            </div>
                            <div class="kts-photo-meta">
                                <strong>Student Photo (Optional)</strong>
                                <p>Upload a clear, recent photo (JPG, JPEG or PNG, Max 2 MB)</p>
                                <label for="reg_photo" class="kts-btn-upload">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                                    </svg>
                                    <span>Upload Photo</span>
                                </label>
                                <input type="file" id="reg_photo" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="sr-only">
                                @error('photo')
                                    <span class="kts-field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 1: Personal Information -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">1</span>
                            <h2>Personal Information</h2>
                        </div>
                        <div class="kts-reg-grid-3">
                            <div class="kts-form-group">
                                <label for="reg_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </span>
                                    <input type="text" id="reg_full_name" name="full_name" value="{{ old('full_name') }}" class="kts-input @error('full_name') is-invalid @enderror" placeholder="Enter your full name" maxlength="100" required>
                                </div>
                                @error('full_name') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_dob" class="kts-form-label">Date of Birth</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </span>
                                    <input type="date" id="reg_dob" name="date_of_birth" value="{{ old('date_of_birth') }}" class="kts-input @error('date_of_birth') is-invalid @enderror">
                                </div>
                                @error('date_of_birth') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_mobile" class="kts-form-label">Primary Mobile Number <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                    </span>
                                    <input type="tel" id="reg_mobile" name="mobile" value="{{ old('mobile') }}" class="kts-input @error('mobile') is-invalid @enderror" placeholder="Enter 10-digit mobile number" maxlength="10" inputmode="numeric" required>
                                </div>
                                @error('mobile') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_whatsapp" class="kts-form-label">WhatsApp Number</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                    </span>
                                    <input type="tel" id="reg_whatsapp" name="whatsapp_number" value="{{ old('whatsapp_number') }}" class="kts-input @error('whatsapp_number') is-invalid @enderror" placeholder="Enter 10-digit WhatsApp number" maxlength="10" inputmode="numeric">
                                </div>
                                @error('whatsapp_number') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group kts-col-span-2">
                                <label for="reg_email" class="kts-form-label">Email Address <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <input type="email" id="reg_email" name="email" value="{{ old('email') }}" class="kts-input @error('email') is-invalid @enderror" placeholder="Enter your email address" maxlength="150" required>
                                </div>
                                @error('email') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Educational Details -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">2</span>
                            <h2>Educational Details</h2>
                        </div>
                        <div class="kts-reg-grid-3">
                            <div class="kts-form-group">
                                <label for="reg_qualification" class="kts-form-label">Highest Qualification</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/></svg>
                                    </span>
                                    <select id="reg_qualification" name="qualification" class="kts-input kts-select">
                                        <option value="">Select Qualification</option>
                                        @foreach (['B.Tech / B.E.', 'BCA / MCA', 'B.Sc / M.Sc', 'BBA / MBA', 'Diploma', '12th / Pursuing Graduation', 'Other'] as $qual)
                                            <option value="{{ $qual }}" @selected(old('qualification') === $qual)>{{ $qual }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_specialization" class="kts-form-label">Specialization / Branch</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/></svg>
                                    </span>
                                    <input type="text" id="reg_specialization" name="specialization" value="{{ old('specialization') }}" class="kts-input" placeholder="Enter your specialization / branch" maxlength="120">
                                </div>
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_college" class="kts-form-label">College / University</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/></svg>
                                    </span>
                                    <input type="text" id="reg_college" name="college" value="{{ old('college') }}" class="kts-input" placeholder="Enter college / university name" maxlength="180">
                                </div>
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_passing_year" class="kts-form-label">Passing Year</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </span>
                                    <select id="reg_passing_year" name="passing_year" class="kts-input kts-select">
                                        <option value="">Select Passing Year</option>
                                        @for ($yr = 2029; $yr >= 2016; $yr--)
                                            <option value="{{ $yr }}" @selected((string) old('passing_year') === (string) $yr)>{{ $yr }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <div class="kts-form-group kts-col-span-2">
                                <span class="kts-form-label">Current Status <span class="kts-required-star">*</span></span>
                                <div class="kts-radio-group">
                                    @php $statusVal = old('current_status', 'Student'); @endphp
                                    @foreach (['Student', 'Fresher', 'Working Professional'] as $statusOption)
                                        <label class="kts-radio-label">
                                            <input type="radio" name="current_status" value="{{ $statusOption }}" @checked($statusVal === $statusOption) required>
                                            <span>{{ $statusOption }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('current_status') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Parent / Guardian Details -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">3</span>
                            <h2>Parent / Guardian Details</h2>
                        </div>
                        <div class="kts-reg-grid-2">
                            <div class="kts-form-group">
                                <label for="reg_guardian_name" class="kts-form-label">Parent / Guardian Name</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </span>
                                    <input type="text" id="reg_guardian_name" name="guardian_name" value="{{ old('guardian_name') }}" class="kts-input @error('guardian_name') is-invalid @enderror" placeholder="Enter parent / guardian name" maxlength="100">
                                </div>
                                @error('guardian_name') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_guardian_mobile" class="kts-form-label">Contact Number</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                    </span>
                                    <input type="tel" id="reg_guardian_mobile" name="guardian_mobile" value="{{ old('guardian_mobile') }}" class="kts-input @error('guardian_mobile') is-invalid @enderror" placeholder="Enter 10-digit contact number" maxlength="10" inputmode="numeric">
                                </div>
                                @error('guardian_mobile') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Address Details -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">4</span>
                            <h2>Address Details</h2>
                        </div>
                        <div class="kts-reg-grid-3">
                            <div class="kts-form-group">
                                <label for="reg_city" class="kts-form-label">Current City</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </span>
                                    <input type="text" id="reg_city" name="city" value="{{ old('city') }}" class="kts-input" placeholder="Enter current city" maxlength="80">
                                </div>
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_state" class="kts-form-label">State</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </span>
                                    <select id="reg_state" name="state" class="kts-input kts-select">
                                        <option value="">Select state</option>
                                        @foreach (['Uttar Pradesh', 'Delhi NCR', 'Haryana', 'Bihar', 'Madhya Pradesh', 'Rajasthan', 'Maharashtra', 'Karnataka', 'Other'] as $st)
                                            <option value="{{ $st }}" @selected(old('state') === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_pin" class="kts-form-label">PIN Code</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="13" y2="12"/></svg>
                                    </span>
                                    <input type="text" id="reg_pin" name="pin_code" value="{{ old('pin_code') }}" class="kts-input @error('pin_code') is-invalid @enderror" placeholder="Enter PIN code" maxlength="6" inputmode="numeric">
                                </div>
                                @error('pin_code') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="kts-form-group">
                            <label for="reg_address" class="kts-form-label">Current Address</label>
                            <textarea id="reg_address" name="address" class="kts-textarea" placeholder="Enter your complete current address" maxlength="300">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <!-- Section 5: How Did You Hear About Us? -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">5</span>
                            <h2>How Did You Hear About Us?</h2>
                        </div>
                        @php $oldHeard = is_array(old('heard_about')) ? old('heard_about') : []; @endphp
                        <div class="kts-heard-row">
                            @foreach (['Friend', 'LinkedIn', 'WhatsApp', 'Instagram', 'Facebook', 'YouTube', 'Google', 'Other'] as $sourceOption)
                                <label class="kts-checkbox-label">
                                    <input type="checkbox" name="heard_about[]" value="{{ $sourceOption }}" @checked(in_array($sourceOption, $oldHeard, true))>
                                    <span>{{ $sourceOption }}</span>
                                </label>
                            @endforeach
                            <input type="text" name="heard_other" value="{{ old('heard_other') }}" class="kts-input kts-input-noicon kts-heard-other" placeholder="Please specify" maxlength="120" aria-label="Please specify other source">
                        </div>
                    </div>

                    <!-- Captcha + Declaration -->
                    <div class="kts-reg-footer-row">
                        <div class="kts-reg-captcha-box">
                            <label for="reg_captcha" class="kts-form-label">Captcha Verification <span class="kts-required-star">*</span></label>
                            <div class="kts-captcha-row">
                                <input type="text" id="reg_captcha" name="captcha" class="kts-input kts-input-noicon kts-captcha-input @error('captcha') is-invalid @enderror" placeholder="Enter CAPTCHA" maxlength="5" autocomplete="off" required>
                                <img src="{{ route('captcha.image') }}" alt="Security Captcha" class="kts-captcha-img" data-captcha-img>
                                <button type="button" class="kts-captcha-refresh" data-refresh-captcha aria-label="Refresh Captcha" title="Refresh Captcha">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                                    </svg>
                                </button>
                            </div>
                            @error('captcha') <span class="kts-field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="kts-reg-declaration">
                            <label class="kts-checkbox-label">
                                <input type="checkbox" name="declaration" value="1" @checked(old('declaration')) required>
                                <span>I confirm that the information provided is true and correct to the best of my knowledge. <span class="kts-required-star">*</span></span>
                            </label>
                            @error('declaration') <span class="kts-field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="kts-reg-submit-wrap">
                        <button type="submit" class="kts-btn-submit kts-btn-reg-submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>
                            <span>Submit Registration</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
