<?php
/**
 * Textarea field with container template.
 *
 * @since 3.22
 *
 * @param array $data {
 *     Checkbox Field arguments.
 *
 *     @type string $id          Field identifier.
 *     @type string $label       Field label.
 *     @type string $value       Field value.
 *     @type string $description Field description.
 *     @type string $helper      Field helper text.
 *     @type string $placeholder Field placeholder.
 * }
 */

defined( 'ABSPATH' ) || exit;

?>

<div class="lb-fieldsContainer <?php echo esc_attr( $data['class'] ); ?>">
	<fieldset class="lb-fieldsContainer-fieldset">
		<div class="lb-field lb-field--textarea"<?php $this->print_attributes( ! empty( $data['parent'] ) ? [ 'data-parent' => $data['parent'] ] : [] ); ?>>
			<?php if ( ! empty( $data['label'] ) ) : ?>
				<label for="<?php echo esc_attr( $data['id'] ); ?>" class="lb-field-description-label"><?php echo wp_kses_post( $data['label'] ); ?></label>
			<?php endif; ?>
			<?php if ( ! empty( $data['description'] ) ) : ?>
				<div class="lb-field-description">
					<?php echo wp_kses_post( $data['description'] ); ?>
				</div>
			<?php endif; ?>
			<div class="lb-textarea">
				<textarea id="<?php echo esc_attr( $data['id'] ); ?>" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>]" placeholder="<?php echo esc_attr( $data['placeholder'] ); ?>"><?php echo esc_textarea( $data['value'] ); ?></textarea>
			</div>
			<?php if ( ! empty( $data['helper'] ) ) : ?>
				<div class="lb-field-description lb-field-description-helper">
					<?php echo wp_kses_post( $data['helper'] ); ?>
				</div>
			<?php endif; ?>
		</div>
	</fieldset>
</div>


