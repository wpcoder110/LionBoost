var $ = jQuery;
$(document).ready(function(){


	/***
	* Dashboard notice
	***/

	var $notice = $('.lb-notice');
	var $noticeClose = $('#lb-congratulations-notice');

	$noticeClose.on('click', function() {
		lbCloseDashboardNotice();
		return false;
	});

	function lbCloseDashboardNotice(){
		$notice.addClass( 'lb-isClosing' ).fadeOut( 300 );
	}

	/***
	* Hide / show LionBoost addon tabs.
	***/

	$( '.lb-toggle-button' ).each( function() {
		var $button   = $( this );
		var $checkbox = $button.closest( '.lb-fieldsContainer-fieldset' ).find( '.lb-radio :checkbox' );
		var $menuItem = $( '[href="' + $button.attr( 'href' ) + '"].lb-menuItem' );

		$checkbox.on('change', function() {
			if ( $checkbox.is( ':checked' ) ) {
				$menuItem.css( 'display', 'block' );
				$button.css( 'display', 'inline-block' );
			} else{
				$menuItem.css( 'display', 'none' );
				$button.css( 'display', 'none' );
			}
		} ).trigger( 'change' );
	} );
});
