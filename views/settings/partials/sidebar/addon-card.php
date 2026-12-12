<?php
/**
 * Dashboard sidebar add-on card template.
 *
 * One markup for every add-on card, rendered from the data filtered by lionboost_dashboard_sidebar_addons.
 *
 * @since 3.24
 *
 * @param array $data {
 *     Card data.
 *
 *     @type string   $id           Unique card identifier.
 *     @type string   $title        Card title.
 *     @type array    $image        {
 *         @type string $src    Image URL, empty for no image.
 *         @type string $alt    Image alternative text, empty when decorative.
 *         @type int    $width  Optional image width.
 *         @type int    $height Optional image height.
 *     }
 *     @type string   $lead         Bold sentence under the image.
 *     @type string   $text         Text following the lead.
 *     @type string[] $list         Benefits shown when the card is expanded. Only <strong> is allowed.
 *     @type string   $button_label Button label.
 *     @type string   $button_url   Button URL. When empty, a <button> is rendered if a class or attributes are given.
 *     @type string   $button_class Optional extra CSS classes for the button.
 *     @type array    $button_attributes Optional HTML attributes of the button, as attribute name => value.
 *     @type bool     $is_external  Whether the button opens an external site in a new tab.
 * }
 */

defined( 'ABSPATH' ) || exit;

$lionboost_card = wp_parse_args(
	$data,
	[
		'id'                => '',
		'title'             => '',
		'image'             => [],
		'lead'              => '',
		'text'              => '',
		'list'              => [],
		'button_label'      => '',
		'button_url'        => '',
		'button_class'      => '',
		'button_attributes' => [],
		'is_external'       => false,
	]
);

$lionboost_card_id    = sanitize_html_class( $lionboost_card['id'] );
$lionboost_card_list  = 'lb-addonCard-list-' . $lionboost_card_id;
$lionboost_card_image = wp_parse_args(
	(array) $lionboost_card['image'],
	[
		'src'    => '',
		'alt'    => '',
		'width'  => 0,
		'height' => 0,
	]
);
?>
<div class="lb-addonCard lb-addonCard--<?php echo esc_attr( $lionboost_card_id ); ?>" id="lb-addonCard-<?php echo esc_attr( $lionboost_card_id ); ?>">
	<?php if ( '' !== $lionboost_card_id && strlen( $lionboost_card_id ) <= 40 ) : // 40 characters is the limit accepted by the dismiss handler. ?>
		<button type="button" class="lb-notice-close lb-icon-close lb-addonCard-close" data-card-id="<?php echo esc_attr( $lionboost_card_id ); ?>"><span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice', 'lionboost' ); ?></span></button>
	<?php endif; ?>
	<h4 class="lb-addonCard-title"><?php echo esc_html( $lionboost_card['title'] ); ?></h4>
	<?php if ( ! empty( $lionboost_card_image['src'] ) ) : ?>
		<img class="lb-addonCard-image" src="<?php echo esc_url( $lionboost_card_image['src'] ); ?>" alt="<?php echo esc_attr( $lionboost_card_image['alt'] ); ?>"<?php echo $lionboost_card_image['width'] && $lionboost_card_image['height'] ? ' width="' . esc_attr( (string) $lionboost_card_image['width'] ) . '" height="' . esc_attr( (string) $lionboost_card_image['height'] ) . '"' : ''; ?>>
	<?php endif; ?>
	<p class="lb-addonCard-text">
		<strong class="lb-addonCard-lead"><?php echo esc_html( $lionboost_card['lead'] ); ?></strong>
		<?php echo esc_html( $lionboost_card['text'] ); ?>
		<?php if ( ! empty( $lionboost_card['list'] ) ) : ?>
			<button type="button" class="lb-addonCard-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $lionboost_card_list ); ?>" data-label-more="<?php esc_attr_e( 'Learn more', 'lionboost' ); ?>" data-label-less="<?php esc_attr_e( 'Show less', 'lionboost' ); ?>"><?php esc_html_e( 'Learn more', 'lionboost' ); ?></button>
		<?php endif; ?>
	</p>
	<?php if ( ! empty( $lionboost_card['list'] ) ) : ?>
		<ul class="lb-addonCard-list" id="<?php echo esc_attr( $lionboost_card_list ); ?>" hidden>
			<?php foreach ( $lionboost_card['list'] as $lionboost_card_item ) : ?>
				<li><?php echo wp_kses( $lionboost_card_item, [ 'strong' => [] ] ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php
	$lionboost_card_button_class = trim( 'lb-button lb-addonCard-button ' . $lionboost_card['button_class'] );
	$lionboost_card_button_attrs = '';

	foreach ( (array) $lionboost_card['button_attributes'] as $lionboost_card_attr => $lionboost_card_value ) {
		$lionboost_card_button_attrs .= ' ' . esc_attr( (string) $lionboost_card_attr ) . '="' . esc_attr( (string) $lionboost_card_value ) . '"';
	}
	?>
	<?php if ( ! empty( $lionboost_card['button_url'] ) ) : ?>
		<a class="<?php echo esc_attr( $lionboost_card_button_class ); ?>" href="<?php echo esc_url( $lionboost_card['button_url'] ); ?>"<?php echo $lionboost_card['is_external'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $lionboost_card['button_label'] ); ?></a>
	<?php elseif ( ! empty( $lionboost_card['button_class'] ) || ! empty( $lionboost_card['button_attributes'] ) ) : ?>
		<button type="button" class="<?php echo esc_attr( $lionboost_card_button_class ); ?>"<?php echo $lionboost_card_button_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped when built above. ?>><?php echo esc_html( $lionboost_card['button_label'] ); ?></button>
	<?php endif; ?>
</div>
