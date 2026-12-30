<?php
/**
 * Custom Header Template for Khakehashi Educational Tours.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
?>
<!DOCTYPE html>
<!-- Custom WordPress Theme built by Nisan Rai | https://nissanrai.com.np -->
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php remove_action( 'wp_head', 'wp_site_icon', 99 ); ?>

<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/traveltrans.png' ); ?>" sizes="32x32" />
<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/traveltrans.png' ); ?>" sizes="192x192" />
<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/traveltrans.png' ); ?>" />

<?php wp_head(); // Default site icon removed above so the travel icon is used consistently. ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  html { scroll-behavior: smooth; }
  body { font-family: 'DM Sans', sans-serif; margin: 0 !important; padding: 0 !important; }

  /* Solid pure-white Travel Navbar across all pages */
  #mainNav { 
    background-color: #ffffff !important;
    border-bottom: 1px solid rgba(26,45,79,0.08) !important; 
    margin: 0 !important;
    box-shadow: none;
  }
  #mainNav.scrolled { 
    background-color: #ffffff !important;
    box-shadow: 0 4px 28px rgba(26,45,79,0.08) !important; 
  }

  /* Testimonial & Partners Infinite Scroll */
  .testimonial-card { width: 320px; }
  @media (min-width: 640px) { .testimonial-card { width: 360px; } }

  @keyframes scrollLeft { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
  .testimonial-track { animation: scrollLeft 36s linear infinite; }
  .testimonial-track:hover,
  .testimonial-track:focus-within { animation-play-state: paused; }

  @keyframes scrollLeftPartners { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
  .partners-track { animation: scrollLeftPartners 24s linear infinite; }
  .partners-track:hover,
  .partners-track:focus-within { animation-play-state: paused; }

  @media (prefers-reduced-motion: reduce) {
    .testimonial-track,
    .partners-track { animation: none !important; }
  }

  /* Hero Animations */
  @keyframes heroFadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes floatBg { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-20px) scale(1.05); } }
  @keyframes bounceScroll { 0%, 100% { transform: translateX(-50%) translateY(0); } 50% { transform: translateX(-50%) translateY(6px); } }
  @keyframes pulseBg { 0%, 100% { opacity: 0.5; } 50% { opacity: 1; } }

  .animate-hero-fade { animation: heroFadeIn 1.2s ease forwards; }
  .float-f1 { animation: floatBg 12s ease-in-out infinite; }
  .float-f2 { animation: floatBg 12s ease-in-out 4s infinite; }
  .float-f3 { animation: floatBg 12s ease-in-out 7s infinite; }

  .scroll-indicator {
    position: absolute; bottom: 36px; left: 50%;
    animation: bounceScroll 2s ease-in-out infinite;
    display: flex; flex-direction: column; align-items: center; gap: 8px; z-index: 1;
  }
  .scroll-indicator::after {
    content: ''; width: 1.5px; height: 36px;
    background: linear-gradient(to bottom, #5c7a96, transparent);
  }

  /* Fade-up scroll reveal for homepage sections */
  .fade-up { opacity: 0; transform: translateY(24px); transition: opacity 0.7s ease, transform 0.7s ease; }
  .fade-up.visible { opacity: 1; transform: translateY(0); }

  .hero-video-wrap { position: absolute; inset: 0; z-index: 0; }
  .hero-video-wrap video { width: 100%; height: 100%; object-fit: cover; }
  .hero-video-wrap::after {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(160deg, rgba(248,249,251,0.92) 0%, rgba(240,244,248,0.75) 40%, rgba(184,217,240,0.3) 70%, rgba(42,109,181,0.15) 100%);
  }

  /* Navigation Classes */
  .travel-desktop-menu { display: flex; align-items: center; gap: 2px; list-style: none; margin: 0; padding: 0; }
  .travel-desktop-menu li { flex-shrink: 0; }
  .travel-desktop-menu li a {
      display: inline-block; white-space: nowrap;
      text-decoration: none; color: #1a2d4f; font-size: 13px; font-weight: 500; letter-spacing: 0.2px;
      padding: 7px 9px; border-radius: 8px; transition: all 0.3s ease;
  }
  @media (min-width: 1536px) {
    .travel-desktop-menu li a {
        font-size: 13.5px; letter-spacing: 0.3px; padding: 8px 14px;
    }
  }
  .travel-desktop-menu li a:hover, .travel-desktop-menu li.current-menu-item a {
      color: #2a6db5; background-color: rgba(42, 109, 181, 0.06);
  }

  .travel-mobile-menu { list-style: none; margin: 0; padding: 0; }
  .travel-mobile-menu li a {
      display: block; padding: 12px 0; font-size: 16px; font-weight: 500; color: #1a2d4f;
      text-decoration: none; border-bottom: 1px solid #e2eaf2; transition: all 0.3s ease;
  }
  .travel-mobile-menu li a:hover, .travel-mobile-menu li.current-menu-item a { color: #2a6db5; }

  .pkg-card { position: relative; overflow: hidden; }
  .pkg-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, #1a2d4f, #2a6db5);
    transform: scaleX(0); transform-origin: left; transition: transform 0.4s ease;
  }
  .pkg-card:hover::before { transform: scaleX(1); }

  .dest-card:hover .dest-img-inner { transform: scale(1.06); }
  .dest-img-inner { transition: transform 0.6s ease; }

  #mobileMenu { display: none; }
  #mobileMenu.open { display: block; }
  @media (min-width: 1280px) {
    #mobileMenu, #mobileMenu.open { display: none !important; }
  }
</style>
</head>

<body <?php body_class('bg-white text-navy overflow-x-hidden m-0 p-0'); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[2000] focus:bg-navy focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:text-sm focus:font-semibold">Skip to main content</a>

<header>
<nav id="mainNav" aria-label="Primary" class="fixed top-0 left-0 right-0 z-[10001] flex items-center justify-between gap-2 xl:gap-2.5 2xl:gap-4 px-4 xl:px-4 2xl:px-[5%] h-[72px] bg-white border-b border-navy/[0.08] transition-all duration-300">
  
  <a href="<?php echo esc_url( home_url( '/travelsandtours/' ) ); ?>" class="flex items-center gap-3 no-underline shrink-0 whitespace-nowrap">
    
    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/travellogo.jpg' ); ?>" 
         alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" 
         width="160"
         height="44"
         class="h-11 w-auto object-contain">

    <div class="leading-none whitespace-nowrap">
      <strong class="block font-playfair text-[15px] font-bold text-navy tracking-[0.5px]">Khakehashi</strong>
      <span class="text-[10px] font-normal text-brand tracking-[2.5px] uppercase">Educational Tours</span>
    </div>
  </a>

  <div class="hidden xl:block">
    <?php
      wp_nav_menu( array(
          'theme_location' => 'travel-menu', 
          'menu_class'     => 'travel-desktop-menu',
          'container'      => false,
          'fallback_cb'    => false,
          'depth'          => 1,
      ) );
    ?>
  </div>

  <div class="hidden xl:flex items-center gap-1.5 2xl:gap-3 shrink-0">
    <?php if ( function_exists( 'kh_render_edu_lang_switcher' ) ) { kh_render_edu_lang_switcher(); } ?>
    <a href="<?php echo esc_url( home_url( '/travel-contact/' ) ); ?>" class="no-underline text-[12.5px] 2xl:text-[13.5px] font-medium text-navy px-2.5 2xl:px-4 py-2 border-[1.5px] border-mgray rounded-lg transition-all hover:border-brand hover:text-brand whitespace-nowrap">Contact Us</a>
    <a href="<?php echo esc_url( home_url( '/booking/' ) ); ?>" class="no-underline text-[12.5px] 2xl:text-[13.5px] font-medium bg-navy text-white px-3 2xl:px-[22px] py-[9px] 2xl:py-[10px] rounded-lg transition-all hover:bg-brand whitespace-nowrap">Request a Proposal</a>
  </div>

  <button id="mobileMenuBtn" type="button" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobileMenu" class="xl:hidden flex flex-col justify-center items-center gap-[5px] cursor-pointer p-2 bg-transparent border-0" onclick="toggleMobile()">
    <span class="w-[22px] h-[2px] bg-navy rounded-sm transition-all block"></span>
    <span class="w-[22px] h-[2px] bg-navy rounded-sm transition-all block"></span>
    <span class="w-[22px] h-[2px] bg-navy rounded-sm transition-all block"></span>
  </button>
</nav>

<nav id="mobileMenu" aria-label="Mobile navigation" class="xl:hidden fixed top-[72px] left-0 right-0 z-[10000] max-h-[calc(100vh-72px)] overflow-y-auto bg-white px-[5%] py-5 shadow-[0_20px_40px_rgba(26,45,79,0.12)] border-t border-mgray">
    <?php
      wp_nav_menu( array(
          'theme_location' => 'travel-menu', 
          'menu_class'     => 'travel-mobile-menu',
          'container'      => false,
          'fallback_cb'    => false,
          'depth'          => 1,
      ) );
    ?>
    <?php if ( function_exists( 'kh_render_edu_lang_switcher' ) ) : ?>
    <div class="pt-3 pb-2.5 border-b border-mgray mb-2 flex items-center justify-start">
      <?php kh_render_edu_lang_switcher(); ?>
    </div>
    <?php endif; ?>
    <a href="<?php echo esc_url( home_url( '/travel-contact/' ) ); ?>" class="block mt-3 py-3 text-base font-medium text-navy no-underline">Contact Us →</a>
    <a href="<?php echo esc_url( home_url( '/booking/' ) ); ?>" class="block py-3 text-base font-medium text-brand no-underline">Request a Proposal →</a>
</nav>
</header>

<script>
  function toggleMobile() {
    const menu = document.getElementById('mobileMenu');
    const btn = document.getElementById('mobileMenuBtn');
    const isOpen = menu.classList.toggle('open');
    if (btn) {
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
  }
  window.addEventListener('resize', function() {
    if (window.innerWidth >= 1280) {
      const menu = document.getElementById('mobileMenu');
      const btn = document.getElementById('mobileMenuBtn');
      if (menu) menu.classList.remove('open');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const menu = document.getElementById('mobileMenu');
    const btn = document.getElementById('mobileMenuBtn');
    if (menu && menu.classList.contains('open')) {
      menu.classList.remove('open');
      if (btn) {
        btn.setAttribute('aria-expanded', 'false');
        btn.focus();
      }
    }
  });

  window.addEventListener('scroll', () => {
    const nav = document.getElementById('mainNav');
    if (window.scrollY > 20) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }, { passive: true });
</script>