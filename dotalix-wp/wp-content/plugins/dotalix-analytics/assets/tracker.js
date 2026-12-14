/**
 * Heartbeat beacon: measures real visit duration while a page is open.
 * No cookies, no identifiers — the server derives the session itself.
 */
( function () {
	'use strict';

	var config = window.dotalixAnalytics;
	if ( ! config || ! config.endpoint ) {
		return;
	}

	function send() {
		if ( document.visibilityState === 'hidden' ) {
			return;
		}
		try {
			fetch( config.endpoint, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify( { url: window.location.href.split( '?' )[ 0 ] } ),
				keepalive: true,
				credentials: 'omit',
				cache: 'no-store'
			} ).catch( function () {} );
		} catch ( error ) {
			/* measurement must never break the page */
		}
	}

	setInterval( send, Math.max( 10, config.interval || 30 ) * 1000 );

	document.addEventListener( 'visibilitychange', function () {
		if ( document.visibilityState === 'visible' ) {
			send();
		}
	} );
} )();
