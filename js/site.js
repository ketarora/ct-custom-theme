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

	// Back to top button. It is created here, so it never shows without JavaScript.
	if ( ! reduce ) {
		var top = document.createElement( 'button' );
		top.type = 'button';
		top.className = 'ct-top';
		top.setAttribute( 'aria-label', 'Back to top' );
		top.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>';
		document.body.appendChild( top );

		top.addEventListener( 'click', function() {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );

		var toggleTop = function() {
			top.classList.toggle( 'is-visible', window.scrollY > 600 );
		};
		window.addEventListener( 'scroll', toggleTop, { passive: true } );
		toggleTop();
	}

	// Reveal page blocks when they come into view.
	if ( ! reduce && 'IntersectionObserver' in window ) {
		var nodes = document.querySelectorAll( '.ct-page .ct-entry, .ct-posts .ct-card, .ct-comments, .ct-page .ct-search, .ct-page .ct-result-count, .ct-page .ct-prose > h2, .ct-page .ct-prose > blockquote' );

		if ( nodes.length ) {
			var observer = new IntersectionObserver( function( entries ) {
				entries.forEach( function( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-in' );
						observer.unobserve( entry.target );
					}
				} );
			}, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 } );

			Array.prototype.forEach.call( nodes, function( node, i ) {
				node.classList.add( 'ct-reveal' );
				node.style.transitionDelay = ( i % 4 ) * 70 + 'ms';
				observer.observe( node );
			} );
		}
	}
}() );
