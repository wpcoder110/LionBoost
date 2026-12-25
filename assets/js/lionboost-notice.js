document.addEventListener( 'click', function ( event ) {
	if ( ! event.target.closest( '.notice-dismiss' ) ) return;
	const notice = event.target.closest( '[id^="lionboost-notice-"]' );
	const url = notice && window.lionboostNotices && window.lionboostNotices[ notice.id ];
	if ( url ) fetch( url, { credentials: 'same-origin' } );
}, true );
