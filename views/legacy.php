<?php
/**
 * Warning about data left by WP Dummy Content Generator. Shown on the dashboard and Manage Content.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dcme_legacy = DCME_Data::legacy_counts();
if ( ! $dcme_legacy ) {
	return;
}
$dcme_names = DCME_Admin::labels();
?>
<div class="dcme-warning">
	<h3><?php esc_html_e( 'Found data from WP Dummy Content Generator', 'dummy-content-made-easy' ); ?></h3>
	<?php if ( isset( $dcme_legacy['legacy_users'] ) ) : ?>
		<p><strong><?php esc_html_e( 'Security risk:', 'dummy-content-made-easy' ); ?></strong> <?php esc_html_e( 'that plugin gave every dummy user the same publicly known password. Anyone can log in with these accounts, so remove them now.', 'dummy-content-made-easy' ); ?></p>
	<?php endif; ?>
	<p><?php esc_html_e( 'That plugin cannot tell a copied item from an original. If you duplicated a dummy post and kept the copy, check it before you delete.', 'dummy-content-made-easy' ); ?></p>
	<ul>
		<?php foreach ( $dcme_legacy as $dcme_type => $dcme_count ) : ?>
			<li><?php echo esc_html( $dcme_names[ $dcme_type ] . ': ' . number_format_i18n( $dcme_count ) ); ?></li>
		<?php endforeach; ?>
	</ul>
	<?php
	DCME_Admin::delete_button( array_keys( $dcme_legacy ), __( 'Delete this data', 'dummy-content-made-easy' ), array_sum( $dcme_legacy ) );
	?>
</div>
