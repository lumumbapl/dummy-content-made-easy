<?php
/**
 * Admin screens, assets and toolbar.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin UI.
 */
class DCME_Admin {

	const SLUG = 'dummy-content-made-easy';

	/** Menu icon as a data URI. */
	const ICON = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyMCAyMCI+PHBhdGggZmlsbD0iI2E3YWFhZCIgZmlsbC1ydWxlPSJldmVub2RkIiBkPSJNNCAxaDcuMkwxNiA1LjhWNy4xNjhBNi43IDYuNyAwIDAgMCA4LjA4IDE3LjVINGEyIDIgMCAwIDEtMi0yVjNhMiAyIDAgMCAxIDItMnpNNS4xNSA1LjJoMy4wOTk5OTk5OTk5OTk5OTk2YTAuNzUgMC43NSAwIDAgMSAwLjc1IDAuNzV2MGEwLjc1IDAuNzUgMCAwIDEgLTAuNzUgMC43NWgtMy4wOTk5OTk5OTk5OTk5OTk2YTAuNzUgMC43NSAwIDAgMSAtMC43NSAtMC43NXYtMGEwLjc1IDAuNzUgMCAwIDEgMC43NSAtMC43NXpNNS4xNSA4LjNoMC42MDAwMDAwMDAwMDAwMDAxYTAuNzUgMC43NSAwIDAgMSAwLjc1IDAuNzV2MGEwLjc1IDAuNzUgMCAwIDEgLTAuNzUgMC43NWgtMC42MDAwMDAwMDAwMDAwMDAxYTAuNzUgMC43NSAwIDAgMSAtMC43NSAtMC43NXYtMGEwLjc1IDAuNzUgMCAwIDEgMC43NSAtMC43NXpNNy42MDAwMDAwMDAwMDAwMDA1IDEzLjNhNS43IDUuNyAwIDEgMCAxMS40IDBhNS43IDUuNyAwIDEgMCAtMTEuNCAwek04LjkgMTMuM2E0LjQgNC40IDAgMSAwIDguOCAwYTQuNCA0LjQgMCAxIDAgLTguOCAwek0xMy4zIDEzLjNMMTMuMyA4LjlBNC40IDQuNCAwIDAgMSAxNy43IDEzLjN6TTEzLjMgMTMuM0wxMy4zIDE3LjdBNC40IDQuNCAwIDAgMSA4LjkgMTMuM3oiLz48L3N2Zz4=';

	/** The same icon as SVG paths on a 20 by 20 grid: the page, and the test marker on top of it. */
	const ICON_PAGE   = 'M4 1h7.2L16 5.8V7.168A6.7 6.7 0 0 0 8.08 17.5H4a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2zM5.15 5.2h3.0999999999999996a0.75 0.75 0 0 1 0.75 0.75v0a0.75 0.75 0 0 1 -0.75 0.75h-3.0999999999999996a0.75 0.75 0 0 1 -0.75 -0.75v-0a0.75 0.75 0 0 1 0.75 -0.75zM5.15 8.3h0.6000000000000001a0.75 0.75 0 0 1 0.75 0.75v0a0.75 0.75 0 0 1 -0.75 0.75h-0.6000000000000001a0.75 0.75 0 0 1 -0.75 -0.75v-0a0.75 0.75 0 0 1 0.75 -0.75z';
	const ICON_MARKER = 'M7.6000000000000005 13.3a5.7 5.7 0 1 0 11.4 0a5.7 5.7 0 1 0 -11.4 0zM8.9 13.3a4.4 4.4 0 1 0 8.8 0a4.4 4.4 0 1 0 -8.8 0zM13.3 13.3L13.3 8.9A4.4 4.4 0 0 1 17.7 13.3zM13.3 13.3L13.3 17.7A4.4 4.4 0 0 1 8.9 13.3z';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'admin_footer_text', array( __CLASS__, 'footer_text' ), 99 );
		add_filter( 'update_footer', array( __CLASS__, 'footer_text' ), 99 );
		add_action( 'admin_bar_menu', array( __CLASS__, 'toolbar' ), 100 );
		add_filter( 'plugin_action_links_' . self::SLUG . '/' . self::SLUG . '.php', array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Screens: slug suffix => menu label. The dashboard uses the plain plugin slug.
	 *
	 * @return array<string,string>
	 */
	private static function screens() {
		return array(
			'dashboard'  => __( 'Dashboard', 'dummy-content-made-easy' ),
			'generate'   => __( 'Generate Content', 'dummy-content-made-easy' ),
			'manage'     => __( 'Manage Content', 'dummy-content-made-easy' ),
			'thumbnails' => __( 'Manage Thumbnails', 'dummy-content-made-easy' ),
			'help'       => __( 'Get Help', 'dummy-content-made-easy' ),
		);
	}

	/**
	 * Tabs of a screen: key => label. The first one is the default.
	 *
	 * @param string $screen Screen key.
	 * @return array<string,string>
	 */
	public static function tabs( $screen ) {
		$tabs = array(
			'posts'    => __( 'Posts', 'dummy-content-made-easy' ),
			'pages'    => __( 'Pages', 'dummy-content-made-easy' ),
			'comments' => __( 'Comments', 'dummy-content-made-easy' ),
			'users'    => __( 'Users', 'dummy-content-made-easy' ),
			'products' => __( 'Products', 'dummy-content-made-easy' ),
		);
		if ( ! DCME_Data::has_woocommerce() ) {
			unset( $tabs['products'] );
		}
		if ( 'manage' === $screen ) {
			$tabs = array( 'overview' => __( 'Overview', 'dummy-content-made-easy' ) ) + $tabs;
		}
		return $tabs;
	}

	/**
	 * Ready-made sets for the Quick start card. Each step is a normal generate request.
	 *
	 * @return array<string,array{label:string,text:string,steps:array}>
	 */
	public static function quick_sets() {
		$recent = wp_date( 'Y-m-d', time() - 90 * DAY_IN_SECONDS );
		$year   = wp_date( 'Y-m-d', time() - YEAR_IN_SECONDS );
		$sets   = array(
			'blog'  => array(
				'label' => __( 'Blog', 'dummy-content-made-easy' ),
				'text'  => __( '20 posts with images, 5 pages, 5 authors and 40 comments', 'dummy-content-made-easy' ),
				'steps' => array(
					array(
						'type'  => 'users',
						'count' => 5,
						'role'  => 'author',
						'bio'   => 1,
					),
					array(
						'type'      => 'posts',
						'count'     => 20,
						'post_type' => 'post',
						'from'      => $recent,
						'images'    => 1,
						'terms'     => 1,
					),
					array(
						'type'  => 'pages',
						'count' => 5,
					),
					array(
						'type'    => 'comments',
						'count'   => 40,
						'where'   => 'random',
						'replies' => 1,
					),
				),
			),
			'shop'  => array(
				'label' => __( 'Shop', 'dummy-content-made-easy' ),
				'text'  => __( '30 products with images, 10 of them on sale, 5 pages and 10 customers', 'dummy-content-made-easy' ),
				'steps' => array(
					array(
						'type'   => 'products',
						'count'  => 20,
						'images' => 1,
					),
					array(
						'type'   => 'products',
						'count'  => 10,
						'images' => 1,
						'sale'   => 1,
					),
					array(
						'type'  => 'pages',
						'count' => 5,
					),
					array(
						'type'  => 'users',
						'count' => 10,
						'role'  => 'customer',
					),
				),
			),
			'large' => array(
				'label' => __( 'Large site', 'dummy-content-made-easy' ),
				'text'  => __( '500 posts over the past year, without images, to test speed and pagination', 'dummy-content-made-easy' ),
				'steps' => array(
					array(
						'type'      => 'posts',
						'count'     => 500,
						'post_type' => 'post',
						'from'      => $year,
						'terms'     => 1,
					),
				),
			),
		);
		if ( ! DCME_Data::has_woocommerce() ) {
			unset( $sets['shop'] );
		}
		return $sets;
	}

	/**
	 * The tab to show first. Comes from the URL, so a reload stays on the same tab.
	 *
	 * @param string $screen Screen key.
	 * @return string
	 */
	public static function active_tab( $screen ) {
		$tabs = self::tabs( $screen );
		$tab  = isset( $_GET['tab'] ) && is_string( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only.
		return isset( $tabs[ $tab ] ) ? $tab : (string) key( $tabs );
	}

	/**
	 * Labels for each kind of generated item.
	 *
	 * @return array<string,string>
	 */
	public static function labels() {
		return array(
			'products'      => __( 'Products', 'dummy-content-made-easy' ),
			'posts'         => __( 'Posts', 'dummy-content-made-easy' ),
			'pages'         => __( 'Pages', 'dummy-content-made-easy' ),
			'comments'      => __( 'Comments', 'dummy-content-made-easy' ),
			'images'        => __( 'Thumbnails', 'dummy-content-made-easy' ),
			'terms'         => __( 'Terms', 'dummy-content-made-easy' ),
			'users'         => __( 'Users', 'dummy-content-made-easy' ),
			'legacy_posts'  => __( 'Posts and products', 'dummy-content-made-easy' ),
			'legacy_images' => __( 'Thumbnails', 'dummy-content-made-easy' ),
			'legacy_users'  => __( 'Users', 'dummy-content-made-easy' ),
		);
	}

	/**
	 * Admin URL of a screen.
	 *
	 * @param string $screen Screen key.
	 * @param array  $args   Extra query arguments.
	 * @return string
	 */
	public static function url( $screen, $args = array() ) {
		$slug = 'dashboard' === $screen ? self::SLUG : 'dcme-' . $screen;
		return add_query_arg( array_merge( array( 'page' => $slug ), $args ), admin_url( 'admin.php' ) );
	}

	/**
	 * Register the menu. Every screen needs manage_options.
	 */
	public static function menu() {
		add_menu_page( 'Dummy Content Made Easy', __( 'Dummy Content', 'dummy-content-made-easy' ), 'manage_options', self::SLUG, array( __CLASS__, 'render' ), self::ICON, 76 );
		foreach ( self::screens() as $key => $label ) {
			add_submenu_page( self::SLUG, $label, $label, 'manage_options', 'dashboard' === $key ? self::SLUG : 'dcme-' . $key, array( __CLASS__, 'render' ) );
		}
	}

	/**
	 * The current plugin screen, or an empty string elsewhere.
	 *
	 * @return string
	 */
	private static function current_screen() {
		$page = isset( $_GET['page'] ) && is_string( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only.
		if ( self::SLUG === $page ) {
			return 'dashboard';
		}
		$key = 0 === strpos( $page, 'dcme-' ) ? substr( $page, 5 ) : '';
		return isset( self::screens()[ $key ] ) ? $key : '';
	}

	/**
	 * Output the current screen.
	 */
	public static function render() {
		$dcme_screen = self::current_screen();
		if ( ! $dcme_screen || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		require DCME_DIR . 'views/header.php';
		require DCME_DIR . 'views/' . $dcme_screen . '.php';
		require DCME_DIR . 'views/footer.php';
	}

	/**
	 * Remove the WordPress credit and version from the page footer, on plugin screens only.
	 *
	 * @param string $text Footer text.
	 * @return string
	 */
	public static function footer_text( $text ) {
		return self::current_screen() ? '' : $text;
	}

	/**
	 * Version for an asset. Changes whenever the file does, so browsers never keep an outdated copy.
	 *
	 * @param string $file Path inside the assets folder.
	 * @return string
	 */
	private static function asset_version( $file ) {
		return DCME_VERSION . '.' . (int) filemtime( DCME_DIR . 'assets/' . $file );
	}

	/**
	 * Front-end pages that show generated content of a type.
	 *
	 * @param string $type Tab key: posts, pages, comments, users or products.
	 * @return array<string,string> Label => URL. Empty when nothing can be viewed yet.
	 */
	public static function site_links( $type ) {
		$ids = DCME_Data::page( 'comments' === $type ? 'posts' : $type, '', '', 'desc', 1, 50 ); // Newest first.
		if ( 'users' === $type ) {
			return $ids ? array( __( 'Author page', 'dummy-content-made-easy' ) => get_author_posts_url( $ids[0] ) ) : array();
		}
		if ( 'comments' === $type ) {
			foreach ( DCME_Data::page( 'comments', '', '', 'desc', 1, 1 ) as $id ) {
				return array( __( 'Newest dummy comment', 'dummy-content-made-easy' ) => get_comment_link( $id ) );
			}
			return array();
		}

		$id = 0;
		foreach ( $ids as $candidate ) {
			if ( 'publish' === get_post_status( $candidate ) ) { // Skips scheduled and trashed items.
				$id = $candidate;
				break;
			}
		}
		if ( ! $id ) {
			return array();
		}
		if ( 'pages' === $type ) {
			return array( __( 'Newest dummy page', 'dummy-content-made-easy' ) => get_permalink( $id ) );
		}

		$post_type = get_post_type( $id );
		$product   = 'products' === $type;
		$links     = array(
			( $product ? __( 'Newest dummy product', 'dummy-content-made-easy' ) : __( 'Newest dummy post', 'dummy-content-made-easy' ) ) => get_permalink( $id ),
			( $product ? __( 'Shop page', 'dummy-content-made-easy' ) : __( 'Post list', 'dummy-content-made-easy' ) ) => get_post_type_archive_link( $post_type ),
		);
		foreach ( get_object_taxonomies( $post_type, 'objects' ) as $taxonomy ) {
			$terms = $taxonomy->public && $taxonomy->show_ui ? get_the_terms( $id, $taxonomy->name ) : false;
			if ( is_array( $terms ) ) {
				/* translators: 1: taxonomy name, such as Category. 2: term name. */
				$links[ sprintf( __( '%1$s: %2$s', 'dummy-content-made-easy' ), $taxonomy->labels->singular_name, $terms[0]->name ) ] = get_term_link( $terms[0] );
			}
		}
		$links[ __( 'Search results', 'dummy-content-made-easy' ) ] = add_query_arg( 'post_type', $post_type, get_search_link( strtok( get_the_title( $id ), ' ' ) ) );
		return array_filter( $links, 'is_string' );
	}

	/**
	 * Site details for bug reports. Nothing private: no addresses, names or keys.
	 *
	 * @return string
	 */
	public static function system_info() {
		$lines = array(
			'Dummy Content Made Easy: ' . DCME_VERSION,
			'WordPress: ' . get_bloginfo( 'version' ) . ( is_multisite() ? ' (multisite)' : '' ),
			'PHP: ' . PHP_VERSION,
			'WooCommerce: ' . ( defined( 'WC_VERSION' ) ? WC_VERSION : 'not active' ),
			'Theme: ' . wp_get_theme()->get( 'Name' ) . ' ' . wp_get_theme()->get( 'Version' ),
			'Memory limit: ' . ini_get( 'memory_limit' ),
		);
		return implode( "\n", $lines );
	}

	/**
	 * Load assets on plugin screens only.
	 */
	public static function assets() {
		if ( ! self::current_screen() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_enqueue_style( 'dcme-admin', DCME_URL . 'assets/css/admin.css', array(), self::asset_version( 'css/admin.css' ) );
		wp_enqueue_script( 'dcme-admin', DCME_URL . 'assets/js/admin.js', array(), self::asset_version( 'js/admin.js' ), true );

		$nonces = array();
		foreach ( array( 'users', 'posts', 'pages', 'comments', 'products' ) as $type ) {
			$nonces[ 'generate_' . $type ] = wp_create_nonce( 'dcme_generate_' . $type );
		}
		foreach ( array_merge( DCME_Data::types(), array_keys( DCME_Data::LEGACY ) ) as $type ) {
			$nonces[ 'delete_' . $type ] = wp_create_nonce( 'dcme_delete_' . $type );
		}
		$nonces['find_comments'] = wp_create_nonce( 'dcme_find_comments' );
		wp_localize_script(
			'dcme-admin',
			'dcme',
			array(
				'url'    => admin_url( 'admin-ajax.php' ),
				'nonces' => $nonces,
				'i18n'   => array(
					/* translators: 1: number created, 2: total. */
					'progress' => __( '%1$s of %2$s created', 'dummy-content-made-easy' ),
					/* translators: %s: number created. */
					'created'  => __( 'Done. %s created.', 'dummy-content-made-easy' ),
					/* translators: %s: number created. */
					'stopped'  => __( 'Stopped. %s created.', 'dummy-content-made-easy' ),
					/* translators: %s: number deleted. */
					'deleting' => __( '%s deleted so far. Keep this page open.', 'dummy-content-made-easy' ),
					/* translators: %s: number deleted. */
					'deleted'  => __( 'Done. %s deleted.', 'dummy-content-made-easy' ),
					/* translators: %s: number kept. */
					'kept'     => __( '%s kept because they are still in use or protected.', 'dummy-content-made-easy' ),
					'none'     => __( 'No matches', 'dummy-content-made-easy' ),
					'error'    => __( 'Something went wrong. Reload the page and try again.', 'dummy-content-made-easy' ),
				),
			)
		);
	}

	/**
	 * Toolbar shortcuts, for administrators only. These are plain links: deleting always needs confirmation.
	 *
	 * @param WP_Admin_Bar $bar Toolbar.
	 */
	public static function toolbar( $bar ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$bar->add_node(
			array(
				'id'    => 'dcme',
				'title' => '<span class="ab-icon" aria-hidden="true"><svg viewBox="0 0 20 20" width="20" height="20" fill="#a7aaad" style="display:block;margin-top:2px"><path fill-rule="evenodd" d="' . self::ICON_PAGE . self::ICON_MARKER . '"/></svg></span><span class="ab-label">' . esc_html__( 'Dummy Content', 'dummy-content-made-easy' ) . '</span>',
				'href'  => self::url( 'dashboard' ),
			)
		);
		$links = array(
			'users'    => __( 'Delete dummy users', 'dummy-content-made-easy' ),
			'posts'    => __( 'Delete dummy posts', 'dummy-content-made-easy' ),
			'pages'    => __( 'Delete dummy pages', 'dummy-content-made-easy' ),
			'comments' => __( 'Delete dummy comments', 'dummy-content-made-easy' ),
			'products' => __( 'Delete dummy products', 'dummy-content-made-easy' ),
			'images'   => __( 'Delete dummy thumbnails', 'dummy-content-made-easy' ),
			'all'      => __( 'Delete everything', 'dummy-content-made-easy' ),
		);
		if ( ! DCME_Data::has_woocommerce() ) {
			unset( $links['products'] );
		}
		foreach ( $links as $type => $label ) {
			$bar->add_node(
				array(
					'id'     => 'dcme-' . $type,
					'parent' => 'dcme',
					'title'  => esc_html( $label ),
					'href'   => self::url( 'manage', array( 'confirm' => $type ) ),
				)
			);
		}
	}

	/**
	 * Add a link on the Plugins screen.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::url( 'dashboard' ) ) . '">' . esc_html__( 'Dashboard', 'dummy-content-made-easy' ) . '</a>' );
		return $links;
	}

	/**
	 * Output a delete button that opens the confirmation dialog.
	 *
	 * @param string[] $types Types to delete, in order.
	 * @param string   $label Button text.
	 * @param int      $count Number of items.
	 * @param string   $id    Optional element ID.
	 */
	public static function delete_button( $types, $label, $count, $id = '' ) {
		printf(
			'<button type="button" class="dcme-btn dcme-btn--danger dcme-delete" data-types="%1$s" data-title="%2$s" data-users="%3$s"%4$s%5$s>%6$s</button>',
			esc_attr( implode( ',', $types ) ),
			/* translators: %s: number of items. */
			esc_attr( sprintf( _n( 'Delete %s item permanently?', 'Delete %s items permanently?', $count, 'dummy-content-made-easy' ), number_format_i18n( $count ) ) ),
			array_intersect( $types, array( 'users', 'legacy_users' ) ) ? '1' : '0',
			$id ? ' id="' . esc_attr( $id ) . '"' : '',
			$count ? '' : ' disabled',
			esc_html( $label )
		);
	}

	/**
	 * Output the tab bar. The links work without JavaScript; with it, tabs switch without a page load.
	 *
	 * @param string $screen Screen key.
	 * @param string $active Active tab.
	 */
	public static function tab_bar( $screen, $active ) {
		echo '<div class="dcme-tabs" role="tablist">';
		foreach ( self::tabs( $screen ) as $key => $label ) {
			$count = 'manage' === $screen && 'overview' !== $key;
			printf(
				'<a href="%1$s" class="dcme-tab%2$s" id="dcme-tab-%3$s" role="tab" aria-controls="dcme-panel-%3$s" aria-selected="%4$s" tabindex="%5$s" data-tab="%3$s">%6$s%7$s</a>',
				esc_url( self::url( $screen, array( 'tab' => $key ) ) ),
				$key === $active ? ' is-active' : '',
				esc_attr( $key ),
				$key === $active ? 'true' : 'false',
				$key === $active ? '0' : '-1',
				esc_html( $label ),
				$count ? ' <span class="dcme-count">' . esc_html( number_format_i18n( DCME_Data::count( $key ) ) ) . '</span>' : ''
			);
		}
		echo '</div>';
	}

	/**
	 * Open a tab panel.
	 *
	 * @param string $key    Tab key.
	 * @param string $active Active tab.
	 */
	public static function open_panel( $key, $active ) {
		printf(
			'<div class="dcme-panel" id="dcme-panel-%1$s" role="tabpanel" aria-labelledby="dcme-tab-%1$s" data-panel="%1$s"%2$s>',
			esc_attr( $key ),
			$key === $active ? '' : ' hidden'
		);
	}

	/**
	 * Output page links.
	 *
	 * @param string $url   Base URL.
	 * @param int    $page  Current page.
	 * @param int    $total Number of items.
	 * @param int    $per   Items per page.
	 */
	public static function pagination( $url, $page, $total, $per ) {
		$links = paginate_links(
			array(
				'base'    => add_query_arg( 'paged', '%#%', $url ),
				'format'  => '',
				'current' => $page,
				'total'   => (int) ceil( $total / $per ),
			)
		);
		if ( $links ) {
			echo '<nav class="dcme-pagination">' . wp_kses_post( $links ) . '</nav>';
		}
	}

	/**
	 * Output the button and progress bar shared by the generate forms.
	 *
	 * @param string $type  Content type.
	 * @param string $label Button text.
	 */
	public static function submit( $type, $label ) {
		?>
		<div class="dcme-actions">
			<button type="submit" class="dcme-btn dcme-btn--primary"><?php echo esc_html( $label ); ?></button>
			<button type="button" class="dcme-btn dcme-btn--ghost dcme-stop" hidden><?php esc_html_e( 'Stop', 'dummy-content-made-easy' ); ?></button>
		</div>
		<div class="dcme-progress" hidden>
			<div class="dcme-progress__bar"><span></span></div>
			<p class="dcme-progress__text" role="status"></p>
		</div>
		<p class="dcme-result" role="status" hidden>
			<span></span>
			<a href="<?php echo esc_url( self::url( 'manage', array( 'tab' => $type ) ) ); ?>"><?php esc_html_e( 'View them', 'dummy-content-made-easy' ); ?></a>
		</p>
		<?php
	}

	/**
	 * Output a form row with a toggle switch.
	 *
	 * @param string $type    Content type, to keep IDs unique on the page.
	 * @param string $name    Field name.
	 * @param string $label   Label.
	 * @param string $help    Description.
	 * @param bool   $checked Default state.
	 */
	public static function toggle( $type, $name, $label, $help, $checked = false ) {
		?>
		<tr>
			<th scope="row"><label for="dcme-<?php echo esc_attr( $type . '-' . $name ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<span class="dcme-toggle">
					<input type="checkbox" id="dcme-<?php echo esc_attr( $type . '-' . $name ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $checked ); ?>>
					<span class="dcme-toggle__slider" aria-hidden="true"></span>
				</span>
				<p class="description"><?php echo esc_html( $help ); ?></p>
			</td>
		</tr>
		<?php
	}

	/**
	 * Output the "how many" row.
	 *
	 * @param string $type Content type, to keep IDs unique on the page.
	 */
	public static function count_row( $type ) {
		?>
		<tr>
			<th scope="row"><label for="dcme-<?php echo esc_attr( $type ); ?>-count"><?php esc_html_e( 'How many', 'dummy-content-made-easy' ); ?></label></th>
			<td>
				<input type="number" id="dcme-<?php echo esc_attr( $type ); ?>-count" name="count" value="10" min="1" max="1000" required>
				<p class="description"><?php esc_html_e( 'Up to 1,000 at a time. Run it again if you need more.', 'dummy-content-made-easy' ); ?></p>
			</td>
		</tr>
		<?php
	}
}
