<?php
/**
 * Template Name: Universities in Japan
 * Description: Dedicated dynamic template for Universities & Colleges in Japan (matching Study in Japan structure).
 *
 * @package khakehashi
 */

get_header();
$study        = function_exists( 'kh_get_study_page_data' ) ? kh_get_study_page_data() : array();
$hero_badge   = kh_get_field( 'univ_page_badge', false, 'Higher Education • Undergraduate • Master’s • Research' );
$hero_heading = kh_get_field( 'univ_page_heading', false, 'Universities in Japan' );
$hero_sub     = kh_get_field( 'univ_page_subheading', false, 'Pursue English-taught or Japanese-taught Bachelor’s, Master’s, and Research degrees at accredited Japanese Universities with scholarship & COE guidance.' );
$overview_img = kh_get_field( 'univ_page_image', false, 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=800' );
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
        Apply for University &rarr;
      </a>
      <a href="https://wa.me/9779768582326?text=Hello%20Khakehashi!%20I%20would%20like%20information%20about%20Universities%20in%20Japan." target="_blank" rel="noopener noreferrer" class="bg-[#5f849a] text-white px-7 py-3.5 rounded-xl font-bold text-sm hover:bg-[#4a6a7a] transition inline-flex items-center justify-center gap-2 shadow-md">
        <i data-lucide="message-circle" class="w-4 h-4"></i>
        WhatsApp Business
      </a>
      <a href="https://wa.me/9779808628698?text=Hello%20Khakehashi!%20I%20would%20like%20counseling%20for%20Universities%20in%20Japan." target="_blank" rel="noopener noreferrer" class="bg-white/15 hover:bg-white/25 text-white border border-white/30 px-6 py-3.5 rounded-xl font-bold text-sm transition inline-flex items-center justify-center gap-2">
        <i data-lucide="phone" class="w-4 h-4"></i>
        Direct Counseling
      </a>
    </div>
    <div class="mt-8 flex flex-wrap justify-center gap-2 text-xs font-bold">
      <a href="#universities" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 transition">Degree Levels</a>
      <a href="#partner-universities" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 transition">Partner Universities</a>
      <a href="#scholarships" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 transition">Scholarships</a>
    </div>
  </div>
</section>

<?php get_template_part( 'template-parts/edu-impact-counters' ); ?>

<!-- Partner Universities & Colleges (Main Showcase — Top Section) -->
<section id="partner-universities" class="bg-gray-100 py-16 border-b border-slate-200">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-8">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-2">Partner Universities &amp; Colleges in Japan</h2>
      <p class="text-gray-600 max-w-2xl mx-auto">Search by university name, course/major (e.g. MBA, Data Science, Tourism), or filter by city.</p>
    </div>
    <?php
    $up_q = new WP_Query(
      array(
        'post_type'      => 'edu_partner',
        'posts_per_page' => 50,
        'post_status'    => 'publish',
        'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
      )
    );
    $univ_partners = array();
    $univ_cities   = array();
    if ( $up_q->have_posts() ) {
      while ( $up_q->have_posts() ) {
        $up_q->the_post();
        $cat  = get_post_meta( get_the_ID(), '_kh_ep_category', true ) ?: 'University';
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
        if ( false !== stripos( $cat, 'university' ) || false !== stripos( $cat, 'college' ) || false !== stripos( $cat, 'vocational' ) ) {
          $univ_partners[] = array(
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
          $univ_cities[ $city ] = true;
        }
      }
      wp_reset_postdata();
    }
    if ( empty( $univ_partners ) ) {
      $univ_partners = array(
        array( 'name' => 'Fukuoka Tech Institute', 'category' => 'University', 'city' => 'Fukuoka', 'program' => 'Engineering & IT', 'intake' => 'April / September', 'duration' => '4 Years', 'url' => '', 'details' => '', 'logo' => '' ),
        array( 'name' => 'Kyoto Career College',   'category' => 'Vocational College', 'city' => 'Kyoto', 'program' => 'Vocational Diploma', 'intake' => 'April', 'duration' => '2 Years', 'url' => '', 'details' => '', 'logo' => '' ),
      );
      $univ_cities = array( 'Fukuoka' => true, 'Kyoto' => true );
    }
    ?>
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mb-7 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
      <div class="flex flex-wrap items-center gap-2" id="khUnivCityFilters">
        <button type="button" data-city="all" class="kh-u-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#EC4724] text-white cursor-pointer">All Cities (<?php echo count( $univ_partners ); ?>)</button>
        <?php foreach ( array_keys( $univ_cities ) as $uc ) : ?>
          <button type="button" data-city="<?php echo esc_attr( strtolower( $uc ) ); ?>" class="kh-u-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer"><?php echo esc_html( $uc ); ?></button>
        <?php endforeach; ?>
      </div>
      <input type="search" id="khUnivSearch" placeholder="Search university, course, or city..." class="w-full sm:w-72 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#EC4724]" />
    </div>

    <div id="khUnivGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ( $univ_partners as $p ) :
        $wa_url = 'https://wa.me/9779768582326?text=' . rawurlencode( 'Hello Khakehashi! I want to apply/inquire about ' . $p['name'] . ' (' . $p['city'] . ').' );
        $search_blob = strtolower( trim( $p['name'] . ' ' . $p['city'] . ' ' . $p['category'] . ' ' . $p['program'] . ' ' . $p['intake'] . ' ' . wp_strip_all_tags( (string) $p['details'] ) ) );
        ?>
        <div class="kh-u-card bg-white rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-200 overflow-hidden flex flex-col justify-between h-full border border-slate-100"
             data-city="<?php echo esc_attr( strtolower( $p['city'] ) ); ?>"
             data-search="<?php echo esc_attr( $search_blob ); ?>">
          <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #1D3557 0%, #3B939B 35%, #E84122 70%, #F07F13 100%);"></div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-start gap-4">
                <?php if ( ! empty( $p['logo'] ) ) : ?>
                  <img src="<?php echo esc_url( $p['logo'] ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" class="w-14 h-14 rounded-xl object-contain bg-slate-50 p-1 shrink-0 border border-slate-100" loading="lazy">
                <?php else : ?>
                  <div class="w-14 h-14 rounded-xl text-white font-extrabold flex items-center justify-center shrink-0 text-xl shadow-sm" style="background: linear-gradient(135deg, #1D3557, #3B939B);">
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
    <div id="khUnivEmpty" class="hidden text-center py-10 mt-4 bg-white rounded-2xl border border-slate-200 text-sm text-slate-600">
      No matching universities found. Try another course, university, or click <strong>All Cities</strong>.
    </div>
    <script>
    (function(){
      var btns = document.querySelectorAll('.kh-u-filter');
      var cards = document.querySelectorAll('.kh-u-card');
      var search = document.getElementById('khUnivSearch');
      var emptyBox = document.getElementById('khUnivEmpty');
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
              ? 'kh-u-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#EC4724] text-white cursor-pointer'
              : 'kh-u-filter px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer';
          });
          filterCards();
        });
      });
      if (search) search.addEventListener('input', filterCards);
    })();
    </script>
  </div>
</section>

<!-- Why Study at a Japanese University -->
<section class="bg-white py-20">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Why Choose a University in Japan?</h2>
      <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        Global degrees, affordable tuition compared to Western countries, and strong post-study work visa pathways
      </p>
      <div class="w-24 h-1 bg-[#ea7a1c] mx-auto mt-6 rounded-full"></div>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <div class="text-center p-6">
        <div class="w-16 h-16 bg-[#5f849a] text-white rounded-full flex items-center justify-center mx-auto mb-4">
          <i data-lucide="award" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Globally Ranked Degrees</h3>
        <p class="text-gray-600">780+ National, Public, and Private universities recognized worldwide</p>
      </div>

      <div class="text-center p-6">
        <div class="w-16 h-16 bg-[#ea7a1c] text-white rounded-full flex items-center justify-center mx-auto mb-4">
          <i data-lucide="globe" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">English &amp; Japanese Tracks</h3>
        <p class="text-gray-600">Apply with IELTS/TOEFL for English-taught degrees or JLPT N2 + EJU for Japanese tracks</p>
      </div>

      <div class="text-center p-6">
        <div class="w-16 h-16 bg-[#5f849a] text-white rounded-full flex items-center justify-center mx-auto mb-4">
          <i data-lucide="piggy-bank" class="w-8 h-8"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Tuition Waivers &amp; MEXT</h3>
        <p class="text-gray-600">30%–100% tuition reductions, JASSO stipends, and MEXT scholarship guidance</p>
      </div>
    </div>
  </div>
</section>

<!-- Higher Education Overview -->
<section id="universities" class="bg-gray-100 py-20">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Japanese Universities &amp; Colleges</h2>
      <p class="text-gray-600 text-lg max-w-3xl mx-auto">
        Pursue Undergraduate, Graduate, or Doctoral degree programs tailored to your career goals
      </p>
      <div class="w-24 h-1 bg-[#ea7a1c] mx-auto mt-6 rounded-full"></div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8 mb-12">
      <div class="grid md:grid-cols-2 gap-8 items-center">
        <div>
          <img src="<?php echo esc_url( $overview_img ); ?>"
               alt="University in Japan"
               class="rounded-2xl shadow-md w-full h-72 object-cover" loading="lazy">
        </div>
        <div class="flex flex-col justify-center">
          <h3 class="text-3xl font-bold text-gray-900 mb-4">Higher Education in Japan</h3>
          <p class="text-gray-600 leading-relaxed mb-4">
            Japan offers diverse programs in IT, Engineering, Business, Hospitality, and Humanities. We guide you from profile evaluation and EJU/IELTS prep to admission and COE approval.
          </p>
          <div class="space-y-3 text-sm">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 bg-[#5f849a] text-white rounded-full flex items-center justify-center shrink-0">
                <i data-lucide="building-2" class="w-4 h-4"></i>
              </div>
              <p class="text-gray-700"><strong>National &amp; Public Universities:</strong> Research-focused with lower tuition fees</p>
            </div>
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 bg-[#ea7a1c] text-white rounded-full flex items-center justify-center shrink-0">
                <i data-lucide="building" class="w-4 h-4"></i>
              </div>
              <p class="text-gray-700"><strong>Private Universities:</strong> Flexible English-taught &amp; Japanese-taught intakes</p>
            </div>
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 bg-[#5f849a] text-white rounded-full flex items-center justify-center shrink-0">
                <i data-lucide="school" class="w-4 h-4"></i>
              </div>
              <p class="text-gray-700"><strong>Post-Study Work Visa:</strong> Strong career placement &amp; work visa pathways after graduation</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Study Levels -->
    <div class="mb-14">
      <h3 class="text-3xl font-bold text-gray-900 mb-8 text-center">Study Levels &amp; Degree Tracks</h3>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#5f849a]">
          <div class="w-12 h-12 bg-[#5f849a] text-white rounded-full flex items-center justify-center mx-auto mb-4">
            <i data-lucide="book" class="w-6 h-6"></i>
          </div>
          <h4 class="font-bold text-gray-900 text-center mb-2">Undergraduate</h4>
          <p class="text-sm text-gray-600 text-center mb-3">4-year Bachelor's degree programs</p>
          <ul class="text-xs text-gray-600 space-y-1">
            <li>• Engineering &amp; IT</li>
            <li>• Business &amp; Economics</li>
            <li>• International Studies</li>
          </ul>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#ea7a1c]">
          <div class="w-12 h-12 bg-[#ea7a1c] text-white rounded-full flex items-center justify-center mx-auto mb-4">
            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
          </div>
          <h4 class="font-bold text-gray-900 text-center mb-2">Graduate (Master's)</h4>
          <p class="text-sm text-gray-600 text-center mb-3">2-year Master's &amp; MBA tracks</p>
          <ul class="text-xs text-gray-600 space-y-1">
            <li>• Computer Science &amp; AI</li>
            <li>• MBA &amp; Management</li>
            <li>• Research Fellowships</li>
          </ul>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#5f849a]">
          <div class="w-12 h-12 bg-[#5f849a] text-white rounded-full flex items-center justify-center mx-auto mb-4">
            <i data-lucide="flask-conical" class="w-6 h-6"></i>
          </div>
          <h4 class="font-bold text-gray-900 text-center mb-2">Research &amp; PhD</h4>
          <p class="text-sm text-gray-600 text-center mb-3">Doctoral &amp; Research Fellowships</p>
          <ul class="text-xs text-gray-600 space-y-1">
            <li>• Engineering &amp; AI Labs</li>
            <li>• MEXT Research Grants</li>
            <li>• Global Faculty Supervision</li>
          </ul>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-[#ea7a1c]">
          <div class="w-12 h-12 bg-[#ea7a1c] text-white rounded-full flex items-center justify-center mx-auto mb-4">
            <i data-lucide="compass" class="w-6 h-6"></i>
          </div>
          <h4 class="font-bold text-gray-900 text-center mb-2">Direct Pathway</h4>
          <p class="text-sm text-gray-600 text-center mb-3">From Nepal or Language School</p>
          <ul class="text-xs text-gray-600 space-y-1">
            <li>• EJU / JLPT N2 Prep</li>
            <li>• Interview Coaching</li>
            <li>• Work Visa Conversion</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Scholarships CPT Showcase -->
<?php
$sch_q = new WP_Query( array( 'post_type' => 'scholarship', 'posts_per_page' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
if ( $sch_q->have_posts() ) : ?>
<section id="scholarships" class="bg-white py-16 border-t border-slate-200">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-10">
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900"><?php echo esc_html( $study['scholarship_heading'] ?? 'Scholarships for Nepali Students' ); ?></h2>
      <p class="mt-2 text-gray-600 max-w-2xl mx-auto"><?php echo esc_html( $study['scholarship_sub'] ?? 'MEXT, JASSO & University tuition reduction opportunities' ); ?></p>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while ( $sch_q->have_posts() ) : $sch_q->the_post(); ?>
        <div class="bg-orange-50/60 rounded-xl border border-orange-200 p-6">
          <h3 class="font-bold text-lg text-gray-900 mb-2"><?php the_title(); ?></h3>
          <div class="text-sm text-gray-700 leading-relaxed"><?php the_content(); ?></div>
        </div>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/edu-partners-marquee' ); ?>

<!-- CTA Section -->
<section class="bg-white py-20 border-t border-slate-100">
  <div class="max-w-4xl mx-auto px-4 text-center">
    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Ready to Apply to a University in Japan?</h2>
    <p class="text-gray-600 text-lg mb-8">
      Book a free profile evaluation for Bachelor’s, Master’s, or Senmon admission in Japan
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="bg-[#EC4724] text-white px-8 py-4 rounded-lg font-bold hover:bg-[#d63a19] transition inline-flex items-center justify-center gap-2">
        Apply for University
      </a>
      <a href="https://wa.me/9779768582326" target="_blank" rel="noopener noreferrer" class="bg-[#5f849a] text-white px-8 py-4 rounded-lg font-bold hover:bg-[#4a6a7a] transition inline-flex items-center justify-center gap-2">
        <i data-lucide="message-circle" class="w-5 h-5"></i>
        WhatsApp Consultation
      </a>
      <a href="<?php echo esc_url( home_url( '/language-schools-in-japan/' ) ); ?>" class="bg-[#ea7a1c] text-white px-8 py-4 rounded-lg font-bold hover:bg-[#d66d15] transition inline-flex items-center justify-center gap-2">
        Explore Language Schools &rarr;
      </a>
    </div>
  </div>
</section>

<script>if (window.lucide) { lucide.createIcons(); }</script>
<?php get_footer(); ?>
