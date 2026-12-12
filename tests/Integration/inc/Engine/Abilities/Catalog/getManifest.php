<?php
declare(strict_types=1);

namespace LionBoost\Tests\Integration\inc\Engine\Abilities\Catalog;

use LionBoost\Engine\Abilities\Catalog;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Abilities\Catalog::get_manifest
 *
 * @group Abilities
 * @group AdminOnly
 */
class Test_GetManifest extends TestCase {
	/**
	 * Minimum WordPress version required.
	 */
	private const MIN_WP_VERSION = '6.9';

	/**
	 * Abilities WAP treats as reads, under the support chat's "read" permission. Every other one is a write.
	 */
	private const READ_PREFIX = 'lionboost/get-';

	/**
	 * LionBoost's read-only abilities. With WRITE_ABILITIES, every ability LionBoost registers: a missing one,
	 * or a new one nobody sorted into reads or writes, fails the test.
	 */
	private const READ_ABILITIES = [
		'lionboost/get-cache-health',
		'lionboost/get-cache-status',
		'lionboost/get-insights-scores',
		'lionboost/get-options',
		'lionboost/get-page-insights-score',
		'lionboost/get-recommendations',
	];

	/**
	 * LionBoost's other abilities, which change something.
	 */
	private const WRITE_ABILITIES = [
		'lionboost/add-page-insights',
		'lionboost/clear-url-cache',
		'lionboost/clear-website-cache',
		'lionboost/remove-page-insights',
		'lionboost/retest-page-insights',
		'lionboost/set-option',
	];

	/**
	 * Set up the test.
	 *
	 * @return void
	 */
	public function set_up() {
		global $wp_version;

		parent::set_up();

		if ( version_compare( $wp_version, self::MIN_WP_VERSION, '<' ) ) {
			$this->markTestSkipped( 'WordPress Abilities API requires WordPress ' . self::MIN_WP_VERSION . ' or higher.' );
		}
	}

	/**
	 * WAP allows a `get-` ability under the read permission without looking further, so a write named
	 * `get-…` would run where the customer only allowed reads, and a read named otherwise would be refused.
	 */
	public function testShouldNameExactlyTheReadOnlyAbilitiesGet(): void {
		$manifest = ( new Catalog() )->get_manifest();

		$this->assertEqualsCanonicalizing(
			array_merge( self::READ_ABILITIES, self::WRITE_ABILITIES ),
			array_column( $manifest, 'name' ),
			'The registered abilities should be exactly the listed ones: add a new ability to READ_ABILITIES or WRITE_ABILITIES.'
		);

		foreach ( $manifest as $ability ) {
			$this->assertSame(
				in_array( $ability['name'], self::READ_ABILITIES, true ),
				true === ( $ability['meta']['annotations']['readonly'] ?? null ),
				"{$ability['name']} is listed on the wrong side of READ_ABILITIES / WRITE_ABILITIES."
			);
		}

		foreach ( $manifest as $ability ) {
			$is_readonly = true === ( $ability['meta']['annotations']['readonly'] ?? null );
			$is_get_name = 0 === strpos( $ability['name'], self::READ_PREFIX );

			$this->assertSame(
				$is_readonly,
				$is_get_name,
				$is_readonly
					? "{$ability['name']} is read-only, so its name should start with " . self::READ_PREFIX
					: "{$ability['name']} is not read-only, so its name should not start with " . self::READ_PREFIX
			);
		}
	}
}
