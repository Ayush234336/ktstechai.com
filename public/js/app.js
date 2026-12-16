document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobileNavToggle');
    const primaryNav = document.getElementById('primaryNav');
    const modal = document.getElementById('enquiryModal');
    const closeBtn = document.getElementById('closeEnquiryModal');
    const modalForm = document.getElementById('modalEnquiryForm');
    const modalAlert = document.getElementById('modalFormAlert');
    const modalSubmitBtn = document.getElementById('modalSubmitBtn');
    const modalSubmitText = document.getElementById('modalSubmitText');
    const modalCourseInput = document.getElementById('modal_course');
    const modalCaptchaInput = document.getElementById('modal_captcha');
    const modalCaptchaImg = document.getElementById('modalCaptchaImg');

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
                primaryNav.classList.remove('is-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
            });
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

    function showAlert(type, message) {
        if (!modalAlert) return;
        modalAlert.className = `kts-form-alert is-visible ${
            type === 'success' ? 'kts-form-alert-success' : 'kts-form-alert-error'
        }`;
        modalAlert.textContent = message;
    }

    function hideAlert() {
        if (!modalAlert) return;
        modalAlert.className = 'kts-form-alert';
        modalAlert.textContent = '';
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

    // Bind all "Enquire Now" buttons across header, homepage, trainings, services
    document.querySelectorAll('[data-open-enquiry]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const course = btn.getAttribute('data-course') || '';
            openEnquiryModal(course);
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeEnquiryModal);
    }

    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeEnquiryModal();
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
            closeEnquiryModal();
        }
    });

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

    // Normalize mobile digits only on input
    document.querySelectorAll('input[name="mobile"]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 10);
        });
    });

    // Auto-uppercase captcha input
    document.querySelectorAll('input[name="captcha"]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 5);
        });
    });

    // AJAX submission for the popup Enquiry Form
    if (modalForm) {
        modalForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            hideAlert();
            clearFormErrors(modalForm);

            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
            const formData = new FormData(modalForm);

            if (modalSubmitBtn) modalSubmitBtn.disabled = true;
            if (modalSubmitText) modalSubmitText.textContent = 'Submitting...';

            try {
                const response = await fetch(modalForm.action, {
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
                    showAlert('success', payload.message || 'Thank you! Your enquiry has been submitted.');
                    modalForm.reset();
                    refreshAllCaptchas(modalCaptchaImg);
                    return;
                }

                if (response.status === 422 && payload.errors) {
                    Object.entries(payload.errors).forEach(([field, messages]) => {
                        const errorSpan = modalForm.querySelector(`[data-error-for="${field}"]`);
                        const inputEl = modalForm.querySelector(`[name="${field}"]`);
                        if (errorSpan && Array.isArray(messages) && messages.length > 0) {
                            errorSpan.textContent = messages[0];
                        }
                        if (inputEl) {
                            inputEl.classList.add('is-invalid');
                        }
                    });

                    if (payload.refresh_captcha) {
                        refreshAllCaptchas(modalCaptchaImg);
                        if (modalCaptchaInput) modalCaptchaInput.value = '';
                    }
                    return;
                }

                if (response.status === 419) {
                    showAlert('error', 'Your security session expired. Please refresh the page and submit again.');
                    return;
                }

                if (response.status === 429) {
                    showAlert('error', 'Too many submissions detected. Please wait a minute and try again.');
                    return;
                }

                showAlert('error', payload.message || 'Unable to submit enquiry right now. Please try again.');
            } catch (_error) {
                showAlert('error', 'Network error while submitting your enquiry. Please check your connection and try again.');
            } finally {
                if (modalSubmitBtn) modalSubmitBtn.disabled = false;
                if (modalSubmitText) modalSubmitText.textContent = 'Submit Enquiry';
            }
        });
    }

    // Auto-open Enquiry Form only ONCE per website visit (3 seconds after landing)
    if (shouldAutoOpen && modal && !hasAutoModalBeenShown()) {
        autoOpenTimer = setTimeout(() => {
            if (!modal.classList.contains('is-open') && !hasAutoModalBeenShown()) {
                openEnquiryModal('');
            }
        }, Math.max(0, autoDelayMs));
    }
});
