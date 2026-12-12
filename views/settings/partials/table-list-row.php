<?php
/**
 * Generic table list row partial.
 *
 * Renders a single row with any number of columns.
 *
 * @since 3.22
 *
 * @param array $data {
 *     Row data.
 *
 *     @type string $class   Optional. Additional CSS class for the row.
 *     @type array  $columns Array of column data.
 *         @type string $content HTML content for the column.
 *         @type string $class   Optional. Additional CSS class for the column cell.
 *         @type string $type    Optional. Cell type: 'cell' (default), 'actions'. Maps to BEM element.
 * }
 */

defined( 'ABSPATH' ) || exit;

$lionboost_row_classes = 'lb-table-list__row';
if ( ! empty( $data['class'] ) ) {
	$lionboost_row_classes .= ' ' . $data['class'];
}
?>
<div class="<?php echo esc_attr( $lionboost_row_classes ); ?>">
	<?php
	if ( ! empty( $data['columns'] ) ) :
		foreach ( $data['columns'] as $lionboost_column ) :
			$lionboost_cell_type  = ! empty( $lionboost_column['type'] ) ? $lionboost_column['type'] : 'cell';
			$lionboost_cell_class = 'lb-table-list__' . $lionboost_cell_type;
			if ( ! empty( $lionboost_column['class'] ) ) {
				$lionboost_cell_class .= ' ' . $lionboost_column['class'];
			}
			?>
			<div class="<?php echo esc_attr( $lionboost_cell_class ); ?>">
				<?php echo $lionboost_column['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Content is pre-escaped by the caller. ?>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
