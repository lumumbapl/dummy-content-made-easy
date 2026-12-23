<?php
/**
 * Creates dummy content.
 *
 * Callers are responsible for capability and nonce checks (see DCME_Ajax).
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generators.
 */
class DCME_Generator {

	const MIN_TERMS = 5;

	/**
	 * Term IDs per taxonomy, cached for the request.
	 *
	 * @var array<string,int[]>
	 */
	private static $terms = array();

	/**
	 * Create one user.
	 *
	 * @param string $role     Validated role name.
	 * @param bool   $with_bio Add a biography.
	 * @return int|WP_Error
	 */
	public static function user( $role, $with_bio ) {
		$first = DCME_Text::pick( DCME_Text::FIRST_NAMES )[0];
		$last  = DCME_Text::pick( DCME_Text::LAST_NAMES )[0];
		do {
			$login = strtolower( $first . '.' . $last . wp_rand( 100, 99999 ) );
		} while ( username_exists( $login ) || email_exists( $login . '@example.com' ) );

		$id = wp_insert_user(
			array(
				'user_login'   => $login,
				'user_pass'    => wp_generate_password( 32, true, true ), // Random and never shown.
				'user_email'   => $login . '@example.com',
				'first_name'   => $first,
				'last_name'    => $last,
				'display_name' => $first . ' ' . $last,
				'description'  => $with_bio ? DCME_Text::paragraph( 3 ) : '',
				'role'         => $role,
			)
		);
		if ( ! is_wp_error( $id ) ) {
			DCME_Data::mark( 'user', $id );
		}
		return $id;
	}

	/**
	 * Create one post.
	 *
	 * @param array $args Validated: post_type, from, to (Y-m-d), images, terms.
	 * @return int|WP_Error
	 */
	public static function post( $args ) {
		$id = wp_insert_post(
			array(
				'post_title'   => DCME_Text::title(),
				'post_content' => DCME_Text::post_content(),
				'post_status'  => 'publish',
				'post_author'  => get_current_user_id(),
				'post_date'    => self::random_date( $args['from'], $args['to'] ),
				'post_type'    => $args['post_type'],
				'ping_status'  => 'closed',
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		DCME_Data::mark( 'post', $id );

		if ( $args['terms'] ) {
			foreach ( get_object_taxonomies( $args['post_type'], 'objects' ) as $taxonomy ) {
				if ( $taxonomy->show_ui && 'post_format' !== $taxonomy->name ) {
					self::assign_terms( $id, $taxonomy->name, DCME_Text::TERMS );
				}
			}
		}
		if ( $args['images'] ) {
			$pool = self::pool( 'posts' );
			if ( ! $pool ) {
				return new WP_Error( 'dcme_pool', __( 'The image folder is empty.', 'dummy-content-made-easy' ) );
			}
			$image = self::image( $pool[ array_rand( $pool ) ], $id );
			if ( is_wp_error( $image ) ) {
				return $image;
			}
			set_post_thumbnail( $id, $image );
		}
		return $id;
	}

	/**
	 * Create one approved comment.
	 *
	 * Uses wp_insert_comment(), which does not send notification emails.
	 *
	 * @param array $args Validated: post_id (0 for a random dummy post), emails, replies.
	 * @return int|WP_Error
	 */
	public static function comment( $args ) {
		$post = get_post( $args['post_id'] ? $args['post_id'] : self::random_post() );
		if ( ! $post ) {
			return new WP_Error( 'dcme_post', __( 'There are no published dummy posts yet. Generate some first, or choose a post.', 'dummy-content-made-easy' ) );
		}

		if ( $args['emails'] ) {
			$email = $args['emails'][ array_rand( $args['emails'] ) ];
			$name  = self::name_from_email( $email );
		} else {
			$name = DCME_Text::pick( DCME_Text::FIRST_NAMES )[0] . ' ' . DCME_Text::pick( DCME_Text::LAST_NAMES )[0];
			// Unguessable on purpose: WordPress can publish a visitor's comment without approval when the name and email match an approved one.
			$email = strtolower( str_replace( ' ', '.', $name ) ) . '.' . bin2hex( random_bytes( 8 ) ) . '@example.com';
		}

		$parent = $args['replies'] && wp_rand( 1, 100 ) <= 35 ? self::comment_to_answer( $post->ID ) : null;
		$after  = $parent ? strtotime( $parent->comment_date_gmt . ' UTC' ) : get_post_timestamp( $post );
		$date   = gmdate( 'Y-m-d H:i:s', wp_rand( min( (int) $after, time() ), time() ) );

		$id = wp_insert_comment(
			array(
				'comment_post_ID'      => $post->ID,
				'comment_author'       => $name,
				'comment_author_email' => $email,
				'comment_content'      => DCME_Text::paragraph( wp_rand( 1, 3 ) ),
				'comment_date'         => get_date_from_gmt( $date ),
				'comment_date_gmt'     => $date,
				'comment_parent'       => $parent ? (int) $parent->comment_ID : 0,
				'comment_approved'     => 1,
			)
		);
		if ( ! $id ) {
			return new WP_Error( 'dcme_comment', __( 'The comment could not be saved.', 'dummy-content-made-easy' ) );
		}
		DCME_Data::mark( 'comment', $id );
		return $id;
	}

	/**
	 * A random published dummy post.
	 *
	 * @return int Post ID, or 0 when there are none.
	 */
	private static function random_post() {
		static $ids = null;
		if ( null === $ids ) {
			$types = DCME_Data::comment_post_types();
			$ids   = array_values(
				array_filter(
					DCME_Data::page( 'posts', '', 'date', 'desc', 1, 200 ),
					static function ( $id ) use ( $types ) {
						return 'publish' === get_post_status( $id ) && in_array( get_post_type( $id ), $types, true );
					}
				)
			);
		}
		return $ids ? $ids[ array_rand( $ids ) ] : 0;
	}

	/**
	 * Pick a dummy comment that can still be replied to within the site's nesting limit.
	 *
	 * @param int $post_id Post ID.
	 * @return WP_Comment|null
	 */
	private static function comment_to_answer( $post_id ) {
		if ( ! get_option( 'thread_comments' ) ) {
			return null;
		}
		$comments = get_comments(
			array(
				'post_id'  => $post_id,
				'status'   => 'approve',
				'number'   => 50,
				'meta_key' => DCME_Data::KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			)
		);
		if ( ! $comments ) {
			return null;
		}
		$comment = $comments[ array_rand( $comments ) ];
		$depth   = 1;
		$up      = $comment;
		while ( $up && $up->comment_parent ) {
			$up = get_comment( $up->comment_parent );
			++$depth;
		}
		return $depth < (int) get_option( 'thread_comments_depth' ) ? $comment : null;
	}

	/**
	 * The name to show for a known email address, so one address is always one person.
	 *
	 * @param string $email Email address.
	 * @return string
	 */
	private static function name_from_email( $email ) {
		$user = get_user_by( 'email', $email );
		if ( $user ) {
			return $user->display_name;
		}
		$name = trim( preg_replace( '/[^\p{L}]+/u', ' ', strtok( strtok( $email, '@' ), '+' ) ) );
		return '' !== $name ? ucwords( $name ) : $email;
	}

	/**
	 * Create one simple product through the WooCommerce API, so lookup tables stay correct.
	 *
	 * @param array $args Validated: sale, same_price (price or empty string), images.
	 * @return int|WP_Error
	 */
	public static function product( $args ) {
		$pool = self::pool( 'products' );
		if ( ! $pool ) {
			return new WP_Error( 'dcme_pool', __( 'The image folder is empty.', 'dummy-content-made-easy' ) );
		}
		$file  = $pool[ array_rand( $pool ) ];
		$name  = ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $file, PATHINFO_FILENAME ) ) ); // ceramic-mug.jpg => Ceramic Mug.
		$price = '' !== $args['same_price'] ? (float) $args['same_price'] : wp_rand( 500, 25000 ) / 100;

		$product = new WC_Product_Simple();
		$product->set_name( DCME_Text::pick( DCME_Text::PRODUCT_STYLES )[0] . ' ' . $name );
		$product->set_status( 'publish' );
		$product->set_description( DCME_Text::paragraph() . "\n\n" . DCME_Text::paragraph() );
		$product->set_short_description( DCME_Text::sentence() );
		$product->set_regular_price( wc_format_decimal( $price, wc_get_price_decimals() ) );
		if ( $args['sale'] ) {
			$discount = '' !== $args['same_price'] ? 0.8 : wp_rand( 60, 90 ) / 100;
			$product->set_sale_price( wc_format_decimal( $price * $discount, wc_get_price_decimals() ) );
		}
		$id = $product->save();
		if ( ! $id ) {
			return new WP_Error( 'dcme_product', __( 'WooCommerce could not save the product.', 'dummy-content-made-easy' ) );
		}
		DCME_Data::mark( 'post', $id );
		self::assign_terms( $id, 'product_cat', DCME_Text::PRODUCT_TERMS );

		if ( $args['images'] ) {
			$image = self::image( $file, $id );
			if ( is_wp_error( $image ) ) {
				return $image;
			}
			$product = wc_get_product( $id );
			$product->set_image_id( $image );
			$product->save();
		}
		return $id;
	}

	/**
	 * Random local date in a range. Never later than now unless the range ends in the future.
	 *
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @return string
	 */
	private static function random_date( $from, $to ) {
		$zone  = wp_timezone();
		$start = ( new DateTimeImmutable( $from . ' 00:00:00', $zone ) )->getTimestamp();
		$end   = ( new DateTimeImmutable( $to . ' 23:59:59', $zone ) )->getTimestamp();
		if ( wp_date( 'Y-m-d' ) === $to ) {
			$end = max( $start, time() );
		}
		return wp_date( 'Y-m-d H:i:s', wp_rand( $start, $end ) );
	}

	/**
	 * Give an item one random term, creating dummy terms when a taxonomy has fewer than five.
	 *
	 * @param int    $id       Post ID.
	 * @param string $taxonomy Taxonomy.
	 * @param string $names    Space separated names for new terms.
	 */
	private static function assign_terms( $id, $taxonomy, $names ) {
		if ( ! isset( self::$terms[ $taxonomy ] ) ) {
			$args = array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'fields'     => 'ids',
			);
			$ids  = get_terms( $args );
			$ids  = is_wp_error( $ids ) ? array() : array_map( 'intval', $ids );
			$ids  = array_values( array_diff( $ids, array( (int) get_option( 'default_' . $taxonomy ) ) ) ); // Skip "Uncategorized".
			$pool = explode( ' ', $names );
			shuffle( $pool );
			$needed = self::MIN_TERMS - count( $ids );
			while ( $needed > 0 && $pool ) {
				$term = wp_insert_term( array_pop( $pool ), $taxonomy );
				if ( ! is_wp_error( $term ) ) {
					DCME_Data::mark( 'term', (int) $term['term_id'] );
					$ids[] = (int) $term['term_id'];
					--$needed;
				}
			}
			self::$terms[ $taxonomy ] = $ids;
		}
		$ids = self::$terms[ $taxonomy ];
		if ( $ids ) {
			wp_set_object_terms( $id, array( $ids[ array_rand( $ids ) ] ), $taxonomy );
		}
	}

	/**
	 * Files in one of the bundled image folders. Any image added to the folder is picked up.
	 *
	 * @param string $set posts or products.
	 * @return string[] Absolute paths.
	 */
	private static function pool( $set ) {
		$files = array();
		foreach ( (array) scandir( DCME_DIR . 'assets/images/' . $set ) as $file ) {
			if ( preg_match( '/\.(jpe?g|png|webp)$/i', (string) $file ) ) {
				$files[] = DCME_DIR . 'assets/images/' . $set . '/' . $file;
			}
		}
		return $files;
	}

	/**
	 * Add a separate copy of a pool image to the media library for one post.
	 *
	 * The post ID makes the title and file name unique, so every post has an image of its own.
	 *
	 * @param string $source  Path of the pool image.
	 * @param int    $post_id Post the image belongs to.
	 * @return int|WP_Error
	 */
	private static function image( $source, $post_id ) {
		$title  = get_the_title( $post_id ) . ' ' . $post_id;
		$name   = sanitize_title( $title ) . '.' . strtolower( pathinfo( $source, PATHINFO_EXTENSION ) );
		$upload = wp_upload_bits( $name, null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local bundled file.
		if ( ! empty( $upload['error'] ) ) {
			return new WP_Error( 'dcme_image', $upload['error'] );
		}
		$id = wp_insert_attachment(
			array(
				'post_mime_type' => $upload['type'],
				'post_title'     => $title,
				'post_status'    => 'inherit',
			),
			$upload['file'],
			$post_id,
			true
		);
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $upload['file'] );
			return $id;
		}
		DCME_Data::mark( 'post', $id );
		update_post_meta( $id, '_wp_attachment_image_alt', get_the_title( $post_id ) );
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		return $id;
	}
}
