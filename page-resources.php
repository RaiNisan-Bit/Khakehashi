<?php
/**
 * Resources hub page template featuring planning guides, gallery preview carousel, FAQs, and stakeholder highlights (slug: "resources").
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
include( get_template_directory() . '/headertravel.php' );
$assets = get_template_directory_uri() . '/assets';

$kh_field = function( $key, $default = '' ) {
  if ( ! function_exists( 'get_field' ) ) {
    return $default;
  }
  $val = get_field( $key );
  if ( is_string( $val ) ) {
    $val = trim( $val );
  }
  return ( $val !== null && $val !== '' && $val !== false ) ? $val : $default;
};

$res_hero_eyebrow = $kh_field( 'res_hero_eyebrow', 'Resources' );
$res_hero_title   = $kh_field( 'res_hero_title', 'Everything you need to <br><span class="text-brand">prepare well</span>' );
$res_hero_desc    = $kh_field( 'res_hero_desc', 'Planning guides, pre-departure checklists, destination highlights, and clear answers to common questions for schools, parents, and students — all in one place.' );
$res_hero_img_raw = function_exists( 'get_field' ) ? get_field( 'res_hero_image' ) : '';
if ( is_array( $res_hero_img_raw ) && ! empty( $res_hero_img_raw['url'] ) ) {
  $res_hero_image = $res_hero_img_raw['url'];
} elseif ( is_string( $res_hero_img_raw ) && trim( $res_hero_img_raw ) !== '' ) {
  $res_hero_image = trim( $res_hero_img_raw );
} else {
  $res_hero_image = $assets . '/osaka-hero.jpg';
}
$res_lib_heading  = $kh_field( 'res_lib_heading', 'Helpful materials for your journey' );
$res_lib_sub      = $kh_field( 'res_lib_sub', 'Explore our core planning tools below. Tailored PDF packs for parents and faculty are provided alongside every school proposal.' );
$res_cta_heading  = $kh_field( 'res_cta_heading', 'Need help planning your tour?' );
$res_cta_desc     = $kh_field( 'res_cta_desc', 'Our team can help you choose the right destination, tailor an educational itinerary, and map out a clear planning timeline for your school group.' );
?>
<div id="primary" class="content-area w-full m-0 p-0">
<main id="main" class="site-main w-full m-0 p-0 kh-page">

  <!-- === SECTION: Hero === -->
  <section class="relative pt-32 pb-20 px-[5%] bg-[#F9FAFB] overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center relative">
      <div>
        <div class="inline-flex items-center gap-3 mb-5">
          <span class="kh-icon-badge"><i class="fa-solid fa-folder-open text-lg"></i></span>
          <span class="text-brand font-bold uppercase tracking-[3px] text-[11px]"><?php echo esc_html( $res_hero_eyebrow ); ?></span>
        </div>
        <h1 class="font-playfair font-bold text-navy leading-[1.15] mb-6" style="font-size:clamp(36px,5.5vw,60px);"><?php echo wp_kses_post( $res_hero_title ); ?></h1>
        <p class="text-[17px] text-muted leading-[1.85] max-w-xl mb-8"><?php echo esc_html( $res_hero_desc ); ?></p>
        <div class="flex flex-wrap gap-3">
          <a href="<?php echo esc_url(home_url('/plan-your-tour/')); ?>" class="kh-btn kh-btn-primary">Plan Your Tour <i class="fa-solid fa-arrow-right text-sm"></i></a>
          <a href="#faq" class="kh-btn kh-btn-secondary">Browse FAQs <i class="fa-solid fa-chevron-down text-xs"></i></a>
        </div>
      </div>
      <div>
        <img src="<?php echo esc_url( $res_hero_image ); ?>" alt="Educational travel in Osaka, Japan" class="w-full h-[300px] sm:h-[380px] lg:h-[460px] object-cover rounded-3xl shadow-[0_25px_80px_rgba(13,34,64,0.2)] transform transition-transform duration-500 hover:scale-[1.02]">
      </div>
    </div>
  </section>

  <!-- === SECTION: Resource Library === -->
  <section class="py-16 md:py-24 px-[5%] bg-white">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12 md:mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Resource Library</p>
        <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,52px);"><?php echo esc_html( $res_lib_heading ); ?></h2>
        <p class="text-muted mt-3 max-w-2xl mx-auto leading-[1.75]"><?php echo esc_html( $res_lib_sub ); ?></p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $resources = [
          ['fa-images', 'Photo Gallery', 'Visual highlights from Japan&rsquo;s premier educational tour cities and student learning experiences.', 'Full gallery', home_url('/gallery/'), 'Open Full Gallery'],
          ['fa-circle-question', 'Frequently Asked Questions', 'Clear answers for schools, parents, and students on eligibility, safety, visas, and customisation.', 'Updated guide', '#faq', 'Read FAQs'],
          ['fa-clipboard-check', 'Pre-Departure Checklist', 'Step-by-step readiness checklist covering passports, consent forms, packing, and orientation.', 'Included in pack', home_url('/safety-info/'), 'View Checklist'],
          ['fa-people-roof', 'Parent & Guardian Guide', 'Everything families need to know about supervision, accommodation, meals, and communication.', 'Available on request', home_url('/safety-info/'), 'Safety & Info'],
          ['fa-chalkboard-user', 'Teacher & School Guide', 'Curriculum fit, group coordination workflows, and approval documentation for school leaders.', 'Available on request', home_url('/programmes/'), 'View Programmes'],
          ['fa-file-lines', 'Sample Itinerary', 'Walk through a sample day-by-day structure to see how learning visits and cultural immersion balance.', 'Sample available', home_url('/destination/tokyo/'), 'View Tokyo Sample'],
        ];
        foreach ($resources as $r): ?>
        <div class="kh-card p-7 flex flex-col">
          <div class="kh-icon-badge w-12 h-12 mb-5">
            <i class="fa-solid <?php echo esc_attr($r[0]); ?> text-xl"></i>
          </div>
          <span class="inline-block self-start text-[11px] font-semibold text-brand bg-brand/10 px-3 py-1 rounded-full mb-3"><?php echo esc_html($r[3]); ?></span>
          <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2.5"><?php echo esc_html($r[1]); ?></h3>
          <p class="text-[14px] text-muted leading-[1.7] flex-grow mb-5"><?php echo wp_kses_post($r[2]); ?></p>
          <a href="<?php echo esc_url($r[4]); ?>" class="inline-flex items-center gap-2 text-brand font-semibold text-[13.5px] no-underline hover:text-navy transition-colors"><?php echo esc_html($r[5]); ?> <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Gallery Preview Carousel === -->
  <section id="gallery" class="py-16 md:py-24 px-[5%] bg-offwhite scroll-mt-24">
    <?php get_template_part( 'template-parts/gallery-carousel', null, array( 'limit' => 12, 'group' => 'resources-gallery', 'show_full_cta' => true ) ); ?>
  </section>

  <!-- === SECTION: Frequently Asked Questions === -->
  <?php
  get_template_part(
    'template-parts/faq-section',
    null,
    array(
      'context'    => 'resources',
      'limit'      => -1,
      'bg_class'   => 'bg-white',
      'section_id' => 'faq',
    )
  );
  ?>

  <!-- === SECTION: Voices & Feedback === -->
  <section class="py-16 md:py-24 px-[5%] bg-offwhite">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12 md:mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Voices &amp; Feedback</p>
        <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,48px);">What schools &amp; families value</h2>
        <p class="text-muted mt-3 max-w-2xl mx-auto leading-[1.75]">Decision-makers choose Khakehashi for structured learning, honest communication, and reliable execution from first enquiry to safe return.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $values = [
          [
            'icon'  => 'fa-graduation-cap',
            'title' => 'Purposeful Learning Design',
            'desc'  => 'Itineraries built around meaningful cultural, STEM, and heritage encounters — giving students structured reflection rather than rushed sightseeing.',
          ],
          [
            'icon'  => 'fa-comments',
            'title' => 'Transparent Parent Communication',
            'desc'  => 'Clear itineraries, upfront inclusions, and written safety documentation that make it easy for parents and school boards to approve travel with confidence.',
          ],
          [
            'icon'  => 'fa-handshake-angle',
            'title' => 'Dedicated End-to-End Support',
            'desc'  => 'One responsive coordination team guiding teachers through proposals, pre-departure briefings, and on-ground logistics across Japan.',
          ],
        ];
        foreach ($values as $v): ?>
        <div class="kh-card p-7">
          <div class="kh-icon-badge w-12 h-12 mb-5">
            <i class="fa-solid <?php echo esc_attr($v['icon']); ?> text-xl"></i>
          </div>
          <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2.5"><?php echo esc_html($v['title']); ?></h3>
          <p class="text-[14px] text-muted leading-[1.75]"><?php echo esc_html($v['desc']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Final CTA === -->
  <section class="py-16 md:py-24 px-[5%] bg-navy">
    <div class="max-w-4xl mx-auto text-center">
      <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand-light mb-3">Start Planning</p>
      <h2 class="font-playfair text-white font-bold mb-4" style="font-size:clamp(28px,4.5vw,48px);"><?php echo esc_html( $res_cta_heading ); ?></h2>
      <p class="text-white/75 text-[16px] leading-[1.8] mb-8 max-w-2xl mx-auto"><?php echo esc_html( $res_cta_desc ); ?></p>
      <div class="flex flex-wrap justify-center gap-3.5">
        <a href="<?php echo esc_url(home_url('/booking/')); ?>" class="kh-btn bg-white text-navy hover:bg-brand hover:text-white">Request a Proposal <i class="fa-solid fa-arrow-right text-sm"></i></a>
        <a href="<?php echo esc_url(home_url('/travel-contact/')); ?>" class="kh-btn border-2 border-white/25 text-white hover:bg-white/10">Contact Us</a>
      </div>
    </div>
  </section>

</main>
</div>
<?php get_footer('travel'); ?>
