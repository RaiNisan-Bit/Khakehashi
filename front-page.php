<?php
/**
 * Template Name: Main Gate Portal
 * Option A — Clean Executive Corporate Hub featuring Education, Educational Tours,
 * and SSW Talent Preparation & Partnerships (`https://ssw.khakehashi.com/`).
 *
 * @package khakehashi
 */

get_header( 'maingate' );

$mg = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings( get_the_ID() ) : array();
$theme_uri = get_template_directory_uri();

$raw_hero_title     = ! empty( $mg['hero_title'] ) ? $mg['hero_title'] : '';
$raw_hero_desc      = ! empty( $mg['hero_description'] ) ? $mg['hero_description'] : '';
$hero_title         = ( '' === $raw_hero_title || 'Select Your Specialized Portal' === $raw_hero_title ) ? 'Your Trusted Gateway Between Nepal & Japan' : $raw_hero_title;
$hero_description   = ( '' === $raw_hero_desc || 0 === strpos( $raw_hero_desc, 'Navigate directly to our dedicated' ) ) ? 'Choose your dedicated portal below — connecting students, schools, and skilled professionals with verified Japanese opportunities.' : $raw_hero_desc;

$edu_logo           = ! empty( $mg['edu_logo'] ) ? $mg['edu_logo'] : ( $theme_uri . '/assets/1x/no-bg-logo.png' );
$edu_badge          = ! empty( $mg['edu_badge'] ) ? $mg['edu_badge'] : 'Language & Visa Consultancy';
$edu_title          = ! empty( $mg['edu_title'] ) ? $mg['edu_title'] : 'Khakehashi Education';
$edu_subtitle       = ! empty( $mg['edu_subtitle'] ) ? $mg['edu_subtitle'] : 'Study in Japan from Nepal';
$edu_description    = ! empty( $mg['edu_description'] ) ? $mg['edu_description'] : '';
$edu_btn_text       = ! empty( $mg['edu_btn_text'] ) ? $mg['edu_btn_text'] : 'Access Education Portal';
$edu_btn_url        = ! empty( $mg['edu_btn_url'] ) ? $mg['edu_btn_url'] : home_url( '/education/' );

$travel_logo        = ! empty( $mg['travel_logo'] ) ? $mg['travel_logo'] : ( $theme_uri . '/assets/travellogo.jpg' );
$travel_badge       = ! empty( $mg['travel_badge'] ) ? $mg['travel_badge'] : 'Educational Tours';
$travel_title       = ! empty( $mg['travel_title'] ) ? $mg['travel_title'] : 'Khakehashi Educational Tours';
$travel_subtitle    = ! empty( $mg['travel_subtitle'] ) ? $mg['travel_subtitle'] : 'Structured Japan Tours for Schools & Colleges';
$travel_description = ! empty( $mg['travel_description'] ) ? $mg['travel_description'] : '';
$travel_btn_text    = ! empty( $mg['travel_btn_text'] ) ? $mg['travel_btn_text'] : 'Access Tours Portal';
$travel_btn_url     = ! empty( $mg['travel_btn_url'] ) ? $mg['travel_btn_url'] : home_url( '/travelsandtours/' );

$ssw_logo           = ! empty( $mg['ssw_logo'] ) ? $mg['ssw_logo'] : ( $theme_uri . '/assets/1x/no-bg-logo.png' );
$ssw_badge          = ! empty( $mg['ssw_badge'] ) ? $mg['ssw_badge'] : 'Nepal × Japan · SSW';
$ssw_title          = ! empty( $mg['ssw_title'] ) ? $mg['ssw_title'] : 'Khakehashi SSW';
$ssw_subtitle       = ! empty( $mg['ssw_subtitle'] ) ? $mg['ssw_subtitle'] : 'Preparing people. Bridging futures.';
$ssw_description    = ! empty( $mg['ssw_description'] ) ? $mg['ssw_description'] : 'We prepare aspiring Nepali professionals for Japan through Japanese language education, sector-specific skills-test preparation and workplace orientation — in partnership with Sylvia Manpower.';
$ssw_btn_text       = ! empty( $mg['ssw_btn_text'] ) ? $mg['ssw_btn_text'] : 'Access SSW Portal';
$ssw_btn_url        = ! empty( $mg['ssw_btn_url'] ) ? $mg['ssw_btn_url'] : 'https://ssw.khakehashi.com/';
?>

<main class="relative kh-mg-canvas overflow-hidden">
	<div id="sakura-canvas" class="absolute inset-0 pointer-events-none"></div>

	<!-- Hero & 3-Portal Grid -->
	<section class="kh-mg-hero-section">
		<div class="kh-mg-hero-header">
			<div class="kh-mg-bridge-eyebrow">
				<span class="kh-mg-bridge-route">
					<span class="kh-mg-bridge-dot kh-mg-dot-np" aria-hidden="true"></span>
					<span>Kathmandu 27&deg;N</span>
					<span class="kh-mg-bridge-arrow" aria-hidden="true">&harr;</span>
					<span>Tokyo 35&deg;N</span>
					<span class="kh-mg-bridge-dot kh-mg-dot-jp" aria-hidden="true"></span>
				</span>
				<span class="kh-mg-bridge-sep" aria-hidden="true"></span>
				<span class="kh-mg-bridge-label">Nepal &times; Japan Corporate Hub</span>
			</div>

			<h1 class="kh-mg-hero-title">
				<?php echo esc_html( $hero_title ); ?>
			</h1>
			<p class="kh-mg-hero-desc">
				<?php echo esc_html( $hero_description ); ?>
			</p>
			<div class="kh-mg-hero-rule" aria-hidden="true"></div>
		</div>

		<!-- 3 Equal-Height Specialized Portal Cards -->
		<div class="kh-mg-portal-grid">

			<!-- Portal 1: Education Consultancy -->
			<article class="kh-mg-card kh-mg-card-edu group">
				<div class="kh-mg-card-top kh-mg-card-top-edu">
					<div class="kh-mg-card-bar kh-mg-card-bar-edu"></div>
					<div class="kh-mg-card-body">
						<div class="kh-mg-card-top-row">
							<div class="kh-mg-logo-tile">
								<img src="<?php echo esc_url( $edu_logo ); ?>" alt="Education Logo" class="max-w-full max-h-full object-contain">
							</div>
							<span class="kh-mg-badge kh-mg-badge-edu">
								<?php echo esc_html( $edu_badge ); ?>
							</span>
						</div>

						<div class="kh-mg-card-heading-group">
							<h2 class="kh-mg-card-title"><?php echo esc_html( $edu_title ); ?></h2>
							<p class="kh-mg-card-sub" style="color:#5F849A;"><?php echo esc_html( $edu_subtitle ); ?></p>
						</div>

						<p class="kh-mg-card-desc">
							<?php echo esc_html( $edu_description ); ?>
						</p>

						<div class="kh-mg-card-highlight kh-mg-highlight-edu">
							<i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
							<span>JLPT N5/N4 &middot; Top Japan Univs &middot; COE Visa</span>
						</div>
					</div>
				</div>

				<div class="kh-mg-card-footer">
					<a href="<?php echo esc_url( $edu_btn_url ); ?>" class="kh-mg-cta-btn kh-mg-btn-edu">
						<span><?php echo esc_html( $edu_btn_text ); ?></span>
						<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
					</a>
				</div>
			</article>

			<!-- Portal 2: Educational Tours -->
			<article class="kh-mg-card kh-mg-card-travel group">
				<div class="kh-mg-card-top kh-mg-card-top-travel">
					<div class="kh-mg-card-bar kh-mg-card-bar-travel"></div>
					<div class="kh-mg-card-body">
						<div class="kh-mg-card-top-row">
							<div class="kh-mg-logo-tile">
								<img src="<?php echo esc_url( $travel_logo ); ?>" alt="Educational Tours Logo" class="max-w-full max-h-full object-contain">
							</div>
							<span class="kh-mg-badge kh-mg-badge-travel">
								<?php echo esc_html( $travel_badge ); ?>
							</span>
						</div>

						<div class="kh-mg-card-heading-group">
							<h2 class="kh-mg-card-title"><?php echo esc_html( $travel_title ); ?></h2>
							<p class="kh-mg-card-sub" style="color:#0B2545;"><?php echo esc_html( $travel_subtitle ); ?></p>
						</div>

						<p class="kh-mg-card-desc">
							<?php echo esc_html( $travel_description ); ?>
						</p>

						<div class="kh-mg-card-highlight kh-mg-highlight-travel">
							<i class="fa-solid fa-plane-departure" aria-hidden="true"></i>
							<span>Grades 8&ndash;12 &middot; 24/7 Japan Coordinators</span>
						</div>
					</div>
				</div>

				<div class="kh-mg-card-footer">
					<a href="<?php echo esc_url( $travel_btn_url ); ?>" class="kh-mg-cta-btn kh-mg-btn-travel">
						<span><?php echo esc_html( $travel_btn_text ); ?></span>
						<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
					</a>
				</div>
			</article>

			<!-- Portal 3: SSW Talent Preparation & Partnerships (External Redirect) -->
			<article class="kh-mg-card kh-mg-card-ssw group">
				<div class="kh-mg-card-top kh-mg-card-top-ssw">
					<div class="kh-mg-card-bar kh-mg-card-bar-ssw"></div>
					<div class="kh-mg-card-body">
						<div class="kh-mg-card-top-row">
							<div class="kh-mg-logo-tile">
								<img src="<?php echo esc_url( $ssw_logo ); ?>" alt="Khakehashi SSW Logo" class="max-w-full max-h-full object-contain">
							</div>
							<span class="kh-mg-badge kh-mg-badge-ssw">
								<?php echo esc_html( $ssw_badge ); ?>
							</span>
						</div>

						<div class="kh-mg-card-heading-group">
							<h2 class="kh-mg-card-title"><?php echo esc_html( $ssw_title ); ?></h2>
							<p class="kh-mg-card-sub" style="color:#0F766E;"><?php echo esc_html( $ssw_subtitle ); ?></p>
						</div>

						<p class="kh-mg-card-desc">
							<?php echo esc_html( $ssw_description ); ?>
						</p>

						<div class="kh-mg-card-highlight kh-mg-highlight-ssw">
							<i class="fa-solid fa-handshake" aria-hidden="true"></i>
							<span>Language &middot; Skills Test &middot; Sylvia Manpower</span>
						</div>
					</div>
				</div>

				<div class="kh-mg-card-footer">
					<a href="<?php echo esc_url( $ssw_btn_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-mg-cta-btn kh-mg-btn-ssw">
						<span><?php echo esc_html( $ssw_btn_text ); ?></span>
						<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
					</a>
				</div>
			</article>

		</div>

		<!-- Slim Corporate Group Trust Strip -->
		<div class="kh-mg-trust-bar">
			<div class="kh-mg-trust-item">
				<div class="kh-mg-trust-icon kh-mg-trust-icon-edu">
					<i class="fa-solid fa-bridge" aria-hidden="true"></i>
				</div>
				<div>
					<p class="kh-mg-trust-title">Nepal &times; Japan Bridge</p>
					<p class="kh-mg-trust-desc">Dedicated teams across Kathmandu and Japan.</p>
				</div>
			</div>

			<div class="kh-mg-trust-item">
				<div class="kh-mg-trust-icon kh-mg-trust-icon-travel">
					<i class="fa-solid fa-layer-group" aria-hidden="true"></i>
				</div>
				<div>
					<p class="kh-mg-trust-title">3 Specialized Divisions</p>
					<p class="kh-mg-trust-desc">Education, School Tours, and SSW Preparation.</p>
				</div>
			</div>

			<div class="kh-mg-trust-item">
				<div class="kh-mg-trust-icon kh-mg-trust-icon-ssw">
					<i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
				</div>
				<div>
					<p class="kh-mg-trust-title">Transparent &amp; People-First</p>
					<p class="kh-mg-trust-desc">Structured guidance from Bagbazar HQ to Japan.</p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_template_part( 'template-parts/maingate-footer' ); ?>
