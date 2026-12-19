<?php
declare(strict_types=1);

namespace LionBoost\Engine\GitHubUpdater;

/**
 * Offers LionBoost updates from GitHub releases when WordPress.org does not.
 *
 * WordPress.org updates always come first: if the "lionboost" plugin on
 * WordPress.org belongs to RedLionsTech, this class stays out of the way.
 * If WordPress.org has no such plugin, or a stranger owns the slug, updates
 * come from the latest GitHub release that carries a lionboost.zip asset.
 *
 * This folder is removed from the WordPress.org build, which must not
 * contain its own updater.
 */
class Updater {
	/**
	 * Cache key for the latest GitHub release.
	 */
	const RELEASE_CACHE = 'lionboost_github_release';

	/**
	 * Cache key for the WordPress.org ownership check.
	 */
	const WPORG_CACHE = 'lionboost_wporg_owned';

	/**
	 * Slug of the plugin folder.
	 */
	const SLUG = 'lionboost';

	/**
	 * Name of the release asset to install.
	 */
	const ASSET = 'lionboost.zip';

	/**
	 * Main plugin file.
	 *
	 * @var string
	 */
	private $plugin_file;

	/**
	 * Installed version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_file Main plugin file.
	 * @param string $version     Installed version.
	 */
	public function __construct( string $plugin_file, string $version ) {
		$this->plugin_file = $plugin_file;
		$this->version     = $version;
	}

	/**
	 * Adds the hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_filter( 'pre_set_site_transient_update_plugins', [ $this, 'filter_update_transient' ] );
		add_filter( 'plugins_api', [ $this, 'filter_plugin_information' ], 10, 3 );
		add_filter( 'upgrader_source_selection', [ $this, 'fix_source_folder' ], 10, 4 );
		add_action( 'upgrader_process_complete', [ $this, 'clear_cache' ], 10, 0 );
	}

	/**
	 * Plugin basename, like lionboost/lionboost.php.
	 *
	 * @return string
	 */
	public function get_basename(): string {
		return plugin_basename( $this->plugin_file );
	}

	/**
	 * GitHub repository, as owner/name.
	 *
	 * @return string
	 */
	public function get_repository(): string {
		/**
		 * Filters the GitHub repository that LionBoost updates come from.
		 *
		 * @param string $repository Repository as owner/name.
		 */
		$repository = apply_filters( 'lionboost_github_repository', 'wpcoder110/LionBoost' );

		return is_string( $repository ) && preg_match( '#^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$#', $repository ) ? $repository : 'wpcoder110/LionBoost';
	}

	/**
	 * Adds a GitHub update to the update transient when WordPress.org has none for LionBoost.
	 *
	 * @param mixed $transient Value of the update_plugins transient.
	 *
	 * @return mixed
	 */
	public function filter_update_transient( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}

		$basename = $this->get_basename();

		if ( $this->is_known_to_wporg( $transient, $basename ) ) {
			if ( $this->is_owned_on_wporg() ) {
				return $transient;
			}

			// Someone else owns the slug on WordPress.org: never install their plugin over this one.
			unset( $transient->response[ $basename ], $transient->no_update[ $basename ] );
		}

		$release = $this->get_latest_release();

		if ( empty( $release ) ) {
			return $transient;
		}

		$item = $this->build_update_item( $release );

		if ( version_compare( $release['version'], $this->version, '>' ) ) {
			$transient->response[ $basename ] = $item;
		} else {
			$transient->no_update[ $basename ] = $item;
		}

		return $transient;
	}

	/**
	 * Tells if the update transient holds a WordPress.org entry for LionBoost.
	 *
	 * @param object $transient Update transient.
	 * @param string $basename  Plugin basename.
	 *
	 * @return bool
	 */
	private function is_known_to_wporg( $transient, string $basename ): bool {
		foreach ( [ 'response', 'no_update' ] as $list ) {
			if ( empty( $transient->{$list}[ $basename ] ) ) {
				continue;
			}

			$entry = (object) $transient->{$list}[ $basename ];

			if ( isset( $entry->id ) && 0 === strpos( (string) $entry->id, 'w.org/' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Tells if the lionboost plugin on WordPress.org is ours.
	 *
	 * @return bool
	 */
	public function is_owned_on_wporg(): bool {
		$cached = get_site_transient( self::WPORG_CACHE );

		if ( in_array( $cached, [ 'yes', 'no' ], true ) ) {
			return 'yes' === $cached;
		}

		$response = lionboost_http_get(
			'https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request[slug]=' . self::SLUG,
			[ 'timeout' => 10 ]
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			// Can't tell now. Don't install a plugin we can't vouch for; ask again later.
			set_site_transient( self::WPORG_CACHE, 'no', HOUR_IN_SECONDS );
			return false;
		}

		$info  = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		$owned = is_array( $info ) && $this->info_is_ours( $info );

		set_site_transient( self::WPORG_CACHE, $owned ? 'yes' : 'no', DAY_IN_SECONDS );

		return $owned;
	}

	/**
	 * Tells if WordPress.org plugin information points to RedLionsTech.
	 *
	 * @param array $info Plugin information from WordPress.org.
	 *
	 * @return bool
	 */
	public function info_is_ours( array $info ): bool {
		$haystack = strtolower(
			implode(
				' ',
				[
					(string) ( $info['author'] ?? '' ),
					(string) ( $info['author_profile'] ?? '' ),
					(string) ( $info['homepage'] ?? '' ),
				]
			)
		);

		return false !== strpos( $haystack, 'redlionstech' ) || false !== strpos( $haystack, strtolower( 'github.com/' . $this->get_repository() ) );
	}

	/**
	 * Latest GitHub release that has an installable asset.
	 *
	 * @return array Empty when there is none.
	 */
	public function get_latest_release(): array {
		$cached = get_site_transient( self::RELEASE_CACHE );

		if ( is_array( $cached ) ) {
			return isset( $cached['version'] ) ? $cached : [];
		}

		$response = lionboost_http_get(
			'https://api.github.com/repos/' . $this->get_repository() . '/releases/latest',
			[
				'timeout' => 10,
				'headers' => [
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'LionBoost/' . $this->version,
				],
			]
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			set_site_transient( self::RELEASE_CACHE, [], HOUR_IN_SECONDS );
			return [];
		}

		$release = $this->parse_release( json_decode( (string) wp_remote_retrieve_body( $response ), true ) );

		set_site_transient( self::RELEASE_CACHE, $release, empty( $release ) ? HOUR_IN_SECONDS : 6 * HOUR_IN_SECONDS );

		return $release;
	}

	/**
	 * Keeps the parts of a GitHub release that the update needs.
	 *
	 * @param mixed $data Decoded release from the GitHub API.
	 *
	 * @return array Empty when the release can't be installed.
	 */
	public function parse_release( $data ): array {
		if ( ! is_array( $data ) || ! empty( $data['draft'] ) || ! empty( $data['prerelease'] ) || empty( $data['tag_name'] ) ) {
			return [];
		}

		$version = ltrim( (string) $data['tag_name'], 'vV' );

		if ( ! preg_match( '/^\d+(\.\d+){1,3}$/', $version ) ) {
			return [];
		}

		$package = '';

		foreach ( (array) ( $data['assets'] ?? [] ) as $asset ) {
			if ( is_array( $asset ) && self::ASSET === ( $asset['name'] ?? '' ) && $this->is_release_asset_url( (string) ( $asset['browser_download_url'] ?? '' ) ) ) {
				$package = (string) $asset['browser_download_url'];
				break;
			}
		}

		if ( '' === $package ) {
			return [];
		}

		return [
			'version'   => $version,
			'package'   => $package,
			'url'       => $this->is_github_url( (string) ( $data['html_url'] ?? '' ) ) ? (string) $data['html_url'] : 'https://github.com/' . $this->get_repository(),
			'changelog' => (string) ( $data['body'] ?? '' ),
			'published' => (string) ( $data['published_at'] ?? '' ),
		];
	}

	/**
	 * Tells if a URL is a release download of this plugin's own repository on github.com.
	 *
	 * @param string $url URL to check.
	 *
	 * @return bool
	 */
	private function is_release_asset_url( string $url ): bool {
		$path = (string) wp_parse_url( $url, PHP_URL_PATH );

		return $this->is_github_url( $url )
			&& 0 === strpos( strtolower( $path ), strtolower( '/' . $this->get_repository() . '/releases/download/' ) )
			&& false === strpos( $path, '..' );
	}

	/**
	 * Tells if a URL is an https link on github.com.
	 *
	 * @param string $url URL to check.
	 *
	 * @return bool
	 */
	private function is_github_url( string $url ): bool {
		return 'https' === wp_parse_url( $url, PHP_URL_SCHEME ) && 'github.com' === wp_parse_url( $url, PHP_URL_HOST );
	}

	/**
	 * Builds the update entry WordPress expects.
	 *
	 * @param array $release Parsed release.
	 *
	 * @return object
	 */
	private function build_update_item( array $release ) {
		return (object) [
			'id'           => 'github.com/' . $this->get_repository(),
			'slug'         => self::SLUG,
			'plugin'       => $this->get_basename(),
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => lionboost_get_constant( 'LIONBOOST_WP_VERSION', '' ),
			'requires_php' => lionboost_get_constant( 'LIONBOOST_PHP_VERSION', '' ),
			'tested'       => lionboost_get_constant( 'LIONBOOST_WP_VERSION_TESTED', '' ),
			'icons'        => [],
			'banners'      => [],
		];
	}

	/**
	 * Fills the "View details" window for a GitHub update.
	 *
	 * @param mixed  $result Result so far.
	 * @param string $action plugins_api action.
	 * @param object $args   Request arguments.
	 *
	 * @return mixed
	 */
	public function filter_plugin_information( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || ! is_object( $args ) || self::SLUG !== ( $args->slug ?? '' ) ) {
			return $result;
		}

		$transient = get_site_transient( 'update_plugins' );
		$basename  = $this->get_basename();
		$entry     = is_object( $transient ) ? ( $transient->response[ $basename ] ?? $transient->no_update[ $basename ] ?? null ) : null;

		// Only answer when the update on offer came from GitHub.
		if ( ! is_object( $entry ) || 0 !== strpos( (string) ( $entry->id ?? '' ), 'github.com/' ) ) {
			return $result;
		}

		$release = $this->get_latest_release();

		if ( empty( $release ) ) {
			return $result;
		}

		$changelog = '' !== $release['changelog']
			? '<pre>' . esc_html( $release['changelog'] ) . '</pre>'
			: '<p>' . esc_html__( 'See the release notes on GitHub.', 'lionboost' ) . '</p>';

		return (object) [
			'name'          => 'LionBoost',
			'slug'          => self::SLUG,
			'version'       => $release['version'],
			'author'        => '<a href="https://redlionstech.com">RedLionsTech</a>',
			'homepage'      => 'https://github.com/' . $this->get_repository(),
			'requires'      => lionboost_get_constant( 'LIONBOOST_WP_VERSION', '' ),
			'requires_php'  => lionboost_get_constant( 'LIONBOOST_PHP_VERSION', '' ),
			'tested'        => lionboost_get_constant( 'LIONBOOST_WP_VERSION_TESTED', '' ),
			'last_updated'  => $release['published'],
			'download_link' => $release['package'],
			'sections'      => [
				'description' => '<p>' . esc_html__( 'Page caching, file optimization, lazy loading and database cleanup to make WordPress sites faster.', 'lionboost' ) . '</p>',
				'changelog'   => $changelog,
			],
		];
	}

	/**
	 * Makes sure the unpacked update lands in the lionboost folder.
	 *
	 * @param string      $source        Unpacked source folder.
	 * @param string      $remote_source Folder the package was unpacked in.
	 * @param object      $upgrader      Upgrader instance.
	 * @param array|mixed $hook_extra    Extra data about the upgrade.
	 *
	 * @return string|\WP_Error
	 */
	public function fix_source_folder( $source, $remote_source, $upgrader, $hook_extra = [] ) {
		if ( ! is_array( $hook_extra ) || ( $hook_extra['plugin'] ?? '' ) !== $this->get_basename() ) {
			return $source;
		}

		$wanted = trailingslashit( $remote_source ) . self::SLUG . '/';

		if ( trailingslashit( $source ) === $wanted ) {
			return $source;
		}

		global $wp_filesystem;

		if ( ! $wp_filesystem || ! $wp_filesystem->move( untrailingslashit( $source ), untrailingslashit( $wanted ), true ) ) {
			return new \WP_Error( 'lionboost_update_folder', __( 'The LionBoost update could not be unpacked into the lionboost folder.', 'lionboost' ) );
		}

		return $wanted;
	}

	/**
	 * Forgets cached release data after an update.
	 *
	 * @return void
	 */
	public function clear_cache() {
		delete_site_transient( self::RELEASE_CACHE );
	}
}
