<?php
/**
 * Products form.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form class="dcme-section dcme-generate" data-type="products">
	<h2 class="dcme-label"><?php esc_html_e( 'Generate products', 'dummy-content-made-easy' ); ?></h2>
	<table class="dcme-form">
		<?php
		DCME_Admin::count_row( 'products' );
		DCME_Admin::toggle( 'products', 'sale', __( 'Sale price', 'dummy-content-made-easy' ), __( 'Adds a discounted sale price to every product.', 'dummy-content-made-easy' ), true );
		DCME_Admin::toggle( 'products', 'same_price', __( 'Same price for all', 'dummy-content-made-easy' ), __( 'Gives every product the same price. Otherwise prices are random, from 5 to 250.', 'dummy-content-made-easy' ) );
		?>
		<tr id="dcme-price-row" hidden>
			<th scope="row"><label for="dcme-price"><?php esc_html_e( 'Price', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<input type="number" id="dcme-price" name="price" value="20" min="0.01" max="1000000" step="0.01">
				<?php echo esc_html( get_woocommerce_currency() ); ?>
			</td>
		</tr>
		<?php DCME_Admin::toggle( 'products', 'images', __( 'Product image', 'dummy-content-made-easy' ), __( 'Adds a separate image to the media library for every product, matching the product name.', 'dummy-content-made-easy' ) ); ?>
	</table>
	<?php DCME_Admin::submit( 'products', __( 'Generate products', 'dummy-content-made-easy' ) ); ?>
</form>
