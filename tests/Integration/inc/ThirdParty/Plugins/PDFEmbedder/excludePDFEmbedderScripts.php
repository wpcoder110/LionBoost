<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\PDFEmbedder;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\PDFEmbedder::exclude_pdfembedder_scripts
 * @group  ThirdParty
 * @group  PDFEmbedder
 */
class Test_ExcludePDFEmbedderScripts extends TestCase {
	// Saves and restores original settings.
	protected static $use_settings_trait = false;

	public function testShouldExcludePDFEmbedderScripts() {
		$excluded_js = apply_filters( 'lionboost_exclude_js', [] );

		$this->assertContains( '/wp-content/plugins/pdf-embedder/js/(.*).js', $excluded_js );
	}
}
