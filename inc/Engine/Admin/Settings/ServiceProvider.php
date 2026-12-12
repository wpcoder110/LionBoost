<?php
declare(strict_types=1);

namespace LionBoost\Engine\Admin\Settings;

use LionBoost\Dependencies\League\Container\Argument\Literal\{ArrayArgument, StringArgument};
use LionBoost\Dependencies\League\Container\ServiceProvider\AbstractServiceProvider;

/**
 * Service provider for the LionBoost settings.
 */
class ServiceProvider extends AbstractServiceProvider {
	/**
	 * Array of services provided by this service provider
	 *
	 * @var array
	 */
	protected $provides = [
		'settings',
		'settings_render',
		'settings_page',
		'settings_page_subscriber',
	];

	/**
	 * Check if the service provider provides a specific service.
	 *
	 * @param string $id The id of the service.
	 *
	 * @return bool
	 */
	public function provides( string $id ): bool {
		return in_array( $id, $this->provides, true );
	}

	/**
	 * Registers items with the container
	 *
	 * @return void
	 */
	public function register(): void {
		$this->getContainer()->add( 'settings', Settings::class )
			->addArgument( 'options' );
		$this->getContainer()->add( 'settings_render', Render::class )
			->addArguments(
				[
					new StringArgument( $this->getContainer()->get( 'template_path' ) . '/settings' ),
				]
			);
		$this->getContainer()->add( 'settings_page', Page::class )
			->addArguments(
				[
					new ArrayArgument(
						[
							'slug'       => LIONBOOST_PLUGIN_SLUG,
							'title'      => LIONBOOST_PLUGIN_NAME,
							'capability' => 'lionboost_manage_options',
						]
					),
					'settings',
					'settings_render',
					'beacon',
					'db_optimization',
					'delay_js_sitelist',
					'template_path',
					'options',
				]
			);
		$this->getContainer()->addShared( 'settings_page_subscriber', Subscriber::class )
			->addArguments(
				[
					'settings_page',
				]
			);
	}
}
