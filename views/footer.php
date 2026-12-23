<?php
/**
 * Sidebar, confirmation dialog and page footer.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dcme_tips = array(
	'dashboard'  => __( 'Everything you generate is marked behind the scenes, so it can be found and removed later without touching your real content.', 'dummy-content-made-easy' ),
	'users'      => __( 'Each dummy user gets its own random password. To log in as one, open the user and set a new password.', 'dummy-content-made-easy' ),
	'posts'      => __( 'Spread posts over a few months to test date archives, pagination and load more buttons.', 'dummy-content-made-easy' ),
	'pages'      => __( 'Generated pages can show up in menus that list pages automatically. That is a good way to test long navigation.', 'dummy-content-made-easy' ),
	'comments'   => __( 'Generate more comments than your site shows per page to test comment pagination.', 'dummy-content-made-easy' ),
	'products'   => __( 'Mix sale and full price products to test shop filters, sorting and sale badges.', 'dummy-content-made-easy' ),
	'thumbnails' => __( 'Every post and product gets its own image file, so 1,000 posts with images means 1,000 thumbnails here and in your media library.', 'dummy-content-made-easy' ),
	'overview'   => __( 'If you turned a dummy post into a real one, copy it to a new post first. The copy will not be deleted.', 'dummy-content-made-easy' ),
	'help'       => __( 'Clean up before you delete this plugin. Deactivating it leaves the dummy content in place.', 'dummy-content-made-easy' ),
);
?>
		</div>
		<aside class="dcme-sidebar">
			<div class="dcme-tip">
				<h3><?php esc_html_e( 'Did you know?', 'dummy-content-made-easy' ); ?></h3>
				<?php
				$dcme_keys   = in_array( $dcme_screen, array( 'generate', 'manage' ), true ) ? array_keys( DCME_Admin::tabs( $dcme_screen ) ) : array( $dcme_screen );
				$dcme_opened = count( $dcme_keys ) > 1 ? DCME_Admin::active_tab( $dcme_screen ) : $dcme_screen;
				foreach ( $dcme_keys as $dcme_key ) :
					?>
					<p data-panel="<?php echo esc_attr( $dcme_key ); ?>"<?php echo $dcme_key === $dcme_opened ? '' : ' hidden'; ?>><?php echo esc_html( $dcme_tips[ $dcme_key ] ); ?></p>
				<?php endforeach; ?>
			</div>
			<div class="dcme-review">
				<span class="dcme-review__icon" aria-hidden="true"><svg viewBox="0 0 20 20" width="18" height="18" fill="currentColor"><path d="M10 15s-7-4.500-7-9a5 5 0 0 1 7-4.580A5 5 0 0 1 17 6c0 4.500-7 9-7 9z"/></svg></span>
				<h3><?php esc_html_e( 'Enjoying Dummy Content Made Easy?', 'dummy-content-made-easy' ); ?></h3>
				<p><?php esc_html_e( 'A review on WordPress.org helps other developers and testers find the plugin. It takes less than a minute!', 'dummy-content-made-easy' ); ?></p>
				<a class="dcme-btn dcme-btn--primary" href="https://wordpress.org/support/plugin/dummy-content-made-easy/reviews/#new-post" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Write a review', 'dummy-content-made-easy' ); ?></a>
			</div>
		</aside>
	</div>

	<div class="dcme-modal" id="dcme-modal" hidden>
		<div class="dcme-modal__box" role="alertdialog" aria-modal="true" aria-labelledby="dcme-modal-title" aria-describedby="dcme-modal-text">
			<h2 id="dcme-modal-title"></h2>
			<div id="dcme-modal-text">
				<p class="dcme-modal__intro"><?php esc_html_e( 'Only content made by the generator is deleted. It does not go to the trash, so this cannot be undone.', 'dummy-content-made-easy' ); ?></p>
				<p class="dcme-modal__users"><?php esc_html_e( 'Any other content those users wrote will be reassigned to you.', 'dummy-content-made-easy' ); ?></p>
			</div>
			<p class="dcme-modal__status" role="status" hidden></p>
			<div class="dcme-modal__actions">
				<button type="button" class="dcme-btn dcme-btn--ghost" id="dcme-modal-cancel"><?php esc_html_e( 'Cancel', 'dummy-content-made-easy' ); ?></button>
				<button type="button" class="dcme-btn dcme-btn--danger-solid" id="dcme-modal-confirm"><?php esc_html_e( 'Delete', 'dummy-content-made-easy' ); ?></button>
				<button type="button" class="dcme-btn dcme-btn--primary" id="dcme-modal-close" hidden><?php esc_html_e( 'Close', 'dummy-content-made-easy' ); ?></button>
			</div>
		</div>
	</div>

	<div class="dcme-footer">
		<p>
			<?php
			printf(
				/* translators: %s: author name, linked to their WordPress.org profile. */
				esc_html__( 'Made by %s', 'dummy-content-made-easy' ),
				'<a href="https://profiles.wordpress.org/lumiblog/" target="_blank" rel="noopener noreferrer">Patrick Lumumba</a>'
			);
			?>
		</p>
		<nav aria-label="<?php esc_attr_e( 'Plugin links', 'dummy-content-made-easy' ); ?>">
			<a href="https://lumumbas-blog.co.ke/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Our blog', 'dummy-content-made-easy' ); ?></a> /
			<a href="https://lumumbas-blog.co.ke/contact/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support', 'dummy-content-made-easy' ); ?></a> /
			<a href="https://lumumbas-blog.co.ke/terms-and-conditions/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Terms of Service', 'dummy-content-made-easy' ); ?></a> /
			<a href="https://lumumbas-blog.co.ke/privacy-policy/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Privacy Policy', 'dummy-content-made-easy' ); ?></a>
		</nav>
	</div>
</div>
