<?php
/**
 * Title: Header
 * Slug: mindseye/header
 * Categories: mindseye
 * Inserter: no
 */
$h = trailingslashit( home_url() );
?>
<!-- wp:group {"align":"full","className":"me-header","backgroundColor":"white","style":{"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem"}}},"layout":{"type":"constrained","wideSize":"1200px"}} -->
<div class="wp-block-group alignfull me-header has-white-background-color has-background" style="padding-top:0.75rem;padding-bottom:0.75rem">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:image {"width":"170px","sizeSlug":"full","linkDestination":"custom"} -->
		<figure class="wp-block-image size-full is-resized"><a href="<?php echo esc_url( $h ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.webp' ) ); ?>" alt="MindsEye Consultants" style="width:170px"/></a></figure>
		<!-- /wp:image -->

		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
		<div class="wp-block-group">
			<!-- wp:navigation {"textColor":"navy","overlayMenu":"mobile","style":{"spacing":{"blockGap":"1.75rem"}},"layout":{"type":"flex","justifyContent":"right"}} -->
				<!-- wp:navigation-link {"label":"Home","url":"<?php echo esc_url( $h ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"Services","url":"<?php echo esc_url( $h . 'services/' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"About","url":"<?php echo esc_url( $h . 'about/' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"Contact","url":"<?php echo esc_url( $h . 'contact/' ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"Blogs","url":"<?php echo esc_url( $h . 'blogs/' ); ?>","kind":"custom"} /-->
			<!-- /wp:navigation -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"fontSize":"small"} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-small-font-size has-custom-font-size wp-element-button" href="<?php echo esc_url( $h . 'contact/' ); ?>">Schedule a Consultation</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
