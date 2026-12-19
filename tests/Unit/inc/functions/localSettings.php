<?php
namespace LionBoost\Tests\Unit\inc\functions;

use PHPUnit\Framework\TestCase;

class Test_LocalSettings extends TestCase {
	public function testExportKeepsSiteSecretsLocal() {
		$options = [
			'cloudflare_email'   => 'example@example.test',
			'cloudflare_api_key' => 'secret',
			'sucury_waf_api_key' => 'secret',
			'secret_cache_key'   => 'secret',
			'offline_mode'       => 0,
			'minify_css'         => 1,
		];
		$this->assertSame( [ 'minify_css' => 1 ], lionboost_portable_settings( $options ) );
	}

	public function testLegacyImportKeepsExistingCredentialsAndOfflineMode() {
		$incoming = [
			'offline_mode'       => 0,
			'cloudflare_api_key' => 'foreign',
			'async_css'          => 1,
			'critical_css'       => 'body{color:red}</style>',
			'minify_css'         => 1,
		];
		$saved = lionboost_import_options( $incoming, [ 'cloudflare_api_key' => 'local' ] );
		$this->assertSame( 'local', $saved['cloudflare_api_key'] );
		$this->assertSame( 1, $saved['offline_mode'] );
		$this->assertSame( 1, $saved['minify_css'] );
		$this->assertSame( 0, $saved['async_css'] );
		$this->assertSame( '', $saved['critical_css'] );
	}

	public function testOnlyPlainCriticalCssIsAccepted() {
		$css = '@media (min-width:900px){body{color:red}}';
		$this->assertSame( $css, lionboost_validate_critical_css( $css ) );
		foreach ( [ [], 'a{color:red', 'a{background:u/**/rl(example)}', '@import "test";a{color:red}', 'a{color:red}</style>', str_repeat( $css, 2000 ) ] as $input ) {
			$this->assertSame( '', lionboost_validate_critical_css( $input ) );
		}
	}
}
