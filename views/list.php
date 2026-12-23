<?php
/**
 * Searchable, sortable list for one tab of generated users, posts, pages, comments or products.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dcme_list   = $dcme_type;
$dcme_search = '';
$dcme_by     = '';
$dcme_order  = 'desc';
$dcme_page   = 1;
if ( $dcme_list === $dcme_active ) { // Search, sorting and page number in the URL belong to the open tab only.
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only list filters.
	$dcme_search = isset( $_GET['s'] ) && is_string( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$dcme_by     = isset( $_GET['orderby'] ) && is_string( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : '';
	$dcme_order  = isset( $_GET['order'] ) && 'asc' === $_GET['order'] ? 'asc' : 'desc';
	$dcme_page   = isset( $_GET['paged'] ) && is_string( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	// phpcs:enable
}

$dcme_per   = 20;
$dcme_all   = DCME_Data::count( $dcme_list );
$dcme_found = '' === $dcme_search ? $dcme_all : DCME_Data::count( $dcme_list, $dcme_search );
$dcme_ids   = DCME_Data::page( $dcme_list, $dcme_search, $dcme_by, $dcme_order, $dcme_page, $dcme_per );
$dcme_sort  = DCME_Data::sortable( $dcme_list );
$dcme_cols  = array(
	'users'    => array(
		'name'  => __( 'Name', 'dummy-content-made-easy' ),
		'email' => __( 'Email', 'dummy-content-made-easy' ),
		'role'  => __( 'Role', 'dummy-content-made-easy' ),
	),
	'posts'    => array(
		'title'  => __( 'Title', 'dummy-content-made-easy' ),
		'type'   => __( 'Post type', 'dummy-content-made-easy' ),
		'status' => __( 'Status', 'dummy-content-made-easy' ),
		'date'   => __( 'Date', 'dummy-content-made-easy' ),
	),
	'pages'    => array(
		'title'  => __( 'Title', 'dummy-content-made-easy' ),
		'status' => __( 'Status', 'dummy-content-made-easy' ),
		'date'   => __( 'Date', 'dummy-content-made-easy' ),
	),
	'comments' => array(
		'author'  => __( 'Author', 'dummy-content-made-easy' ),
		'comment' => __( 'Comment', 'dummy-content-made-easy' ),
		'post'    => __( 'Posted on', 'dummy-content-made-easy' ),
		'date'    => __( 'Date', 'dummy-content-made-easy' ),
	),
	'products' => array(
		'title'  => __( 'Name', 'dummy-content-made-easy' ),
		'price'  => __( 'Price', 'dummy-content-made-easy' ),
		'status' => __( 'Status', 'dummy-content-made-easy' ),
		'date'   => __( 'Date', 'dummy-content-made-easy' ),
	),
)[ $dcme_list ];

if ( ! $dcme_all ) {
	?>
	<div class="dcme-empty">
		<h2><?php esc_html_e( 'Nothing here yet', 'dummy-content-made-easy' ); ?></h2>
		<p><?php esc_html_e( 'Create some on the Generate Content screen.', 'dummy-content-made-easy' ); ?></p>
	</div>
	<?php
	return;
}
$dcme_args = array_filter(
	array(
		'tab'     => $dcme_list,
		's'       => rawurlencode( $dcme_search ),
		'orderby' => $dcme_by,
		'order'   => $dcme_by ? $dcme_order : '',
	)
);
?>
<div class="dcme-toolbar">
	<form method="get">
		<input type="hidden" name="page" value="dcme-manage">
		<input type="hidden" name="tab" value="<?php echo esc_attr( $dcme_list ); ?>">
		<label class="screen-reader-text" for="dcme-search-<?php echo esc_attr( $dcme_list ); ?>"><?php esc_html_e( 'Search', 'dummy-content-made-easy' ); ?></label>
		<input type="search" id="dcme-search-<?php echo esc_attr( $dcme_list ); ?>" name="s" value="<?php echo esc_attr( $dcme_search ); ?>" placeholder="<?php esc_attr_e( 'Search', 'dummy-content-made-easy' ); ?>">
		<button class="dcme-btn dcme-btn--ghost"><?php esc_html_e( 'Search', 'dummy-content-made-easy' ); ?></button>
	</form>
	<?php DCME_Admin::delete_button( array( $dcme_list ), __( 'Delete all', 'dummy-content-made-easy' ), $dcme_all ); ?>
</div>
<div class="dcme-table-wrap">
	<table class="dcme-table">
		<thead>
			<tr>
				<?php foreach ( $dcme_cols as $dcme_key => $dcme_heading ) : ?>
					<?php
					if ( ! isset( $dcme_sort[ $dcme_key ] ) ) {
						echo '<th scope="col">' . esc_html( $dcme_heading ) . '</th>';
						continue;
					}
					$dcme_on   = $dcme_key === $dcme_by;
					$dcme_next = $dcme_on && 'asc' === $dcme_order ? 'desc' : 'asc';
					$dcme_href = DCME_Admin::url(
						'manage',
						array_merge(
							$dcme_args,
							array(
								'orderby' => $dcme_key,
								'order'   => $dcme_next,
							)
						)
					);
					$dcme_aria = 'asc' === $dcme_order ? 'ascending' : 'descending';
					?>
					<th scope="col" aria-sort="<?php echo esc_attr( $dcme_on ? $dcme_aria : 'none' ); ?>">
						<a href="<?php echo esc_url( $dcme_href ); ?>"><?php echo esc_html( $dcme_heading ); ?><span aria-hidden="true"><?php echo esc_html( $dcme_on ? ( 'asc' === $dcme_order ? '↑' : '↓' ) : '↕' ); ?></span></a>
					</th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php if ( ! $dcme_ids ) : ?>
				<tr><td colspan="<?php echo esc_attr( count( $dcme_cols ) ); ?>"><?php esc_html_e( 'No matches.', 'dummy-content-made-easy' ); ?></td></tr>
			<?php endif; ?>
			<?php
			foreach ( $dcme_ids as $dcme_id ) :
				if ( 'users' === $dcme_list ) :
					$dcme_user  = get_userdata( $dcme_id );
					$dcme_roles = array_map(
						static function ( $role ) {
							$names = wp_roles()->get_names();
							return isset( $names[ $role ] ) ? translate_user_role( $names[ $role ] ) : $role;
						},
						$dcme_user->roles
					);
					?>
					<tr>
						<td><a href="<?php echo esc_url( get_edit_user_link( $dcme_id ) ); ?>"><?php echo esc_html( $dcme_user->display_name ); ?></a></td>
						<td><?php echo esc_html( $dcme_user->user_email ); ?></td>
						<td><?php echo esc_html( implode( ', ', $dcme_roles ) ); ?></td>
					</tr>
					<?php
					continue;
				endif;
				if ( 'comments' === $dcme_list ) :
					$dcme_comment = get_comment( $dcme_id );
					?>
					<tr>
						<td><div class="dcme-author"><?php echo get_avatar( $dcme_comment, 32 ); ?><span><strong><?php echo esc_html( $dcme_comment->comment_author ); ?></strong><br><?php echo esc_html( $dcme_comment->comment_author_email ); ?></span></div></td>
						<td><a href="<?php echo esc_url( (string) get_edit_comment_link( $dcme_comment ) ); ?>"><?php echo esc_html( wp_trim_words( $dcme_comment->comment_content, 10 ) ); ?></a></td>
						<td><a href="<?php echo esc_url( get_comment_link( $dcme_comment ) ); ?>"><?php echo esc_html( get_the_title( $dcme_comment->comment_post_ID ) ); ?></a></td>
						<td><?php echo esc_html( get_comment_date( '', $dcme_comment ) ); ?></td>
					</tr>
					<?php
					continue;
				endif;
				$dcme_post   = get_post( $dcme_id );
				$dcme_object = get_post_type_object( $dcme_post->post_type );
				$dcme_status = get_post_status_object( $dcme_post->post_status );
				$dcme_edit   = get_edit_post_link( $dcme_id );
				?>
				<tr>
					<td>
						<?php if ( $dcme_edit ) : ?>
							<a href="<?php echo esc_url( $dcme_edit ); ?>"><?php echo esc_html( $dcme_post->post_title ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $dcme_post->post_title ); ?>
						<?php endif; ?>
					</td>
					<?php if ( 'products' === $dcme_list ) : ?>
						<?php $dcme_product = wc_get_product( $dcme_id ); ?>
						<td><?php echo $dcme_product ? wp_kses_post( $dcme_product->get_price_html() ) : ''; ?></td>
					<?php elseif ( 'posts' === $dcme_list ) : ?>
						<td><?php echo esc_html( $dcme_object ? $dcme_object->labels->singular_name : $dcme_post->post_type ); ?></td>
					<?php endif; ?>
					<td><?php echo esc_html( $dcme_status ? $dcme_status->label : $dcme_post->post_status ); ?></td>
					<td><?php echo esc_html( get_the_date( '', $dcme_post ) ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
<?php
DCME_Admin::pagination( DCME_Admin::url( 'manage', $dcme_args ), $dcme_page, $dcme_found, $dcme_per );
