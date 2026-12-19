<?php

namespace LionBoost\Tests\Unit\inc\Engine\GitHubUpdater;

use Brain\Monkey\Functions;
use LionBoost\Engine\GitHubUpdater\Updater;
use WPMedia\PHPUnit\Unit\TestCase;

/**
 * @covers \LionBoost\Engine\GitHubUpdater\Updater
 * @group  GitHubUpdater
 */
class UpdaterTest extends TestCase {
	private $updater;

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'plugin_basename' )->justReturn( 'lionboost/lionboost.php' );
		Functions\when( 'wp_parse_url' )->alias( 'parse_url' );
		Functions\when( 'lionboost_get_constant' )->justReturn( '' );

		$this->updater = new Updater( '/plugins/lionboost/lionboost.php', '0.1.0' );
	}

	private function release( array $overrides = [] ): array {
		return array_merge(
			[
				'tag_name'   => 'v0.2.0',
				'draft'      => false,
				'prerelease' => false,
				'html_url'   => 'https://github.com/wpcoder110/LionBoost/releases/tag/v0.2.0',
				'body'       => 'Notes',
				'assets'     => [
					[
						'name'                 => 'lionboost.zip',
						'browser_download_url' => 'https://github.com/wpcoder110/LionBoost/releases/download/v0.2.0/lionboost.zip',
					],
				],
			],
			$overrides
		);
	}

	public function testParsesAReleaseWithItsZip() {
		$release = $this->updater->parse_release( $this->release() );

		$this->assertSame( '0.2.0', $release['version'] );
		$this->assertSame( 'https://github.com/wpcoder110/LionBoost/releases/download/v0.2.0/lionboost.zip', $release['package'] );
	}

	public function testIgnoresDraftsPrereleasesAndBadTags() {
		$this->assertSame( [], $this->updater->parse_release( $this->release( [ 'draft' => true ] ) ) );
		$this->assertSame( [], $this->updater->parse_release( $this->release( [ 'prerelease' => true ] ) ) );
		$this->assertSame( [], $this->updater->parse_release( $this->release( [ 'tag_name' => 'latest' ] ) ) );
		$this->assertSame( [], $this->updater->parse_release( 'not an array' ) );
	}

	public function testIgnoresAReleaseWithoutTheZipOrWithAForeignLink() {
		$this->assertSame( [], $this->updater->parse_release( $this->release( [ 'assets' => [] ] ) ) );
		$this->assertSame(
			[],
			$this->updater->parse_release(
				$this->release(
					[
						'assets' => [
							[
								'name'                 => 'lionboost.zip',
								'browser_download_url' => 'https://example.com/lionboost.zip',
							],
						],
					]
				)
			)
		);
	}

	public function testIgnoresAZipFromAnotherGitHubRepository() {
		foreach ( [
			'https://github.com/someone/else/releases/download/v0.2.0/lionboost.zip',
			'https://github.com/wpcoder110/LionBoost/releases/download/../../../someone/else/lionboost.zip',
			'http://github.com/wpcoder110/LionBoost/releases/download/v0.2.0/lionboost.zip',
		] as $url ) {
			$this->assertSame(
				[],
				$this->updater->parse_release(
					$this->release(
						[
							'assets' => [
								[
									'name'                 => 'lionboost.zip',
									'browser_download_url' => $url,
								],
							],
						]
					)
				),
				$url
			);
		}
	}

	public function testRecognisesOurWordPressOrgListing() {
		$this->assertTrue( $this->updater->info_is_ours( [ 'author' => '<a href="https://redlionstech.com">RedLionsTech</a>' ] ) );
		$this->assertTrue( $this->updater->info_is_ours( [ 'homepage' => 'https://github.com/wpcoder110/LionBoost' ] ) );
		$this->assertFalse( $this->updater->info_is_ours( [ 'author' => 'Someone Else', 'homepage' => 'https://example.com' ] ) );
	}

	public function testOffersTheGitHubUpdateWhenWordPressOrgHasNone() {
		Functions\when( 'get_site_transient' )->justReturn( $this->updater->parse_release( $this->release() ) );

		$transient          = new \stdClass();
		$transient->checked = [ 'lionboost/lionboost.php' => '0.1.0' ];

		$result = $this->updater->filter_update_transient( $transient );

		$this->assertSame( '0.2.0', $result->response['lionboost/lionboost.php']->new_version );
		$this->assertSame( 'github.com/wpcoder110/LionBoost', $result->response['lionboost/lionboost.php']->id );
	}

	public function testLeavesOurWordPressOrgUpdateAlone() {
		Functions\when( 'get_site_transient' )->alias(
			function ( $key ) {
				return Updater::WPORG_CACHE === $key ? 'yes' : false;
			}
		);
		Functions\expect( 'lionboost_http_get' )->never();

		$transient           = new \stdClass();
		$transient->checked  = [ 'lionboost/lionboost.php' => '0.1.0' ];
		$transient->response = [
			'lionboost/lionboost.php' => (object) [
				'id'          => 'w.org/plugins/lionboost',
				'new_version' => '0.3.0',
			],
		];

		$result = $this->updater->filter_update_transient( $transient );

		$this->assertSame( 'w.org/plugins/lionboost', $result->response['lionboost/lionboost.php']->id );
	}

	public function testReplacesAStrangersWordPressOrgUpdate() {
		Functions\when( 'get_site_transient' )->alias(
			function ( $key ) {
				return Updater::WPORG_CACHE === $key ? 'no' : $this->updater->parse_release( $this->release( [ 'tag_name' => 'v0.1.0' ] ) );
			}
		);

		$transient           = new \stdClass();
		$transient->checked  = [ 'lionboost/lionboost.php' => '0.1.0' ];
		$transient->response = [
			'lionboost/lionboost.php' => (object) [
				'id'          => 'w.org/plugins/lionboost',
				'new_version' => '9.9',
			],
		];

		$result = $this->updater->filter_update_transient( $transient );

		$this->assertArrayNotHasKey( 'lionboost/lionboost.php', $result->response );
		$this->assertSame( 'github.com/wpcoder110/LionBoost', $result->no_update['lionboost/lionboost.php']->id );
	}
}
