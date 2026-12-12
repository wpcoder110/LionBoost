<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\PDFEmbedder;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\PDFEmbedder::exclude_pdfembedder_scripts
 * @group  ThirdParty
 * @group  PDFEmbedderSecure
 */
class Test_ExcludePDFEmbedderScriptsSecure extends TestCase {
	// Saves and restores original settings.
	protected static $use_settings_trait = false;

	public function testShouldExcludePDFEmbedderScripts() {
		$excluded_js = apply_filters( 'lionboost_exclude_js', [] );

		$expected = [
			'/wp-content/plugins/PDFEmbedder-premium-secure/js/pdfjs/(.*).js',
			'/wp-content/plugins/PDFEmbedder-premium-secure/js/(.*).js',
		];

		foreach ( $expected as $item ) {
			$this->assertContains( $item, $excluded_js );
		}
	}
}
