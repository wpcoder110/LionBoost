<?php

$html = <<<HTML
<div id="lb-mobile_cpcss_view" class="lb-tools">
<div class="lb-tools-col">
<div class="lb-title3 lb-tools-label lb-icon-stack">
Enable Google Font Optimization</div>
<div class="lb-field-description lb-hide-on-click">
Improves font performance and combines multiple font requests to reduce the number of HTTP requests.</div>
<div class="lb-field-description lb-hide-on-click">
This is a one-time action and this button will be removed afterwards.<a href="https://docs.lionboost.me/article/1312-optimize-google-fonts" target="_blank" rel="noopener noreferrer">
More info</a>
</div>
<div class="lb-field-description lb-field lb-isHidden lb-show-on-click">
Google Fonts Optimization is now enabled for your site.<a href="https://docs.lionboost.me/article/1312-optimize-google-fonts" target="_blank" rel="noopener noreferrer">
More info</a>
</div>
</div>
<div class="lb-tools-col">
<button id="lb-action-lionboost_enable_google_fonts" class="lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-refresh">
Optimize Google Fonts</button>
</div>
</div>

HTML
;

return [
	'shouldOutputEnablerSettingHtml' => [
		'config'   => [
			'is-user-auth'    => true,
			'is-gf-minify' => false,
		],
		'expected' => $html,
	],

	'shouldBailWhenUserAuthFails' => [
		'config'   => [
			'is-user-auth'    => false,
			'is-gf-minify' => false,
		],
		'expected' => '',
	],

	'shouldBailWhenMinifyAlreadyOn' => [
		'config'   => [
			'is-user-auth'    => true,
			'is-gf-minify' => true,
		],
		'expected' => '',
	],
];
