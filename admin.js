/**
 * Sincra settings page (1.0.4): checks from the administrator's browser whether Sincra answers on this site.
 *
 * It asks sincra.cloud for the public settings of the chatbot, with check=1 so Sincra does not count it as a visit, and
 * without cookies. Nothing is sent from the WordPress server. The texts come from sincra.php (wp_localize_script) and
 * are written as plain text.
 *
 * @package Sincra
 */
( function () {
	'use strict';
	var data = window.sincraAdmin;
	var status = document.getElementById( 'sincra-connection-status' );
	if ( ! data || ! data.accountId || ! data.i18n || ! status ) {
		return;
	}
	var warning = document.getElementById( 'sincra-domains-warning' );
	var review = document.getElementById( 'sincra-review' );

	function show( text ) {
		status.textContent = text;
		status.hidden = false;
	}

	show( data.i18n.checking );

	var controller = typeof AbortController === 'function' ? new AbortController() : null;
	var timer = setTimeout( function () {
		if ( controller ) {
			controller.abort();
		}
	}, 10000 );
	var url = data.appUrl + '/api/widget/config/' + encodeURIComponent( data.accountId ) + '?check=1';

	fetch( url, { credentials: 'omit', cache: 'no-store', signal: controller ? controller.signal : undefined } )
		.then( function ( response ) {
			if ( ! response.ok ) {
				throw new Error( 'status' );
			}
			return response.json();
		} )
		.then( function ( body ) {
			if ( body && body.config && true === body.config.active ) {
				show( data.i18n.active );
				if ( warning ) {
					warning.hidden = true;
				}
				if ( review ) {
					review.hidden = false;
				}
			} else {
				show( data.i18n.notYet );
			}
		} )
		.catch( function () {
			show( data.i18n.error );
		} )
		.then( function () {
			clearTimeout( timer );
		} );
}() );
