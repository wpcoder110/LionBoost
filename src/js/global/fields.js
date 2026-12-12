
var $ = jQuery;
$(document).ready(function(){


    /***
    * Check parent / show children
    ***/

	function lbShowChildren(aElem){
		var parentId, $children;

		aElem     = $( aElem );
		parentId  = aElem.attr('id');
		$children = $('[data-parent="' + parentId + '"]');

		// Test check for switch
		if(aElem.is(':checked')){
			$children.addClass('lb-isOpen');

			$children.each(function() {
				if ( $(this).find('input[type=checkbox]').is(':checked')) {
					var id = $(this).find('input[type=checkbox]').attr('id');

					$('[data-parent="' + id + '"]').addClass('lb-isOpen');
				}
			});
		}
		else{
			$children.removeClass('lb-isOpen');

			$children.each(function() {
				var id = $(this).find('input[type=checkbox]').attr('id');

				$('[data-parent="' + id + '"]').removeClass('lb-isOpen');
			});
		}
	}

    /**
     * Tell if the given child field has an active parent field.
     *
     * @param  object $field A jQuery object of a ".lb-field" field.
     * @return bool|null
     */
    function lbIsParentActive( $field ) {
        var $parent;

        if ( ! $field.length ) {
            // ¯\_(ツ)_/¯
            return null;
        }

        $parent = $field.data( 'parent' );

        if ( typeof $parent !== 'string' ) {
            // This field has no parent field: then we can display it.
            return true;
        }

        $parent = $parent.replace( /^\s+|\s+$/g, '' );

        if ( '' === $parent ) {
            // This field has no parent field: then we can display it.
            return true;
        }

        $parent = $( '#' + $parent );

        if ( ! $parent.length ) {
            // This field's parent is missing: let's consider it's not active then.
            return false;
        }

        if ( ! $parent.is( ':checked' ) && $parent.is('input')) {
            // This field's parent is checkbox and not checked: don't display the field then.
            return false;
        }

		if ( !$parent.hasClass('radio-active') && $parent.is('button')) {
			// This field's parent button and is not active: don't display the field then.
			return false;
		}
        // Go recursive to the last parent.
        return lbIsParentActive( $parent.closest( '.lb-field' ) );
    }

	/**
	 * Masks sensitive information in an input field by replacing all but the last 4 characters with asterisks.
	 *
	 * @param {string} id_selector - The ID of the input field to be masked.
	 * @returns {void} - Modifies the input field value in-place.
	 *
	 * @example
	 * // HTML: <input type="text" id="creditCardInput" value="1234567890123456">
	 * maskField('creditCardInput');
	 * // Result: Updates the input field value to '************3456'.
	 */
	function maskField(proxy_selector, concrete_selector) {
		var concrete = {
			'val': concrete_selector.val(),
			'length': concrete_selector.val().length
		}

		if (concrete.length > 4) {

			var hiddenPart = '\u2022'.repeat(Math.max(0, concrete.length - 4));
			var visiblePart = concrete.val.slice(-4);

			// Combine the hidden and visible parts
			var maskedValue = hiddenPart + visiblePart;

			proxy_selector.val(maskedValue);
		}
		// Ensure events are not added more than once
		if (!proxy_selector.data('eventsAttached')) {
			proxy_selector.on('input', handleInput);
			proxy_selector.on('focus', handleFocus);
			proxy_selector.data('eventsAttached', true);
		}

		/**
		 * Handle the input event
		 */
		function handleInput() {
			var proxyValue = proxy_selector.val();
			if (proxyValue.indexOf('\u2022') === -1) {
				concrete_selector.val(proxyValue);
			}
		}

		/**
		 * Handle the focus event
		 */
		function handleFocus() {
			var concrete_value = concrete_selector.val();
			proxy_selector.val(concrete_value);
		}

	}

		// Update the concrete field when the proxy is updated.


	maskField($('#cloudflare_api_key_mask'), $('#cloudflare_api_key'));
	maskField($('#cloudflare_zone_id_mask'), $('#cloudflare_zone_id'));

	// Display/Hide children fields on checkbox change.
    $( '.lb-isParent input[type=checkbox]' ).on('change', function() {
        lbShowChildren($(this));
    });

    // On page load, display the active fields.
    $( '.lb-field--children' ).each( function() {
        var $field = $( this );

        if ( lbIsParentActive( $field ) ) {
            $field.addClass( 'lb-isOpen' );
        }
    } );




    /***
    * Warning fields
    ***/

    var $warningParent = $('.lb-field--parent');
    var $warningParentInput = $('.lb-field--parent input[type=checkbox]');

    // If already checked
    $warningParentInput.each(function(){
        lbShowChildren($(this));
    });

    $warningParent.on('change', function() {
        lbShowWarning($(this));
    });

    function lbShowWarning(aElem){
        var $warningField = aElem.next('.lb-fieldWarning'),
            $thisCheckbox = aElem.find('input[type=checkbox]'),
            $nextWarning = aElem.parent().next('.lb-warningContainer'),
            $nextFields = $nextWarning.find('.lb-field'),
            parentId = aElem.find('input[type=checkbox]').attr('id'),
            $children = $('[data-parent="' + parentId + '"]')
        ;

        // Check warning parent
        if($thisCheckbox.is(':checked')){
            $warningField.addClass('lb-isOpen');
            $thisCheckbox.prop('checked', false);
            aElem.trigger('change');


            var $warningButton = $warningField.find('.lb-button');

            // Validate the warning
            $warningButton.on('click', function(){
                $thisCheckbox.prop('checked', true);
                $warningField.removeClass('lb-isOpen');
                $children.addClass('lb-isOpen');

                // If next elem = disabled
                if($nextWarning.length > 0){
                    $nextFields.removeClass('lb-isDisabled');
                    $nextFields.find('input').prop('disabled', false);
                }

                return false;
            });
        }
        else{
            $nextFields.addClass('lb-isDisabled');
            $nextFields.find('input').prop('disabled', true);
            $nextFields.find('input[type=checkbox]').prop('checked', false);
            $children.removeClass('lb-isOpen');
        }
    }

    /**
     * CNAMES add/remove lines
     */
    $(document).on('click', '.lb-multiple-close', function(e) {
		e.preventDefault();
		$(this).parent().remove();
	} );

	$('.lb-button--addMulti').on('click', function(e) {
		e.preventDefault();
        $($('#lb-cname-model').html()).appendTo('#lb-cnames-list');
    });

	/***
	 * Lb Radio button
	 ***/
	var disable_radio_warning = false;

	$(document).on('click', '.lb-radio-buttons-container button', function(e) {
		e.preventDefault();
		if($(this).hasClass('radio-active')){
			return false;
		}
		var $parent = $(this).parents('.lb-radio-buttons');
		$parent.find('.lb-radio-buttons-container button').removeClass('radio-active');
		$parent.find('.lb-extra-fields-container').removeClass('lb-isOpen');
		$parent.find('.lb-fieldWarning').removeClass('lb-isOpen');
		$(this).addClass('radio-active');
		lbShowRadioWarning($(this));

	} );


	function lbShowRadioWarning($elm){
		disable_radio_warning = false;
		$elm.trigger( "before_show_radio_warning", [ $elm ] );
		if (!$elm.hasClass('has-warning') || disable_radio_warning) {
			lbShowRadioButtonChildren($elm);
			$elm.trigger( "radio_button_selected", [ $elm ] );
			return false;
		}
		var $warningField = $('[data-parent="' + $elm.attr('id') + '"].lb-fieldWarning');
		$warningField.addClass('lb-isOpen');
		var $warningButton = $warningField.find('.lb-button');

		// Validate the warning
		$warningButton.on('click', function(){
			$warningField.removeClass('lb-isOpen');
			lbShowRadioButtonChildren($elm);
			$elm.trigger( "radio_button_selected", [ $elm ] );
			return false;
		});
	}

	function lbShowRadioButtonChildren($elm) {
		var $parent = $elm.parents('.lb-radio-buttons');
		var $children = $('.lb-extra-fields-container[data-parent="' + $elm.attr('id') + '"]');
		$children.addClass('lb-isOpen');
	}

	$( ".lb-multiple-select .lb-list-header" ).click(function (e) {
		$(e.target).closest('.lb-multiple-select .lb-list').toggleClass('open');
	});

	$('.lb-multiple-select .lb-checkbox').click(function (e) {
		const checkbox = $(this).find('input');
		const is_checked = checkbox.attr('checked') !== undefined;
		checkbox.attr('checked', is_checked ? null : 'checked' );
		const sub_checkboxes = $(checkbox).closest('.lb-list').find('.lb-list-body input[type="checkbox"]');
		if(checkbox.hasClass('lb-main-checkbox')) {
			$.map(sub_checkboxes, checkbox => {
				$(checkbox).attr('checked', is_checked ? null : 'checked' );
			});
			return;
		}
		const main_checkbox = $(checkbox).closest('.lb-list').find('.lb-main-checkbox');

		const sub_checked =  $.map(sub_checkboxes, checkbox => {
			if($(checkbox).attr('checked') === undefined) {
				return ;
			}
			return checkbox;
		});
		main_checkbox.attr('checked', sub_checked.length === sub_checkboxes.length ? 'checked' : null );
	});

	if ( $( '.lb-main-checkbox' ).length > 0 ) {
		$('.lb-main-checkbox').each((checkbox_key, checkbox) => {
			let parent_list = $(checkbox).parents('.lb-list');
			let not_checked = parent_list.find( '.lb-list-body input[type=checkbox]:not(:checked)' ).length;
			$(checkbox).attr('checked', not_checked <= 0 ? 'checked' : null );
		});
	}

	let checkBoxCounter = {
		checked: {},
		total: {}
	};
	$('.lb-field--categorizedmultiselect .lb-list').each(function () {
		// Get the ID of the current element
		let id = $(this).attr('id');
		if (id) {
			checkBoxCounter.checked[id] = $(`#${id} input[type='checkbox']:checked`).length;
			checkBoxCounter.total[id] = $(`#${id} input[type='checkbox']:not(.lb-main-checkbox)`).length;
			// Update the counter text
			$(`#${id} .lb-badge-counter span`).text(checkBoxCounter.checked[id]);
			// Show or hide the counter badge based on the count
			$(`#${id} .lb-badge-counter`).toggle(checkBoxCounter.checked[id] > 0);

			// Check the select all option if all exclusions are checked in a section.
			if (checkBoxCounter.checked[id] === checkBoxCounter.total[id]) {
				$(`#${id} .lb-main-checkbox`).attr('checked', true);
			}
		}
	});

	/**
	 * Delay JS Execution Safe Mode Field
	 */
	var $dje_safe_mode_checkbox = $('#delay_js_execution_safe_mode');
	$('#delay_js').on('change', function () {
		if ($(this).is(':not(:checked)') && $dje_safe_mode_checkbox.is(':checked')) {
			$dje_safe_mode_checkbox.trigger('click');
		}
	});

	$(document).on( 'click', '.lb-confirm-delete', function (e) {
		return confirm( $(this).data('lb_confirm_msg') );
	} );

});
