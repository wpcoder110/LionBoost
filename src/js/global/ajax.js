var $ = jQuery;
$(document).ready(function(){
    /**
     * Save Toggle option values on change
     */
    $('.lb-radio input[type=checkbox]').on('change', function(e) {
        e.preventDefault();
        var name  = $(this).attr('id');
        var value = $(this).prop('checked') ? 1 : 0;

		var excluded = [
			'cloudflare_auto_settings',
			'cloudflare_devmode',
			'analytics_enabled'
		];
		if ( excluded.indexOf( name ) >= 0 ) {
			return;
		}

        $.post(
            ajaxurl,
            {
                action: 'lionboost_toggle_option',
                _ajax_nonce: lionboost_ajax_data.nonce,
                option: {
                    name: name,
                    value: value
                }
            },
            function(response) {}
        );
	});

    /**
     * Save enable Google Fonts Optimization option.
     */
    $('#lb-action-lionboost_enable_google_fonts').on('click', function(e) {
        e.preventDefault();

		$('#lb-action-lionboost_enable_google_fonts').addClass('lb-isLoading');

        $.post(
            ajaxurl,
            {
                action: 'lionboost_enable_google_fonts',
                _ajax_nonce: lionboost_ajax_data.nonce
            },
			function(response) {
				if ( response.success ) {
					// Hide the button on success.
					$('#lb-action-lionboost_enable_google_fonts').hide();
					$('.lb-hide-on-click').hide();
					$('.lb-show-on-click').show();
                    $('#lb-action-lionboost_enable_google_fonts').removeClass('lb-isLoading');
                    $('#minify_google_fonts').val(1);
				}
			}
        );
    });

    /**
     * Hides the Dashboard sidebar category holding a dismissed banner once it has no visible content left,
     * then its section (card and ribbon) once no category is left in it, then the whole sidebar.
     *
     * @param {jQuery} $banner Dismissed banner.
     */
    function lbHideEmptiedSidebarCategory( $banner ) {
        var $category = $banner.closest( '.lb-Dashboard-sidebar-category' );
        var $section = $banner.closest( '.lb-Dashboard-sidebar-section' );
        var $sidebar = $banner.closest( 'aside.lb-Dashboard-sidebar' );

        // The banner is hidden with an animation: wait for it to end before counting what is visible.
        $banner.promise().done( function() {
            if ( $category.length && ! $category.find( ':visible' ).not( '.lb-Dashboard-sidebar-title' ).length ) {
                $category.hide();
            }

            if ( $section.length && ! $section.find( '.lb-Dashboard-sidebar-category:visible' ).length ) {
                $section.hide();
            }

            if ( $sidebar.length && ! $sidebar.find( '.lb-Dashboard-sidebar-category:visible' ).length ) {
                $sidebar.hide();
            }
        } );
    }

    // jQuery on purpose: reuses lbHideEmptiedSidebarCategory().
    $( document ).on( 'click', '.lb-addonCard-close', function( e ) {
        e.preventDefault();

        var $card = $( this ).closest( '.lb-addonCard' );

        $.post(
            ajaxurl,
            {
                action: 'lionboost_dismiss_addon_card',
                nonce: lionboost_ajax_data.nonce,
                card_id: $( this ).data( 'card-id' )
            },
            function( response ) {
                if ( response.success ) {
                    $card.hide( 'slow' );
                    lbHideEmptiedSidebarCategory( $card );
                }
            }
        );
    } );

    /**
     * Enable mobile cache option.
     */
    $('#lb_enable_mobile_cache').on('click', function(e) {
        e.preventDefault();

		$('#lb_enable_mobile_cache').addClass('lb-isLoading');

        $.post(
            ajaxurl,
            {
                action: 'lionboost_enable_mobile_cache',
                _ajax_nonce: lionboost_ajax_data.nonce
            },
			function(response) {
				if ( response.success ) {
					// Hide Mobile cache enable button on success.
					$('#lb_enable_mobile_cache').hide();
					$('#lb_mobile_cache_default').hide();
					$('#lb_mobile_cache_response').show();
                    $('#lb_enable_mobile_cache').removeClass('lb-isLoading');

                    // Set values of mobile cache and separate cache files for mobiles option to 1.
                    $('#cache_mobile').val(1);
                    $('#do_caching_mobile_files').val(1);
				}
			}
        );
    });
});
