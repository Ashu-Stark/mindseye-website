<?php
/**
 * Creates the starter blog articles (inc/blog-posts.php) once.
 * Never overwrites: a post whose slug already exists is skipped.
 *
 * @package mindseye
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convert the simple text format into block markup.
 */
function mindseye_text_to_blocks( $text ) {
	$out = array();
	foreach ( preg_split( "/\n\s*\n/", trim( $text ) ) as $chunk ) {
		$chunk = trim( $chunk );
		$lines = array_map( 'trim', explode( "\n", $chunk ) );

		if ( 0 === strpos( $chunk, '## ' ) ) {
			// Heading, optionally followed by paragraph text in the same chunk.
			$heading = esc_html( substr( array_shift( $lines ), 3 ) );
			$out[]   = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$heading</h2>\n<!-- /wp:heading -->";
			if ( $lines ) {
				$out[] = mindseye_text_to_blocks( implode( "\n", $lines ) );
			}
			continue;
		}
		if ( 0 === strpos( $chunk, '- ' ) ) {
			$items = '';
			foreach ( $lines as $line ) {
				$items .= '<!-- wp:list-item --><li>' . mindseye_inline( substr( $line, 2 ) ) . '</li><!-- /wp:list-item -->';
			}
			$out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">$items</ul>\n<!-- /wp:list -->";
			continue;
		}
		if ( 0 === strpos( $chunk, '> ' ) ) {
			$quote = mindseye_inline( substr( $chunk, 2 ) );
			$out[] = "<!-- wp:pullquote -->\n<figure class=\"wp-block-pullquote\"><blockquote><p>$quote</p></blockquote></figure>\n<!-- /wp:pullquote -->";
			continue;
		}
		$out[] = "<!-- wp:paragraph -->\n<p>" . mindseye_inline( implode( ' ', $lines ) ) . "</p>\n<!-- /wp:paragraph -->";
	}
	return implode( "\n\n", $out );
}

/**
 * Escape text and allow **bold**.
 */
function mindseye_inline( $text ) {
	return preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', esc_html( $text ) );
}

/**
 * Copy a theme image into the media library once and return its attachment ID.
 */
function mindseye_theme_image_attachment( $file ) {
	$map = get_option( 'mindseye_media_map', array() );
	if ( isset( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	$path = get_theme_file_path( 'assets/images/' . $file );
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => sanitize_title( pathinfo( $file, PATHINFO_FILENAME ) ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$meta = wp_generate_attachment_metadata( $id, $upload['file'] );
	if ( $meta ) {
		wp_update_attachment_metadata( $id, $meta );
	}
	$map[ $file ] = $id;
	update_option( 'mindseye_media_map', $map, false );
	return (int) $id;
}

/**
 * Create the starter articles.
 */
function mindseye_seed_posts() {
	$posts = require get_theme_file_path( 'inc/blog-posts.php' );
	$now   = time();

	foreach ( $posts as $i => $p ) {
		if ( get_page_by_path( $p['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$term = term_exists( $p['category'], 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $p['category'], 'category' );
		}
		$cat_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;

		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $p['title'],
				'post_name'     => $p['slug'],
				'post_excerpt'  => $p['excerpt'],
				'post_content'  => wp_slash( mindseye_text_to_blocks( $p['body'] ) ),
				'post_category' => $cat_id ? array( $cat_id ) : array(),
				// Keep the listed order: first article newest. Minutes apart, all "today".
				'post_date'     => wp_date( 'Y-m-d H:i:s', $now - ( $i * 60 ) ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			continue;
		}
		$thumb = mindseye_theme_image_attachment( $p['image'] );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		}
	}

	// Move WordPress's untouched sample post to the trash (recoverable).
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && false !== strpos( $hello->post_content, 'Welcome to WordPress. This is your first post.' ) ) {
		wp_trash_post( $hello->ID );
	}
}
