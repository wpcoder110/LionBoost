<?php
/**
 * Select field template.
 *
 * @param array $data {
 *     Radio buttons  arguments.
 *
 *     @type string $id              Field identifier.
 *     @type string $label           Field label.
 *     @type string $container_class Field container class.
 *     @type string $value           Field value.
 *     @type string $description     Field description.
 *     @type array $items            Exclusion list.
 *     @type array $items            Exclusion list.
 *     @type array $lionboost_scripts Script exclusion list.
 *     @type array $lionboost_themes Theme exclusion list.
 *     @type array $lionboost_plugins Plugin exclusion list.
 *     @type array $lionboost_textarea Textarea exclusion list.
 *     @type array $lionboost_select_exclusions Selected exclusion list values.
 *     @type array $lionboost_state Currently exclusion list.
 *     @type array  $options {
 *          Option options.
 *
 *          @type string $description Option value.
 *          @type string $label Option label.
 *          @type array  $sub_fields fields to show when option is selected.
 *     }
 * }
 * @since 3.10
 */

defined( 'ABSPATH' ) || exit;
?>

<div id='<?php echo esc_attr( $data['id'] ); ?>' class="lb-field lb-multiple-select lb-field--categorizedmultiselect <?php echo esc_attr( $data['container_class'] ); ?>" data-default="<?php echo ( ! empty( $data['default'] ) ? 'lb-radio-' . esc_attr( $data['default'] ) : '' ); ?>" <?php echo $data['parent']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $data['parent'] escaped with esc_attr. ?>>
	<div class="lb-field-description-label"><?php echo esc_html( $data['label'] ); ?></div>
	<div class="lb-field-description">
		<p>
			<?php
			echo esc_html( $data['description'] );
			?>
		</p>
		<?php if ( ! empty( $data['sub_description'] ) ) { ?>
			<p>
				<?php
				echo esc_html( $data['sub_description'] );
				?>
			</p>
		<?php } ?>
	</div>

	<div class="lb-subsection">
		<?php if ( $data['items']['third_parties']['has_subcats'] ) : ?>
		<div class="lb-field-description-label lb-mt-2"><?php echo esc_html( __( '3rd parties', 'lionboost' ) ); ?></div>
			<?php
		endif;
		foreach ( $data['items']['third_parties'] as $lionboost_item_key => $lionboost_item ) {
			if ( 'has_subcats' === $lionboost_item_key || empty( $lionboost_item['items'] ) ) {
				continue;
			}
			?>
			<div class="lb-list" id="lb_djs_oneclick_exclusions_<?php echo esc_attr( $lionboost_item_key ); ?>">
				<div class="lb-list-header">
					<div class="lb-list-header-data">
						<img src="<?php echo esc_url( LIONBOOST_ASSETS_IMG_URL . $lionboost_item['svg-icon'] . '.svg' ); ?>" />
						<span class="lb-multiple-select-title">
							<?php echo esc_html( $lionboost_item['title'] ); ?>
						</span>
						<span class="lb-badge-counter"><span></span></span>
					</div>
					<div class="lb-list-header-arrow">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" height="100%" width="100%"><path d="M233.4 105.4c12.5-12.5 32.8-12.5 45.3 0l192 192c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L256 173.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l192-192z"/></svg>
					</div>
				</div>
				<div class="lb-list-body">
					<ul>
						<li>
							<div class="lb-checkbox lb-select-all">
								<input class="lb-main-checkbox" type="checkbox" />
								<label>
									<span>
										<?php echo esc_html( __( 'Select all', 'lionboost' ) ); ?>
									</span>
								</label>
							</div>
						</li>
						<?php
						foreach ( $lionboost_item['items'] as $lionboost_oneitem ) {
							?>
							<li>
								<div class="lb-checkbox">
									<input type="checkbox" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>][]"
										value='<?php echo esc_attr( $lionboost_oneitem['id'] ); ?>'
										<?php echo checked( in_array( $lionboost_oneitem['id'], $data['selected'], true ) ); ?> />
									<label>
										<?php if ( ! empty( $lionboost_oneitem['icon'] ) ) { ?>
										<img src="<?php echo esc_url( $lionboost_oneitem['icon'] ); ?>"/>
										<?php } ?>
										<?php echo esc_attr( $lionboost_oneitem['title'] ); ?>
									</label>
								</div>
							</li>
							<?php
						}
						?>
					</ul>
				</div>
			</div>
			<?php
		}
		unset( $lionboost_item_key, $lionboost_item, $lionboost_oneitem );
		if ( $data['items']['wordpress']['has_subcats'] ) :
			?>
		<div class="lb-field-description-label lb-mt-2"><?php echo esc_html( __( 'WordPress', 'lionboost' ) ); ?></div>
			<?php
		endif;
		foreach ( $data['items']['wordpress'] as $lionboost_item_key => $lionboost_item ) {
			if ( 'has_subcats' === $lionboost_item_key || empty( $lionboost_item['items'] ) ) {
				continue;
			}
			?>
			<div class="lb-list" id="lb_djs_oneclick_exclusions_<?php echo esc_attr( $lionboost_item_key ); ?>">
				<div class="lb-list-header">
					<div class="lb-list-header-data">
						<img src="<?php echo esc_url( LIONBOOST_ASSETS_IMG_URL . $lionboost_item['svg-icon'] . '.svg' ); ?>" />
						<span class="lb-multiple-select-title">
							<?php echo esc_html( $lionboost_item['title'] ); ?>
						</span>
						<span class="lb-badge-counter"><span></span></span>
					</div>
					<div class="lb-list-header-arrow">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" height="100%" width="100%"><path d="M233.4 105.4c12.5-12.5 32.8-12.5 45.3 0l192 192c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L256 173.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l192-192z"/></svg>
					</div>
				</div>
				<div class="lb-list-body">
					<ul>
						<li>
							<div class="lb-checkbox lb-select-all">
								<input class="lb-main-checkbox" type="checkbox" />
								<label>
									<span>
										<?php echo esc_html( __( 'Select all', 'lionboost' ) ); ?>
									</span>
								</label>
							</div>
						</li>
						<?php
						foreach ( $lionboost_item['items'] as $lionboost_oneitem ) {
							?>
							<li>
								<div class="lb-checkbox">
									<input type="checkbox" name="lionboost_settings[<?php echo esc_attr( $data['id'] ); ?>][]"
										value='<?php echo esc_attr( $lionboost_oneitem['id'] ); ?>'
										<?php echo checked( in_array( $lionboost_oneitem['id'], $data['selected'], true ) ); ?> />
									<label>
										<?php if ( ! empty( $lionboost_oneitem['icon'] ) ) { ?>
										<img src="<?php echo esc_url( $lionboost_oneitem['icon'] ); ?>"/>
										<?php } ?>
										<?php echo esc_attr( $lionboost_oneitem['title'] ); ?>
									</label>
								</div>
							</li>
							<?php
						}
						?>
					</ul>
				</div>
			</div>
			<?php
		}
		unset( $lionboost_item_key, $lionboost_item, $lionboost_oneitem );
		?>
	</div>
</div>
