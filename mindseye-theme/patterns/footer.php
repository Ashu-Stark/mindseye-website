<?php
/**
 * Title: Footer
 * Slug: mindseye/footer
 * Categories: mindseye
 * Inserter: no
 */
$h = trailingslashit( home_url() );
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}},"elements":{"heading":{"color":{"text":"var:preset|color|white"}},"link":{"color":{"text":"#dbe6fb"}}}},"backgroundColor":"navy","textColor":"white","fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-navy-background-color has-text-color has-background has-heading-color has-link-color has-small-font-size" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">MindsEye Consultants</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>Your trusted learning and development partner, delivering impactful leadership programs, behavioral training, and organizational transformation across industries.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Services</h3>
			<!-- /wp:heading -->
			<!-- wp:list {"className":"me-plain-list"} -->
			<ul class="wp-block-list me-plain-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'services/' ); ?>">One-on-one Coaching</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'services/' ); ?>">Group Coaching</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'services/' ); ?>">Workshop Facilitation</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'services/' ); ?>">Keynotes &amp; Seminars</a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Quick Links</h3>
			<!-- /wp:heading -->
			<!-- wp:list {"className":"me-plain-list"} -->
			<ul class="wp-block-list me-plain-list">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h ); ?>">Home</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'about/' ); ?>">About</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'services/' ); ?>">Services</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'contact/' ); ?>">Contact</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( $h . 'blogs/' ); ?>">Blogs</a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Contact Info</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><strong>Head Office</strong><br>IInd Floor, 44 Regal Building, Connaught Place, New Delhi-110001</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><strong>Branch Office</strong><br>75 Rajpur Road, Dehradun-248001</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><a href="tel:+919910733669">+91 99107 33669</a>, <a href="tel:+919756703355">+91 97567 03355</a><br><a href="mailto:support@mindseyeconsultants.com">support@mindseyeconsultants.com</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--50)"/>
	<!-- /wp:separator -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center">© <?php echo esc_html( gmdate( 'Y' ) ); ?> MindsEye Consultants. All rights reserved.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
