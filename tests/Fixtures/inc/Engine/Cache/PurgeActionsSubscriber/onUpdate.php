<?php

return [
	'shouldRegenerateOnPatchUpdate' => [
		'config' => [
			'new_version' => '0.1.1',
			'old_version' => '0.1.0',
		],
	],
	'shouldRegenerateOnMinorUpdate' => [
		'config' => [
			'new_version' => '0.2.0',
			'old_version' => '0.1.1',
		],
	],
];
