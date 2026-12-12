<?php

return [
	/**
	 * Should not disable WPRL.
	 */
	// Smush not enabled, LionBoost enabled.
	[
		false,
		[],
		[ true, true, false, false ],
	],
	// Smush enabled, LionBoost not enabled.
	[
		true,
		[
			'jpeg'   => true,
			'iframe' => true,
		],
		[ false, false, false, false ],
	],
];
