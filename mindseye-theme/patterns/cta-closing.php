<?php
/**
 * Title: Closing call to action
 * Slug: mindseye/cta-closing
 * Categories: mindseye, call-to-action
 */

// The Contact page already ends in the enquiry form, so the banner would only repeat it.
if ( ! is_admin() && function_exists( 'is_page' ) && is_page( 'contact' ) ) {
	return;
}
$bg = esc_url( get_theme_file_uri( 'assets/images/tyre-walk-teamwork.jpg' ) );
?>
<!-- wp:cover {"url":"<?php echo $bg; ?>","dimRatio":80,"overlayColor":"navy","focalPoint":{"x":0.5,"y":0.45},"minHeight":420,"isDark":true,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"780px"}} -->
<div class="wp-block-cover alignfull is-dark" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);min-height:420px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $bg; ?>" style="object-position:50% 45%" data-object-fit="cover" data-object-position="50% 45%"/><span aria-hidden="true" class="wp-block-cover__background has-navy-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container">
	<!-- wp:paragraph {"align":"center","className":"me-eyebrow me-eyebrow--light"} -->
	<p class="has-text-align-center me-eyebrow me-eyebrow--light">Let's Discuss Your Learning &amp; Development Journey</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","textColor":"white","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xx-large-font-size">Ready to Elevate Your Workforce? Let's Start the Conversation.</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"white"} -->
	<p class="has-text-align-center has-white-color has-text-color">Every organization has unique challenges. At MindsEye Consultants, we design customized learning and leadership solutions that empower people, strengthen teams, and deliver measurable business outcomes.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
		<!-- wp:button {"backgroundColor":"white","textColor":"navy"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-navy-color has-white-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Let's Work Together</a></div>
		<!-- /wp:button -->
		<!-- wp:button {"className":"is-style-outline me-btn-light"} -->
		<div class="wp-block-button is-style-outline me-btn-light"><a class="wp-block-button__link wp-element-button" href="tel:+919910733669">Call +91 99107 33669</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div></div>
<!-- /wp:cover -->
