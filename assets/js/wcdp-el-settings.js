/**
 * WCDP Elementor Integration — settings screen.
 *
 * One job: the "Copy diagnostics" button. ClipboardJS ships with WordPress and
 * is what Site Health uses for the same purpose.
 */
( function () {
	'use strict';

	var button = document.querySelector( '.wcdp-el-copy [data-clipboard-text]' );
	var done   = document.querySelector( '.wcdp-el-copy__done' );
	var timer;

	if ( ! button || ! done || ! window.ClipboardJS ) {
		return;
	}

	new window.ClipboardJS( button ).on( 'success', function ( event ) {
		// ClipboardJS copies through a temporary field; give the focus back.
		event.clearSelection();
		button.focus();

		done.hidden = false;
		clearTimeout( timer );
		timer = setTimeout( function () {
			done.hidden = true;
		}, 3000 );

		if ( window.wp && window.wp.a11y ) {
			window.wp.a11y.speak( done.textContent );
		}
	} );
}() );
