<?php
/**
 * Overview tab of the Manage Content screen.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require DCME_DIR . 'views/legacy.php';
$dcme_labels = DCME_Admin::labels();
$dcme_counts = array();
foreach ( DCME_Data::types() as $dcme_type ) {
	$dcme_counts[ $dcme_type ] = DCME_Data::can_delete( $dcme_type ) ? DCME_Data::count( $dcme_type ) : 0;
}
$dcme_help = array(
	'products' => __( 'Generated WooCommerce products and their images.', 'dummy-content-made-easy' ),
	'posts'    => __( 'Generated posts and custom posts, including any in the trash, and their images.', 'dummy-content-made-easy' ),
	'pages'    => __( 'Generated pages, including any in the trash, and their images.', 'dummy-content-made-easy' ),
	'comments' => __( 'Generated comments on any post. Real replies to them are kept.', 'dummy-content-made-easy' ),
	'images'   => __( 'Removes only the images and leaves the posts. Images used as the featured image of real content are kept.', 'dummy-content-made-easy' ),
	'terms'    => __( 'Generated categories, tags and custom terms. Terms still assigned to something are kept.', 'dummy-content-made-easy' ),
	'users'    => __( 'Anything else these users wrote is reassigned to you.', 'dummy-content-made-easy' ),
);
?>
<div class="dcme-section">
	<h2 class="dcme-label"><?php esc_html_e( 'Delete by type', 'dummy-content-made-easy' ); ?></h2>
	<table class="dcme-form dcme-cleanup">
		<?php foreach ( $dcme_counts as $dcme_type => $dcme_count ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $dcme_labels[ $dcme_type ] ); ?> <span class="dcme-count"><?php echo esc_html( number_format_i18n( $dcme_count ) ); ?></span></th>
				<td><p class="description"><?php echo esc_html( $dcme_help[ $dcme_type ] ); ?></p></td>
				<td class="dcme-cleanup__view">
					<?php if ( $dcme_count && 'images' === $dcme_type ) : ?>
						<a href="<?php echo esc_url( DCME_Admin::url( 'thumbnails' ) ); ?>"><?php esc_html_e( 'View', 'dummy-content-made-easy' ); ?></a>
					<?php elseif ( $dcme_count && 'terms' !== $dcme_type ) : ?>
						<a href="<?php echo esc_url( DCME_Admin::url( 'manage', array( 'tab' => $dcme_type ) ) ); ?>" data-open-tab="<?php echo esc_attr( $dcme_type ); ?>"><?php esc_html_e( 'View', 'dummy-content-made-easy' ); ?></a>
					<?php endif; ?>
				</td>
				<td><?php DCME_Admin::delete_button( array( $dcme_type ), __( 'Delete', 'dummy-content-made-easy' ), $dcme_count, 'dcme-delete-' . $dcme_type ); ?></td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>
<div class="dcme-section">
	<h2 class="dcme-label"><?php esc_html_e( 'Delete everything', 'dummy-content-made-easy' ); ?></h2>
	<p class="dcme-text"><?php esc_html_e( 'Removes all of the content above in one go. Your real content stays as it is.', 'dummy-content-made-easy' ); ?></p>
	<?php DCME_Admin::delete_button( array_keys( array_filter( $dcme_counts ) ), __( 'Delete all dummy content', 'dummy-content-made-easy' ), array_sum( $dcme_counts ), 'dcme-delete-all' ); ?>
</div>
