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

// Icons are from the Social Icons block in WordPress core (GPL).
$dcme_social = array(
	array( 'X', 'https://x.com/lumiblog', '0 0 24 24', 'M13.982 10.622 20.54 3h-1.554l-5.693 6.618L8.745 3H3.5l6.876 10.007L3.5 21h1.554l6.012-6.989L15.868 21h5.245l-7.131-10.378Zm-2.128 2.474-.697-.997-5.543-7.93H8l4.474 6.4.697.996 5.815 8.318h-2.387l-4.745-6.787Z' ),
	array( 'LinkedIn', 'https://www.linkedin.com/in/lumiblog/', '3 3 18 18', 'M8.339,18.338H5.667v-8.59h2.672V18.338z M7.004,8.574c-0.857,0-1.549-0.694-1.549-1.548 c0-0.855,0.691-1.548,1.549-1.548c0.854,0,1.547,0.694,1.547,1.548C8.551,7.881,7.858,8.574,7.004,8.574z M18.339,18.338h-2.669 v-4.177c0-0.996-0.017-2.278-1.387-2.278c-1.389,0-1.601,1.086-1.601,2.206v4.249h-2.667v-8.59h2.559v1.174h0.037 c0.356-0.675,1.227-1.387,2.526-1.387c2.703,0,3.203,1.779,3.203,4.092V18.338z' ),
	array( 'GitHub', 'https://github.com/lumumbapl', '0 0 24 24', 'M12,2C6.477,2,2,6.477,2,12c0,4.419,2.865,8.166,6.839,9.489c0.5,0.09,0.682-0.218,0.682-0.484 c0-0.236-0.009-0.866-0.014-1.699c-2.782,0.602-3.369-1.34-3.369-1.34c-0.455-1.157-1.11-1.465-1.11-1.465 c-0.909-0.62,0.069-0.608,0.069-0.608c1.004,0.071,1.532,1.03,1.532,1.03c0.891,1.529,2.341,1.089,2.91,0.833 c0.091-0.647,0.349-1.086,0.635-1.337c-2.22-0.251-4.555-1.111-4.555-4.943c0-1.091,0.39-1.984,1.03-2.682 C6.546,8.54,6.202,7.524,6.746,6.148c0,0,0.84-0.269,2.75,1.025C10.295,6.95,11.15,6.84,12,6.836 c0.85,0.004,1.705,0.114,2.504,0.336c1.909-1.294,2.748-1.025,2.748-1.025c0.546,1.376,0.202,2.394,0.1,2.646 c0.64,0.699,1.026,1.591,1.026,2.682c0,3.841-2.337,4.687-4.565,4.935c0.359,0.307,0.679,0.917,0.679,1.852 c0,1.335-0.012,2.415-0.012,2.741c0,0.269,0.18,0.579,0.688,0.481C19.138,20.161,22,16.416,22,12C22,6.477,17.523,2,12,2z' ),
	array( 'WordPress.org', 'https://profiles.wordpress.org/lumiblog/', '0 0 24 24', 'M12.158,12.786L9.46,20.625c0.806,0.237,1.657,0.366,2.54,0.366c1.047,0,2.051-0.181,2.986-0.51 c-0.024-0.038-0.046-0.079-0.065-0.124L12.158,12.786z M3.009,12c0,3.559,2.068,6.634,5.067,8.092L3.788,8.341 C3.289,9.459,3.009,10.696,3.009,12z M18.069,11.546c0-1.112-0.399-1.881-0.741-2.48c-0.456-0.741-0.883-1.368-0.883-2.109 c0-0.826,0.627-1.596,1.51-1.596c0.04,0,0.078,0.005,0.116,0.007C16.472,3.904,14.34,3.009,12,3.009 c-3.141,0-5.904,1.612-7.512,4.052c0.211,0.007,0.41,0.011,0.579,0.011c0.94,0,2.396-0.114,2.396-0.114 C7.947,6.93,8.004,7.642,7.52,7.699c0,0-0.487,0.057-1.029,0.085l3.274,9.739l1.968-5.901l-1.401-3.838 C9.848,7.756,9.389,7.699,9.389,7.699C8.904,7.67,8.961,6.93,9.446,6.958c0,0,1.484,0.114,2.368,0.114 c0.94,0,2.397-0.114,2.397-0.114c0.485-0.028,0.542,0.684,0.057,0.741c0,0-0.488,0.057-1.029,0.085l3.249,9.665l0.897-2.996 C17.841,13.284,18.069,12.316,18.069,11.546z M19.889,7.686c0.039,0.286,0.06,0.593,0.06,0.924c0,0.912-0.171,1.938-0.684,3.22 l-2.746,7.94c2.673-1.558,4.47-4.454,4.47-7.771C20.991,10.436,20.591,8.967,19.889,7.686z M12,22C6.486,22,2,17.514,2,12 C2,6.486,6.486,2,12,2c5.514,0,10,4.486,10,10C22,17.514,17.514,22,12,22z' ),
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
				/* translators: %s: author name, linked to their website. */
				esc_html__( 'Made by %s', 'dummy-content-made-easy' ),
				'<a href="https://lumumbas-blog.co.ke/" target="_blank" rel="noopener noreferrer">Patrick Lumumba</a>'
			);
			?>
		</p>
		<nav aria-label="<?php esc_attr_e( 'Plugin links', 'dummy-content-made-easy' ); ?>">
			<a href="https://lumumbas-blog.co.ke/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'My blog', 'dummy-content-made-easy' ); ?></a> /
			<a href="https://lumumbas-blog.co.ke/contact/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support', 'dummy-content-made-easy' ); ?></a> /
			<a href="https://lumumbas-blog.co.ke/terms-and-conditions/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Terms of Service', 'dummy-content-made-easy' ); ?></a> /
			<a href="https://lumumbas-blog.co.ke/privacy-policy/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Privacy Policy', 'dummy-content-made-easy' ); ?></a>
		</nav>
		<div class="dcme-social">
			<?php foreach ( $dcme_social as $dcme_item ) : ?>
				<a href="<?php echo esc_url( $dcme_item[1] ); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $dcme_item[0] ); ?>"><svg viewBox="<?php echo esc_attr( $dcme_item[2] ); ?>" width="24" height="24" fill="currentColor" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $dcme_item[3] ); ?>"/></svg><span class="screen-reader-text"><?php echo esc_html( $dcme_item[0] ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
