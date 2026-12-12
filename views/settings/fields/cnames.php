<?php
/**
 * CNAMES template.
 *
 * @since 3.0
 */

defined( 'ABSPATH' ) || exit;

$lionboost_cnames      = get_lionboost_option( 'cdn_cnames', [] );
$lionboost_cnames_zone = get_lionboost_option( 'cdn_zone', [] );

/**
 * Filters the fields to be disabled for the CDN section.
 *
 * @since  3.12.1
 *
 * @param bool $alter Input should be altered.
 */
$lionboost_disable_input_alt = wpm_apply_filters_typed( 'boolean', 'lionboost_disable_cdn_option_change', false );
?>
<div class="lb-field <?php echo $lionboost_disable_input_alt ? 'lb-isDisabled' : ''; ?>">
	<div class="lb-field-description-label">
		<?php echo $data['label']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
	</div>
	<?php if ( ! empty( $data['description'] ) ) : ?>
		<div class="lb-field-description">
			<?php echo $data['description']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
		</div>
	<?php endif; ?>
	<div id="lb-cnames-list">
	<?php
	if ( $lionboost_cnames ) :
		foreach ( $lionboost_cnames as $key => $url ) : // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
			?>
				<div class="lb-multiple">
					<div class="lb-text">
							<input type="text" name="lionboost_settings[cdn_cnames][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $url ); ?>" placeholder="cdn.example.com" <?php echo $lionboost_disable_input_alt ? 'disabled' : ''; ?> />
						</div>
					<div class="lb-select">
						<select name="lionboost_settings[cdn_zone][<?php echo esc_attr( $key ); ?>]" <?php echo $lionboost_disable_input_alt ? 'disabled' : ''; ?> >
							<option value="all" <?php selected( $lionboost_cnames_zone[ $key ], 'all' ); ?>><?php esc_html_e( 'For All Files', 'lionboost' ); ?></option>
							<option value="css" <?php selected( $lionboost_cnames_zone[ $key ], 'css' ); ?>><?php esc_html_e( 'For CSS', 'lionboost' ); ?></option>
							<?php
							/**
							 * Controls the inclusion of images option for the CDN dropdown
							 *
							 * @since 2.10.7
							 * @author Remy Perona
							 *
							 * @param bool $allow true to add the option, false otherwise.
							 */
							if ( wpm_apply_filters_typed( 'boolean', 'lionboost_allow_cdn_images', true ) ) :
								?>
								<option value="images" <?php selected( $lionboost_cnames_zone[ $key ], 'images' ); ?>><?php esc_html_e( 'For Images', 'lionboost' ); ?></option>
							<?php endif; ?>
							<option value="js" <?php selected( $lionboost_cnames_zone[ $key ], 'js' ); ?>><?php esc_html_e( 'For JavaScript', 'lionboost' ); ?></option>
							<option value="css_and_js" <?php selected( $lionboost_cnames_zone[ $key ], 'css_and_js' ); ?>><?php esc_html_e( 'For CSS & JavaScript', 'lionboost' ); ?></option>
						</select>
					</div>
					<?php if ( ! $lionboost_disable_input_alt ) : ?>
						<button class="lb-multiple-close hide-if-no-js"></button>
					<?php endif ?>
				</div>
			<?php
		endforeach;
	endif;
	?>
	</div>
	<div id="lb-cname-model" class="lb-isHidden">
		<div class="lb-multiple">
			<div class="lb-text">
				<input type="text" name="lionboost_settings[cdn_cnames][]" placeholder="<?php esc_attr_e( 'Enter a page URL: cdn.example.com', 'lionboost' ); ?>" />
			</div>
			<div class="lb-select">
				<select name="lionboost_settings[cdn_zone][]">
					<option value="all"><?php esc_html_e( 'For All Files', 'lionboost' ); ?></option>
					<option value="css"><?php esc_html_e( 'For CSS', 'lionboost' ); ?></option>
					<?php
					/**
					 * Controls the inclusion of images option for the CDN dropdown
					 *
					 * @since 2.10.7
					 * @author Remy Perona
					 *
					 * @param bool $allow true to add the option, false otherwise.
					 */
					if ( wpm_apply_filters_typed( 'boolean', 'lionboost_allow_cdn_images', true ) ) :
						?>
					<option value="images"><?php esc_html_e( 'For Images', 'lionboost' ); ?></option>
					<?php endif; ?>
					<option value="js"><?php esc_html_e( 'For JavaScript', 'lionboost' ); ?></option>
					<option value="css_and_js"><?php esc_html_e( 'For CSS & JavaScript', 'lionboost' ); ?></option>
				</select>
			</div>
			<button class="lb-multiple-close hide-if-no-js"></button>
		</div>
	</div>
	<?php if ( ! $lionboost_disable_input_alt ) : ?>
		<button class='lb-button lb-button--purple lb-icon-plus lb-button--addMulti'>
			<?php esc_html_e( 'Add CNAME', 'lionboost' ); ?>
		</button>
	<?php endif ?>
</div>
