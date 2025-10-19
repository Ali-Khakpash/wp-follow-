<?php

/**

 * Functions and definitions

 *

 * @link https://developer.wordpress.org/themes/basics/theme-functions/

 *

 * @package carbon-agency

 * @since 1.0.0

 */



if ( ! defined( 'ABSPATH' ) ) {

	exit; // Exit if accessed directly.

}



/**

 * The theme version.

 *

 * @since 1.0.0

 */

define( 'carbon_agency_VERSION', wp_get_theme()->get( 'Version' ) );



/**

 * Add theme support for block styles and editor style.

 *

 * @since 1.0.0

 *

 * @return void

 */

function carbon_agency_setup() {

	add_editor_style( './assets/css/style-shared.css' );



	/*

	 * Load additional block styles.

	 */

	$styled_blocks = array( 'button', 'quote', 'navigation', 'search', 'blocks' );

	foreach ( $styled_blocks as $block_name ) {

		$args = array(

			'handle' => "carbon-agency-$block_name",

			'src'    => get_theme_file_uri( "assets/css/blocks/$block_name.min.css" ),

			'path'   => get_theme_file_path( "assets/css/blocks/$block_name.min.css" ),

		);

		// Replace the "core" prefix if you are styling blocks from plugins.

		wp_enqueue_block_style( "core/$block_name", $args );

	}

}

add_action( 'after_setup_theme', 'carbon_agency_setup' );



/**

 * Enqueue the CSS files.

 *

 * @since 1.0.0

 *

 * @return void

 */

function carbon_agency_styles() {

	wp_enqueue_style(

		'carbon-agency-style',

		get_stylesheet_uri(),

		array(),

		time() // forces browser to load fresh CSS


	);

	wp_enqueue_style(

		'carbon-agency-shared-styles',

		get_theme_file_uri( 'assets/css/style-shared.css' ),

		array(),

		time() // also update shared CSS


	);

}

add_action( 'wp_enqueue_scripts', 'carbon_agency_styles' );



/**

 * Enqueue the admin CSS files.

 *

 * @since 1.0.0

 *

 * @return void

 */

function carbon_agency_admin_styles() {

	wp_enqueue_style(

		'carbon-agency-theme-info-style',

		get_template_directory_uri() . '/assets/css/theme-info.css',

		array(),

		carbon_agency_VERSION

	);

}

add_action( 'admin_enqueue_scripts', 'carbon_agency_admin_styles' );



/**

 * Custom Menu Page.

 *

 * @since 1.0.0

 *

 * @return void

 */

function carbon_agency_menu_page() {

	add_submenu_page(

		'themes.php',                  // Parent slug: 'Appearance'

		'Theme Page',                  // Page title

		'Carbon Agency Info',          // Menu title

		'manage_options',              // Capability

		'theme-menu-page',             // Menu slug

		'carbon_agency_menu_page_callback' // Callback function

	);

}

add_action( 'admin_menu', 'carbon_agency_menu_page' );



function carbon_agency_menu_page_callback() {

	$theme         = wp_get_theme();

	$theme_name    = $theme->get( 'Name' );

	$theme_version = $theme->get( 'Version' );

	$theme_slug    = $theme->get_template();

	?>

	<div class="theme-wrap">

		<div class="theme-wrap-inner">

			<h1><?php echo esc_html__( 'Welcome to the', 'carbon-agency' ) . ' ' . esc_html( $theme_name ) . ' ' . esc_html( $theme_version ); ?></h1>

			<p><?php echo esc_html( $theme_name ) . ' ' . esc_html__( 'is now installed and ready to use.', 'carbon-agency' ); ?></p>

			<div class="quick-links">

				<?php

				// Corrected links and proper escaping

				echo '<a href="' . esc_url( 'https://www.kantipurthemes.com/carbon-pro' ) . '" target="_blank" class="button button-hero button-primary">' . esc_html__( 'Buy Pro', 'carbon-agency' ) . '</a>';

				echo '<a href="' . esc_url( 'https://www.kantipurthemes.com/' . $theme_slug ) . '" target="_blank" class="button button-hero button-secondary">' . esc_html__( 'Theme Info', 'carbon-agency' ) . '</a>';

				?>

			</div>

		</div>

	</div>

	<?php

}



// Filters and includes.

require_once get_theme_file_path( 'inc/filters.php' );

require_once get_theme_file_path( 'inc/register-block-variations.php' );

require_once get_theme_file_path( 'inc/register-block-styles.php' );

require_once get_theme_file_path( 'inc/register-block-patterns.php' );



/**

 * Simple WhatsApp FAQ shortcode.

 */

function my_faq_whatsapp() {

	return '

	<div class="wrapper-faq-whatsapp">

		<a href="https://wa.me/+989301193394" class="message-box" target="_blank" rel="noopener noreferrer">

			<div class="message-text">

				پیام به واتس اپ پشتیبان فروش دوره

			</div>

		</a>

	</div>

	';

}

add_shortcode( 'faq_whatsapp', 'my_faq_whatsapp' );





function my_faq_price() {

	return '

	<div class="wrapper-faq-whatsapp">

		<a style="display:flex" href="#" class="message-box" target="" rel="noopener noreferrer">

				<span> قیمت اشتراک یکساله: 99 هزارتومان </span>

		</a>

	</div>

	';

}

add_shortcode( 'faq_price', 'my_faq_price' );





remove_filter('the_content', 'wpautop');

add_filter('the_content', 'wpautop', 99);

add_filter('the_content', 'shortcode_unautop');







// --- AJAX: مقایسه و ذخیره فالوئرها ---

add_action('wp_ajax_compare_followers', 'compare_followers_handler');



function compare_followers_handler() {

    check_ajax_referer('compare_followers_nonce');



    if ( ! is_user_logged_in() ) {

        wp_send_json_error('ابتدا وارد حساب خود شوید.');

    }



    $user_id       = get_current_user_id();

    $new_followers = json_decode( stripslashes( $_POST['followers'] ), true );



    if ( ! is_array( $new_followers ) ) {

        wp_send_json_error('داده‌های فالوورها معتبر نیست.');

    }



    // خواندن فالوئرهای قبلی

    $old_followers = get_user_meta( $user_id, 'ig_last_followers', true );

    if ( ! is_array( $old_followers ) ) {

        $old_followers = [];

    }



    // مقایسه فالوئرها

    $unfollowers   = array_values( array_diff( $old_followers, $new_followers ) );

    $just_followed = array_values( array_diff( $new_followers, $old_followers ) );



    // ذخیره فالوئرهای جدید

    update_user_meta( $user_id, 'ig_last_followers', $new_followers );



    // ذخیره تاریخ و زمان آنفالوئرها بدون تکرار

    if ( ! empty( $unfollowers ) ) {

        $history = get_user_meta( $user_id, 'ig_unfollowers_history', true );

        if ( ! is_array( $history ) ) {

            $history = [];

        }



        $date = current_time( 'mysql' );



        foreach ( $unfollowers as $uf ) {

            $exists = false;

            foreach ( $history as $h ) {

                if ( $h['username'] === $uf ) {

                    $exists = true;

                    break;

                }

            }

            if ( ! $exists ) {

                $history[] = [

                    'username'  => $uf,

                    'timestamp' => $date

                ];

            }

        }



        update_user_meta( $user_id, 'ig_unfollowers_history', $history );

    }



    wp_send_json_success([

        'unfollowers'   => $unfollowers,

        'new_followers' => $just_followed

    ]);

}





add_filter('show_admin_bar', function($show) {

    return current_user_can('manage_options') ? $show : false;

});

