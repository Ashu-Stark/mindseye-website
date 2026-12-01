<?php
/**
 * Title: Page: Services
 * Slug: mindseye/page-services
 * Categories: mindseye
 * Inserter: no
 */
$h = trailingslashit( home_url() );

$services = array(
	array(
		'Leadership Development',
		'Develop leadership capability, self-awareness, managerial effectiveness and the ability to lead teams through change.',
		array( 'Leadership Development Programs', 'Self-Leadership', 'Managerial Capability', 'Leadership and Teams', 'People Management' ),
	),
	array(
		'Executive Coaching',
		'Personalized coaching that supports leadership growth, reflection, executive presence and professional effectiveness.',
		array( 'Executive Coaching', 'Leadership Coaching', 'Performance Excellence Coaching' ),
	),
	array(
		'Communication & Interpersonal Skills',
		'Build effective communication, presentation, listening and relationship-building skills for the workplace.',
		// TODO: confirm with MindsEye. The live site repeats the Executive Coaching
		// bullets here by mistake; these are drawn from the description above.
		array( 'Effective Communication', 'Presentation Skills', 'Active Listening', 'Relationship Building' ),
	),
	array(
		'Soft Skills for Workplace Success',
		'Help professionals strengthen personal effectiveness, productivity, resilience and everyday workplace behaviour.',
		array( 'Time Management', 'Stress Management & Wellness', 'Growth Mindset', 'Executive Presence', 'Dressing, Grooming & Etiquette' ),
	),
	array(
		'Multi-Skill Curated Learning Journeys',
		'Bring multiple learning priorities together in a customized development journey aligned with organizational needs.',
		array( 'Curated learning modules', 'Campus to Corporate', 'Onboarding', 'Culture & Organizational Development' ),
	),
	array(
		'Train the Trainer',
		'Support trainers and facilitators in delivering engaging, structured and effective learning experiences.',
		array( 'Facilitation', 'Learning Delivery', 'Participant Engagement' ),
	),
);

$steps = array(
	array( 'Discover', 'We begin by understanding your organization’s objectives, challenges, culture, and workforce requirements. Through discussions and assessments, we identify learning gaps and define clear outcomes.' ),
	array( 'Design', 'Based on our findings, we design customized learning interventions that align with your business objectives, organizational culture, and employee development needs.' ),
	array( 'Deliver', 'Our expert facilitators deliver highly interactive workshops, coaching sessions, and experiential learning programs that encourage participation, collaboration, and practical application.' ),
	array( 'Measure', 'We assess learning effectiveness through feedback, evaluations, and business impact metrics, providing actionable insights to support continuous growth and long-term success.' ),
);

// TODO: draft copy written from the photos. Confirm activity names and descriptions with MindsEye.
$activities = array(
	array(
		'Adventure & High Ropes',
		'Climbing walls, rope bridges and high-ropes elements that help people step outside their comfort zone, manage risk and back each other up.',
		array( 'Courage', 'Resilience', 'Trust' ),
		array(
			'act-climbing-wall.jpg'  => 'A participant climbing a tall climbing wall while colleagues watch from below',
			'act-plank-bridge.jpg'   => 'A participant crossing a suspended plank bridge in a safety harness',
			'act-hanging-blocks.jpg' => 'A participant stepping across hanging wooden blocks on a high-ropes course',
		),
	),
	array(
		'Trust & Team Bonding',
		'Activities where the whole group has to physically support one another, so collaboration stops being a slogan and becomes a shared experience.',
		array( 'Trust', 'Collaboration', 'Belonging' ),
		array(
			'act-spider-web.jpg' => 'A team lifting a colleague through a rope web',
			'act-beach-chain.jpg' => 'Two teams sitting in linked lines on the sand, racing together',
			'act-net-crawl.jpg'   => 'Participants crawling one after another under a rope net on a lawn',
		),
	),
	array(
		'Problem-Solving Challenges',
		'Hands-on puzzles with simple materials such as ropes, buckets, hoops and tents that show how a team plans, communicates and adapts under pressure.',
		array( 'Planning', 'Communication', 'Adaptability' ),
		array(
			'act-rope-bucket.jpg'    => 'A team using ropes to tip a basket into a bucket without touching it',
			'act-hoop-challenge.jpg' => 'A group lowering a hoop together using only their fingertips',
			'act-blindfold-tent.jpg' => 'A blindfolded team laying out a tent with a facilitator watching',
		),
	),
	array(
		'Communication & Leadership',
		'Blindfolded and constrained tasks where some people lead and others follow, making listening, clear instructions and shared responsibility visible.',
		array( 'Listening', 'Leadership', 'Accountability' ),
		array(
			'act-blindfold-rope-walk.jpg'  => 'Blindfolded participants walking in a line along a rope on the ground',
			'act-paper-path.jpg'           => 'Colleagues holding hands and stepping on sheets of paper across a lawn',
			'act-blindfold-tent-pitch.jpg' => 'A blindfolded team raising a tent together',
		),
	),
);

$faqs = array(
	array( 'Do you customize training programs?', 'Yes. Every program is designed according to your organization’s goals, industry, and workforce requirements.' ),
	array( 'Can training be conducted at our office?', 'Yes. We deliver on-site, virtual, and hybrid learning programs across India.' ),
	array( 'Which industries do you work with?', 'We serve organizations across manufacturing, IT, healthcare, BFSI, education, government, retail, and more.' ),
	array( 'How long are your training programs?', 'Programs range from half-day workshops to multi-day leadership development journeys, depending on your objectives.' ),
	array( 'Do you provide post-training support?', 'Yes. We offer coaching, assessments, feedback, and follow-up sessions to ensure long-term learning effectiveness.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"me-eyebrow"} -->
			<p class="me-eyebrow">Our Services</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading">Customized Learning Solutions That Drive Business Growth</h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
			<p class="has-muted-color has-text-color has-large-font-size">We partner with organizations to build capable leaders, strengthen teams, and create high-performing workplaces through customized learning, leadership development, executive coaching, and organizational consulting.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'contact/' ); ?>">Schedule a Consultation</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"16px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/services-rappelling.jpg' ) ); ?>" alt="A participant in a helmet rappelling down a climbing wall" style="border-radius:16px;aspect-ratio:4/5;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","minimumColumnWidth":"320px"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $services as $i => $s ) : ?>
		<!-- wp:group {"className":"me-card","style":{"border":{"radius":"10px","width":"1px","color":"#e3e8f2"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group me-card has-border-color" style="border-color:#e3e8f2;border-width:1px;border-radius:10px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:paragraph {"className":"me-step-number","textColor":"blue","fontFamily":"heading","fontSize":"large"} -->
			<p class="me-step-number has-blue-color has-text-color has-heading-font-family has-large-font-size"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $s[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html( $s[1] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"fontSize":"small"} -->
			<ul class="wp-block-list has-small-font-size">
				<?php foreach ( $s[2] as $b ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $b ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $h . 'contact/' ); ?>">Schedule a Consultation</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"me-activities","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"heading":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"navy","textColor":"white","layout":{"type":"constrained"}} -->
<div id="activities" class="wp-block-group alignfull me-activities has-white-color has-navy-background-color has-text-color has-background has-heading-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"me-eyebrow me-eyebrow--light"} -->
		<p class="me-eyebrow me-eyebrow--light">Experiential Learning</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-xx-large-font-size">Learning that happens outside the classroom</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"style":{"color":{"text":"#c9d6f3"}},"fontSize":"large"} -->
		<p class="has-text-color has-large-font-size" style="color:#c9d6f3">Every programme mixes reflection with hands-on activities. Here are the kinds of experiences our facilitators use, and the skills each one builds.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<?php foreach ( $activities as $i => $a ) : ?>
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"me-activity","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|50"},"padding":{"top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center me-activity" style="margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--50)">
		<!-- wp:column {"verticalAlignment":"center","width":"32%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:32%">
			<!-- wp:paragraph {"className":"me-step-index","fontFamily":"heading","fontSize":"large"} -->
			<p class="me-step-index has-heading-font-family has-large-font-size"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
			<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $a[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"color":{"text":"#c9d6f3"}}} -->
			<p class="has-text-color" style="color:#c9d6f3"><?php echo esc_html( $a[1] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"me-tags"} -->
			<p class="me-tags"><?php foreach ( $a[2] as $tag ) : ?><span><?php echo esc_html( $tag ); ?></span><?php endforeach; ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"me-activity-photos","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"160px"}} -->
			<div class="wp-block-group me-activity-photos">
				<?php foreach ( $a[3] as $file => $alt ) : ?>
				<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"12px"}}} -->
				<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $file ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>" style="border-radius:12px;aspect-ratio:4/5;object-fit:cover"/></figure>
				<!-- /wp:image -->
				<?php endforeach; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-mist-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"align":"center","className":"me-eyebrow"} -->
	<p class="has-text-align-center me-eyebrow">How We Work</p>
	<!-- /wp:paragraph -->
	<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size">Our Learning Process</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">
		<?php foreach ( $steps as $i => $st ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1"}},"textColor":"blue","fontFamily":"heading","fontSize":"x-large"} -->
			<p class="has-blue-color has-text-color has-heading-font-family has-x-large-font-size" style="font-weight:700;line-height:1"><?php echo esc_html( sprintf( '%02d.', $i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $st[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html( $st[1] ); ?></p>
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
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">FAQs</h2>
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
