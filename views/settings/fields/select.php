<?php
/**
 * Select field template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Checkbox Field arguments.
 *
 *     @type string $id              Field identifier.
 *     @type string $label           Field label.
 *     @type string $container_class Field container class.
 *     @type string $value           Field value.
 *     @type string $description     Field description.
 *     @type array  $choices {
 *          Option choices.
 *
 *          @type string $value Option value.
 *          @type string $label Option label.
 *     }
 * }
 */

defined( 'ABSPATH' ) || exit;

?>

<div class="lb-field lb-field--select <?php echo esc_attr( $data['container_class'] ); ?>"<?php $this->print_attributes( ! empty( $data['parent'] ) ? [ 'data-parent' => $data['parent'] ] : [] ); ?>>
	<div class="lb-select">
		<select id="<?php echo esc_attr( $data['id'] ); ?>" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>]"<?php $this->print_attributes( $data['input_attr'] ?? [] ); ?>>
		<?php foreach ( $data['choices'] as $value => $label ) : // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $value, $data['value'] ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
		</select>
		<label for="<?php echo esc_attr( $data['id'] ); ?>"><?php echo esc_html( $data['label'] ); ?></label>
	</div>

	<?php if ( ! empty( $data['tooltip'] ) ) { ?>
		<div class="lb-tooltip">
			<div class="lb-tooltip-content">
				<?php echo esc_html( $data['tooltip'] ); ?>
			</div>
		</div>
	<?php } ?>

	<?php if ( ! empty( $data['description'] ) ) : ?>
		<div class="lb-field-description">
			<?php echo wp_kses_post( $data['description'] ); ?>
		</div>
	<?php endif; ?>
</div>
