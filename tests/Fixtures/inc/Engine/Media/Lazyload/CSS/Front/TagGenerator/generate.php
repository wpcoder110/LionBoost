<?php

$tags = <<<TAG
<style id="lb-lazyload-bg-container"></style><style id="lb-lazyload-bg-exclusion">:root{--lb-bg-15ef8: url(https://domain.ext/path/to/background.ext); }</style>
<noscript>
<style id="lb-lazyload-bg-nostyle">:root{--lb-bg-16ef9: url(https://domain.ext/path/to/background2.ext); }:root{--lb-bg-17ef6: url(https://domain.ext/path/to/background3.ext); }:root{--lb-bg-18ef6: url(https://domain.ext/path/to/background3.ext); }</style>
</noscript>
<script type="application/javascript">const lionboost_pairs = [{"selector":"#section_2_hash","style":":root{--lb-bg-16ef9: url(https:\/\/domain.ext\/path\/to\/background2.ext); }"},{"selector":"title~=\"lionboost\"","style":":root{--lb-bg-17ef6: url(https:\/\/domain.ext\/path\/to\/background3.ext); }"},{"selector":"title~=\"lionboost-image\"","style":":root{--lb-bg-18ef6: url(https:\/\/domain.ext\/path\/to\/background3.ext); }"}]; const lionboost_excluded_pairs = [{"selector":".internal-css-background-image","style":":root{--lb-bg-15ef8: url(https:\/\/domain.ext\/path\/to\/background.ext); }"}];</script>
TAG;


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
        'expected' => $tags
    ],

];
