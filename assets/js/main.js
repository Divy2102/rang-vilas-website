/**
 * Rang Vilas — Client-Side Interactions (ES6+)
 * - 7-slide Hero Slider (prev/next, indicator bars, keyboard arrows, touch swipe)
 * - Room Preference chips & Contact form validation + async submission
 * - Dynamic WhatsApp prefill builder from form fields
 * - Gallery category filter pills & Bootstrap Lightbox modal
 */

(function () {
    'use strict';

    /* ======================================================================
       1. HERO 7-SLIDE SLIDER
       ====================================================================== */
    const heroRoot = document.getElementById('rvHeroSlider');
    if (heroRoot) {
        const slides = Array.from(heroRoot.querySelectorAll('.rv-hero-slide'));
        const controls = heroRoot.querySelector('.rv-hero-controls');
        const counterActive = heroRoot.querySelector('.rv-counter-active');
        const prevBtn = heroRoot.querySelector('[data-hero-prev]');
        const nextBtn = heroRoot.querySelector('[data-hero-next]');
        const dots = Array.from(heroRoot.querySelectorAll('.rv-hero-dot'));

        let currentIdx = 0;
        let autoTimer = null;
        const total = slides.length;

        const updateHeroState = (nextIdx) => {
            if (total === 0) return;
            currentIdx = ((nextIdx % total) + total) % total;

            slides.forEach((slide, idx) => {
                const isActive = idx === currentIdx;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });

            const activeSlide = slides[currentIdx];
            if (counterActive && activeSlide) {
                counterActive.textContent = activeSlide.dataset.num || String(currentIdx + 1).padStart(2, '0');
            }

            if (controls && activeSlide) {
                const scheme = activeSlide.dataset.controlScheme || 'light';
                const dotActiveColor = activeSlide.dataset.dotActive || '#F7F2E6';
                const dotIdleColor = activeSlide.dataset.dotIdle || 'rgba(247, 242, 230, 0.4)';
                controls.setAttribute('data-scheme', scheme);
                controls.style.setProperty('--hc-dot-active', dotActiveColor);
                controls.style.setProperty('--hc-dot-idle', dotIdleColor);
            }

            dots.forEach((dot, idx) => {
                const active = idx === currentIdx;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        };

        const restartAuto = () => {
            if (autoTimer) window.clearInterval(autoTimer);
            autoTimer = window.setInterval(() => updateHeroState(currentIdx + 1), 6500);
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                updateHeroState(currentIdx - 1);
                restartAuto();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                updateHeroState(currentIdx + 1);
                restartAuto();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const target = parseInt(dot.dataset.slideIndex || '0', 10);
                if (!Number.isNaN(target)) {
                    updateHeroState(target);
                    restartAuto();
                }
            });
        });

        heroRoot.addEventListener('keydown', (evt) => {
            if (evt.key === 'ArrowLeft') {
                updateHeroState(currentIdx - 1);
                restartAuto();
            } else if (evt.key === 'ArrowRight') {
                updateHeroState(currentIdx + 1);
                restartAuto();
            }
        });

        let touchStartX = 0;
        heroRoot.addEventListener('touchstart', (evt) => {
            touchStartX = evt.changedTouches[0]?.screenX || 0;
        }, { passive: true });

        heroRoot.addEventListener('touchend', (evt) => {
            const touchEndX = evt.changedTouches[0]?.screenX || 0;
            const diff = touchEndX - touchStartX;
            if (Math.abs(diff) > 45) {
                updateHeroState(diff > 0 ? currentIdx - 1 : currentIdx + 1);
                restartAuto();
            }
        }, { passive: true });

        heroRoot.addEventListener('mouseenter', () => {
            if (autoTimer) window.clearInterval(autoTimer);
        });
        heroRoot.addEventListener('mouseleave', restartAuto);

        updateHeroState(0);
        restartAuto();
    }

    /* ======================================================================
       2. RESERVATION ENQUIRY FORM & ROOM PREFERENCE CHIPS
       ====================================================================== */
    const formPanels = document.querySelectorAll('.rv-form-panel');
    formPanels.forEach((panel) => {
        const form = panel.querySelector('.rv-enquiry-form');
        if (!form) return;

        const roomInput = form.querySelector('.rv-room-pref-input');
        const chips = Array.from(form.querySelectorAll('.rv-chip'));
        const feedback = form.querySelector('.rv-form-feedback');
        const whatsappLink = form.querySelector('.rv-whatsapp-submit');
        const submitBtn = form.querySelector('.rv-submit-btn');

        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const selected = chip.dataset.roomOption || 'Not Sure';
                if (roomInput) roomInput.value = selected;
                chips.forEach((btn) => {
                    const active = btn === chip;
                    btn.classList.toggle('is-active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            });
        });

        // Update WhatsApp message dynamically whenever user clicks Enquire on WhatsApp
        if (whatsappLink) {
            whatsappLink.addEventListener('click', () => {
                const name = (form.querySelector('[name="full_name"]')?.value || '').trim();
                const guests = (form.querySelector('[name="guests"]')?.value || '2').trim();
                const checkIn = (form.querySelector('[name="check_in"]')?.value || '').trim();
                const checkOut = (form.querySelector('[name="check_out"]')?.value || '').trim();
                const room = roomInput ? roomInput.value : 'Not Sure';
                const notes = (form.querySelector('[name="message"]')?.value || '').trim();

                if (!name && !checkIn && !checkOut && !notes) {
                    return; // preserve clean default WhatsApp URL
                }

                const lines = ['Namaste Rang Vilas team, I would like to enquire about a stay:'];
                if (name) lines.push(`Name: ${name}`);
                lines.push(`Room Preference: ${room}`);
                lines.push(`Guests: ${guests}`);
                if (checkIn || checkOut) lines.push(`Dates: ${checkIn || '?'} to ${checkOut || '?'}`);
                if (notes) lines.push(`Message: ${notes}`);

                const base = whatsappLink.getAttribute('href').split('?')[0];
                whatsappLink.setAttribute('href', `${base}?text=${encodeURIComponent(lines.join('\n'))}`);
            });
        }

        const clearErrors = () => {
            form.querySelectorAll('.rv-field').forEach((field) => field.classList.remove('has-error'));
            form.querySelectorAll('.rv-field-error').forEach((span) => {
                span.textContent = '';
            });
            if (feedback) {
                feedback.hidden = true;
                feedback.className = 'rv-form-feedback';
                feedback.textContent = '';
            }
        };

        const showFieldError = (fieldName, msg) => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            const wrapper = input?.closest('.rv-field');
            const errSpan = form.querySelector(`[data-error-for="${fieldName}"]`);
            if (wrapper) wrapper.classList.add('has-error');
            if (errSpan) errSpan.textContent = msg;
        };

        const validateClient = () => {
            let valid = true;
            const fullName = (form.querySelector('[name="full_name"]')?.value || '').trim();
            const mobile = (form.querySelector('[name="mobile_number"]')?.value || '').trim();
            const email = (form.querySelector('[name="email"]')?.value || '').trim();
            const guests = parseInt(form.querySelector('[name="guests"]')?.value || '0', 10);
            const checkIn = form.querySelector('[name="check_in"]')?.value || '';
            const checkOut = form.querySelector('[name="check_out"]')?.value || '';

            if (fullName.length < 2) {
                showFieldError('full_name', 'Please enter your full name.');
                valid = false;
            }
            if (mobile.replace(/\D/g, '').length < 7) {
                showFieldError('mobile_number', 'Please enter a valid mobile number.');
                valid = false;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFieldError('email', 'Please enter a valid email address.');
                valid = false;
            }
            if (Number.isNaN(guests) || guests < 1 || guests > 20) {
                showFieldError('guests', 'Enter between 1 and 20 guests.');
                valid = false;
            }
            if (!checkIn) {
                showFieldError('check_in', 'Please select a check-in date.');
                valid = false;
            }
            if (!checkOut) {
                showFieldError('check_out', 'Please select a check-out date.');
                valid = false;
            } else if (checkIn && checkOut < checkIn) {
                showFieldError('check_out', 'Check-out must be on or after check-in.');
                valid = false;
            }
            return valid;
        };

        form.addEventListener('submit', async (evt) => {
            evt.preventDefault();
            clearErrors();

            if (!validateClient()) {
                if (feedback) {
                    feedback.hidden = false;
                    feedback.classList.add('is-error');
                    feedback.textContent = 'Please check the highlighted fields before submitting.';
                }
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'SENDING...';
            }

            try {
                const body = new FormData(form);
                const response = await fetch(form.getAttribute('action') || 'process-enquiry.php', {
                    method: 'POST',
                    body,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const result = await response.json();

                if (!response.ok || !result.ok) {
                    if (result.errors && typeof result.errors === 'object') {
                        Object.entries(result.errors).forEach(([k, msg]) => showFieldError(k, String(msg)));
                    }
                    if (feedback) {
                        feedback.hidden = false;
                        feedback.classList.add('is-error');
                        feedback.textContent = result.message || 'Unable to process enquiry. Please call +91 98290 83479.';
                    }
                } else {
                    if (feedback) {
                        feedback.hidden = false;
                        feedback.classList.add('is-success');
                        feedback.textContent = result.message || 'Enquiry recorded.';
                    }
                    if (whatsappLink && result.whatsapp_url) {
                        whatsappLink.setAttribute('href', result.whatsapp_url);
                    }
                    form.reset();
                }
            } catch (err) {
                if (feedback) {
                    feedback.hidden = false;
                    feedback.classList.add('is-error');
                    feedback.textContent = 'Connection error while submitting enquiry. Please contact +91 98290 83479 or Enquire on WhatsApp.';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'SEND STAY ENQUIRY';
                }
            }
        });
    });

    /* ======================================================================
       3. GALLERY FILTER PILLS & LIGHTBOX MODAL
       ====================================================================== */
    const galleryFilterContainer = document.querySelector('.rv-filter-pills');
    const galleryGroups = Array.from(document.querySelectorAll('.rv-gallery-group'));

    if (galleryFilterContainer && galleryGroups.length > 0) {
        const pills = Array.from(galleryFilterContainer.querySelectorAll('.rv-filter-pill'));
        pills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const category = pill.dataset.filter || 'all';
                pills.forEach((btn) => {
                    const active = btn === pill;
                    btn.classList.toggle('is-active', active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                galleryGroups.forEach((group) => {
                    const groupCat = group.dataset.category || '';
                    const shouldShow = category === 'all' || groupCat === category;
                    group.classList.toggle('is-hidden', !shouldShow);
                });
            });
        });
    }

    const lightboxModalEl = document.getElementById('rvLightboxModal');
    const lightboxImg = document.getElementById('rvLightboxImage');
    const lightboxCaption = document.getElementById('rvLightboxCaption');

    if (lightboxModalEl && lightboxImg && typeof bootstrap !== 'undefined') {
        const modalInstance = new bootstrap.Modal(lightboxModalEl);
        document.querySelectorAll('[data-lightbox-src]').forEach((card) => {
            card.addEventListener('click', () => {
                lightboxImg.src = card.getAttribute('data-lightbox-src') || '';
                lightboxImg.alt = card.getAttribute('data-lightbox-alt') || '';
                if (lightboxCaption) {
                    lightboxCaption.textContent = card.getAttribute('data-lightbox-alt') || '';
                }
                modalInstance.show();
            });
        });
    }
})();
