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

	function setExpanded( item, expanded ) {
		var link = item.firstElementChild;
		var button = item.querySelector( ':scope > .submenu-toggle' );
		var value = String( expanded );

		if ( link && 'A' === link.tagName ) {
			link.setAttribute( 'aria-expanded', value );
		}
		if ( button ) {
			button.setAttribute( 'aria-expanded', value );
		}
	}

	function closeSubmenus( except ) {
		Array.prototype.forEach.call( parents, function( item ) {
			if ( item === except || ( except && item.contains( except ) ) ) {
				return;
			}
			item.classList.remove( 'is-open' );
			setExpanded( item, false );
		} );
	}

	function closeMenu() {
		nav.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		closeSubmenus();
	}

	function updateSubmenuFlip( item ) {
		if ( isMobile() ) {
			return;
		}

		var submenu = item.querySelector( ':scope > .sub-menu' );
		if ( ! submenu ) {
			return;
		}

		submenu.classList.remove( 'sub-menu--flip' );
		var rect = submenu.getBoundingClientRect();
		if ( rect.right > document.documentElement.clientWidth - 12 ) {
			submenu.classList.add( 'sub-menu--flip' );
		}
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

		if ( ! link || 'A' !== link.tagName ) {
			return;
		}

		link.setAttribute( 'aria-haspopup', 'true' );
		link.setAttribute( 'aria-expanded', 'false' );

		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'submenu-toggle';
		button.setAttribute( 'aria-expanded', 'false' );
		button.setAttribute( 'aria-label', 'Toggle ' + link.textContent.trim() + ' submenu' );
		link.insertAdjacentElement( 'afterend', button );

		button.addEventListener( 'click', function() {
			var willOpen = ! item.classList.contains( 'is-open' );
			closeSubmenus( willOpen ? item : null );
			item.classList.toggle( 'is-open', willOpen );
			setExpanded( item, willOpen );
		} );

		item.addEventListener( 'mouseenter', function() {
			if ( isMobile() ) {
				return;
			}
			item.classList.remove( 'is-escaped' );
			updateSubmenuFlip( item );
			setExpanded( item, true );
		} );

		item.addEventListener( 'mouseleave', function() {
			item.classList.remove( 'is-escaped' );
			if ( ! item.classList.contains( 'is-open' ) ) {
				setExpanded( item, false );
			}
		} );

		item.addEventListener( 'focusin', function() {
			if ( isMobile() ) {
				return;
			}
			item.classList.remove( 'is-escaped' );
			updateSubmenuFlip( item );
			setExpanded( item, true );
		} );

		item.addEventListener( 'focusout', function( event ) {
			if ( ! item.contains( event.relatedTarget ) ) {
				item.classList.remove( 'is-escaped' );
				if ( ! isMobile() ) {
					item.classList.remove( 'is-open' );
					setExpanded( item, false );
				}
			}
		} );

		// Flip right-edge submenus even while hidden so they cannot cause horizontal scroll.
		updateSubmenuFlip( item );
	} );

	window.addEventListener( 'load', function() {
		Array.prototype.forEach.call( parents, updateSubmenuFlip );
	} );

	document.addEventListener( 'keydown', function( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}

		if ( isMobile() && nav.classList.contains( 'is-open' ) ) {
			closeMenu();
			toggle.focus();
			return;
		}

		var dismissed = false;
		Array.prototype.forEach.call( parents, function( item ) {
			if ( item.matches( ':hover' ) || item.matches( ':focus-within' ) || item.classList.contains( 'is-open' ) ) {
				item.classList.add( 'is-escaped' );
				item.classList.remove( 'is-open' );
				setExpanded( item, false );
				dismissed = true;
			}
		} );

		if ( dismissed && menu.contains( document.activeElement ) ) {
			var topItem = document.activeElement.closest( '.primary-menu > li' );
			var topLink = topItem ? topItem.firstElementChild : null;
			if ( topLink && 'A' === topLink.tagName && document.activeElement !== topLink ) {
				topLink.focus();
			}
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
			Array.prototype.forEach.call( parents, updateSubmenuFlip );
		}
	} );
}() );
