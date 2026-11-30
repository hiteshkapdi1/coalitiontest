/**
 * Main navigation
 *
 * - The hamburger button opens and closes the menu on small screens.
 * - Menu items with a sub-menu get a +/- button on small screens.
 * - On touch devices at desktop width, the first tap opens the sub-menu
 *   and the second tap follows the link.
 */
jQuery( document ).ready( function( $ ) {
	var $nav = $( '#site-navigation' );
	var $button = $nav.find( '.menu-toggle' );
	var $menu = $nav.find( 'ul' ).first();
	var parentLinks = '.menu-item-has-children > a, .page_item_has_children > a';

	if ( ! $nav.length || ! $button.length ) {
		return;
	}

	// No menu assigned: hide the hamburger button.
	if ( ! $menu.length ) {
		$button.hide();
		return;
	}

	$menu.addClass( 'nav-menu' ).attr( 'aria-expanded', 'false' );

	function isMobile() {
		return window.matchMedia( '(max-width: 900px)' ).matches;
	}

	function toggleSubMenu( $item ) {
		$item.toggleClass( 'submenu-open' );

		var isOpen = $item.hasClass( 'submenu-open' );
		$item.children( '.submenu-toggle' ).attr( 'aria-expanded', isOpen ? 'true' : 'false' );
	}

	// Hamburger button.
	$button.on( 'click', function() {
		$nav.toggleClass( 'toggled' );

		var isOpen = $nav.hasClass( 'toggled' );
		$button.attr( 'aria-expanded', isOpen ? 'true' : 'false' );
		$menu.attr( 'aria-expanded', isOpen ? 'true' : 'false' );
	} );

	// Add a +/- button after every link that has a sub-menu.
	$menu.find( parentLinks ).after(
		'<button type="button" class="submenu-toggle" aria-expanded="false">' +
			'<span class="screen-reader-text">Toggle sub-menu</span>' +
		'</button>'
	);

	// Click on the +/- button.
	$menu.on( 'click', '.submenu-toggle', function( e ) {
		e.preventDefault();
		toggleSubMenu( $( this ).parent() );
	} );

	// Click on a link that has a sub-menu.
	$menu.on( 'click', parentLinks, function( e ) {
		var $item = $( this ).parent();
		var href = $( this ).attr( 'href' );

		if ( isMobile() ) {
			// A "#" link has no page, so it only opens / closes its sub-menu.
			if ( ! href || href === '#' ) {
				e.preventDefault();
				toggleSubMenu( $item );
			}
			return;
		}

		// Touch device at desktop width: first tap opens the sub-menu.
		if ( 'ontouchstart' in window && ! $item.hasClass( 'focus' ) ) {
			e.preventDefault();
			$item.siblings().removeClass( 'focus' );
			$item.addClass( 'focus' );
		}
	} );

	// Tap outside the menu closes any open sub-menu.
	$( document ).on( 'click', function( e ) {
		if ( ! $( e.target ).closest( '#site-navigation' ).length ) {
			$menu.find( '.focus' ).removeClass( 'focus' );
		}
	} );
} );
