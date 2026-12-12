<?php
/**
 * Cache lifespan block template.
 *
 * @since 3.0
 */

defined( 'ABSPATH' ) || exit;

$lionboost_purge_interval = get_lionboost_option( 'purge_cron_interval', 10 );
$lionboost_purge_unit     = get_lionboost_option( 'purge_cron_unit', 'HOUR_IN_SECONDS' );

?>

<div class="lb-field--cache">
	<div class="lb-field-description-label">
		<?php echo $data['label']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
	</div>
	<?php if ( ! empty( $data['description'] ) ) : ?>
	<div class="lb-field-description">
		<?php echo $data['description']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
	</div>
	<?php endif; ?>
	<div class="lb-field lb-field--text lb-field--number">
		<div class="lb-text lb-text--number">
			<label for="purge_cron_interval" class="screen-reader-text"><?php esc_html_e( 'Clear cache after', 'lionboost' ); ?></label>
			<input type="number" min="0" id="purge_cron_interval" name="lionboost_settings[purge_cron_interval]" value="<?php echo esc_attr( $lionboost_purge_interval ); ?>">
		</div>
	</div>
	<div class="lb-field lb-field--select">
		<div class="lb-select">
			<select id="purge_cron_unit" name="lionboost_settings[purge_cron_unit]">
			<?php foreach ( $data['choices'] as $value => $label ) : // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $value, $lionboost_purge_unit ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
			</select>
		</div>
	</div>
</div>
