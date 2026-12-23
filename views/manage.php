<?php
/**
 * Manage Content screen. All tabs are on the page, so switching needs no page load.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dcme_active = DCME_Admin::active_tab( 'manage' );
echo '<h1 class="screen-reader-text">' . esc_html__( 'Manage Content', 'dummy-content-made-easy' ) . '</h1>';
DCME_Admin::tab_bar( 'manage', $dcme_active );

foreach ( array_keys( DCME_Admin::tabs( 'manage' ) ) as $dcme_tab ) {
	$dcme_type = $dcme_tab;
	DCME_Admin::open_panel( $dcme_tab, $dcme_active );
	require DCME_DIR . 'views/' . ( 'overview' === $dcme_type ? 'overview' : 'list' ) . '.php';
	echo '</div>';
}
