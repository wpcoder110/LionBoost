<?php
/**
 * One-click add-on block template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Checkbox Field arguments.
 *
 * @type string $id Field identifier.
 * @type string $label Add-on label.
 * @type string $title Add-on title.
 * @type string $description Add-on description.
 * @type string $logo Add-on logo URL.
 * @type string $value Field value.
 * }
 */

defined( 'ABSPATH' ) || exit;

?>
<fieldset class="lb-fieldsContainer-fieldset">

	<div class="add-on-container <?php echo esc_attr( $data['container_class'] ); ?>">
		<div class="lb-field">
			<div class="lb-flex">
				<h4 class="lb-title3"><?php echo esc_html( $data['label'] ); ?></h4>
				<?php
				/**
				 * Filters the display of the input
				 *
				 * @since 3.0
				 * @author Remy Perona
				 *
				 * @param bool $display True to display, false otherwise.
				 */
				if ( apply_filters( 'lionboost_display_input_' . $data['id'], true ) ) :
					?>
					<div class="lb-radio lb-radio--reverse">
						<input type="checkbox" id="<?php echo esc_attr( $data['id'] ); ?>" class="" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>]" value="1" <?php checked( $data['value'], 1 ); ?> <?php echo $data['input_attr'];//phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>>
						<label for="<?php echo esc_attr( $data['id'] ); ?>" class="">
							<span data-l10n-active="On" data-l10n-inactive="Off" class="lb-radio-ui"></span>
							<?php if ( empty( $data['hide_status_label'] ) ) : ?>
								<?php esc_html_e( 'Add-on status', 'lionboost' ); ?>
							<?php else : ?>
								<span class="screen-reader-text"><?php esc_html_e( 'Add-on status', 'lionboost' ); ?></span>
							<?php endif; ?>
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
				</div>
			</div>
		</div>
	</div>
</fieldset>
