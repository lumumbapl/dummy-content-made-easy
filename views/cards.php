<?php
/**
 * Sidebar card that fits the current screen.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'generate' === $dcme_screen ) :
	?>
	<div class="dcme-side" id="dcme-see">
		<h3><?php esc_html_e( 'See it on your site', 'dummy-content-made-easy' ); ?></h3>
		<?php foreach ( DCME_Admin::tabs( 'generate' ) as $dcme_key => $dcme_label ) : ?>
			<?php $dcme_links = DCME_Admin::site_links( $dcme_key ); ?>
			<div data-panel="<?php echo esc_attr( $dcme_key ); ?>"<?php echo $dcme_key === $dcme_opened ? '' : ' hidden'; ?>>
				<?php if ( $dcme_links ) : ?>
					<p><?php esc_html_e( 'Check how your theme handles the new content.', 'dummy-content-made-easy' ); ?></p>
					<ul class="dcme-links">
						<?php foreach ( $dcme_links as $dcme_text => $dcme_link ) : ?>
							<li><a href="<?php echo esc_url( $dcme_link ); ?>" target="_blank"><?php echo esc_html( $dcme_text ); ?><span class="dashicons dashicons-external" aria-hidden="true"></span><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'dummy-content-made-easy' ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p><?php esc_html_e( 'Nothing here yet. After you generate something, links to view it show up in this box.', 'dummy-content-made-easy' ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
elseif ( 'manage' === $dcme_screen ) :
	?>
	<div class="dcme-side">
		<h3><?php esc_html_e( 'What is never deleted', 'dummy-content-made-easy' ); ?></h3>
		<ul class="dcme-ticks">
			<li><?php esc_html_e( 'Posts, pages, products and users you added yourself', 'dummy-content-made-easy' ); ?></li>
			<li><?php esc_html_e( 'Copies you made of a dummy post', 'dummy-content-made-easy' ); ?></li>
			<li><?php esc_html_e( 'Images used as the featured image of real content', 'dummy-content-made-easy' ); ?></li>
			<li><?php esc_html_e( 'Terms still assigned to something', 'dummy-content-made-easy' ); ?></li>
			<li><?php esc_html_e( 'Your own account', 'dummy-content-made-easy' ); ?></li>
		</ul>
	</div>
	<?php
elseif ( 'thumbnails' === $dcme_screen ) :
	?>
	<div class="dcme-side">
		<h3><?php esc_html_e( 'About these images', 'dummy-content-made-easy' ); ?></h3>
		<dl class="dcme-facts">
			<dt><?php esc_html_e( 'Posts and pages', 'dummy-content-made-easy' ); ?></dt>
			<dd><?php esc_html_e( 'Photos from the WordPress Photo Directory, 1024 x 683. Free to use anywhere (CC0).', 'dummy-content-made-easy' ); ?></dd>
			<dt><?php esc_html_e( 'Products', 'dummy-content-made-easy' ); ?></dt>
			<dd><?php esc_html_e( 'Illustrations made for this plugin, 1000 x 1000. Each one matches its product name.', 'dummy-content-made-easy' ); ?></dd>
		</dl>
		<a class="dcme-btn dcme-btn--ghost" href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>"><?php esc_html_e( 'Open media library', 'dummy-content-made-easy' ); ?></a>
	</div>
	<?php
elseif ( 'help' === $dcme_screen ) :
	?>
	<div class="dcme-side">
		<h3><?php esc_html_e( 'Need more help?', 'dummy-content-made-easy' ); ?></h3>
		<p><?php esc_html_e( 'Found a bug? Copy these details into your report. They help me find the cause faster.', 'dummy-content-made-easy' ); ?></p>
		<textarea id="dcme-system" rows="6" readonly aria-label="<?php esc_attr_e( 'Site details', 'dummy-content-made-easy' ); ?>"><?php echo esc_textarea( DCME_Admin::system_info() ); ?></textarea>
		<div class="dcme-side__actions">
			<button type="button" class="dcme-btn dcme-btn--primary" id="dcme-copy" data-done="<?php esc_attr_e( 'Copied', 'dummy-content-made-easy' ); ?>"><?php esc_html_e( 'Copy details', 'dummy-content-made-easy' ); ?></button>
			<a class="dcme-btn dcme-btn--ghost" href="https://github.com/lumumbapl/dummy-content-made-easy/issues" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Report an issue', 'dummy-content-made-easy' ); ?></a>
		</div>
	</div>
	<?php
endif;
