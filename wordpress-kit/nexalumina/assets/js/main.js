/**
 * NexaLumina — main.js
 * 1. Header scroll state
 * 2. Mobile menu toggle
 * 3. Portfolio carousel arrows
 * 4. Built-in quote form (AJAX)
 */
(function () {
	'use strict';

	/* 1. Header shadow on scroll */
	var header = document.getElementById('nx-header');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 16);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}

	/* 2. Mobile menu */
	var burger = document.getElementById('nx-burger');
	var mobileMenu = document.getElementById('nx-mobile-menu');
	if (burger && mobileMenu) {
		burger.addEventListener('click', function () {
			var open = burger.getAttribute('aria-expanded') === 'true';
			burger.setAttribute('aria-expanded', open ? 'false' : 'true');
			burger.setAttribute('aria-label', open ? 'Open menu' : 'Close menu');
			mobileMenu.hidden = open;
		});
	}

	/* 3. Carousel arrows */
	document.querySelectorAll('[data-nx-carousel]').forEach(function (track) {
		var wrap = track.closest('.nx-carousel-wrap');
		if (!wrap) return;

		var step = function () {
			var card = track.querySelector('[data-nx-card]');
			return card ? card.offsetWidth + 12 : 320;
		};

		var prev = wrap.querySelector('.nx-carousel-prev');
		var next = wrap.querySelector('.nx-carousel-next');

		if (prev) {
			prev.addEventListener('click', function () {
				track.scrollBy({ left: -step(), behavior: 'smooth' });
			});
		}
		if (next) {
			next.addEventListener('click', function () {
				track.scrollBy({ left: step(), behavior: 'smooth' });
			});
		}
	});

	/* 4. Built-in quote form (AJAX, saved to DB, listed in wp-admin) */
	var form = document.getElementById('nx-quote-form');
	if (form) {
		var status = form.querySelector('.nx-form-status');
		var button = form.querySelector('button[type="submit"]');
		var buttonLabel = button ? button.innerHTML : '';

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!window.nexaData || !status || !button) return;

			status.className = 'nx-form-status';
			status.textContent = '';
			button.disabled = true;
			button.innerHTML = 'SENDING...';

			var data = new FormData(form);
			data.append('action', 'nexa_quote');
			data.append('nonce', window.nexaData.nonce);

			fetch(window.nexaData.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
				.then(function (res) { return res.json(); })
				.then(function (json) {
					if (json && json.success) {
						status.className = 'nx-form-status nx-show nx-success';
						status.textContent = json.data && json.data.message ? json.data.message : 'Quote request sent!';
						form.reset();
					} else {
						status.className = 'nx-form-status nx-show nx-error';
						status.textContent = (json && json.data && json.data.message) || 'Something went wrong. Please try again.';
					}
				})
				.catch(function () {
					status.className = 'nx-form-status nx-show nx-error';
					status.textContent = 'Network error. Please try again.';
				})
				.finally(function () {
					button.disabled = false;
					button.innerHTML = buttonLabel;
				});
		});
	}
})();
