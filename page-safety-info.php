<?php
/**
 * Safety and stakeholder information page template detailing safety pillars, transparency standards, partners, and emergency contacts (slug: "safety-info").
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
include( get_template_directory() . '/headertravel.php' );
$assets = get_template_directory_uri() . '/assets';

$kh_safety_field = static function ( $name, $default = '' ) {
  if ( ! function_exists( 'get_field' ) ) {
    return $default;
  }
  $val = get_field( $name );
  if ( is_string( $val ) ) {
    return trim( $val ) !== '' ? $val : $default;
  }
  return ! empty( $val ) ? $val : $default;
};

$safety_hero_eyebrow   = $kh_safety_field( 'safety_hero_eyebrow', 'Safety & Information' );
$safety_hero_title     = $kh_safety_field( 'safety_hero_title', 'Safety-first planning for <br><span class="text-brand">every journey</span>' );
$safety_hero_desc      = $kh_safety_field( 'safety_hero_desc', 'Clear, transparent information for schools, parents, and students — so every stakeholder can prepare and travel with complete confidence.' );
$safety_hero_image_raw = function_exists( 'get_field' ) ? get_field( 'safety_hero_image' ) : '';
if ( is_array( $safety_hero_image_raw ) && ! empty( $safety_hero_image_raw['url'] ) ) {
  $safety_hero_image = $safety_hero_image_raw['url'];
} elseif ( is_numeric( $safety_hero_image_raw ) ) {
  $safety_hero_image = wp_get_attachment_image_url( (int) $safety_hero_image_raw, 'full' ) ?: ( $assets . '/student-hero2.jpg' );
} elseif ( is_string( $safety_hero_image_raw ) && trim( $safety_hero_image_raw ) !== '' ) {
  $safety_hero_image = $safety_hero_image_raw;
} else {
  $safety_hero_image = $assets . '/student-hero2.jpg';
}
$safety_callout_text    = $kh_safety_field( 'safety_callout_text', 'Confirmed supervision ratios, travel insurance certificates, vetted accommodation and transport details, and 24/7 emergency escalation protocols are provided in writing inside every school’s final pre-departure safety pack.' );
$safety_pillars_heading = $kh_safety_field( 'safety_pillars_heading', 'How we approach safe travel' );
$safety_pillars_sub     = $kh_safety_field( 'safety_pillars_sub', 'Safety is built into every stage of planning. Each pillar below is documented in writing in your school’s tailored pre-departure pack prior to travel.' );
$safety_hotel_title     = $kh_safety_field( 'safety_hotel_title', 'Hotel Standards & Local Japan Coordinators' );
$safety_hotel_desc      = $kh_safety_field( 'safety_hotel_desc', '' );
$safety_payment_title   = $kh_safety_field( 'safety_payment_title', 'Payment Transparency & Clear Milestones' );
$safety_payment_desc    = $kh_safety_field( 'safety_payment_desc', '' );
$safety_checklist_raw   = $kh_safety_field( 'safety_checklist_items', '' );
$safety_emergency_desc  = $kh_safety_field( 'safety_emergency_desc', 'Confirmed 24/7 emergency procedures, local Japan support numbers, and escalation contacts are issued in writing in every school’s pre-departure pack. For safety questions during planning, reach our team directly:' );

$site_contact    = function_exists( 'kh_get_site_contact' ) ? (array) kh_get_site_contact() : array();
$emergency_phone = ! empty( $site_contact['office_phone'] ) ? $site_contact['office_phone'] : '+977 9747533190';
$emergency_email = ! empty( $site_contact['office_email'] ) ? $site_contact['office_email'] : 'info@khakehashi.com';
$whatsapp_number = ! empty( $site_contact['whatsapp_number'] ) ? $site_contact['whatsapp_number'] : '+977 9747533190';
$whatsapp_digits = preg_replace( '/[^0-9]/', '', $whatsapp_number );
$phone_href      = preg_replace( '/[^0-9+]/', '', $emergency_phone );
?>
<div id="primary" class="content-area w-full m-0 p-0">
<main id="main" class="site-main w-full m-0 p-0 kh-page">

  <!-- === SECTION: Hero === -->
  <section class="relative pt-32 pb-20 px-[5%] bg-[#F9FAFB] overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center relative">
      <div>
        <div class="inline-flex items-center gap-3 mb-5">
          <span class="kh-icon-badge"><i class="fa-solid fa-shield-halved text-lg"></i></span>
          <span class="text-brand font-bold uppercase tracking-[3px] text-[11px]"><?php echo esc_html( $safety_hero_eyebrow ); ?></span>
        </div>
        <h1 class="font-playfair font-bold text-navy leading-[1.15] mb-6" style="font-size:clamp(36px,5.5vw,60px);"><?php echo wp_kses_post( $safety_hero_title ); ?></h1>
        <p class="text-[17px] text-muted leading-[1.85] max-w-xl mb-8"><?php echo esc_html( $safety_hero_desc ); ?></p>
        <div class="bg-white border border-brand/20 rounded-2xl p-5 shadow-sm flex items-start gap-4">
          <div class="w-10 h-10 rounded-xl bg-brand/10 flex items-center justify-center shrink-0 mt-0.5">
            <i class="fa-solid fa-file-shield text-brand text-base"></i>
          </div>
          <div class="text-[13.5px] text-navy/85 leading-[1.7]">
            <strong class="text-navy font-semibold block mb-1">Written Safety Documentation for Every School Group</strong>
            <?php echo esc_html( $safety_callout_text ); ?>
          </div>
        </div>
      </div>
      <div class="relative">
        <img src="<?php echo esc_url( $safety_hero_image ); ?>" alt="Students on a supervised educational tour in Japan" class="w-full h-[300px] sm:h-[380px] lg:h-[460px] object-cover rounded-3xl shadow-[0_25px_80px_rgba(13,34,64,0.2)] transform transition-transform duration-500 hover:scale-[1.02]">
      </div>
    </div>
  </section>

  <!-- === SECTION: Information by Audience === -->
  <section class="py-16 md:py-24 px-[5%] bg-white">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12 md:mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">For Everyone Involved</p>
        <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,52px);">Information by audience</h2>
        <p class="text-muted mt-3 max-w-2xl mx-auto leading-[1.75]">Every school tour involves teachers, families, and students. We organize our documentation so each group gets clear, practical answers ahead of departure.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $audiences = [
          [
            'icon'  => 'fa-school',
            'title' => 'For Schools & Teachers',
            'desc'  => 'Structured planning support, curriculum alignment, and end-to-end group coordination for faculty leaders.',
            'items' => [
              'Educational objectives & curriculum fit',
              'Custom itinerary & group sizing',
              'Transparent budget & payment terms',
              'Teacher & escort coordination plan',
              'Written proposal & school approval pack',
              'Dedicated teacher workshop & faculty exchange options',
            ],
          ],
          [
            'icon'  => 'fa-people-roof',
            'title' => 'For Parents & Guardians',
            'desc'  => 'Clear, upfront answers about daily schedules, adult supervision, costs, and how we stay in touch.',
            'items' => [
              'Full itinerary & supervision plan',
              'Vetted accommodation & meal arrangements',
              'Transparent costs & clear inclusions',
              'Visa & travel document guidance',
              'Medical, dietary & emergency communication',
              'Practical pre-departure packing list',
            ],
          ],
          [
            'icon'  => 'fa-user-graduate',
            'title' => 'For Students',
            'desc'  => 'Practical preparation so students feel confident, respectful, and ready to get the most from Japan.',
            'items' => [
              'Pre-departure orientation session',
              'Japanese cultural etiquette & customs',
              'Group conduct & teamwork expectations',
              'Daily reflection & learning activities',
            ],
          ],
        ];
        foreach ($audiences as $a): ?>
        <div class="kh-card p-7 flex flex-col">
          <div class="kh-icon-badge w-12 h-12 mb-5">
            <i class="fa-solid <?php echo esc_attr($a['icon']); ?> text-xl"></i>
          </div>
          <h3 class="font-playfair text-[22px] text-navy font-semibold mb-3"><?php echo esc_html($a['title']); ?></h3>
          <p class="text-[14px] text-muted leading-[1.7] mb-5"><?php echo esc_html($a['desc']); ?></p>
          <ul class="space-y-2.5 text-[13.5px] text-navy/85 mt-auto">
            <?php foreach ($a['items'] as $item): ?>
            <li class="flex items-start gap-3">
              <i class="fa-solid fa-check text-brand mt-1 shrink-0 text-xs"></i>
              <span><?php echo esc_html($item); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Six Safety Pillars === -->
  <section class="py-16 md:py-24 px-[5%] bg-offwhite">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12 md:mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Safety Pillars</p>
        <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,52px);"><?php echo esc_html( $safety_pillars_heading ); ?></h2>
        <p class="text-muted mt-3 max-w-2xl mx-auto leading-[1.75]"><?php echo esc_html( $safety_pillars_sub ); ?></p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $pillars = [
          ['fa-clipboard-check', 'Pre-Trip Briefing', 'Structured orientation sessions for students, parents, and accompanying teachers covering schedules, safety rules, and cultural expectations before departure.'],
          ['fa-user-shield', 'Supervision & Chaperones', 'Clear adult supervision structure pairing school faculty escorts with tour coordination, with confirmed ratios documented in your final tour pack.'],
          ['fa-bus', 'Transport & Accommodation', 'Carefully vetted, student-appropriate hotels and reliable local transport partners selected for safety, accessibility, and convenience.'],
          ['fa-kit-medical', 'Medical & Emergency', 'Documented emergency response protocols, medical and dietary intake forms collected in advance, and clear local hospital and support contacts.'],
          ['fa-file-shield', 'Insurance & Documents', 'Comprehensive travel insurance verification, signed parental consent forms, and passport and visa readiness checks completed prior to travel.'],
          ['fa-phone-volume', 'Parent & School Communication', 'Defined communication channels and scheduled check-ins so school administrators and families stay informed throughout the journey.'],
        ];
        foreach ($pillars as $p): ?>
        <div class="kh-card p-7">
          <div class="kh-icon-badge w-12 h-12 mb-5">
            <i class="fa-solid <?php echo esc_attr($p[0]); ?> text-xl"></i>
          </div>
          <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2.5"><?php echo esc_html($p[1]); ?></h3>
          <p class="text-[14px] text-muted leading-[1.7]"><?php echo esc_html($p[2]); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Transparency Standards (Hotels & Payments) === -->
  <section id="transparency-standards" class="py-16 md:py-24 px-[5%] bg-white scroll-mt-24">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12 md:mb-14">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Transparency &amp; Accountability</p>
        <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,48px);">Verifiable stays &amp; clear financial terms</h2>
        <p class="text-muted mt-3 max-w-2xl mx-auto leading-[1.75]">Every hotel arrangement, local coordinator contact, and per-student cost breakdown is documented in writing so schools and parents can verify details independently.</p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        <!-- Left Card: Hotel Standards & Local Japan Coordinators -->
        <div class="kh-card p-8 flex flex-col">
          <div class="kh-icon-badge w-12 h-12 mb-5">
            <i class="fa-solid fa-hotel text-xl"></i>
          </div>
          <h3 class="font-playfair text-[22px] text-navy font-semibold mb-4"><?php echo esc_html( $safety_hotel_title ); ?></h3>
          <?php if ( $safety_hotel_desc !== '' ) : ?>
            <div class="space-y-3 text-[14px] text-navy/85 leading-[1.7] mt-1">
              <?php echo wp_kses_post( wpautop( $safety_hotel_desc ) ); ?>
            </div>
          <?php else : ?>
            <ul class="space-y-4 text-[14px] text-navy/85 leading-[1.7] mt-1">
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-check text-brand mt-1.5 shrink-0 text-xs"></i>
                <span>Vetted, student-friendly hotels in safe, well-connected Japanese neighbourhoods with separate student and teacher rooming.</span>
              </li>
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-check text-brand mt-1.5 shrink-0 text-xs"></i>
                <span><strong class="text-navy font-semibold">Parent Cross-Check:</strong> Exact hotel names, addresses, official websites, and contact numbers are provided in writing inside every school&rsquo;s pre-departure pack so parents can verify each stay independently.</span>
              </li>
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-check text-brand mt-1.5 shrink-0 text-xs"></i>
                <span><strong class="text-navy font-semibold">Local Japan Coordinators:</strong> On-ground Japan-based coordinators manage check-ins, transport handoffs, and daily logistics alongside accompanying school teachers — ensuring responsive local accountability throughout the tour.</span>
              </li>
            </ul>
          <?php endif; ?>
        </div>

        <!-- Right Card: Payment Transparency & Clear Milestones -->
        <div class="kh-card p-8 flex flex-col">
          <div class="kh-icon-badge w-12 h-12 mb-5">
            <i class="fa-solid fa-file-invoice-dollar text-xl"></i>
          </div>
          <h3 class="font-playfair text-[22px] text-navy font-semibold mb-4"><?php echo esc_html( $safety_payment_title ); ?></h3>
          <?php if ( $safety_payment_desc !== '' ) : ?>
            <div class="space-y-3 text-[14px] text-navy/85 leading-[1.7] mt-1">
              <?php echo wp_kses_post( wpautop( $safety_payment_desc ) ); ?>
            </div>
          <?php else : ?>
            <ul class="space-y-4 text-[14px] text-navy/85 leading-[1.7] mt-1">
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-check text-brand mt-1.5 shrink-0 text-xs"></i>
                <span><strong class="text-navy font-semibold">Itemised Per-Student Quotation:</strong> Line-by-line breakdown of flights, hotels, transport, meals, learning visits, and exclusions before commitment.</span>
              </li>
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-check text-brand mt-1.5 shrink-0 text-xs"></i>
                <span><strong class="text-navy font-semibold">Staged Milestone Payments:</strong> Clear, documented payment stages with official receipts and written cancellation/refund terms agreed upfront.</span>
              </li>
              <li class="flex items-start gap-3">
                <i class="fa-solid fa-check text-brand mt-1.5 shrink-0 text-xs"></i>
                <span><strong class="text-navy font-semibold">No Hidden Charges:</strong> Optional personal expenses or add-ons are clearly separated so school boards and parents have complete financial clarity.</span>
              </li>
            </ul>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- === SECTION: Verified Partners Directory === -->
  <?php get_template_part( 'template-parts/partners-directory', null, array( 'bg_class' => 'bg-offwhite', 'section_id' => 'verified-partners' ) ); ?>

  <!-- === SECTION: Pre-Departure Checklist & Emergency Support === -->
  <section class="py-16 md:py-24 px-[5%] bg-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
      <div class="bg-offwhite rounded-3xl p-8 md:p-10 border border-navy/[0.06] flex flex-col">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Before You Travel</p>
        <h2 class="font-playfair text-navy font-bold mb-3" style="font-size:clamp(24px,3.5vw,36px);">Pre-departure preparation checklist</h2>
        <p class="text-[14px] text-muted leading-[1.7] mb-6">Every participating school and family completes these key readiness steps ahead of departure.</p>
        <div class="space-y-3 mt-auto">
          <?php
          $default_checks = [
            'Valid passport and Japanese visa requirements verified well in advance',
            'Signed parent/guardian consent and student conduct forms completed',
            'Medical, allergy, and dietary information shared securely with coordinators',
            'Travel insurance coverage confirmed with written policy details on file',
            'Emergency contact tree shared with school leadership and families',
            'Pre-departure packing and Japanese cultural etiquette briefing completed',
          ];
          $custom_checks = [];
          if ( is_string( $safety_checklist_raw ) && trim( $safety_checklist_raw ) !== '' ) {
            $lines = preg_split( '/\r\n|\r|\n/', $safety_checklist_raw );
            if ( is_array( $lines ) ) {
              $custom_checks = array_values(
                array_filter(
                  array_map( 'trim', $lines ),
                  static function ( $line ) {
                    return $line !== '';
                  }
                )
              );
            }
          }
          $checks = ! empty( $custom_checks ) ? $custom_checks : $default_checks;
          foreach ($checks as $c): ?>
          <div class="flex items-start gap-3 bg-white rounded-xl px-4 py-3 border border-navy/[0.05] shadow-[0_1px_2px_rgba(13,34,64,0.03)]">
            <i class="fa-solid fa-circle-check text-brand mt-0.5 shrink-0"></i>
            <span class="text-[13.5px] text-navy/85 leading-[1.55]"><?php echo esc_html($c); ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="bg-navy rounded-3xl p-8 md:p-10 text-white flex flex-col justify-between shadow-[0_20px_60px_rgba(13,34,64,0.18)]">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand-light mb-3">Support &amp; Enquiries</p>
          <h2 class="font-playfair font-bold mb-4 text-white" style="font-size:clamp(24px,3.5vw,36px);">Emergency &amp; support contact</h2>
          <p class="text-white/75 text-[15px] leading-[1.85] mb-8"><?php echo esc_html( $safety_emergency_desc ); ?></p>
          <div class="space-y-4 mb-8">
            <div class="flex items-center gap-4">
              <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-phone text-brand-light" aria-hidden="true"></i>
              </div>
              <div>
                <div class="text-xs uppercase tracking-wider text-white/60">Phone</div>
                <a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>" class="font-semibold text-[15px] text-white hover:text-brand-light transition-colors no-underline"><?php echo esc_html( $emergency_phone ); ?></a>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-envelope text-brand-light" aria-hidden="true"></i>
              </div>
              <div>
                <div class="text-xs uppercase tracking-wider text-white/60">Email</div>
                <a href="<?php echo esc_url( 'mailto:' . $emergency_email ); ?>" class="font-semibold text-[15px] text-white hover:text-brand-light transition-colors no-underline"><?php echo esc_html( $emergency_email ); ?></a>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                <i class="fa-brands fa-whatsapp text-brand-light text-lg" aria-hidden="true"></i>
              </div>
              <div>
                <div class="text-xs uppercase tracking-wider text-white/60">WhatsApp</div>
                <a href="<?php echo esc_url( 'https://wa.me/' . $whatsapp_digits ); ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-[15px] text-white hover:text-brand-light transition-colors no-underline">Available on <?php echo esc_html( $whatsapp_number ); ?></a>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap gap-3">
          <a href="<?php echo esc_url(home_url('/travel-contact/')); ?>" class="kh-btn bg-white text-navy hover:bg-brand hover:text-white">Contact Our Team <i class="fa-solid fa-arrow-right text-sm"></i></a>
          <a href="<?php echo esc_url(home_url('/resources/#faq')); ?>" class="kh-btn border border-white/25 text-white hover:bg-white/10">Read Safety FAQs</a>
        </div>
      </div>
    </div>
  </section>

</main>
</div>
<?php get_footer('travel'); ?>
