<?php
/**
 * Text template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Checkbox Field arguments.
 *
 *     @type string $id              Field identifier.
 *     @type string $parent          Parent field identifier.
 *     @type string $label           Field label.
 *     @type string $container_class Field container class.
 *     @type string $value           Field value.
 *     @type string $description     Field description.
 *     @type string $input_attr      Attributes for the input field.
 * }
 */

defined( 'ABSPATH' ) || exit;

?>

<div class="lb-field lb-field--text <?php echo esc_attr( $data['container_class'] ); ?>">
	<div class="lb-text">
		<?php if ( ! empty( $data['description'] ) ) : ?>
		<div class="lb-flex">
			<label for="<?php echo esc_attr( $data['id'] ); ?>"><?php echo esc_html( $data['label'] ); ?></label>
			<div class="lb-field-description">
				<?php echo wp_kses_post( $data['description'] ); ?>
			</div>
		</div>
		<?php else : ?>
			<label for="<?php echo esc_attr( $data['id'] ); ?>"><?php echo esc_html( $data['label'] ); ?></label>
		<?php endif; ?>
		<input type="text" id="<?php echo esc_attr( $data['id'] ); ?>" class="" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>]" value="<?php echo esc_attr( $data['value'] ); ?>"<?php $this->print_attributes( $data['input_attr'] ?? [] ); ?>>
		<?php if ( ! empty( $data['helper'] ) ) : ?>
		<div class="lb-field-description lb-field-description-helper">
			<?php echo wp_kses_post( $data['helper'] ); ?>
		</div>
		<?php endif; ?>
	</div>
</div>
