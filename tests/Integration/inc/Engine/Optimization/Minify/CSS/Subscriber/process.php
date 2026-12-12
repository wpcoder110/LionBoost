<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\Minify\CSS\Subscriber;

use LionBoost\Tests\Integration\inc\Engine\Optimization\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\Minify\CSS\Subscriber::process
 *
 * @uses   \LionBoost\Engine\Optimization\Minify\CSS\Minify::optimize
 * @uses   ::get_lionboost_parse_url
 * @uses   ::get_lionboost_i18n_uri
 * @uses   ::lionboost_url_to_path
 * @uses   ::lionboost_direct_filesystem
 * @uses   ::lionboost_mkdir_p
 * @uses   ::lionboost_put_content
 *
 * @group  Optimize
 * @group  MinifyCSS
 * @group  Minify
 */
class Test_Process extends TestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/Minify/CSS/Subscriber/process.php';

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_buffer', 'process', 16 );

		add_filter( 'pre_get_lionboost_option_minify_css', [ $this, 'return_true' ] );
		add_filter( 'pre_get_lionboost_option_minify_css_key', [ $this, 'return_key' ] );
		add_filter( 'lionboost_disable_meta_generator', '__return_true' );
	}

	public function tear_down() {
		parent::tear_down();

		$this->restoreWpHook( 'lionboost_buffer' );

		remove_filter( 'pre_get_lionboost_option_minify_css', [ $this, 'return_true' ] );
		remove_filter( 'pre_get_lionboost_option_minify_css_key', [ $this, 'return_key' ] );
		remove_filter( 'lionboost_disable_meta_generator', '__return_true' );

		$this->unsetSettings();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldMinifyCSS( $original, $expected, $settings ) {
		$this->settings = $settings;
		$this->setSettings();

		$actual = apply_filters( 'lionboost_buffer', $original );

		foreach ($expected['files'] as $file) {
			$file_mtime = $this->filesystem->mtime( $file );
			if ( $file_mtime ) {
				$expected['html'] = str_replace( $file."?ver={{mtime}}", $file."?ver=".$file_mtime, $expected['html'] );
			}
		}

		$this->assertSame(
			$this->format_the_html( $expected['html'] ),
			$this->format_the_html( $actual )
		);

		if ( isset( $expected['css'] ) ){
			if ( ! empty( $expected['css'] ) ) {
				$this->assertSame(
					$expected['css'],
					$this->filesystem->get_contents(
						$this->filesystem->getUrl( $expected['files'][0] )
					)
				);
				$this->assertFilesExists( $expected['files'] );
			}else{
				$this->assertFalse( $expected['css'] );
			}
		}
	}
}
