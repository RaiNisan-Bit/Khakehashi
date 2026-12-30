<?php
/**
 * Custom Footer Template for Khakehashi Educational Tours.
 *
 * Renders floating social actions, back-to-top button, 4-column footer,
 * seasonal ambient animation, and homepage hero slider controls.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

$contact = function_exists( 'kh_get_site_contact' ) ? kh_get_site_contact() : array(
	'footer_tagline'  => 'Educational tours to Japan — helping schools, parents and students learn beyond the classroom.',
	'office_address'  => 'Bagbazar Purple House, Kathmandu',
	'office_phone'    => '+977 9747533190',
	'whatsapp_number' => '9779747533190',
	'office_email'    => 'info@khakehashi.com',
	'instagram_url'   => 'https://www.instagram.com/khakehashitt1?igsh=ZDlpanJ6cXY4b3h5',
	'tiktok_url'      => 'https://www.tiktok.com/@khakehashi.travel?_r=1&_t=ZS-96vYdGdOR53',
	'facebook_url'    => 'https://www.facebook.com/share/1GiN2BxATH/',
	'footer_map_url'  => 'https://maps.google.com/maps?q=27.705773376183473,85.31969497526559&z=15&output=embed',
);

$wa_digits = preg_replace( '/[^0-9]/', '', (string) $contact['whatsapp_number'] );
$tel_href  = preg_replace( '/[^0-9+]/', '', (string) $contact['office_phone'] );

$kh_trust_cfg       = function_exists( 'kh_get_trust_settings' ) ? kh_get_trust_settings() : array();
$kh_show_visits     = ! isset( $kh_trust_cfg['show_visitor_counter'] ) || '1' === (string) $kh_trust_cfg['show_visitor_counter'];
$kh_total_visits    = function_exists( 'kh_get_total_visits' ) ? kh_get_total_visits() : 20000;
$kh_visits_label    = number_format_i18n( $kh_total_visits );
?>

<!-- Floating Social, Live Visitor Counter & Back to Top -->
<style>
  @media (min-width: 640px) {
    #khTravelSocialList { display: flex !important; }
    #khTravelSocialToggle { display: none !important; }
  }
</style>
<div class="kh-floating-social fixed bottom-5 right-3 sm:bottom-6 sm:right-6 flex flex-col items-end gap-3 sm:gap-4 z-[10002]">
    <div class="flex flex-col items-end gap-3">
        <?php if ( $kh_show_visits ) : ?>
        <!-- Live Website Visitor Counter -->
        <div id="khVisitCounterWrap"
             class="relative group flex items-center justify-end"
             aria-label="<?php echo esc_attr( $kh_visits_label . ' website visits' ); ?>">
            <span class="absolute right-full mr-2.5 bg-navy text-white text-[10px] px-2.5 py-1 rounded opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap pointer-events-none shadow-xl uppercase tracking-wider font-bold border border-white/10">
                Total Website Visits
            </span>
            <div class="inline-flex items-center gap-2 bg-navy/95 backdrop-blur-md text-white px-3 py-1.5 rounded-full shadow-lg border border-white/15 cursor-default select-none">
                <span class="relative flex h-2 w-2 shrink-0" aria-hidden="true">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                </span>
                <i class="fa-regular fa-eye text-[11px] text-brand-light" aria-hidden="true"></i>
                <span id="khLiveVisitNum" class="font-dm text-[12px] font-bold tracking-tight leading-none" style="font-variant-numeric: tabular-nums;"><?php echo esc_html( $kh_visits_label ); ?></span>
            </div>
        </div>
        <script>
        (function() {
            var numEl = document.getElementById('khLiveVisitNum');
            var wrapEl = document.getElementById('khVisitCounterWrap');
            if (!numEl) return;
            try {
                if (sessionStorage.getItem('kh_visit_counted') === '1') return;
                sessionStorage.setItem('kh_visit_counted', '1');
            } catch (e) {}

            var fd = new FormData();
            fd.append('action', 'kh_record_visit');
            fd.append('nonce', <?php echo wp_json_encode( wp_create_nonce( 'kh_record_visit_nonce' ) ); ?>);

            fetch(<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res && res.success && res.data && res.data.formatted) {
                    numEl.textContent = res.data.formatted;
                    if (wrapEl) {
                        wrapEl.setAttribute('aria-label', res.data.formatted + ' website visits');
                    }
                }
            })
            .catch(function() {});
        })();
        </script>
        <?php endif; ?>
        <div id="khTravelSocialList" class="hidden sm:flex flex-col items-end gap-3">
        <?php if ( ! empty( $wa_digits ) ) : ?>
        <!-- WhatsApp Business -->
        <div class="relative group flex items-center justify-end">
            <span class="absolute right-14 bg-navy text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap pointer-events-none shadow-xl uppercase tracking-wider font-bold border border-white/10">WhatsApp Business</span>
            <a href="<?php echo esc_url( 'https://wa.me/' . $wa_digits ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp" class="w-12 h-12 bg-[#15803d] text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 hover:rotate-12 transition duration-300">
                <i class="fa-brands fa-whatsapp text-2xl" aria-hidden="true"></i>
            </a>
        </div>
        <?php endif; ?>
        <?php if ( ! empty( $contact['instagram_url'] ) ) : ?>
        <!-- Instagram -->
        <div class="relative group flex items-center justify-end">
            <span class="absolute right-14 bg-navy text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap pointer-events-none shadow-xl uppercase tracking-wider font-bold border border-white/10">Instagram</span>
            <a href="<?php echo esc_url( $contact['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Follow on Instagram" class="w-12 h-12 bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 hover:-rotate-12 transition duration-300">
                <i class="fa-brands fa-instagram text-2xl" aria-hidden="true"></i>
            </a>
        </div>
        <?php endif; ?>
        <?php if ( ! empty( $contact['tiktok_url'] ) ) : ?>
        <!-- TikTok -->
        <div class="relative group flex items-center justify-end">
            <span class="absolute right-14 bg-navy text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-all duration-300 whitespace-nowrap pointer-events-none shadow-xl uppercase tracking-wider font-bold border border-white/10">TikTok</span>
            <a href="<?php echo esc_url( $contact['tiktok_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Follow on TikTok" class="w-12 h-12 bg-black text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
                <i class="fa-brands fa-tiktok text-xl" aria-hidden="true"></i>
            </a>
        </div>
        <?php endif; ?>
        <?php if ( ! empty( $contact['facebook_url'] ) ) : ?>
        <!-- Facebook -->
        <div class="relative group flex items-center justify-end">
            <span class="absolute right-14 bg-blue-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none shadow-lg uppercase tracking-wider font-bold">Join Facebook</span>
            <a href="<?php echo esc_url( $contact['facebook_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Follow on Facebook" class="w-12 h-12 bg-blue-800 text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
                <i class="fa-brands fa-facebook-f text-xl" aria-hidden="true"></i>
            </a>
        </div>
        <?php endif; ?>
        </div>

        <?php
        $kh_travel_social_count = ( ! empty( $wa_digits ) ? 1 : 0 )
            + ( ! empty( $contact['instagram_url'] ) ? 1 : 0 )
            + ( ! empty( $contact['tiktok_url'] ) ? 1 : 0 )
            + ( ! empty( $contact['facebook_url'] ) ? 1 : 0 );
        if ( $kh_travel_social_count > 0 ) :
        ?>
        <!-- Mobile Eye-Catching Collapsible Social Hub -->
        <button id="khTravelSocialToggle"
                type="button"
                aria-expanded="false"
                aria-controls="khTravelSocialList"
                aria-label="Connect on WhatsApp & Social Media"
                class="sm:hidden relative inline-flex items-center gap-2 bg-gradient-to-r from-[#15803d] to-navy text-white pl-3 pr-3.5 py-2.5 rounded-full shadow-[0_8px_24px_rgba(26,45,79,0.42)] border border-white/25 text-xs font-bold tracking-wide active:scale-95 transition-all">
            <span class="relative flex h-2.5 w-2.5 shrink-0" aria-hidden="true">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-300"></span>
            </span>
            <i id="khTravelSocialIcon" class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
            <span id="khTravelSocialLabel">Connect</span>
            <span id="khTravelSocialBadge" class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20 text-[10px] font-extrabold leading-none"><?php echo (int) $kh_travel_social_count; ?></span>
        </button>
        <script>
        (function(){
            var btn = document.getElementById('khTravelSocialToggle');
            var list = document.getElementById('khTravelSocialList');
            var icon = document.getElementById('khTravelSocialIcon');
            var lbl = document.getElementById('khTravelSocialLabel');
            var badge = document.getElementById('khTravelSocialBadge');
            if (!btn || !list) return;
            function setOpen(open) {
                list.classList.toggle('hidden', !open);
                list.classList.toggle('flex', open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (icon) icon.className = open ? 'fa-solid fa-xmark text-sm' : 'fa-brands fa-whatsapp text-base';
                if (lbl) lbl.textContent = open ? 'Close' : 'Connect';
                if (badge) badge.classList.toggle('hidden', open);
            }
            btn.addEventListener('click', function(e){
                e.stopPropagation();
                setOpen(list.classList.contains('hidden'));
            });
            document.addEventListener('click', function(e){
                if (!list.classList.contains('hidden') && !list.contains(e.target) && !btn.contains(e.target)) {
                    setOpen(false);
                }
            });
        })();
        </script>
        <?php endif; ?>
    </div>

    <!-- Scroll to Top -->
    <button id="backToTop"
            type="button"
            aria-label="Back to top"
            onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
            class="hidden w-12 h-12 bg-brand text-white rounded-xl shadow-2xl items-center justify-center hover:bg-navy transition-all duration-300 hover:-translate-y-2 border-2 border-white/20">
        <i class="fa-solid fa-chevron-up text-xl" aria-hidden="true"></i>
    </button>
</div>

<footer class="bg-[#0a0f1a] text-gray-300 pt-20 pb-10 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-brand to-transparent opacity-30"></div>

    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 relative z-10">
        <!-- Column 1: About -->
        <div class="space-y-6">
            <div class="flex items-center space-x-3">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/white_1@2x.png' ); ?>" alt="Khakehashi Educational Tours" loading="lazy" width="160" height="40" class="w-14 h-14 object-contain brightness-110">
                <h2 class="text-xl font-bold text-white leading-tight">Khakehashi <span class="text-brand-light block text-xs uppercase tracking-[3px]">Educational Tours</span></h2>
            </div>
            <p class="text-sm leading-relaxed text-gray-300"><?php echo esc_html( $contact['footer_tagline'] ); ?></p>
        </div>

        <!-- Column 2: Links -->
        <div>
            <h3 class="text-white font-bold mb-6 text-sm uppercase tracking-widest border-l-4 border-brand-light pl-3">Quick Links</h3>
            <ul class="space-y-3 text-sm">
                <li><a href="<?php echo esc_url( home_url('/travelsandtours/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Home</a></li>
                <li><a href="<?php echo esc_url( home_url('/travel-about/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> About Us</a></li>
                <li><a href="<?php echo esc_url( home_url('/programmes/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Programmes</a></li>
                <li><a href="<?php echo esc_url( home_url('/destinations/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Destinations</a></li>
                <li><a href="<?php echo esc_url( home_url('/plan-your-tour/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Plan Your Tour</a></li>
                <li><a href="<?php echo esc_url( home_url('/safety-info/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Safety &amp; Info</a></li>
                <li><a href="<?php echo esc_url( home_url('/resources/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Resources</a></li>
                <li><a href="<?php echo esc_url( home_url('/travel-contact/') ); ?>" class="text-gray-300 hover:text-brand-light flex items-center transition-all duration-300"><span class="mr-2 text-brand-light" aria-hidden="true">/</span> Contact Us</a></li>
            </ul>
        </div>

        <!-- Column 3: Contact -->
        <div>
            <h3 class="text-white font-bold mb-6 text-sm uppercase tracking-widest border-l-4 border-brand-light pl-3">Get In Touch</h3>
            <ul class="space-y-4 text-sm">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-location-dot text-brand-light w-4 text-center pt-1 shrink-0" aria-hidden="true"></i>
                    <span><?php echo esc_html( $contact['office_address'] ); ?></span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fa-solid fa-phone text-brand-light w-4 text-center shrink-0" aria-hidden="true"></i>
                    <a href="tel:<?php echo esc_attr( $tel_href ); ?>" class="text-gray-300 hover:text-brand-light transition-colors"><?php echo esc_html( $contact['office_phone'] ); ?></a>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fa-solid fa-envelope text-brand-light w-4 text-center shrink-0" aria-hidden="true"></i>
                    <a href="mailto:<?php echo esc_attr( $contact['office_email'] ); ?>" class="text-gray-300 hover:text-brand-light transition-colors"><?php echo esc_html( $contact['office_email'] ); ?></a>
                </li>
            </ul>
        </div>

        <!-- Column 4: Map -->
        <div>
            <h3 class="text-white font-bold mb-6 text-sm uppercase tracking-widest border-l-4 border-brand-light pl-3">Our Location</h3>
            <div class="rounded-xl overflow-hidden h-36 min-h-[144px] bg-slate-800 border border-white/10 relative">
                <iframe src="<?php echo esc_url( $contact['footer_map_url'] ); ?>" title="Khakehashi Office Location Map" class="w-full h-full border-0 block" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="max-w-7xl mx-auto px-6 border-t border-white/5 mt-12 pt-8 text-center">
        <p class="text-xs text-gray-400 italic">© <?php echo esc_html( date( 'Y' ) ); ?> Khakehashi Educational Tours. All rights reserved.</p>
    </div>
</footer>

<!-- Shared Seasonal Animation Canvas -->
<?php get_template_part( 'template-parts/season-canvas' ); ?>

<!-- Back To Top Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const backToTopBtn = document.getElementById('backToTop');
    if (!backToTopBtn) return;
    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) { backToTopBtn.classList.remove('hidden'); backToTopBtn.classList.add('flex'); }
        else { backToTopBtn.classList.add('hidden'); backToTopBtn.classList.remove('flex'); }
    }, { passive: true });
});
</script>

<!-- Homepage Hero Slider & Scroll Reveal -->
<script>
let currentHeroSlide = 0;
let heroSlideInterval;
const khPrefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function changeHeroSlide(nextIndex) {
    const slides = document.querySelectorAll('.hero-slide-item');
    const dots = document.querySelectorAll('.hero-dot-btn');
    
    if (!slides.length || !slides[nextIndex]) return;

    // 1. Hide all slides and reset indicator dots.
    slides.forEach(slide => {
        slide.classList.remove('block');
        slide.classList.add('hidden');
    });
    if (dots.length) {
        dots.forEach(dot => {
            if (!dot.hasAttribute('type')) dot.setAttribute('type', 'button');
            dot.classList.remove('bg-brand', 'w-6');
            dot.classList.add('bg-navy/20', 'w-2.5');
            dot.setAttribute('aria-pressed', 'false');
        });
    }

    // 2. Show the newly selected slide and highlight its indicator dot.
    currentHeroSlide = nextIndex;
    slides[currentHeroSlide].classList.remove('hidden');
    slides[currentHeroSlide].classList.add('block');
    
    if (dots[currentHeroSlide]) {
        dots[currentHeroSlide].classList.remove('bg-navy/20', 'bg-gray-300', 'w-2.5');
        dots[currentHeroSlide].classList.add('bg-brand', 'w-6');
        dots[currentHeroSlide].setAttribute('aria-pressed', 'true');
    }

    // 3. Reset autoplay timer on manual slide switch.
    resetHeroAutoplay();
}

function startHeroAutoplay() {
    const dots = document.querySelectorAll('.hero-dot-btn');
    dots.forEach((dot, idx) => {
        if (!dot.hasAttribute('type')) dot.setAttribute('type', 'button');
        dot.setAttribute('aria-pressed', idx === currentHeroSlide ? 'true' : 'false');
    });

    if (khPrefersReducedMotion) return;

    const slides = document.querySelectorAll('.hero-slide-item');
    if (slides.length <= 1) return;

    heroSlideInterval = setInterval(() => {
        let next = (currentHeroSlide + 1) % slides.length;
        changeHeroSlide(next);
    }, 5000); // Advance slide every 5 seconds.
}

function resetHeroAutoplay() {
    clearInterval(heroSlideInterval);
    startHeroAutoplay();
}

// Initialize autoplay once window resources finish loading.
window.addEventListener('load', startHeroAutoplay);

// Fade-up reveal (homepage sections)
(function(){
  var els = document.querySelectorAll('.fade-up');
  if (!els.length) return;
  if (!('IntersectionObserver' in window)) { els.forEach(function(e){ e.classList.add('visible'); }); return; }
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(en){ if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); } });
  }, { threshold: 0.12 });
  els.forEach(function(e){ io.observe(e); });
})();
</script>
<?php wp_footer(); ?>
</body>
</html>