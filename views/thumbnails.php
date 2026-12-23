<?php
/**
 * Manage Thumbnails screen. Grid and list use the same markup; a class on the panel switches the layout.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only list filters.
$dcme_view   = isset( $_GET['view'] ) && 'list' === $_GET['view'] ? 'list' : 'grid';
$dcme_page   = isset( $_GET['paged'] ) && is_string( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
$dcme_search = isset( $_GET['s'] ) && is_string( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
// phpcs:enable
$dcme_per   = 40;
$dcme_total = DCME_Data::count( 'images' );
$dcme_found = '' === $dcme_search ? $dcme_total : DCME_Data::count( 'images', $dcme_search );
$dcme_args  = array_filter(
	array(
		'view' => $dcme_view,
		's'    => rawurlencode( $dcme_search ),
	)
);
$dcme_views = array(
	'grid' => array( 'grid-view', __( 'Grid view', 'dummy-content-made-easy' ) ),
	'list' => array( 'list-view', __( 'List view', 'dummy-content-made-easy' ) ),
);
?>
<div class="dcme-intro">
	<h1><?php esc_html_e( 'Manage Thumbnails', 'dummy-content-made-easy' ); ?> <span class="dcme-count"><?php echo esc_html( number_format_i18n( $dcme_total ) ); ?></span></h1>
	<p><?php esc_html_e( 'Featured images created for your dummy posts, pages and products. Deleting them here keeps the content itself.', 'dummy-content-made-easy' ); ?></p>
</div>
<?php if ( ! $dcme_total ) : ?>
	<div class="dcme-empty">
		<h2><?php esc_html_e( 'No thumbnails yet', 'dummy-content-made-easy' ); ?></h2>
		<p><?php esc_html_e( 'They appear here when you generate posts, pages or products with the image option on.', 'dummy-content-made-easy' ); ?></p>
	</div>
	<?php
	return;
endif;
?>
<div class="dcme-panel dcme-thumbs is-<?php echo esc_attr( $dcme_view ); ?>" id="dcme-panel-thumbnails" data-panel="thumbnails">
	<div class="dcme-toolbar">
		<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
			<input type="hidden" name="page" value="dcme-thumbnails">
			<input type="hidden" name="view" value="<?php echo esc_attr( $dcme_view ); ?>">
			<label class="screen-reader-text" for="dcme-search-thumbnails"><?php esc_html_e( 'Search', 'dummy-content-made-easy' ); ?></label>
			<input type="search" id="dcme-search-thumbnails" name="s" value="<?php echo esc_attr( $dcme_search ); ?>" placeholder="<?php esc_attr_e( 'Search', 'dummy-content-made-easy' ); ?>">
			<button class="dcme-btn dcme-btn--ghost"><?php esc_html_e( 'Search', 'dummy-content-made-easy' ); ?></button>
		</form>
		<div class="dcme-toolbar__end">
			<div class="dcme-switch" role="group" aria-label="<?php esc_attr_e( 'Change view', 'dummy-content-made-easy' ); ?>">
				<?php foreach ( $dcme_views as $dcme_key => $dcme_item ) : ?>
					<a href="<?php echo esc_url( DCME_Admin::url( 'thumbnails', array( 'view' => $dcme_key ) ) ); ?>" data-view="<?php echo esc_attr( $dcme_key ); ?>" title="<?php echo esc_attr( $dcme_item[1] ); ?>"<?php echo $dcme_key === $dcme_view ? ' aria-current="true"' : ''; ?>><span class="dashicons dashicons-<?php echo esc_attr( $dcme_item[0] ); ?>" aria-hidden="true"></span><span class="screen-reader-text"><?php echo esc_html( $dcme_item[1] ); ?></span></a>
				<?php endforeach; ?>
			</div>
			<?php DCME_Admin::delete_button( array( 'images' ), __( 'Delete all', 'dummy-content-made-easy' ), $dcme_total ); ?>
		</div>
	</div>
	<?php if ( ! $dcme_found ) : ?>
		<div class="dcme-empty"><p><?php esc_html_e( 'No matches.', 'dummy-content-made-easy' ); ?></p></div>
	<?php else : ?>
		<div class="dcme-thumbs__head" aria-hidden="true">
			<span><?php esc_html_e( 'Image', 'dummy-content-made-easy' ); ?></span>
			<span><?php esc_html_e( 'File', 'dummy-content-made-easy' ); ?></span>
			<span><?php esc_html_e( 'Created for', 'dummy-content-made-easy' ); ?></span>
			<span><?php esc_html_e( 'Date', 'dummy-content-made-easy' ); ?></span>
		</div>
		<ul class="dcme-thumbs__items">
			<?php
			foreach ( DCME_Data::page( 'images', $dcme_search, '', 'desc', $dcme_page, $dcme_per ) as $dcme_id ) :
				$dcme_image  = get_post( $dcme_id );
				$dcme_parent = $dcme_image->post_parent ? get_post( $dcme_image->post_parent ) : null;
				$dcme_edit   = $dcme_parent ? get_edit_post_link( $dcme_parent->ID ) : '';
				?>
				<li>
					<a class="dcme-thumbs__image" href="<?php echo esc_url( (string) get_edit_post_link( $dcme_id ) ); ?>" title="<?php echo esc_attr( get_the_title( $dcme_id ) ); ?>"><?php echo wp_get_attachment_image( $dcme_id, 'medium', false, array( 'loading' => 'lazy' ) ); ?></a>
					<div class="dcme-thumbs__file"><strong><?php echo esc_html( get_the_title( $dcme_id ) ); ?></strong><span><?php echo esc_html( wp_basename( (string) get_attached_file( $dcme_id ) ) ); ?></span></div>
					<div class="dcme-thumbs__for">
						<?php if ( $dcme_edit ) : ?>
							<a href="<?php echo esc_url( $dcme_edit ); ?>"><?php echo esc_html( get_the_title( $dcme_parent ) ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $dcme_parent ? get_the_title( $dcme_parent ) : __( 'Deleted content', 'dummy-content-made-easy' ) ); ?>
						<?php endif; ?>
					</div>
					<div class="dcme-thumbs__date"><?php echo esc_html( get_the_date( '', $dcme_image ) ); ?></div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php DCME_Admin::pagination( DCME_Admin::url( 'thumbnails', $dcme_args ), $dcme_page, $dcme_found, $dcme_per ); ?>
	<?php endif; ?>
</div>
