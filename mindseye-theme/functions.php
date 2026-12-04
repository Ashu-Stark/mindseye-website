<?php
/**
 * MindsEye theme functions.
 *
 * @package mindseye
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MINDSEYE_SETUP_VERSION', '5' );

require_once get_theme_file_path( 'inc/enquiry.php' );
require_once get_theme_file_path( 'inc/editor.php' );
require_once get_theme_file_path( 'inc/blog-seed.php' );
require_once get_theme_file_path( 'inc/elementor-pages.php' );

/**
 * Fonts + theme stylesheet (front end and editor).
 */
function mindseye_assets() {
	wp_enqueue_style(
		'mindseye-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'mindseye', get_stylesheet_uri(), array( 'mindseye-fonts' ), $ver );
	wp_enqueue_style( 'mindseye-motion', get_theme_file_uri( 'assets/css/motion.css' ), array( 'mindseye' ), $ver );
	wp_enqueue_style( 'mindseye-modern', get_theme_file_uri( 'assets/css/modern.css' ), array( 'mindseye-motion' ), $ver );
	wp_enqueue_script(
		'mindseye-motion',
		get_theme_file_uri( 'assets/js/motion.js' ),
		array(),
		$ver,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'mindseye_assets' );

function mindseye_editor_assets() {
	add_editor_style( array(
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap',
		'style.css',
	) );
}
add_action( 'after_setup_theme', 'mindseye_editor_assets' );

function mindseye_pattern_category() {
	register_block_pattern_category( 'mindseye', array( 'label' => __( 'MindsEye', 'mindseye' ) ) );
}
add_action( 'init', 'mindseye_pattern_category' );

/**
 * One-time site setup: creates the pages, sets the static front page,
 * the posts page and pretty permalinks. Runs once per MINDSEYE_SETUP_VERSION,
 * and never overwrites a page that already exists (matched by slug).
 *
 * Each page's content is a single Pattern block pointing at patterns/page-*.php,
 * so the content lives in the theme files. To edit a page in the editor
 * instead, open it and choose "Detach" on the pattern.
 */
function mindseye_setup_site() {
	if ( get_option( 'mindseye_setup_version' ) === MINDSEYE_SETUP_VERSION ) {
		return;
	}

	$pages = array(
		'home'     => array( 'Home', 'mindseye/page-home' ),
		'services' => array( 'Services', 'mindseye/page-services' ),
		'about'    => array( 'About', 'mindseye/page-about' ),
		'contact'  => array( 'Contact', 'mindseye/page-contact' ),
		'blogs'    => array( 'Blogs', '' ),
	);

	$ids = array();
	foreach ( $pages as $slug => $page ) {
		$pattern_ref = $page[1] ? '<!-- wp:pattern {"slug":"' . $page[1] . '"} /-->' : '';
		$existing    = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			// v1 pages only referenced the design; turn them into editable blocks. Edited pages are left alone.
			if ( $pattern_ref && trim( $existing->post_content ) === $pattern_ref ) {
				mindseye_apply_design( $existing->ID, $slug );
			}
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $page[0],
			'post_name'    => $slug,
			'post_content' => '',
		) );
		if ( $page[1] && $ids[ $slug ] && ! mindseye_apply_design( $ids[ $slug ], $slug ) ) {
			// Fallback: reference the design if the pattern could not be read.
			wp_update_post( array( 'ID' => $ids[ $slug ], 'post_content' => $pattern_ref ) );
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $ids['home'] );
	update_option( 'page_for_posts', (int) $ids['blogs'] );

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules( false );

	mindseye_seed_posts();

	// Elementor (if active): build Home/Services/About/Contact as Elementor pages.
	mindseye_setup_elementor();

	update_option( 'mindseye_setup_version', MINDSEYE_SETUP_VERSION );
}
add_action( 'after_switch_theme', 'mindseye_setup_site' );
add_action( 'admin_init', 'mindseye_setup_site' );
