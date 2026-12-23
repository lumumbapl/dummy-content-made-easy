<?php
/**
 * Generate Content screen. All tabs are on the page, so switching needs no page load.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dcme_active = DCME_Admin::active_tab( 'generate' );
echo '<h1 class="screen-reader-text">' . esc_html__( 'Generate Content', 'dummy-content-made-easy' ) . '</h1>';
DCME_Admin::tab_bar( 'generate', $dcme_active );

foreach ( array_keys( DCME_Admin::tabs( 'generate' ) ) as $dcme_tab ) {
	$dcme_type = $dcme_tab;
	DCME_Admin::open_panel( $dcme_tab, $dcme_active );
	require DCME_DIR . 'views/forms/' . $dcme_type . '.php';
	echo '</div>';
}
