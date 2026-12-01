<?php
/**
 * Title: Page: Contact
 * Slug: mindseye/page-contact
 * Categories: mindseye
 * Inserter: no
 */
$email = 'support@mindseyeconsultants.com';
$img   = esc_url( get_theme_file_uri( 'assets/images/participant-tent-smile.jpg' ) );

$offices = array(
	array( 'Head Office', 'New Delhi', 'IInd Floor, 44 Regal Building, Connaught Place, New Delhi-110001' ),
	array( 'Branch Office', 'Dehradun', '75 Rajpur Road, Dehradun-248001' ),
);

$faqs = array(
	array( 'Do you customize training programs?', 'Yes. Every program is designed according to your organization’s goals, industry, and workforce requirements.' ),
	array( 'Can training be conducted at our office?', 'Yes. We deliver on-site, virtual, and hybrid learning programs across India.' ),
	array( 'How long are your training programs?', 'Programs range from half-day workshops to multi-day leadership development journeys, depending on your objectives.' ),
	array( 'Do you provide post-training support?', 'Yes. We offer coaching, assessments, feedback, and follow-up sessions to ensure long-term learning effectiveness.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"backgroundColor":"sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"me-eyebrow"} -->
		<p class="me-eyebrow">Contact</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"fontSize":"display"} -->
		<h1 class="wp-block-heading has-display-font-size">Let's start a conversation.</h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
		<p class="has-muted-color has-text-color has-large-font-size">Whether you’re looking to develop future leaders, enhance team performance, or design a customized learning program, our experts are here to help.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"240px"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:group {"className":"me-card me-channel","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.35rem"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group me-card me-channel has-white-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Call us</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><a href="tel:+919910733669">+91 99107 33669</a><br><a href="tel:+919756703355">+91 97567 03355</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"me-card me-channel","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.35rem"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group me-card me-channel has-white-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Email us</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"me-card me-channel","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.35rem"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group me-card me-channel has-white-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Visit us</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><a href="#offices">New Delhi &amp; Dehradun</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","anchor":"enquiry","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div id="enquiry" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"58%"} -->
		<div class="wp-block-column" style="flex-basis:58%">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Send us a brief</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">Tell us what you'd like to change.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">Share a few details about your team and goals, and the right person from our team will get in touch.</p>
			<!-- /wp:paragraph -->
			<!-- wp:shortcode -->
			[mindseye_enquiry_form]
			<!-- /wp:shortcode -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"16px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $img; ?>" alt="A smiling participant during a tent-pitching team activity" style="border-radius:16px;aspect-ratio:4/3;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"navy","textColor":"white","layout":{"type":"constrained"},"elements":{"heading":{"color":{"text":"var:preset|color|white"}}}} -->
			<div class="wp-block-group has-white-color has-navy-background-color has-text-color has-background has-heading-color" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Why Partner With MindsEye?</h3>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"me-ticks"} -->
				<ul class="wp-block-list me-ticks">
					<!-- wp:list-item --><li>Customized Leadership Development Programs</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Executive Coaching &amp; Performance Consulting</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Corporate Training Tailored to Your Business</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Team Building &amp; Employee Engagement Solutions</li><!-- /wp:list-item -->
					<!-- wp:list-item --><li>Trusted by Leading Organizations Across Industries</li><!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","anchor":"offices","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained"}} -->
<div id="offices" class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"align":"wide","className":"me-eyebrow"} -->
	<p class="alignwide me-eyebrow">Our Offices</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"align":"wide","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading alignwide has-xx-large-font-size">Find us</h2>
	<!-- /wp:heading -->
	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)">
		<?php foreach ( $offices as $o ) : ?>
		<!-- wp:column {"className":"me-office","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"white"} -->
		<div class="wp-block-column me-office has-white-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow"><?php echo esc_html( $o[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
			<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $o[1] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php echo esc_html( $o[2] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:html -->
			<div class="me-map"><iframe title="<?php echo esc_attr( 'Map: MindsEye ' . $o[1] . ' office' ); ?>" src="https://www.google.com/maps?q=<?php echo rawurlencode( $o[2] ); ?>&amp;output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
			<!-- /wp:html -->
			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( $o[2] ); ?>" target="_blank" rel="noopener">Get directions ↗</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"me-faq","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull me-faq" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"me-eyebrow"} -->
	<p class="me-eyebrow">Before you reach out</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-xx-large-font-size">Frequently asked questions</h2>
	<!-- /wp:heading -->
	<?php foreach ( $faqs as $f ) : ?>
	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html( $f[0] ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html( $f[1] ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->
	<?php endforeach; ?>
</div>
<!-- /wp:group -->
