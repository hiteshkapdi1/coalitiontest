/**
 * Theme Settings page: choose or remove the logo with the WordPress media library.
 */
jQuery( document ).ready( function( $ ) {
	var mediaFrame;

	// "Select logo" button.
	$( '#ct-logo-select' ).on( 'click', function( e ) {
		e.preventDefault();

		// Re-use the media window if it was already created.
		if ( mediaFrame ) {
			mediaFrame.open();
			return;
		}

		mediaFrame = wp.media( {
			title: 'Select Logo',
			button: { text: 'Use this logo' },
			library: { type: 'image' },
			multiple: false
		} );

		// When an image is picked, save its ID and show a preview.
		mediaFrame.on( 'select', function() {
			var image = mediaFrame.state().get( 'selection' ).first().toJSON();
			var imageUrl = image.url;

			if ( image.sizes && image.sizes.medium ) {
				imageUrl = image.sizes.medium.url;
			}

			$( '#ct-logo-id' ).val( image.id );
			$( '#ct-logo-preview' ).html(
				'<img src="' + imageUrl + '" alt="" style="display:block; max-width:250px; height:auto; margin-bottom:10px;">'
			);
			$( '#ct-logo-remove' ).show();
		} );

		mediaFrame.open();
	} );

	// "Remove logo" button.
	$( '#ct-logo-remove' ).on( 'click', function( e ) {
		e.preventDefault();

		$( '#ct-logo-id' ).val( '' );
		$( '#ct-logo-preview' ).empty();
		$( this ).hide();
	} );
} );
