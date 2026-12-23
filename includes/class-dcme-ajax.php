<?php
/**
 * AJAX endpoints. The only place where content is created or deleted.
 *
 * Every request must pass a capability check AND a nonce that is specific to
 * both the action and the content type. wp_send_json_* ends the request, so a
 * failed check can never fall through.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AJAX handlers.
 */
class DCME_Ajax {

	/** Items created per request. */
	const BATCH = array(
		'users'    => 5,
		'posts'    => 5,
		'pages'    => 5,
		'comments' => 20,
		'products' => 5,
	);

	/**
	 * Register hooks. No nopriv versions: visitors never reach these.
	 */
	public static function init() {
		add_action( 'wp_ajax_dcme_generate', array( __CLASS__, 'generate' ) );
		add_action( 'wp_ajax_dcme_delete', array( __CLASS__, 'delete' ) );
		add_action( 'wp_ajax_dcme_find', array( __CLASS__, 'find' ) );
	}

	/**
	 * Stop with an error.
	 *
	 * @param string $message Message.
	 * @param int    $status  HTTP status.
	 */
	private static function fail( $message, $status = 400 ) {
		wp_send_json_error( array( 'message' => $message ), $status );
	}

	/**
	 * Verify the request and return the content type.
	 *
	 * @param string   $action  generate or delete.
	 * @param string[] $allowed Allowed types.
	 * @return string
	 */
	private static function guard( $action, $allowed ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			self::fail( __( 'You are not allowed to do this.', 'dummy-content-made-easy' ), 403 );
		}
		$type = self::text( 'type' );
		if ( ! in_array( $type, $allowed, true ) ) {
			self::fail( __( 'Unknown content type.', 'dummy-content-made-easy' ) );
		}
		if ( ! check_ajax_referer( 'dcme_' . $action . '_' . $type, 'nonce', false ) ) {
			self::fail( __( 'Your session has expired. Reload the page and try again.', 'dummy-content-made-easy' ), 403 );
		}
		return $type;
	}

	/**
	 * Read a text value from the request.
	 *
	 * @param string $key Field name.
	 * @return string
	 */
	private static function text( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified in guard().
		return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	}

	/**
	 * Generate one batch.
	 */
	public static function generate() {
		$type  = self::guard( 'generate', array_keys( self::BATCH ) );
		$count = min( max( 1, absint( self::text( 'remaining' ) ) ), self::BATCH[ $type ] );
		$make  = self::maker( $type );

		wp_defer_term_counting( true );
		wp_defer_comment_counting( true );
		$created = 0;
		$error   = '';
		for ( $i = 0; $i < $count; $i++ ) {
			$result = $make();
			if ( is_wp_error( $result ) ) {
				$error = $result->get_error_message();
				break;
			}
			++$created;
		}
		wp_defer_term_counting( false );
		wp_defer_comment_counting( false );

		if ( $error ) {
			wp_send_json_error(
				array(
					'message' => $error,
					'created' => $created,
				),
				500
			);
		}
		wp_send_json_success( array( 'created' => $created ) );
	}

	/**
	 * Validate the options for a type and return a function that creates one item.
	 *
	 * @param string $type Content type.
	 * @return callable
	 */
	private static function maker( $type ) {
		if ( 'users' === $type ) {
			$role = self::text( 'role' );
			if ( ! current_user_can( 'create_users' ) || ! current_user_can( 'promote_users' ) ) {
				self::fail( __( 'You are not allowed to create users.', 'dummy-content-made-easy' ), 403 );
			}
			if ( ! array_key_exists( $role, get_editable_roles() ) ) {
				self::fail( __( 'Choose a valid role.', 'dummy-content-made-easy' ) );
			}
			$bio = '1' === self::text( 'bio' );
			return static function () use ( $role, $bio ) {
				return DCME_Generator::user( $role, $bio );
			};
		}

		if ( 'products' === $type ) {
			if ( ! DCME_Data::has_woocommerce() ) {
				self::fail( __( 'WooCommerce is not active.', 'dummy-content-made-easy' ) );
			}
			$price = '';
			if ( '1' === self::text( 'same_price' ) ) {
				$price = self::text( 'price' );
				if ( ! is_numeric( $price ) || $price <= 0 || $price > 1000000 ) {
					self::fail( __( 'Enter a price greater than zero.', 'dummy-content-made-easy' ) );
				}
			}
			$args = array(
				'same_price' => $price,
				'sale'       => '1' === self::text( 'sale' ),
				'images'     => '1' === self::text( 'images' ),
			);
			return static function () use ( $args ) {
				return DCME_Generator::product( $args );
			};
		}

		if ( 'comments' === $type ) {
			$post_id = 0;
			if ( 'random' !== self::text( 'where' ) ) {
				$post_id = absint( self::text( 'post_id' ) );
				$post    = $post_id ? get_post( $post_id ) : null;
				if ( ! $post || 'publish' !== $post->post_status || ! in_array( $post->post_type, DCME_Data::comment_post_types(), true ) ) {
					self::fail( __( 'Choose a published post.', 'dummy-content-made-easy' ) );
				}
			}
			$args = array(
				'post_id' => $post_id,
				'emails'  => self::emails(),
				'replies' => '1' === self::text( 'replies' ),
			);
			return static function () use ( $args ) {
				return DCME_Generator::comment( $args );
			};
		}

		if ( 'pages' === $type ) {
			$args = array(
				'post_type' => 'page',
				'from'      => wp_date( 'Y-m-d' ),
				'to'        => wp_date( 'Y-m-d' ),
				'images'    => '1' === self::text( 'images' ),
				'terms'     => false,
			);
			return static function () use ( $args ) {
				return DCME_Generator::post( $args );
			};
		}

		$post_type = self::text( 'post_type' );
		if ( ! array_key_exists( $post_type, DCME_Data::post_types() ) ) {
			self::fail( __( 'Choose a valid post type.', 'dummy-content-made-easy' ) );
		}
		$from = self::date( 'from' );
		$to   = self::date( 'to' );
		if ( $from > $to ) {
			self::fail( __( 'The start date must be before the end date.', 'dummy-content-made-easy' ) );
		}
		$args = array(
			'post_type' => $post_type,
			'from'      => $from,
			'to'        => $to,
			'images'    => '1' === self::text( 'images' ),
			'terms'     => '1' === self::text( 'terms' ),
		);
		return static function () use ( $args ) {
			return DCME_Generator::post( $args );
		};
	}

	/**
	 * Read the known email addresses. They are used for this request only and never saved as a setting.
	 *
	 * @return string[]
	 */
	private static function emails() {
		$emails = preg_split( '/[\s,;]+/', self::text( 'emails' ), -1, PREG_SPLIT_NO_EMPTY );
		foreach ( $emails as $email ) {
			if ( ! is_email( $email ) ) {
				/* translators: %s: the text that was entered. */
				self::fail( sprintf( __( '%s is not a valid email address.', 'dummy-content-made-easy' ), $email ) );
			}
		}
		$emails = array_values( array_unique( array_map( 'strtolower', $emails ) ) );
		if ( count( $emails ) > 5 ) {
			self::fail( __( 'Enter no more than five email addresses.', 'dummy-content-made-easy' ) );
		}
		return $emails;
	}

	/**
	 * Search for a post to add comments to.
	 */
	public static function find() {
		self::guard( 'find', array( 'comments' ) );
		$found = array();
		foreach ( DCME_Data::commentable( self::text( 'search' ) ) as $id => $label ) {
			$found[] = array(
				'id'    => $id,
				'label' => $label,
			);
		}
		wp_send_json_success( $found );
	}

	/**
	 * Read a Y-m-d date. Empty means today.
	 *
	 * @param string $key Field name.
	 * @return string
	 */
	private static function date( $key ) {
		$value = self::text( $key );
		if ( '' === $value ) {
			return wp_date( 'Y-m-d' );
		}
		if ( ! preg_match( '/^([12]\d{3})-(\d{2})-(\d{2})$/', $value, $m ) || ! checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
			self::fail( __( 'Enter valid dates.', 'dummy-content-made-easy' ) );
		}
		return $value;
	}

	/**
	 * Delete one batch.
	 */
	public static function delete() {
		$type = self::guard( 'delete', array_merge( DCME_Data::types(), array_keys( DCME_Data::LEGACY ) ) );
		if ( ! DCME_Data::can_delete( $type ) ) {
			self::fail( __( 'You are not allowed to delete users.', 'dummy-content-made-easy' ), 403 );
		}
		wp_send_json_success( DCME_Cleaner::batch( $type, absint( self::text( 'cursor' ) ) ) );
	}
}
