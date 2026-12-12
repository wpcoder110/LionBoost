<?php
/**
 * Settings fields with no container template.
 *
 * @since 3.22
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
	<h3 class="lb-title2"><?php echo $data['title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?></h3>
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

<?php $this->render_settings_fields( $data['page'], $data['id'] ); ?>