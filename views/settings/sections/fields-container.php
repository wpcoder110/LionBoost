<?php
/**
 * Settings fields container template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Fields container data.
 *
 *     @type string $id          Section identifier.
 *     @type string $title       Section title.
 *     @type string $description Section description.
 *     @type string $class       Section classes.
 *     @type string $helper      Section helper text.
 *     @type string $help        Data to pass to beacon.
 *     @type string $page        Page section identifier.
 * }
 */

defined( 'ABSPATH' ) || exit;

$lionboost_track_context = [
	'page_cdn' => 'Content Delivery',
][ $data['page'] ] ?? 'Settings';

?>


<div class="lb-optionHeader <?php echo esc_attr( $data['class'] ); ?>">
	<h3 class="lb-title2"><?php echo esc_html( $data['title'] ); ?></h3>
	<?php
	if ( ! empty( $data['help'] ) ) {
		$this->render_parts_with_data(
			'need-help',
			[
				'url'     => $data['help']['url'],
				'context' => $lionboost_track_context,
				'page'    => $data['page_title'],
				'section' => $data['title'],
			]
		);
	}
	?>
</div>

<div class="lb-fieldsContainer <?php echo esc_attr( $data['class'] ); ?>">
	<div class="lb-fieldsContainer-description">
		<?php echo $data['description']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
	</div>

	<fieldset class="lb-fieldsContainer-fieldset">
		<?php $this->render_settings_fields( $data['page'], $data['id'] ); ?>
	</fieldset>

	<?php if ( ! empty( $data['helper'] ) ) : ?>
		<?php if ( is_array( $data['helper'] ) ) : ?>
				<?php foreach ( $data['helper'] as $lionboost_helper ) : ?>
						<div class="lb-fieldsContainer-helper lb-icon-important">
							<?php echo $lionboost_helper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
						</div>
				<?php endforeach; ?>
		<?php else : ?>
			<div class="lb-fieldsContainer-helper lb-icon-important">
				<?php echo $data['helper']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</div>
