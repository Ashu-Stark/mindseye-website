<?php
/**
 * Elementor support: builds Home, Services, About and Contact as Elementor pages made of
 * native widgets (Elementor free), styled by assets/css/modern.css via "mx-" classes.
 *
 * - Runs only when Elementor is active. Without Elementor the pages keep the block design
 *   in post_content, so the site never breaks.
 * - Pages already edited in Elementor are never overwritten (see mindseye_build_elementor_page).
 *
 * @package mindseye
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------ *
 * Tiny builder helpers
 * ------------------------------------------------------------------ */

function mx_id() {
	return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
}

/**
 * Container. $boxed = true keeps content inside the site width.
 */
function mx_con( $class, $children, $args = array() ) {
	$s = array(
		'content_width'  => ! empty( $args['full'] ) ? 'full' : 'boxed',
		'flex_direction' => isset( $args['dir'] ) ? $args['dir'] : 'column',
		'css_classes'    => $class,
	);
	if ( isset( $args['pad'] ) ) {
		list( $t, $b ) = $args['pad'];
		$s['padding'] = array( 'unit' => 'px', 'top' => (string) $t, 'right' => '0', 'bottom' => (string) $b, 'left' => '0', 'isLinked' => false );
	}
	if ( isset( $args['bg'] ) ) {
		$s['background_background'] = 'classic';
		$s['background_color']      = $args['bg'];
	}
	if ( isset( $args['bg_image'] ) ) {
		$s['background_background'] = 'classic';
		$s['background_image']      = $args['bg_image'];
		$s['background_position']   = 'center center';
		$s['background_size']       = 'cover';
	}
	if ( isset( $args['overlay'] ) ) {
		$s['background_overlay_background']     = 'gradient';
		$s['background_overlay_color']          = $args['overlay'][0];
		$s['background_overlay_color_b']        = $args['overlay'][1];
		$s['background_overlay_gradient_type']  = 'linear';
		$s['background_overlay_gradient_angle'] = array( 'unit' => 'deg', 'size' => 90 );
		$s['background_overlay_color_stop']     = array( 'unit' => '%', 'size' => 48 );
		$s['background_overlay_color_b_stop']   = array( 'unit' => '%', 'size' => 100 );
	}
	if ( isset( $args['min_h'] ) ) {
		$s['min_height'] = array( 'unit' => 'px', 'size' => $args['min_h'] );
	}
	if ( isset( $args['id'] ) ) {
		$s['_element_id'] = $args['id'];
	}
	return array(
		'id'       => mx_id(),
		'elType'   => 'container',
		'isInner'  => ! empty( $args['inner'] ),
		'settings' => $s,
		'elements' => array_values( array_filter( $children ) ),
	);
}

/** Inner container (no own width wrapper). */
function mx_box( $class, $children, $args = array() ) {
	return mx_con( $class, $children, array_merge( array( 'full' => true, 'inner' => true ), $args ) );
}

function mx_w( $type, $settings, $class = '' ) {
	if ( $class ) {
		$settings['_css_classes'] = $class;
	}
	return array(
		'id'         => mx_id(),
		'elType'     => 'widget',
		'widgetType' => $type,
		'settings'   => $settings,
		'elements'   => array(),
	);
}

function mx_h( $text, $tag = 'h2', $class = '' ) {
	return mx_w( 'heading', array( 'title' => $text, 'header_size' => $tag ), $class );
}

function mx_text( $html, $class = '' ) {
	return mx_w( 'text-editor', array( 'editor' => $html ), $class );
}

function mx_badge( $text, $class = 'mx-badge' ) {
	return mx_text( '<p>' . esc_html( $text ) . '</p>', $class );
}

function mx_btn( $text, $url, $class = 'mx-btn' ) {
	return mx_w( 'button', array( 'text' => $text, 'link' => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ) ), $class );
}

function mx_img_data( $file ) {
	$id = function_exists( 'mindseye_theme_image_attachment' ) ? mindseye_theme_image_attachment( $file ) : 0;
	$url = $id ? wp_get_attachment_url( $id ) : get_theme_file_uri( 'assets/images/' . $file );
	return array( 'id' => $id ? $id : '', 'url' => $url, 'source' => 'library' );
}

function mx_img( $file, $alt, $class = 'mx-img' ) {
	return mx_w(
		'image',
		array(
			'image'      => mx_img_data( $file ),
			'image_size' => 'full',
			'image_alt'  => $alt,
		),
		$class
	);
}

function mx_icon_box( $icon, $title, $text, $class = 'mx-icon-box' ) {
	return mx_w(
		'icon-box',
		array(
			'selected_icon'    => array( 'value' => $icon, 'library' => 'fa-solid' ),
			'title_text'       => $title,
			'description_text' => $text,
			'title_size'       => 'h3',
			'position'         => 'top',
		),
		$class
	);
}

function mx_icon_list( $items, $class = 'mx-list', $icon = 'fas fa-check' ) {
	$list = array();
	foreach ( $items as $t ) {
		$list[] = array(
			'_id'           => mx_id(),
			'text'          => $t,
			'selected_icon' => array( 'value' => $icon, 'library' => 'fa-solid' ),
		);
	}
	return mx_w( 'icon-list', array( 'icon_list' => $list ), $class );
}

function mx_counter( $end, $suffix, $title, $prefix = '' ) {
	return mx_w(
		'counter',
		array(
			'starting_number' => 0,
			'ending_number'   => $end,
			'prefix'          => $prefix,
			'suffix'          => $suffix,
			'title'           => $title,
			'thousand_separator' => '',
		),
		'mx-counter'
	);
}

function mx_toggle( $pairs, $class = 'mx-faq' ) {
	$tabs = array();
	foreach ( $pairs as $p ) {
		$tabs[] = array( '_id' => mx_id(), 'tab_title' => $p[0], 'tab_content' => '<p>' . esc_html( $p[1] ) . '</p>' );
	}
	return mx_w( 'toggle', array( 'tabs' => $tabs ), $class );
}

/** Section heading group: badge + heading + optional intro. */
function mx_head( $badge, $title, $intro = '', $class = 'mx-head', $tag = 'h2' ) {
	return mx_box(
		$class,
		array(
			mx_badge( $badge ),
			mx_h( $title, $tag, 'mx-title' ),
			$intro ? mx_text( '<p>' . esc_html( $intro ) . '</p>', 'mx-intro' ) : null,
		)
	);
}

/* ------------------------------------------------------------------ *
 * Shared content
 * ------------------------------------------------------------------ */

function mx_url( $path = '' ) {
	return trailingslashit( home_url() ) . $path;
}

function mx_services() {
	return array(
		array( 'fas fa-chess-king', 'Leadership Development', 'Develop leadership capability, self-awareness, managerial effectiveness and the ability to lead teams through change.', array( 'Leadership Development Programs', 'Self-Leadership', 'Managerial Capability', 'Leadership and Teams', 'People Management' ) ),
		array( 'fas fa-user-tie', 'Executive Coaching', 'Personalized coaching that supports leadership growth, reflection, executive presence and professional effectiveness.', array( 'Executive Coaching', 'Leadership Coaching', 'Performance Excellence Coaching' ) ),
		array( 'fas fa-comments', 'Communication & Interpersonal Skills', 'Build effective communication, presentation, listening and relationship-building skills for the workplace.', array( 'Effective Communication', 'Presentation Skills', 'Active Listening', 'Relationship Building' ) ),
		array( 'fas fa-briefcase', 'Soft Skills for Workplace Success', 'Help professionals strengthen personal effectiveness, productivity, resilience and everyday workplace behaviour.', array( 'Time Management', 'Stress Management & Wellness', 'Growth Mindset', 'Executive Presence', 'Dressing, Grooming & Etiquette' ) ),
		array( 'fas fa-route', 'Multi-Skill Curated Learning Journeys', 'Bring multiple learning priorities together in a customized development journey aligned with organizational needs.', array( 'Curated learning modules', 'Campus to Corporate', 'Onboarding', 'Culture & Organizational Development' ) ),
		array( 'fas fa-chalkboard-teacher', 'Train the Trainer', 'Support trainers and facilitators in delivering engaging, structured and effective learning experiences.', array( 'Facilitation', 'Learning Delivery', 'Participant Engagement' ) ),
	);
}

function mx_steps() {
	return array(
		array( 'Discover', 'We understand your objectives, culture, workforce and learning gaps through discussion and assessment.' ),
		array( 'Design', 'We build customized interventions aligned with your business goals and development needs.' ),
		array( 'Deliver', 'Expert facilitators run highly interactive workshops, coaching sessions and experiential programmes.' ),
		array( 'Measure', 'We assess impact through feedback, evaluations and business metrics, and recommend next steps.' ),
	);
}

/** Page hero used on inner pages: split text + photo. */
function mx_split_hero( $badge, $title, $text, $image, $alt, $btn = null ) {
	return mx_con(
		'mx-hero-split',
		array(
			mx_box(
				'mx-hero-split__text',
				array(
					mx_badge( $badge ),
					mx_h( $title, 'h1', 'mx-display' ),
					mx_text( '<p>' . esc_html( $text ) . '</p>', 'mx-lead' ),
					$btn ? mx_box( 'mx-btn-row', array( mx_btn( $btn[0], $btn[1] ) ), array( 'dir' => 'row' ) ) : null,
				)
			),
			mx_box( 'mx-hero-split__media', array( mx_img( $image, $alt, 'mx-img mx-img--tall' ) ) ),
		),
		array( 'dir' => 'row', 'pad' => array( 72, 88 ), 'bg' => '#F4F7FC' )
	);
}

/* ------------------------------------------------------------------ *
 * Pages
 * ------------------------------------------------------------------ */

function mx_page_home() {
	$offers = array(
		array( 'offsite-ropes-course.jpg', 'Participants crossing a high ropes course among pine trees', 'Off-Site Training', 'Immersive outdoor programmes that build trust, resilience and teamwork away from the daily routine.' ),
		array( 'classroom-table-activity.jpg', 'Colleagues solving a hands-on puzzle at a workshop table', 'Classroom Training', 'Interactive, facilitator-led workshops delivered at your office or a venue of your choice.' ),
		array( 'mock-virtual-session.svg', 'A live virtual training session on a video call', 'Virtual Training', 'Engaging live online sessions for distributed and hybrid teams across India.' ),
	);
	$clients = array( 'hdfc-bank.svg' => 'HDFC Bank', 'wipro.svg' => 'Wipro', 'bajaj.svg' => 'Bajaj', 'godrej.svg' => 'Godrej', 'berger-paints.png' => 'Berger Paints', 'lupin.webp' => 'Lupin', 'tata.svg' => 'Tata', 'infosys.svg' => 'Infosys' );
	$gallery = array( 'g-high-ropes.jpg', 'g-garden-bucket-challenge.jpg', 'g-tent-blindfold.jpg', 'g-beach-resort-group.jpg', 'g-trust-fall.jpg', 'g-tyre-walk.jpg', 'g-swing-bridge.jpg', 'g-blindfold-line-walk.jpg', 'g-hanging-blocks.jpg', 'g-tree-ropes.jpg', 'g-blindfold-tarp.jpg', 'g-rope-bridge.jpg' );

	$logo_widgets = array();
	foreach ( $clients as $file => $name ) {
		if ( file_exists( get_theme_file_path( 'assets/images/clients/' . $file ) ) ) {
			$logo_widgets[] = mx_img( 'clients/' . $file, $name, 'mx-logo' . ( 'lupin.webp' === $file ? ' mx-logo--square' : '' ) );
		}
	}

	$gallery_items = array();
	foreach ( $gallery as $file ) {
		$d = mx_img_data( $file );
		if ( $d['id'] ) {
			$gallery_items[] = array( 'id' => $d['id'], 'url' => $d['url'] );
		}
	}

	$cards = array();
	foreach ( $offers as $o ) {
		$cards[] = mx_box(
			'mx-card mx-card--media',
			array(
				mx_img( $o[0], $o[1], 'mx-img mx-card__img' ),
				mx_box(
					'mx-card__body',
					array(
						mx_h( $o[2], 'h3', 'mx-card__title' ),
						mx_text( '<p>' . esc_html( $o[3] ) . '</p>', 'mx-card__text' ),
						mx_btn( 'Learn more', mx_url( 'services/' ), 'mx-link' ),
					)
				),
			)
		);
	}

	$service_boxes = array();
	foreach ( mx_services() as $s ) {
		$service_boxes[] = mx_icon_box( $s[0], $s[1], $s[2], 'mx-icon-box mx-card' );
	}

	$steps = array();
	foreach ( mx_steps() as $i => $st ) {
		$steps[] = mx_box(
			'mx-step',
			array(
				mx_text( '<p>' . sprintf( '%02d', $i + 1 ) . '</p>', 'mx-step__num' ),
				mx_h( $st[0], 'h3', 'mx-step__title' ),
				mx_text( '<p>' . esc_html( $st[1] ) . '</p>', 'mx-step__text' ),
			)
		);
	}

	$testimonials = array();
	foreach ( array(
		'[Placeholder quote: what changed for the team after the programme, in the client’s own words.]',
		'[Placeholder quote: a specific result, e.g. better collaboration between departments.]',
		'[Placeholder quote: what made working with MindsEye different.]',
	) as $q ) {
		$testimonials[] = mx_w(
			'testimonial',
			array(
				'testimonial_content'        => $q,
				'testimonial_name'           => '[Client name]',
				'testimonial_job'            => '[Role, Organisation]',
				'testimonial_image'          => mx_img_data( 'mock-avatar.svg' ),
				'testimonial_image_position' => 'aside',
				'testimonial_alignment'      => 'left',
			),
			'mx-testimonial mx-card'
		);
	}

	return array(
		// Hero.
		mx_con(
			'mx-hero',
			array(
				mx_box(
					'mx-hero__content',
					array(
						mx_badge( 'Learning & Development Partners since 2007', 'mx-badge mx-badge--light' ),
						mx_h( 'Helping people and organizations thrive', 'h1', 'mx-display mx-display--light' ),
						mx_text( '<p>Because when people grow, organizations progress. Our reliable learning interventions build happier individuals and better workplaces.</p>', 'mx-lead mx-lead--light' ),
						mx_box(
							'mx-btn-row',
							array(
								mx_btn( 'Schedule a Consultation', mx_url( 'contact/' ) ),
								mx_btn( 'Explore Our Services', mx_url( 'services/' ), 'mx-btn mx-btn--ghost-light' ),
							),
							array( 'dir' => 'row' )
						),
					)
				),
			),
			array(
				'bg_image' => mx_img_data( 'hero-celebration.jpg' ),
				'overlay'  => array( 'rgba(4,20,70,0.94)', 'rgba(4,20,70,0.25)' ),
				'min_h'    => 720,
				'pad'      => array( 96, 160 ),
			)
		),
		// Stats.
		mx_con(
			'mx-stats-wrap',
			array(
				mx_box(
					'mx-stats',
					array(
						mx_counter( 20, '+', 'Years transforming people and organizations' ),
						mx_counter( 2, ' Lakh+', 'Professionals trained' ),
						mx_counter( 100, '%', 'Client retention' ),
						mx_counter( 4.8, '', 'Average rating across sectors' ),
					),
					array( 'dir' => 'row' )
				),
			)
		),
		// Clients.
		mx_con(
			'mx-logos-section',
			array(
				mx_text( '<p>Trusted by leading organizations</p>', 'mx-logos__label' ),
				mx_box( 'mx-logos', $logo_widgets, array( 'dir' => 'row' ) ),
			),
			array( 'pad' => array( 56, 24 ) )
		),
		// What we offer.
		mx_con(
			'mx-section',
			array(
				mx_box(
					'mx-split-head',
					array(
						mx_head( 'What we offer', 'Customized learning experiences. Meaningful growth.' ),
						mx_text( '<p>We design and deliver customized learning experiences that create real, lasting skills. Right from training need analysis to feedback and post-training consultation, we partner with you at every step.</p>', 'mx-intro' ),
					),
					array( 'dir' => 'row' )
				),
				mx_box( 'mx-grid mx-grid--3', $cards ),
			),
			array( 'pad' => array( 96, 96 ) )
		),
		// Services overview.
		mx_con(
			'mx-section mx-section--tint',
			array(
				mx_head( 'Our services', 'Six ways we build capability', 'Every programme is customized to your organization’s goals, industry and workforce.', 'mx-head mx-head--center' ),
				mx_box( 'mx-grid mx-grid--3', $service_boxes ),
				mx_box( 'mx-btn-row mx-btn-row--center', array( mx_btn( 'View all services', mx_url( 'services/' ), 'mx-btn mx-btn--outline' ) ), array( 'dir' => 'row' ) ),
			),
			array( 'pad' => array( 96, 96 ), 'bg' => '#F4F7FC' )
		),
		// How we work.
		mx_con(
			'mx-section mx-section--dark',
			array(
				mx_box( 'mx-dark__media', array( mx_img( 'facilitator-beach-session.jpg', 'A MindsEye facilitator leading a group session on a beach', 'mx-img mx-img--tall' ) ) ),
				mx_box(
					'mx-dark__body',
					array(
						mx_head( 'How we work', 'A proven four-step learning process', '', 'mx-head mx-head--light' ),
						mx_box( 'mx-steps', $steps ),
					)
				),
			),
			array( 'dir' => 'row', 'pad' => array( 104, 104 ), 'bg' => '#041F6D' )
		),
		// Testimonials (placeholders).
		mx_con(
			'mx-section',
			array(
				mx_head( 'What our clients say', 'Trusted by teams who care about growth', '', 'mx-head mx-head--center' ),
				mx_box( 'mx-grid mx-grid--3', $testimonials ),
			),
			array( 'pad' => array( 96, 96 ) )
		),
		// Gallery.
		mx_con(
			'mx-section mx-section--sand',
			array(
				mx_box(
					'mx-split-head',
					array(
						mx_head( 'Learning in action', 'Real moments of learning, collaboration and growth.' ),
						mx_box( 'mx-btn-row mx-btn-row--end', array( mx_btn( 'Plan a programme', mx_url( 'contact/' ), 'mx-btn mx-btn--outline' ) ), array( 'dir' => 'row' ) ),
					),
					array( 'dir' => 'row' )
				),
				mx_w(
					'image-gallery',
					array(
						'wp_gallery'        => $gallery_items,
						'thumbnail_size'    => 'large',
						'gallery_columns'   => '4',
						'gallery_columns_mobile' => '2',
						'gallery_link'      => 'none',
						'image_spacing'     => 'custom',
						'image_spacing_custom' => array( 'unit' => 'px', 'size' => 16 ),
					),
					'mx-gallery'
				),
			),
			array( 'pad' => array( 96, 96 ), 'bg' => '#F8F5EF' )
		),
	);
}

function mx_page_services() {
	$cards = array();
	foreach ( mx_services() as $i => $s ) {
		$cards[] = mx_box(
			'mx-card mx-service',
			array(
				mx_text( '<p>' . sprintf( '%02d', $i + 1 ) . '</p>', 'mx-service__num' ),
				mx_h( $s[1], 'h3', 'mx-card__title' ),
				mx_text( '<p>' . esc_html( $s[2] ) . '</p>', 'mx-card__text' ),
				mx_icon_list( $s[3], 'mx-list mx-list--compact' ),
			)
		);
	}

	$activities = array(
		array( 'Adventure & High Ropes', 'Climbing walls, rope bridges and high-ropes elements that help people step outside their comfort zone, manage risk and back each other up.', array( 'act-climbing-wall.jpg' => 'A participant on a climbing wall', 'act-plank-bridge.jpg' => 'A participant crossing a plank bridge', 'act-hanging-blocks.jpg' => 'A participant on hanging blocks' ) ),
		array( 'Trust & Team Bonding', 'Activities where the whole group has to physically support one another, so collaboration becomes a shared experience.', array( 'act-spider-web.jpg' => 'A team lifting a colleague through a rope web', 'act-beach-chain.jpg' => 'Teams racing in linked lines on the sand', 'act-net-crawl.jpg' => 'Participants crawling under a rope net' ) ),
		array( 'Problem-Solving Challenges', 'Hands-on puzzles with simple materials that show how a team plans, communicates and adapts under pressure.', array( 'act-rope-bucket.jpg' => 'A team using ropes to tip a basket into a bucket', 'act-hoop-challenge.jpg' => 'A group lowering a hoop together', 'act-blindfold-tent.jpg' => 'A blindfolded team laying out a tent' ) ),
		array( 'Communication & Leadership', 'Blindfolded and constrained tasks that make listening, clear instructions and shared responsibility visible.', array( 'act-blindfold-rope-walk.jpg' => 'Blindfolded participants walking along a rope', 'act-paper-path.jpg' => 'Colleagues stepping across sheets of paper', 'act-blindfold-tent-pitch.jpg' => 'A blindfolded team raising a tent' ) ),
	);
	$rows = array();
	foreach ( $activities as $i => $a ) {
		$imgs = array();
		foreach ( $a[2] as $file => $alt ) {
			$imgs[] = mx_img( $file, $alt, 'mx-img mx-img--portrait' );
		}
		$rows[] = mx_box(
			'mx-activity' . ( $i % 2 ? ' mx-activity--flip' : '' ),
			array(
				mx_box(
					'mx-activity__text',
					array(
						mx_text( '<p>' . sprintf( '%02d', $i + 1 ) . '</p>', 'mx-step__num' ),
						mx_h( $a[0], 'h3', 'mx-activity__title' ),
						mx_text( '<p>' . esc_html( $a[1] ) . '</p>', 'mx-step__text' ),
					)
				),
				mx_box( 'mx-activity__photos', $imgs, array( 'dir' => 'row' ) ),
			),
			array( 'dir' => 'row' )
		);
	}

	$steps = array();
	foreach ( mx_steps() as $i => $st ) {
		$steps[] = mx_box(
			'mx-card mx-step mx-step--card',
			array(
				mx_text( '<p>' . sprintf( '%02d', $i + 1 ) . '</p>', 'mx-step__num' ),
				mx_h( $st[0], 'h3', 'mx-step__title' ),
				mx_text( '<p>' . esc_html( $st[1] ) . '</p>', 'mx-step__text' ),
			)
		);
	}

	return array(
		mx_split_hero( 'Our services', 'Customized learning solutions that drive business growth', 'We partner with organizations to build capable leaders, strengthen teams and create high-performing workplaces through customized learning, leadership development, executive coaching and organizational consulting.', 'services-rappelling.jpg', 'A participant rappelling down a climbing wall', array( 'Schedule a Consultation', mx_url( 'contact/' ) ) ),
		mx_con(
			'mx-section',
			array(
				mx_head( 'What we do', 'Six areas of expertise', 'Combined and customized into the programme your people need.', 'mx-head mx-head--center' ),
				mx_box( 'mx-grid mx-grid--3', $cards ),
			),
			array( 'pad' => array( 96, 96 ) )
		),
		mx_con(
			'mx-section mx-section--dark',
			array(
				mx_head( 'Experiential learning', 'Learning that happens outside the classroom', 'Every programme mixes reflection with hands-on activities. Here are the kinds of experiences our facilitators use.', 'mx-head mx-head--light' ),
				mx_box( 'mx-activities', $rows ),
			),
			array( 'pad' => array( 104, 104 ), 'bg' => '#041F6D' )
		),
		mx_con(
			'mx-section mx-section--tint',
			array(
				mx_head( 'How we work', 'Our learning process', '', 'mx-head mx-head--center' ),
				mx_box( 'mx-grid mx-grid--4', $steps ),
			),
			array( 'pad' => array( 96, 96 ), 'bg' => '#F4F7FC' )
		),
		mx_con(
			'mx-section mx-section--narrow',
			array(
				mx_head( 'FAQs', 'Frequently asked questions', '', 'mx-head mx-head--center' ),
				mx_toggle(
					array(
						array( 'Do you customize training programs?', 'Yes. Every program is designed according to your organization’s goals, industry, and workforce requirements.' ),
						array( 'Can training be conducted at our office?', 'Yes. We deliver on-site, virtual, and hybrid learning programs across India.' ),
						array( 'Which industries do you work with?', 'We serve organizations across manufacturing, IT, healthcare, BFSI, education, government, retail, and more.' ),
						array( 'How long are your training programs?', 'Programs range from half-day workshops to multi-day leadership development journeys, depending on your objectives.' ),
						array( 'Do you provide post-training support?', 'Yes. We offer coaching, assessments, feedback, and follow-up sessions to ensure long-term learning effectiveness.' ),
					)
				),
			),
			array( 'pad' => array( 96, 96 ) )
		),
	);
}

function mx_page_about() {
	$moments = array( 'moment-tent-celebration.jpg' => 'Participants celebrating beside the tent they pitched', 'moment-pyramid-1.jpg' => 'Colleagues building a human pyramid', 'moment-tent-team.jpg' => 'A cheering team next to their finished tent', 'moment-pyramid-2.jpg' => 'A team supporting colleagues in a human pyramid' );
	$moment_imgs = array();
	foreach ( $moments as $f => $alt ) {
		$moment_imgs[] = mx_img( $f, $alt, 'mx-img mx-img--portrait' );
	}
	$leaders = array();
	foreach ( array( array( 'Ruchi Gulati', 'Founder & CEO', 'mock-leader-1.svg' ), array( 'Anupma Khanna', '[Role to confirm]', 'mock-leader-2.svg' ) ) as $l ) {
		$leaders[] = mx_box(
			'mx-card mx-leader',
			array(
				mx_img( $l[2], 'Portrait of ' . $l[0], 'mx-img mx-img--portrait' ),
				mx_h( $l[0], 'h3', 'mx-card__title' ),
				mx_text( '<p>' . esc_html( $l[1] ) . '</p>', 'mx-card__text' ),
			)
		);
	}

	return array(
		mx_split_hero( 'About MindsEye', 'Helping people become their most fulfilled selves', 'We are a tribe of purpose-driven learning and development experts united by a shared mission: to help people be their most fulfilled and happiest selves. And when people grow, so do their organizations.', 'group-mindseye-banner.jpg', 'Programme participants gathered around a MindsEye banner' ),
		mx_con(
			'mx-section',
			array(
				mx_box(
					'mx-story__text',
					array(
						mx_head( 'Our story', 'A purpose that began with helping others thrive' ),
						mx_text( '<p>MindsEye’s story began when its Founder &amp; CEO, Ruchi Khanna, conducted her first workshop and discovered her calling in helping others thrive. Her vision took shape as MindsEye in 2007, growing into a team of people united by similar values and goals.</p><p>Since then, we have worked with more than 2 lakh people across industries, guided by a commitment to integrity, empathy and positive transformation.</p>', 'mx-prose' ),
					)
				),
				mx_box( 'mx-story__media', array( mx_img( 'team-mindseye-banner.jpg', 'Participants celebrating in front of a MindsEye banner', 'mx-img' ) ) ),
			),
			array( 'dir' => 'row', 'pad' => array( 96, 96 ) )
		),
		mx_con(
			'mx-section mx-section--tint',
			array(
				mx_box( 'mx-story__media', array( mx_img( 'hands-collaboration.jpg', 'Hands working together to solve a puzzle', 'mx-img' ) ) ),
				mx_box(
					'mx-story__text',
					array(
						mx_head( 'Our philosophy', 'Everyone holds the potential for greatness' ),
						mx_text( '<p>[Placeholder: add 2–3 sentences from MindsEye about their philosophy.]</p>', 'mx-prose' ),
					)
				),
			),
			array( 'dir' => 'row', 'pad' => array( 96, 96 ), 'bg' => '#F4F7FC' )
		),
		mx_con(
			'mx-section mx-section--sand',
			array(
				mx_head( 'Moments from our programmes', 'The energy behind every programme', 'From our early outdoor sessions to today’s large off-sites, the goal has stayed the same: people learning by doing, together.' ),
				mx_box( 'mx-grid mx-grid--4', $moment_imgs ),
			),
			array( 'pad' => array( 96, 96 ), 'bg' => '#F8F5EF' )
		),
		mx_con(
			'mx-section',
			array(
				mx_head( 'Leadership', 'Our leadership', '', 'mx-head mx-head--center' ),
				mx_box( 'mx-grid mx-grid--leaders', $leaders ),
			),
			array( 'pad' => array( 96, 96 ) )
		),
	);
}

function mx_page_contact() {
	$offices = array(
		array( 'Head office', 'New Delhi', 'IInd Floor, 44 Regal Building, Connaught Place, New Delhi-110001' ),
		array( 'Branch office', 'Dehradun', '75 Rajpur Road, Dehradun-248001' ),
	);
	$office_cards = array();
	foreach ( $offices as $o ) {
		$office_cards[] = mx_box(
			'mx-card mx-office',
			array(
				mx_badge( $o[0] ),
				mx_h( $o[1], 'h3', 'mx-card__title' ),
				mx_text( '<p>' . esc_html( $o[2] ) . '</p>', 'mx-card__text' ),
				mx_w( 'google_maps', array( 'address' => $o[2], 'zoom' => array( 'unit' => 'px', 'size' => 15 ), 'height' => array( 'unit' => 'px', 'size' => 260 ) ), 'mx-map' ),
				mx_btn( 'Get directions', 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $o[2] ), 'mx-link' ),
			)
		);
	}

	return array(
		mx_con(
			'mx-hero-contact',
			array(
				mx_box(
					'mx-head mx-head--hero',
					array(
						mx_badge( 'Contact' ),
						mx_h( 'Let’s start a conversation.', 'h1', 'mx-display' ),
						mx_text( '<p>Whether you’re looking to develop future leaders, enhance team performance, or design a customized learning program, our experts are here to help.</p>', 'mx-lead' ),
					)
				),
				mx_box(
					'mx-grid mx-grid--3',
					array(
						mx_icon_box( 'fas fa-phone-alt', 'Call us', '<a href="tel:+919910733669">+91 99107 33669</a><br><a href="tel:+919756703355">+91 97567 03355</a>', 'mx-icon-box mx-card' ),
						mx_icon_box( 'fas fa-envelope', 'Email us', '<a href="mailto:support@mindseyeconsultants.com">support@mindseyeconsultants.com</a>', 'mx-icon-box mx-card' ),
						mx_icon_box( 'fas fa-map-marker-alt', 'Visit us', 'New Delhi &amp; Dehradun<br><a href="#offices">See our offices</a>', 'mx-icon-box mx-card' ),
					)
				),
			),
			array( 'pad' => array( 80, 80 ), 'bg' => '#F4F7FC' )
		),
		mx_con(
			'mx-section',
			array(
				mx_box(
					'mx-form-col',
					array(
						mx_head( 'Send us a brief', 'Tell us what you’d like to change.', 'Share a few details about your team and goals, and the right person from our team will get in touch.' ),
						mx_w( 'shortcode', array( 'shortcode' => '[mindseye_enquiry_form]' ), 'mx-form-widget' ),
					)
				),
				mx_box(
					'mx-aside',
					array(
						mx_img( 'participant-tent-smile.jpg', 'A smiling participant at a MindsEye outdoor programme', 'mx-img' ),
						mx_box(
							'mx-card mx-card--dark',
							array(
								mx_h( 'Why partner with MindsEye?', 'h3', 'mx-card__title' ),
								mx_icon_list( array( 'Customized leadership development programs', 'Executive coaching & performance consulting', 'Corporate training tailored to your goals', 'Team building & employee engagement solutions', 'Trusted by leading organizations across industries' ), 'mx-list mx-list--light' ),
							)
						),
					)
				),
			),
			array( 'dir' => 'row', 'pad' => array( 96, 96 ), 'id' => 'enquiry' )
		),
		mx_con(
			'mx-section mx-section--tint',
			array(
				mx_head( 'Our offices', 'Find us' ),
				mx_box( 'mx-grid mx-grid--2', $office_cards ),
			),
			array( 'pad' => array( 96, 96 ), 'bg' => '#F4F7FC', 'id' => 'offices' )
		),
		mx_con(
			'mx-section mx-section--narrow',
			array(
				mx_head( 'Before you reach out', 'Common questions', '', 'mx-head mx-head--center' ),
				mx_toggle(
					array(
						array( 'How quickly will you respond?', 'Our team typically gets back to you within one to two working days.' ),
						array( 'Do you run programmes outside Delhi and Dehradun?', 'Yes. We deliver on-site, off-site and virtual programmes for teams across India.' ),
						array( 'Can you customise a programme for our team?', 'Yes. Every programme starts with understanding your goals, culture and audience.' ),
						array( 'What should I include in my message?', 'Your team size, the challenge or goal, preferred format and any timelines help us respond with useful options.' ),
					)
				),
			),
			array( 'pad' => array( 96, 96 ) )
		),
	);
}

/* ------------------------------------------------------------------ *
 * Applying the Elementor designs
 * ------------------------------------------------------------------ */

/**
 * Give each top-level section a readable name in Elementor's Structure panel,
 * taken from its first heading (or "Hero" / "Stats" for those sections).
 */
function mx_first_heading( $el ) {
	if ( isset( $el['widgetType'] ) && 'heading' === $el['widgetType'] ) {
		return wp_strip_all_tags( $el['settings']['title'] );
	}
	foreach ( isset( $el['elements'] ) ? $el['elements'] : array() as $child ) {
		$t = mx_first_heading( $child );
		if ( $t ) {
			return $t;
		}
	}
	return '';
}

function mx_name_sections( $sections ) {
	$fixed = array( 'mx-hero' => 'Hero', 'mx-stats-wrap' => 'Stats', 'mx-logos-section' => 'Client logos' );
	foreach ( $sections as &$sec ) {
		$cls   = isset( $sec['settings']['css_classes'] ) ? strtok( $sec['settings']['css_classes'], ' ' ) : '';
		$label = isset( $fixed[ $cls ] ) ? $fixed[ $cls ] : mx_first_heading( $sec );
		if ( $label ) {
			$sec['settings']['_title'] = $label;
		}
	}
	return $sections;
}

function mindseye_elementor_active() {
	return did_action( 'elementor/loaded' ) && defined( 'ELEMENTOR_VERSION' );
}

function mindseye_elementor_layouts() {
	return array(
		'home'     => 'mx_page_home',
		'services' => 'mx_page_services',
		'about'    => 'mx_page_about',
		'contact'  => 'mx_page_contact',
	);
}

/**
 * Write the Elementor layout for one page.
 *
 * @param bool $force Overwrite even if someone already edited the page in Elementor.
 */
function mindseye_build_elementor_page( $post_id, $slug, $force = false ) {
	$layouts = mindseye_elementor_layouts();
	if ( ! mindseye_elementor_active() || ! isset( $layouts[ $slug ] ) ) {
		return false;
	}
	$built = get_post_meta( $post_id, '_mindseye_elementor_built', true );
	$has   = get_post_meta( $post_id, '_elementor_data', true );
	// Never overwrite a page the client has edited in Elementor.
	if ( $has && ! $built && ! $force ) {
		return false;
	}
	if ( $has && $built && ! $force && md5( $has ) !== $built ) {
		return false;
	}
	$data = wp_json_encode( mx_name_sections( call_user_func( $layouts[ $slug ] ) ) );
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $post_id, '_elementor_data', wp_slash( $data ) );
	update_post_meta( $post_id, '_mindseye_elementor_built', md5( $data ) );
	delete_post_meta( $post_id, '_elementor_css' );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return true;
}

/**
 * Site-wide Elementor settings: brand colours, layout width, theme fonts.
 */
function mindseye_configure_elementor() {
	if ( ! mindseye_elementor_active() ) {
		return;
	}
	// Let the theme's fonts and colours apply to Elementor widgets.
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	update_option( 'elementor_onboarded', true );
	// Print each page's Elementor CSS inline: no dependency on generated files in uploads/.
	update_option( 'elementor_css_print_method', 'internal' );
	delete_transient( 'elementor_activation_redirect' );

	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( $kit_id ) {
		$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
		$settings = is_array( $settings ) ? $settings : array();
		$settings['container_width'] = array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() );
		$settings['space_between_widgets'] = array( 'column' => '16', 'row' => '16', 'isLinked' => true, 'unit' => 'px', 'size' => 16 );
		$settings['system_colors'] = array(
			array( '_id' => 'primary', 'title' => 'Navy', 'color' => '#041F6D' ),
			array( '_id' => 'secondary', 'title' => 'Blue', 'color' => '#1264D8' ),
			array( '_id' => 'text', 'title' => 'Text', 'color' => '#1B1F29' ),
			array( '_id' => 'accent', 'title' => 'Logo Red', 'color' => '#C8202F' ),
		);
		$settings['custom_colors'] = array(
			array( '_id' => 'mist', 'title' => 'Mist', 'color' => '#F4F7FC' ),
			array( '_id' => 'sand', 'title' => 'Sand', 'color' => '#F8F5EF' ),
			array( '_id' => 'muted', 'title' => 'Muted', 'color' => '#5B6475' ),
		);
		update_post_meta( $kit_id, '_elementor_page_settings', $settings );
	}
}

/**
 * Build all Elementor pages (called from theme setup and from the reset screen).
 */
function mindseye_setup_elementor( $force = false ) {
	if ( ! mindseye_elementor_active() ) {
		return;
	}
	mindseye_configure_elementor();
	foreach ( array_keys( mindseye_elementor_layouts() ) as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page ) {
			mindseye_build_elementor_page( $page->ID, $slug, $force );
		}
	}
}

/**
 * Run once Elementor is available (activating Elementor after the theme also works).
 */
function mindseye_maybe_setup_elementor() {
	if ( ! mindseye_elementor_active() || '1' === get_option( 'mindseye_elementor_setup' ) ) {
		return;
	}
	mindseye_setup_elementor();
	update_option( 'mindseye_elementor_setup', '1' );
}
add_action( 'admin_init', 'mindseye_maybe_setup_elementor', 20 );

/**
 * Load the theme's modern styles inside the Elementor editor preview too.
 */
function mindseye_elementor_preview_styles() {
	wp_enqueue_style( 'mindseye-modern', get_theme_file_uri( 'assets/css/modern.css' ), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'elementor/preview/enqueue_styles', 'mindseye_elementor_preview_styles' );
