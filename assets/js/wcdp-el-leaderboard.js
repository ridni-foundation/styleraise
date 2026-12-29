/**
 * WCDP Elementor Integration — "Show more" of the Leaderboard widget.
 *
 * WCDP reveals further donors with an inline <script> printed after the list.
 * The widget prints WCDP's markup through wp_kses(), which never lets a script
 * through, so the same behaviour lives here: every click shows the next
 * `data-wcdp-el-split` donors, and the button goes away with the last of them.
 *
 * One delegated listener serves every leaderboard on the page, including the
 * ones Elementor adds later (popups, editor refreshes).
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		var target = event.target;
		var button = target && target.closest ? target.closest( '.wcdp-el-leaderboard[data-wcdp-el-split] > button.wcdp-button' ) : null;

		if ( ! button ) {
			return;
		}

		var root = button.parentNode;
		var step = parseInt( root.getAttribute( 'data-wcdp-el-split' ), 10 );
		var hidden = root.querySelectorAll( '.wcdp-leaderboard-hidden' );

		if ( ! ( step > 0 ) ) {
			return;
		}

		for ( var i = 0; i < Math.min( step, hidden.length ); i++ ) {
			hidden[ i ].classList.remove( 'wcdp-leaderboard-hidden' );
		}

		if ( hidden.length <= step ) {
			button.style.display = 'none';
		}
	} );
}() );
