<?php
/**
 * Template Name: Main Gate Contact
 * Corporate Contact hub for Khakehashi Group (`/group-contact/`).
 *
 * @package khakehashi
 */

get_header( 'maingate' );

$mg      = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings() : array();
$ssw_url = ! empty( $mg['ssw_btn_url'] ) ? $mg['ssw_btn_url'] : 'https://ssw.khakehashi.com/';
?>

<main class="relative kh-mg-canvas overflow-hidden">
	<div id="sakura-canvas" class="absolute inset-0 pointer-events-none"></div>

	<!-- Executive Hero -->
	<section class="kh-mg-page-hero">
		<div class="kh-mg-page-hero-inner">
			<div class="kh-mg-bridge-eyebrow">
				<span class="kh-mg-bridge-route">
					<span class="kh-mg-bridge-dot kh-mg-dot-np" aria-hidden="true"></span>
					<span>Kathmandu</span>
					<span class="kh-mg-bridge-arrow" aria-hidden="true">&harr;</span>
					<span>Tokyo</span>
					<span class="kh-mg-bridge-dot kh-mg-dot-jp" aria-hidden="true"></span>
				</span>
				<span class="kh-mg-bridge-sep" aria-hidden="true"></span>
				<span class="kh-mg-bridge-label">Kathmandu Headquarters</span>
			</div>
			<h1 class="kh-mg-hero-title">
				Contact Khakehashi Group
			</h1>
			<p class="kh-mg-hero-desc">
				Connect with our Kathmandu office or jump directly to our Education, Educational Tours, or SSW desks.
			</p>
			<div class="kh-mg-hero-rule" aria-hidden="true"></div>
		</div>
	</section>

	<!-- Division Quick Desks + Contact Form & Map -->
	<section class="kh-mg-section">
		<div class="kh-mg-contact-stack">
			<!-- Quick Division Routing -->
			<div class="kh-mg-desk-grid">
				<a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="kh-mg-desk-card kh-mg-desk-edu">
					<div class="kh-mg-desk-icon kh-mg-trust-icon-edu">
						<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
					</div>
					<div class="kh-mg-desk-content">
						<p class="kh-mg-desk-kicker" style="color:#c2410c;">Education Desk</p>
						<p class="kh-mg-desk-value">
							<span>+977 976-8582326</span>
							<span aria-hidden="true">&#8599;</span>
						</p>
						<p class="kh-mg-desk-sub">WhatsApp &amp; Student Counseling</p>
					</div>
				</a>

				<a href="<?php echo esc_url( home_url( '/travelsandtours/' ) ); ?>" class="kh-mg-desk-card kh-mg-desk-travel">
					<div class="kh-mg-desk-icon kh-mg-trust-icon-travel">
						<i class="fa-solid fa-plane-departure" aria-hidden="true"></i>
					</div>
					<div class="kh-mg-desk-content">
						<p class="kh-mg-desk-kicker" style="color:#1d4ed8;">Educational Tours</p>
						<p class="kh-mg-desk-value">
							<span>School &amp; College Proposals</span>
							<span aria-hidden="true">&rarr;</span>
						</p>
						<p class="kh-mg-desk-sub">Grades 8–12 Japan Itineraries</p>
					</div>
				</a>

				<a href="<?php echo esc_url( $ssw_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-mg-desk-card kh-mg-desk-ssw">
					<div class="kh-mg-desk-icon kh-mg-trust-icon-ssw">
						<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
					</div>
					<div class="kh-mg-desk-content">
						<p class="kh-mg-desk-kicker" style="color:#0F766E;">SSW Partnerships</p>
						<p class="kh-mg-desk-value">
							<span>ssw.khakehashi.com</span>
							<span aria-hidden="true">&#8599;</span>
						</p>
						<p class="kh-mg-desk-sub">Sylvia Manpower SSW Portal</p>
					</div>
				</a>
			</div>

			<!-- Contact Form + Office Details & Map -->
			<div class="kh-mg-contact-split">
				<div class="kh-mg-panel">
					<div class="kh-mg-card-bar kh-mg-card-bar-edu"></div>
					<div class="kh-mg-panel-body">
						<div class="kh-mg-panel-head">
							<span class="kh-mg-badge kh-mg-badge-edu">Corporate Inquiry</span>
							<h2 class="kh-mg-panel-title">Send Us a Message</h2>
						</div>
						<div class="kh-mg-contact-form">
							<?php echo do_shortcode( '[contact-form-7 id="bad4109" title="Contact Form"]' ); ?>
						</div>
					</div>
				</div>

				<div class="kh-mg-panel">
					<div class="kh-mg-card-bar kh-mg-card-bar-travel"></div>
					<div class="kh-mg-panel-body kh-mg-office-body">
						<div>
							<div class="kh-mg-panel-head">
								<span class="kh-mg-badge kh-mg-badge-travel">Head Office</span>
								<h2 class="kh-mg-panel-title">Visit Our Bagbazar Office</h2>
							</div>
							<ul class="kh-mg-office-list">
								<li class="kh-mg-office-row">
									<div class="kh-mg-office-icon kh-mg-trust-icon-edu">
										<i class="fa-solid fa-location-dot" aria-hidden="true"></i>
									</div>
									<div class="kh-mg-office-text">
										<span class="kh-mg-office-label">Address</span>
										<span class="kh-mg-office-value">Bagbazar Purple House 2nd Floor, Kathmandu, Nepal</span>
									</div>
								</li>
								<li class="kh-mg-office-row">
									<div class="kh-mg-office-icon kh-mg-trust-icon-travel">
										<i class="fa-solid fa-phone" aria-hidden="true"></i>
									</div>
									<div class="kh-mg-office-text">
										<span class="kh-mg-office-label">Phone / WhatsApp</span>
										<span class="kh-mg-office-value">+977 976-8582326 · +977 980-8628698</span>
									</div>
								</li>
								<li class="kh-mg-office-row">
									<div class="kh-mg-office-icon kh-mg-trust-icon-ssw">
										<i class="fa-solid fa-envelope" aria-hidden="true"></i>
									</div>
									<div class="kh-mg-office-text">
										<span class="kh-mg-office-label">Email</span>
										<a href="mailto:info@khakehashi.com" class="kh-mg-office-link">info@khakehashi.com</a>
									</div>
								</li>
							</ul>
							<div class="kh-mg-hours-bar">
								<span class="kh-mg-hours-dot" aria-hidden="true"></span>
								<span>Sun – Fri · 9:00 AM – 5:30 PM NPT</span>
							</div>
						</div>

						<div class="kh-mg-map-frame">
							<div class="kh-mg-map-placeholder" aria-hidden="true">
								<i class="fa-solid fa-map-location-dot"></i>
								<span>Bagbazar, Kathmandu · Interactive Map</span>
							</div>
							<iframe
								src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3270.204276687615!2d85.31968961058115!3d27.705778125462125!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x631fb325ba2b79b%3A0xc8efe7f00dabc0b4!2sKhakehashi%20Japanese%20Education%20Consultancy!5e1!3m2!1sen!2snp!4v1769872575515!5m2!1sen!2snp"
								title="Khakehashi Group Kathmandu Office Map"></iframe>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_template_part( 'template-parts/maingate-footer' ); ?>
