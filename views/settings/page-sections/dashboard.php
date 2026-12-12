<?php
/**
 * Dashboard section template.
 *
 * @since 3.0
 *
 * @param array {
 *     Section arguments.
 *
 *     @type string $id    Page section identifier.
 *     @type string $title Page section title.
 * }
 */

defined( 'ABSPATH' ) || exit;

$lionboost_manual_preload   = (bool) get_lionboost_option( 'manual_preload', false );
$lionboost_boxes            = get_user_meta( get_current_user_id(), 'lionboost_boxes', true );
$lionboost_box_is_dismissed = in_array( 'lionboost_activation_notice', (array) $lionboost_boxes, true );
$lionboost_hero_title       = __( 'Congratulations!', 'lionboost' );
$lionboost_title            = esc_html__( 'LionBoost is now activated and already working for you.', 'lionboost' )
	. '<br>'
	. esc_html__( 'Your website should be loading faster now!', 'lionboost' );
$lionboost_hero_description = esc_html__( 'To guarantee fast websites, LionBoost automatically applies 80% of web performance best practices.', 'lionboost' )
	. '<br>'
	. esc_html__( 'We also enable options that provide immediate benefits to your website.', 'lionboost' );
?>
<div id="<?php echo esc_attr( $data['id'] ); ?>" class="lb-Page">
	<div class="lb-Page-row lb-Dashboard">
		<div class="lb-Page-col lb-Dashboard-main">
		<?php
		if ( ! $lionboost_box_is_dismissed ) :
			?>
		<div class="lb-Dashboard-main-notice">
			<div class="lb-notice">
				<div class="lb-notice-container">
					<div class="lb-notice-supTitle"><?php echo esc_html( $lionboost_hero_title ); ?></div>
					<h2 class="lb-notice-title">
						<?php echo wp_kses( $lionboost_title, [ 'br' => [] ] ); ?>
					</h2>
					<div class="lb-notice-description">
						<?php echo wp_kses( $lionboost_hero_description, [ 'br' => [] ] ); ?>
					</div>
					<a id="lb-congratulations-notice" class="lb-notice-close lb-icon-close lionboost-dismiss" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lionboost_ignore&box=lionboost_activation_notice' ), 'lionboost_ignore_lionboost_activation_notice' ) ); ?>"><span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice', 'lionboost' ); ?></span></a>
				</div>
			</div>
		</div>
			<?php
			// Mark the banner as seen on first render so it never shows again, even if it wasn't dismissed.
			lionboost_dismiss_box( 'lionboost_activation_notice' );
		endif;
		?>
		<div class="lb-sectionHeader">
			<h2 class="lb-title1 lb-icon-home"><?php echo esc_html( $data['title'] ); ?></h2>
		</div>

		<?php
			/**
			 * Fires before displaying the dashboard tab content
			 *
			 * @since 3.7.4
			 */
			do_action( 'lionboost_before_dashboard_content' );
		?>
			<?php
			/**
			 * Fires in the main column of the dashboard tab content.
			 *
			 * @since 3.24
			 */
			do_action( 'lionboost_dashboard_content' );
			?>
		</div>

		<?php $lionboost_dashboard_sidebar = $this->get_dashboard_sidebar(); ?>
		<?php if ( '' !== $lionboost_dashboard_sidebar ) : ?>
		<aside class="lb-Dashboard-sidebar">
			<?php echo $lionboost_dashboard_sidebar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in its own view. ?>
		</aside>
		<?php endif; ?>
	</div>
</div>
