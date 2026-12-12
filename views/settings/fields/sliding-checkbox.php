<?php
/**
 * Sliding checkbox template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Checkbox Field arguments.
 *
 *     @type string $id          Field identifier.
 *     @type string $label       Field label.
 *     @type string $value       Field value.
 *     @type string $description Field description.
 * }
 */

defined( 'ABSPATH' ) || exit;

?>

<div class="lb-field lb-field--radio <?php echo esc_attr( $data['container_class'] ); ?>">
	<div class="lb-radio">
		<input type="checkbox" id="<?php echo esc_attr( $data['id'] ); ?>" class="" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>]" value="1" <?php checked( $data['value'], 1 ); ?>>
		<label for="<?php echo esc_attr( $data['id'] ); ?>" class="">
			<span data-l10n-active="On"
				data-l10n-inactive="Off" class="lb-radio-ui"></span>
			<?php echo esc_html( $data['label'] ); ?>
		</label>
	</div>

	<?php if ( ! empty( $data['description'] ) ) : ?>
		<div class="lb-field-description">
			<?php echo $data['description']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
		</div>
	<?php endif; ?>
</div>
