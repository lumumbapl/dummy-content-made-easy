<?php
/**
 * Top bar and layout start.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap dcme-wrap">
	<div class="dcme-topbar">
		<a href="<?php echo esc_url( DCME_Admin::url( 'dashboard' ) ); ?>" class="dcme-topbar__brand">
			<span class="dcme-topbar__icon" aria-hidden="true"><svg viewBox="0 0 20 20" width="20" height="20" fill-rule="evenodd"><path fill="#fff" d="<?php echo esc_attr( DCME_Admin::ICON_PAGE ); ?>"/><path class="dcme-marker" fill="#fbbf24" d="<?php echo esc_attr( DCME_Admin::ICON_MARKER ); ?>"/></svg></span>
			<span class="dcme-topbar__name">Dummy Content Made Easy</span>
			<span class="dcme-version">v<?php echo esc_html( DCME_VERSION ); ?></span>
		</a>
		<a href="<?php echo esc_url( DCME_Admin::url( 'help' ) ); ?>" class="dcme-topbar__link"><?php esc_html_e( 'Help', 'dummy-content-made-easy' ); ?></a>
	</div>
	<hr class="wp-header-end">
	<div class="dcme-grid">
		<div class="dcme-main">
