<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Divi;

use Mockery;
use LionBoost\Admin\{Options, Options_Data};
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Divi;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Divi::maybe_disable_youtube_preview
 *
 * @group ThirdParty
 */
class Test_MaybeDisableYoutubePreview extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testSetsCorrectOptions( $config, $expected ) {
		$options_api  = Mockery::mock( Options::class );
		$options      = Mockery::mock( Options_Data::class );
		$delayjs_html = Mockery::mock( HTML::class );

		$options->shouldReceive( 'set' )
				->times( $config['set-lazy'] )
				->with( 'lazyload_youtube', 0 );
		$options->shouldReceive( 'get_options' )
				->times( $config['set-lazy'] )
				->andReturn( [ 'lazyload_youtube' => 0, ] );
		$options_api->shouldReceive( 'set' )
					->times( $config['set-lazy'] )
					->with( 'settings', [ 'lazyload_youtube' => 0, ] )
					->andReturn( $expected );

		$divi = new Divi( $options_api, $options, $delayjs_html );

		$divi->maybe_disable_youtube_preview();
	}
}
