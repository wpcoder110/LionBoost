<?php
/**
 * Menu template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Array of menu entries.
 *
 *     @type string  $type             Entry type: `item` for a standalone link, `group` for a collapsible parent.
 *     @type string  $id               Menu entry identifier.
 *     @type string  $title            Menu entry title.
 *     @type string  $menu_description Menu entry summary.
 *     @type string  $class            Class(es) to apply to the menu item.
 *     @type array[] $children         Items nested under a group.
 * }
 */

defined( 'ABSPATH' ) || exit;

foreach ( $data as $lionboost_entry ) {
	if ( 'group' !== $lionboost_entry['type'] ) {
		echo $this->generate( 'navigation-item', $lionboost_entry ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view.
		continue;
	}
	?>
	<div class="lb-menuGroup">
		<button type="button" id="lb-nav-group-<?php echo esc_attr( $lionboost_entry['id'] ); ?>" class="lb-menuGroup-trigger" aria-expanded="false" aria-controls="lb-nav-group-<?php echo esc_attr( $lionboost_entry['id'] ); ?>-items">
			<span class="lb-menuItem-icon" aria-hidden="true"></span>
			<span class="lb-menuItem-text">
				<span class="lb-menuItem-title"><?php echo esc_html( $lionboost_entry['title'] ); ?></span>
				<span class="lb-menuItem-description"><?php echo esc_html( $lionboost_entry['menu_description'] ); ?></span>
			</span>
			<span class="lb-menuGroup-chevron" aria-hidden="true"></span>
		</button>
		<div class="lb-menuGroup-items" id="lb-nav-group-<?php echo esc_attr( $lionboost_entry['id'] ); ?>-items">
			<div class="lb-menuGroup-list">
				<?php
				foreach ( $lionboost_entry['children'] as $lionboost_child ) {
					echo $this->generate( 'navigation-item', $lionboost_child + [ 'is_sub' => true ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view.
				}
				?>
			</div>
		</div>
	</div>
	<?php
}
