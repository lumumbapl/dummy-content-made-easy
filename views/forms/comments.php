<?php
/**
 * Comments form.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="dcme-section dcme-generate" data-type="comments">
	<h2 class="dcme-label"><?php esc_html_e( 'Generate comments', 'dummy-content-made-easy' ); ?></h2>
	<table class="dcme-form">
		<tr>
			<th scope="row"><label for="dcme-where"><?php esc_html_e( 'Add comments to', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<select id="dcme-where" name="where">
					<option value="one"><?php esc_html_e( 'One post or page', 'dummy-content-made-easy' ); ?></option>
					<option value="random"><?php esc_html_e( 'Random dummy posts', 'dummy-content-made-easy' ); ?></option>
				</select>
				<p class="description"><?php esc_html_e( 'Random spreads the comments across your 200 most recent dummy posts.', 'dummy-content-made-easy' ); ?></p>
			</td>
		</tr>
		<tr id="dcme-post-row">
			<th scope="row"><label for="dcme-post"><?php esc_html_e( 'Post', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<input type="search" id="dcme-post-search" placeholder="<?php esc_attr_e( 'Search by title or ID', 'dummy-content-made-easy' ); ?>" aria-label="<?php esc_attr_e( 'Search posts', 'dummy-content-made-easy' ); ?>" aria-controls="dcme-post" autocomplete="off">
				<select id="dcme-post" name="post_id" required>
					<?php foreach ( DCME_Data::commentable() as $dcme_id => $dcme_label ) : ?>
						<option value="<?php echo esc_attr( $dcme_id ); ?>"><?php echo esc_html( $dcme_label ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Shows your newest published content. Search to find anything older.', 'dummy-content-made-easy' ); ?></p>
			</td>
		</tr>
		<?php DCME_Admin::count_row( 'comments' ); ?>
		<tr>
			<th scope="row"><label for="dcme-emails"><?php esc_html_e( 'Known email addresses', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<textarea id="dcme-emails" name="emails" rows="4" aria-describedby="dcme-emails-help" placeholder="<?php esc_attr_e( 'One per line, up to five', 'dummy-content-made-easy' ); ?>"></textarea>
				<p class="description" id="dcme-emails-help"><?php esc_html_e( 'Optional. Comments use these addresses, so their real Gravatars show up. Only use addresses that belong to you or whose owners agreed. Leave empty for made-up commenters.', 'dummy-content-made-easy' ); ?></p>
				<?php if ( ! get_option( 'show_avatars' ) ) : ?>
					<p class="description"><strong><?php esc_html_e( 'Avatars are turned off on this site. Turn them on under Settings > Discussion.', 'dummy-content-made-easy' ); ?></strong></p>
				<?php endif; ?>
			</td>
		</tr>
		<?php DCME_Admin::toggle( 'comments', 'replies', __( 'Include replies', 'dummy-content-made-easy' ), __( 'Makes about a third of the comments replies to other dummy comments.', 'dummy-content-made-easy' ), true ); ?>
	</table>
	<?php DCME_Admin::submit( 'comments', __( 'Generate comments', 'dummy-content-made-easy' ) ); ?>
</form>
