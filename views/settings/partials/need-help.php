<?php
/**
 * "Need Help?" link of a settings section header. Opens the LionBoost documentation.
 *
 * @param array $data {
 *     Link data.
 *
 *     @type string|null $url        Help URL. Nothing is printed without one.
 *     @type string      $class      Optional. Extra CSS classes.
 *     @type array       $attributes Optional. Extra attributes, as name => value.
 * }
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $data['url'] ) ) {
	return;
}

$lionboost_need_help_classes = trim( 'lb-infoAction lb-infoAction--help lb-icon-help ' . ( $data['class'] ?? '' ) );
?>
<a href="<?php echo esc_url( $data['url'] ); ?>" target="_blank" rel="noopener noreferrer"
<?php foreach ( $data['attributes'] ?? [] as $lionboost_need_help_name => $lionboost_need_help_value ) : ?>
	<?php echo esc_attr( $lionboost_need_help_name ); ?>="<?php echo esc_attr( $lionboost_need_help_value ); ?>"
<?php endforeach; ?>
	class="<?php echo esc_attr( $lionboost_need_help_classes ); ?>"><?php esc_html_e( 'Need Help?', 'lionboost' ); ?></a>
