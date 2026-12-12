document.addEventListener( 'DOMContentLoaded', function () {

    var $pageManager = document.querySelector(".lb-Content");
    if($pageManager){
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
    localStorage.removeItem( 'lb-show-sidebar' );

    // Without a valid license only the license form is rendered: no page to manage, keep the saved hash untouched.
    if ( 0 === this.$pages.length ) {
        return;
    }

    // If url page change
    window.onhashchange = function() {
        refThis.detectID();
    }

    // If hash already exist (after refresh page for example)
    if(window.location.hash){
        this.detectID();
    }
    else{
        var session = localStorage.getItem('lb-hash');

        if(session){
            window.location.hash = session;
            this.detectID();
        }
        else{
            this.$menuItems[0].classList.add('isActive');
            localStorage.setItem('lb-hash', 'dashboard');
            window.location.hash = '#dashboard';
        }
    }

    // Page changes after the first one scroll to the start of the body. Restoring the page from the
    // hash or the saved session is not a navigation, so the hashchange it triggers must not scroll.
    setTimeout(function() { refThis.isReady = true; }, 0);

    // Expand / collapse the navigation groups
    for (var j = 0; j < this.$menuGroups.length; j++) {
        this.$menuGroups[j].querySelector('.lb-menuGroup-trigger').addEventListener('click', function() {
            refThis.toggleGroup(this.closest('.lb-menuGroup'));
        });
    }

    // Close the flyout panels when tapping outside the menu or pressing Escape
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.lb-menuGroup')) {
            refThis.closeFlyouts();
        }
    });
    document.addEventListener('keydown', function(event) {
        if ('Escape' === event.key) {
            refThis.closeFlyouts();
        }
    });

    // Click link same hash
    for (var i = 0; i < this.$links.length; i++) {
        this.$links[i].onclick = function() {
            var hrefSplit = this.href.split('#')[1];
            if(hrefSplit == refThis.pageId && hrefSplit != undefined){
                refThis.detectID();
                return false;
            }
        };
    }

    // Click links not WP lionboost to reset hash
    var $otherlinks = document.querySelectorAll('#adminmenumain a, #wpadminbar a');
    for (var i = 0; i < $otherlinks.length; i++) {
        $otherlinks[i].onclick = function() {
            localStorage.setItem('lb-hash', '');
        };
    }

    document.addEventListener( 'lb-cdn-state-change', function() {
        refThis.updateSubmitDisabledState();
    } );

}


/*
* Page detect ID
*/
PageManager.prototype.detectID = function() {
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
}


/*
* Resolve the page section and its navigation item, both must exist
*/
PageManager.prototype.resolvePage = function(pageId) {
    var $page = document.getElementById(pageId);
    var $menuItem = document.getElementById('lb-nav-' + pageId);

    if (!$page || !$page.classList.contains('lb-Page') || !$menuItem) {
        return false;
    }

    this.$page = $page;
    this.$menuItem = $menuItem;

    return true;
}



/*
* Page change
*/
PageManager.prototype.change = function() {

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

    const pagesWithoutSubmit = [
        'dashboard',
        'account',
        'addons',
        'database',
        'tools',
        'addons',
        'tutorials',
        'plugins',
        'account',
    ];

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
			submitButton: this.$submitButton,
		}
	} ) );
};


/*
* Expand or collapse a navigation group
*/
PageManager.prototype.setGroupOpen = function($group, isOpen) {
	$group.classList.toggle('is-open', isOpen);
	$group.querySelector('.lb-menuGroup-trigger').setAttribute('aria-expanded', isOpen ? 'true' : 'false');
};


/*
* Close the flyout panels of the icon-only menu
*/
PageManager.prototype.closeFlyouts = function() {
	for (var i = 0; i < this.$menuGroups.length; i++) {
		this.$menuGroups[i].classList.remove('is-flyout-open');
	}
};


/*
* Toggle a navigation group. Only one group is open at a time, so opening one closes the others.
* On narrow screens the menu only shows icons, so the group opens its sub-items in a panel beside the icon (tap).
*/
PageManager.prototype.toggleGroup = function($group) {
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
PageManager.prototype.updateGroups = function() {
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
PageManager.prototype.updateSubmitDisabledState = function() {
	if (!this.$submitButton || 'none' === this.$submitButton.style.display) {
		return;
	}

	this.$submitButton.disabled = false;
};
