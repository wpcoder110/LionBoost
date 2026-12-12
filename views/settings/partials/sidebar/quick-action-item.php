<?php
/**
 * Dashboard sidebar quick action template.
 *
 * @since 3.24.4
 *
 * @param array $data {
 *     Quick action data.
 *
 *     @type string $id           Action identifier.
 *     @type string $title        Action title.
 *     @type string $description  Action description.
 *     @type string $button_label Button label.
 *     @type string $button_url   Button URL.
 *     @type bool   $disabled     Whether the button is disabled.
 *     @type string $tooltip      Text shown when hovering the disabled button.
 * }
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="lb-quickAction<?php echo ! empty( $data['disabled'] ) ? ' lb-quickAction--disabled' : ''; ?>">
	<h4 class="lb-quickAction-title"><?php echo esc_html( $data['title'] ); ?></h4>
	<?php if ( '' !== $data['description'] ) : ?>
		<p class="lb-quickAction-description"><?php echo esc_html( $data['description'] ); ?></p>
	<?php endif; ?>
	<div class="lb-quickAction-actions">
		<?php if ( ! empty( $data['disabled'] ) ) : ?>
			<button type="button" class="lb-quickAction-button" disabled><?php echo esc_html( $data['button_label'] ); ?></button>
			<?php if ( ! empty( $data['tooltip'] ) ) : ?>
				<div class="lb-tooltip">
					<div class="lb-tooltip-content"><?php echo esc_html( $data['tooltip'] ); ?></div>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<a class="lb-quickAction-button" href="<?php echo esc_url( $data['button_url'] ); ?>"><?php echo esc_html( $data['button_label'] ); ?></a>
		<?php endif; ?>
	</div>
</div>
