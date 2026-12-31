<?php
/**
 * Shared Main Gate Corporate Footer & Floating Division Dock.
 *
 * @package khakehashi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mg_ft      = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings() : array();
$mg_ft_name = ! empty( $mg_ft['portal_name'] ) ? $mg_ft['portal_name'] : 'Khakehashi Group';
$mg_ft_logo = ! empty( $mg_ft['portal_logo'] ) ? $mg_ft['portal_logo'] : ( get_template_directory_uri() . '/assets/Group.png' );
$edu_url    = ! empty( $mg_ft['edu_btn_url'] ) ? $mg_ft['edu_btn_url'] : home_url( '/education/' );
$travel_url = ! empty( $mg_ft['travel_btn_url'] ) ? $mg_ft['travel_btn_url'] : home_url( '/travelsandtours/' );
$ssw_url    = ! empty( $mg_ft['ssw_btn_url'] ) ? $mg_ft['ssw_btn_url'] : 'https://ssw.khakehashi.com/';
?>
<footer class="kh-mg-footer">
	<div class="kh-mg-ribbon"></div>
	<div class="kh-mg-footer-inner">
		<div>
			<div class="kh-mg-footer-brand">
				<span class="kh-mg-footer-logo-wrap">
					<img src="<?php echo esc_url( $mg_ft_logo ); ?>" alt="<?php echo esc_attr( $mg_ft_name ); ?>" class="kh-mg-footer-logo">
				</span>
				<span class="kh-mg-footer-name"><?php echo esc_html( $mg_ft_name ); ?></span>
			</div>
			<p class="kh-mg-footer-tagline">
				Connecting Nepal and Japan through trusted education consultancy, structured educational tours, and SSW talent preparation.
			</p>
		</div>

		<div>
			<h3 class="kh-mg-footer-heading">Our Divisions</h3>
			<ul class="kh-mg-footer-list">
				<li><a href="<?php echo esc_url( $edu_url ); ?>" class="kh-mg-footer-link kh-mg-footer-link-edu"><span>Khakehashi Education</span> <span class="kh-mg-footer-arrow" aria-hidden="true">&rarr;</span></a></li>
				<li><a href="<?php echo esc_url( $travel_url ); ?>" class="kh-mg-footer-link kh-mg-footer-link-travel"><span>Khakehashi Educational Tours</span> <span class="kh-mg-footer-arrow" aria-hidden="true">&rarr;</span></a></li>
				<li><a href="<?php echo esc_url( $ssw_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-link kh-mg-footer-link-ssw"><span>Khakehashi SSW</span> <span class="kh-mg-footer-arrow" aria-hidden="true">&#8599;</span></a></li>
			</ul>
		</div>

		<div>
			<h3 class="kh-mg-footer-heading">Group Pages &amp; Office</h3>
			<ul class="kh-mg-footer-list">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="kh-mg-footer-link"><span>Home</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/group-about/' ) ); ?>" class="kh-mg-footer-link"><span>About Khakehashi Group</span></a></li>
				<li><a href="<?php echo esc_url( home_url( '/group-contact/' ) ); ?>" class="kh-mg-footer-link"><span>Contact &amp; Kathmandu HQ</span></a></li>
				<li class="kh-mg-footer-address">Bagbazar Purple House 2nd Floor, Kathmandu &middot; +977 976-8582326</li>
			</ul>
		</div>
	</div>

	<!-- Grouped Division Social Links -->
	<div class="kh-mg-footer-socials-grid">
		<div class="kh-mg-footer-social-group">
			<h3 class="kh-mg-footer-social-title">
				<span class="kh-mg-bridge-dot kh-mg-dot-np" aria-hidden="true"></span>
				<span>Education Socials</span>
			</h3>
			<div class="kh-mg-footer-social-row">
				<a href="https://www.instagram.com/khakehashi_nepal/" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-instagram" style="color:#fb923c;" aria-hidden="true"></i>
					<span>Instagram</span>
				</a>
				<a href="https://www.tiktok.com/@khakehashi.japane?_r=1&_t=ZS-9360noQhHtg" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-tiktok" style="color:#fb923c;" aria-hidden="true"></i>
					<span>TikTok</span>
				</a>
				<a href="https://www.facebook.com/profile.php?id=61583592046271" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-facebook-f" style="color:#fb923c;" aria-hidden="true"></i>
					<span>Facebook</span>
				</a>
			</div>
		</div>

		<div class="kh-mg-footer-social-group">
			<h3 class="kh-mg-footer-social-title">
				<span class="kh-mg-bridge-dot" style="background:#2A6DB5;box-shadow:0 0 0 3px rgba(42,109,181,0.22);" aria-hidden="true"></span>
				<span>Educational Tours Socials</span>
			</h3>
			<div class="kh-mg-footer-social-row">
				<a href="https://www.instagram.com/khakehashitt1?igsh=ZDlpanJ6cXY4b3h5" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-instagram" style="color:#60a5fa;" aria-hidden="true"></i>
					<span>Instagram</span>
				</a>
				<a href="https://www.tiktok.com/@khakehashi.travel?_r=1&_t=ZS-96vYdGdOR53" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-tiktok" style="color:#60a5fa;" aria-hidden="true"></i>
					<span>TikTok</span>
				</a>
				<a href="https://www.facebook.com/share/1GiN2BxATH/" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-facebook-f" style="color:#60a5fa;" aria-hidden="true"></i>
					<span>Facebook</span>
				</a>
			</div>
		</div>

		<div class="kh-mg-footer-social-group">
			<h3 class="kh-mg-footer-social-title">
				<span class="kh-mg-bridge-dot kh-mg-dot-jp" aria-hidden="true"></span>
				<span>SSW Channels</span>
			</h3>
			<div class="kh-mg-footer-social-row">
				<a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-whatsapp" style="color:#2dd4bf;" aria-hidden="true"></i>
					<span>+977 976-8582326</span>
				</a>
				<a href="https://wa.me/9779716508213" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-brands fa-whatsapp" style="color:#2dd4bf;" aria-hidden="true"></i>
					<span>+977 971-6508213</span>
				</a>
				<a href="<?php echo esc_url( $ssw_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-mg-footer-social-pill">
					<i class="fa-solid fa-arrow-up-right-from-square" style="color:#2dd4bf;" aria-hidden="true"></i>
					<span>SSW Portal</span>
				</a>
			</div>
		</div>
	</div>

	<div class="kh-mg-footer-bottom">
		<div class="kh-mg-footer-bottom-inner">
			<p class="kh-mg-footer-copy">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $mg_ft_name ); ?>. All rights reserved.
			</p>
		</div>
	</div>
</footer>

<!-- Bottom-Right Floating Dock: 3 Division WhatsApp Desks + Scroll Back-to-Top -->
<div class="kh-mg-dock" id="khMgDock">
	<div class="kh-mg-dock-list" id="khMgDockList">
		<div class="kh-mg-dock-item">
			<span class="kh-mg-dock-label">Education WhatsApp</span>
			<a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="kh-mg-dock-btn kh-mg-dock-wa-edu" aria-label="Education WhatsApp">
				<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
			</a>
		</div>
		<div class="kh-mg-dock-item">
			<span class="kh-mg-dock-label">Tours WhatsApp</span>
			<a href="https://wa.me/9779747533190" target="_blank" rel="noopener noreferrer" class="kh-mg-dock-btn kh-mg-dock-wa-tours" aria-label="Tours WhatsApp">
				<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
			</a>
		</div>
		<div class="kh-mg-dock-item">
			<span class="kh-mg-dock-label">SSW WhatsApp</span>
			<a href="https://wa.me/9779716508213" target="_blank" rel="noopener noreferrer" class="kh-mg-dock-btn kh-mg-dock-wa-ssw" aria-label="SSW WhatsApp">
				<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
			</a>
		</div>
	</div>

	<button type="button" id="khMgDockToggle" class="kh-mg-dock-toggle" aria-expanded="false" aria-controls="khMgDockList" aria-label="Connect on WhatsApp">
		<i id="khMgDockToggleIcon" class="fa-brands fa-whatsapp" aria-hidden="true"></i>
		<span id="khMgDockToggleLabel">Connect</span>
	</button>

	<button type="button" id="khMgBackToTop" class="kh-mg-back-top is-hidden" aria-label="Back to top" title="Back to top">
		<i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
	</button>
</div>

<script>
(function(){
	var dockList = document.getElementById('khMgDockList');
	var dockToggle = document.getElementById('khMgDockToggle');
	var dockIcon = document.getElementById('khMgDockToggleIcon');
	var dockLabel = document.getElementById('khMgDockToggleLabel');
	if (dockList && dockToggle) {
		var setDockOpen = function(open) {
			dockList.classList.toggle('is-open', open);
			dockToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (dockIcon) {
				dockIcon.className = open ? 'fa-solid fa-xmark' : 'fa-brands fa-whatsapp';
			}
			if (dockLabel) {
				dockLabel.textContent = open ? 'Close' : 'Connect';
			}
		};
		dockToggle.addEventListener('click', function(e){
			e.stopPropagation();
			setDockOpen(!dockList.classList.contains('is-open'));
		});
		document.addEventListener('click', function(e){
			if (dockList.classList.contains('is-open') && !dockList.contains(e.target) && !dockToggle.contains(e.target)) {
				setDockOpen(false);
			}
		});
		document.addEventListener('keydown', function(e){
			if (e.key === 'Escape' && dockList.classList.contains('is-open')) {
				setDockOpen(false);
				dockToggle.focus();
			}
		});
		window.addEventListener('resize', function(){
			if (window.innerWidth >= 640 && dockList.classList.contains('is-open')) {
				setDockOpen(false);
			}
		});
	}

	var btt = document.getElementById('khMgBackToTop');
	if (!btt) return;
	var syncBtt = function() {
		btt.classList.toggle('is-hidden', window.scrollY <= 260);
	};
	syncBtt();
	window.addEventListener('scroll', syncBtt, { passive: true });
	btt.addEventListener('click', function(){
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
	});
})();
</script>

<?php
get_template_part( 'template-parts/season-canvas' );
wp_footer();
?>
</body>
</html>
