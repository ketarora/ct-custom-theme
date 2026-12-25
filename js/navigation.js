( function() {
	'use strict';

	var nav = document.getElementById( 'site-navigation' );
	var breakpoint = 900;

	if ( ! nav ) {
		return;
	}

	var toggle = nav.querySelector( '.menu-toggle' );
	var menu = nav.querySelector( '.primary-menu' );

	if ( ! toggle || ! menu ) {
		return;
	}

	var parents = menu.querySelectorAll( '.menu-item-has-children, .page_item_has_children' );

	function isMobile() {
		return window.innerWidth <= breakpoint;
	}

	function closeSubmenus( except ) {
		Array.prototype.forEach.call( parents, function( item ) {
			if ( item === except ) {
				return;
			}
			item.classList.remove( 'is-open' );
			var link = item.firstElementChild;
			if ( link && link.tagName === 'A' ) {
				link.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	}

	function closeMenu() {
		nav.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		closeSubmenus();
	}

	toggle.addEventListener( 'click', function() {
		var open = ! nav.classList.contains( 'is-open' );
		nav.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', String( open ) );
		if ( ! open ) {
			closeSubmenus();
		}
	} );

	Array.prototype.forEach.call( parents, function( item ) {
		var link = item.firstElementChild;

		if ( ! link || link.tagName !== 'A' ) {
			return;
		}

		link.setAttribute( 'aria-haspopup', 'true' );
		link.setAttribute( 'aria-expanded', 'false' );

		link.addEventListener( 'click', function( event ) {
			if ( ! isMobile() || item.classList.contains( 'is-open' ) ) {
				return;
			}
			event.preventDefault();
			closeSubmenus( item );
			item.classList.add( 'is-open' );
			link.setAttribute( 'aria-expanded', 'true' );
		} );
	} );

	document.addEventListener( 'keydown', function( event ) {
		if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
			closeMenu();
			toggle.focus();
		}
	} );

	document.addEventListener( 'click', function( event ) {
		if ( nav.classList.contains( 'is-open' ) && ! nav.contains( event.target ) ) {
			closeMenu();
		}
	} );

	window.addEventListener( 'resize', function() {
		if ( ! isMobile() ) {
			closeMenu();
		}
	} );
}() );
