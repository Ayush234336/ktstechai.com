<div id="consultationModal" class="kts-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="consultationModalTitle" aria-hidden="true">
    <div class="kts-modal-dialog kts-consultation-dialog">
        <button type="button" id="closeConsultationModal" class="kts-modal-close" aria-label="Close Consultation Form">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <!-- Left Info Panel -->
        <div class="kts-modal-info-panel kts-consult-info-panel">
            <div>
                <div class="kts-consult-lead-icon" aria-hidden="true">
                    @include('partials.kts-program-icon', ['name' => 'chat-dots'])
                </div>
                <h2 id="consultationModalTitle" class="kts-modal-hero-heading">
                    Request a<br>Project Consultation
                </h2>
                <p class="kts-modal-hero-sub">
                    Share your project idea and our engineering team will get in touch with a tailored plan, architecture and next steps.
                </p>

                <ul class="kts-modal-features">
                    <li>
                        <span class="kts-modal-feat-icon kts-consult-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'code'])
                        </span>
                        <span>Discuss Your Requirements</span>
                    </li>
                    <li>
                        <span class="kts-modal-feat-icon kts-consult-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'layers'])
                        </span>
                        <span>Get Technical Guidance</span>
                    </li>
                    <li>
                        <span class="kts-modal-feat-icon kts-consult-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'gear'])
                        </span>
                        <span>Evaluate the Best Approach</span>
                    </li>
                    <li>
                        <span class="kts-modal-feat-icon kts-consult-feat-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'calendar'])
                        </span>
                        <span>Plan Next Steps</span>
                    </li>
                </ul>
            </div>

            <svg class="kts-modal-wave" viewBox="0 0 360 54" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,26 C80,6 150,44 230,24 C290,10 330,30 360,44 L360,54 L0,54 Z" fill="#14B8A6" opacity="0.75"/>
                <path d="M0,36 C95,18 175,48 270,32 C315,24 342,36 360,48 L360,54 L0,54 Z" fill="#0D9488"/>
            </svg>
        </div>

        <!-- Right Form Panel -->
        <div class="kts-modal-form-panel kts-consult-form-panel">
            <div id="consultationFormAlert" class="kts-form-alert" role="status" aria-live="polite"></div>

            <form id="consultationForm" method="POST" action="{{ route('consultations.store') }}" novalidate>
                @csrf
                <div class="hp-field" aria-hidden="true">
                    <label for="consultation_website">Website</label>
                    <input type="text" id="consultation_website" name="website" value="" tabindex="-1" autocomplete="off">
                </div>

                <div class="kts-modal-grid-2">
                    <div class="kts-form-group">
                        <label for="consultation_full_name" class="kts-form-label">Full Name <span class="kts-required-star">*</span></label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input type="text" id="consultation_full_name" name="full_name" class="kts-input" placeholder="Enter your full name" maxlength="100" required>
                        </div>
                        <span class="kts-field-error" data-error-for="full_name"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="consultation_email" class="kts-form-label">Email Address <span class="kts-required-star">*</span></label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <input type="email" id="consultation_email" name="email" class="kts-input" placeholder="Enter your email address" maxlength="150" required>
                        </div>
                        <span class="kts-field-error" data-error-for="email"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="consultation_mobile" class="kts-form-label">Phone Number <span class="kts-required-star">*</span></label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                            </span>
                            <input type="tel" id="consultation_mobile" name="mobile" class="kts-input" placeholder="Enter your phone number" maxlength="10" inputmode="numeric" required>
                        </div>
                        <span class="kts-field-error" data-error-for="mobile"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="consultation_organization" class="kts-form-label">Organization / Company <span class="kts-required-star">*</span></label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'building'])
                            </span>
                            <input type="text" id="consultation_organization" name="organization" class="kts-input" placeholder="Company or institution name" maxlength="150" required>
                        </div>
                        <span class="kts-field-error" data-error-for="organization"></span>
                    </div>
                </div>

                <div class="kts-form-group">
                    <label for="consultation_project_type" class="kts-form-label">Project Type / Area of Interest <span class="kts-required-star">*</span></label>
                    <div class="kts-input-wrap">
                        <span class="kts-input-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'layers'])
                        </span>
                        <select id="consultation_project_type" name="project_type" class="kts-input kts-select" required>
                            <option value="">Select project type</option>
                            @foreach (\App\Http\Requests\StoreConsultationRequest::PROJECT_TYPES as $projectType)
                                <option value="{{ $projectType }}">{{ $projectType }}</option>
                            @endforeach
                        </select>
                    </div>
                    <span class="kts-field-error" data-error-for="project_type"></span>
                </div>

                <div class="kts-form-group">
                    <label for="consultation_project_details" class="kts-form-label">Project Details / Requirements <span class="kts-required-star">*</span></label>
                    <div class="kts-input-wrap kts-textarea-icon-wrap">
                        <span class="kts-input-icon kts-textarea-icon" aria-hidden="true">
                            @include('partials.kts-program-icon', ['name' => 'checklist'])
                        </span>
                        <textarea id="consultation_project_details" name="project_details" class="kts-textarea kts-textarea-with-icon" placeholder="Briefly describe your project, goals, and key requirements..." maxlength="2500" required></textarea>
                    </div>
                    <span class="kts-field-error" data-error-for="project_details"></span>
                </div>

                <div class="kts-modal-grid-2">
                    <div class="kts-form-group">
                        <label for="consultation_timeline" class="kts-form-label">Estimated Timeline</label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'calendar'])
                            </span>
                            <select id="consultation_timeline" name="estimated_timeline" class="kts-input kts-select">
                                <option value="">Select timeline</option>
                                @foreach (\App\Http\Requests\StoreConsultationRequest::TIMELINES as $timeline)
                                    <option value="{{ $timeline }}">{{ $timeline }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="kts-field-error" data-error-for="estimated_timeline"></span>
                    </div>

                    <div class="kts-form-group">
                        <label for="consultation_budget" class="kts-form-label">Budget Range (Optional)</label>
                        <div class="kts-input-wrap">
                            <span class="kts-input-icon" aria-hidden="true">
                                @include('partials.kts-program-icon', ['name' => 'coins'])
                            </span>
                            <select id="consultation_budget" name="budget_range" class="kts-input kts-select">
                                <option value="">Select budget range</option>
                                @foreach (\App\Http\Requests\StoreConsultationRequest::BUDGET_RANGES as $budget)
                                    <option value="{{ $budget }}">{{ $budget }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="kts-field-error" data-error-for="budget_range"></span>
                    </div>
                </div>

                <div class="kts-form-group">
                    <div class="kts-captcha-row">
                        <label for="consultation_captcha" class="kts-captcha-label">Enter Captcha <span class="kts-required-star">*</span></label>
                        <img
                            id="consultationCaptchaImg"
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
                        <input type="text" id="consultation_captcha" name="captcha" class="kts-input kts-input-noicon kts-captcha-input" placeholder="Enter captcha" maxlength="5" autocomplete="off" required>
                    </div>
                    <span class="kts-field-error" data-error-for="captcha"></span>
                </div>

                <button type="submit" id="consultationSubmitBtn" class="kts-btn-submit kts-btn-submit-pill">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                    <span id="consultationSubmitText">Request Consultation</span>
                </button>
            </form>
        </div>
    </div>
</div>
