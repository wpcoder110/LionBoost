<?php

return [
    'shouldGenerate' => [
        'config' => [
              'mapping' => [
				  [
					  'selector' => '.internal-css-background-image',
					  'style' => ':root{--lb-bg-15ef8: url(https://domain.ext/path/to/background.ext); }'
				  ],
				  [
					  'selector' => '#section_2_hash',
					  'style' => ":root{--lb-bg-16ef9: url(https://domain.ext/path/to/background2.ext); }"
				  ],
				  [
					  'selector' => 'title~="lionboost"',
					  'style' => ':root{--lb-bg-17ef6: url(https://domain.ext/path/to/background3.ext); }'
				  ],
				  [
					  'selector' => 'title~="lionboost-image"',
					  'style' => ':root{--lb-bg-18ef6: url(https://domain.ext/path/to/background3.ext); }'
				  ]
			  ],
              'loaded' => [
				  [
					  'selector' => '.internal-css-background-image',
					  'style' => ':root{--lb-bg-15ef8: url(https://domain.ext/path/to/background.ext); }'
				  ],
			  ],
        ],
        'expected' => []
    ],

];
