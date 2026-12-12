<?php
/**
 * LionBoost add-on block template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Checkbox Field arguments.
 *
 *     @type string $id          Field identifier.
 *     @type string $label       Add-on label.
 *     @type string $title       Add-on title.
 *     @type string $description Add-on description.
 *     @type string $logo        Add-on logo.
 *     @type string $value       Field value.
 * }
 */

defined( 'ABSPATH' ) || exit;

$lionboost_settings_page = ! empty( $data['settings_page'] ) ? $data['settings_page'] : '';
?>

<fieldset class="lb-fieldsContainer-fieldset">
	<div class="lb-field">
		<div class="lb-flex">
			<h4 class="lb-title3"><?php echo esc_html( $data['label'] ); ?></h4>
			<?php
			$lionboost_default = true;
			// This filter is documented in one-click-addon.php.
			$lionboost_display = apply_filters( 'lionboost_display_input_' . $data['id'], $lionboost_default );

			if ( ! is_bool( $lionboost_display ) ) {
				$lionboost_display = $lionboost_default;
			}

			if ( $lionboost_display ) :
				?>
				<div class="lb-radio lb-radio--reverse">
					<input type="checkbox" id="<?php echo esc_attr( $data['id'] ); ?>" class="" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>]" value="1" <?php checked( $data['value'], 1 ); ?> <?php echo $data['input_attr'];//phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>>
					<label for="<?php echo esc_attr( $data['id'] ); ?>" class="">
						<span data-l10n-active="On" data-l10n-inactive="Off" class="lb-radio-ui"></span>
						<?php esc_html_e( 'Add-on status', 'lionboost' ); ?>
					</label>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="lb-field lb-addon">
		<div class="lb-flex">
			<div class="lb-addon-logo">
				<img src="<?php echo esc_url( $data['logo']['url'] ); ?>" width="<?php echo esc_attr( $data['logo']['width'] ); ?>" height="<?php echo esc_attr( $data['logo']['height'] ); ?>" alt="">
			</div>
			<div class="lb-addon-text">
				<?php if ( ! empty( $data['title'] ) ) : ?>
					<div class="lb-addon-title">
						<?php echo esc_attr( $data['title'] ); ?>
					</div>
				<?php endif; ?>
				<?php if ( ! empty( $data['description'] ) ) : ?>
					<div class="lb-field-description">
						<?php echo $data['description']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
					</div>
				<?php endif; ?>
				<?php if ( ! empty( $data['helper'] ) ) : ?>
					<div class="lb-field-helper">
						<?php echo $data['helper']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
					</div>
				<?php endif; ?>
				<?php if ( $lionboost_settings_page ) : ?>
					<a href="#<?php echo esc_attr( $lionboost_settings_page ); ?>" class="lb-button lb-button--small lb-button--icon lb-button--purple lb-icon-chevron-right lb-toggle-button lb-<?php echo esc_attr( $lionboost_settings_page ); ?>ToggleButton"><?php esc_html_e( 'Modify options', 'lionboost' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</fieldset>
