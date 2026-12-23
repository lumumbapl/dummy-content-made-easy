<?php
/**
 * Quick start card. Runs the normal generators one after another.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="dcme-side dcme-quick dcme-generate">
	<h3><?php esc_html_e( 'Quick start', 'dummy-content-made-easy' ); ?></h3>
	<p><?php esc_html_e( 'Fill the site with a ready-made set.', 'dummy-content-made-easy' ); ?></p>
	<fieldset>
		<legend class="screen-reader-text"><?php esc_html_e( 'Choose a set', 'dummy-content-made-easy' ); ?></legend>
		<?php foreach ( DCME_Admin::quick_sets() as $dcme_key => $dcme_set ) : ?>
			<label>
				<input type="radio" name="set" value="<?php echo esc_attr( $dcme_key ); ?>" data-steps="<?php echo esc_attr( (string) wp_json_encode( $dcme_set['steps'] ) ); ?>"<?php checked( $dcme_key, 'blog' ); ?>>
				<span><strong><?php echo esc_html( $dcme_set['label'] ); ?></strong><?php echo esc_html( $dcme_set['text'] ); ?></span>
			</label>
		<?php endforeach; ?>
	</fieldset>
	<?php DCME_Admin::submit( 'overview', __( 'Create this set', 'dummy-content-made-easy' ) ); ?>
</form>
