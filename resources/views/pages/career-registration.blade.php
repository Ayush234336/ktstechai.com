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

                @php
                    $selectedCourse = old('course', request('program', ''));
                    $courses = [
                        'AI-Powered Data Science',
                        'Full Stack Development',
                        'AI-Powered Software Testing',
                    ];
                    $gradQualifications = [
                        'B.Tech / B.E.',
                        'BCA',
                        'B.Sc (CS / IT / Science)',
                        'MCA',
                        'M.Tech / M.E.',
                        'M.Sc',
                        'BBA / MBA',
                        'B.Com / M.Com',
                        'B.A.',
                        'Diploma / Other Graduate',
                    ];
                    $indianStates = [
                        'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
                        'Delhi NCR', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand',
                        'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur',
                        'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan',
                        'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh',
                        'Uttarakhand', 'West Bengal', 'Chandigarh', 'Jammu & Kashmir', 'Other',
                    ];
                    $countries = [
                        'India', 'United States', 'United Kingdom', 'Canada', 'Australia',
                        'United Arab Emirates', 'Singapore', 'Germany', 'Other',
                    ];
                @endphp

                <form method="POST" action="{{ route('career.registration.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="hp-field" aria-hidden="true">
                        <label for="reg_website">Website</label>
                        <input type="text" id="reg_website" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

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
                                <label for="reg_mobile" class="kts-form-label">Mobile Number (Primary) <span class="kts-required-star">*</span></label>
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

                            <div class="kts-form-group">
                                <label for="reg_secondary_mobile" class="kts-form-label">Mobile Number (Secondary)</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                    </span>
                                    <input type="tel" id="reg_secondary_mobile" name="secondary_mobile" value="{{ old('secondary_mobile') }}" class="kts-input @error('secondary_mobile') is-invalid @enderror" placeholder="Enter 10-digit mobile number (optional)" maxlength="10" inputmode="numeric">
                                </div>
                                @error('secondary_mobile') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_email" class="kts-form-label">Email Address (Primary) <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <input type="email" id="reg_email" name="email" value="{{ old('email') }}" class="kts-input @error('email') is-invalid @enderror" placeholder="Enter your email address" maxlength="150" required>
                                </div>
                                @error('email') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_secondary_email" class="kts-form-label">Email Address (Secondary)</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <input type="email" id="reg_secondary_email" name="secondary_email" value="{{ old('secondary_email') }}" class="kts-input @error('secondary_email') is-invalid @enderror" placeholder="Enter your email address (optional)" maxlength="150">
                                </div>
                                @error('secondary_email') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Educational Details -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">2</span>
                            <h2>Educational Details</h2>
                        </div>
                        <div class="kts-reg-grid-2">
                            <div class="kts-form-group">
                                <label for="reg_graduation_qualification" class="kts-form-label">Graduation Qualification <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/></svg>
                                    </span>
                                    <select id="reg_graduation_qualification" name="graduation_qualification" class="kts-input kts-select @error('graduation_qualification') is-invalid @enderror" required>
                                        <option value="">Select qualification (B.Tech/BCA/B.Sc/MCA/etc.)</option>
                                        @foreach ($gradQualifications as $qual)
                                            <option value="{{ $qual }}" @selected(old('graduation_qualification') === $qual)>{{ $qual }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('graduation_qualification') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_graduation_passout_year" class="kts-form-label">Passout Year <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </span>
                                    <select id="reg_graduation_passout_year" name="graduation_passout_year" class="kts-input kts-select @error('graduation_passout_year') is-invalid @enderror" required>
                                        <option value="">Select passout year</option>
                                        <option value="Pursuing" @selected(old('graduation_passout_year') === 'Pursuing')>Pursuing</option>
                                        @for ($yr = 2029; $yr >= 2012; $yr--)
                                            <option value="{{ $yr }}" @selected((string) old('graduation_passout_year') === (string) $yr)>{{ $yr }}</option>
                                        @endfor
                                    </select>
                                </div>
                                @error('graduation_passout_year') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_masters_qualification" class="kts-form-label">Masters Qualification (If Applicable)</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/></svg>
                                    </span>
                                    <input type="text" id="reg_masters_qualification" name="masters_qualification" value="{{ old('masters_qualification') }}" class="kts-input @error('masters_qualification') is-invalid @enderror" placeholder="Enter masters qualification" maxlength="120">
                                </div>
                                @error('masters_qualification') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_masters_passout_year" class="kts-form-label">Passout Year</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </span>
                                    <select id="reg_masters_passout_year" name="masters_passout_year" class="kts-input kts-select">
                                        <option value="">Select passout year</option>
                                        <option value="Pursuing" @selected(old('masters_passout_year') === 'Pursuing')>Pursuing</option>
                                        @for ($yr = 2029; $yr >= 2012; $yr--)
                                            <option value="{{ $yr }}" @selected((string) old('masters_passout_year') === (string) $yr)>{{ $yr }}</option>
                                        @endfor
                                    </select>
                                </div>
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
                                <label for="reg_father_name" class="kts-form-label">Father Name <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                                    </span>
                                    <input type="text" id="reg_father_name" name="father_name" value="{{ old('father_name') }}" class="kts-input @error('father_name') is-invalid @enderror" placeholder="Enter father's full name" maxlength="100" required>
                                </div>
                                @error('father_name') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_guardian_name" class="kts-form-label">Guardian Name (If Applicable)</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </span>
                                    <input type="text" id="reg_guardian_name" name="guardian_name" value="{{ old('guardian_name') }}" class="kts-input @error('guardian_name') is-invalid @enderror" placeholder="Enter guardian name" maxlength="100">
                                </div>
                                @error('guardian_name') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_guardian_mobile" class="kts-form-label">Contact Number <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                    </span>
                                    <input type="tel" id="reg_guardian_mobile" name="guardian_mobile" value="{{ old('guardian_mobile') }}" class="kts-input @error('guardian_mobile') is-invalid @enderror" placeholder="Enter 10-digit contact number" maxlength="10" inputmode="numeric" required>
                                </div>
                                @error('guardian_mobile') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="reg_guardian_relationship" class="kts-form-label">Guardian Relationship</label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    </span>
                                    <input type="text" id="reg_guardian_relationship" name="guardian_relationship" value="{{ old('guardian_relationship') }}" class="kts-input @error('guardian_relationship') is-invalid @enderror" placeholder="Enter relationship (e.g., Father, Mother, Uncle)" maxlength="60">
                                </div>
                                @error('guardian_relationship') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Address Details (Current + Permanent) -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">4</span>
                            <h2>Address Details</h2>
                        </div>
                        <div class="kts-addr-grid-2">
                            <!-- Current Address Sub-Card -->
                            <div class="kts-addr-card">
                                <div class="kts-addr-card-head">
                                    <div class="kts-addr-head-left">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                                        </svg>
                                        <span>Current Address</span>
                                    </div>
                                </div>

                                <div class="kts-addr-card-body">
                                    <div class="kts-form-group">
                                        <label for="reg_current_street" class="kts-form-label">Street Address <span class="kts-required-star">*</span></label>
                                        <div class="kts-input-wrap kts-textarea-icon-wrap">
                                            <span class="kts-input-icon kts-textarea-icon" aria-hidden="true">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            </span>
                                            <textarea id="reg_current_street" name="current_street_address" class="kts-textarea kts-textarea-with-icon @error('current_street_address') is-invalid @enderror" placeholder="Enter your complete current address" maxlength="300" required>{{ old('current_street_address') }}</textarea>
                                        </div>
                                        @error('current_street_address') <span class="kts-field-error">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="kts-addr-mini-grid-2">
                                        <div class="kts-form-group">
                                            <label for="reg_current_city" class="kts-form-label">City <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
                                                </span>
                                                <input type="text" id="reg_current_city" name="current_city" value="{{ old('current_city') }}" class="kts-input @error('current_city') is-invalid @enderror" placeholder="Enter city" maxlength="80" required>
                                            </div>
                                            @error('current_city') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="kts-form-group">
                                            <label for="reg_current_state" class="kts-form-label">State <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                </span>
                                                <select id="reg_current_state" name="current_state" class="kts-input kts-select @error('current_state') is-invalid @enderror" required>
                                                    <option value="">Select state</option>
                                                    @foreach ($indianStates as $st)
                                                        <option value="{{ $st }}" @selected(old('current_state') === $st)>{{ $st }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('current_state') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="kts-form-group">
                                            <label for="reg_current_country" class="kts-form-label">Country <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                                </span>
                                                <select id="reg_current_country" name="current_country" class="kts-input kts-select @error('current_country') is-invalid @enderror" required>
                                                    <option value="">Select country</option>
                                                    @foreach ($countries as $country)
                                                        <option value="{{ $country }}" @selected(old('current_country', 'India') === $country)>{{ $country }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('current_country') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="kts-form-group">
                                            <label for="reg_current_pin" class="kts-form-label">PIN Code <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="13" y2="12"/></svg>
                                                </span>
                                                <input type="text" id="reg_current_pin" name="current_pin_code" value="{{ old('current_pin_code') }}" class="kts-input @error('current_pin_code') is-invalid @enderror" placeholder="Enter PIN code" maxlength="6" inputmode="numeric" required>
                                            </div>
                                            @error('current_pin_code') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Permanent Address Sub-Card -->
                            <div class="kts-addr-card">
                                <div class="kts-addr-card-head">
                                    <div class="kts-addr-head-left">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                                        </svg>
                                        <span>Permanent Address</span>
                                    </div>
                                    <label class="kts-addr-same-toggle">
                                        <input type="checkbox" id="regSameAsCurrent">
                                        <span>Same as Current</span>
                                    </label>
                                </div>

                                <div class="kts-addr-card-body">
                                    <div class="kts-form-group">
                                        <label for="reg_permanent_street" class="kts-form-label">Street Address <span class="kts-required-star">*</span></label>
                                        <div class="kts-input-wrap kts-textarea-icon-wrap">
                                            <span class="kts-input-icon kts-textarea-icon" aria-hidden="true">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            </span>
                                            <textarea id="reg_permanent_street" name="permanent_street_address" class="kts-textarea kts-textarea-with-icon @error('permanent_street_address') is-invalid @enderror" placeholder="Enter your complete permanent address" maxlength="300" required>{{ old('permanent_street_address') }}</textarea>
                                        </div>
                                        @error('permanent_street_address') <span class="kts-field-error">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="kts-addr-mini-grid-2">
                                        <div class="kts-form-group">
                                            <label for="reg_permanent_city" class="kts-form-label">City <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
                                                </span>
                                                <input type="text" id="reg_permanent_city" name="permanent_city" value="{{ old('permanent_city') }}" class="kts-input @error('permanent_city') is-invalid @enderror" placeholder="Enter city" maxlength="80" required>
                                            </div>
                                            @error('permanent_city') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="kts-form-group">
                                            <label for="reg_permanent_state" class="kts-form-label">State <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                </span>
                                                <select id="reg_permanent_state" name="permanent_state" class="kts-input kts-select @error('permanent_state') is-invalid @enderror" required>
                                                    <option value="">Select state</option>
                                                    @foreach ($indianStates as $st)
                                                        <option value="{{ $st }}" @selected(old('permanent_state') === $st)>{{ $st }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('permanent_state') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="kts-form-group">
                                            <label for="reg_permanent_country" class="kts-form-label">Country <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                                </span>
                                                <select id="reg_permanent_country" name="permanent_country" class="kts-input kts-select @error('permanent_country') is-invalid @enderror" required>
                                                    <option value="">Select country</option>
                                                    @foreach ($countries as $country)
                                                        <option value="{{ $country }}" @selected(old('permanent_country', 'India') === $country)>{{ $country }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('permanent_country') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="kts-form-group">
                                            <label for="reg_permanent_pin" class="kts-form-label">PIN Code <span class="kts-required-star">*</span></label>
                                            <div class="kts-input-wrap">
                                                <span class="kts-input-icon" aria-hidden="true">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="13" y2="12"/></svg>
                                                </span>
                                                <input type="text" id="reg_permanent_pin" name="permanent_pin_code" value="{{ old('permanent_pin_code') }}" class="kts-input @error('permanent_pin_code') is-invalid @enderror" placeholder="Enter PIN code" maxlength="6" inputmode="numeric" required>
                                            </div>
                                            @error('permanent_pin_code') <span class="kts-field-error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 5: Reference Details -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">5</span>
                            <h2>Reference Details</h2>
                        </div>
                        @php $oldHeard = is_array(old('heard_about')) ? old('heard_about') : []; @endphp
                        <div class="kts-ref-split">
                            <div class="kts-ref-left">
                                <div class="kts-sublabel-row">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2" aria-hidden="true"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                                    <span class="kts-form-label">How Did You Hear About Us?</span>
                                </div>
                                <div class="kts-heard-row">
                                    @foreach (['Friend', 'Old Candidate', 'LinkedIn', 'WhatsApp', 'Instagram', 'Facebook', 'YouTube', 'Google', 'Other'] as $sourceOption)
                                        <label class="kts-checkbox-label">
                                            <input type="checkbox" name="heard_about[]" value="{{ $sourceOption }}" @checked(in_array($sourceOption, $oldHeard, true))>
                                            <span>{{ $sourceOption }}</span>
                                        </label>
                                    @endforeach
                                    <input type="text" name="heard_other" value="{{ old('heard_other') }}" class="kts-input kts-input-noicon kts-heard-other" placeholder="Please specify" maxlength="120" aria-label="Please specify other source">
                                </div>
                            </div>

                            <div class="kts-ref-right">
                                <label for="reg_reference_contact" class="kts-sublabel-row">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#085D66" stroke-width="2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                                    <span class="kts-form-label">Reference (Email / Old Candidate)</span>
                                </label>
                                <input type="text" id="reg_reference_contact" name="reference_contact" value="{{ old('reference_contact') }}" class="kts-input kts-input-noicon @error('reference_contact') is-invalid @enderror" placeholder="Enter reference email or old candidate name (optional)" maxlength="150">
                                @error('reference_contact') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 6: Verification & Declaration -->
                    <div class="kts-reg-block">
                        <div class="kts-reg-block-head">
                            <span class="kts-step-num">6</span>
                            <h2>Verification &amp; Declaration</h2>
                        </div>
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
                                    <span>I hereby declare that the information provided above is true and correct to the best of my knowledge. <span class="kts-required-star">*</span></span>
                                </label>
                                @error('declaration') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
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
