/**
 * Login, Signup and Forgot Password popups.
 *
 * Design only: the forms are checked in the browser but never sent.
 */
jQuery( document ).ready( function( $ ) {
	var $body = $( 'body' );
	var $openModal = null;   // The popup that is open right now.
	var $lastClicked = null; // The link that opened it, to give focus back on close.

	// Stop if the popup markup is not on the page.
	if ( ! $( '.ct-modal' ).length ) {
		return;
	}

	function openModal( id, $clicked ) {
		var $modal = $( '#ct-' + id + '-modal' );

		if ( ! $modal.length ) {
			return;
		}

		// When switching popups, close the current one but keep the page locked.
		if ( $openModal ) {
			$openModal.removeClass( 'is-open' ).attr( 'aria-hidden', 'true' );
		}

		if ( $clicked ) {
			$lastClicked = $clicked;
		}

		$modal.addClass( 'is-open' ).attr( 'aria-hidden', 'false' );
		$body.addClass( 'modal-open' );
		$openModal = $modal;

		// Put the cursor in the first field once the popup is visible.
		setTimeout( function() {
			$modal.find( 'input' ).first().focus();
		}, 60 );
	}

	function closeModal() {
		if ( ! $openModal ) {
			return;
		}

		$openModal.removeClass( 'is-open' ).attr( 'aria-hidden', 'true' );
		$openModal = null;
		$body.removeClass( 'modal-open' );

		if ( $lastClicked ) {
			$lastClicked.focus();
			$lastClicked = null;
		}
	}

	// Login / Signup links in the top bar menu.
	// In Appearance > Menus these items have the CSS class "js-open-login" or "js-open-signup".
	$( document ).on( 'click', '.js-open-login > a', function( e ) {
		e.preventDefault();
		openModal( 'login', $( this ) );
	} );

	$( document ).on( 'click', '.js-open-signup > a', function( e ) {
		e.preventDefault();
		openModal( 'signup', $( this ) );
	} );

	// Links inside a popup that open another popup (data-auth-switch="login|signup|forgot").
	$( document ).on( 'click', '[data-auth-switch]', function( e ) {
		e.preventDefault();
		openModal( $( this ).data( 'auth-switch' ) );
	} );

	// Close button.
	$( document ).on( 'click', '[data-auth-close]', function( e ) {
		e.preventDefault();
		closeModal();
	} );

	// Click on the dark background around the popup.
	$( document ).on( 'click', '.ct-modal', function( e ) {
		if ( e.target === this ) {
			closeModal();
		}
	} );

	// Keyboard: Escape closes the popup, Tab stays inside the popup.
	$( document ).on( 'keydown', function( e ) {
		if ( ! $openModal ) {
			return;
		}

		if ( e.key === 'Escape' ) {
			closeModal();
			return;
		}

		if ( e.key === 'Tab' ) {
			var $fields = $openModal.find( 'a[href], button, input, textarea, select' );
			var $first = $fields.first();
			var $last = $fields.last();

			if ( e.shiftKey && $first.is( document.activeElement ) ) {
				e.preventDefault();
				$last.focus();
			} else if ( ! e.shiftKey && $last.is( document.activeElement ) ) {
				e.preventDefault();
				$first.focus();
			}
		}
	} );

	// Show the browser's validation messages, but never send the form.
	$( '.ct-auth-form' ).on( 'submit', function( e ) {
		e.preventDefault();

		if ( ! this.checkValidity() ) {
			this.reportValidity();
		}
	} );
} );
