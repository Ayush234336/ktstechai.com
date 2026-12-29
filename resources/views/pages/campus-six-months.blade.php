@extends('layouts.app')

@section('title', 'Six Month Live Projects | Campus Training - KtsTechAi')

@section('content')
    <section class="kts-campus-hero">
        <div class="kts-container kts-campus-hero-grid">
            <!-- Left Content -->
            <div class="kts-campus-hero-left">
                <span class="kts-campus-kicker">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 9.18V16c0 2.21 3.13 4 7 4s7-1.79 7-4v-3.82L12 16l-7-3.82z"/>
                    </svg>
                    <span>CAMPUS TRAINING PROGRAM</span>
                </span>

                <h1 class="kts-campus-title">
                    Six Month <span class="text-cyan">Live Projects</span>
                </h1>

                <p class="kts-campus-sub">
                    Gain real-world, industry-level experience by working on end-to-end live projects for 6 months and become job-ready with practical skills.
                </p>

                <div class="kts-campus-glass-grid">
                    <div class="kts-glass-chip">Real-World Live Projects</div>
                    <div class="kts-glass-chip">Industry Mentorship</div>
                    <div class="kts-glass-chip">Hands-On Implementation</div>
                    <div class="kts-glass-chip">Project Portfolio</div>
                </div>

                <div class="kts-campus-strip-mini">
                    <span>Industry-Aligned Projects</span>
                    <span>Expert Mentors</span>
                    <span>Hands-On Learning</span>
                    <span>Placement Support</span>
                </div>
            </div>

            <!-- Right Proposal Form Card -->
            <div class="kts-campus-form-card">
                <div class="kts-campus-form-header">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/>
                        <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>
                    </svg>
                    <div>
                        <h2>Apply for<br>Six Month Live Projects Program</h2>
                        <p>Get detailed program information, project topics and batch updates.</p>
                    </div>
                </div>

                <div class="kts-campus-form-body">
                    @if (session('proposal_success'))
                        <div class="kts-form-alert kts-form-alert-success is-visible" role="status">
                            {{ session('proposal_success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('campus.proposal.store') }}" novalidate>
                        @csrf
                        <div class="hp-field" aria-hidden="true">
                            <label for="campus_website">Website</label>
                            <input type="text" id="campus_website" name="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="kts-form-group">
                            <label for="campus_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <input type="text" id="campus_full_name" name="full_name" value="{{ old('full_name') }}" class="kts-input @error('full_name') is-invalid @enderror" placeholder="Enter your full name" maxlength="100" required>
                            </div>
                            @error('full_name') <span class="kts-field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="kts-modal-grid-2">
                            <div class="kts-form-group">
                                <label for="campus_email" class="kts-form-label">Email Address <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <input type="email" id="campus_email" name="email" value="{{ old('email') }}" class="kts-input @error('email') is-invalid @enderror" placeholder="Enter your email address" maxlength="150" required>
                                </div>
                                @error('email') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="campus_mobile" class="kts-form-label">Mobile Number <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon kts-prefix-91" aria-hidden="true">+91</span>
                                    <input type="tel" id="campus_mobile" name="mobile" value="{{ old('mobile') }}" class="kts-input kts-input-91 @error('mobile') is-invalid @enderror" placeholder="Enter 10-digit mobile number" maxlength="10" inputmode="numeric" required>
                                </div>
                                @error('mobile') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="campus_college" class="kts-form-label">College / University <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/></svg>
                                    </span>
                                    <input type="text" id="campus_college" name="college" value="{{ old('college') }}" class="kts-input @error('college') is-invalid @enderror" placeholder="Enter college / university name" maxlength="180" required>
                                </div>
                                @error('college') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="kts-form-group">
                                <label for="campus_status" class="kts-form-label">Current Status <span class="kts-required-star">*</span></label>
                                <div class="kts-input-wrap">
                                    <span class="kts-input-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    </span>
                                    <select id="campus_status" name="current_status" class="kts-input kts-select @error('current_status') is-invalid @enderror" required>
                                        <option value="">Select (Student / Fresher)</option>
                                        @foreach (['Student', 'Fresher', 'Working Professional', 'Faculty / TPO'] as $st)
                                            <option value="{{ $st }}" @selected(old('current_status') === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('current_status') <span class="kts-field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="kts-form-group">
                            <label for="campus_program" class="kts-form-label">Program of Interest <span class="kts-required-star">*</span></label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/></svg>
                                </span>
                                <select id="campus_program" name="program" class="kts-input kts-select" required>
                                    @foreach (['Six Month Live Projects', 'AI-Enabled Java Full Stack Development', 'AI-Enabled Python Full Stack Development', 'AI & GEN AI Campus Training', 'Full Stack Campus Training', 'AI-Powered Testing Campus Training'] as $prog)
                                        <option value="{{ $prog }}" @selected(old('program', request('program', 'Six Month Live Projects')) === $prog)>{{ $prog }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('program') <span class="kts-field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="kts-form-group">
                            <label for="campus_students" class="kts-form-label">Number of Students Interested</label>
                            <div class="kts-input-wrap">
                                <span class="kts-input-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
                                </span>
                                <select id="campus_students" name="student_count" class="kts-input kts-select">
                                    <option value="">Select Number of Students</option>
                                    @foreach (['1 (Individual)', '2 - 10 Students', '11 - 30 Students', '30+ College Batch'] as $cnt)
                                        <option value="{{ $cnt }}" @selected(old('student_count') === $cnt)>{{ $cnt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="kts-form-group">
                            <div class="kts-captcha-row">
                                <label for="campus_captcha" class="kts-captcha-label">Captcha <span class="kts-required-star">*</span></label>
                                <img src="{{ route('captcha.image') }}" alt="Security Captcha" class="kts-captcha-img" data-captcha-img>
                                <button type="button" class="kts-captcha-refresh" data-refresh-captcha aria-label="Refresh Captcha" title="Refresh Captcha">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                                    </svg>
                                </button>
                                <input type="text" id="campus_captcha" name="captcha" class="kts-input kts-input-noicon kts-captcha-input @error('captcha') is-invalid @enderror" placeholder="Enter captcha" maxlength="5" autocomplete="off" required>
                            </div>
                            @error('captcha') <span class="kts-field-error">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="kts-btn-submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>
                            <span>Register for Proposal &rarr;</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Program Highlights Strip -->
    <section class="kts-highlights-strip-wrap">
        <div class="kts-container">
            <div class="kts-highlights-strip">
                <div class="kts-hl-badge">
                    <strong>Program<br>Highlights</strong>
                </div>
                <div class="kts-hl-items">
                    <div class="kts-hl-item">
                        <span class="kts-hl-label">Program Duration</span>
                        <strong>6 Months</strong>
                    </div>
                    <div class="kts-hl-item">
                        <span class="kts-hl-label">Mode</span>
                        <strong>Online / Hybrid</strong>
                    </div>
                    <div class="kts-hl-item">
                        <span class="kts-hl-label">Project Type</span>
                        <strong>Live &amp; Industry-Based</strong>
                    </div>
                    <div class="kts-hl-item">
                        <span class="kts-hl-label">Outcome</span>
                        <strong>Job-Ready Skills</strong>
                    </div>
                    <div class="kts-hl-item">
                        <span class="kts-hl-label">Ideal For</span>
                        <strong>Students &amp; Freshers</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
