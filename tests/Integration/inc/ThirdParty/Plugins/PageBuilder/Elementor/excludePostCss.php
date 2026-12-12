<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\PageBuilder\Elementor;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\PageBuilder\Elementor::exclude_post_css
 * @group Elementor
 * @group ThirdParty
 */
class Test_ExcludePostCss extends TestCase {
	public function tear_down() {
		delete_option( 'elementor_css_print_method' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $print_method, $excluded, $expected ) {
		add_option( 'elementor_css_print_method',  $print_method );

		$uploads_path = wp_parse_url( wp_get_upload_dir()['baseurl'], PHP_URL_PATH );
		$expected     = array_map(
			function ( $pattern ) use ( $uploads_path ) {
				return str_replace( '{{uploads}}', $uploads_path, $pattern );
			},
			$expected
		);

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_exclude_css', $excluded )
		);
	}
}
