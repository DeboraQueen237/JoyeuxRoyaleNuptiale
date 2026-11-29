/**
 * Joyeux Royale Nuptiale — Interactive Frontend Experience
 * Animations, Counters, Portfolio Filter, Lightbox, FAQ Accordion, Mobile Menu & AJAX Booking.
 */
(function () {
	'use strict';

	document.documentElement.classList.add('jrn-js-ready');

	/* 1. Sticky Header Scroll Shadow */
	var header = document.getElementById('jrn-site-header');
	if (header) {
		window.addEventListener('scroll', function () {
			if (window.scrollY > 18) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		}, { passive: true });
	}

	/* 2. Mobile Navigation Drawer */
	var mobileToggle = document.getElementById('jrn-mobile-toggle');
	var mobileDrawer = document.getElementById('jrn-mobile-drawer');
	if (mobileToggle && mobileDrawer) {
		mobileToggle.addEventListener('click', function () {
			var expanded = mobileToggle.getAttribute('aria-expanded') === 'true';
			mobileToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			if (expanded) {
				mobileDrawer.setAttribute('hidden', '');
			} else {
				mobileDrawer.removeAttribute('hidden');
			}
		});
	}

	/* 3. Scroll Reveal Observer */
	var revealItems = document.querySelectorAll('[data-jrn-reveal]');
	if ('IntersectionObserver' in window && revealItems.length) {
		var revealObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					var delay = entry.target.getAttribute('data-reveal-delay');
					if (delay) {
						entry.target.style.transitionDelay = delay + 'ms';
					}
					entry.target.classList.add('is-visible');
					revealObserver.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });

		revealItems.forEach(function (el) {
			revealObserver.observe(el);
		});
	} else {
		revealItems.forEach(function (el) {
			el.classList.add('is-visible');
		});
	}

	/* 4. Animated Credibility Counters */
	var counters = document.querySelectorAll('[data-jrn-counter]');
	if (counters.length && 'IntersectionObserver' in window) {
		var counterObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				var el = entry.target;
				var target = parseInt(el.getAttribute('data-jrn-counter'), 10);
				var suffix = el.getAttribute('data-suffix') || '';
				var start = 0;
				var duration = 1100;
				var startTime = null;

				function step(ts) {
					if (!startTime) startTime = ts;
					var progress = Math.min((ts - startTime) / duration, 1);
					var eased = 1 - Math.pow(1 - progress, 3);
					var current = Math.round(start + (target - start) * eased);
					el.textContent = current.toLocaleString('fr-FR') + suffix;
					if (progress < 1) {
						window.requestAnimationFrame(step);
					}
				}
				window.requestAnimationFrame(step);
				counterObserver.unobserve(el);
			});
		}, { threshold: 0.4 });

		counters.forEach(function (c) { counterObserver.observe(c); });
	}

	/* 5. Portfolio Category Filtering */
	var filterButtons = document.querySelectorAll('[data-jrn-filter]');
	var portfolioCards = document.querySelectorAll('.jrn-portfolio-card');
	if (filterButtons.length && portfolioCards.length) {
		filterButtons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var cat = btn.getAttribute('data-jrn-filter');
				filterButtons.forEach(function (b) {
					b.classList.remove('is-active');
					b.setAttribute('aria-selected', 'false');
				});
				btn.classList.add('is-active');
				btn.setAttribute('aria-selected', 'true');

				portfolioCards.forEach(function (card) {
					var cardCat = card.getAttribute('data-category');
					if (cat === 'all' || cardCat === cat) {
						card.classList.remove('is-hidden');
						card.classList.add('is-visible');
					} else {
						card.classList.add('is-hidden');
					}
				});
			});
		});
	}

	/* 6. Interactive Portfolio Lightbox */
	var lightbox = document.getElementById('jrn-lightbox');
	var lbImg = document.getElementById('jrn-lightbox-img');
	var lbTitle = document.getElementById('jrn-lightbox-title');
	var lbCat = document.getElementById('jrn-lightbox-cat');
	var lbCaption = document.getElementById('jrn-lightbox-caption');
	var lbMeta = document.getElementById('jrn-lightbox-meta');
	var lbCta = document.getElementById('jrn-lightbox-cta');

	function closeLightbox() {
		if (!lightbox) return;
		lightbox.setAttribute('hidden', '');
		document.body.style.overflow = '';
	}

	if (lightbox) {
		document.querySelectorAll('[data-jrn-open-lightbox]').forEach(function (trigger) {
			trigger.addEventListener('click', function () {
				var title = trigger.getAttribute('data-title') || '';
				var location = trigger.getAttribute('data-location') || '';
				var guests = trigger.getAttribute('data-guests') || '';
				var services = trigger.getAttribute('data-services') || '';

				if (lbImg) {
					lbImg.src = trigger.getAttribute('data-img') || '';
					lbImg.alt = title;
				}
				if (lbTitle) lbTitle.textContent = title;
				if (lbCat) lbCat.textContent = trigger.getAttribute('data-cat') || '';
				if (lbCaption) lbCaption.textContent = trigger.getAttribute('data-caption') || '';
				if (lbMeta) {
					var metaHtml = '';
					if (location) metaHtml += '<div><strong>Lieu :</strong> ' + escapeHtml(location) + '</div>';
					if (guests) metaHtml += '<div><strong>Envergure :</strong> ' + escapeHtml(guests) + '</div>';
					if (services) metaHtml += '<div><strong>Prestations :</strong> ' + escapeHtml(services) + '</div>';
					lbMeta.innerHTML = metaHtml;
				}
				if (lbCta && typeof jrnConfig !== 'undefined' && jrnConfig.contactUrl) {
					var sep = jrnConfig.contactUrl.indexOf('?') !== -1 ? '&' : '?';
					lbCta.href = jrnConfig.contactUrl + sep + 'evenement=' + encodeURIComponent(title) + '#formulaire-reservation';
				}

				lightbox.removeAttribute('hidden');
				document.body.style.overflow = 'hidden';
			});
		});

		lightbox.querySelectorAll('[data-jrn-close-lightbox]').forEach(function (el) {
			el.addEventListener('click', closeLightbox);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !lightbox.hasAttribute('hidden')) {
				closeLightbox();
			}
		});
	}

	/* 7. FAQ Accordion */
	document.querySelectorAll('.jrn-faq-question').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var expanded = btn.getAttribute('aria-expanded') === 'true';
			var answer = btn.nextElementSibling;
			btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			if (answer) {
				if (expanded) {
					answer.setAttribute('hidden', '');
				} else {
					answer.removeAttribute('hidden');
				}
			}
		});
	});

	/* 8. AJAX Booking & Appointment Form */
	var bookingForm = document.getElementById('jrn-booking-form');
	var feedbackBox = document.getElementById('jrn-ajax-feedback');
	var submitBtn = document.getElementById('jrn-submit-btn');

	if (bookingForm && typeof jrnConfig !== 'undefined' && jrnConfig.ajaxUrl) {
		bookingForm.addEventListener('submit', function (e) {
			e.preventDefault();

			var fullName = bookingForm.querySelector('#jrn_full_name');
			var email = bookingForm.querySelector('#jrn_email');
			var phone = bookingForm.querySelector('#jrn_phone');

			if (!fullName.value.trim() || !email.value.trim() || !phone.value.trim()) {
				showFeedback('error', 'Veuillez remplir votre nom, votre email et votre numéro de téléphone.');
				return;
			}

			var originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = 'Enregistrement en cours...';
			}

			var formData = new FormData(bookingForm);
			formData.set('action', 'jrn_submit_booking');
			if (jrnConfig.nonce) {
				formData.set('jrn_booking_nonce', jrnConfig.nonce);
			}

			fetch(jrnConfig.ajaxUrl, {
				method: 'POST',
				body: formData,
				credentials: 'same-origin'
			})
				.then(function (resp) { return resp.json(); })
				.then(function (res) {
					if (res && res.success) {
						var html = '<strong>' + escapeHtml(res.data.message) + '</strong>';
						if (res.data.whatsapp_url) {
							html += '<div style="margin-top:12px;"><a class="jrn-btn jrn-btn-royal jrn-btn-sm" target="_blank" rel="noopener noreferrer" href="' + encodeURI(res.data.whatsapp_url) + '">Envoyer aussi le récapitulatif sur WhatsApp &rarr;</a></div>';
						}
						showFeedback('success', html, true);
						bookingForm.reset();
					} else {
						var errMsg = (res && res.data && res.data.message) ? res.data.message : 'Une erreur est survenue. Veuillez réessayer.';
						showFeedback('error', errMsg);
					}
				})
				.catch(function () {
					// Fallback to standard POST submit if fetch fails.
					bookingForm.submit();
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.innerHTML = originalBtnHtml;
					}
				});
		});
	}

	function showFeedback(type, msg, isHtml) {
		if (!feedbackBox) return;
		feedbackBox.className = 'jrn-alert ' + (type === 'success' ? 'jrn-alert-success' : 'jrn-alert-error');
		if (isHtml) {
			feedbackBox.innerHTML = msg;
		} else {
			feedbackBox.textContent = msg;
		}
		feedbackBox.removeAttribute('hidden');
		feedbackBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}

	function escapeHtml(str) {
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;')
			.replace(/'/g, '&#39;');
	}
})();
