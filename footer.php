<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package khakehashi
 */

?>

</main><!-- #primary -->
</div><!-- #page -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  #khEduSocialWrap { position: fixed; right: 16px; bottom: 16px; z-index: 9995; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
  @media (min-width: 640px) {
    #khEduSocialWrap { right: 24px; bottom: 24px; gap: 12px; }
    #khEduSocialList { display: flex !important; }
    #khEduSocialToggle { display: none !important; }
  }
</style>
<div id="khEduSocialWrap">
<!-- social media icons -->
  <div id="khEduSocialList" class="hidden sm:flex flex-col items-end gap-3">
    <div class="relative group flex items-center justify-end">
      <span class="absolute right-14 bg-green-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none shadow-lg uppercase tracking-wider font-bold">Message WhatsApp Business</span>
      <a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Business" class="w-12 h-12 bg-green-500 text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
        <i class="fa-brands fa-whatsapp text-2xl"></i>
      </a>
    </div>
    <div class="relative group flex items-center justify-end">
      <span class="absolute right-14 bg-green-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none shadow-lg uppercase tracking-wider font-bold">Message WhatsApp</span>
      <a href="https://wa.me/9779808628698" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-12 h-12 bg-green-900 text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
        <i class="fa-brands fa-whatsapp text-2xl"></i>
      </a>
    </div>
    <div class="relative group flex items-center justify-end">
      <span class="absolute right-14 bg-pink-800 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none shadow-lg uppercase tracking-wider font-bold">Follow Instagram</span>
      <a href="https://www.instagram.com/khakehashi_nepal/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-12 h-12 bg-pink-700 text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
        <i class="fa-brands fa-instagram text-2xl"></i>
      </a>
    </div>

    <div class="relative group flex items-center justify-end">
      <span class="absolute right-14 bg-gray-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none shadow-lg uppercase tracking-wider font-bold">Watch TikTok</span>
      <a href="https://www.tiktok.com/@khakehashi.japane?_r=1&_t=ZS-9360noQhHtg" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="w-12 h-12 bg-black text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
        <i class="fa-brands fa-tiktok text-xl"></i>
      </a>
    </div>

    <div class="relative group flex items-center justify-end">
      <span class="absolute right-14 bg-blue-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none shadow-lg uppercase tracking-wider font-bold">Join Facebook</span>
      <a href="https://www.facebook.com/profile.php?id=61583592046271" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-12 h-12 bg-blue-800 text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition duration-300">
        <i class="fa-brands fa-facebook-f text-xl"></i>
      </a>
    </div>

  </div>

  <!-- Mobile Eye-Catching Collapsible Social Hub -->
  <button id="khEduSocialToggle"
          type="button"
          aria-expanded="false"
          aria-controls="khEduSocialList"
          aria-label="Connect on WhatsApp & Social Media"
          class="sm:hidden relative inline-flex items-center gap-2 bg-gradient-to-r from-[#15803d] to-[#0f766e] text-white pl-3 pr-3.5 py-2.5 rounded-full shadow-[0_8px_24px_rgba(21,128,61,0.45)] border border-white/30 text-xs font-bold tracking-wide active:scale-95 transition-all">
    <span class="relative flex h-2.5 w-2.5 shrink-0" aria-hidden="true">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-200"></span>
    </span>
    <i id="khEduSocialIcon" class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
    <span id="khEduSocialLabel">Connect</span>
    <span id="khEduSocialBadge" class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/20 text-[10px] font-extrabold leading-none">5</span>
  </button>

  <button id="backToTop"
          type="button"
          aria-label="Back to top"
          onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
          class="hidden w-12 h-12 bg-brandblue text-white rounded-full shadow-lg items-center justify-center hover:bg-[#d96910] transition-all duration-300 hover:-translate-y-1">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
    </svg>
  </button>

</div>
<script>
(function(){
  var btn = document.getElementById('khEduSocialToggle');
  var list = document.getElementById('khEduSocialList');
  var icon = document.getElementById('khEduSocialIcon');
  var lbl = document.getElementById('khEduSocialLabel');
  var badge = document.getElementById('khEduSocialBadge');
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

<footer class="bg-gray-900 text-gray-300 py-10">
  <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">

    <div>
      <div class="flex items-center space-x-2 mb-3">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/1x/no-bg-logo.png" 
             alt="Khakehashi Logo" class="w-12 h-12 object-contain">
        <span class="text-lg font-semibold text-white">
          Khakehashi Japanese Education Consultancy
        </span>
      </div>
      <p class="text-sm text-gray-400 leading-relaxed">
         A Perfect Bridge to Connect with Japan and its culture.
      </p>

      <div class="flex space-x-4 mt-4">
        <a href="https://www.facebook.com/profile.php?id=61583592046271" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="hover:text-orange-400 transition">
          <i class="fa-brands fa-facebook-f text-base"></i>
        </a>
        <a href="https://www.instagram.com/khakehashi_nepal/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="hover:text-orange-400 transition">
          <i class="fa-brands fa-instagram text-base"></i>
        </a>
        <a href="https://www.tiktok.com/@khakehashi.japane?_r=1&_t=ZS-9360noQhHtg" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="hover:text-orange-400 transition">
          <i class="fa-brands fa-tiktok text-base"></i>
        </a>
      </div>
    </div>

    <div>
      <h3 class="text-white font-semibold mb-3 text-sm uppercase tracking-wide">Quick Links</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="<?php echo esc_url( home_url( '/education/' ) ); ?>" class="hover:text-orange-400 transition">Home</a></li>
        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="hover:text-orange-400 transition">About</a></li>
        <li><a href="<?php echo esc_url( home_url( '/language-schools-in-japan/' ) ); ?>" class="hover:text-orange-400 transition">Language Schools in Japan</a></li>
        <li><a href="<?php echo esc_url( home_url( '/universities-in-japan/' ) ); ?>" class="hover:text-orange-400 transition">Universities in Japan</a></li>
        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="hover:text-orange-400 transition">Contact</a></li>
      </ul>
    </div>

    <div>
      <h3 class="text-white font-semibold mb-3 text-sm uppercase tracking-wide">Contact</h3>
      <ul class="space-y-2 text-sm text-gray-400">
        <li class="flex items-center space-x-3">
          <i class="fa-solid fa-location-dot text-orange-400"></i>
          <span>Bagbazar Purple House 2nd Floor</span>
        </li>
        <li class="flex items-center space-x-3">
          <i class="fa-solid fa-phone text-orange-400"></i>
          <span>+9779768582326</span>
        </li>
        <li class="flex items-center space-x-3">
          <i class="fa-solid fa-envelope text-orange-400"></i>
          <span>info@khakehashi.com</span>
        </li>
      </ul>
    </div>

  </div>

  <div class="border-t border-gray-700 mt-10 pt-4 text-center text-xs text-gray-500 flex flex-col sm:flex-row items-center justify-center gap-3">
    <span>© <?php echo esc_html( date( 'Y' ) ); ?> Khakehashi Japanese Education Consultancy. All rights reserved.</span>
    <?php
    if ( function_exists( 'kh_get_edu_trust_settings' ) ) :
        $edu_ft = kh_get_edu_trust_settings();
        if ( '1' === $edu_ft['show_visitor_counter'] ) :
            $edu_visits = (int) $edu_ft['visitor_base_count'] + (int) get_option( 'kh_edu_visitor_count', 0 );
            ?>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-gray-300 text-[11px] font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse" aria-hidden="true"></span>
                <span><?php echo esc_html( number_format( $edu_visits ) ); ?>+ Visitors</span>
            </span>
        <?php endif;
    endif;
    ?>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backToTopBtn = document.getElementById('backToTop');
    if (!backToTopBtn) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopBtn.classList.remove('hidden');
            backToTopBtn.classList.add('flex');
        } else {
            backToTopBtn.classList.add('hidden');
            backToTopBtn.classList.remove('flex');
        }
    }, { passive: true });
});
</script>



<?php get_template_part( 'template-parts/season-canvas' ); ?>
<?php wp_footer(); ?>

</body>
</html>