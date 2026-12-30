<?php
/**
 * Educational programmes page template covering learning themes, grade suitability, student outcomes, and teacher workshops (slug: "programmes").
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
include( get_template_directory() . '/headertravel.php' );
$assets = get_template_directory_uri() . '/assets';

$kh_prog_field = static function ( $name, $default = '' ) {
  if ( ! function_exists( 'get_field' ) ) {
    return $default;
  }
  $val = get_field( $name );
  if ( is_string( $val ) ) {
    return trim( $val ) !== '' ? $val : $default;
  }
  return ! empty( $val ) ? $val : $default;
};

$prog_hero_eyebrow   = $kh_prog_field( 'prog_hero_eyebrow', 'Educational Programmes' );
$prog_hero_title     = $kh_prog_field( 'prog_hero_title', 'Learning journeys <br><span class="text-brand">designed for students</span>' );
$prog_hero_desc      = $kh_prog_field( 'prog_hero_desc', 'Structured educational tours to Japan for Grades 8–12 — built around curriculum-aligned learning themes, cultural discovery and carefully planned group travel. Each programme is customised to your school’s grade level, learning goals and confirmed schedule.' );
$prog_hero_image_raw = function_exists( 'get_field' ) ? get_field( 'prog_hero_image' ) : '';
if ( is_array( $prog_hero_image_raw ) && ! empty( $prog_hero_image_raw['url'] ) ) {
  $prog_hero_image = $prog_hero_image_raw['url'];
} elseif ( is_numeric( $prog_hero_image_raw ) ) {
  $prog_hero_image = wp_get_attachment_image_url( (int) $prog_hero_image_raw, 'full' ) ?: ( $assets . '/tokyo-hero.jpg' );
} elseif ( is_string( $prog_hero_image_raw ) && trim( $prog_hero_image_raw ) !== '' ) {
  $prog_hero_image = $prog_hero_image_raw;
} else {
  $prog_hero_image = $assets . '/tokyo-hero.jpg';
}
$prog_badge_top      = $kh_prog_field( 'prog_badge_top', 'Grades 8–12' );
$prog_badge_main     = $kh_prog_field( 'prog_badge_main', 'Curriculum-aligned' );
$prog_themes_heading = $kh_prog_field( 'prog_themes_heading', 'Six ways to learn in Japan' );
$prog_themes_sub     = $kh_prog_field( 'prog_themes_sub', 'Schools can focus on a single theme or combine multiple pillars. Each programme is customised to your school’s grade level, learning goals and confirmed schedule.' );
$prog_tw_heading     = $kh_prog_field( 'prog_tw_heading', 'Teacher Workshops & Japanese Pedagogy' );
$prog_tw_sub         = $kh_prog_field( 'prog_tw_sub', 'Not only for students — we also design educator exchange sessions so Nepalese teachers and school leaders can observe international teaching methods firsthand.' );
$prog_cta_heading    = $kh_prog_field( 'prog_cta_heading', 'Let’s design the right Japan programme for your school.' );
$prog_cta_desc       = $kh_prog_field( 'prog_cta_desc', 'Explore our featured Japanese study destinations, review the step-by-step planning guide, or request a custom proposal today.' );
?>
<div id="primary" class="content-area w-full m-0 p-0">
<main id="main" class="site-main w-full m-0 p-0 kh-page">

  <!-- === SECTION: Hero === -->
  <section class="relative pt-32 pb-20 px-[5%] bg-offwhite overflow-hidden border-b border-navy/[0.06]">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#1a2d4f 1px, transparent 1px); background-size: 24px 24px;"></div>
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-14 items-center relative">
      <div>
        <div class="inline-flex items-center gap-3 mb-5">
          <span class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
          </span>
          <span class="text-brand font-bold uppercase tracking-[3px] text-[11px]"><?php echo esc_html( $prog_hero_eyebrow ); ?></span>
        </div>
        <h1 class="font-playfair font-bold text-navy leading-[1.15] mb-6" style="font-size: clamp(36px, 5.5vw, 60px);">
          <?php echo wp_kses_post( $prog_hero_title ); ?>
        </h1>
        <p class="text-[16px] text-muted leading-[1.85] max-w-xl mb-8">
          <?php echo esc_html( $prog_hero_desc ); ?>
        </p>
        <div class="flex flex-wrap gap-3.5">
          <a href="<?php echo esc_url(home_url('/booking/')); ?>" class="kh-btn kh-btn-primary">
            Request a Proposal <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
          </a>
          <a href="<?php echo esc_url(home_url('/plan-your-tour/')); ?>" class="kh-btn kh-btn-secondary">
            How to Plan Your Tour
          </a>
        </div>
      </div>

      <div class="relative">
        <img src="<?php echo esc_url( $prog_hero_image ); ?>" alt="Students exploring Tokyo on an educational tour" fetchpriority="high" class="w-full h-[300px] sm:h-[380px] lg:h-[460px] object-cover rounded-3xl shadow-[0_25px_80px_rgba(26,45,79,0.16)]">
        <div class="absolute bottom-3 left-3 sm:-bottom-5 sm:-left-5 bg-white/95 backdrop-blur rounded-2xl shadow-lg p-4 sm:p-5 border border-navy/[0.08]">
          <div class="text-[11px] uppercase tracking-[2px] text-brand font-bold mb-1"><?php echo esc_html( $prog_badge_top ); ?></div>
          <div class="font-playfair text-xl text-navy font-semibold"><?php echo esc_html( $prog_badge_main ); ?></div>
        </div>
      </div>
    </div>
  </section>

  <!-- === SECTION: Audiences === -->
  <section class="py-16 md:py-24 px-[5%] bg-white border-b border-navy/[0.06]">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-14">
        <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
          Who It’s For
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
        </p>
        <h2 class="font-playfair text-navy font-bold leading-[1.2]" style="font-size: clamp(28px, 4vw, 44px);">
          Built for every decision-maker
        </h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $audiences = [
          ['icon' => 'fa-school',        'title' => 'Schools & Teachers', 'desc' => 'Structured student programmes and Teacher Pedagogy Workshops with clear learning themes, grade suitability and itemised group proposals.'],
          ['icon' => 'fa-people-roof',   'title' => 'Parents',            'desc' => 'Transparent itineraries, supervision plans, accommodation details and clear costs before you decide.'],
          ['icon' => 'fa-user-graduate', 'title' => 'Students',           'desc' => 'Hands-on discovery across science, culture, history, school exchanges and everyday life in Japan.'],
          ['icon' => 'fa-briefcase',     'title' => 'Groups & Corporate', 'desc' => 'Custom university, faculty and corporate study visits backed by the same dedicated local support.'],
        ];
        foreach ($audiences as $a) : ?>
          <div class="kh-card p-7 flex flex-col">
            <div class="kh-icon-badge mb-5">
              <i class="fa-solid <?php echo esc_attr($a['icon']); ?> text-xl" aria-hidden="true"></i>
            </div>
            <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2.5"><?php echo esc_html($a['title']); ?></h3>
            <p class="text-[14px] text-muted leading-[1.7] flex-grow"><?php echo esc_html($a['desc']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Learning Themes === -->
  <section class="py-16 md:py-24 px-[5%] bg-offwhite border-b border-navy/[0.06]">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-14">
        <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
          Learning Themes
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
        </p>
        <h2 class="font-playfair text-navy font-bold leading-[1.2]" style="font-size: clamp(28px, 4vw, 46px);">
          <?php echo esc_html( $prog_themes_heading ); ?>
        </h2>
        <p class="text-[15px] text-muted mt-4 max-w-2xl mx-auto leading-[1.75]">
          <?php echo esc_html( $prog_themes_sub ); ?>
        </p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $themes = [
          ['icon' => 'fa-school',       'title' => 'School Exchange',        'desc' => 'Japanese school visits, classroom interaction, club activities and authentic student-to-student exchange experiences.'],
          ['icon' => 'fa-flask',        'title' => 'Science & Technology',   'desc' => 'Robotics labs, engineering showcases, interactive museums and real-world STEM learning across Japan’s innovation hubs.'],
          ['icon' => 'fa-torii-gate',   'title' => 'Culture & Traditions',   'desc' => 'Heritage temples, traditional arts, calligraphy, tea ceremony and living customs experienced first-hand.'],
          ['icon' => 'fa-briefcase',    'title' => 'Industry & Careers',     'desc' => 'Company and campus visits that connect classroom subjects with international universities and future career pathways.'],
          ['icon' => 'fa-landmark',     'title' => 'History & Society',      'desc' => 'Museums, peace memorials and civic landmarks that bring modern history and social studies into living context.'],
          ['icon' => 'fa-people-group', 'title' => 'Community & Daily Life', 'desc' => 'Local neighbourhoods, food culture, language basics and daily Japanese routines that build real-world adaptability.'],
        ];
        foreach ($themes as $t) : ?>
          <div class="kh-card p-7 flex flex-col">
            <div class="kh-icon-badge mb-5">
              <i class="fa-solid <?php echo esc_attr($t['icon']); ?> text-xl" aria-hidden="true"></i>
            </div>
            <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2.5"><?php echo esc_html($t['title']); ?></h3>
            <p class="text-[14px] text-muted leading-[1.7] flex-grow"><?php echo esc_html($t['desc']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Grade Suitability & Learning Outcomes === -->
  <section class="py-16 md:py-24 px-[5%] bg-white border-b border-navy/[0.06]">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-14">
        <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
          Grade Suitability &amp; Outcomes
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
        </p>
        <h2 class="font-playfair text-navy font-bold leading-[1.2]" style="font-size: clamp(28px, 4vw, 44px);">
          From learning themes to lasting student outcomes
        </h2>
        <p class="text-[15px] text-muted mt-4 max-w-2xl mx-auto leading-[1.75]">
          Activities are paced for each age group so students return with measurable academic curiosity, cultural fluency and personal confidence.
        </p>
      </div>

      <!-- Grade Suitability Strip -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="kh-card p-7 flex flex-col">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0">
              <i class="fa-solid fa-compass" aria-hidden="true"></i>
            </div>
            <div>
              <div class="text-[11px] font-bold uppercase tracking-[2px] text-brand">Middle &amp; Early Secondary</div>
              <h3 class="font-playfair text-[20px] text-navy font-semibold">Grades 8–9 · Discovery &amp; Foundations</h3>
            </div>
          </div>
          <p class="text-[14px] text-muted leading-[1.7] flex-grow">
            Emphasis on guided cultural immersion, interactive science museums, school exchange activities and everyday life in Japan — paced for first-time international student travellers.
          </p>
        </div>

        <div class="kh-card p-7 flex flex-col">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0">
              <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
            </div>
            <div>
              <div class="text-[11px] font-bold uppercase tracking-[2px] text-brand">Senior Secondary</div>
              <h3 class="font-playfair text-[20px] text-navy font-semibold">Grades 10–12 · STEM, Society &amp; Pathways</h3>
            </div>
          </div>
          <p class="text-[14px] text-muted leading-[1.7] flex-grow">
            Deeper focus on innovation centres, industry and university exposure, modern history and structured reflection — supporting students preparing for higher education and global careers.
          </p>
        </div>
      </div>

      <!-- 5 Connected Student Outcomes -->
      <div class="bg-offwhite rounded-3xl p-7 md:p-10 border border-navy/[0.06]">
        <div class="mb-7">
          <p class="text-[11px] font-bold uppercase tracking-[2.5px] text-brand mb-2">Student Impact</p>
          <h3 class="font-playfair text-[24px] font-bold text-navy">Five outcomes across all six learning themes</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
          <?php
          $student_outcomes = [
            ['fa-earth-asia',     'Cross-cultural understanding', 'Built through School Exchange, Culture & Daily Life.'],
            ['fa-microchip',      'STEM curiosity',               'Sparked by Science & Technology visits and labs.'],
            ['fa-people-arrows',  'Teamwork',                     'Strengthened via group projects and shared navigation.'],
            ['fa-person-hiking',  'Confidence & independence',    'Developed through safe, structured overseas travel.'],
            ['fa-briefcase',      'Global career awareness',      'Inspired by Industry, Careers and History & Society.'],
          ];
          foreach ($student_outcomes as $so) : ?>
            <div class="bg-white rounded-2xl p-5 border border-navy/[0.06] flex flex-col">
              <div class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0 mb-3.5">
                <i class="fa-solid <?php echo esc_attr($so[0]); ?>" aria-hidden="true"></i>
              </div>
              <h4 class="font-semibold text-[15px] text-navy mb-1.5"><?php echo esc_html($so[1]); ?></h4>
              <p class="text-[13px] text-muted leading-[1.6]"><?php echo esc_html($so[2]); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- === SECTION: Teacher Workshops & Japanese Pedagogy === -->
  <section id="teacher-workshops" class="py-16 md:py-24 px-[5%] bg-offwhite border-b border-navy/[0.06] scroll-mt-24">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-14">
        <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
          For Educators &amp; School Leaders
          <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
        </p>
        <h2 class="font-playfair text-navy font-bold leading-[1.2]" style="font-size: clamp(28px, 4vw, 44px);">
          <?php echo esc_html( $prog_tw_heading ); ?>
        </h2>
        <p class="text-[15px] text-muted mt-4 max-w-2xl mx-auto leading-[1.75]">
          <?php echo esc_html( $prog_tw_sub ); ?>
        </p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $teacher_workshops = [
          ['icon' => 'fa-chalkboard-user', 'title' => 'Classroom Observation & Lesson Study', 'desc' => 'Observe Japanese teaching methods, student-led classroom habits, and collaborative learning inside partner schools.'],
          ['icon' => 'fa-handshake',       'title' => 'Principal & Faculty Roundtables',      'desc' => 'Peer-to-peer dialogue with Japanese educators on curriculum design, student responsibility, and holistic school culture.'],
          ['icon' => 'fa-lightbulb',       'title' => 'Applied Teaching Workshops',           'desc' => 'Practical sessions on STEM instruction, civic education, and adapting Japanese classroom practices for Nepalese schools.'],
        ];
        foreach ($teacher_workshops as $tw) : ?>
          <div class="kh-card p-7 flex flex-col">
            <div class="kh-icon-badge mb-5">
              <i class="fa-solid <?php echo esc_attr($tw['icon']); ?> text-xl" aria-hidden="true"></i>
            </div>
            <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2.5"><?php echo esc_html($tw['title']); ?></h3>
            <p class="text-[14px] text-muted leading-[1.7] flex-grow"><?php echo esc_html($tw['desc']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-10">
        <a href="<?php echo esc_url(home_url('/plan-your-tour/#proposal-form')); ?>" class="kh-btn kh-btn-primary">
          Request a Teacher Workshop Proposal <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- === SECTION: Programme Inclusions & How It Works === -->
  <section class="py-16 md:py-24 px-[5%] bg-white border-b border-navy/[0.06]">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Programme Structure</p>
        <h2 class="font-playfair text-navy font-bold mb-6 leading-[1.2]" style="font-size: clamp(26px, 3.5vw, 38px);">
          What every programme includes
        </h2>
        <div class="space-y-3.5">
          <?php
          $includes = [
            ['fa-route',               'Day-by-day itinerary',    'A balanced schedule designed around educational objectives, rest and student comfort.'],
            ['fa-bullseye',            'Learning objectives',     'Clear themes and reflection points aligned to your group’s grade level and interests.'],
            ['fa-list-check',          'Inclusions & exclusions', 'Transparent proposal outlining flights, lodging, transport, meals and visits upfront.'],
            ['fa-file-invoice-dollar', 'Itemised quotation',      'Clear per-student pricing and payment milestones before your school commits.'],
          ];
          foreach ($includes as $inc) : ?>
            <div class="kh-card p-5 flex items-start gap-4">
              <div class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0">
                <i class="fa-solid <?php echo esc_attr($inc[0]); ?>" aria-hidden="true"></i>
              </div>
              <div>
                <h3 class="font-semibold text-[15px] text-navy mb-1"><?php echo esc_html($inc[1]); ?></h3>
                <p class="text-[13.5px] text-muted leading-[1.65]"><?php echo esc_html($inc[2]); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="bg-navy rounded-3xl p-8 md:p-10 text-white relative">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand-light mb-3">How It Works</p>
        <h2 class="font-playfair font-bold mb-7 leading-[1.2]" style="font-size: clamp(26px, 3.5vw, 36px);">
          From idea to departure
        </h2>
        <div class="space-y-5">
          <?php
          $steps = [
            ['1', 'Share your goals',    'Tell us your school’s grade level, group size, preferred dates and learning themes.'],
            ['2', 'Receive a proposal',  'We prepare a tailored Japan itinerary, learning outline and itemised quotation.'],
            ['3', 'Confirm & prepare',   'Finalise school approvals, travel documents, parent orientation and pre-departure briefing.'],
            ['4', 'Travel with support', 'Depart with a clear daily plan, vetted logistics and dedicated local coordination.'],
          ];
          foreach ($steps as $s) : ?>
            <div class="flex items-start gap-3.5">
              <div class="w-10 h-10 rounded-xl bg-white/10 text-brand-light flex items-center justify-center font-bold shrink-0">
                <?php echo esc_html($s[0]); ?>
              </div>
              <div>
                <h3 class="font-semibold text-[15px] mb-1"><?php echo esc_html($s[1]); ?></h3>
                <p class="text-white/75 text-[13.5px] leading-[1.65]"><?php echo esc_html($s[2]); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="flex flex-wrap gap-3 mt-8">
          <a href="<?php echo esc_url(home_url('/booking/')); ?>" class="kh-btn bg-white text-navy hover:bg-brand hover:text-white">
            Request a Proposal <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
          </a>
          <a href="<?php echo esc_url(home_url('/plan-your-tour/')); ?>" class="kh-btn border border-white/25 text-white hover:bg-white/10">
            Planning Guide
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- === SECTION: Final CTA === -->
  <section class="py-16 md:py-24 px-[5%] bg-offwhite">
    <div class="max-w-7xl mx-auto">
      <div class="kh-card p-8 md:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
        <div class="max-w-2xl">
          <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Ready to Plan?</p>
          <h2 class="font-playfair text-navy font-bold mb-3 leading-[1.2]" style="font-size: clamp(24px, 3.5vw, 36px);">
            <?php echo esc_html( $prog_cta_heading ); ?>
          </h2>
          <p class="text-[15px] text-muted leading-[1.75]">
            <?php echo esc_html( $prog_cta_desc ); ?>
          </p>
        </div>
        <div class="flex flex-wrap gap-3.5 shrink-0">
          <a href="<?php echo esc_url(home_url('/destinations/')); ?>" class="kh-btn kh-btn-secondary">
            View Destinations
          </a>
          <a href="<?php echo esc_url(home_url('/booking/')); ?>" class="kh-btn kh-btn-primary">
            Request Proposal <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

</main>
</div>
<?php get_footer('travel'); ?>
