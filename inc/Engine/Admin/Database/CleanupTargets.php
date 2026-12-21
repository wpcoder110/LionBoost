<?php
namespace LionBoost\Engine\Admin\Database;

defined( 'ABSPATH' ) || exit;

/** Use the same selection for the settings preview and the background worker. */
final class CleanupTargets {
	private const COMMENTS = [
		'database_spam_comments'    => [ 'spam' ],
		'database_trashed_comments' => [ 'trash', 'post-trashed' ],
	];

	private const POSTS = [
		'database_auto_drafts'   => 'auto-draft',
		'database_trashed_posts' => 'trash',
		'database_revisions'     => 'inherit',
	];

	public static function find( string $type, bool $count = false ) {
		if ( isset( self::COMMENTS[ $type ] ) ) {
			return get_comments(
				[
					'status'  => self::COMMENTS[ $type ],
					'fields'  => 'ids',
					'count'   => $count,
					'orderby' => 'none',
				]
			);
		}

		if ( ! isset( self::POSTS[ $type ] ) ) {
			return $count ? 0 : [];
		}

		$query = new \WP_Query(
			[
				'post_type'           => 'database_revisions' === $type ? 'revision' : array_values( get_post_types() ),
				'post_status'         => self::POSTS[ $type ],
				'posts_per_page'      => $count ? 1 : -1,
				'fields'              => 'ids',
				'orderby'             => 'none',
				'no_found_rows'       => ! $count,
				'ignore_sticky_posts' => true,
			]
		);
		return $count ? (int) $query->found_posts : $query->posts;
	}

	/** Recheck the current state before deleting an item that could have been restored. */
	public static function matches( string $type, int $id ): bool {
		if ( $id <= 0 ) {
			return false;
		}
		if ( isset( self::COMMENTS[ $type ] ) ) {
			$comment = get_comment( $id );
			return $comment && in_array( $comment->comment_approved, self::COMMENTS[ $type ], true );
		}
		$post = get_post( $id );
		return $post && isset( self::POSTS[ $type ] ) && self::POSTS[ $type ] === $post->post_status
			&& ( 'database_revisions' !== $type || 'revision' === $post->post_type );
	}

	/** WordPress has no API for engine metadata. Limit maintenance to this site's core tables. */
	public static function tables( bool $refresh = false ): array {
		global $wpdb;
		if ( defined( 'DB_ENGINE' ) && 'sqlite' === DB_ENGINE ) {
			return [];
		}

		$key    = 'optimizable_tables';
		$cached = wp_cache_get( $key, 'lionboost' );
		if ( ! $refresh && is_array( $cached ) ) {
			return $cached;
		}

		$allowed = $wpdb->tables( is_multisite() ? 'blog' : 'all' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- The WordPress table list lacks storage engine and free-space information.
		$names   = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT TABLE_NAME FROM information_schema.tables WHERE TABLE_SCHEMA = %s AND TABLE_NAME LIKE %s AND ENGINE <> 'InnoDB' AND DATA_FREE > 0",
				DB_NAME,
				$wpdb->esc_like( $wpdb->prefix ) . '%'
			)
		);
		if ( $wpdb->last_error ) {
			return [];
		}
		$tables = array_values( array_intersect( $allowed, $names ) );
		wp_cache_set( $key, $tables, 'lionboost', MINUTE_IN_SECONDS );
		return $tables;
	}
}
