<?php
/**
 * Template Name: Main Gate About
 * Corporate About page for Khakehashi Group (`/group-about/`).
 *
 * @package khakehashi
 */

get_header( 'maingate' );

$mg          = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings() : array();
$theme_uri   = get_template_directory_uri();
$edu_logo    = ! empty( $mg['edu_logo'] ) ? $mg['edu_logo'] : ( $theme_uri . '/assets/1x/no-bg-logo.png' );
$travel_logo = ! empty( $mg['travel_logo'] ) ? $mg['travel_logo'] : ( $theme_uri . '/assets/travellogo.jpg' );
$ssw_logo    = ! empty( $mg['ssw_logo'] ) ? $mg['ssw_logo'] : ( $theme_uri . '/assets/1x/no-bg-logo.png' );
$edu_url     = ! empty( $mg['edu_btn_url'] ) ? $mg['edu_btn_url'] : home_url( '/education/' );
$travel_url  = ! empty( $mg['travel_btn_url'] ) ? $mg['travel_btn_url'] : home_url( '/travelsandtours/' );
$ssw_url     = ! empty( $mg['ssw_btn_url'] ) ? $mg['ssw_btn_url'] : 'https://ssw.khakehashi.com/';
$story_photo = $theme_uri . '/assets/tokyo-hero.jpg';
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
				<span class="kh-mg-bridge-label">About Khakehashi Group</span>
			</div>
			<h1 class="kh-mg-hero-title">
				A Bridge Built on Trust Between Nepal &amp; Japan
			</h1>
			<p class="kh-mg-hero-desc">
				&ldquo;Khakehashi&rdquo; means <em>connecting bridge</em> in Japanese. Born from lived experience across both countries, Khakehashi Group unites three specialized divisions serving students, schools, and aspiring professionals.
			</p>
			<div class="kh-mg-hero-rule" aria-hidden="true"></div>
		</div>
	</section>

	<section class="kh-mg-section">
		<!-- 1. Our Origin Story ("Why Khakehashi Exists") -->
		<div class="kh-mg-story-grid">
			<div class="kh-mg-story-copy">
				<span class="kh-mg-story-kicker">Our Origin Story</span>
				<h2 class="kh-mg-story-title">Why Khakehashi Exists</h2>
				<p class="kh-mg-story-lead">
					&ldquo;Khakehashi&rdquo; means connecting bridge in Japanese — built as a living bridge of trust, transparency, and shared purpose between Nepal and Japan.
				</p>
				<p class="kh-mg-story-body">
					Born from four passionate founders who experienced both the quiet strength of Japanese craftsmanship and the warmth of Nepali community life, Khakehashi Group began with a clear conviction: every student, school group, and working professional deserves honest guidance, structured preparation, and reliable on-ground care across borders.
				</p>
				<div class="kh-mg-coord-strip">
					<span class="kh-mg-coord-pill">
						<span class="kh-mg-bridge-dot kh-mg-dot-np" aria-hidden="true"></span>
						<span>Nepal 27&deg;N / 85&deg;E</span>
					</span>
					<span class="kh-mg-coord-sep" aria-hidden="true"></span>
					<span class="kh-mg-coord-pill">
						<span class="kh-mg-bridge-dot kh-mg-dot-jp" aria-hidden="true"></span>
						<span>Japan 35&deg;N / 139&deg;E</span>
					</span>
				</div>
			</div>

			<div class="kh-mg-story-media">
				<img src="<?php echo esc_url( $story_photo ); ?>" width="1200" height="2131" alt="Tokyo skyline representing Khakehashi Group bridging Nepal and Japan" loading="lazy">
				<div class="kh-mg-story-badge">
					<div>
						<p class="kh-mg-story-badge-title">Kathmandu HQ &harr; Japan Hubs</p>
						<p class="kh-mg-story-badge-sub">Bagbazar, Tokyo, Kyoto &amp; Osaka</p>
					</div>
					<span class="kh-mg-story-badge-tag">Living Bridge</span>
				</div>
			</div>
		</div>

		<!-- 2. Unified Impact Metrics Strip -->
		<div class="kh-mg-metrics-grid">
			<div class="kh-mg-metric-card">
				<span class="kh-mg-metric-val">3</span>
				<span class="kh-mg-metric-label">Specialized Divisions</span>
				<span class="kh-mg-metric-sub">Education, Educational Tours &amp; SSW</span>
			</div>
			<div class="kh-mg-metric-card kh-mg-metric-edu">
				<span class="kh-mg-metric-val">500+</span>
				<span class="kh-mg-metric-label">Student &amp; Travel Journeys</span>
				<span class="kh-mg-metric-sub">Guided across Nepal &amp; Japan</span>
			</div>
			<div class="kh-mg-metric-card kh-mg-metric-travel">
				<span class="kh-mg-metric-val">98%</span>
				<span class="kh-mg-metric-label">COE Success Rate</span>
				<span class="kh-mg-metric-sub">Disciplined documentation &amp; filing</span>
			</div>
			<div class="kh-mg-metric-card kh-mg-metric-ssw">
				<span class="kh-mg-metric-val">24/7</span>
				<span class="kh-mg-metric-label">Kathmandu &amp; Japan On-Ground Teams</span>
				<span class="kh-mg-metric-sub">Bilingual coordinators in both countries</span>
			</div>
		</div>

		<!-- 3. Three Specialized Pillars -->
		<div class="kh-mg-portal-grid">
			<!-- Pillar 1: Khakehashi Education -->
			<article class="kh-mg-card kh-mg-card-edu group">
				<div class="kh-mg-card-top kh-mg-card-top-edu">
					<div class="kh-mg-card-bar kh-mg-card-bar-edu"></div>
					<div class="kh-mg-card-body">
						<div class="kh-mg-card-top-row">
							<div class="kh-mg-logo-tile">
								<img src="<?php echo esc_url( $edu_logo ); ?>" alt="Khakehashi Education Logo" class="max-w-full max-h-full object-contain">
							</div>
							<span class="kh-mg-badge kh-mg-badge-edu">Education Division</span>
						</div>
						<div class="kh-mg-card-heading-group">
							<h2 class="kh-mg-card-title">Khakehashi Education</h2>
							<p class="kh-mg-card-sub" style="color:#5F849A;">Study in Japan from Nepal</p>
						</div>
						<p class="kh-mg-card-desc">
							JLPT N5 &amp; N4 physical and online classes in Kathmandu, direct partnerships with top Japan universities and language schools (Waseda, Sophia, Tsukuba, KUAS, ICU, APU, TIU, GLOBIS, Asuka, Mizobe &amp; more), and end-to-end COE &amp; visa guidance.
						</p>
						<ul class="kh-mg-pillar-highlights">
							<li><i class="fa-solid fa-circle-check" style="color:#EC4724;" aria-hidden="true"></i><span>JLPT N5 &amp; N4 physical &amp; online classes</span></li>
							<li><i class="fa-solid fa-circle-check" style="color:#EC4724;" aria-hidden="true"></i><span>Waseda, Sophia, Tsukuba, KUAS &amp; partner schools</span></li>
							<li><i class="fa-solid fa-circle-check" style="color:#EC4724;" aria-hidden="true"></i><span>End-to-end COE &amp; student visa guidance</span></li>
						</ul>
					</div>
				</div>
				<div class="kh-mg-card-footer">
					<a href="<?php echo esc_url( $edu_url ); ?>" class="kh-mg-cta-btn kh-mg-btn-edu">
						<span>Visit Education Portal</span>
						<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
					</a>
				</div>
			</article>

			<!-- Pillar 2: Khakehashi Educational Tours -->
			<article class="kh-mg-card kh-mg-card-travel group">
				<div class="kh-mg-card-top kh-mg-card-top-travel">
					<div class="kh-mg-card-bar kh-mg-card-bar-travel"></div>
					<div class="kh-mg-card-body">
						<div class="kh-mg-card-top-row">
							<div class="kh-mg-logo-tile">
								<img src="<?php echo esc_url( $travel_logo ); ?>" alt="Khakehashi Educational Tours Logo" class="max-w-full max-h-full object-contain">
							</div>
							<span class="kh-mg-badge kh-mg-badge-travel">Tours Division</span>
						</div>
						<div class="kh-mg-card-heading-group">
							<h2 class="kh-mg-card-title">Khakehashi Educational Tours</h2>
							<p class="kh-mg-card-sub" style="color:#0B2545;">Schools &amp; Colleges (Grades 8–12)</p>
						</div>
						<p class="kh-mg-card-desc">
							Safe, curriculum-aligned Japan journeys for Grades 8–12 schools and colleges beyond the classroom — combining vetted logistics, 24/7 Japan-based coordinators, and transparent parent communication.
						</p>
						<ul class="kh-mg-pillar-highlights">
							<li><i class="fa-solid fa-circle-check" style="color:#2A6DB5;" aria-hidden="true"></i><span>Curriculum-aligned Grades 8–12 journeys</span></li>
							<li><i class="fa-solid fa-circle-check" style="color:#2A6DB5;" aria-hidden="true"></i><span>Vetted logistics &amp; 24/7 Japan coordinators</span></li>
							<li><i class="fa-solid fa-circle-check" style="color:#2A6DB5;" aria-hidden="true"></i><span>Transparent parent &amp; school updates</span></li>
						</ul>
					</div>
				</div>
				<div class="kh-mg-card-footer">
					<a href="<?php echo esc_url( $travel_url ); ?>" class="kh-mg-cta-btn kh-mg-btn-travel">
						<span>Visit Tours Portal</span>
						<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
					</a>
				</div>
			</article>

			<!-- Pillar 3: Khakehashi SSW Partnerships -->
			<article class="kh-mg-card kh-mg-card-ssw group">
				<div class="kh-mg-card-top kh-mg-card-top-ssw">
					<div class="kh-mg-card-bar kh-mg-card-bar-ssw"></div>
					<div class="kh-mg-card-body">
						<div class="kh-mg-card-top-row">
							<div class="kh-mg-logo-tile">
								<img src="<?php echo esc_url( $ssw_logo ); ?>" alt="Khakehashi SSW Logo" class="max-w-full max-h-full object-contain">
							</div>
							<span class="kh-mg-badge kh-mg-badge-ssw">SSW Division</span>
						</div>
						<div class="kh-mg-card-heading-group">
							<h2 class="kh-mg-card-title">Khakehashi SSW Partnerships</h2>
							<p class="kh-mg-card-sub" style="color:#0F766E;">Preparing people. Bridging futures.</p>
						</div>
						<p class="kh-mg-card-desc">
							Japanese language education, sector-specific skills-test preparation, and workplace orientation in partnership with Sylvia Manpower — anchored in transparent preparation and responsible coordination.
						</p>
						<ul class="kh-mg-pillar-highlights">
							<li><i class="fa-solid fa-circle-check" style="color:#0F766E;" aria-hidden="true"></i><span>Japanese language &amp; skills-test readiness</span></li>
							<li><i class="fa-solid fa-circle-check" style="color:#0F766E;" aria-hidden="true"></i><span>Workplace culture &amp; career orientation</span></li>
							<li><i class="fa-solid fa-circle-check" style="color:#0F766E;" aria-hidden="true"></i><span>In partnership with Sylvia Manpower</span></li>
						</ul>
					</div>
				</div>
				<div class="kh-mg-card-footer">
					<a href="<?php echo esc_url( $ssw_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-mg-cta-btn kh-mg-btn-ssw">
						<span>Visit SSW Portal</span>
						<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
					</a>
				</div>
			</article>
		</div>

		<!-- 4. Mission, Vision & Philosophy ("The Khakehashi Way") -->
		<div class="kh-mg-pillars-panel">
			<div class="kh-mg-card-bar" style="background:linear-gradient(90deg, #EC4724 0%, #EA7A1C 26%, #5F849A 50%, #0F766E 74%, #0B2545 100%);"></div>
			<div class="kh-mg-pillars-head">
				<div>
					<span class="kh-mg-pillars-kicker">Mission, Vision &amp; Philosophy</span>
					<h2 class="kh-mg-pillars-title">The Khakehashi Way</h2>
				</div>
				<p class="kh-mg-pillars-sub">
					Shared principles uniting Education, Educational Tours, and SSW Partnerships across Kathmandu and Japan.
				</p>
			</div>
			<div class="kh-mg-pillars-grid">
				<div class="kh-mg-pillar-item">
					<div class="kh-mg-trust-icon kh-mg-trust-icon-ssw">
						<i class="fa-solid fa-people-group" aria-hidden="true"></i>
					</div>
					<div>
						<h3 class="kh-mg-pillar-title">People first. Preparation always.</h3>
						<p class="kh-mg-pillar-desc">Every candidate and student begins with disciplined language mastery, workplace readiness, and honest expectations.</p>
					</div>
				</div>
				<div class="kh-mg-pillar-item">
					<div class="kh-mg-trust-icon kh-mg-trust-icon-travel">
						<i class="fa-solid fa-compass" aria-hidden="true"></i>
					</div>
					<div>
						<h3 class="kh-mg-pillar-title">Beyond the classroom</h3>
						<p class="kh-mg-pillar-desc">Structured educational journeys immerse Nepali students in Japanese classrooms, STEM hubs, and living culture safely.</p>
					</div>
				</div>
				<div class="kh-mg-pillar-item">
					<div class="kh-mg-trust-icon kh-mg-trust-icon-edu">
						<i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
					</div>
					<div>
						<h3 class="kh-mg-pillar-title">Transparent, end-to-end guidance</h3>
						<p class="kh-mg-pillar-desc">From Bagbazar counseling to Japanese school tie-ups and COE filing, families receive clear milestones with zero guesswork.</p>
					</div>
				</div>
			</div>
		</div>

		<div class="kh-mg-way-grid">
			<div class="kh-mg-way-card">
				<span class="kh-mg-way-step kh-mg-badge-edu">Our Mission</span>
				<h3 class="kh-mg-way-title">Accessible, Ethical Japan Pathways</h3>
				<p class="kh-mg-way-desc">
					Equip Nepali youth, schools, and professionals with verified language instruction, cultural fluency, and dependable placement support.
				</p>
			</div>
			<div class="kh-mg-way-card">
				<span class="kh-mg-way-step kh-mg-badge-travel">Our Vision</span>
				<h3 class="kh-mg-way-title">The Trusted Nepal &harr; Japan Bridge</h3>
				<p class="kh-mg-way-desc">
					Be the benchmark cross-border group connecting Nepal&rsquo;s brightest talent and educational institutions with Japan&rsquo;s future.
				</p>
			</div>
			<div class="kh-mg-way-card">
				<span class="kh-mg-way-step kh-mg-badge-ssw">Our Accountability</span>
				<h3 class="kh-mg-way-title">On-Ground Care in Both Nations</h3>
				<p class="kh-mg-way-desc">
					Coordinated teams in Bagbazar HQ and Japan ensure continuous supervision, partner responsiveness, and long-term student confidence.
				</p>
			</div>
		</div>

		<!-- 5. Corporate CTA -->
		<div class="kh-mg-cta-banner">
			<div class="kh-mg-card-bar" style="background:linear-gradient(90deg, #EC4724 0%, #EA7A1C 26%, #5F849A 50%, #0F766E 74%, #0B2545 100%);"></div>
			<div class="kh-mg-cta-banner-inner">
				<div class="kh-mg-cta-banner-copy">
					<span class="kh-mg-cta-kicker">Institutional &amp; Student Partnerships</span>
					<h2 class="kh-mg-cta-banner-title">Want to partner with Khakehashi Group?</h2>
					<p class="kh-mg-cta-banner-desc">
						Reach our Kathmandu headquarters in Bagbazar for institutional partnerships, school tour proposals, or student counseling.
					</p>
				</div>
				<div class="kh-mg-cta-banner-actions">
					<a href="<?php echo esc_url( home_url( '/group-contact/' ) ); ?>" class="kh-mg-btn-banner-primary">
						<span>Contact Headquarters</span>
						<i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
					</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mg-btn-banner-secondary">
						<span>All Portals</span>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_template_part( 'template-parts/maingate-footer' ); ?>
