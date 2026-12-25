<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DelayJS\HTML;

use Mockery;
use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Logger\Logger;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DelayJS\HTML::delay_js
 * @group  Optimize
 * @group  DelayJS
 *
 * @uses   ::lionboost_get_constant()
 */
class Test_DelayJs extends TestCase {
	private $options;
	private $data_manager;
	protected $logger;

	public function setUp() : void {
		parent::setUp();
		$root = getenv( 'WP_CORE_DIR' ) ?: '/tmp/wordpress';
		if ( ! class_exists( 'WP_HTML_Tag_Processor' ) && is_file( $root . '/wp-includes/html-api/class-wp-html-tag-processor.php' ) ) {
			foreach ( [ 'attribute-token', 'span', 'doctype-info', 'text-replacement', 'decoder', 'tag-processor' ] as $type ) {
				require_once $root . '/wp-includes/html-api/class-wp-html-' . $type . '.php';
			}
		}
		Functions\when( 'wp_has_noncharacters' )->justReturn( false );
		Functions\when( 'wp_kses_uri_attributes' )->justReturn( [ 'src', 'href' ] );

		$this->options = Mockery::mock( Options_Data::class );
		$this->data_manager = Mockery::mock( DataManager::class );
		$this->logger = Mockery::mock(Logger::class);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldProcessScriptHTML( $config, $html, $expected ) {
		$this->donotlionboostoptimize = $config['donotoptimize'];

		$this->logger->allows()->debug(Mockery::any());

		Filters\expectApplied( 'lionboost_disable_meta_generator' )
			->atMost()
			->once()
			->andReturn( true );

		Functions\expect( 'lionboost_bypass' )
			->atMost()
			->once()
			->andReturn( $config['bypass'] );

		Functions\when( 'is_lionboost_post_excluded_option' )->justReturn( $config['post-excluded'] );

		if ( $this->donotlionboostoptimize || $config['bypass'] || $config['post-excluded'] ) {
			$this->options->shouldReceive( 'get' )
				->with( 'delay_js', 0 )
				->never();
		} else {
			$this->options->shouldReceive( 'get' )
				->with( 'delay_js', 0 )
				->once()
				->andReturn( $config['delay_js'] );

			$this->options->shouldReceive( 'get' )
				->with( 'delay_js_exclusions', [] )
				->atMost()
				->once()
				->andReturn( $config['delay_js_exclusions'] );

			$this->options->shouldReceive( 'get' )
				->with( 'delay_js_exclusions_selected_exclusions', [] )
				->atMost()
				->once()
				->andReturn( [] );
			$this->options->shouldReceive('get')
				->with('delay_js_execution_safe_mode', 0)
				->atMost()
				->once()
				->andReturn($config['delay_js_safe_mode']);

			$this->data_manager->shouldReceive( 'get_lists' )
				->atMost()
				->once()
				->andReturn( $config['exclusions_list'] );
		}

		$delay_js_html = new HTML( $this->options, $this->data_manager, $this->logger );

		// WordPress versions serialize modified attributes in different orders.
		$normalize = static function ( $markup ) {
			return preg_replace_callback( '/<script\b([^>]*)>/i', static function ( $match ) {
				preg_match_all( '/[^\s=]+(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s]+))?/', trim( $match[1] ), $attrs );
				sort( $attrs[0] );
				return '<script ' . implode( ' ', $attrs[0] ) . '>';
			}, $markup );
		};
		$this->assertSame( $normalize( $expected ), $normalize( $delay_js_html->delay_js( $html ) ) );
	}
}
