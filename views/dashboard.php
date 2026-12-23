<?php
/**
 * Dashboard.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require DCME_DIR . 'views/legacy.php';
$dcme_icons  = array(
	'posts'    => 'admin-post',
	'pages'    => 'admin-page',
	'comments' => 'admin-comments',
	'users'    => 'admin-users',
	'products' => 'cart',
);
$dcme_images = DCME_Data::count( 'images' );
$dcme_terms  = DCME_Data::count( 'terms' );
?>
<div class="dcme-welcome">
	<div>
		<h1><?php esc_html_e( 'Welcome to Dummy Content Made Easy', 'dummy-content-made-easy' ); ?></h1>
		<p><?php esc_html_e( 'Fill a test site with realistic users, posts, pages, comments and products in seconds, then remove every trace when you are done.', 'dummy-content-made-easy' ); ?></p>
		<a class="dcme-btn dcme-btn--primary" href="<?php echo esc_url( DCME_Admin::url( 'generate' ) ); ?>"><?php esc_html_e( 'Generate Content', 'dummy-content-made-easy' ); ?></a>
		<a class="dcme-btn dcme-btn--ghost" href="<?php echo esc_url( DCME_Admin::url( 'manage' ) ); ?>"><?php esc_html_e( 'Manage Content', 'dummy-content-made-easy' ); ?></a>
	</div>
	<svg class="dcme-welcome__art" viewBox="0 0 180 130" fill="none" aria-hidden="true"><rect x="44" y="8" width="122" height="88" rx="10" fill="#99F6E4"/><rect x="16" y="28" width="122" height="94" rx="10" fill="#F0FDFA" stroke="#5EEAD4" stroke-width="2"/><rect x="30" y="42" width="38" height="30" rx="5" fill="#5EEAD4"/><path d="M34 68l10-13 7 8 5-5 8 10z" fill="#0F766E"/><rect x="76" y="44" width="48" height="7" rx="3" fill="#5EEAD4"/><rect x="76" y="57" width="36" height="5" rx="2" fill="#99F6E4"/><rect x="30" y="82" width="94" height="6" rx="2" fill="#99F6E4"/><rect x="30" y="94" width="76" height="6" rx="2" fill="#99F6E4"/><rect x="30" y="106" width="86" height="6" rx="2" fill="#99F6E4"/><circle cx="152" cy="24" r="14" fill="#0F766E"/><path d="M152 17.500v13M145.500 24h13" stroke="#fff" stroke-width="2.500" stroke-linecap="round"/></svg>
</div>

<div class="dcme-card" id="dcme-counts">
	<div class="dcme-card__head"><span class="dashicons dashicons-chart-bar" aria-hidden="true"></span><h2><?php esc_html_e( 'Dummy content on this site', 'dummy-content-made-easy' ); ?></h2></div>
	<?php foreach ( DCME_Admin::tabs( 'generate' ) as $dcme_key => $dcme_label ) : ?>
		<?php $dcme_count = DCME_Data::count( $dcme_key ); ?>
		<div class="dcme-row">
			<span class="dashicons dashicons-<?php echo esc_attr( $dcme_icons[ $dcme_key ] ); ?>" aria-hidden="true"></span>
			<h3><?php echo esc_html( $dcme_label ); ?></h3>
			<p>
				<strong><?php echo esc_html( number_format_i18n( $dcme_count ) ); ?></strong>
				<span><?php esc_html_e( 'generated', 'dummy-content-made-easy' ); ?></span>
			</p>
			<?php if ( $dcme_count ) : ?>
				<a class="dcme-row__manage" href="<?php echo esc_url( DCME_Admin::url( 'manage', array( 'tab' => $dcme_key ) ) ); ?>"><?php esc_html_e( 'Manage', 'dummy-content-made-easy' ); ?><span class="screen-reader-text"> <?php echo esc_html( $dcme_label ); ?></span></a>
			<?php endif; ?>
			<a class="dcme-btn dcme-btn--ghost" href="<?php echo esc_url( DCME_Admin::url( 'generate', array( 'tab' => $dcme_key ) ) ); ?>"><?php esc_html_e( 'Generate', 'dummy-content-made-easy' ); ?><span class="screen-reader-text"> <?php echo esc_html( $dcme_label ); ?></span></a>
		</div>
	<?php endforeach; ?>
	<?php if ( $dcme_images || $dcme_terms ) : ?>
		<div class="dcme-card__foot">
			<?php
			/* translators: 1: number of thumbnails, 2: number of terms. */
			echo esc_html( sprintf( __( 'Also created: %1$s thumbnails and %2$s terms', 'dummy-content-made-easy' ), number_format_i18n( $dcme_images ), number_format_i18n( $dcme_terms ) ) );
			?>
			<a href="<?php echo esc_url( DCME_Admin::url( 'manage' ) ); ?>"><?php esc_html_e( 'View all', 'dummy-content-made-easy' ); ?></a>
		</div>
	<?php endif; ?>
</div>
