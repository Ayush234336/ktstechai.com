document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobileNavToggle');
    const primaryNav = document.getElementById('primaryNav');
    const campusDropdown = document.getElementById('campusDropdown');
    const campusMenuBtn = document.getElementById('campusMenuBtn');

    const modal = document.getElementById('enquiryModal');
    const closeBtn = document.getElementById('closeEnquiryModal');
    const modalForm = document.getElementById('modalEnquiryForm');
    const modalAlert = document.getElementById('modalFormAlert');
    const modalSubmitBtn = document.getElementById('modalSubmitBtn');
    const modalSubmitText = document.getElementById('modalSubmitText');
    const modalCourseInput = document.getElementById('modal_course');
    const modalCaptchaInput = document.getElementById('modal_captcha');
    const modalCaptchaImg = document.getElementById('modalCaptchaImg');

    const consultModal = document.getElementById('consultationModal');
    const consultCloseBtn = document.getElementById('closeConsultationModal');
    const consultForm = document.getElementById('consultationForm');
    const consultAlert = document.getElementById('consultationFormAlert');
    const consultSubmitBtn = document.getElementById('consultationSubmitBtn');
    const consultSubmitText = document.getElementById('consultationSubmitText');
    const consultCaptchaInput = document.getElementById('consultation_captcha');
    const consultCaptchaImg = document.getElementById('consultationCaptchaImg');

    const photoInput = document.getElementById('reg_photo');
    const photoPreview = document.getElementById('regPhotoPreview');
    const photoPlaceholder = document.getElementById('regPhotoPlaceholder');

    const captchaBaseUrl = document.body.dataset.captchaUrl || '/captcha/image';
    const shouldAutoOpen = document.body.dataset.autoEnquiry === '1';
    const autoDelayMs = parseInt(document.body.dataset.enquiryDelay || '3000', 10);
    const MODAL_SHOWN_KEY = 'kts_enquiry_auto_shown';

    let autoOpenTimer = null;
    let lastFocusedElement = null;

    function hasAutoModalBeenShown() {
        try {
            return window.sessionStorage.getItem(MODAL_SHOWN_KEY) === '1';
        } catch (_e) {
            return false;
        }
    }

    function markAutoModalShown() {
        try {
            window.sessionStorage.setItem(MODAL_SHOWN_KEY, '1');
        } catch (_e) {
            // Ignore storage restrictions in private browsing
        }
    }

    // Mobile navigation toggle
    if (mobileToggle && primaryNav) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        primaryNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (link === campusMenuBtn && window.innerWidth <= 920) {
                    return;
                }
                primaryNav.classList.remove('is-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
                if (campusDropdown && campusMenuBtn) {
                    campusDropdown.classList.remove('is-open');
                    campusMenuBtn.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    // Professional & Campus Training Mega Dropdown (hover opens on desktop; clicking link opens landing page)
    const megaTabBtns = Array.from(document.querySelectorAll('[data-mega-tab]'));
    const megaPanels = Array.from(document.querySelectorAll('[data-mega-panel]'));

    function activateMegaTab(targetTab) {
        if (!targetTab) return;
        megaTabBtns.forEach((tabBtn) => {
            const isActive = tabBtn.getAttribute('data-mega-tab') === targetTab;
            tabBtn.classList.toggle('is-active', isActive);
            tabBtn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
        megaPanels.forEach((panel) => {
            const isActive = panel.getAttribute('data-mega-panel') === targetTab;
            panel.classList.toggle('is-active', isActive);
        });
    }

    megaTabBtns.forEach((tabBtn) => {
        const target = tabBtn.getAttribute('data-mega-tab');
        tabBtn.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            activateMegaTab(target);
        });
        tabBtn.addEventListener('mouseenter', () => {
            if (window.innerWidth > 920) {
                activateMegaTab(target);
            }
        });
    });

    if (campusDropdown && campusMenuBtn) {
        let megaHoverCloseTimer = null;

        const openDesktopMegaMenu = () => {
            if (megaHoverCloseTimer !== null) {
                clearTimeout(megaHoverCloseTimer);
                megaHoverCloseTimer = null;
            }
            campusDropdown.classList.add('is-open');
            campusMenuBtn.setAttribute('aria-expanded', 'true');
        };

        const scheduleCloseDesktopMegaMenu = () => {
            if (megaHoverCloseTimer !== null) {
                clearTimeout(megaHoverCloseTimer);
            }
            megaHoverCloseTimer = setTimeout(() => {
                campusDropdown.classList.remove('is-open');
                campusMenuBtn.setAttribute('aria-expanded', 'false');
                megaHoverCloseTimer = null;
            }, 240);
        };

        campusDropdown.addEventListener('mouseenter', () => {
            if (window.innerWidth > 920) {
                openDesktopMegaMenu();
            }
        });

        campusDropdown.addEventListener('mouseleave', () => {
            if (window.innerWidth > 920) {
                scheduleCloseDesktopMegaMenu();
            }
        });

        campusMenuBtn.addEventListener('click', (event) => {
            if (window.innerWidth <= 920) {
                const currentlyOpen = campusDropdown.classList.contains('is-open');
                if (!currentlyOpen) {
                    event.preventDefault();
                    event.stopPropagation();
                    campusDropdown.classList.add('is-open');
                    campusMenuBtn.setAttribute('aria-expanded', 'true');
                }
            }
        });

        document.addEventListener('click', (event) => {
            if (campusDropdown.classList.contains('is-open') && !campusDropdown.contains(event.target)) {
                campusDropdown.classList.remove('is-open');
                campusMenuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function refreshAllCaptchas(targetImg) {
        const stamp = `${Date.now()}-${Math.floor(Math.random() * 10000)}`;
        const url = `${captchaBaseUrl}?v=${encodeURIComponent(stamp)}`;

        if (targetImg) {
            targetImg.src = url;
            return;
        }

        document.querySelectorAll('[data-captcha-img]').forEach((img) => {
            if (img === modalCaptchaImg && modal && !modal.classList.contains('is-open')) {
                return;
            }
            if (img === consultCaptchaImg && consultModal && !consultModal.classList.contains('is-open')) {
                return;
            }
            img.src = url;
        });
    }

    function clearFormErrors(form) {
        if (!form) return;
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
        });
        form.querySelectorAll('.is-invalid').forEach((input) => {
            input.classList.remove('is-invalid');
        });
    }

    function showBoxAlert(alertEl, type, message) {
        if (!alertEl) return;
        alertEl.className = `kts-form-alert is-visible ${
            type === 'success' ? 'kts-form-alert-success' : 'kts-form-alert-error'
        }`;
        alertEl.textContent = message;
    }

    function hideBoxAlert(alertEl) {
        if (!alertEl) return;
        alertEl.className = 'kts-form-alert';
        alertEl.textContent = '';
    }

    function showAlert(type, message) {
        showBoxAlert(modalAlert, type, message);
    }

    function hideAlert() {
        hideBoxAlert(modalAlert);
    }

    function openConsultationModal() {
        if (!consultModal) return;

        if (!consultModal.classList.contains('is-open')) {
            lastFocusedElement = document.activeElement;
        }

        hideBoxAlert(consultAlert);
        clearFormErrors(consultForm);
        refreshAllCaptchas(consultCaptchaImg);

        consultModal.classList.add('is-open');
        consultModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('kts-modal-open');

        const firstField = document.getElementById('consultation_full_name');
        if (firstField) {
            setTimeout(() => firstField.focus(), 60);
        }
    }

    function closeConsultationModal() {
        if (!consultModal || !consultModal.classList.contains('is-open')) return;
        consultModal.classList.remove('is-open');
        consultModal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('kts-modal-open');

        if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
            lastFocusedElement.focus();
        }
    }

    function openEnquiryModal(prefillCourse) {
        if (!modal) return;

        if (autoOpenTimer !== null) {
            clearTimeout(autoOpenTimer);
            autoOpenTimer = null;
        }
        markAutoModalShown();

        if (!modal.classList.contains('is-open')) {
            lastFocusedElement = document.activeElement;
        }

        if (prefillCourse && modalCourseInput) {
            modalCourseInput.value = prefillCourse;
        }

        hideAlert();
        clearFormErrors(modalForm);
        refreshAllCaptchas(modalCaptchaImg);

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('kts-modal-open');

        const firstField = document.getElementById('modal_full_name');
        if (firstField) {
            setTimeout(() => firstField.focus(), 60);
        }
    }

    function closeEnquiryModal() {
        if (!modal || !modal.classList.contains('is-open')) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('kts-modal-open');

        if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
            lastFocusedElement.focus();
        }
    }

    // Bind all modal enquiry triggers
    document.querySelectorAll('[data-open-enquiry]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const course = btn.getAttribute('data-course') || '';
            openEnquiryModal(course);
        });
    });

    // Bind project consultation modal triggers (Services -> Customer Engagement)
    document.querySelectorAll('[data-open-consultation]').forEach((btn) => {
        btn.addEventListener('click', openConsultationModal);
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeEnquiryModal);
    }

    if (consultCloseBtn) {
        consultCloseBtn.addEventListener('click', closeConsultationModal);
    }

    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeEnquiryModal();
            }
        });
    }

    if (consultModal) {
        consultModal.addEventListener('click', (event) => {
            if (event.target === consultModal) {
                closeConsultationModal();
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (consultModal && consultModal.classList.contains('is-open')) {
                closeConsultationModal();
            }
            if (modal && modal.classList.contains('is-open')) {
                closeEnquiryModal();
            }
            if (campusDropdown && campusDropdown.classList.contains('is-open') && campusMenuBtn) {
                campusDropdown.classList.remove('is-open');
                campusMenuBtn.setAttribute('aria-expanded', 'false');
            }
        }
    });

    // Self-hosted SweetAlert confirmation with 5-second auto-close timer on Career Registration
    const swalBackdrop = document.getElementById('ktsSwalBackdrop');
    const swalTrigger = document.querySelector('[data-swal-auto="1"]');
    if (swalBackdrop && swalTrigger) {
        const swalTitleEl = document.getElementById('ktsSwalTitle');
        const swalMessageEl = document.getElementById('ktsSwalMessage');
        const swalSecondsEl = document.getElementById('ktsSwalSeconds');
        const swalProgressEl = document.getElementById('ktsSwalProgressBar');
        const swalConfirmBtn = document.getElementById('ktsSwalConfirmBtn');

        const timerMs = Math.max(1000, parseInt(swalTrigger.getAttribute('data-swal-timer') || '5000', 10));
        let remainingSeconds = Math.ceil(timerMs / 1000);
        let autoCloseTimeout = null;
        let countdownInterval = null;

        const closeSwal = () => {
            if (autoCloseTimeout !== null) {
                clearTimeout(autoCloseTimeout);
                autoCloseTimeout = null;
            }
            if (countdownInterval !== null) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }
            swalBackdrop.classList.remove('is-open');
            swalBackdrop.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('kts-modal-open');
        };

        if (swalTitleEl) {
            swalTitleEl.textContent = swalTrigger.getAttribute('data-swal-title') || 'Registration Successfully';
        }
        if (swalMessageEl) {
            swalMessageEl.textContent = swalTrigger.getAttribute('data-swal-message') || '';
        }
        if (swalSecondsEl) {
            swalSecondsEl.textContent = String(remainingSeconds);
        }

        swalBackdrop.classList.add('is-open');
        swalBackdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('kts-modal-open');

        if (swalProgressEl) {
            swalProgressEl.classList.remove('is-animating');
            void swalProgressEl.offsetWidth;
            swalProgressEl.classList.add('is-animating');
        }

        if (swalConfirmBtn) {
            setTimeout(() => swalConfirmBtn.focus(), 60);
            swalConfirmBtn.addEventListener('click', closeSwal);
        }

        swalBackdrop.addEventListener('click', (event) => {
            if (event.target === swalBackdrop) {
                closeSwal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && swalBackdrop.classList.contains('is-open')) {
                closeSwal();
            }
        });

        countdownInterval = setInterval(() => {
            remainingSeconds = Math.max(0, remainingSeconds - 1);
            if (swalSecondsEl) {
                swalSecondsEl.textContent = String(remainingSeconds);
            }
            if (remainingSeconds <= 0 && countdownInterval !== null) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }
        }, 1000);

        autoCloseTimeout = setTimeout(closeSwal, timerMs);
    }

    // Captcha refresh buttons
    document.querySelectorAll('[data-refresh-captcha]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('.kts-captcha-row');
            const img = row ? row.querySelector('[data-captcha-img]') : null;
            const input = row ? row.querySelector('input[name="captcha"]') : null;
            refreshAllCaptchas(img);
            if (input) {
                input.value = '';
                input.focus();
            }
        });
    });

    // Normalize 10-digit numeric fields on input
    document.querySelectorAll('input[name="mobile"], input[name="whatsapp_number"], input[name="guardian_mobile"], input[name="reference_mobile"]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 10);
        });
    });

    // Clear field validation red state automatically once the user enters or picks a value
    const clearFieldErrorState = (control) => {
        if (!control) return;

        let isFilled = false;
        if (control.type === 'checkbox') {
            isFilled = control.checked;
        } else if (control.type === 'radio') {
            const scope = control.form || document;
            isFilled = Boolean(scope.querySelector(`input[name="${control.name}"]:checked`));
        } else {
            isFilled = control.value.trim() !== '';
        }

        if (!isFilled) return;

        if (control.type === 'radio' && control.form) {
            control.form.querySelectorAll(`input[name="${control.name}"]`).forEach((radio) => {
                radio.classList.remove('is-invalid');
            });
        } else {
            control.classList.remove('is-invalid');
        }

        const errorContainer = control.closest(
            '.kts-form-group, .kts-reg-captcha-box, .kts-reg-declaration, .kts-reg-top-field'
        );
        if (errorContainer) {
            errorContainer.querySelectorAll('.kts-field-error').forEach((errSpan) => {
                errSpan.textContent = '';
            });
        }
    };

    // Optional "Same as Current Address" copy helper on Career Registration form
    const sameAsCurrentCheckbox = document.getElementById('regSameAsCurrent');
    if (sameAsCurrentCheckbox) {
        const currentStreet = document.getElementById('reg_current_street');
        const currentCity = document.getElementById('reg_current_city');
        const currentState = document.getElementById('reg_current_state');
        const currentCountry = document.getElementById('reg_current_country');
        const currentPin = document.getElementById('reg_current_pin');
        const permanentStreet = document.getElementById('reg_permanent_street');
        const permanentCity = document.getElementById('reg_permanent_city');
        const permanentState = document.getElementById('reg_permanent_state');
        const permanentCountry = document.getElementById('reg_permanent_country');
        const permanentPin = document.getElementById('reg_permanent_pin');

        const addressPairs = [
            [currentStreet, permanentStreet],
            [currentCity, permanentCity],
            [currentState, permanentState],
            [currentCountry, permanentCountry],
            [currentPin, permanentPin],
        ];

        const syncPermanentAddress = () => {
            if (!sameAsCurrentCheckbox.checked) return;
            addressPairs.forEach(([sourceField, targetField]) => {
                if (!sourceField || !targetField) return;
                targetField.value = sourceField.value;
                clearFieldErrorState(targetField);
            });
        };

        sameAsCurrentCheckbox.addEventListener('change', syncPermanentAddress);
        [currentStreet, currentCity, currentState, currentCountry, currentPin].forEach((field) => {
            if (!field) return;
            field.addEventListener('input', syncPermanentAddress);
            field.addEventListener('change', syncPermanentAddress);
        });
    }

    document.querySelectorAll('input[name="pin_code"], input[name="current_pin_code"], input[name="permanent_pin_code"]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 6);
        });
    });

    // Print trigger for Student Registration Record view
    document.querySelectorAll('[data-print-record]').forEach((btn) => {
        btn.addEventListener('click', () => {
            window.print();
        });
    });

    // Auto-uppercase captcha input
    document.querySelectorAll('input[name="captcha"]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 5);
        });
    });

    document
        .querySelectorAll('.kts-reg-card form, .kts-contact-form-card form, .kts-campus-form-card form, .kts-modal-form-panel form')
        .forEach((formEl) => {
            formEl.querySelectorAll('input, select, textarea').forEach((control) => {
                control.addEventListener('input', () => clearFieldErrorState(control));
                control.addEventListener('change', () => clearFieldErrorState(control));
            });
        });

    // Full Reset button on Career Transformation form (clears inputs, validation errors & refreshes captcha)
    const regResetBtn = document.getElementById('regResetBtn');
    const regForm = document.querySelector('.kts-reg-card form');
    if (regResetBtn && regForm) {
        regResetBtn.addEventListener('click', () => {
            regForm.querySelectorAll('input, select, textarea').forEach((field) => {
                if (field.type === 'hidden' || field.name === '_token' || field.name === 'website') {
                    return;
                }
                if (field.type === 'checkbox') {
                    field.checked = false;
                } else if (field.type === 'radio') {
                    field.checked = field.value === 'Student';
                } else if (field.tagName === 'SELECT') {
                    field.selectedIndex = 0;
                } else {
                    field.value = '';
                }
                field.classList.remove('is-invalid');
            });

            regForm.querySelectorAll('.kts-field-error').forEach((errSpan) => {
                errSpan.textContent = '';
            });

            const regCard = regForm.closest('.kts-reg-card');
            if (regCard) {
                regCard.querySelectorAll('.kts-form-alert').forEach((alertBox) => {
                    alertBox.classList.remove('is-visible');
                });
            }

            const regCaptchaImg = regForm.querySelector('[data-captcha-img]');
            refreshAllCaptchas(regCaptchaImg);

            const firstField = document.getElementById('reg_course');
            if (firstField) {
                firstField.focus();
            }
        });
    }

    // Student Photo live preview on Career Transformation registration form
    if (photoInput && photoPreview && photoPlaceholder) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) {
                photoPreview.src = '';
                photoPreview.classList.add('is-hidden');
                photoPlaceholder.classList.remove('is-hidden');
                return;
            }
            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                photoInput.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                if (e.target && typeof e.target.result === 'string') {
                    photoPreview.src = e.target.result;
                    photoPreview.classList.remove('is-hidden');
                    photoPlaceholder.classList.add('is-hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // Shared AJAX submission handler for popup modals (#modalEnquiryForm & #consultationForm)
    function bindAjaxModalForm({
        form,
        alertEl,
        submitBtn,
        submitTextEl,
        defaultSubmitText,
        captchaImg,
        captchaInput,
        defaultSuccessMessage,
        defaultErrorMessage,
    }) {
        if (!form) return;

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            hideBoxAlert(alertEl);
            clearFormErrors(form);

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
            const formData = new FormData(form);

            if (submitBtn) submitBtn.disabled = true;
            if (submitTextEl) submitTextEl.textContent = 'Submitting...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken || '',
                    },
                    credentials: 'same-origin',
                    body: formData,
                });

                const contentType = response.headers.get('content-type') || '';
                const payload = contentType.includes('application/json') ? await response.json() : {};

                if (response.ok) {
                    showBoxAlert(alertEl, 'success', payload.message || defaultSuccessMessage);
                    form.reset();
                    refreshAllCaptchas(captchaImg);
                    return;
                }

                if (response.status === 422 && payload.errors) {
                    Object.entries(payload.errors).forEach(([field, messages]) => {
                        const errorSpan = form.querySelector(`[data-error-for="${field}"]`);
                        const inputEl = form.querySelector(`[name="${field}"]`);
                        if (errorSpan && Array.isArray(messages) && messages.length > 0) {
                            errorSpan.textContent = messages[0];
                        }
                        if (inputEl) {
                            inputEl.classList.add('is-invalid');
                        }
                    });

                    if (payload.refresh_captcha) {
                        refreshAllCaptchas(captchaImg);
                        if (captchaInput) captchaInput.value = '';
                    }
                    return;
                }

                if (response.status === 419) {
                    showBoxAlert(alertEl, 'error', 'Your security session expired. Please refresh the page and submit again.');
                    return;
                }

                if (response.status === 429) {
                    showBoxAlert(alertEl, 'error', 'Too many submissions detected. Please wait a minute and try again.');
                    return;
                }

                showBoxAlert(alertEl, 'error', payload.message || defaultErrorMessage);
            } catch (_error) {
                showBoxAlert(alertEl, 'error', 'Network error while submitting your request. Please check your connection and try again.');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (submitTextEl) submitTextEl.textContent = defaultSubmitText;
            }
        });
    }

    bindAjaxModalForm({
        form: modalForm,
        alertEl: modalAlert,
        submitBtn: modalSubmitBtn,
        submitTextEl: modalSubmitText,
        defaultSubmitText: 'Submit Enquiry',
        captchaImg: modalCaptchaImg,
        captchaInput: modalCaptchaInput,
        defaultSuccessMessage: 'Thank you! Your enquiry has been submitted.',
        defaultErrorMessage: 'Unable to submit enquiry right now. Please try again.',
    });

    bindAjaxModalForm({
        form: consultForm,
        alertEl: consultAlert,
        submitBtn: consultSubmitBtn,
        submitTextEl: consultSubmitText,
        defaultSubmitText: 'Request Consultation',
        captchaImg: consultCaptchaImg,
        captchaInput: consultCaptchaInput,
        defaultSuccessMessage: 'Thank you! Your project consultation request has been received.',
        defaultErrorMessage: 'Unable to submit project consultation right now. Please try again.',
    });

    // Auto-open Enquiry Form only ONCE per website visit (3 seconds after landing)
    if (shouldAutoOpen && modal && !hasAutoModalBeenShown()) {
        autoOpenTimer = setTimeout(() => {
            if (!modal.classList.contains('is-open') && !hasAutoModalBeenShown()) {
                openEnquiryModal('');
            }
        }, Math.max(0, autoDelayMs));
    }
});
