<?php
/**
 * Posts form.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="dcme-section dcme-generate" data-type="posts">
	<h2 class="dcme-label"><?php esc_html_e( 'Generate posts', 'dummy-content-made-easy' ); ?></h2>
	<table class="dcme-form">
		<tr>
			<th scope="row"><label for="dcme-post-type"><?php esc_html_e( 'Post type', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<select id="dcme-post-type" name="post_type">
					<?php foreach ( DCME_Data::post_types() as $dcme_name => $dcme_label ) : ?>
						<option value="<?php echo esc_attr( $dcme_name ); ?>"><?php echo esc_html( $dcme_label ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Posts and any public custom post type.', 'dummy-content-made-easy' ); ?></p>
			</td>
		</tr>
		<?php DCME_Admin::count_row( 'posts' ); ?>
		<tr>
			<th scope="row"><?php esc_html_e( 'Date range', 'dummy-content-made-easy' ); ?></th>
			<td>
				<label><?php esc_html_e( 'From', 'dummy-content-made-easy' ); ?> <input type="date" name="from" value="<?php echo esc_attr( wp_date( 'Y-m-d', time() - 30 * DAY_IN_SECONDS ) ); ?>" required></label>
				<label><?php esc_html_e( 'To', 'dummy-content-made-easy' ); ?> <input type="date" name="to" value="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" required></label>
				<p class="description"><?php esc_html_e( 'Each post gets a random date in this range. Posts with a future date are scheduled.', 'dummy-content-made-easy' ); ?></p>
			</td>
		</tr>
		<?php
		DCME_Admin::toggle( 'posts', 'images', __( 'Featured image', 'dummy-content-made-easy' ), __( 'Adds a separate image to the media library for every post. WordPress also creates several sizes of each, so large runs take longer and use more disk space.', 'dummy-content-made-easy' ) );
		DCME_Admin::toggle( 'posts', 'terms', __( 'Assign terms', 'dummy-content-made-easy' ), __( 'Adds a category, tag or custom term to each post. Dummy terms are created when a taxonomy has fewer than five.', 'dummy-content-made-easy' ), true );
		?>
	</table>
	<?php DCME_Admin::submit( 'posts', __( 'Generate posts', 'dummy-content-made-easy' ) ); ?>
</form>
