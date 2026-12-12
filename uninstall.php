<?php

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( ! defined( 'LIONBOOST_CACHE_ROOT_PATH' ) ) {
	define( 'LIONBOOST_CACHE_ROOT_PATH', WP_CONTENT_DIR . '/cache/' );
}

if ( ! defined( 'LIONBOOST_CONFIG_PATH' ) ) {
	define( 'LIONBOOST_CONFIG_PATH', WP_CONTENT_DIR . '/lionboost-config/' );
}

require_once __DIR__ . '/inc/Engine/LionBoostUninstall.php';

// Loads the WAP chat library.
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

// RUCSS Database Engine.
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Base.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Column.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Schema.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Query.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Row.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Table.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Queries/Meta.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Queries/Date.php';
require_once __DIR__ . '/inc/Dependencies/BerlinDB/Database/Queries/Compare.php';
require_once __DIR__ . '/inc/Engine/Common/Database/TableInterface.php';
require_once __DIR__ . '/inc/Engine/Common/Database/Tables/AbstractTable.php';
require_once __DIR__ . '/inc/Engine/Preload/Database/Tables/Cache.php';
require_once __DIR__ . '/inc/Engine/Media/AboveTheFold/Database/Tables/AboveTheFold.php';
require_once __DIR__ . '/inc/Engine/Optimization/LazyRenderContent/Database/Table/LazyRenderContent.php';
require_once __DIR__ . '/inc/Engine/Media/PreloadFonts/Database/Table/PreloadFonts.php';
require_once __DIR__ . '/inc/Engine/Media/PreconnectExternalDomains/Database/Table/PreconnectExternalDomains.php';

$lionboost_cache_table           = new LionBoost\Engine\Preload\Database\Tables\Cache();
$lionboost_atf_table             = new LionBoost\Engine\Media\AboveTheFold\Database\Tables\AboveTheFold();
$lionboost_lrc_table             = new LionBoost\Engine\Optimization\LazyRenderContent\Database\Table\LazyRenderContent();
$lionboost_preload_fonts_table   = new LionBoost\Engine\Media\PreloadFonts\Database\Table\PreloadFonts();
$lionboost_preload_domains_table = new LionBoost\Engine\Media\PreconnectExternalDomains\Database\Table\PreconnectExternalDomains();

$lionboost_uninstall = new LionBoostUninstall(
	LIONBOOST_CACHE_ROOT_PATH,
	LIONBOOST_CONFIG_PATH,
	[
		$lionboost_cache_table,
		$lionboost_atf_table,
		$lionboost_lrc_table,
		$lionboost_preload_fonts_table,
		$lionboost_preload_domains_table,
	]
);

$lionboost_uninstall->uninstall();
