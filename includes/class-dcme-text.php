<?php
/**
 * Small built-in source of random names, text and product names.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Random text.
 */
class DCME_Text {

	const FIRST_NAMES = 'Amina Achieng Wanjiru Njeri Kamau Otieno Kiprop Baraka Zawadi Chipo Thabo Kofi Ama Chinedu Ngozi Tunde Fatima Omar Layla Yusuf Aisha Priya Arjun Ananya Rahul Mei Wei Yuki Haruto Sakura Min Jisoo Linh Sofia Mateo Valentina Diego Camila Lucas Isabella Gabriel Emma Oliver Charlotte Noah Amelia Liam Ava Ethan Freya Oscar Ingrid Lars Astrid Elena Marco Giulia Luca Chloe Hugo Marie Jonas Hannah Felix Klara Pavel Irina Mila Aleksander Zofia Grace David Ruth Samuel Esther Daniel Naomi';

	const LAST_NAMES = 'Mwangi Odhiambo Wambui Kariuki Cheruiyot Mutua Njoroge Barasa Moyo Dlamini Mensah Owusu Okafor Adeyemi Balogun Hassan Farah Khalil Haddad Rahman Sharma Patel Iyer Gupta Chen Wang Tanaka Suzuki Kim Park Nguyen Garcia Martinez Rodriguez Silva Santos Costa Smith Johnson Brown Wilson Taylor Clark Walker Murphy Campbell Hansen Larsen Berg Rossi Ricci Dubois Moreau Weber Schmidt Fischer Novak Kowalski Petrov Ivanova';

	const WORDS = 'lorem ipsum dolor sit amet consectetur adipiscing elit sed eiusmod tempor incididunt labore magna aliqua enim minim veniam quis nostrud exercitation ullamco laboris nisi aliquip commodo consequat duis aute irure reprehenderit voluptate velit esse cillum fugiat nulla pariatur excepteur sint occaecat cupidatat non proident sunt culpa officia deserunt mollit anim laborum perspiciatis unde omnis iste natus error voluptatem accusantium doloremque laudantium totam aperiam eaque ipsa quae inventore veritatis quasi architecto beatae vitae dicta explicabo nemo ipsam quia voluptas aspernatur odit fugit consequuntur magni dolores ratione sequi nesciunt neque porro quisquam';

	const TERMS = 'Travel Recipes Gardening Photography Music Health Finance Technology Design Culture Science History Fashion Fitness Books Movies Nature Business Education Sports Family Crafts Architecture Wellness Outdoors Language Coffee Cycling Startups Wildlife';

	const PRODUCT_TERMS = 'Kitchen Homeware Lighting Accessories Clothing Stationery Furniture Decor Gifts Audio Storage Garden';

	const PRODUCT_STYLES = 'Classic Modern Everyday Handmade Compact Vintage Premium Minimal Rustic Studio Coastal Highland Urban Heritage Slim Cosy';

	/**
	 * Pick random words from a space separated list.
	 *
	 * @param string $source Word list.
	 * @param int    $count  Number of words.
	 * @return string[]
	 */
	public static function pick( $source, $count = 1 ) {
		$list = explode( ' ', $source );
		$out  = array();
		for ( $i = 0; $i < $count; $i++ ) {
			$out[] = $list[ wp_rand( 0, count( $list ) - 1 ) ];
		}
		return $out;
	}

	/**
	 * A sentence.
	 *
	 * @param int $min Minimum words.
	 * @param int $max Maximum words.
	 * @return string
	 */
	public static function sentence( $min = 6, $max = 14 ) {
		return ucfirst( implode( ' ', self::pick( self::WORDS, wp_rand( $min, $max ) ) ) ) . '.';
	}

	/**
	 * A paragraph.
	 *
	 * @param int $sentences Number of sentences.
	 * @return string
	 */
	public static function paragraph( $sentences = 0 ) {
		$out = array();
		$n   = $sentences ? $sentences : wp_rand( 3, 6 );
		while ( $n-- ) {
			$out[] = self::sentence();
		}
		return implode( ' ', $out );
	}

	/**
	 * A post title.
	 *
	 * @return string
	 */
	public static function title() {
		return rtrim( self::sentence( 3, 8 ), '.' );
	}

	/**
	 * Post content using common blocks, so themes get more than plain paragraphs to style.
	 *
	 * @return string
	 */
	public static function post_content() {
		$p     = static function () {
			return "<!-- wp:paragraph -->\n<p>" . self::paragraph() . "</p>\n<!-- /wp:paragraph -->";
		};
		$items = '';
		for ( $i = wp_rand( 3, 5 ); $i > 0; $i-- ) {
			$items .= "<!-- wp:list-item -->\n<li>" . self::sentence( 3, 7 ) . "</li>\n<!-- /wp:list-item -->\n";
		}
		return implode(
			"\n\n",
			array(
				$p(),
				$p(),
				"<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . self::title() . "</h2>\n<!-- /wp:heading -->",
				$p(),
				"<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $items . "</ul>\n<!-- /wp:list -->",
				"<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">" . $p() . "</blockquote>\n<!-- /wp:quote -->",
				$p(),
			)
		);
	}
}
