<?php
/**
 * Title: Page: About
 * Slug: mindseye/page-about
 * Categories: mindseye
 * Inserter: no
 */
$img = static function ( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
};
$h = trailingslashit( home_url() );

// TODO: confirm names, add roles, photos and short bios. The live site's story says the
// founder is "Ruchi Khanna" but this section said "Ruchi Gulati". Confirm which is right.
// Photos are MOCK placeholders (assets/images/mock-leader-*.svg). Replace with real portraits.
$leaders = array(
	array( 'Ruchi Gulati', 'Founder & CEO', 'mock-leader-1.svg' ),
	array( 'Anupma Khanna', '[Role to confirm]', 'mock-leader-2.svg' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-mist-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
	<p class="me-eyebrow">About MindsEye</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading">Helping People Become Their Most Fulfilled Selves</h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size">Hello, and thank you for stopping by!</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">We are a tribe of purpose-driven learning and development experts united by a shared mission: to help people be their most fulfilled and happiest selves. And when people grow, so do their organizations.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"12px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $img( 'group-mindseye-banner.jpg' ); ?>" alt="Programme participants gathered around a MindsEye banner" style="border-radius:12px;aspect-ratio:1;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Our Story</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">A Purpose That Began With Helping Others Thrive</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>MindsEye’s story began when its Founder &amp; CEO, Ruchi Khanna, conducted her first workshop and discovered her calling in helping others thrive. Her vision took shape as MindsEye in 2007, growing into a team of people united by similar values and goals.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p>Since then, we have worked with more than 2 lakh people across industries, guided by a commitment to integrity, empathy and positive transformation.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"16px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $img( 'team-mindseye-banner.jpg' ); ?>" alt="Participants celebrating in front of a MindsEye banner" style="border-radius:16px;aspect-ratio:4/3;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-mist-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"full","style":{"border":{"radius":"12px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $img( 'hands-collaboration.jpg' ); ?>" alt="Hands working together to solve a puzzle" style="border-radius:12px"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
	<p class="me-eyebrow">Our Philosophy</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading -->
			<h2 class="wp-block-heading">Everyone Holds the Potential for Greatness</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">[Placeholder: add 2–3 sentences from MindsEye about their philosophy. The live site has none.]</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<?php
$moments = array(
	'moment-tent-celebration.jpg' => 'Programme participants celebrating beside the tent they pitched together',
	'moment-pyramid-1.jpg'        => 'Colleagues building a human pyramid under the trees',
	'moment-tent-team.jpg'        => 'A cheering team standing next to their finished tent',
	'moment-pyramid-2.jpg'        => 'A team supporting two colleagues as they climb a human pyramid',
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
		<!-- wp:column {"verticalAlignment":"bottom","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Moments From Our Programmes</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">The energy behind every programme</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">From our early outdoor sessions to today’s large off-sites, the goal has stayed the same: people learning by doing, together.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:group {"align":"wide","className":"me-moments","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"200px"}} -->
	<div class="wp-block-group alignwide me-moments" style="margin-top:var(--wp--preset--spacing--50)">
		<?php foreach ( $moments as $file => $alt ) : ?>
		<!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"12px"}}} -->
		<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $img( $file ); ?>" alt="<?php echo esc_attr( $alt ); ?>" style="border-radius:12px;aspect-ratio:3/4;object-fit:cover"/></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">Our Leadership</h2>
	<!-- /wp:heading -->
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
	<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
		<?php foreach ( $leaders as $l ) : ?>
		<!-- wp:group {"className":"me-card me-photo-card me-leader","style":{"border":{"radius":"14px","width":"1px","color":"#e3e8f2"},"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<div class="wp-block-group me-card me-photo-card me-leader has-border-color" style="border-color:#e3e8f2;border-width:1px;border-radius:14px">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full"} -->
			<figure class="wp-block-image size-full"><img src="<?php echo $img( $l[2] ); ?>" alt="<?php echo esc_attr( 'Portrait of ' . $l[0] ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
			<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"textAlign":"center","level":3} -->
				<h3 class="wp-block-heading has-text-align-center"><?php echo esc_html( $l[0] ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
				<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $l[1] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:0;padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">We'd Love to Hear Your Story.</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color">Thank you for being curious about our story. Let's keep the conversation going!</p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'contact/' ); ?>">Talk to Us</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
