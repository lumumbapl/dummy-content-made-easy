<?php
/**
 * Deletes generated content in small batches.
 *
 * Callers are responsible for capability and nonce checks (see DCME_Ajax).
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cleaner.
 */
class DCME_Cleaner {

	const BATCH = 20;

	/**
	 * Delete one batch.
	 *
	 * The cursor moves past every item it looks at, so an item that is kept can never cause a loop.
	 *
	 * @param string $type  Item type, including the legacy_ types.
	 * @param int    $after Cursor from the previous batch.
	 * @return array{deleted:int,kept:int,cursor:int,done:bool}
	 */
	public static function batch( $type, $after ) {
		$ids     = DCME_Data::batch( $type, $after, self::BATCH );
		$deleted = 0;
		foreach ( $ids as $id ) {
			if ( self::delete( $type, $id ) ) {
				++$deleted;
			}
		}
		return array(
			'deleted' => $deleted,
			'kept'    => count( $ids ) - $deleted,
			'cursor'  => $ids ? end( $ids ) : $after,
			'done'    => count( $ids ) < self::BATCH,
		);
	}

	/**
	 * Delete one item.
	 *
	 * @param string $type Item type.
	 * @param int    $id   Item ID.
	 * @return bool
	 */
	private static function delete( $type, $id ) {
		switch ( $type ) {
			case 'users':
			case 'legacy_users':
				return self::delete_user( $id );

			case 'comments':
				return wp_delete_comment( $id, true ); // Real replies move up a level, they are not deleted.

			case 'terms':
				return self::delete_term( $id );

			case 'images':
			case 'legacy_images':
				return ! self::image_in_use( $id, 'legacy_images' === $type ) && (bool) wp_delete_attachment( $id, true );

			default:
				$images = 'legacy_posts' === $type ? array() : self::own_images( $id );
				if ( 'product' === get_post_type( $id ) && DCME_Data::has_woocommerce() ) {
					$product = wc_get_product( $id );
					$deleted = $product && $product->delete( true );
				} else {
					$deleted = (bool) wp_delete_post( $id, true );
				}
				if ( $deleted ) {
					foreach ( $images as $image ) {
						self::delete( 'images', $image );
					}
				}
				return $deleted;
		}
	}

	/**
	 * Generated images that belong to a post, so they can be deleted with it.
	 *
	 * @param int $post_id Post ID.
	 * @return int[]
	 */
	private static function own_images( $post_id ) {
		$children = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'any',
				'post_parent'    => $post_id,
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		return array_filter(
			$children,
			static function ( $id ) {
				return (int) get_post_meta( $id, DCME_Data::KEY, true ) === $id;
			}
		);
	}

	/**
	 * Delete a user. Anything they wrote is reassigned to the current user, never deleted.
	 *
	 * @param int $id User ID.
	 * @return bool
	 */
	private static function delete_user( $id ) {
		$me = get_current_user_id();
		if ( $id === $me || ( is_multisite() && is_super_admin( $id ) ) ) {
			return false;
		}
		// Respect sites that protect certain accounts, such as administrators, from certain users.
		if ( ! current_user_can( is_multisite() ? 'remove_user' : 'delete_user', $id ) ) {
			return false;
		}
		$deleted = wp_delete_user( $id, $me );
		// On multisite the call above only removes the user from this site.
		if ( $deleted && is_multisite() && current_user_can( 'manage_network_users' ) && ! get_blogs_of_user( $id, true ) ) {
			require_once ABSPATH . 'wp-admin/includes/ms.php';
			wpmu_delete_user( $id );
		}
		return $deleted;
	}

	/**
	 * Delete a term, unless something is still assigned to it.
	 *
	 * @param int $id Term ID.
	 * @return bool
	 */
	private static function delete_term( $id ) {
		$term = get_term( $id );
		if ( ! $term instanceof WP_Term || get_objects_in_term( $id, $term->taxonomy ) ) {
			return false;
		}
		return true === wp_delete_term( $id, $term->taxonomy );
	}

	/**
	 * Whether real content uses an image as its featured image.
	 *
	 * @param int  $id     Attachment ID.
	 * @param bool $legacy Image came from WP Dummy Content Generator.
	 * @return bool
	 */
	private static function image_in_use( $id, $legacy ) {
		global $wpdb;
		$key   = $legacy ? DCME_Data::LEGACY['legacy_posts'] : DCME_Data::KEY;
		$match = $legacy ? "m.meta_value = 'true'" : 'm.meta_value = t.post_id';
		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- $match is one of two fixed strings.
		return (bool) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT t.post_id FROM {$wpdb->postmeta} t
				LEFT JOIN {$wpdb->postmeta} m ON m.post_id = t.post_id AND m.meta_key = %s AND {$match}
				WHERE t.meta_key = '_thumbnail_id' AND t.meta_value = %s AND m.meta_id IS NULL LIMIT 1",
				$key,
				(string) $id
			)
		);
		// phpcs:enable
	}
}
