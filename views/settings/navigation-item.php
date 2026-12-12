<?php
/**
 * Menu item template.
 *
 * @since 3.24
 *
 * @param array $data {
 *     Menu item data.
 *
 *     @type string $id               Menu item identifier.
 *     @type string $title            Menu item title.
 *     @type string $menu_description Menu item summary. Not displayed for sub-items.
 *     @type string $class            Class(es) to apply to the menu item.
 *     @type string $badge            Badge label. Optional.
 *     @type string $url              External URL. When set, the item opens it instead of switching page. Optional.
 *     @type string $target           Link target, used with `url`. Optional.
 *     @type bool   $is_sub           Whether the item is nested in a group. Optional.
 * }
 */

defined( 'ABSPATH' ) || exit;

$lionboost_is_sub    = ! empty( $data['is_sub'] );
$lionboost_is_link   = ! empty( $data['url'] );
$lionboost_href      = $lionboost_is_link ? $data['url'] : '#' . $data['id'];
$lionboost_classes   = 'lb-menuItem' . ( $lionboost_is_sub ? ' lb-menuItem--sub' : '' ) . ( ! empty( $data['class'] ) ? ' ' . $data['class'] : '' );
$lionboost_new_tab   = $lionboost_is_link && '_blank' === ( $data['target'] ?? '' );
$lionboost_rel_attr  = $lionboost_new_tab ? ' rel="noopener noreferrer"' : '';

?>
<a href="<?php echo esc_url( $lionboost_href ); ?>" id="lb-nav-<?php echo esc_attr( $data['id'] ); ?>" class="<?php echo esc_attr( $lionboost_classes ); ?>"<?php echo $lionboost_is_link && ! empty( $data['target'] ) ? ' target="' . esc_attr( $data['target'] ) . '"' : ''; ?><?php echo $lionboost_rel_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static strings. ?>>
	<?php if ( $lionboost_is_sub ) : ?>
		<?php echo esc_html( $data['title'] ); ?>
		<?php if ( $lionboost_new_tab ) : ?>
			<span class="lb-menuItem-external" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'lionboost' ); ?></span>
		<?php endif; ?>
	<?php else : ?>
		<span class="lb-menuItem-icon" aria-hidden="true"></span>
		<span class="lb-menuItem-text">
			<span class="lb-menuItem-title">
				<?php echo esc_html( $data['title'] ); ?>
				<?php if ( $lionboost_new_tab ) : ?>
					<span class="lb-menuItem-external" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'lionboost' ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $data['badge'] ) ) : ?>
					<span class="lb-badge lb-badge--new"><?php echo esc_html( $data['badge'] ); ?></span>
				<?php endif; ?>
			</span>
			<span class="lb-menuItem-description"><?php echo esc_html( $data['menu_description'] ); ?></span>
		</span>
	<?php endif; ?>
</a>
