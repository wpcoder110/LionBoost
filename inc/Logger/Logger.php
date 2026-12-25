<?php
namespace LionBoost\Logger;

/** Diagnostics are limited to totals for the last request. No messages or context are persisted. */
class Logger {
	private static $counts = [];

	public static function debug_enabled(): bool {
		if ( ! function_exists( 'did_action' ) || ! did_action( 'plugins_loaded' ) || ! function_exists( 'get_option' ) ) {
			return false;
		}
		return defined( 'LIONBOOST_DEBUG' ) ? (bool) LIONBOOST_DEBUG : (bool) get_option( 'lionboost_debug', false );
	}

	private static function record( string $level ): void {
		if ( ! self::debug_enabled() ) {
			return;
		}
		if ( ! self::$counts ) {
			add_action( 'shutdown', [ self::class, 'save_counts' ], 20 );
		}
		self::$counts[ $level ] = ( self::$counts[ $level ] ?? 0 ) + 1;
	}

	public static function save_counts(): void {
		if ( self::$counts && self::debug_enabled() ) {
			update_option( 'lionboost_diagnostics', self::$counts, false );
		}
	}

	public static function debug( $message, array $context = [] ) {
		self::record( 'debug' );
	}

	public static function info( $message, array $context = [] ) {
		self::record( 'info' );
	}

	public static function notice( $message, array $context = [] ) {
		self::record( 'notice' );
	}

	public static function warning( $message, array $context = [] ) {
		self::record( 'warning' );
	}

	public static function error( $message, array $context = [] ) {
		self::record( 'error' );
	}

	public static function critical( $message, array $context = [] ) {
		self::record( 'critical' );
	}

	public static function alert( $message, array $context = [] ) {
		self::record( 'alert' );
	}

	public static function emergency( $message, array $context = [] ) {
		self::record( 'emergency' );
	}

	public static function enable_debug() {
		update_option( 'lionboost_debug', 1, false );
	}

	public static function disable_debug() {
		delete_option( 'lionboost_debug' );
		self::delete_log_file();
	}

	public static function delete_log_file() {
		self::$counts = [];
		return delete_option( 'lionboost_diagnostics' );
	}

	public static function get_log_file_contents(): string {
		$lines = [];
		foreach ( (array) get_option( 'lionboost_diagnostics', [] ) as $level => $count ) {
			$lines[] = sanitize_key( $level ) . ' ' . absint( $count );
		}
		return implode( "\n", $lines );
	}

	public static function get_log_file_stats(): array {
		return [
			'bytes'   => size_format( strlen( self::get_log_file_contents() ) ),
			'entries' => array_sum( (array) get_option( 'lionboost_diagnostics', [] ) ),
		];
	}

	public static function get_thread_id(): string {
		static $id;
		if ( ! $id ) {
			$id = bin2hex( random_bytes( 8 ) );
		}
		return $id;
	}
}
