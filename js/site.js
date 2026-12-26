( function() {
	'use strict';

	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var header = document.getElementById( 'masthead' );

	function onScroll() {
		if ( header ) {
			header.classList.toggle( 'is-stuck', window.scrollY > 8 );
		}
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();

	var contactWrap = document.querySelector( '.ct-form' );
	if ( contactWrap ) {
		var form = contactWrap.querySelector( '.wpcf7-form' );
		var submit = form ? form.querySelector( '.wpcf7-submit' ) : null;
		var defaultLabel = submit ? submit.value : '';

		var restoreSubmitLabel = function() {
			if ( submit && defaultLabel ) {
				submit.value = defaultLabel;
			}
		};

		contactWrap.addEventListener( 'wpcf7beforesubmit', function() {
			if ( submit ) {
				submit.value = 'Sending...';
			}
		} );

		contactWrap.addEventListener( 'wpcf7invalid', restoreSubmitLabel );
		contactWrap.addEventListener( 'wpcf7mailfailed', restoreSubmitLabel );
		contactWrap.addEventListener( 'wpcf7spam', restoreSubmitLabel );

		contactWrap.addEventListener( 'wpcf7mailsent', function() {
			restoreSubmitLabel();
			contactWrap.classList.add( 'is-sent' );

			if ( ! contactWrap.querySelector( '.ct-form__reset' ) ) {
				var resetBtn = document.createElement( 'button' );
				resetBtn.type = 'button';
				resetBtn.className = 'ct-form__reset';
				resetBtn.textContent = 'Send another message';

				resetBtn.addEventListener( 'click', function() {
					var response = contactWrap.querySelector( '.wpcf7-response-output' );
					if ( form ) {
						form.reset();
						form.classList.remove( 'sent' );
					}
					if ( response ) {
						response.textContent = '';
					}
					contactWrap.classList.remove( 'is-sent' );
					var firstField = contactWrap.querySelector( 'input, textarea' );
					if ( firstField ) {
						firstField.focus();
					}
				} );

				var responseEl = contactWrap.querySelector( '.wpcf7-response-output' );
				if ( responseEl && responseEl.parentNode ) {
					responseEl.insertAdjacentElement( 'afterend', resetBtn );
				}
			}
		} );
	}

	if ( ! reduce ) {
		var topButton = document.createElement( 'button' );
		topButton.type = 'button';
		topButton.className = 'ct-top';
		topButton.setAttribute( 'aria-label', 'Back to top' );
		topButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>';
		document.body.appendChild( topButton );

		topButton.addEventListener( 'click', function() {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );

		var toggleTop = function() {
			topButton.classList.toggle( 'is-visible', window.scrollY > 600 );
		};
		window.addEventListener( 'scroll', toggleTop, { passive: true } );
		toggleTop();
	}

	var copyButtons = document.querySelectorAll( '[data-copy-phone]' );
	Array.prototype.forEach.call( copyButtons, function( button ) {
		var timer;
		var tip = button.querySelector( '.ct-copy-phone__tip' );

		button.addEventListener( 'click', function() {
			var number = button.getAttribute( 'data-copy-phone' ) || '';
			if ( ! number ) {
				return;
			}

			var finish = function() {
				button.classList.add( 'is-copied' );
				if ( tip ) {
					tip.textContent = 'Copied';
				}
				clearTimeout( timer );
				timer = setTimeout( function() {
					button.classList.remove( 'is-copied' );
					if ( tip ) {
						tip.textContent = '';
					}
				}, 1800 );
			};

			if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( number ).then( finish, function() {} );
			} else {
				var temp = document.createElement( 'textarea' );
				temp.value = number;
				temp.setAttribute( 'readonly', '' );
				temp.style.position = 'fixed';
				temp.style.opacity = '0';
				document.body.appendChild( temp );
				temp.select();
				try {
					document.execCommand( 'copy' );
					finish();
				} catch ( err ) {}
				document.body.removeChild( temp );
			}
		} );
	} );
}() );
