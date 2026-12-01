<?php
/**
 * Title: Page: Home
 * Slug: mindseye/page-home
 * Categories: mindseye
 * Inserter: no
 */
$img = static function ( $file ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
};
$h = trailingslashit( home_url() );

$stats = array(
	array( '20+', 'Years of transforming people and organizations' ),
	array( '2 Lakh+', 'Professionals trained' ),
	array( '100%', 'Client retention' ),
	array( '4.8', 'Average rating across sectors' ),
);

// TODO: The three descriptions are draft copy; the live site had headings only.
$offers = array(
	array( 'offsite-ropes-course.jpg', 'Participants crossing a high ropes course among pine trees', 'Off-Site Training', 'Immersive outdoor programmes that build trust, resilience and teamwork away from the daily routine.' ),
	array( 'classroom-table-activity.jpg', 'Colleagues solving a hands-on puzzle together at a workshop table', 'Classroom Training', 'Interactive, facilitator-led workshops delivered at your office or a venue of your choice.' ),
	// MOCK image: replace mock-virtual-session.svg with a real photo of a MindsEye virtual session.
	array( 'mock-virtual-session.svg', 'A live virtual training session on a video call', 'Virtual Training', 'Engaging live online sessions for distributed and hybrid teams across India.' ),
);

$steps = array(
	array( 'Discover', 'We understand your objectives, culture and learning gaps.' ),
	array( 'Design', 'We build interventions around your business goals.' ),
	array( 'Deliver', 'Expert facilitators run highly interactive, experiential sessions.' ),
	array( 'Measure', 'We assess impact through feedback, evaluations and business metrics.' ),
);

// MOCK testimonials: layout only. Replace every quote, name and avatar with real,
// permission-cleared testimonials before launch. Do NOT publish these as-is.
$testimonials = array(
	array( '[Placeholder quote: what changed for the team after the programme, in the client’s own words.]', '[Client name]', '[Role, Organisation]' ),
	array( '[Placeholder quote: a specific result, e.g. better collaboration between departments.]', '[Client name]', '[Role, Organisation]' ),
	array( '[Placeholder quote: what made working with MindsEye different.]', '[Client name]', '[Role, Organisation]' ),
);

// TODO: verify each name is a real client and that MindsEye may display it.
// Logos: assets/images/clients/<file>.svg|png|webp|jpg (official files from Wikimedia Commons).
// A client without a logo file falls back to its name as text. Drop lupin.png in to show Lupin's logo.
$clients = array(
	'HDFC Bank'     => 'hdfc-bank',
	'Wipro'         => 'wipro',
	'Bajaj'         => 'bajaj',
	'Godrej'        => 'godrej',
	'Berger Paints' => 'berger-paints',
	'Lupin'         => 'lupin',
	'Tata'          => 'tata',
	'Infosys'       => 'infosys',
);

$gallery = array(
	'g-high-ropes.jpg'              => 'Participant balancing on a high ropes element',
	'g-garden-bucket-challenge.jpg' => 'Team solving a rope-and-bucket challenge on a lawn',
	'g-tent-blindfold.jpg'          => 'Blindfolded team pitching a tent together',
	'g-beach-resort-group.jpg'      => 'Group in life jackets celebrating on a beach',
	'g-trust-fall.jpg'              => 'Team catching a colleague in a trust exercise',
	'g-tyre-walk.jpg'               => 'Colleagues linking arms across a tyre walk',
	'g-swing-bridge.jpg'            => 'Participant crossing a swinging rope bridge',
	'g-blindfold-line-walk.jpg'     => 'Blindfolded participants walking a guided line',
	'g-hanging-blocks.jpg'          => 'Participant stepping across hanging blocks on a high-ropes course',
	'g-tree-ropes.jpg'              => 'Participant in a helmet crossing a rope traverse between pine trees',
	'g-blindfold-tarp.jpg'          => 'Blindfolded colleagues laying out a tent on a lawn',
	'g-rope-bridge.jpg'             => 'Participant walking a rope bridge in a harness',
);
?>
<!-- wp:cover {"url":"<?php echo $img( 'hero-celebration.jpg' ); ?>","alt":"A team celebrating together at a MindsEye outdoor programme","dimRatio":0,"focalPoint":{"x":0.55,"y":0.35},"minHeight":88,"minHeightUnit":"vh","contentPosition":"center left","isDark":true,"align":"full","className":"me-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"8rem"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-center-left me-hero" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:8rem;min-height:88vh"><img class="wp-block-cover__image-background" alt="A team celebrating together at a MindsEye outdoor programme" src="<?php echo $img( 'hero-celebration.jpg' ); ?>" style="object-position:55% 35%" data-object-fit="cover" data-object-position="55% 35%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"me-eyebrow me-eyebrow--light"} -->
		<p class="me-eyebrow me-eyebrow--light">Learning &amp; Development Partners since 2007</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"textColor":"white","fontSize":"display"} -->
		<h1 class="wp-block-heading has-white-color has-text-color has-display-font-size">Helping people and organizations thrive</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"white","fontSize":"large"} -->
		<p class="has-white-color has-text-color has-large-font-size">Because when people grow, organizations progress. Our reliable learning interventions build happier individuals and better workplaces.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'contact/' ); ?>">Schedule a Consultation</a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline me-btn-light"} -->
			<div class="wp-block-button is-style-outline me-btn-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'services/' ); ?>">Explore Our Services</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:0;padding-bottom:0">
	<!-- wp:group {"align":"wide","className":"me-stat-strip","style":{"spacing":{"margin":{"top":"-5rem"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"16px"}},"backgroundColor":"white","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"170px"}} -->
	<div class="wp-block-group alignwide me-stat-strip has-white-background-color has-background" style="border-radius:16px;margin-top:-5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
		<?php foreach ( $stats as $s ) : ?>
		<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"me-stat-number","textColor":"navy","fontFamily":"heading","fontSize":"xx-large"} -->
			<p class="me-stat-number has-navy-color has-text-color has-heading-font-family has-xx-large-font-size"><?php echo esc_html( $s[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $s[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">What We Offer</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">Customized Learning Experiences. Meaningful Growth.</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size">We design and deliver customized learning experiences that create real, lasting skills through off-site, classroom and virtual training programs.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">Right from training need analysis to feedback and post-training consultation, we partner with you at every step in your growth journey.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"260px"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50)">
		<?php foreach ( $offers as $o ) : ?>
		<!-- wp:group {"className":"me-card me-photo-card","style":{"border":{"radius":"14px"},"spacing":{"blockGap":"0"}},"backgroundColor":"sand","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<div class="wp-block-group me-card me-photo-card has-sand-background-color has-background" style="border-radius:14px">
			<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full"} -->
			<figure class="wp-block-image size-full"><img src="<?php echo $img( $o[0] ); ?>" alt="<?php echo esc_attr( $o[1] ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.5rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $o[2] ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color"><?php echo esc_html( $o[3] ); ?></p>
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

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"heading":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"navy","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-navy-background-color has-text-color has-background has-heading-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"16px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $img( 'facilitator-beach-session.jpg' ); ?>" alt="A MindsEye facilitator leading a group session on a beach" style="border-radius:16px;aspect-ratio:4/5;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"me-eyebrow me-eyebrow--light"} -->
			<p class="me-eyebrow me-eyebrow--light">How We Work</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">A proven four-step learning process</h2>
			<!-- /wp:heading -->
			<?php foreach ( $steps as $i => $st ) : ?>
			<!-- wp:group {"className":"me-step","style":{"spacing":{"blockGap":"1.25rem","padding":{"top":"1.1rem","bottom":"1.1rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
			<div class="wp-block-group me-step" style="padding-top:1.1rem;padding-bottom:1.1rem">
				<!-- wp:paragraph {"className":"me-step-index","fontFamily":"heading","fontSize":"large"} -->
				<p class="me-step-index has-heading-font-family has-large-font-size"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php echo esc_html( $st[0] ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"style":{"color":{"text":"#c9d6f3"}}} -->
					<p class="has-text-color" style="color:#c9d6f3"><?php echo esc_html( $st[1] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button {"className":"is-style-outline me-btn-light"} -->
				<div class="wp-block-button is-style-outline me-btn-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'services/' ); ?>">See all services</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"me-testimonials","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull me-testimonials has-mist-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"align":"center","className":"me-eyebrow"} -->
	<p class="has-text-align-center me-eyebrow">What Our Clients Say</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size">Trusted by teams who care about growth.</h2>
	<!-- /wp:heading -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"260px"}} -->
	<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50)">
		<?php foreach ( $testimonials as $t ) : ?>
		<!-- wp:group {"className":"me-card me-quote","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"white","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<div class="wp-block-group me-card me-quote has-white-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"className":"me-quote-text","fontFamily":"heading","fontSize":"medium"} -->
			<p class="me-quote-text has-heading-font-family has-medium-font-size"><?php echo esc_html( $t[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.9rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group">
				<!-- wp:image {"width":"56px","height":"56px","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
				<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo $img( 'mock-avatar.svg' ); ?>" alt="" style="border-radius:50%;object-fit:cover;width:56px;height:56px"/></figure>
				<!-- /wp:image -->
				<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"navy"} -->
					<p class="has-navy-color has-text-color" style="font-weight:700"><?php echo esc_html( $t[1] ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $t[2] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"align":"center","className":"me-eyebrow"} -->
	<p class="has-text-align-center me-eyebrow">Our Cherished Clients</p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"align":"wide","className":"me-client-row","style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide me-client-row" style="margin-top:var(--wp--preset--spacing--30)">
		<?php
		foreach ( $clients as $name => $base ) :
			$logo = '';
			foreach ( array( 'svg', 'png', 'webp', 'jpg' ) as $ext ) {
				if ( file_exists( get_theme_file_path( "assets/images/clients/$base.$ext" ) ) ) {
					$logo = "clients/$base.$ext";
					break;
				}
			}
			if ( $logo ) :
				?>
		<!-- wp:image {"sizeSlug":"full","className":"me-client-logo"} -->
		<figure class="wp-block-image size-full me-client-logo"><img src="<?php echo $img( $logo ); ?>" alt="<?php echo esc_attr( $name ); ?>"/></figure>
		<!-- /wp:image -->
			<?php else : ?>
		<!-- wp:paragraph {"textColor":"muted","fontFamily":"heading","fontSize":"x-large"} -->
		<p class="has-muted-color has-text-color has-heading-font-family has-x-large-font-size"><?php echo esc_html( $name ); ?></p>
		<!-- /wp:paragraph -->
				<?php
			endif;
		endforeach;
		?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Learning in Action</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size">Real moments of learning, collaboration, and growth.</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'contact/' ); ?>">Plan a programme</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:gallery {"columns":4,"linkTo":"none","sizeSlug":"full","align":"wide","className":"me-gallery"} -->
	<figure class="wp-block-gallery alignwide has-nested-images columns-4 is-cropped me-gallery">
		<?php foreach ( $gallery as $file => $alt ) : ?>
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full"><img src="<?php echo $img( $file ); ?>" alt="<?php echo esc_attr( $alt ); ?>"/></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</figure>
	<!-- /wp:gallery -->
</div>
<!-- /wp:group -->
