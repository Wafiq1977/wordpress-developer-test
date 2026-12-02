/**
 * Nexora Terminal — front-end behaviors.
 */
( function () {
	'use strict';

	document.documentElement.classList.add( 'nx-js' );

	// Mark body early so reveal animation only runs with JS available.
	var body = document.body;

	// ---------- Mobile nav ----------
	var burger = document.querySelector( '.nx-burger' );
	if ( burger ) {
		burger.addEventListener( 'click', function () {
			var open = body.classList.toggle( 'nx-nav-open' );
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( body.classList.contains( 'nx-nav-open' ) && ! e.target.closest( '.nx-header' ) ) {
				body.classList.remove( 'nx-nav-open' );
				burger.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	// ---------- Section reveal ----------
	if ( 'IntersectionObserver' in window ) {
		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'nx-in' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.06, rootMargin: '0px 0px -40px 0px' }
		);
		document.querySelectorAll( '.nx-section' ).forEach( function ( section ) {
			observer.observe( section );
		} );
	} else {
		document.querySelectorAll( '.nx-section' ).forEach( function ( section ) {
			section.classList.add( 'nx-in' );
		} );
	}

	// ---------- Case study carousel ----------
	document.querySelectorAll( '[data-carousel]' ).forEach( function ( root ) {
		var track = root.querySelector( '.nx-carousel-track' );
		var prev = root.querySelector( '.nx-carousel-prev' );
		var next = root.querySelector( '.nx-carousel-next' );
		if ( ! track ) {
			return;
		}
		var step = function () {
			var card = track.querySelector( '.nx-case-card' );
			return card ? card.getBoundingClientRect().width + 16 : 320;
		};
		if ( prev ) {
			prev.addEventListener( 'click', function () {
				track.scrollBy( { left: -step(), behavior: 'smooth' } );
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				track.scrollBy( { left: step(), behavior: 'smooth' } );
			} );
		}
	} );

	// ---------- Quote form ----------
	function successBox( message ) {
		return (
			'<div class="nx-form-success" role="status">' +
			'<span class="nx-check-big"><svg class="nx-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span>' +
			'<p><strong>Received.</strong><br>' + message + '</p>' +
			'</div>'
		);
	}

	document.addEventListener( 'submit', function ( e ) {
		var form = e.target.closest( '.nx-quote-form' );
		if ( ! form ) {
			return;
		}
		e.preventDefault();

		var button = form.querySelector( 'button[type="submit"]' );
		if ( button ) {
			button.disabled = true;
			button.style.opacity = '0.6';
		}

		var data = new FormData( form );

		fetch( form.action, { method: 'POST', body: data, credentials: 'same-origin' } )
			.then( function ( res ) {
				return res.json();
			} )
			.then( function ( json ) {
				if ( json && json.success ) {
					var card = form.closest( '.nx-quote-card' );
					if ( card ) {
						card.innerHTML = successBox( json.data && json.data.message ? json.data.message : 'We usually reply within hours, not days.' );
					}
				} else {
					var msg = json && json.data && json.data.message ? json.data.message : 'Something went wrong — please try again.';
					var err = form.querySelector( '.nx-form-error' );
					if ( err ) {
						err.remove();
					}
					err = document.createElement( 'p' );
					err.className = 'nx-form-error';
					err.textContent = msg;
					form.insertBefore( err, form.firstChild );
					if ( button ) {
						button.disabled = false;
						button.style.opacity = '';
					}
				}
			} )
			.catch( function () {
				var errEl = form.querySelector( '.nx-form-error' );
				if ( errEl ) {
					errEl.remove();
				}
				errEl = document.createElement( 'p' );
				errEl.className = 'nx-form-error';
				errEl.textContent = 'Network error — please try again.';
				form.insertBefore( errEl, form.firstChild );
				if ( button ) {
					button.disabled = false;
					button.style.opacity = '';
				}
			} );
	} );
} )();
