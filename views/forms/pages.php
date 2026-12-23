<?php
/**
 * Pages form.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="dcme-section dcme-generate" data-type="pages">
	<h2 class="dcme-label"><?php esc_html_e( 'Generate pages', 'dummy-content-made-easy' ); ?></h2>
	<table class="dcme-form">
		<?php
		DCME_Admin::count_row( 'pages' );
		DCME_Admin::toggle( 'pages', 'images', __( 'Featured image', 'dummy-content-made-easy' ), __( 'Adds a separate image to the media library for every page.', 'dummy-content-made-easy' ) );
		?>
	</table>
	<?php DCME_Admin::submit( 'pages', __( 'Generate pages', 'dummy-content-made-easy' ) ); ?>
</form>
