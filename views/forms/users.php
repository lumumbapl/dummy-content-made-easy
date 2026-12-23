<?php
/**
 * Users form.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="dcme-section dcme-generate" data-type="users">
	<h2 class="dcme-label"><?php esc_html_e( 'Generate users', 'dummy-content-made-easy' ); ?></h2>
	<table class="dcme-form">
		<tr>
			<th scope="row"><label for="dcme-role"><?php esc_html_e( 'Role', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<select id="dcme-role" name="role"><?php wp_dropdown_roles( 'subscriber' ); ?></select>
				<p class="description"><?php esc_html_e( 'Every user gets a different random password and an example.com email address, which cannot receive mail.', 'dummy-content-made-easy' ); ?></p>
			</td>
		</tr>
		<?php
		DCME_Admin::count_row( 'users' );
		DCME_Admin::toggle( 'users', 'bio', __( 'Add a bio', 'dummy-content-made-easy' ), __( 'Fills in the Biographical Info field, which many themes show in author boxes.', 'dummy-content-made-easy' ) );
		?>
	</table>
	<?php DCME_Admin::submit( 'users', __( 'Generate users', 'dummy-content-made-easy' ) ); ?>
</form>
