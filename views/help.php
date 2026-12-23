<?php
/**
 * Help screen.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dcme_faq = array(
	array( __( 'Can I use this on a live site?', 'dummy-content-made-easy' ), __( 'We recommend a staging or local site. Dummy posts and products are published right away, so visitors and search engines can see them, and plugins that email subscribers about new posts may do so.', 'dummy-content-made-easy' ) ),
	array( __( 'How does the plugin know what to delete?', 'dummy-content-made-easy' ), __( 'Every generated item is marked with its own ID. Only items with a matching mark are deleted, so copies you make of a dummy post are safe.', 'dummy-content-made-easy' ) ),
	array( __( 'I edited a dummy post and want to keep it. What should I do?', 'dummy-content-made-easy' ), __( 'Copy the content into a new post before you clean up. The edited original still counts as dummy content.', 'dummy-content-made-easy' ) ),
	array( __( 'How do I show real Gravatars on comments?', 'dummy-content-made-easy' ), __( 'Enter up to five email addresses that have a Gravatar under Generate Content > Comments. All comments in that run will use them. Only use addresses that belong to you or whose owners agreed.', 'dummy-content-made-easy' ) ),
	array( __( 'Do generated comments send notification emails?', 'dummy-content-made-easy' ), __( 'No. WordPress does not send comment notifications for generated comments.', 'dummy-content-made-easy' ) ),
	array( __( 'How do I log in as a dummy user?', 'dummy-content-made-easy' ), __( 'Open the user from Manage Content > Users and set a new password. The random passwords are never shown or stored in plain text.', 'dummy-content-made-easy' ) ),
	array( __( 'Why were some items kept?', 'dummy-content-made-easy' ), __( 'Images used as the featured image of real content, terms still assigned to something, and your own account are never deleted.', 'dummy-content-made-easy' ) ),
	array( __( 'What happens when I delete the plugin?', 'dummy-content-made-easy' ), __( 'The dummy content stays. Clean up first, or reinstall the plugin later: it will still recognise what it created.', 'dummy-content-made-easy' ) ),
	array( __( 'I used WP Dummy Content Generator before. Can this plugin remove its data?', 'dummy-content-made-easy' ), __( 'Yes. If any is found, a notice with a delete button appears on the Dashboard and Manage Content screens.', 'dummy-content-made-easy' ) ),
);
?>
<div class="dcme-card">
	<div class="dcme-card__head"><span class="dashicons dashicons-editor-help" aria-hidden="true"></span><h1><?php esc_html_e( 'Frequently asked questions', 'dummy-content-made-easy' ); ?></h1></div>
	<?php foreach ( $dcme_faq as $dcme_item ) : ?>
		<div class="dcme-faq"><h3><?php echo esc_html( $dcme_item[0] ); ?></h3><p><?php echo esc_html( $dcme_item[1] ); ?></p></div>
	<?php endforeach; ?>
</div>
