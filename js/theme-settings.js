( function( $ ) {
	'use strict';

	var frame;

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
		} );

		frame.open();
	} );

	$( '#ct-logo-clear' ).on( 'click', function( e ) {
		e.preventDefault();
		$( '#ct_logo' ).val( '' );
		$( '#ct-logo-preview' ).empty();
		$( this ).prop( 'hidden', true );
	} );
}( jQuery ) );
