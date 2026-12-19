(function () {
	'use strict';
	var styles = document.querySelectorAll('link[rel="stylesheet"][data-lionboost-media]');
	for (var i = 0; i < styles.length; i++) {
		styles[i].media = styles[i].getAttribute('data-lionboost-media');
		styles[i].removeAttribute('data-lionboost-media');
	}
}());
