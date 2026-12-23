<?php
/**
 * Marks generated items and finds them again.
 *
 * Every generated item stores its OWN ID in a protected meta key. An item only
 * counts as dummy content when the stored ID matches, so a copy made with a
 * "duplicate post" plugin (which copies the meta too) is never deleted.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Data lookups.
 */
class DCME_Data {

	const KEY = '_dcme_generated';

	/** Meta keys used by WP Dummy Content Generator, stored with the value "true". */
	const LEGACY = array(
		'legacy_posts'  => 'wp_dummy_content_generator_post',
		'legacy_images' => 'wp_dummy_content_generator_attachment',
		'legacy_users'  => 'wp_dummy_content_generator_user',
	);

	/**
	 * All item types, in the order "delete everything" should process them.
	 *
	 * @return string[]
	 */
	public static function types() {
		$types = array( 'comments', 'products', 'posts', 'pages', 'images', 'terms', 'users' );
		return self::has_woocommerce() ? $types : array_values( array_diff( $types, array( 'products' ) ) );
	}

	/**
	 * Whether WooCommerce is active.
	 *
	 * @return bool
	 */
	public static function has_woocommerce() {
		return class_exists( 'WooCommerce' );
	}

	/**
	 * Mark an item as generated.
	 *
	 * @param string $object_type post, user, term or comment.
	 * @param int    $id          Object ID.
	 */
	public static function mark( $object_type, $id ) {
		update_metadata( $object_type, $id, self::KEY, (string) $id );
	}

	/**
	 * Capability needed to delete a given type.
	 *
	 * @param string $type Item type.
	 * @return bool
	 */
	public static function can_delete( $type ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}
		if ( in_array( $type, array( 'users', 'legacy_users' ), true ) ) {
			return current_user_can( is_multisite() ? 'remove_users' : 'delete_users' );
		}
		return true;
	}

	/**
	 * Build the shared FROM/WHERE part of a lookup.
	 *
	 * Only fixed table names and constants are interpolated; values go through prepare().
	 *
	 * @param string $type Item type.
	 * @return array{0:string,1:string,2:array} ID column, SQL, prepare() values.
	 */
	private static function source( $type ) {
		global $wpdb;

		$legacy = isset( self::LEGACY[ $type ] );
		$key    = $legacy ? self::LEGACY[ $type ] : self::KEY;
		$kind   = $legacy ? substr( $type, 7 ) : $type;

		if ( 'terms' === $kind ) {
			return array(
				'tt.term_id',
				"FROM {$wpdb->termmeta} m
				INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = m.term_id
				WHERE m.meta_key = %s AND m.meta_value = m.term_id",
				array( $key ),
			);
		}

		if ( 'comments' === $kind ) {
			return array(
				'c.comment_ID',
				"FROM {$wpdb->comments} c
				INNER JOIN {$wpdb->commentmeta} m ON m.comment_id = c.comment_ID
				WHERE m.meta_key = %s AND m.meta_value = c.comment_ID",
				array( $key ),
			);
		}

		if ( 'users' === $kind ) {
			$match  = $legacy ? "m.meta_value = 'true'" : 'm.meta_value = u.ID';
			$values = array( $key );
			$site   = '';
			if ( is_multisite() ) {
				$site   = "INNER JOIN {$wpdb->usermeta} c ON c.user_id = u.ID AND c.meta_key = %s";
				$values = array( $wpdb->get_blog_prefix() . 'capabilities', $key );
			}
			return array(
				'u.ID',
				"FROM {$wpdb->users} u {$site}
				INNER JOIN {$wpdb->usermeta} m ON m.user_id = u.ID
				WHERE m.meta_key = %s AND {$match}",
				$values,
			);
		}

		if ( 'images' === $kind ) {
			$post_type = "p.post_type = 'attachment'";
		} elseif ( 'products' === $kind ) {
			$post_type = "p.post_type = 'product'";
		} elseif ( 'pages' === $kind ) {
			$post_type = "p.post_type = 'page'";
		} elseif ( ! $legacy && self::has_woocommerce() ) {
			$post_type = "p.post_type NOT IN ( 'attachment', 'revision', 'page', 'product' )";
		} elseif ( ! $legacy ) {
			$post_type = "p.post_type NOT IN ( 'attachment', 'revision', 'page' )";
		} else {
			$post_type = "p.post_type NOT IN ( 'attachment', 'revision' )";
		}
		$match = $legacy ? "m.meta_value = 'true'" : 'm.meta_value = p.ID';

		return array(
			'p.ID',
			"FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID
			WHERE m.meta_key = %s AND {$match} AND {$post_type}",
			array( $key ),
		);
	}

	/**
	 * Count generated items of a type.
	 *
	 * @param string $type   Item type.
	 * @param string $search Optional search text.
	 * @return int
	 */
	public static function count( $type, $search = '' ) {
		global $wpdb;
		list( $col, $sql, $values ) = self::source( $type );
		list( $sql, $values )       = self::add_search( $type, $sql, $values, $search );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Fixed SQL fragments from source().
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT( DISTINCT {$col} ) {$sql}", $values ) );
	}

	/**
	 * IDs after a cursor, for batch deletion.
	 *
	 * @param string $type  Item type.
	 * @param int    $after Only IDs greater than this.
	 * @param int    $limit Maximum number.
	 * @return int[]
	 */
	public static function batch( $type, $after, $limit ) {
		global $wpdb;
		list( $col, $sql, $values ) = self::source( $type );
		$values[]                   = $after;
		$values[]                   = $limit;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Fixed SQL fragments from source().
		return array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT {$col} AS id {$sql} AND {$col} > %d ORDER BY {$col} ASC LIMIT %d", $values ) ) );
	}

	/**
	 * One page of IDs for the list screens.
	 *
	 * @param string $type    Item type.
	 * @param string $search  Search text.
	 * @param string $orderby Key from sortable().
	 * @param string $order   asc or desc.
	 * @param int    $page    Page number, from 1.
	 * @param int    $per     Items per page.
	 * @return int[]
	 */
	public static function page( $type, $search, $orderby, $order, $page, $per ) {
		global $wpdb;
		list( $col, $sql, $values ) = self::source( $type );
		list( $sql, $values )       = self::add_search( $type, $sql, $values, $search );

		$sortable = self::sortable( $type );
		$sort     = isset( $sortable[ $orderby ] ) ? $sortable[ $orderby ] : $col;
		$dir      = 'asc' === $order ? 'ASC' : 'DESC';
		$values[] = $per;
		$values[] = ( max( 1, $page ) - 1 ) * $per;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Fixed SQL fragments; sort column and direction are whitelisted above.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT DISTINCT {$col} AS id, {$sort} AS sort_value {$sql} ORDER BY sort_value {$dir}, id {$dir} LIMIT %d OFFSET %d", $values ) );
		return array_map( 'intval', wp_list_pluck( $rows, 'id' ) );
	}

	/**
	 * Sortable columns for a list screen, mapped to real columns.
	 *
	 * @param string $type Item type.
	 * @return array<string,string>
	 */
	public static function sortable( $type ) {
		if ( 'users' === $type ) {
			return array(
				'name'  => 'u.display_name',
				'email' => 'u.user_email',
			);
		}
		if ( 'comments' === $type ) {
			return array(
				'author' => 'c.comment_author',
				'date'   => 'c.comment_date',
			);
		}
		$columns = array(
			'title' => 'p.post_title',
			'date'  => 'p.post_date',
		);
		if ( 'posts' === $type ) {
			$columns['type'] = 'p.post_type';
		}
		return $columns;
	}

	/**
	 * Add a search condition.
	 *
	 * @param string $type   Item type.
	 * @param string $sql    SQL so far.
	 * @param array  $values Values so far.
	 * @param string $search Search text.
	 * @return array{0:string,1:array}
	 */
	private static function add_search( $type, $sql, $values, $search ) {
		global $wpdb;
		if ( '' === $search ) {
			return array( $sql, $values );
		}
		$like = '%' . $wpdb->esc_like( $search ) . '%';
		if ( 'users' === $type ) {
			$sql .= ' AND ( u.display_name LIKE %s OR u.user_email LIKE %s )';
			array_push( $values, $like, $like );
		} elseif ( 'comments' === $type ) {
			$sql .= ' AND ( c.comment_author LIKE %s OR c.comment_author_email LIKE %s OR c.comment_content LIKE %s )';
			array_push( $values, $like, $like, $like );
		} else {
			$sql     .= ' AND p.post_title LIKE %s';
			$values[] = $like;
		}
		return array( $sql, $values );
	}

	/**
	 * Counts for data left behind by WP Dummy Content Generator.
	 *
	 * @return array<string,int> Only types with at least one item.
	 */
	public static function legacy_counts() {
		$counts = array();
		foreach ( array_keys( self::LEGACY ) as $type ) {
			$counts[ $type ] = self::count( $type );
		}
		return array_filter( $counts );
	}

	/**
	 * Post types that can be filled with dummy posts.
	 *
	 * @return array<string,string> Name => label.
	 */
	public static function post_types() {
		$types = array();
		foreach ( get_post_types(
			array(
				'public'  => true,
				'show_ui' => true,
			),
			'objects'
		) as $type ) {
			if ( in_array( $type->name, array( 'attachment', 'page' ), true ) || ( 'product' === $type->name && self::has_woocommerce() ) ) {
				continue; // Pages and products have their own screens.
			}
			$types[ $type->name ] = $type->labels->name;
		}
		return $types;
	}

	/**
	 * Published content that comments can be added to, newest first.
	 *
	 * @param string $search Optional title search, or a post ID.
	 * @return array<int,string> Post ID => label.
	 */
	public static function commentable( $search = '' ) {
		$args = array(
			'post_type'      => self::comment_post_types(),
			'post_status'    => 'publish',
			'posts_per_page' => 30,
			'no_found_rows'  => true,
		);
		if ( ctype_digit( $search ) ) {
			$args['post__in'] = array( (int) $search );
		} elseif ( '' !== $search ) {
			$args['s']              = $search;
			$args['search_columns'] = array( 'post_title' );
		}
		$out = array();
		foreach ( get_posts( $args ) as $post ) {
			$type  = get_post_type_object( $post->post_type );
			$title = wp_specialchars_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES );
			/* translators: 1: post title, 2: post type, 3: post ID. */
			$out[ $post->ID ] = sprintf( __( '%1$s (%2$s, ID %3$d)', 'dummy-content-made-easy' ), '' !== $title ? $title : __( '(no title)', 'dummy-content-made-easy' ), $type->labels->singular_name, $post->ID );
		}
		return $out;
	}

	/**
	 * Post types that accept comments. WooCommerce products use reviews instead, so they are left out.
	 *
	 * @return string[]
	 */
	public static function comment_post_types() {
		$types = array_intersect( get_post_types_by_support( 'comments' ), get_post_types( array( 'public' => true ) ) );
		return array_values( array_diff( $types, self::has_woocommerce() ? array( 'attachment', 'product' ) : array( 'attachment' ) ) );
	}
}
