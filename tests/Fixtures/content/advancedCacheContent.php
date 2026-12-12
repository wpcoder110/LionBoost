<?php

$start = <<<STARTING_CONTENTS
<?php

use LionBoost\Buffer\Cache;
use LionBoost\Buffer\Config;
use LionBoost\Buffer\Tests;

defined( 'ABSPATH' ) || exit;

define( 'LIONBOOST_ADVANCED_CACHE', true );

\$lionboost_path        = 'vfs://public/wp-content/plugins/lionboost/';
\$lionboost_config_path = 'vfs://public/wp-content/lionboost-config/';
\$lionboost_cache_path  = 'vfs://public/wp-content/cache/lionboost/';

if (
	version_compare( phpversion(), '5.6', '<' )
	|| ! file_exists( \$lionboost_path )
	|| ! file_exists( \$lionboost_config_path )
	|| ! file_exists( \$lionboost_cache_path )
) {
	define( 'LIONBOOST_ADVANCED_CACHE_PROBLEM', true );
	return;
}


STARTING_CONTENTS;

$mobile = <<<MOBILE_CONTENTS

if ( file_exists( 'vfs://public/wp-content/plugins/lionboost/inc/Dependencies/Detection/MobileDetect.php' ) && ! class_exists( 'LionBoost\Dependencies\Detection\MobileDetect' ) ) {
	include_once 'vfs://public/wp-content/plugins/lionboost/inc/Dependencies/Detection/MobileDetect.php';
}

MOBILE_CONTENTS;

$end = file_get_contents(__DIR__ . '/endingContent.php');

return [
	'non_mobile' => "{$start}{$end}",
	'mobile'     => "{$start}{$mobile}{$end}",
];
