<?php
/**
 * Template Name: Language Schools in Japan
 * Description: Dedicated dynamic template for Japanese Language Schools in Japan.
 *
 * @package khakehashi
 */

get_header();
$hero_badge   = kh_get_field( 'lang_page_badge', false, '4 Intakes Yearly • JLPT / NAT Prep • COE Guidance' );
$hero_heading = kh_get_field( 'lang_page_heading', false, 'Japanese Language Schools in Japan' );
$hero_sub     = kh_get_field( 'lang_page_subheading', false, 'Build strong Japanese fluency (N5 to N1) in Tokyo, Osaka, Kyoto, Nagoya, and Fukuoka—your direct bridge to Japanese universities and careers.' );
$overview_img = kh_get_field( 'lang_page_image', false, 'https://images.unsplash.com/photo-1528164344705-47542687000d?w=800' );
?>
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-[#EC4724] via-[#e45622] to-[#EA7A1C] text-white overflow-hidden">
  <div class="relative max-w-6xl mx-auto px-6 py-24 md:py-28 text-center">
    <span class="inline-block text-xs font-bold uppercase tracking-widest bg-white/20 px-4 py-1.5 rounded-full">
      <?php echo esc_html( $hero_badge ); ?>
    </span>
    <h1 class="mt-4 text-4xl md:text-5xl font-extrabold tracking-tight"><?php echo esc_html( $hero_heading ); ?></h1>
    <p class="mt-4 text-base md:text-lg text-white/90 max-w-2xl mx-auto leading-relaxed">
      <?php echo esc_html( $hero_sub ); ?>
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="bg-white text-[#EC4724] hover:bg-orange-50 px-7 py-3.5 rounded-xl font-bold text-sm shadow-md transition">
        Apply for Language School &rarr;
      </a>
      <a href="https://wa.me/9779768582326?text=Hello%20Khakehashi!%20I%20would%20like%20information%20about%20Japanese%20Language%20Schools%20in%20Japan." target="_blank" rel="noopener noreferrer" class="bg-[#5f849a] text-white px-7 py-3.5 rounded-xl font-bold text-sm hover:bg-[#4a6a7a] transition inline-flex items-center justify-center gap-2 shadow-md">
        <i data-lucide="message-circle" class="w-4 h-4"></i>
        WhatsApp Business
      </a>
      <a href="https://wa.me/9779808628698?text=Hello%20Khakehashi!%20I%20would%20like%20counseling%20for%20Japanese%20Language%20Schools." target="_blank" rel="noopener noreferrer" class="bg-white/15 hover:bg-white/25 text-white border border-white/30 px-6 py-3.5 rounded-xl font-bold text-sm transition inline-flex items-center justify-center gap-2">
        <i data-lucide="phone" class="w-4 h-4"></i>
        Direct Counseling
      </a>
    </div>
    <div class="mt-8 flex flex-wrap justify-center gap-2 text-xs font-bold">
      <a href="#intakes" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 transition">Intakes &amp; Overview</a>
      <a href="#partner-schools" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 transition">Partner Language Schools</a>
      <a href="#course-types" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 transition">Course Types</a>
    </div>
  </div>
</section>

<?php get_template_part( 'template-parts/edu-impact-counters' ); ?>

<!-- Partner Japanese Language Schools (Main Showcase — Top Section) -->
<section id="partner-schools" class="bg-gray-100 py-16 border-b border-slate-200">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-8">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2">Partner Japanese Language Schools</h2>
      <p class="text-gray-600 max-w-2xl mx-auto">Search by school name, course/track, or filter by city.</p>
    </div>
    <?php
    $lp_q = new WP_Query(
      array(
        'post_type'      => 'edu_partner',
        'posts_per_page' => 50,
        'post_status'    => 'publish',
        'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
      )
    );
    $lang_partners = array();
    $lang_cities   = array();
    if ( $lp_q->have_posts() ) {
      while ( $lp_q->have_posts() ) {
        $lp_q->the_post();
        $cat  = get_post_meta( get_the_ID(), '_kh_ep_category', true ) ?: 'Japanese Language School';
        $city = get_post_meta( get_the_ID(), '_kh_ep_city', true ) ?: 'Japan';
        $prog = get_post_meta( get_the_ID(), '_kh_ep_program', true );
        $intk = get_post_meta( get_the_ID(), '_kh_ep_intake', true );
        $dur  = get_post_meta( get_the_ID(), '_kh_ep_duration', true );
        $fees = get_post_meta( get_the_ID(), '_kh_ep_fees', true );
        $url  = get_post_meta( get_the_ID(), '_kh_ep_url', true );
        $reqs = get_post_meta( get_the_ID(), '_kh_ep_requirements', true );
        if ( '' === trim( (string) $reqs ) ) {
          $reqs = trim( (string) get_the_content() );
        }
        if ( false !== stripos( $cat, 'language' ) || ( false === stripos( $cat, 'university' ) && false === stripos( $cat, 'college' ) && false === stripos( $cat, 'vocational' ) && false === stripos( $cat, 'ssw' ) ) ) {
          $lang_partners[] = array(
            'name'     => get_the_title(),
            'category' => $cat,
            'city'     => $city,
            'program'  => $prog,
            'intake'   => $intk,
            'duration' => $dur,
            'fees'     => $fees,
            'url'      => $url,
            'details'  => $reqs,
            'logo'     => has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium' ) : '',
          );
          $lang_cities[ $city ] = true;
        }
      }
      wp_reset_postdata();
    }
    if ( empty( $lang_partners ) ) {
      $lang_partners = array(
        array( 'name' => 'Tokyo Language Academy',   'category' => 'Japanese Language School', 'city' => 'Tokyo', 'program' => '1.5–2 Year Language Course', 'intake' => 'Jan · Apr · Jul · Oct', 'duration' => '1.5–2 Years', 'fees' => '', 'url' => '', 'details' => '', 'logo' => '' ),
        array( 'name' => 'Osaka International Edu',  'category' => 'Japanese Language School', 'city' => 'Osaka', 'program' => 'University & Career Bridge', 'intake' => 'Apr · Oct', 'duration' => '1.5–2 Years', 'fees' => '', 'url' => '', 'details' => '', 'logo' => '' ),
        array( 'name' => 'Kyoto Japanese Institute', 'category' => 'Japanese Language School', 'city' => 'Kyoto', 'program' => 'JLPT N2/N1 Prep', 'intake' => 'Apr · Jul · Oct', 'duration' => '1–2 Years', 'fees' => '', 'url' => '', 'details' => '', 'logo' => '' ),
      );
      $lang_cities = array( 'Tokyo' => true, 'Osaka' => true, 'Kyoto' => true );
    }
    ?>
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mb-7 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
      <div class="flex flex-wrap items-center gap-2" id="khLangCityFilters">
        <button type="button" data-city="all" class="kh-l-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#EC4724] text-white cursor-pointer">All Cities (<?php echo count( $lang_partners ); ?>)</button>
        <?php foreach ( array_keys( $lang_cities ) as $lc ) : ?>
          <button type="button" data-city="<?php echo esc_attr( strtolower( $lc ) ); ?>" class="kh-l-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer"><?php echo esc_html( $lc ); ?></button>
        <?php endforeach; ?>
      </div>
      <input type="search" id="khLangSearch" placeholder="Search school, course, or city..." class="w-full sm:w-72 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#EC4724]" />
    </div>

    <div id="khLangGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ( $lang_partners as $p ) :
        $wa_url = 'https://wa.me/9779768582326?text=' . rawurlencode( 'Hello Khakehashi! I want to apply/inquire about ' . $p['name'] . ' (' . $p['city'] . ').' );
        $search_blob = strtolower( trim( $p['name'] . ' ' . $p['city'] . ' ' . $p['category'] . ' ' . $p['program'] . ' ' . $p['intake'] . ' ' . wp_strip_all_tags( (string) $p['details'] ) ) );
        ?>
        <div class="kh-l-card bg-white rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-200 overflow-hidden flex flex-col justify-between h-full border border-slate-100"
             data-city="<?php echo esc_attr( strtolower( $p['city'] ) ); ?>"
             data-search="<?php echo esc_attr( $search_blob ); ?>">
          <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #1D3557 0%, #3B939B 35%, #E84122 70%, #F07F13 100%);"></div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-start gap-4">
                <?php if ( ! empty( $p['logo'] ) ) : ?>
                  <img src="<?php echo esc_url( $p['logo'] ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" class="w-14 h-14 rounded-xl object-contain bg-slate-50 p-1 shrink-0 border border-slate-100" loading="lazy">
                <?php else : ?>
                  <div class="w-14 h-14 rounded-xl text-white font-extrabold flex items-center justify-center shrink-0 text-xl shadow-sm" style="background: linear-gradient(135deg, #E84122, #F07F13);">
                    <?php echo esc_html( mb_substr( $p['name'], 0, 1 ) ); ?>
                  </div>
                <?php endif; ?>
                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-[#1D3557] text-xs font-bold"><?php echo esc_html( $p['city'] ); ?></span>
                    <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-[#EC4724] text-xs font-bold"><?php echo esc_html( $p['category'] ); ?></span>
                  </div>
                  <h4 class="font-bold text-gray-900 text-lg leading-snug"><?php echo esc_html( $p['name'] ); ?></h4>
                  <?php if ( ! empty( $p['program'] ) ) : ?>
                    <div class="text-sm font-semibold text-gray-600 mt-1 line-clamp-2"><?php echo esc_html( $p['program'] ); ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <?php if ( ! empty( $p['intake'] ) || ! empty( $p['duration'] ) ) : ?>
                <div class="grid grid-cols-2 gap-2.5 mt-4 text-xs">
                  <?php if ( ! empty( $p['intake'] ) ) : ?>
                    <div class="bg-slate-50 rounded-lg px-3 py-2.5 border border-slate-100">
                      <span class="block text-[11px] font-bold uppercase text-slate-400">Intake</span>
                      <span class="font-semibold text-slate-800 text-[13px]"><?php echo esc_html( $p['intake'] ); ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if ( ! empty( $p['duration'] ) ) : ?>
                    <div class="bg-slate-50 rounded-lg px-3 py-2.5 border border-slate-100">
                      <span class="block text-[11px] font-bold uppercase text-slate-400">Duration</span>
                      <span class="font-semibold text-slate-800 text-[13px]"><?php echo esc_html( $p['duration'] ); ?></span>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>

              <?php if ( ! empty( $p['details'] ) ) : ?>
                <div class="mt-4 text-sm text-slate-700 leading-relaxed space-y-1.5">
                  <?php echo wp_kses_post( wpautop( $p['details'] ) ); ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="mt-5 pt-3.5 border-t border-slate-100 flex flex-wrap items-center gap-2">
              <a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="flex-1 h-10 px-3 rounded-lg bg-[#EC4724] hover:bg-[#d63a19] text-white text-[13px] font-bold transition no-underline inline-flex items-center justify-center whitespace-nowrap">Apply</a>
              <a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="h-10 px-3.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold transition no-underline inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>WhatsApp</span>
              </a>
              <?php if ( ! empty( $p['url'] ) ) : ?>
                <a href="<?php echo esc_url( $p['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="h-10 px-3.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-[13px] font-bold no-underline inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Official Website">
                  <i data-lucide="globe" class="w-4 h-4"></i>
                  <span>Website</span>
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div id="khLangEmpty" class="hidden text-center py-10 mt-4 bg-white rounded-2xl border border-slate-200 text-sm text-slate-600">
      No matching language schools found. Try another course, school, or click <strong>All Cities</strong>.
    </div>
    <script>
    (function(){
      var btns = document.querySelectorAll('.kh-l-filter');
      var cards = document.querySelectorAll('.kh-l-card');
      var search = document.getElementById('khLangSearch');
      var emptyBox = document.getElementById('khLangEmpty');
      var activeCity = 'all';
      function filterCards() {
        var q = (search && search.value ? search.value : '').toLowerCase().trim();
        var visible = 0;
        cards.forEach(function(c){
          var cCity = c.getAttribute('data-city') || '';
          var cSearch = c.getAttribute('data-search') || '';
          var matchCity = (activeCity === 'all' || cCity === activeCity);
          var matchText = (!q || cSearch.indexOf(q) !== -1);
          var show = (matchCity && matchText);
          c.style.display = show ? '' : 'none';
          if (show) visible++;
        });
        if (emptyBox) emptyBox.classList.toggle('hidden', visible > 0);
      }
      btns.forEach(function(b){
        b.addEventListener('click', function(){
          activeCity = b.getAttribute('data-city') || 'all';
          btns.forEach(function(x){
            var on = x === b;
            x.className = on
              ? 'kh-l-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#EC4724] text-white cursor-pointer'
              : 'kh-l-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer';
          });
          filterCards();
        });
      });
      if (search) search.addEventListener('input', filterCards);
    })();
    </script>
  </div>
</section>

<!-- Why Study at a Japanese Language School -->
<section class="bg-white py-20">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Why Choose a Language School in Japan?</h2>
      <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        Immersive Japanese study, part-time work permission (up to 28 hrs/week), and direct progression to Universities or SSW careers
      </p>
      <div class="w-24 h-1 bg-[#ea7a1c] mx-auto mt-6 rounded-full"></div>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <div class="text-center p-6">
        <div class="w-16 h-16 bg-[#EC4724] text-white rounded-full flex items-center justify-center mx-auto mb-4">
          <i data-lucide="calendar-days" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">4 Intakes Every Year</h3>
        <p class="text-gray-600">Flexible January, April, July, and October intakes to match your graduation timeline</p>
      </div>

      <div class="text-center p-6">
        <div class="w-16 h-16 bg-[#5f849a] text-white rounded-full flex items-center justify-center mx-auto mb-4">
          <i data-lucide="graduation-cap" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">University &amp; EJU Prep</h3>
        <p class="text-gray-600">Dedicated JLPT N2/N1 &amp; EJU coaching to enter Japanese Universities or Senmon colleges</p>
      </div>

      <div class="text-center p-6">
        <div class="w-16 h-16 bg-[#ea7a1c] text-white rounded-full flex items-center justify-center mx-auto mb-4">
          <i data-lucide="briefcase" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Part-Time Work Support</h3>
        <p class="text-gray-600">Legal part-time work up to 28 hours/week plus post-graduation career placement</p>
      </div>
    </div>
  </div>
</section>

<!-- Overview & Partner Language Schools -->
<section id="intakes" class="bg-gray-100 py-20">
  <div class="max-w-6xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-14">
      <div class="grid md:grid-cols-2 gap-8 items-center">
        <div>
          <img src="<?php echo esc_url( $overview_img ); ?>"
               alt="Japanese Language School in Japan"
               class="rounded-2xl shadow-md w-full h-72 object-cover" loading="lazy">
        </div>
        <div class="flex flex-col justify-center">
          <h3 class="text-3xl font-bold text-gray-900 mb-4">1 to 2 Year Language Track</h3>
          <p class="text-gray-600 leading-relaxed mb-4">
            Start with beginner Japanese (JLPT N5/NAT 5Q) in Nepal and transition smoothly into accredited Japanese Language Schools across Japan with complete COE &amp; visa documentation support.
          </p>
          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="bg-orange-50/80 border border-orange-100 rounded-xl p-3">
              <strong class="block text-[#EC4724]">April Intake (2 Yrs)</strong>
              <span class="text-gray-600">Apply: Sep – Nov</span>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
              <strong class="block text-[#1D3557]">October Intake (1.5 Yrs)</strong>
              <span class="text-gray-600">Apply: Mar – May</span>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
              <strong class="block text-[#1D3557]">July Intake (1.75 Yrs)</strong>
              <span class="text-gray-600">Apply: Dec – Feb</span>
            </div>
            <div class="bg-orange-50/80 border border-orange-100 rounded-xl p-3">
              <strong class="block text-[#EC4724]">January Intake (1.25 Yrs)</strong>
              <span class="text-gray-600">Apply: Jun – Aug</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Language Course Types (`language_course` CPT) -->
    <div id="course-types" class="mb-4">
      <h3 class="text-3xl font-bold text-gray-900 mb-8 text-center">Course Types &amp; Programs</h3>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $course_query = new WP_Query(
          array(
            'post_type'      => 'language_course',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order date',
            'order'          => 'ASC',
          )
        );
        if ( $course_query->have_posts() ) :
          while ( $course_query->have_posts() ) :
            $course_query->the_post();
            ?>
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#5f849a] flex flex-col justify-between">
              <div>
                <h4 class="font-bold text-gray-900 text-lg mb-2"><?php the_title(); ?></h4>
                <div class="text-sm text-gray-600 leading-relaxed"><?php the_content(); ?></div>
              </div>
            </div>
            <?php
          endwhile;
          wp_reset_postdata();
        else :
          $fallback_courses = array(
            array( 'title' => '1.5–2 Year University Track', 'desc' => 'Comprehensive Japanese + EJU preparation for students aiming to enter Japanese Universities.' ),
            array( 'title' => '1–2 Year Career / Senmon Track', 'desc' => 'Focused JLPT N2 mastery & vocational college admission guidance.' ),
            array( 'title' => 'Business Japanese & Placement', 'desc' => 'Keigo, workplace communication & post-graduation job interview support.' ),
          );
          foreach ( $fallback_courses as $fc ) :
            ?>
            <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#5f849a]">
              <h4 class="font-bold text-gray-900 text-lg mb-2"><?php echo esc_html( $fc['title'] ); ?></h4>
              <p class="text-sm text-gray-600 leading-relaxed"><?php echo esc_html( $fc['desc'] ); ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php get_template_part( 'template-parts/edu-language-classes' ); ?>
<?php get_template_part( 'template-parts/edu-partners-marquee' ); ?>

<!-- CTA Section -->
<section class="bg-white py-20 border-t border-slate-100">
  <div class="max-w-4xl mx-auto px-4 text-center">
    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Ready to Join a Language School in Japan?</h2>
    <p class="text-gray-600 text-lg mb-8">
      Get free intake selection, COE documentation review, and JLPT/NAT classes in Kathmandu
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="bg-[#EC4724] text-white px-8 py-4 rounded-lg font-bold hover:bg-[#d63a19] transition inline-flex items-center justify-center gap-2">
        Apply for Language School
      </a>
      <a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="bg-[#5f849a] text-white px-8 py-4 rounded-lg font-bold hover:bg-[#4a6a7a] transition inline-flex items-center justify-center gap-2">
        <i data-lucide="message-circle" class="w-5 h-5"></i>
        WhatsApp Consultation
      </a>
      <a href="<?php echo esc_url( home_url( '/universities-in-japan/' ) ); ?>" class="bg-[#ea7a1c] text-white px-8 py-4 rounded-lg font-bold hover:bg-[#d66d15] transition inline-flex items-center justify-center gap-2">
        Explore Universities in Japan &rarr;
      </a>
    </div>
  </div>
</section>

<script>if (window.lucide) { lucide.createIcons(); }</script>
<?php get_footer(); ?>
