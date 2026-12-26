( function( $ ) {
	'use strict';

	var frame;

	function renderLogoPreview( url ) {
		var $header = $( '#ct-prev-logo' );
		if ( ! $header.length ) {
			return;
		}
		if ( url ) {
			$header.empty().append( $( '<img>', { src: url, alt: '' } ) );
		} else {
			$header.html( '<span class="ct-preview-wordmark">YOUR<span>LOGO</span></span>' );
		}
	}

	$( '#ct-logo-select' ).on( 'click', function( e ) {
		e.preventDefault();

		if ( frame ) {
			frame.open();
			return;
		}

		frame = wp.media( {
			title: $( this ).text(),
			library: { type: 'image' },
			button: { text: 'Use this image' },
			multiple: false
		} );

		frame.on( 'select', function() {
			var image = frame.state().get( 'selection' ).first().toJSON();

			$( '#ct_logo' ).val( image.url );
			$( '#ct-logo-preview' ).html( $( '<img>', { src: image.url, alt: '' } ) );
			$( '#ct-logo-clear' ).prop( 'hidden', false );
			renderLogoPreview( image.url );
		} );

		frame.open();
	} );

	$( '#ct-logo-clear' ).on( 'click', function( e ) {
		e.preventDefault();
		$( '#ct_logo' ).val( '' );
		$( '#ct-logo-preview' ).empty();
		$( this ).prop( 'hidden', true );
		renderLogoPreview( '' );
	} );

	$( '#ct_company' ).on( 'input', function() {
		$( '#ct-prev-company' ).text( $( this ).val().trim() || 'Coalition Test' );
	} );

	$( '#ct_address' ).on( 'input', function() {
		$( '#ct-prev-address' ).text( $( this ).val() );
	} );

	$( '#ct_phone' ).on( 'input', function() {
		var val = $( this ).val().trim();
		$( '#ct-prev-topbar-phone' ).text( val || '000.000.0000' );
		$( '#ct-prev-phone' ).text( val ? 'Phone: ' + val : '' );
	} );

	$( '#ct_fax' ).on( 'input', function() {
		var val = $( this ).val().trim();
		$( '#ct-prev-fax' ).text( val ? 'Fax: ' + val : '' );
	} );

	$( '#ct_facebook, #ct_twitter, #ct_linkedin, #ct_pinterest' ).on( 'input', function() {
		var markedFirst = false;
		$( '.ct-preview-social li' ).each( function() {
			var key = $( this ).data( 'network' );
			var hasVal = $( '#ct_' + key ).val().trim() !== '';
			$( this ).prop( 'hidden', ! hasVal ).toggleClass( 'is-first', hasVal && ! markedFirst );
			if ( hasVal ) {
				markedFirst = true;
			}
		} );
	} );
}( jQuery ) );
