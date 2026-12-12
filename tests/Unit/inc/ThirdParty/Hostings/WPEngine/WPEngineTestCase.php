<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\WPEngine;

use Mockery;
use WpeCommon;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\WPEngine;

abstract class WPEngineTestCase extends TestCase {
	protected $wpengine;
	protected $wpe_common_mock;

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_TESTS_FIXTURES_DIR . '/inc/ThirdParty/Hostings/WPEngine/wpe_param.php';
		require_once LIONBOOST_TESTS_FIXTURES_DIR . '/inc/ThirdParty/Hostings/WPEngine/WpeCommon.php';
	}

	protected function setUp(): void {
		parent::setUp();

		$this->wpengine        = new WPEngine();
		$this->wpe_common_mock = Mockery::mock( WpeCommon::class );
	}
}
