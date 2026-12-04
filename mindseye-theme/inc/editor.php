<?php
/**
 * Elementor-style editing with the built-in block editor.
 *
 * 1. Pages hold real, editable blocks (click any text/image/button to change it; drag to
 *    reorder; List View = navigator). The theme design is copied into each page once.
 * 2. "MindsEye Sections" pattern library: every section of every page design can be inserted
 *    anywhere from the block inserter (Patterns tab), like Elementor templates.
 * 3. Appearance → MindsEye Pages: reset a page back to the theme design.
 *
 * @package mindseye
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Page slug => [ title, design pattern slug ].
 */
function mindseye_page_designs() {
	return array(
		'home'     => array( 'Home', 'mindseye/page-home' ),
		'services' => array( 'Services', 'mindseye/page-services' ),
		'about'    => array( 'About', 'mindseye/page-about' ),
		'contact'  => array( 'Contact', 'mindseye/page-contact' ),
	);
}

/**
 * Block markup of a registered pattern (the page "design").
 */
function mindseye_pattern_markup( $pattern_slug ) {
	$registry = WP_Block_Patterns_Registry::get_instance();
	if ( ! $registry->is_registered( $pattern_slug ) ) {
		return '';
	}
	$pattern = $registry->get_registered( $pattern_slug );
	return isset( $pattern['content'] ) ? trim( $pattern['content'] ) : '';
}

/**
 * Plain-text label for a section: its eyebrow or first heading.
 */
function mindseye_section_label( $block ) {
	$markup = serialize_block( $block );
	if ( preg_match( '#<p[^>]*class="[^"]*me-eyebrow[^"]*"[^>]*>(.*?)</p>#s', $markup, $m )
		|| preg_match( '#<h[1-3][^>]*>(.*?)</h[1-3]>#s', $markup, $m ) ) {
		return trim( wp_strip_all_tags( html_entity_decode( $m[1] ) ) );
	}
	if ( 'core/cover' === $block['blockName'] ) {
		return 'Hero';
	}
	return '';
}

/**
 * Register every top-level section of each page design as its own pattern.
 */
function mindseye_register_section_patterns() {
	register_block_pattern_category( 'mindseye-sections', array( 'label' => __( 'MindsEye Sections', 'mindseye' ) ) );

	foreach ( mindseye_page_designs() as $page_slug => $page ) {
		$markup = mindseye_pattern_markup( $page[1] );
		if ( ! $markup ) {
			continue;
		}
		$n = 0;
		foreach ( parse_blocks( $markup ) as $block ) {
			if ( empty( $block['blockName'] ) ) {
				continue;
			}
			$n++;
			$names = array(
				'home-1'     => 'Hero',
				'home-2'     => 'Stats strip',
				'services-2' => 'Service cards',
			);
			$label = isset( $names[ "$page_slug-$n" ] ) ? $names[ "$page_slug-$n" ] : mindseye_section_label( $block );
			$title = $page[0] . ' · ' . ( $label ? $label : sprintf( 'Section %d', $n ) );
			register_block_pattern(
				"mindseye/section-$page_slug-$n",
				array(
					'title'      => $title,
					'categories' => array( 'mindseye-sections' ),
					'content'    => serialize_block( $block ),
				)
			);
		}
	}
}
add_action( 'init', 'mindseye_register_section_patterns', 20 );

/**
 * Copy the theme design into a page as editable blocks.
 */
function mindseye_apply_design( $post_id, $page_slug ) {
	$designs = mindseye_page_designs();
	if ( ! isset( $designs[ $page_slug ] ) ) {
		return false;
	}
	$markup = mindseye_pattern_markup( $designs[ $page_slug ][1] );
	if ( ! $markup ) {
		return false;
	}
	return ! is_wp_error(
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_slash( $markup ),
			),
			true
		)
	);
}

/**
 * Advanced block controls (Motion Effects + Responsive), like Elementor's Advanced tab.
 * Attributes are registered server-side too, so dynamic blocks accept them.
 */
function mindseye_advanced_attrs( $args ) {
	$args['attributes'] = array_merge(
		isset( $args['attributes'] ) ? $args['attributes'] : array(),
		array(
			'meAnimation'   => array( 'type' => 'string', 'default' => '' ),
			'meAnimDelay'   => array( 'type' => 'number', 'default' => 0 ),
			'meHideDesktop' => array( 'type' => 'boolean', 'default' => false ),
			'meHideTablet'  => array( 'type' => 'boolean', 'default' => false ),
			'meHideMobile'  => array( 'type' => 'boolean', 'default' => false ),
		)
	);
	return $args;
}
add_filter( 'register_block_type_args', 'mindseye_advanced_attrs' );

function mindseye_editor_advanced_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_script(
		'mindseye-editor-advanced',
		get_theme_file_uri( 'assets/js/editor-advanced.js' ),
		array( 'wp-hooks', 'wp-compose', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-blocks' ),
		$ver,
		true
	);
	wp_add_inline_style(
		'wp-edit-blocks',
		'.me-editor-has-hide{outline:1px dashed #c8202f;outline-offset:2px}'
	);
}
add_action( 'enqueue_block_editor_assets', 'mindseye_editor_advanced_assets' );

/**
 * Front end: turn the attributes into classes on the block's outer element.
 */
function mindseye_advanced_render( $content, $block ) {
	$a = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( empty( $a['meAnimation'] ) && empty( $a['meHideDesktop'] ) && empty( $a['meHideTablet'] ) && empty( $a['meHideMobile'] ) ) {
		return $content;
	}
	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) || '' === trim( $content ) ) {
		return $content;
	}
	$p = new WP_HTML_Tag_Processor( $content );
	if ( ! $p->next_tag() ) {
		return $content;
	}
	foreach ( array( 'meHideDesktop' => 'me-hide-desktop', 'meHideTablet' => 'me-hide-tablet', 'meHideMobile' => 'me-hide-mobile' ) as $key => $class ) {
		if ( ! empty( $a[ $key ] ) ) {
			$p->add_class( $class );
		}
	}
	$allowed = array( 'fade', 'fade-up', 'fade-down', 'fade-left', 'fade-right', 'zoom-in' );
	if ( ! empty( $a['meAnimation'] ) && in_array( $a['meAnimation'], $allowed, true ) ) {
		$p->add_class( 'me-anim' );
		$p->set_attribute( 'data-me-anim', $a['meAnimation'] );
		$delay = isset( $a['meAnimDelay'] ) ? max( 0, min( 1500, (int) $a['meAnimDelay'] ) ) : 0;
		if ( $delay ) {
			$p->set_attribute( 'data-me-delay', (string) $delay );
		}
	}
	return $p->get_updated_html();
}
add_filter( 'render_block', 'mindseye_advanced_render', 10, 2 );

/**
 * Admin screen: Appearance → MindsEye Pages.
 */
function mindseye_pages_menu() {
	add_theme_page( __( 'MindsEye Pages', 'mindseye' ), __( 'MindsEye Pages', 'mindseye' ), 'edit_pages', 'mindseye-pages', 'mindseye_pages_screen' );
}
add_action( 'admin_menu', 'mindseye_pages_menu' );

function mindseye_pages_screen() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$notice = '';
	if ( isset( $_POST['mindseye_reset'], $_POST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'mindseye_reset' ) ) {
		$slug = sanitize_key( wp_unslash( $_POST['mindseye_reset'] ) );
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page && current_user_can( 'edit_post', $page->ID ) && mindseye_apply_design( $page->ID, $slug ) ) {
			if ( function_exists( 'mindseye_build_elementor_page' ) ) {
				mindseye_build_elementor_page( $page->ID, $slug, true );
			}
			/* translators: %s: page title */
			$notice = sprintf( __( '“%s” was reset to the theme design. The previous version is kept under Revisions.', 'mindseye' ), $page->post_title );
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MindsEye Pages', 'mindseye' ); ?></h1>
		<?php if ( $notice ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Edit pages visually: open a page, click any text, image or button to change it, drag blocks to reorder, and use the List View (top toolbar) to see every section.', 'mindseye' ); ?></p>
		<p><?php esc_html_e( 'Add a ready-made section: click the + (top left) → Patterns → MindsEye Sections.', 'mindseye' ); ?></p>
		<table class="widefat striped" style="max-width:760px">
			<thead><tr><th><?php esc_html_e( 'Page', 'mindseye' ); ?></th><th></th><th></th></tr></thead>
			<tbody>
			<?php
			foreach ( mindseye_page_designs() as $slug => $design ) :
				$page = get_page_by_path( $slug, OBJECT, 'page' );
				if ( ! $page ) {
					continue;
				}
				?>
				<tr>
					<td><strong><?php echo esc_html( $page->post_title ); ?></strong></td>
					<td><a class="button button-primary" href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>"><?php esc_html_e( 'Edit visually', 'mindseye' ); ?></a></td>
					<td>
						<form method="post" onsubmit="return confirm('<?php echo esc_js( __( 'Replace this page with the original theme design? Your current version stays in Revisions.', 'mindseye' ) ); ?>');">
							<?php wp_nonce_field( 'mindseye_reset' ); ?>
							<button class="button" name="mindseye_reset" value="<?php echo esc_attr( $slug ); ?>"><?php esc_html_e( 'Reset to theme design', 'mindseye' ); ?></button>
						</form>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}
