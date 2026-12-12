(function(){function r(e,n,t){function o(i,f){if(!n[i]){if(!e[i]){var c="function"==typeof require&&require;if(!f&&c)return c(i,!0);if(u)return u(i,!0);var a=new Error("Cannot find module '"+i+"'");throw a.code="MODULE_NOT_FOUND",a}var p=n[i]={exports:{}};e[i][0].call(p.exports,function(r){var n=e[i][1][r];return o(n||r)},p,p.exports,r,e,n,t)}return n[i].exports}for(var u="function"==typeof require&&require,i=0;i<t.length;i++)o(t[i]);return o}return r})()({1:[function(require,module,exports){
"use strict";

var $ = jQuery;
$(document).ready(function () {
  /**
   * Save Toggle option values on change
   */
  $('.lb-radio input[type=checkbox]').on('change', function (e) {
    e.preventDefault();
    var name = $(this).attr('id');
    var value = $(this).prop('checked') ? 1 : 0;
    var excluded = ['cloudflare_auto_settings', 'cloudflare_devmode', 'analytics_enabled'];
    if (excluded.indexOf(name) >= 0) {
      return;
    }
    $.post(ajaxurl, {
      action: 'lionboost_toggle_option',
      _ajax_nonce: lionboost_ajax_data.nonce,
      option: {
        name: name,
        value: value
      }
    }, function (response) {});
  });

  /**
   * Save enable Google Fonts Optimization option.
   */
  $('#lb-action-lionboost_enable_google_fonts').on('click', function (e) {
    e.preventDefault();
    $('#lb-action-lionboost_enable_google_fonts').addClass('lb-isLoading');
    $.post(ajaxurl, {
      action: 'lionboost_enable_google_fonts',
      _ajax_nonce: lionboost_ajax_data.nonce
    }, function (response) {
      if (response.success) {
        // Hide the button on success.
        $('#lb-action-lionboost_enable_google_fonts').hide();
        $('.lb-hide-on-click').hide();
        $('.lb-show-on-click').show();
        $('#lb-action-lionboost_enable_google_fonts').removeClass('lb-isLoading');
        $('#minify_google_fonts').val(1);
      }
    });
  });

  /**
   * Hides the Dashboard sidebar category holding a dismissed banner once it has no visible content left,
   * then its section (card and ribbon) once no category is left in it, then the whole sidebar.
   *
   * @param {jQuery} $banner Dismissed banner.
   */
  function lbHideEmptiedSidebarCategory($banner) {
    var $category = $banner.closest('.lb-Dashboard-sidebar-category');
    var $section = $banner.closest('.lb-Dashboard-sidebar-section');
    var $sidebar = $banner.closest('aside.lb-Dashboard-sidebar');

    // The banner is hidden with an animation: wait for it to end before counting what is visible.
    $banner.promise().done(function () {
      if ($category.length && !$category.find(':visible').not('.lb-Dashboard-sidebar-title').length) {
        $category.hide();
      }
      if ($section.length && !$section.find('.lb-Dashboard-sidebar-category:visible').length) {
        $section.hide();
      }
      if ($sidebar.length && !$sidebar.find('.lb-Dashboard-sidebar-category:visible').length) {
        $sidebar.hide();
      }
    });
  }

  // jQuery on purpose: reuses lbHideEmptiedSidebarCategory().
  $(document).on('click', '.lb-addonCard-close', function (e) {
    e.preventDefault();
    var $card = $(this).closest('.lb-addonCard');
    $.post(ajaxurl, {
      action: 'lionboost_dismiss_addon_card',
      nonce: lionboost_ajax_data.nonce,
      card_id: $(this).data('card-id')
    }, function (response) {
      if (response.success) {
        $card.hide('slow');
        lbHideEmptiedSidebarCategory($card);
      }
    });
  });

  /**
   * Enable mobile cache option.
   */
  $('#lb_enable_mobile_cache').on('click', function (e) {
    e.preventDefault();
    $('#lb_enable_mobile_cache').addClass('lb-isLoading');
    $.post(ajaxurl, {
      action: 'lionboost_enable_mobile_cache',
      _ajax_nonce: lionboost_ajax_data.nonce
    }, function (response) {
      if (response.success) {
        // Hide Mobile cache enable button on success.
        $('#lb_enable_mobile_cache').hide();
        $('#lb_mobile_cache_default').hide();
        $('#lb_mobile_cache_response').show();
        $('#lb_enable_mobile_cache').removeClass('lb-isLoading');

        // Set values of mobile cache and separate cache files for mobiles option to 1.
        $('#cache_mobile').val(1);
        $('#do_caching_mobile_files').val(1);
      }
    });
  });
});

},{}],2:[function(require,module,exports){
"use strict";

require("../global/pageManager.js");
require("../global/main.js");
require("../global/fields.js");
require("../global/ajax.js");
require("../global/sidebar.js");

},{"../global/ajax.js":1,"../global/fields.js":3,"../global/main.js":4,"../global/pageManager.js":5,"../global/sidebar.js":6}],3:[function(require,module,exports){
"use strict";

var $ = jQuery;
$(document).ready(function () {
  /***
  * Check parent / show children
  ***/

  function lbShowChildren(aElem) {
    var parentId, $children;
    aElem = $(aElem);
    parentId = aElem.attr('id');
    $children = $('[data-parent="' + parentId + '"]');

    // Test check for switch
    if (aElem.is(':checked')) {
      $children.addClass('lb-isOpen');
      $children.each(function () {
        if ($(this).find('input[type=checkbox]').is(':checked')) {
          var id = $(this).find('input[type=checkbox]').attr('id');
          $('[data-parent="' + id + '"]').addClass('lb-isOpen');
        }
      });
    } else {
      $children.removeClass('lb-isOpen');
      $children.each(function () {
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
  function lbIsParentActive($field) {
    var $parent;
    if (!$field.length) {
      // ¯\_(ツ)_/¯
      return null;
    }
    $parent = $field.data('parent');
    if (typeof $parent !== 'string') {
      // This field has no parent field: then we can display it.
      return true;
    }
    $parent = $parent.replace(/^\s+|\s+$/g, '');
    if ('' === $parent) {
      // This field has no parent field: then we can display it.
      return true;
    }
    $parent = $('#' + $parent);
    if (!$parent.length) {
      // This field's parent is missing: let's consider it's not active then.
      return false;
    }
    if (!$parent.is(':checked') && $parent.is('input')) {
      // This field's parent is checkbox and not checked: don't display the field then.
      return false;
    }
    if (!$parent.hasClass('radio-active') && $parent.is('button')) {
      // This field's parent button and is not active: don't display the field then.
      return false;
    }
    // Go recursive to the last parent.
    return lbIsParentActive($parent.closest('.lb-field'));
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
    };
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
  $('.lb-isParent input[type=checkbox]').on('change', function () {
    lbShowChildren($(this));
  });

  // On page load, display the active fields.
  $('.lb-field--children').each(function () {
    var $field = $(this);
    if (lbIsParentActive($field)) {
      $field.addClass('lb-isOpen');
    }
  });

  /***
  * Warning fields
  ***/

  var $warningParent = $('.lb-field--parent');
  var $warningParentInput = $('.lb-field--parent input[type=checkbox]');

  // If already checked
  $warningParentInput.each(function () {
    lbShowChildren($(this));
  });
  $warningParent.on('change', function () {
    lbShowWarning($(this));
  });
  function lbShowWarning(aElem) {
    var $warningField = aElem.next('.lb-fieldWarning'),
      $thisCheckbox = aElem.find('input[type=checkbox]'),
      $nextWarning = aElem.parent().next('.lb-warningContainer'),
      $nextFields = $nextWarning.find('.lb-field'),
      parentId = aElem.find('input[type=checkbox]').attr('id'),
      $children = $('[data-parent="' + parentId + '"]');

    // Check warning parent
    if ($thisCheckbox.is(':checked')) {
      $warningField.addClass('lb-isOpen');
      $thisCheckbox.prop('checked', false);
      aElem.trigger('change');
      var $warningButton = $warningField.find('.lb-button');

      // Validate the warning
      $warningButton.on('click', function () {
        $thisCheckbox.prop('checked', true);
        $warningField.removeClass('lb-isOpen');
        $children.addClass('lb-isOpen');

        // If next elem = disabled
        if ($nextWarning.length > 0) {
          $nextFields.removeClass('lb-isDisabled');
          $nextFields.find('input').prop('disabled', false);
        }
        return false;
      });
    } else {
      $nextFields.addClass('lb-isDisabled');
      $nextFields.find('input').prop('disabled', true);
      $nextFields.find('input[type=checkbox]').prop('checked', false);
      $children.removeClass('lb-isOpen');
    }
  }

  /**
   * CNAMES add/remove lines
   */
  $(document).on('click', '.lb-multiple-close', function (e) {
    e.preventDefault();
    $(this).parent().remove();
  });
  $('.lb-button--addMulti').on('click', function (e) {
    e.preventDefault();
    $($('#lb-cname-model').html()).appendTo('#lb-cnames-list');
  });

  /***
   * Lb Radio button
   ***/
  var disable_radio_warning = false;
  $(document).on('click', '.lb-radio-buttons-container button', function (e) {
    e.preventDefault();
    if ($(this).hasClass('radio-active')) {
      return false;
    }
    var $parent = $(this).parents('.lb-radio-buttons');
    $parent.find('.lb-radio-buttons-container button').removeClass('radio-active');
    $parent.find('.lb-extra-fields-container').removeClass('lb-isOpen');
    $parent.find('.lb-fieldWarning').removeClass('lb-isOpen');
    $(this).addClass('radio-active');
    lbShowRadioWarning($(this));
  });
  function lbShowRadioWarning($elm) {
    disable_radio_warning = false;
    $elm.trigger("before_show_radio_warning", [$elm]);
    if (!$elm.hasClass('has-warning') || disable_radio_warning) {
      lbShowRadioButtonChildren($elm);
      $elm.trigger("radio_button_selected", [$elm]);
      return false;
    }
    var $warningField = $('[data-parent="' + $elm.attr('id') + '"].lb-fieldWarning');
    $warningField.addClass('lb-isOpen');
    var $warningButton = $warningField.find('.lb-button');

    // Validate the warning
    $warningButton.on('click', function () {
      $warningField.removeClass('lb-isOpen');
      lbShowRadioButtonChildren($elm);
      $elm.trigger("radio_button_selected", [$elm]);
      return false;
    });
  }
  function lbShowRadioButtonChildren($elm) {
    var $parent = $elm.parents('.lb-radio-buttons');
    var $children = $('.lb-extra-fields-container[data-parent="' + $elm.attr('id') + '"]');
    $children.addClass('lb-isOpen');
  }
  $(".lb-multiple-select .lb-list-header").click(function (e) {
    $(e.target).closest('.lb-multiple-select .lb-list').toggleClass('open');
  });
  $('.lb-multiple-select .lb-checkbox').click(function (e) {
    const checkbox = $(this).find('input');
    const is_checked = checkbox.attr('checked') !== undefined;
    checkbox.attr('checked', is_checked ? null : 'checked');
    const sub_checkboxes = $(checkbox).closest('.lb-list').find('.lb-list-body input[type="checkbox"]');
    if (checkbox.hasClass('lb-main-checkbox')) {
      $.map(sub_checkboxes, checkbox => {
        $(checkbox).attr('checked', is_checked ? null : 'checked');
      });
      return;
    }
    const main_checkbox = $(checkbox).closest('.lb-list').find('.lb-main-checkbox');
    const sub_checked = $.map(sub_checkboxes, checkbox => {
      if ($(checkbox).attr('checked') === undefined) {
        return;
      }
      return checkbox;
    });
    main_checkbox.attr('checked', sub_checked.length === sub_checkboxes.length ? 'checked' : null);
  });
  if ($('.lb-main-checkbox').length > 0) {
    $('.lb-main-checkbox').each((checkbox_key, checkbox) => {
      let parent_list = $(checkbox).parents('.lb-list');
      let not_checked = parent_list.find('.lb-list-body input[type=checkbox]:not(:checked)').length;
      $(checkbox).attr('checked', not_checked <= 0 ? 'checked' : null);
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
  $(document).on('click', '.lb-confirm-delete', function (e) {
    return confirm($(this).data('lb_confirm_msg'));
  });
});

},{}],4:[function(require,module,exports){
"use strict";

var $ = jQuery;
$(document).ready(function () {
  /***
  * Dashboard notice
  ***/

  var $notice = $('.lb-notice');
  var $noticeClose = $('#lb-congratulations-notice');
  $noticeClose.on('click', function () {
    lbCloseDashboardNotice();
    return false;
  });
  function lbCloseDashboardNotice() {
    $notice.addClass('lb-isClosing').fadeOut(300);
  }

  /***
  * Hide / show LionBoost addon tabs.
  ***/

  $('.lb-toggle-button').each(function () {
    var $button = $(this);
    var $checkbox = $button.closest('.lb-fieldsContainer-fieldset').find('.lb-radio :checkbox');
    var $menuItem = $('[href="' + $button.attr('href') + '"].lb-menuItem');
    $checkbox.on('change', function () {
      if ($checkbox.is(':checked')) {
        $menuItem.css('display', 'block');
        $button.css('display', 'inline-block');
      } else {
        $menuItem.css('display', 'none');
        $button.css('display', 'none');
      }
    }).trigger('change');
  });
});

},{}],5:[function(require,module,exports){
"use strict";

document.addEventListener('DOMContentLoaded', function () {
  var $pageManager = document.querySelector(".lb-Content");
  if ($pageManager) {
    new PageManager($pageManager);
  }
});

/*-----------------------------------------------*\
		CLASS PAGEMANAGER
\*-----------------------------------------------*/
/**
 * Manages the display of pages / section for LionBoost plugin
 *
 * Public method :
     detectID - Detect ID with hash
	 change - Displays the corresponding page
 *
 */

function PageManager(aElem) {
  var refThis = this;
  this.$body = document.querySelector('.lb-body');
  this.$menuItems = document.querySelectorAll('.lb-menuItem');
  this.$menuGroups = document.querySelectorAll('.lb-menuGroup');
  this.$submitButton = document.querySelector('.lb-Content > form > #lb-options-submit');
  this.$pages = document.querySelectorAll('.lb-Page');
  this.$content = document.querySelector('.lb-Content');
  this.$links = document.querySelectorAll('.lb-body a');
  this.$menuItem = null;
  this.$page = null;
  this.pageId = null;
  this.isReady = false;
  this.buttonText = this.$submitButton.value;

  // Clean the preference stored by the former sidebar toggle, once.
  localStorage.removeItem('lb-show-sidebar');

  // Without a valid license only the license form is rendered: no page to manage, keep the saved hash untouched.
  if (0 === this.$pages.length) {
    return;
  }

  // If url page change
  window.onhashchange = function () {
    refThis.detectID();
  };

  // If hash already exist (after refresh page for example)
  if (window.location.hash) {
    this.detectID();
  } else {
    var session = localStorage.getItem('lb-hash');
    if (session) {
      window.location.hash = session;
      this.detectID();
    } else {
      this.$menuItems[0].classList.add('isActive');
      localStorage.setItem('lb-hash', 'dashboard');
      window.location.hash = '#dashboard';
    }
  }

  // Page changes after the first one scroll to the start of the body. Restoring the page from the
  // hash or the saved session is not a navigation, so the hashchange it triggers must not scroll.
  setTimeout(function () {
    refThis.isReady = true;
  }, 0);

  // Expand / collapse the navigation groups
  for (var j = 0; j < this.$menuGroups.length; j++) {
    this.$menuGroups[j].querySelector('.lb-menuGroup-trigger').addEventListener('click', function () {
      refThis.toggleGroup(this.closest('.lb-menuGroup'));
    });
  }

  // Close the flyout panels when tapping outside the menu or pressing Escape
  document.addEventListener('click', function (event) {
    if (!event.target.closest('.lb-menuGroup')) {
      refThis.closeFlyouts();
    }
  });
  document.addEventListener('keydown', function (event) {
    if ('Escape' === event.key) {
      refThis.closeFlyouts();
    }
  });

  // Click link same hash
  for (var i = 0; i < this.$links.length; i++) {
    this.$links[i].onclick = function () {
      var hrefSplit = this.href.split('#')[1];
      if (hrefSplit == refThis.pageId && hrefSplit != undefined) {
        refThis.detectID();
        return false;
      }
    };
  }

  // Click links not WP lionboost to reset hash
  var $otherlinks = document.querySelectorAll('#adminmenumain a, #wpadminbar a');
  for (var i = 0; i < $otherlinks.length; i++) {
    $otherlinks[i].onclick = function () {
      localStorage.setItem('lb-hash', '');
    };
  }
  document.addEventListener('lb-cdn-state-change', function () {
    refThis.updateSubmitDisabledState();
  });
}

/*
* Page detect ID
*/
PageManager.prototype.detectID = function () {
  var pageId = window.location.hash.slice(1).split('=')[0];
  if (!this.resolvePage(pageId)) {
    pageId = 'dashboard';
    history.replaceState(null, '', '#dashboard');
    if (!this.resolvePage(pageId)) {
      return;
    }
  }
  this.pageId = pageId;
  localStorage.setItem('lb-hash', this.pageId);
  this.change();
};

/*
* Resolve the page section and its navigation item, both must exist
*/
PageManager.prototype.resolvePage = function (pageId) {
  var $page = document.getElementById(pageId);
  var $menuItem = document.getElementById('lb-nav-' + pageId);
  if (!$page || !$page.classList.contains('lb-Page') || !$menuItem) {
    return false;
  }
  this.$page = $page;
  this.$menuItem = $menuItem;
  return true;
};

/*
* Page change
*/
PageManager.prototype.change = function () {
  var refThis = this;

  // The inline style of the page template only covers the first paint. The inline display styles set
  // below take over in the same task, so nothing is painted in between, even if this method throws.
  var firstPaint = document.getElementById('lb-first-paint');
  if (firstPaint) {
    firstPaint.remove();
  }

  // Hide other pages
  for (var i = 0; i < this.$pages.length; i++) {
    this.$pages[i].style.display = 'none';
  }
  for (var i = 0; i < this.$menuItems.length; i++) {
    this.$menuItems[i].classList.remove('isActive');
  }

  // Show current default page
  this.$page.style.display = 'block';
  this.$submitButton.style.display = 'block';
  this.$menuItem.classList.add('isActive');
  this.updateGroups();
  this.$submitButton.value = this.buttonText;
  this.$content.classList.add('isNotFull');
  const pagesWithoutSubmit = ['dashboard', 'account', 'addons', 'database', 'tools', 'addons', 'tutorials', 'plugins', 'account'];

  // The CSS shows or hides the sidebar (and styles the Dashboard container) from this attribute.
  this.$content.dataset.page = this.pageId;
  if (pagesWithoutSubmit.includes(this.pageId)) {
    this.$submitButton.style.display = 'none';
  }
  this.updateSubmitDisabledState();

  // Go back to the top of the window once the new page is displayed. The top is always reachable, so
  // the result doesn't depend on the height of the page or of the admin notices above it.
  if (this.isReady) {
    window.scrollTo(0, 0);
  }

  // Dispatch custom event after page navigation for other scripts to hook into.
  document.dispatchEvent(new CustomEvent('lionboostJsAfterPageNavigation', {
    detail: {
      pageId: this.pageId,
      submitButton: this.$submitButton
    }
  }));
};

/*
* Expand or collapse a navigation group
*/
PageManager.prototype.setGroupOpen = function ($group, isOpen) {
  $group.classList.toggle('is-open', isOpen);
  $group.querySelector('.lb-menuGroup-trigger').setAttribute('aria-expanded', isOpen ? 'true' : 'false');
};

/*
* Close the flyout panels of the icon-only menu
*/
PageManager.prototype.closeFlyouts = function () {
  for (var i = 0; i < this.$menuGroups.length; i++) {
    this.$menuGroups[i].classList.remove('is-flyout-open');
  }
};

/*
* Toggle a navigation group. Only one group is open at a time, so opening one closes the others.
* On narrow screens the menu only shows icons, so the group opens its sub-items in a panel beside the icon (tap).
*/
PageManager.prototype.toggleGroup = function ($group) {
  if (window.matchMedia('(max-width: 783px)').matches) {
    var willFlyout = !$group.classList.contains('is-flyout-open');
    this.closeFlyouts();
    $group.classList.toggle('is-flyout-open', willFlyout);
    return;
  }
  var willOpen = !$group.classList.contains('is-open');
  for (var i = 0; i < this.$menuGroups.length; i++) {
    this.setGroupOpen(this.$menuGroups[i], willOpen && this.$menuGroups[i] === $group);
  }
};

/*
* Open the group holding the current page and close the others
*/
PageManager.prototype.updateGroups = function () {
  this.closeFlyouts();
  for (var i = 0; i < this.$menuGroups.length; i++) {
    var $group = this.$menuGroups[i];
    var hasActive = null !== $group.querySelector('.lb-menuItem.isActive');
    $group.classList.toggle('has-active', hasActive);
    this.setGroupOpen($group, hasActive);
  }
  for (var j = 0; j < this.$menuItems.length; j++) {
    this.$menuItems[j].removeAttribute('aria-current');
  }
  this.$menuItem.setAttribute('aria-current', 'page');
};

/*
* Update submit button disabled state
*/
PageManager.prototype.updateSubmitDisabledState = function () {
  if (!this.$submitButton || 'none' === this.$submitButton.style.display) {
    return;
  }
  this.$submitButton.disabled = false;
};

},{}],6:[function(require,module,exports){
"use strict";

/**
 * Dashboard sidebar add-on cards: expand / collapse the benefits list.
 *
 * The toggle is a <button type="button">: the cards sit inside the settings form, a plain button would submit it.
 * A native button also handles the Enter and Space keys.
 */
document.addEventListener('DOMContentLoaded', function () {
  var toggles = document.querySelectorAll('.lb-addonCard-toggle');
  Array.prototype.forEach.call(toggles, function (toggle) {
    toggle.addEventListener('click', function (event) {
      event.preventDefault();
      var list = document.getElementById(toggle.getAttribute('aria-controls'));
      var card = toggle.closest('.lb-addonCard');
      if (!list) {
        return;
      }
      var expand = 'true' !== toggle.getAttribute('aria-expanded');
      toggle.setAttribute('aria-expanded', expand ? 'true' : 'false');
      toggle.textContent = expand ? toggle.getAttribute('data-label-less') : toggle.getAttribute('data-label-more');
      list.hidden = !expand;
      if (card) {
        card.classList.toggle('is-expanded', expand);
      }
    });
  });
});

},{}]},{},[2])
//# sourceMappingURL=data:application/json;charset=utf-8;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIm5vZGVfbW9kdWxlcy9icm93c2VyLXBhY2svX3ByZWx1ZGUuanMiLCJzcmMvanMvZ2xvYmFsL2FqYXguanMiLCJzcmMvanMvZ2xvYmFsL2FwcC5qcyIsInNyYy9qcy9nbG9iYWwvZmllbGRzLmpzIiwic3JjL2pzL2dsb2JhbC9tYWluLmpzIiwic3JjL2pzL2dsb2JhbC9wYWdlTWFuYWdlci5qcyIsInNyYy9qcy9nbG9iYWwvc2lkZWJhci5qcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0FDQUEsSUFBSSxDQUFDLEdBQUcsTUFBTTtBQUNkLENBQUMsQ0FBQyxRQUFRLENBQUMsQ0FBQyxLQUFLLENBQUMsWUFBVTtFQUN4QjtBQUNKO0FBQ0E7RUFDSSxDQUFDLENBQUMsZ0NBQWdDLENBQUMsQ0FBQyxFQUFFLENBQUMsUUFBUSxFQUFFLFVBQVMsQ0FBQyxFQUFFO0lBQ3pELENBQUMsQ0FBQyxjQUFjLENBQUMsQ0FBQztJQUNsQixJQUFJLElBQUksR0FBSSxDQUFDLENBQUMsSUFBSSxDQUFDLENBQUMsSUFBSSxDQUFDLElBQUksQ0FBQztJQUM5QixJQUFJLEtBQUssR0FBRyxDQUFDLENBQUMsSUFBSSxDQUFDLENBQUMsSUFBSSxDQUFDLFNBQVMsQ0FBQyxHQUFHLENBQUMsR0FBRyxDQUFDO0lBRWpELElBQUksUUFBUSxHQUFHLENBQ2QsMEJBQTBCLEVBQzFCLG9CQUFvQixFQUNwQixtQkFBbUIsQ0FDbkI7SUFDRCxJQUFLLFFBQVEsQ0FBQyxPQUFPLENBQUUsSUFBSyxDQUFDLElBQUksQ0FBQyxFQUFHO01BQ3BDO0lBQ0Q7SUFFTSxDQUFDLENBQUMsSUFBSSxDQUNGLE9BQU8sRUFDUDtNQUNJLE1BQU0sRUFBRSx5QkFBeUI7TUFDakMsV0FBVyxFQUFFLG1CQUFtQixDQUFDLEtBQUs7TUFDdEMsTUFBTSxFQUFFO1FBQ0osSUFBSSxFQUFFLElBQUk7UUFDVixLQUFLLEVBQUU7TUFDWDtJQUNKLENBQUMsRUFDRCxVQUFTLFFBQVEsRUFBRSxDQUFDLENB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IihmdW5jdGlvbigpe2Z1bmN0aW9uIHIoZSxuLHQpe2Z1bmN0aW9uIG8oaSxmKXtpZighbltpXSl7aWYoIWVbaV0pe3ZhciBjPVwiZnVuY3Rpb25cIj09dHlwZW9mIHJlcXVpcmUmJnJlcXVpcmU7aWYoIWYmJmMpcmV0dXJuIGMoaSwhMCk7aWYodSlyZXR1cm4gdShpLCEwKTt2YXIgYT1uZXcgRXJyb3IoXCJDYW5ub3QgZmluZCBtb2R1bGUgJ1wiK2krXCInXCIpO3Rocm93IGEuY29kZT1cIk1PRFVMRV9OT1RfRk9VTkRcIixhfXZhciBwPW5baV09e2V4cG9ydHM6e319O2VbaV1bMF0uY2FsbChwLmV4cG9ydHMsZnVuY3Rpb24ocil7dmFyIG49ZVtpXVsxXVtyXTtyZXR1cm4gbyhufHxyKX0scCxwLmV4cG9ydHMscixlLG4sdCl9cmV0dXJuIG5baV0uZXhwb3J0c31mb3IodmFyIHU9XCJmdW5jdGlvblwiPT10eXBlb2YgcmVxdWlyZSYmcmVxdWlyZSxpPTA7aTx0Lmxlbmd0aDtpKyspbyh0W2ldKTtyZXR1cm4gb31yZXR1cm4gcn0pKCkiLCJ2YXIgJCA9IGpRdWVyeTtcbiQoZG9jdW1lbnQpLnJlYWR5KGZ1bmN0aW9uKCl7XG4gICAgLyoqXG4gICAgICogU2F2ZSBUb2dnbGUgb3B0aW9uIHZhbHVlcyBvbiBjaGFuZ2VcbiAgICAgKi9cbiAgICAkKCcubGItcmFkaW8gaW5wdXRbdHlwZT1jaGVja2JveF0nKS5vbignY2hhbmdlJywgZnVuY3Rpb24oZSkge1xuICAgICAgICBlLnByZXZlbnREZWZhdWx0KCk7XG4gICAgICAgIHZhciBuYW1lICA9ICQodGhpcykuYXR0cignaWQnKTtcbiAgICAgICAgdmFyIHZhbHVlID0gJCh0aGlzKS5wcm9wKCdjaGVja2VkJykgPyAxIDogMDtcblxuXHRcdHZhciBleGNsdWRlZCA9IFtcblx0XHRcdCdjbG91ZGZsYXJlX2F1dG9fc2V0dGluZ3MnLFxuXHRcdFx0J2Nsb3VkZmxhcmVfZGV2bW9kZScsXG5cdFx0XHQnYW5hbHl0aWNzX2VuYWJsZWQnXG5cdFx0XTtcblx0XHRpZiAoIGV4Y2x1ZGVkLmluZGV4T2YoIG5hbWUgKSA+PSAwICkge1xuXHRcdFx0cmV0dXJuO1xuXHRcdH1cblxuICAgICAgICAkLnBvc3QoXG4gICAgICAgICAgICBhamF4dXJsLFxuICAgICAgICAgICAge1xuICAgICAgICAgICAgICAgIGFjdGlvbjogJ2xpb25ib29zdF90b2dnbGVfb3B0aW9uJyxcbiAgICAgICAgICAgICAgICBfYWpheF9ub25jZTogbGlvbmJvb3N0X2FqYXhfZGF0YS5ub25jZSxcbiAgICAgICAgICAgICAgICBvcHRpb246IHtcbiAgICAgICAgICAgICAgICAgICAgbmFtZTogbmFtZSxcbiAgICAgICAgICAgICAgICAgICAgdmFsdWU6IHZhbHVlXG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgfSxcbiAgICAgICAgICAgIGZ1bmN0aW9uKHJlc3BvbnNlKSB7fVxuICAgICAgICApO1xuXHR9KTtcblxuICAgIC8qKlxuICAgICAqIFNhdmUgZW5hYmxlIEdvb2dsZSBGb250cyBPcHRpbWl6YXRpb24gb3B0aW9uLlxuICAgICAqL1xuICAgICQoJyNsYi1hY3Rpb24tbGlvbmJvb3N0X2VuYWJsZV9nb29nbGVfZm9udHMnKS5vbignY2xpY2snLCBmdW5jdGlvbihlKSB7XG4gICAgICAgIGUucHJldmVudERlZmF1bHQoKTtcblxuXHRcdCQoJyNsYi1hY3Rpb24tbGlvbmJvb3N0X2VuYWJsZV9nb29nbGVfZm9udHMnKS5hZGRDbGFzcygnbGItaXNMb2FkaW5nJyk7XG5cbiAgICAgICAgJC5wb3N0KFxuICAgICAgICAgICAgYWpheHVybCxcbiAgICAgICAgICAgIHtcbiAgICAgICAgICAgICAgICBhY3Rpb246ICdsaW9uYm9vc3RfZW5hYmxlX2dvb2dsZV9mb250cycsXG4gICAgICAgICAgICAgICAgX2FqYXhfbm9uY2U6IGxpb25ib29zdF9hamF4X2RhdGEubm9uY2VcbiAgICAgICAgICAgIH0sXG5cdFx0XHRmdW5jdGlvbihyZXNwb25zZSkge1xuXHRcdFx0XHRpZiAoIHJlc3BvbnNlLnN1Y2Nlc3MgKSB7XG5cdFx0XHRcdFx0Ly8gSGlkZSB0aGUgYnV0dG9uIG9uIHN1Y2Nlc3MuXG5cdFx0XHRcdFx0JCgnI2xiLWFjdGlvbi1saW9uYm9vc3RfZW5hYmxlX2dvb2dsZV9mb250cycpLmhpZGUoKTtcblx0XHRcdFx0XHQkKCcubGItaGlkZS1vbi1jbGljaycpLmhpZGUoKTtcblx0XHRcdFx0XHQkKCcubGItc2hvdy1vbi1jbGljaycpLnNob3coKTtcbiAgICAgICAgICAgICAgICAgICAgJCgnI2xiLWFjdGlvbi1saW9uYm9vc3RfZW5hYmxlX2dvb2dsZV9mb250cycpLnJlbW92ZUNsYXNzKCdsYi1pc0xvYWRpbmcnKTtcbiAgICAgICAgICAgICAgICAgICAgJCgnI21pbmlmeV9nb29nbGVfZm9udHMnKS52YWwoMSk7XG5cdFx0XHRcdH1cblx0XHRcdH1cbiAgICAgICAgKTtcbiAgICB9KTtcblxuICAgIC8qKlxuICAgICAqIEhpZGVzIHRoZSBEYXNoYm9hcmQgc2lkZWJhciBjYXRlZ29yeSBob2xkaW5nIGEgZGlzbWlzc2VkIGJhbm5lciBvbmNlIGl0IGhhcyBubyB2aXNpYmxlIGNvbnRlbnQgbGVmdCxcbiAgICAgKiB0aGVuIGl0cyBzZWN0aW9uIChjYXJkIGFuZCByaWJib24pIG9uY2Ugbm8gY2F0ZWdvcnkgaXMgbGVmdCBpbiBpdCwgdGhlbiB0aGUgd2hvbGUgc2lkZWJhci5cbiAgICAgKlxuICAgICAqIEBwYXJhbSB7alF1ZXJ5fSAkYmFubmVyIERpc21pc3NlZCBiYW5uZXIuXG4gICAgICovXG4gICAgZnVuY3Rpb24gbGJIaWRlRW1wdGllZFNpZGViYXJDYXRlZ29yeSggJGJhbm5lciApIHtcbiAgICAgICAgdmFyICRjYXRlZ29yeSA9ICRiYW5uZXIuY2xvc2VzdCggJy5sYi1EYXNoYm9hcmQtc2lkZWJhci1jYXRlZ29yeScgKTtcbiAgICAgICAgdmFyICRzZWN0aW9uID0gJGJhbm5lci5jbG9zZXN0KCAnLmxiLURhc2hib2FyZC1zaWRlYmFyLXNlY3Rpb24nICk7XG4gICAgICAgIHZhciAkc2lkZWJhciA9ICRiYW5uZXIuY2xvc2VzdCggJ2FzaWRlLmxiLURhc2hib2FyZC1zaWRlYmFyJyApO1xuXG4gICAgICAgIC8vIFRoZSBiYW5uZXIgaXMgaGlkZGVuIHdpdGggYW4gYW5pbWF0aW9uOiB3YWl0IGZvciBpdCB0byBlbmQgYmVmb3JlIGNvdW50aW5nIHdoYXQgaXMgdmlzaWJsZS5cbiAgICAgICAgJGJhbm5lci5wcm9taXNlKCkuZG9uZSggZnVuY3Rpb24oKSB7XG4gICAgICAgICAgICBpZiAoICRjYXRlZ29yeS5sZW5ndGggJiYgISAkY2F0ZWdvcnkuZmluZCggJzp2aXNpYmxlJyApLm5vdCggJy5sYi1EYXNoYm9hcmQtc2lkZWJhci10aXRsZScgKS5sZW5ndGggKSB7XG4gICAgICAgICAgICAgICAgJGNhdGVnb3J5LmhpZGUoKTtcbiAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgaWYgKCAkc2VjdGlvbi5sZW5ndGggJiYgISAkc2VjdGlvbi5maW5kKCAnLmxiLURhc2hib2FyZC1zaWRlYmFyLWNhdGVnb3J5OnZpc2libGUnICkubGVuZ3RoICkge1xuICAgICAgICAgICAgICAgICRzZWN0aW9uLmhpZGUoKTtcbiAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgaWYgKCAkc2lkZWJhci5sZW5ndGggJiYgISAkc2lkZWJhci5maW5kKCAnLmxiLURhc2hib2FyZC1zaWRlYmFyLWNhdGVnb3J5OnZpc2libGUnICkubGVuZ3RoICkge1xuICAgICAgICAgICAgICAgICRzaWRlYmFyLmhpZGUoKTtcbiAgICAgICAgICAgIH1cbiAgICAgICAgfSApO1xuICAgIH1cblxuICAgIC8vIGpRdWVyeSBvbiBwdXJwb3NlOiByZXVzZXMgbGJIaWRlRW1wdGllZFNpZGViYXJDYXRlZ29yeSgpLlxuICAgICQoIGRvY3VtZW50ICkub24oICdjbGljaycsICcubGItYWRkb25DYXJkLWNsb3NlJywgZnVuY3Rpb24oIGUgKSB7XG4gICAgICAgIGUucHJldmVudERlZmF1bHQoKTtcblxuICAgICAgICB2YXIgJGNhcmQgPSAkKCB0aGlzICkuY2xvc2VzdCggJy5sYi1hZGRvbkNhcmQnICk7XG5cbiAgICAgICAgJC5wb3N0KFxuICAgICAgICAgICAgYWpheHVybCxcbiAgICAgICAgICAgIHtcbiAgICAgICAgICAgICAgICBhY3Rpb246ICdsaW9uYm9vc3RfZGlzbWlzc19hZGRvbl9jYXJkJyxcbiAgICAgICAgICAgICAgICBub25jZTogbGlvbmJvb3N0X2FqYXhfZGF0YS5ub25jZSxcbiAgICAgICAgICAgICAgICBjYXJkX2lkOiAkKCB0aGlzICkuZGF0YSggJ2NhcmQtaWQnIClcbiAgICAgICAgICAgIH0sXG4gICAgICAgICAgICBmdW5jdGlvbiggcmVzcG9uc2UgKSB7XG4gICAgICAgICAgICAgICAgaWYgKCByZXNwb25zZS5zdWNjZXNzICkge1xuICAgICAgICAgICAgICAgICAgICAkY2FyZC5oaWRlKCAnc2xvdycgKTtcbiAgICAgICAgICAgICAgICAgICAgbGJIaWRlRW1wdGllZFNpZGViYXJDYXRlZ29yeSggJGNhcmQgKTtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICB9XG4gICAgICAgICk7XG4gICAgfSApO1xuXG4gICAgLyoqXG4gICAgICogRW5hYmxlIG1vYmlsZSBjYWNoZSBvcHRpb24uXG4gICAgICovXG4gICAgJCgnI2xiX2VuYWJsZV9tb2JpbGVfY2FjaGUnKS5vbignY2xpY2snLCBmdW5jdGlvbihlKSB7XG4gICAgICAgIGUucHJldmVudERlZmF1bHQoKTtcblxuXHRcdCQoJyNsYl9lbmFibGVfbW9iaWxlX2NhY2hlJykuYWRkQ2xhc3MoJ2xiLWlzTG9hZGluZycpO1xuXG4gICAgICAgICQucG9zdChcbiAgICAgICAgICAgIGFqYXh1cmwsXG4gICAgICAgICAgICB7XG4gICAgICAgICAgICAgICAgYWN0aW9uOiAnbGlvbmJvb3N0X2VuYWJsZV9tb2JpbGVfY2FjaGUnLFxuICAgICAgICAgICAgICAgIF9hamF4X25vbmNlOiBsaW9uYm9vc3RfYWpheF9kYXRhLm5vbmNlXG4gICAgICAgICAgICB9LFxuXHRcdFx0ZnVuY3Rpb24ocmVzcG9uc2UpIHtcblx0XHRcdFx0aWYgKCByZXNwb25zZS5zdWNjZXNzICkge1xuXHRcdFx0XHRcdC8vIEhpZGUgTW9iaWxlIGNhY2hlIGVuYWJsZSBidXR0b24gb24gc3VjY2Vzcy5cblx0XHRcdFx0XHQkKCcjbGJfZW5hYmxlX21vYmlsZV9jYWNoZScpLmhpZGUoKTtcblx0XHRcdFx0XHQkKCcjbGJfbW9iaWxlX2NhY2hlX2RlZmF1bHQnKS5oaWRlKCk7XG5cdFx0XHRcdFx0JCgnI2xiX21vYmlsZV9jYWNoZV9yZXNwb25zZScpLnNob3coKTtcbiAgICAgICAgICAgICAgICAgICAgJCgnI2xiX2VuYWJsZV9tb2JpbGVfY2FjaGUnKS5yZW1vdmVDbGFzcygnbGItaXNMb2FkaW5nJyk7XG5cbiAgICAgICAgICAgICAgICAgICAgLy8gU2V0IHZhbHVlcyBvZiBtb2JpbGUgY2FjaGUgYW5kIHNlcGFyYXRlIGNhY2hlIGZpbGVzIGZvciBtb2JpbGVzIG9wdGlvbiB0byAxLlxuICAgICAgICAgICAgICAgICAgICAkKCcjY2FjaGVfbW9iaWxlJykudmFsKDEpO1xuICAgICAgICAgICAgICAgICAgICAkKCcjZG9fY2FjaGluZ19tb2JpbGVfZmlsZXMnKS52YWwoMSk7XG5cdFx0XHRcdH1cblx0XHRcdH1cbiAgICAgICAgKTtcbiAgICB9KTtcbn0pO1xuIiwiLy8gQWRkIHNjcmlwdHNcbmltcG9ydCAnLi4vZ2xvYmFsL3BhZ2VNYW5hZ2VyLmpzJztcbmltcG9ydCAnLi4vZ2xvYmFsL21haW4uanMnO1xuaW1wb3J0ICcuLi9nbG9iYWwvZmllbGRzLmpzJztcbmltcG9ydCAnLi4vZ2xvYmFsL2FqYXguanMnO1xuaW1wb3J0ICcuLi9nbG9iYWwvc2lkZWJhci5qcyciLCJcbnZhciAkID0galF1ZXJ5O1xuJChkb2N1bWVudCkucmVhZHkoZnVuY3Rpb24oKXtcblxuXG4gICAgLyoqKlxuICAgICogQ2hlY2sgcGFyZW50IC8gc2hvdyBjaGlsZHJlblxuICAgICoqKi9cblxuXHRmdW5jdGlvbiBsYlNob3dDaGlsZHJlbihhRWxlbSl7XG5cdFx0dmFyIHBhcmVudElkLCAkY2hpbGRyZW47XG5cblx0XHRhRWxlbSAgICAgPSAkKCBhRWxlbSApO1xuXHRcdHBhcmVudElkICA9IGFFbGVtLmF0dHIoJ2lkJyk7XG5cdFx0JGNoaWxkcmVuID0gJCgnW2RhdGEtcGFyZW50PVwiJyArIHBhcmVudElkICsgJ1wiXScpO1xuXG5cdFx0Ly8gVGVzdCBjaGVjayBmb3Igc3dpdGNoXG5cdFx0aWYoYUVsZW0uaXMoJzpjaGVja2VkJykpe1xuXHRcdFx0JGNoaWxkcmVuLmFkZENsYXNzKCdsYi1pc09wZW4nKTtcblxuXHRcdFx0JGNoaWxkcmVuLmVhY2goZnVuY3Rpb24oKSB7XG5cdFx0XHRcdGlmICggJCh0aGlzKS5maW5kKCdpbnB1dFt0eXBlPWNoZWNrYm94XScpLmlzKCc6Y2hlY2tlZCcpKSB7XG5cdFx0XHRcdFx0dmFyIGlkID0gJCh0aGlzKS5maW5kKCdpbnB1dFt0eXBlPWNoZWNrYm94XScpLmF0dHIoJ2lkJyk7XG5cblx0XHRcdFx0XHQkKCdbZGF0YS1wYXJlbnQ9XCInICsgaWQgKyAnXCJdJykuYWRkQ2xhc3MoJ2xiLWlzT3BlbicpO1xuXHRcdFx0XHR9XG5cdFx0XHR9KTtcblx0XHR9XG5cdFx0ZWxzZXtcblx0XHRcdCRjaGlsZHJlbi5yZW1vdmVDbGFzcygnbGItaXNPcGVuJyk7XG5cblx0XHRcdCRjaGlsZHJlbi5lYWNoKGZ1bmN0aW9uKCkge1xuXHRcdFx0XHR2YXIgaWQgPSAkKHRoaXMpLmZpbmQoJ2lucHV0W3R5cGU9Y2hlY2tib3hdJykuYXR0cignaWQnKTtcblxuXHRcdFx0XHQkKCdbZGF0YS1wYXJlbnQ9XCInICsgaWQgKyAnXCJdJykucmVtb3ZlQ2xhc3MoJ2xiLWlzT3BlbicpO1xuXHRcdFx0fSk7XG5cdFx0fVxuXHR9XG5cbiAgICAvKipcbiAgICAgKiBUZWxsIGlmIHRoZSBnaXZlbiBjaGlsZCBmaWVsZCBoYXMgYW4gYWN0aXZlIHBhcmVudCBmaWVsZC5cbiAgICAgKlxuICAgICAqIEBwYXJhbSAgb2JqZWN0ICRmaWVsZCBBIGpRdWVyeSBvYmplY3Qgb2YgYSBcIi5sYi1maWVsZFwiIGZpZWxkLlxuICAgICAqIEByZXR1cm4gYm9vbHxudWxsXG4gICAgICovXG4gICAgZnVuY3Rpb24gbGJJc1BhcmVudEFjdGl2ZSggJGZpZWxkICkge1xuICAgICAgICB2YXIgJHBhcmVudDtcblxuICAgICAgICBpZiAoICEgJGZpZWxkLmxlbmd0aCApIHtcbiAgICAgICAgICAgIC8vIMKvXFxfKOODhClfL8KvXG4gICAgICAgICAgICByZXR1cm4gbnVsbDtcbiAgICAgICAgfVxuXG4gICAgICAgICRwYXJlbnQgPSAkZmllbGQuZGF0YSggJ3BhcmVudCcgKTtcblxuICAgICAgICBpZiAoIHR5cGVvZiAkcGFyZW50ICE9PSAnc3RyaW5nJyApIHtcbiAgICAgICAgICAgIC8vIFRoaXMgZmllbGQgaGFzIG5vIHBhcmVudCBmaWVsZDogdGhlbiB3ZSBjYW4gZGlzcGxheSBpdC5cbiAgICAgICAgICAgIHJldHVybiB0cnVlO1xuICAgICAgICB9XG5cbiAgICAgICAgJHBhcmVudCA9ICRwYXJlbnQucmVwbGFjZSggL15cXHMrfFxccyskL2csICcnICk7XG5cbiAgICAgICAgaWYgKCAnJyA9PT0gJHBhcmVudCApIHtcbiAgICAgICAgICAgIC8vIFRoaXMgZmllbGQgaGFzIG5vIHBhcmVudCBmaWVsZDogdGhlbiB3ZSBjYW4gZGlzcGxheSBpdC5cbiAgICAgICAgICAgIHJldHVybiB0cnVlO1xuICAgICAgICB9XG5cbiAgICAgICAgJHBhcmVudCA9ICQoICcjJyArICRwYXJlbnQgKTtcblxuICAgICAgICBpZiAoICEgJHBhcmVudC5sZW5ndGggKSB7XG4gICAgICAgICAgICAvLyBUaGlzIGZpZWxkJ3MgcGFyZW50IGlzIG1pc3Npbmc6IGxldCdzIGNvbnNpZGVyIGl0J3Mgbm90IGFjdGl2ZSB0aGVuLlxuICAgICAgICAgICAgcmV0dXJuIGZhbHNlO1xuICAgICAgICB9XG5cbiAgICAgICAgaWYgKCAhICRwYXJlbnQuaXMoICc6Y2hlY2tlZCcgKSAmJiAkcGFyZW50LmlzKCdpbnB1dCcpKSB7XG4gICAgICAgICAgICAvLyBUaGlzIGZpZWxkJ3MgcGFyZW50IGlzIGNoZWNrYm94IGFuZCBub3QgY2hlY2tlZDogZG9uJ3QgZGlzcGxheSB0aGUgZmllbGQgdGhlbi5cbiAgICAgICAgICAgIHJldHVybiBmYWxzZTtcbiAgICAgICAgfVxuXG5cdFx0aWYgKCAhJHBhcmVudC5oYXNDbGFzcygncmFkaW8tYWN0aXZlJykgJiYgJHBhcmVudC5pcygnYnV0dG9uJykpIHtcblx0XHRcdC8vIFRoaXMgZmllbGQncyBwYXJlbnQgYnV0dG9uIGFuZCBpcyBub3QgYWN0aXZlOiBkb24ndCBkaXNwbGF5IHRoZSBmaWVsZCB0aGVuLlxuXHRcdFx0cmV0dXJuIGZhbHNlO1xuXHRcdH1cbiAgICAgICAgLy8gR28gcmVjdXJzaXZlIHRvIHRoZSBsYXN0IHBhcmVudC5cbiAgICAgICAgcmV0dXJuIGxiSXNQYXJlbnRBY3RpdmUoICRwYXJlbnQuY2xvc2VzdCggJy5sYi1maWVsZCcgKSApO1xuICAgIH1cblxuXHQvKipcblx0ICogTWFza3Mgc2Vuc2l0aXZlIGluZm9ybWF0aW9uIGluIGFuIGlucHV0IGZpZWxkIGJ5IHJlcGxhY2luZyBhbGwgYnV0IHRoZSBsYXN0IDQgY2hhcmFjdGVycyB3aXRoIGFzdGVyaXNrcy5cblx0ICpcblx0ICogQHBhcmFtIHtzdHJpbmd9IGlkX3NlbGVjdG9yIC0gVGhlIElEIG9mIHRoZSBpbnB1dCBmaWVsZCB0byBiZSBtYXNrZWQuXG5cdCAqIEByZXR1cm5zIHt2b2lkfSAtIE1vZGlmaWVzIHRoZSBpbnB1dCBmaWVsZCB2YWx1ZSBpbi1wbGFjZS5cblx0ICpcblx0ICogQGV4YW1wbGVcblx0ICogLy8gSFRNTDogPGlucHV0IHR5cGU9XCJ0ZXh0XCIgaWQ9XCJjcmVkaXRDYXJkSW5wdXRcIiB2YWx1ZT1cIjEyMzQ1Njc4OTAxMjM0NTZcIj5cblx0ICogbWFza0ZpZWxkKCdjcmVkaXRDYXJkSW5wdXQnKTtcblx0ICogLy8gUmVzdWx0OiBVcGRhdGVzIHRoZSBpbnB1dCBmaWVsZCB2YWx1ZSB0byAnKioqKioqKioqKioqMzQ1NicuXG5cdCAqL1xuXHRmdW5jdGlvbiBtYXNrRmllbGQocHJveHlfc2VsZWN0b3IsIGNvbmNyZXRlX3NlbGVjdG9yKSB7XG5cdFx0dmFyIGNvbmNyZXRlID0ge1xuXHRcdFx0J3ZhbCc6IGNvbmNyZXRlX3NlbGVjdG9yLnZhbCgpLFxuXHRcdFx0J2xlbmd0aCc6IGNvbmNyZXRlX3NlbGVjdG9yLnZhbCgpLmxlbmd0aFxuXHRcdH1cblxuXHRcdGlmIChjb25jcmV0ZS5sZW5ndGggPiA0KSB7XG5cblx0XHRcdHZhciBoaWRkZW5QYXJ0ID0gJ1xcdTIwMjInLnJlcGVhdChNYXRoLm1heCgwLCBjb25jcmV0ZS5sZW5ndGggLSA0KSk7XG5cdFx0XHR2YXIgdmlzaWJsZVBhcnQgPSBjb25jcmV0ZS52YWwuc2xpY2UoLTQpO1xuXG5cdFx0XHQvLyBDb21iaW5lIHRoZSBoaWRkZW4gYW5kIHZpc2libGUgcGFydHNcblx0XHRcdHZhciBtYXNrZWRWYWx1ZSA9IGhpZGRlblBhcnQgKyB2aXNpYmxlUGFydDtcblxuXHRcdFx0cHJveHlfc2VsZWN0b3IudmFsKG1hc2tlZFZhbHVlKTtcblx0XHR9XG5cdFx0Ly8gRW5zdXJlIGV2ZW50cyBhcmUgbm90IGFkZGVkIG1vcmUgdGhhbiBvbmNlXG5cdFx0aWYgKCFwcm94eV9zZWxlY3Rvci5kYXRhKCdldmVudHNBdHRhY2hlZCcpKSB7XG5cdFx0XHRwcm94eV9zZWxlY3Rvci5vbignaW5wdXQnLCBoYW5kbGVJbnB1dCk7XG5cdFx0XHRwcm94eV9zZWxlY3Rvci5vbignZm9jdXMnLCBoYW5kbGVGb2N1cyk7XG5cdFx0XHRwcm94eV9zZWxlY3Rvci5kYXRhKCdldmVudHNBdHRhY2hlZCcsIHRydWUpO1xuXHRcdH1cblxuXHRcdC8qKlxuXHRcdCAqIEhhbmRsZSB0aGUgaW5wdXQgZXZlbnRcblx0XHQgKi9cblx0XHRmdW5jdGlvbiBoYW5kbGVJbnB1dCgpIHtcblx0XHRcdHZhciBwcm94eVZhbHVlID0gcHJveHlfc2VsZWN0b3IudmFsKCk7XG5cdFx0XHRpZiAocHJveHlWYWx1ZS5pbmRleE9mKCdcXHUyMDIyJykgPT09IC0xKSB7XG5cdFx0XHRcdGNvbmNyZXRlX3NlbGVjdG9yLnZhbChwcm94eVZhbHVlKTtcblx0XHRcdH1cblx0XHR9XG5cblx0XHQvKipcblx0XHQgKiBIYW5kbGUgdGhlIGZvY3VzIGV2ZW50XG5cdFx0ICovXG5cdFx0ZnVuY3Rpb24gaGFuZGxlRm9jdXMoKSB7XG5cdFx0XHR2YXIgY29uY3JldGVfdmFsdWUgPSBjb25jcmV0ZV9zZWxlY3Rvci52YWwoKTtcblx0XHRcdHByb3h5X3NlbGVjdG9yLnZhbChjb25jcmV0ZV92YWx1ZSk7XG5cdFx0fVxuXG5cdH1cblxuXHRcdC8vIFVwZGF0ZSB0aGUgY29uY3JldGUgZmllbGQgd2hlbiB0aGUgcHJveHkgaXMgdXBkYXRlZC5cblxuXG5cdG1hc2tGaWVsZCgkKCcjY2xvdWRmbGFyZV9hcGlfa2V5X21hc2snKSwgJCgnI2Nsb3VkZmxhcmVfYXBpX2tleScpKTtcblx0bWFza0ZpZWxkKCQoJyNjbG91ZGZsYXJlX3pvbmVfaWRfbWFzaycpLCAkKCcjY2xvdWRmbGFyZV96b25lX2lkJykpO1xuXG5cdC8vIERpc3BsYXkvSGlkZSBjaGlsZHJlbiBmaWVsZHMgb24gY2hlY2tib3ggY2hhbmdlLlxuICAgICQoICcubGItaXNQYXJlbnQgaW5wdXRbdHlwZT1jaGVja2JveF0nICkub24oJ2NoYW5nZScsIGZ1bmN0aW9uKCkge1xuICAgICAgICBsYlNob3dDaGlsZHJlbigkKHRoaXMpKTtcbiAgICB9KTtcblxuICAgIC8vIE9uIHBhZ2UgbG9hZCwgZGlzcGxheSB0aGUgYWN0aXZlIGZpZWxkcy5cbiAgICAkKCAnLmxiLWZpZWxkLS1jaGlsZHJlbicgKS5lYWNoKCBmdW5jdGlvbigpIHtcbiAgICAgICAgdmFyICRmaWVsZCA9ICQoIHRoaXMgKTtcblxuICAgICAgICBpZiAoIGxiSXNQYXJlbnRBY3RpdmUoICRmaWVsZCApICkge1xuICAgICAgICAgICAgJGZpZWxkLmFkZENsYXNzKCAnbGItaXNPcGVuJyApO1xuICAgICAgICB9XG4gICAgfSApO1xuXG5cblxuXG4gICAgLyoqKlxuICAgICogV2FybmluZyBmaWVsZHNcbiAgICAqKiovXG5cbiAgICB2YXIgJHdhcm5pbmdQYXJlbnQgPSAkKCcubGItZmllbGQtLXBhcmVudCcpO1xuICAgIHZhciAkd2FybmluZ1BhcmVudElucHV0ID0gJCgnLmxiLWZpZWxkLS1wYXJlbnQgaW5wdXRbdHlwZT1jaGVja2JveF0nKTtcblxuICAgIC8vIElmIGFscmVhZHkgY2hlY2tlZFxuICAgICR3YXJuaW5nUGFyZW50SW5wdXQuZWFjaChmdW5jdGlvbigpe1xuICAgICAgICBsYlNob3dDaGlsZHJlbigkKHRoaXMpKTtcbiAgICB9KTtcblxuICAgICR3YXJuaW5nUGFyZW50Lm9uKCdjaGFuZ2UnLCBmdW5jdGlvbigpIHtcbiAgICAgICAgbGJTaG93V2FybmluZygkKHRoaXMpKTtcbiAgICB9KTtcblxuICAgIGZ1bmN0aW9uIGxiU2hvd1dhcm5pbmcoYUVsZW0pe1xuICAgICAgICB2YXIgJHdhcm5pbmdGaWVsZCA9IGFFbGVtLm5leHQoJy5sYi1maWVsZFdhcm5pbmcnKSxcbiAgICAgICAgICAgICR0aGlzQ2hlY2tib3ggPSBhRWxlbS5maW5kKCdpbnB1dFt0eXBlPWNoZWNrYm94XScpLFxuICAgICAgICAgICAgJG5leHRXYXJuaW5nID0gYUVsZW0ucGFyZW50KCkubmV4dCgnLmxiLXdhcm5pbmdDb250YWluZXInKSxcbiAgICAgICAgICAgICRuZXh0RmllbGRzID0gJG5leHRXYXJuaW5nLmZpbmQoJy5sYi1maWVsZCcpLFxuICAgICAgICAgICAgcGFyZW50SWQgPSBhRWxlbS5maW5kKCdpbnB1dFt0eXBlPWNoZWNrYm94XScpLmF0dHIoJ2lkJyksXG4gICAgICAgICAgICAkY2hpbGRyZW4gPSAkKCdbZGF0YS1wYXJlbnQ9XCInICsgcGFyZW50SWQgKyAnXCJdJylcbiAgICAgICAgO1xuXG4gICAgICAgIC8vIENoZWNrIHdhcm5pbmcgcGFyZW50XG4gICAgICAgIGlmKCR0aGlzQ2hlY2tib3guaXMoJzpjaGVja2VkJykpe1xuICAgICAgICAgICAgJHdhcm5pbmdGaWVsZC5hZGRDbGFzcygnbGItaXNPcGVuJyk7XG4gICAgICAgICAgICAkdGhpc0NoZWNrYm94LnByb3AoJ2NoZWNrZWQnLCBmYWxzZSk7XG4gICAgICAgICAgICBhRWxlbS50cmlnZ2VyKCdjaGFuZ2UnKTtcblxuXG4gICAgICAgICAgICB2YXIgJHdhcm5pbmdCdXR0b24gPSAkd2FybmluZ0ZpZWxkLmZpbmQoJy5sYi1idXR0b24nKTtcblxuICAgICAgICAgICAgLy8gVmFsaWRhdGUgdGhlIHdhcm5pbmdcbiAgICAgICAgICAgICR3YXJuaW5nQnV0dG9uLm9uKCdjbGljaycsIGZ1bmN0aW9uKCl7XG4gICAgICAgICAgICAgICAgJHRoaXNDaGVja2JveC5wcm9wKCdjaGVja2VkJywgdHJ1ZSk7XG4gICAgICAgICAgICAgICAgJHdhcm5pbmdGaWVsZC5yZW1vdmVDbGFzcygnbGItaXNPcGVuJyk7XG4gICAgICAgICAgICAgICAgJGNoaWxkcmVuLmFkZENsYXNzKCdsYi1pc09wZW4nKTtcblxuICAgICAgICAgICAgICAgIC8vIElmIG5leHQgZWxlbSA9IGRpc2FibGVkXG4gICAgICAgICAgICAgICAgaWYoJG5leHRXYXJuaW5nLmxlbmd0aCA+IDApe1xuICAgICAgICAgICAgICAgICAgICAkbmV4dEZpZWxkcy5yZW1vdmVDbGFzcygnbGItaXNEaXNhYmxlZCcpO1xuICAgICAgICAgICAgICAgICAgICAkbmV4dEZpZWxkcy5maW5kKCdpbnB1dCcpLnByb3AoJ2Rpc2FibGVkJywgZmFsc2UpO1xuICAgICAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgICAgIHJldHVybiBmYWxzZTtcbiAgICAgICAgICAgIH0pO1xuICAgICAgICB9XG4gICAgICAgIGVsc2V7XG4gICAgICAgICAgICAkbmV4dEZpZWxkcy5hZGRDbGFzcygnbGItaXNEaXNhYmxlZCcpO1xuICAgICAgICAgICAgJG5leHRGaWVsZHMuZmluZCgnaW5wdXQnKS5wcm9wKCdkaXNhYmxlZCcsIHRydWUpO1xuICAgICAgICAgICAgJG5leHRGaWVsZHMuZmluZCgnaW5wdXRbdHlwZT1jaGVja2JveF0nKS5wcm9wKCdjaGVja2VkJywgZmFsc2UpO1xuICAgICAgICAgICAgJGNoaWxkcmVuLnJlbW92ZUNsYXNzKCdsYi1pc09wZW4nKTtcbiAgICAgICAgfVxuICAgIH1cblxuICAgIC8qKlxuICAgICAqIENOQU1FUyBhZGQvcmVtb3ZlIGxpbmVzXG4gICAgICovXG4gICAgJChkb2N1bWVudCkub24oJ2NsaWNrJywgJy5sYi1tdWx0aXBsZS1jbG9zZScsIGZ1bmN0aW9uKGUpIHtcblx0XHRlLnByZXZlbnREZWZhdWx0KCk7XG5cdFx0JCh0aGlzKS5wYXJlbnQoKS5yZW1vdmUoKTtcblx0fSApO1xuXG5cdCQoJy5sYi1idXR0b24tLWFkZE11bHRpJykub24oJ2NsaWNrJywgZnVuY3Rpb24oZSkge1xuXHRcdGUucHJldmVudERlZmF1bHQoKTtcbiAgICAgICAgJCgkKCcjbGItY25hbWUtbW9kZWwnKS5odG1sKCkpLmFwcGVuZFRvKCcjbGItY25hbWVzLWxpc3QnKTtcbiAgICB9KTtcblxuXHQvKioqXG5cdCAqIExiIFJhZGlvIGJ1dHRvblxuXHQgKioqL1xuXHR2YXIgZGlzYWJsZV9yYWRpb193YXJuaW5nID0gZmFsc2U7XG5cblx0JChkb2N1bWVudCkub24oJ2NsaWNrJywgJy5sYi1yYWRpby1idXR0b25zLWNvbnRhaW5lciBidXR0b24nLCBmdW5jdGlvbihlKSB7XG5cdFx0ZS5wcmV2ZW50RGVmYXVsdCgpO1xuXHRcdGlmKCQodGhpcykuaGFzQ2xhc3MoJ3JhZGlvLWFjdGl2ZScpKXtcblx0XHRcdHJldHVybiBmYWxzZTtcblx0XHR9XG5cdFx0dmFyICRwYXJlbnQgPSAkKHRoaXMpLnBhcmVudHMoJy5sYi1yYWRpby1idXR0b25zJyk7XG5cdFx0JHBhcmVudC5maW5kKCcubGItcmFkaW8tYnV0dG9ucy1jb250YWluZXIgYnV0dG9uJykucmVtb3ZlQ2xhc3MoJ3JhZGlvLWFjdGl2ZScpO1xuXHRcdCRwYXJlbnQuZmluZCgnLmxiLWV4dHJhLWZpZWxkcy1jb250YWluZXInKS5yZW1vdmVDbGFzcygnbGItaXNPcGVuJyk7XG5cdFx0JHBhcmVudC5maW5kKCcubGItZmllbGRXYXJuaW5nJykucmVtb3ZlQ2xhc3MoJ2xiLWlzT3BlbicpO1xuXHRcdCQodGhpcykuYWRkQ2xhc3MoJ3JhZGlvLWFjdGl2ZScpO1xuXHRcdGxiU2hvd1JhZGlvV2FybmluZygkKHRoaXMpKTtcblxuXHR9ICk7XG5cblxuXHRmdW5jdGlvbiBsYlNob3dSYWRpb1dhcm5pbmcoJGVsbSl7XG5cdFx0ZGlzYWJsZV9yYWRpb193YXJuaW5nID0gZmFsc2U7XG5cdFx0JGVsbS50cmlnZ2VyKCBcImJlZm9yZV9zaG93X3JhZGlvX3dhcm5pbmdcIiwgWyAkZWxtIF0gKTtcblx0XHRpZiAoISRlbG0uaGFzQ2xhc3MoJ2hhcy13YXJuaW5nJykgfHwgZGlzYWJsZV9yYWRpb193YXJuaW5nKSB7XG5cdFx0XHRsYlNob3dSYWRpb0J1dHRvbkNoaWxkcmVuKCRlbG0pO1xuXHRcdFx0JGVsbS50cmlnZ2VyKCBcInJhZGlvX2J1dHRvbl9zZWxlY3RlZFwiLCBbICRlbG0gXSApO1xuXHRcdFx0cmV0dXJuIGZhbHNlO1xuXHRcdH1cblx0XHR2YXIgJHdhcm5pbmdGaWVsZCA9ICQoJ1tkYXRhLXBhcmVudD1cIicgKyAkZWxtLmF0dHIoJ2lkJykgKyAnXCJdLmxiLWZpZWxkV2FybmluZycpO1xuXHRcdCR3YXJuaW5nRmllbGQuYWRkQ2xhc3MoJ2xiLWlzT3BlbicpO1xuXHRcdHZhciAkd2FybmluZ0J1dHRvbiA9ICR3YXJuaW5nRmllbGQuZmluZCgnLmxiLWJ1dHRvbicpO1xuXG5cdFx0Ly8gVmFsaWRhdGUgdGhlIHdhcm5pbmdcblx0XHQkd2FybmluZ0J1dHRvbi5vbignY2xpY2snLCBmdW5jdGlvbigpe1xuXHRcdFx0JHdhcm5pbmdGaWVsZC5yZW1vdmVDbGFzcygnbGItaXNPcGVuJyk7XG5cdFx0XHRsYlNob3dSYWRpb0J1dHRvbkNoaWxkcmVuKCRlbG0pO1xuXHRcdFx0JGVsbS50cmlnZ2VyKCBcInJhZGlvX2J1dHRvbl9zZWxlY3RlZFwiLCBbICRlbG0gXSApO1xuXHRcdFx0cmV0dXJuIGZhbHNlO1xuXHRcdH0pO1xuXHR9XG5cblx0ZnVuY3Rpb24gbGJTaG93UmFkaW9CdXR0b25DaGlsZHJlbigkZWxtKSB7XG5cdFx0dmFyICRwYXJlbnQgPSAkZWxtLnBhcmVudHMoJy5sYi1yYWRpby1idXR0b25zJyk7XG5cdFx0dmFyICRjaGlsZHJlbiA9ICQoJy5sYi1leHRyYS1maWVsZHMtY29udGFpbmVyW2RhdGEtcGFyZW50PVwiJyArICRlbG0uYXR0cignaWQnKSArICdcIl0nKTtcblx0XHQkY2hpbGRyZW4uYWRkQ2xhc3MoJ2xiLWlzT3BlbicpO1xuXHR9XG5cblx0JCggXCIubGItbXVsdGlwbGUtc2VsZWN0IC5sYi1saXN0LWhlYWRlclwiICkuY2xpY2soZnVuY3Rpb24gKGUpIHtcblx0XHQkKGUudGFyZ2V0KS5jbG9zZXN0KCcubGItbXVsdGlwbGUtc2VsZWN0IC5sYi1saXN0JykudG9nZ2xlQ2xhc3MoJ29wZW4nKTtcblx0fSk7XG5cblx0JCgnLmxiLW11bHRpcGxlLXNlbGVjdCAubGItY2hlY2tib3gnKS5jbGljayhmdW5jdGlvbiAoZSkge1xuXHRcdGNvbnN0IGNoZWNrYm94ID0gJCh0aGlzKS5maW5kKCdpbnB1dCcpO1xuXHRcdGNvbnN0IGlzX2NoZWNrZWQgPSBjaGVja2JveC5hdHRyKCdjaGVja2VkJykgIT09IHVuZGVmaW5lZDtcblx0XHRjaGVja2JveC5hdHRyKCdjaGVja2VkJywgaXNfY2hlY2tlZCA/IG51bGwgOiAnY2hlY2tlZCcgKTtcblx0XHRjb25zdCBzdWJfY2hlY2tib3hlcyA9ICQoY2hlY2tib3gpLmNsb3Nlc3QoJy5sYi1saXN0JykuZmluZCgnLmxiLWxpc3QtYm9keSBpbnB1dFt0eXBlPVwiY2hlY2tib3hcIl0nKTtcblx0XHRpZihjaGVja2JveC5oYXNDbGFzcygnbGItbWFpbi1jaGVja2JveCcpKSB7XG5cdFx0XHQkLm1hcChzdWJfY2hlY2tib3hlcywgY2hlY2tib3ggPT4ge1xuXHRcdFx0XHQkKGNoZWNrYm94KS5hdHRyKCdjaGVja2VkJywgaXNfY2hlY2tlZCA/IG51bGwgOiAnY2hlY2tlZCcgKTtcblx0XHRcdH0pO1xuXHRcdFx0cmV0dXJuO1xuXHRcdH1cblx0XHRjb25zdCBtYWluX2NoZWNrYm94ID0gJChjaGVja2JveCkuY2xvc2VzdCgnLmxiLWxpc3QnKS5maW5kKCcubGItbWFpbi1jaGVja2JveCcpO1xuXG5cdFx0Y29uc3Qgc3ViX2NoZWNrZWQgPSAgJC5tYXAoc3ViX2NoZWNrYm94ZXMsIGNoZWNrYm94ID0+IHtcblx0XHRcdGlmKCQoY2hlY2tib3gpLmF0dHIoJ2NoZWNrZWQnKSA9PT0gdW5kZWZpbmVkKSB7XG5cdFx0XHRcdHJldHVybiA7XG5cdFx0XHR9XG5cdFx0XHRyZXR1cm4gY2hlY2tib3g7XG5cdFx0fSk7XG5cdFx0bWFpbl9jaGVja2JveC5hdHRyKCdjaGVja2VkJywgc3ViX2NoZWNrZWQubGVuZ3RoID09PSBzdWJfY2hlY2tib3hlcy5sZW5ndGggPyAnY2hlY2tlZCcgOiBudWxsICk7XG5cdH0pO1xuXG5cdGlmICggJCggJy5sYi1tYWluLWNoZWNrYm94JyApLmxlbmd0aCA+IDAgKSB7XG5cdFx0JCgnLmxiLW1haW4tY2hlY2tib3gnKS5lYWNoKChjaGVja2JveF9rZXksIGNoZWNrYm94KSA9PiB7XG5cdFx0XHRsZXQgcGFyZW50X2xpc3QgPSAkKGNoZWNrYm94KS5wYXJlbnRzKCcubGItbGlzdCcpO1xuXHRcdFx0bGV0IG5vdF9jaGVja2VkID0gcGFyZW50X2xpc3QuZmluZCggJy5sYi1saXN0LWJvZHkgaW5wdXRbdHlwZT1jaGVja2JveF06bm90KDpjaGVja2VkKScgKS5sZW5ndGg7XG5cdFx0XHQkKGNoZWNrYm94KS5hdHRyKCdjaGVja2VkJywgbm90X2NoZWNrZWQgPD0gMCA/ICdjaGVja2VkJyA6IG51bGwgKTtcblx0XHR9KTtcblx0fVxuXG5cdGxldCBjaGVja0JveENvdW50ZXIgPSB7XG5cdFx0Y2hlY2tlZDoge30sXG5cdFx0dG90YWw6IHt9XG5cdH07XG5cdCQoJy5sYi1maWVsZC0tY2F0ZWdvcml6ZWRtdWx0aXNlbGVjdCAubGItbGlzdCcpLmVhY2goZnVuY3Rpb24gKCkge1xuXHRcdC8vIEdldCB0aGUgSUQgb2YgdGhlIGN1cnJlbnQgZWxlbWVudFxuXHRcdGxldCBpZCA9ICQodGhpcykuYXR0cignaWQnKTtcblx0XHRpZiAoaWQpIHtcblx0XHRcdGNoZWNrQm94Q291bnRlci5jaGVja2VkW2lkXSA9ICQoYCMke2lkfSBpbnB1dFt0eXBlPSdjaGVja2JveCddOmNoZWNrZWRgKS5sZW5ndGg7XG5cdFx0XHRjaGVja0JveENvdW50ZXIudG90YWxbaWRdID0gJChgIyR7aWR9IGlucHV0W3R5cGU9J2NoZWNrYm94J106bm90KC5sYi1tYWluLWNoZWNrYm94KWApLmxlbmd0aDtcblx0XHRcdC8vIFVwZGF0ZSB0aGUgY291bnRlciB0ZXh0XG5cdFx0XHQkKGAjJHtpZH0gLmxiLWJhZGdlLWNvdW50ZXIgc3BhbmApLnRleHQoY2hlY2tCb3hDb3VudGVyLmNoZWNrZWRbaWRdKTtcblx0XHRcdC8vIFNob3cgb3IgaGlkZSB0aGUgY291bnRlciBiYWRnZSBiYXNlZCBvbiB0aGUgY291bnRcblx0XHRcdCQoYCMke2lkfSAubGItYmFkZ2UtY291bnRlcmApLnRvZ2dsZShjaGVja0JveENvdW50ZXIuY2hlY2tlZFtpZF0gPiAwKTtcblxuXHRcdFx0Ly8gQ2hlY2sgdGhlIHNlbGVjdCBhbGwgb3B0aW9uIGlmIGFsbCBleGNsdXNpb25zIGFyZSBjaGVja2VkIGluIGEgc2VjdGlvbi5cblx0XHRcdGlmIChjaGVja0JveENvdW50ZXIuY2hlY2tlZFtpZF0gPT09IGNoZWNrQm94Q291bnRlci50b3RhbFtpZF0pIHtcblx0XHRcdFx0JChgIyR7aWR9IC5sYi1tYWluLWNoZWNrYm94YCkuYXR0cignY2hlY2tlZCcsIHRydWUpO1xuXHRcdFx0fVxuXHRcdH1cblx0fSk7XG5cblx0LyoqXG5cdCAqIERlbGF5IEpTIEV4ZWN1dGlvbiBTYWZlIE1vZGUgRmllbGRcblx0ICovXG5cdHZhciAkZGplX3NhZmVfbW9kZV9jaGVja2JveCA9ICQoJyNkZWxheV9qc19leGVjdXRpb25fc2FmZV9tb2RlJyk7XG5cdCQoJyNkZWxheV9qcycpLm9uKCdjaGFuZ2UnLCBmdW5jdGlvbiAoKSB7XG5cdFx0aWYgKCQodGhpcykuaXMoJzpub3QoOmNoZWNrZWQpJykgJiYgJGRqZV9zYWZlX21vZGVfY2hlY2tib3guaXMoJzpjaGVja2VkJykpIHtcblx0XHRcdCRkamVfc2FmZV9tb2RlX2NoZWNrYm94LnRyaWdnZXIoJ2NsaWNrJyk7XG5cdFx0fVxuXHR9KTtcblxuXHQkKGRvY3VtZW50KS5vbiggJ2NsaWNrJywgJy5sYi1jb25maXJtLWRlbGV0ZScsIGZ1bmN0aW9uIChlKSB7XG5cdFx0cmV0dXJuIGNvbmZpcm0oICQodGhpcykuZGF0YSgnbGJfY29uZmlybV9tc2cnKSApO1xuXHR9ICk7XG5cbn0pO1xuIiwidmFyICQgPSBqUXVlcnk7XG4kKGRvY3VtZW50KS5yZWFkeShmdW5jdGlvbigpe1xuXG5cblx0LyoqKlxuXHQqIERhc2hib2FyZCBub3RpY2Vcblx0KioqL1xuXG5cdHZhciAkbm90aWNlID0gJCgnLmxiLW5vdGljZScpO1xuXHR2YXIgJG5vdGljZUNsb3NlID0gJCgnI2xiLWNvbmdyYXR1bGF0aW9ucy1ub3RpY2UnKTtcblxuXHQkbm90aWNlQ2xvc2Uub24oJ2NsaWNrJywgZnVuY3Rpb24oKSB7XG5cdFx0bGJDbG9zZURhc2hib2FyZE5vdGljZSgpO1xuXHRcdHJldHVybiBmYWxzZTtcblx0fSk7XG5cblx0ZnVuY3Rpb24gbGJDbG9zZURhc2hib2FyZE5vdGljZSgpe1xuXHRcdCRub3RpY2UuYWRkQ2xhc3MoICdsYi1pc0Nsb3NpbmcnICkuZmFkZU91dCggMzAwICk7XG5cdH1cblxuXHQvKioqXG5cdCogSGlkZSAvIHNob3cgTGlvbkJvb3N0IGFkZG9uIHRhYnMuXG5cdCoqKi9cblxuXHQkKCAnLmxiLXRvZ2dsZS1idXR0b24nICkuZWFjaCggZnVuY3Rpb24oKSB7XG5cdFx0dmFyICRidXR0b24gICA9ICQoIHRoaXMgKTtcblx0XHR2YXIgJGNoZWNrYm94ID0gJGJ1dHRvbi5jbG9zZXN0KCAnLmxiLWZpZWxkc0NvbnRhaW5lci1maWVsZHNldCcgKS5maW5kKCAnLmxiLXJhZGlvIDpjaGVja2JveCcgKTtcblx0XHR2YXIgJG1lbnVJdGVtID0gJCggJ1tocmVmPVwiJyArICRidXR0b24uYXR0ciggJ2hyZWYnICkgKyAnXCJdLmxiLW1lbnVJdGVtJyApO1xuXG5cdFx0JGNoZWNrYm94Lm9uKCdjaGFuZ2UnLCBmdW5jdGlvbigpIHtcblx0XHRcdGlmICggJGNoZWNrYm94LmlzKCAnOmNoZWNrZWQnICkgKSB7XG5cdFx0XHRcdCRtZW51SXRlbS5jc3MoICdkaXNwbGF5JywgJ2Jsb2NrJyApO1xuXHRcdFx0XHQkYnV0dG9uLmNzcyggJ2Rpc3BsYXknLCAnaW5saW5lLWJsb2NrJyApO1xuXHRcdFx0fSBlbHNle1xuXHRcdFx0XHQkbWVudUl0ZW0uY3NzKCAnZGlzcGxheScsICdub25lJyApO1xuXHRcdFx0XHQkYnV0dG9uLmNzcyggJ2Rpc3BsYXknLCAnbm9uZScgKTtcblx0XHRcdH1cblx0XHR9ICkudHJpZ2dlciggJ2NoYW5nZScgKTtcblx0fSApO1xufSk7XG4iLCJkb2N1bWVudC5hZGRFdmVudExpc3RlbmVyKCAnRE9NQ29udGVudExvYWRlZCcsIGZ1bmN0aW9uICgpIHtcblxuICAgIHZhciAkcGFnZU1hbmFnZXIgPSBkb2N1bWVudC5xdWVyeVNlbGVjdG9yKFwiLmxiLUNvbnRlbnRcIik7XG4gICAgaWYoJHBhZ2VNYW5hZ2VyKXtcbiAgICAgICAgbmV3IFBhZ2VNYW5hZ2VyKCRwYWdlTWFuYWdlcik7XG4gICAgfVxuXG59KTtcblxuXG4vKi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKlxcXG5cdFx0Q0xBU1MgUEFHRU1BTkFHRVJcblxcKi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cbi8qKlxuICogTWFuYWdlcyB0aGUgZGlzcGxheSBvZiBwYWdlcyAvIHNlY3Rpb24gZm9yIExpb25Cb29zdCBwbHVnaW5cbiAqXG4gKiBQdWJsaWMgbWV0aG9kIDpcbiAgICAgZGV0ZWN0SUQgLSBEZXRlY3QgSUQgd2l0aCBoYXNoXG5cdCBjaGFuZ2UgLSBEaXNwbGF5cyB0aGUgY29ycmVzcG9uZGluZyBwYWdlXG4gKlxuICovXG5cbmZ1bmN0aW9uIFBhZ2VNYW5hZ2VyKGFFbGVtKSB7XG5cbiAgICB2YXIgcmVmVGhpcyA9IHRoaXM7XG5cbiAgICB0aGlzLiRib2R5ID0gZG9jdW1lbnQucXVlcnlTZWxlY3RvcignLmxiLWJvZHknKTtcbiAgICB0aGlzLiRtZW51SXRlbXMgPSBkb2N1bWVudC5xdWVyeVNlbGVjdG9yQWxsKCcubGItbWVudUl0ZW0nKTtcbiAgICB0aGlzLiRtZW51R3JvdXBzID0gZG9jdW1lbnQucXVlcnlTZWxlY3RvckFsbCgnLmxiLW1lbnVHcm91cCcpO1xuICAgIHRoaXMuJHN1Ym1pdEJ1dHRvbiA9IGRvY3VtZW50LnF1ZXJ5U2VsZWN0b3IoJy5sYi1Db250ZW50ID4gZm9ybSA+ICNsYi1vcHRpb25zLXN1Ym1pdCcpO1xuICAgIHRoaXMuJHBhZ2VzID0gZG9jdW1lbnQucXVlcnlTZWxlY3RvckFsbCgnLmxiLVBhZ2UnKTtcbiAgICB0aGlzLiRjb250ZW50ID0gZG9jdW1lbnQucXVlcnlTZWxlY3RvcignLmxiLUNvbnRlbnQnKTtcbiAgICB0aGlzLiRsaW5rcyA9IGRvY3VtZW50LnF1ZXJ5U2VsZWN0b3JBbGwoJy5sYi1ib2R5IGEnKTtcbiAgICB0aGlzLiRtZW51SXRlbSA9IG51bGw7XG4gICAgdGhpcy4kcGFnZSA9IG51bGw7XG4gICAgdGhpcy5wYWdlSWQgPSBudWxsO1xuICAgIHRoaXMuaXNSZWFkeSA9IGZhbHNlO1xuICAgIHRoaXMuYnV0dG9uVGV4dCA9IHRoaXMuJHN1Ym1pdEJ1dHRvbi52YWx1ZTtcblxuICAgIC8vIENsZWFuIHRoZSBwcmVmZXJlbmNlIHN0b3JlZCBieSB0aGUgZm9ybWVyIHNpZGViYXIgdG9nZ2xlLCBvbmNlLlxuICAgIGxvY2FsU3RvcmFnZS5yZW1vdmVJdGVtKCAnbGItc2hvdy1zaWRlYmFyJyApO1xuXG4gICAgLy8gV2l0aG91dCBhIHZhbGlkIGxpY2Vuc2Ugb25seSB0aGUgbGljZW5zZSBmb3JtIGlzIHJlbmRlcmVkOiBubyBwYWdlIHRvIG1hbmFnZSwga2VlcCB0aGUgc2F2ZWQgaGFzaCB1bnRvdWNoZWQuXG4gICAgaWYgKCAwID09PSB0aGlzLiRwYWdlcy5sZW5ndGggKSB7XG4gICAgICAgIHJldHVybjtcbiAgICB9XG5cbiAgICAvLyBJZiB1cmwgcGFnZSBjaGFuZ2VcbiAgICB3aW5kb3cub25oYXNoY2hhbmdlID0gZnVuY3Rpb24oKSB7XG4gICAgICAgIHJlZlRoaXMuZGV0ZWN0SUQoKTtcbiAgICB9XG5cbiAgICAvLyBJZiBoYXNoIGFscmVhZHkgZXhpc3QgKGFmdGVyIHJlZnJlc2ggcGFnZSBmb3IgZXhhbXBsZSlcbiAgICBpZih3aW5kb3cubG9jYXRpb24uaGFzaCl7XG4gICAgICAgIHRoaXMuZGV0ZWN0SUQoKTtcbiAgICB9XG4gICAgZWxzZXtcbiAgICAgICAgdmFyIHNlc3Npb24gPSBsb2NhbFN0b3JhZ2UuZ2V0SXRlbSgnbGItaGFzaCcpO1xuXG4gICAgICAgIGlmKHNlc3Npb24pe1xuICAgICAgICAgICAgd2luZG93LmxvY2F0aW9uLmhhc2ggPSBzZXNzaW9uO1xuICAgICAgICAgICAgdGhpcy5kZXRlY3RJRCgpO1xuICAgICAgICB9XG4gICAgICAgIGVsc2V7XG4gICAgICAgICAgICB0aGlzLiRtZW51SXRlbXNbMF0uY2xhc3NMaXN0LmFkZCgnaXNBY3RpdmUnKTtcbiAgICAgICAgICAgIGxvY2FsU3RvcmFnZS5zZXRJdGVtKCdsYi1oYXNoJywgJ2Rhc2hib2FyZCcpO1xuICAgICAgICAgICAgd2luZG93LmxvY2F0aW9uLmhhc2ggPSAnI2Rhc2hib2FyZCc7XG4gICAgICAgIH1cbiAgICB9XG5cbiAgICAvLyBQYWdlIGNoYW5nZXMgYWZ0ZXIgdGhlIGZpcnN0IG9uZSBzY3JvbGwgdG8gdGhlIHN0YXJ0IG9mIHRoZSBib2R5LiBSZXN0b3JpbmcgdGhlIHBhZ2UgZnJvbSB0aGVcbiAgICAvLyBoYXNoIG9yIHRoZSBzYXZlZCBzZXNzaW9uIGlzIG5vdCBhIG5hdmlnYXRpb24sIHNvIHRoZSBoYXNoY2hhbmdlIGl0IHRyaWdnZXJzIG11c3Qgbm90IHNjcm9sbC5cbiAgICBzZXRUaW1lb3V0KGZ1bmN0aW9uKCkgeyByZWZUaGlzLmlzUmVhZHkgPSB0cnVlOyB9LCAwKTtcblxuICAgIC8vIEV4cGFuZCAvIGNvbGxhcHNlIHRoZSBuYXZpZ2F0aW9uIGdyb3Vwc1xuICAgIGZvciAodmFyIGogPSAwOyBqIDwgdGhpcy4kbWVudUdyb3Vwcy5sZW5ndGg7IGorKykge1xuICAgICAgICB0aGlzLiRtZW51R3JvdXBzW2pdLnF1ZXJ5U2VsZWN0b3IoJy5sYi1tZW51R3JvdXAtdHJpZ2dlcicpLmFkZEV2ZW50TGlzdGVuZXIoJ2NsaWNrJywgZnVuY3Rpb24oKSB7XG4gICAgICAgICAgICByZWZUaGlzLnRvZ2dsZUdyb3VwKHRoaXMuY2xvc2VzdCgnLmxiLW1lbnVHcm91cCcpKTtcbiAgICAgICAgfSk7XG4gICAgfVxuXG4gICAgLy8gQ2xvc2UgdGhlIGZseW91dCBwYW5lbHMgd2hlbiB0YXBwaW5nIG91dHNpZGUgdGhlIG1lbnUgb3IgcHJlc3NpbmcgRXNjYXBlXG4gICAgZG9jdW1lbnQuYWRkRXZlbnRMaXN0ZW5lcignY2xpY2snLCBmdW5jdGlvbihldmVudCkge1xuICAgICAgICBpZiAoIWV2ZW50LnRhcmdldC5jbG9zZXN0KCcubGItbWVudUdyb3VwJykpIHtcbiAgICAgICAgICAgIHJlZlRoaXMuY2xvc2VGbHlvdXRzKCk7XG4gICAgICAgIH1cbiAgICB9KTtcbiAgICBkb2N1bWVudC5hZGRFdmVudExpc3RlbmVyKCdrZXlkb3duJywgZnVuY3Rpb24oZXZlbnQpIHtcbiAgICAgICAgaWYgKCdFc2NhcGUnID09PSBldmVudC5rZXkpIHtcbiAgICAgICAgICAgIHJlZlRoaXMuY2xvc2VGbHlvdXRzKCk7XG4gICAgICAgIH1cbiAgICB9KTtcblxuICAgIC8vIENsaWNrIGxpbmsgc2FtZSBoYXNoXG4gICAgZm9yICh2YXIgaSA9IDA7IGkgPCB0aGlzLiRsaW5rcy5sZW5ndGg7IGkrKykge1xuICAgICAgICB0aGlzLiRsaW5rc1tpXS5vbmNsaWNrID0gZnVuY3Rpb24oKSB7XG4gICAgICAgICAgICB2YXIgaHJlZlNwbGl0ID0gdGhpcy5ocmVmLnNwbGl0KCcjJylbMV07XG4gICAgICAgICAgICBpZihocmVmU3BsaXQgPT0gcmVmVGhpcy5wYWdlSWQgJiYgaHJlZlNwbGl0ICE9IHVuZGVmaW5lZCl7XG4gICAgICAgICAgICAgICAgcmVmVGhpcy5kZXRlY3RJRCgpO1xuICAgICAgICAgICAgICAgIHJldHVybiBmYWxzZTtcbiAgICAgICAgICAgIH1cbiAgICAgICAgfTtcbiAgICB9XG5cbiAgICAvLyBDbGljayBsaW5rcyBub3QgV1AgbGlvbmJvb3N0IHRvIHJlc2V0IGhhc2hcbiAgICB2YXIgJG90aGVybGlua3MgPSBkb2N1bWVudC5xdWVyeVNlbGVjdG9yQWxsKCcjYWRtaW5tZW51bWFpbiBhLCAjd3BhZG1pbmJhciBhJyk7XG4gICAgZm9yICh2YXIgaSA9IDA7IGkgPCAkb3RoZXJsaW5rcy5sZW5ndGg7IGkrKykge1xuICAgICAgICAkb3RoZXJsaW5rc1tpXS5vbmNsaWNrID0gZnVuY3Rpb24oKSB7XG4gICAgICAgICAgICBsb2NhbFN0b3JhZ2Uuc2V0SXRlbSgnbGItaGFzaCcsICcnKTtcbiAgICAgICAgfTtcbiAgICB9XG5cbiAgICBkb2N1bWVudC5hZGRFdmVudExpc3RlbmVyKCAnbGItY2RuLXN0YXRlLWNoYW5nZScsIGZ1bmN0aW9uKCkge1xuICAgICAgICByZWZUaGlzLnVwZGF0ZVN1Ym1pdERpc2FibGVkU3RhdGUoKTtcbiAgICB9ICk7XG5cbn1cblxuXG4vKlxuKiBQYWdlIGRldGVjdCBJRFxuKi9cblBhZ2VNYW5hZ2VyLnByb3RvdHlwZS5kZXRlY3RJRCA9IGZ1bmN0aW9uKCkge1xuICAgIHZhciBwYWdlSWQgPSB3aW5kb3cubG9jYXRpb24uaGFzaC5zbGljZSgxKS5zcGxpdCgnPScpWzBdO1xuXG4gICAgaWYgKCF0aGlzLnJlc29sdmVQYWdlKHBhZ2VJZCkpIHtcbiAgICAgICAgcGFnZUlkID0gJ2Rhc2hib2FyZCc7XG4gICAgICAgIGhpc3RvcnkucmVwbGFjZVN0YXRlKG51bGwsICcnLCAnI2Rhc2hib2FyZCcpO1xuXG4gICAgICAgIGlmICghdGhpcy5yZXNvbHZlUGFnZShwYWdlSWQpKSB7XG4gICAgICAgICAgICByZXR1cm47XG4gICAgICAgIH1cbiAgICB9XG5cbiAgICB0aGlzLnBhZ2VJZCA9IHBhZ2VJZDtcbiAgICBsb2NhbFN0b3JhZ2Uuc2V0SXRlbSgnbGItaGFzaCcsIHRoaXMucGFnZUlkKTtcblxuICAgIHRoaXMuY2hhbmdlKCk7XG59XG5cblxuLypcbiogUmVzb2x2ZSB0aGUgcGFnZSBzZWN0aW9uIGFuZCBpdHMgbmF2aWdhdGlvbiBpdGVtLCBib3RoIG11c3QgZXhpc3RcbiovXG5QYWdlTWFuYWdlci5wcm90b3R5cGUucmVzb2x2ZVBhZ2UgPSBmdW5jdGlvbihwYWdlSWQpIHtcbiAgICB2YXIgJHBhZ2UgPSBkb2N1bWVudC5nZXRFbGVtZW50QnlJZChwYWdlSWQpO1xuICAgIHZhciAkbWVudUl0ZW0gPSBkb2N1bWVudC5nZXRFbGVtZW50QnlJZCgnbGItbmF2LScgKyBwYWdlSWQpO1xuXG4gICAgaWYgKCEkcGFnZSB8fCAhJHBhZ2UuY2xhc3NMaXN0LmNvbnRhaW5zKCdsYi1QYWdlJykgfHwgISRtZW51SXRlbSkge1xuICAgICAgICByZXR1cm4gZmFsc2U7XG4gICAgfVxuXG4gICAgdGhpcy4kcGFnZSA9ICRwYWdlO1xuICAgIHRoaXMuJG1lbnVJdGVtID0gJG1lbnVJdGVtO1xuXG4gICAgcmV0dXJuIHRydWU7XG59XG5cblxuXG4vKlxuKiBQYWdlIGNoYW5nZVxuKi9cblBhZ2VNYW5hZ2VyLnByb3RvdHlwZS5jaGFuZ2UgPSBmdW5jdGlvbigpIHtcblxuICAgIHZhciByZWZUaGlzID0gdGhpcztcblxuICAgIC8vIFRoZSBpbmxpbmUgc3R5bGUgb2YgdGhlIHBhZ2UgdGVtcGxhdGUgb25seSBjb3ZlcnMgdGhlIGZpcnN0IHBhaW50LiBUaGUgaW5saW5lIGRpc3BsYXkgc3R5bGVzIHNldFxuICAgIC8vIGJlbG93IHRha2Ugb3ZlciBpbiB0aGUgc2FtZSB0YXNrLCBzbyBub3RoaW5nIGlzIHBhaW50ZWQgaW4gYmV0d2VlbiwgZXZlbiBpZiB0aGlzIG1ldGhvZCB0aHJvd3MuXG4gICAgdmFyIGZpcnN0UGFpbnQgPSBkb2N1bWVudC5nZXRFbGVtZW50QnlJZCgnbGItZmlyc3QtcGFpbnQnKTtcbiAgICBpZiAoZmlyc3RQYWludCkge1xuICAgICAgICBmaXJzdFBhaW50LnJlbW92ZSgpO1xuICAgIH1cblxuICAgIC8vIEhpZGUgb3RoZXIgcGFnZXNcbiAgICBmb3IgKHZhciBpID0gMDsgaSA8IHRoaXMuJHBhZ2VzLmxlbmd0aDsgaSsrKSB7XG4gICAgICAgIHRoaXMuJHBhZ2VzW2ldLnN0eWxlLmRpc3BsYXkgPSAnbm9uZSc7XG4gICAgfVxuICAgIGZvciAodmFyIGkgPSAwOyBpIDwgdGhpcy4kbWVudUl0ZW1zLmxlbmd0aDsgaSsrKSB7XG4gICAgICAgIHRoaXMuJG1lbnVJdGVtc1tpXS5jbGFzc0xpc3QucmVtb3ZlKCdpc0FjdGl2ZScpO1xuICAgIH1cblxuICAgIC8vIFNob3cgY3VycmVudCBkZWZhdWx0IHBhZ2VcbiAgICB0aGlzLiRwYWdlLnN0eWxlLmRpc3BsYXkgPSAnYmxvY2snO1xuICAgIHRoaXMuJHN1Ym1pdEJ1dHRvbi5zdHlsZS5kaXNwbGF5ID0gJ2Jsb2NrJztcblxuICAgIHRoaXMuJG1lbnVJdGVtLmNsYXNzTGlzdC5hZGQoJ2lzQWN0aXZlJyk7XG4gICAgdGhpcy51cGRhdGVHcm91cHMoKTtcbiAgICB0aGlzLiRzdWJtaXRCdXR0b24udmFsdWUgPSB0aGlzLmJ1dHRvblRleHQ7XG4gICAgdGhpcy4kY29udGVudC5jbGFzc0xpc3QuYWRkKCdpc05vdEZ1bGwnKTtcblxuICAgIGNvbnN0IHBhZ2VzV2l0aG91dFN1Ym1pdCA9IFtcbiAgICAgICAgJ2Rhc2hib2FyZCcsXG4gICAgICAgICdhY2NvdW50JyxcbiAgICAgICAgJ2FkZG9ucycsXG4gICAgICAgICdkYXRhYmFzZScsXG4gICAgICAgICd0b29scycsXG4gICAgICAgICdhZGRvbnMnLFxuICAgICAgICAndHV0b3JpYWxzJyxcbiAgICAgICAgJ3BsdWdpbnMnLFxuICAgICAgICAnYWNjb3VudCcsXG4gICAgXTtcblxuICAgIC8vIFRoZSBDU1Mgc2hvd3Mgb3IgaGlkZXMgdGhlIHNpZGViYXIgKGFuZCBzdHlsZXMgdGhlIERhc2hib2FyZCBjb250YWluZXIpIGZyb20gdGhpcyBhdHRyaWJ1dGUuXG4gICAgdGhpcy4kY29udGVudC5kYXRhc2V0LnBhZ2UgPSB0aGlzLnBhZ2VJZDtcblxuICAgIGlmIChwYWdlc1dpdGhvdXRTdWJtaXQuaW5jbHVkZXModGhpcy5wYWdlSWQpKSB7XG4gICAgICAgIHRoaXMuJHN1Ym1pdEJ1dHRvbi5zdHlsZS5kaXNwbGF5ID0gJ25vbmUnO1xuICAgIH1cblxuICAgIHRoaXMudXBkYXRlU3VibWl0RGlzYWJsZWRTdGF0ZSgpO1xuXG4gICAgLy8gR28gYmFjayB0byB0aGUgdG9wIG9mIHRoZSB3aW5kb3cgb25jZSB0aGUgbmV3IHBhZ2UgaXMgZGlzcGxheWVkLiBUaGUgdG9wIGlzIGFsd2F5cyByZWFjaGFibGUsIHNvXG4gICAgLy8gdGhlIHJlc3VsdCBkb2Vzbid0IGRlcGVuZCBvbiB0aGUgaGVpZ2h0IG9mIHRoZSBwYWdlIG9yIG9mIHRoZSBhZG1pbiBub3RpY2VzIGFib3ZlIGl0LlxuICAgIGlmICh0aGlzLmlzUmVhZHkpIHtcbiAgICAgICAgd2luZG93LnNjcm9sbFRvKDAsIDApO1xuICAgIH1cblxuXHQvLyBEaXNwYXRjaCBjdXN0b20gZXZlbnQgYWZ0ZXIgcGFnZSBuYXZpZ2F0aW9uIGZvciBvdGhlciBzY3JpcHRzIHRvIGhvb2sgaW50by5cblx0ZG9jdW1lbnQuZGlzcGF0Y2hFdmVudChuZXcgQ3VzdG9tRXZlbnQoJ2xpb25ib29zdEpzQWZ0ZXJQYWdlTmF2aWdhdGlvbicsIHtcblx0XHRkZXRhaWw6IHtcblx0XHRcdHBhZ2VJZDogdGhpcy5wYWdlSWQsXG5cdFx0XHRzdWJtaXRCdXR0b246IHRoaXMuJHN1Ym1pdEJ1dHRvbixcblx0XHR9XG5cdH0gKSApO1xufTtcblxuXG4vKlxuKiBFeHBhbmQgb3IgY29sbGFwc2UgYSBuYXZpZ2F0aW9uIGdyb3VwXG4qL1xuUGFnZU1hbmFnZXIucHJvdG90eXBlLnNldEdyb3VwT3BlbiA9IGZ1bmN0aW9uKCRncm91cCwgaXNPcGVuKSB7XG5cdCRncm91cC5jbGFzc0xpc3QudG9nZ2xlKCdpcy1vcGVuJywgaXNPcGVuKTtcblx0JGdyb3VwLnF1ZXJ5U2VsZWN0b3IoJy5sYi1tZW51R3JvdXAtdHJpZ2dlcicpLnNldEF0dHJpYnV0ZSgnYXJpYS1leHBhbmRlZCcsIGlzT3BlbiA/ICd0cnVlJyA6ICdmYWxzZScpO1xufTtcblxuXG4vKlxuKiBDbG9zZSB0aGUgZmx5b3V0IHBhbmVscyBvZiB0aGUgaWNvbi1vbmx5IG1lbnVcbiovXG5QYWdlTWFuYWdlci5wcm90b3R5cGUuY2xvc2VGbHlvdXRzID0gZnVuY3Rpb24oKSB7XG5cdGZvciAodmFyIGkgPSAwOyBpIDwgdGhpcy4kbWVudUdyb3Vwcy5sZW5ndGg7IGkrKykge1xuXHRcdHRoaXMuJG1lbnVHcm91cHNbaV0uY2xhc3NMaXN0LnJlbW92ZSgnaXMtZmx5b3V0LW9wZW4nKTtcblx0fVxufTtcblxuXG4vKlxuKiBUb2dnbGUgYSBuYXZpZ2F0aW9uIGdyb3VwLiBPbmx5IG9uZSBncm91cCBpcyBvcGVuIGF0IGEgdGltZSwgc28gb3BlbmluZyBvbmUgY2xvc2VzIHRoZSBvdGhlcnMuXG4qIE9uIG5hcnJvdyBzY3JlZW5zIHRoZSBtZW51IG9ubHkgc2hvd3MgaWNvbnMsIHNvIHRoZSBncm91cCBvcGVucyBpdHMgc3ViLWl0ZW1zIGluIGEgcGFuZWwgYmVzaWRlIHRoZSBpY29uICh0YXApLlxuKi9cblBhZ2VNYW5hZ2VyLnByb3RvdHlwZS50b2dnbGVHcm91cCA9IGZ1bmN0aW9uKCRncm91cCkge1xuXHRpZiAod2luZG93Lm1hdGNoTWVkaWEoJyhtYXgtd2lkdGg6IDc4M3B4KScpLm1hdGNoZXMpIHtcblx0XHR2YXIgd2lsbEZseW91dCA9ICEkZ3JvdXAuY2xhc3NMaXN0LmNvbnRhaW5zKCdpcy1mbHlvdXQtb3BlbicpO1xuXG5cdFx0dGhpcy5jbG9zZUZseW91dHMoKTtcblx0XHQkZ3JvdXAuY2xhc3NMaXN0LnRvZ2dsZSgnaXMtZmx5b3V0LW9wZW4nLCB3aWxsRmx5b3V0KTtcblxuXHRcdHJldHVybjtcblx0fVxuXG5cdHZhciB3aWxsT3BlbiA9ICEkZ3JvdXAuY2xhc3NMaXN0LmNvbnRhaW5zKCdpcy1vcGVuJyk7XG5cblx0Zm9yICh2YXIgaSA9IDA7IGkgPCB0aGlzLiRtZW51R3JvdXBzLmxlbmd0aDsgaSsrKSB7XG5cdFx0dGhpcy5zZXRHcm91cE9wZW4odGhpcy4kbWVudUdyb3Vwc1tpXSwgd2lsbE9wZW4gJiYgdGhpcy4kbWVudUdyb3Vwc1tpXSA9PT0gJGdyb3VwKTtcblx0fVxufTtcblxuXG4vKlxuKiBPcGVuIHRoZSBncm91cCBob2xkaW5nIHRoZSBjdXJyZW50IHBhZ2UgYW5kIGNsb3NlIHRoZSBvdGhlcnNcbiovXG5QYWdlTWFuYWdlci5wcm90b3R5cGUudXBkYXRlR3JvdXBzID0gZnVuY3Rpb24oKSB7XG5cdHRoaXMuY2xvc2VGbHlvdXRzKCk7XG5cblx0Zm9yICh2YXIgaSA9IDA7IGkgPCB0aGlzLiRtZW51R3JvdXBzLmxlbmd0aDsgaSsrKSB7XG5cdFx0dmFyICRncm91cCA9IHRoaXMuJG1lbnVHcm91cHNbaV07XG5cdFx0dmFyIGhhc0FjdGl2ZSA9IG51bGwgIT09ICRncm91cC5xdWVyeVNlbGVjdG9yKCcubGItbWVudUl0ZW0uaXNBY3RpdmUnKTtcblxuXHRcdCRncm91cC5jbGFzc0xpc3QudG9nZ2xlKCdoYXMtYWN0aXZlJywgaGFzQWN0aXZlKTtcblx0XHR0aGlzLnNldEdyb3VwT3BlbigkZ3JvdXAsIGhhc0FjdGl2ZSk7XG5cdH1cblxuXHRmb3IgKHZhciBqID0gMDsgaiA8IHRoaXMuJG1lbnVJdGVtcy5sZW5ndGg7IGorKykge1xuXHRcdHRoaXMuJG1lbnVJdGVtc1tqXS5yZW1vdmVBdHRyaWJ1dGUoJ2FyaWEtY3VycmVudCcpO1xuXHR9XG5cblx0dGhpcy4kbWVudUl0ZW0uc2V0QXR0cmlidXRlKCdhcmlhLWN1cnJlbnQnLCAncGFnZScpO1xufTtcblxuXG4vKlxuKiBVcGRhdGUgc3VibWl0IGJ1dHRvbiBkaXNhYmxlZCBzdGF0ZVxuKi9cblBhZ2VNYW5hZ2VyLnByb3RvdHlwZS51cGRhdGVTdWJtaXREaXNhYmxlZFN0YXRlID0gZnVuY3Rpb24oKSB7XG5cdGlmICghdGhpcy4kc3VibWl0QnV0dG9uIHx8ICdub25lJyA9PT0gdGhpcy4kc3VibWl0QnV0dG9uLnN0eWxlLmRpc3BsYXkpIHtcblx0XHRyZXR1cm47XG5cdH1cblxuXHR0aGlzLiRzdWJtaXRCdXR0b24uZGlzYWJsZWQgPSBmYWxzZTtcbn07XG4iLCIvKipcbiAqIERhc2hib2FyZCBzaWRlYmFyIGFkZC1vbiBjYXJkczogZXhwYW5kIC8gY29sbGFwc2UgdGhlIGJlbmVmaXRzIGxpc3QuXG4gKlxuICogVGhlIHRvZ2dsZSBpcyBhIDxidXR0b24gdHlwZT1cImJ1dHRvblwiPjogdGhlIGNhcmRzIHNpdCBpbnNpZGUgdGhlIHNldHRpbmdzIGZvcm0sIGEgcGxhaW4gYnV0dG9uIHdvdWxkIHN1Ym1pdCBpdC5cbiAqIEEgbmF0aXZlIGJ1dHRvbiBhbHNvIGhhbmRsZXMgdGhlIEVudGVyIGFuZCBTcGFjZSBrZXlzLlxuICovXG5kb2N1bWVudC5hZGRFdmVudExpc3RlbmVyKCAnRE9NQ29udGVudExvYWRlZCcsIGZ1bmN0aW9uKCkge1xuXHR2YXIgdG9nZ2xlcyA9IGRvY3VtZW50LnF1ZXJ5U2VsZWN0b3JBbGwoICcubGItYWRkb25DYXJkLXRvZ2dsZScgKTtcblxuXHRBcnJheS5wcm90b3R5cGUuZm9yRWFjaC5jYWxsKCB0b2dnbGVzLCBmdW5jdGlvbiggdG9nZ2xlICkge1xuXHRcdHRvZ2dsZS5hZGRFdmVudExpc3RlbmVyKCAnY2xpY2snLCBmdW5jdGlvbiggZXZlbnQgKSB7XG5cdFx0XHRldmVudC5wcmV2ZW50RGVmYXVsdCgpO1xuXG5cdFx0XHR2YXIgbGlzdCA9IGRvY3VtZW50LmdldEVsZW1lbnRCeUlkKCB0b2dnbGUuZ2V0QXR0cmlidXRlKCAnYXJpYS1jb250cm9scycgKSApO1xuXHRcdFx0dmFyIGNhcmQgPSB0b2dnbGUuY2xvc2VzdCggJy5sYi1hZGRvbkNhcmQnICk7XG5cblx0XHRcdGlmICggISBsaXN0ICkge1xuXHRcdFx0XHRyZXR1cm47XG5cdFx0XHR9XG5cblx0XHRcdHZhciBleHBhbmQgPSAndHJ1ZScgIT09IHRvZ2dsZS5nZXRBdHRyaWJ1dGUoICdhcmlhLWV4cGFuZGVkJyApO1xuXG5cdFx0XHR0b2dnbGUuc2V0QXR0cmlidXRlKCAnYXJpYS1leHBhbmRlZCcsIGV4cGFuZCA/ICd0cnVlJyA6ICdmYWxzZScgKTtcblx0XHRcdHRvZ2dsZS50ZXh0Q29udGVudCA9IGV4cGFuZCA/IHRvZ2dsZS5nZXRBdHRyaWJ1dGUoICdkYXRhLWxhYmVsLWxlc3MnICkgOiB0b2dnbGUuZ2V0QXR0cmlidXRlKCAnZGF0YS1sYWJlbC1tb3JlJyApO1xuXHRcdFx0bGlzdC5oaWRkZW4gPSAhIGV4cGFuZDtcblxuXHRcdFx0aWYgKCBjYXJkICkge1xuXHRcdFx0XHRjYXJkLmNsYXNzTGlzdC50b2dnbGUoICdpcy1leHBhbmRlZCcsIGV4cGFuZCApO1xuXHRcdFx0fVxuXHRcdH0gKTtcblx0fSApO1xufSApO1xuIl19
