<?php
/**
 * Guided tour planning page template featuring the 4-step planning pathway, preparation checklist, and proposal request form (slug: "plan-your-tour").
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
include( get_template_directory() . '/headertravel.php' );
$assets = get_template_directory_uri() . '/assets';
$selected_dest = isset($_GET['dest']) ? sanitize_text_field(wp_unslash($_GET['dest'])) : '';
$booking_sent  = isset($_GET['booking']) && $_GET['booking'] === 'success';
$booking_error = isset($_GET['booking']) && $_GET['booking'] === 'error';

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

$plan_hero_eyebrow  = $kh_field( 'plan_hero_eyebrow', 'Plan Your Tour' );
$plan_hero_title    = $kh_field( 'plan_hero_title', 'Plan with clarity, <br><span class="text-brand">travel with confidence</span>' );
$plan_hero_desc     = $kh_field( 'plan_hero_desc', 'A simple, guided planning process for schools, parents and student groups — from first idea to a tailored educational tour proposal.' );
$plan_hero_img_raw  = function_exists( 'get_field' ) ? get_field( 'plan_hero_image' ) : '';
if ( is_array( $plan_hero_img_raw ) && ! empty( $plan_hero_img_raw['url'] ) ) {
  $plan_hero_image = $plan_hero_img_raw['url'];
} elseif ( is_string( $plan_hero_img_raw ) && trim( $plan_hero_img_raw ) !== '' ) {
  $plan_hero_image = trim( $plan_hero_img_raw );
} else {
  $plan_hero_image = $assets . '/kyoto-hero.jpg';
}
$plan_steps_heading = $kh_field( 'plan_steps_heading', 'Four steps to your proposal' );
$plan_prep_heading  = $kh_field( 'plan_prep_heading', 'What to prepare' );
$plan_prep_desc     = $kh_field( 'plan_prep_desc', 'You don’t need every detail now. Share what you know, and we’ll help shape the rest.' );
$plan_form_heading  = $kh_field( 'plan_form_heading', 'Tell us about your trip' );
?>
<div id="primary" class="content-area w-full m-0 p-0">
<main id="main" class="site-main w-full m-0 p-0 kh-page">

  <!-- === SECTION: Hero === -->
  <section class="relative pt-32 pb-20 px-[5%] bg-offwhite overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center relative">
      <div>
        <div class="inline-flex items-center gap-3 mb-5">
          <span class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0"><i class="fa-solid fa-map-location-dot"></i></span>
          <span class="text-brand font-bold uppercase tracking-[3px] text-[11px]"><?php echo esc_html( $plan_hero_eyebrow ); ?></span>
        </div>
        <h1 class="font-playfair font-bold text-navy leading-[1.15] mb-6" style="font-size:clamp(36px,5.5vw,60px);"><?php echo wp_kses_post( $plan_hero_title ); ?></h1>
        <p class="text-[17px] text-muted leading-[1.85] max-w-xl mb-8"><?php echo esc_html( $plan_hero_desc ); ?></p>
        <div class="flex flex-wrap gap-3">
          <a href="#proposal-form" class="kh-btn kh-btn-primary">Start Planning <i class="fa-solid fa-arrow-down text-sm ml-1"></i></a>
          <a href="<?php echo esc_url(home_url('/destinations/')); ?>" class="kh-btn kh-btn-secondary">Explore Destinations</a>
        </div>
      </div>
      <div class="relative pb-6 lg:pb-0">
        <div class="relative h-[300px] sm:h-[380px] lg:h-[460px] rounded-3xl overflow-hidden shadow-[0_25px_80px_rgba(13,34,64,0.18)]">
          <img src="<?php echo esc_url( $plan_hero_image ); ?>" alt="Kyoto educational tour destination" class="w-full h-full object-cover transform transition-transform duration-500 hover:scale-[1.02]">
          <div class="absolute inset-0 bg-gradient-to-t from-navy/45 via-navy/15 to-transparent"></div>
        </div>
        <div class="absolute bottom-0 left-4 sm:-bottom-5 sm:-left-5 z-10 bg-white/95 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-navy/[0.08]">
          <div class="text-[11px] uppercase tracking-[2px] text-brand font-bold mb-1">Kyoto</div>
          <div class="font-playfair text-xl text-navy font-semibold">7&#8209;day sample</div>
        </div>
      </div>
    </div>
  </section>

  <!-- === SECTION: 4-Step Planning Pathway === -->
  <section class="py-16 md:py-24 px-[5%] bg-white">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-12">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Simple Process</p>
        <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(28px,4.5vw,48px);"><?php echo esc_html( $plan_steps_heading ); ?></h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $steps = [
          ['fa-map','1. Explore','Browse destinations and sample itineraries to find the right fit.', home_url('/destinations/')],
          ['fa-file-signature','2. Share details','Tell us your group, dates, goals and preferences in the form below.', '#proposal-form'],
          ['fa-file-invoice-dollar','3. Receive proposal','We prepare a tailored itinerary and itemised quotation.', '#proposal-form'],
          ['fa-suitcase-rolling','4. Prepare & travel','Confirm details, prepare documents and travel with support.', home_url('/safety-info/')],
        ];
        foreach ($steps as $s):
          $step_href = isset($s[3]) && $s[3] !== '' ? $s[3] : '#proposal-form';
        ?>
        <a href="<?php echo esc_url($step_href); ?>" class="kh-card p-7 block no-underline">
          <div class="kh-icon-badge mb-5"><i class="fa-solid <?php echo esc_attr($s[0]); ?> text-lg"></i></div>
          <h3 class="font-playfair text-[20px] text-navy font-semibold mb-2"><?php echo esc_html($s[1]); ?></h3>
          <p class="text-[14px] text-muted leading-[1.7]"><?php echo esc_html($s[2]); ?></p>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- === SECTION: Preparation Guide & Proposal Form === -->
  <section id="proposal-form" class="py-16 md:py-24 px-[5%] bg-offwhite scroll-mt-24">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
      <!-- Left: what to prepare -->
      <div class="lg:col-span-5">
        <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-3">Before you submit</p>
        <h2 class="font-playfair text-navy font-bold mb-4" style="font-size:clamp(26px,3.5vw,38px);"><?php echo esc_html( $plan_prep_heading ); ?></h2>
        <p class="text-muted leading-[1.8] mb-7"><?php echo esc_html( $plan_prep_desc ); ?></p>
        <div class="space-y-3.5">
          <?php
          $prep = [
            ['fa-users','Group details','Student count, grade/age range, teachers and chaperones.'],
            ['fa-calendar-days','Dates & duration','Preferred travel window, flexibility and number of days.'],
            ['fa-wallet','Budget range','Approximate budget per person.'],
            ['fa-hotel','Accommodation','Arranged by Khakehashi, by your school, or undecided.'],
            ['fa-utensils','Dietary & needs','Allergies, dietary requirements, accessibility or special support.'],
            ['fa-passport','Documents','Passport and visa readiness and any questions.'],
          ];
          foreach ($prep as $p): ?>
          <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-navy/[0.06] shadow-[0_2px_10px_rgba(13,34,64,0.03)]">
            <div class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0"><i class="fa-solid <?php echo esc_attr($p[0]); ?>"></i></div>
            <div>
              <h3 class="font-semibold text-navy text-[14px] mb-0.5"><?php echo esc_html($p[1]); ?></h3>
              <p class="text-[13px] text-muted leading-[1.6]"><?php echo esc_html($p[2]); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Slim Transparency Callout -->
        <div class="mt-6 p-5 rounded-2xl bg-white border border-brand/20 shadow-[0_2px_10px_rgba(13,34,64,0.03)]">
          <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[2px] text-brand mb-2.5">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Transparency Guarantee</span>
          </div>
          <p class="text-[13px] text-navy/85 leading-[1.65] font-medium mb-3">
            Itemised Quotation Upfront &middot; Staged Milestone Payments &middot; Verifiable Hotel Details
          </p>
          <a href="<?php echo esc_url(home_url('/safety-info/#transparency-standards')); ?>" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand hover:text-navy transition-colors no-underline">
            Review our transparency standards <i class="fa-solid fa-arrow-right text-[11px]"></i>
          </a>
        </div>
      </div>

      <!-- Right: form -->
      <div class="lg:col-span-7">
        <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(13,34,64,0.08)] border border-navy/[0.06] p-6 md:p-10">
          <?php if ($booking_sent): ?>
            <div role="status" aria-live="polite" class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-2xl flex items-start gap-3">
              <i class="fa-solid fa-circle-check text-green-600 mt-0.5"></i>
              <div>
                <p class="font-bold">Proposal request received.</p>
                <p class="text-sm">Our team will review your details and get back to you.</p>
              </div>
            </div>
          <?php elseif ($booking_error): ?>
            <div role="alert" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl flex items-start gap-3">
              <i class="fa-solid fa-circle-exclamation text-red-600 mt-0.5"></i>
              <div>
                <p class="font-bold">Unable to submit your request.</p>
                <p class="text-sm">Please complete all required fields with a valid email address and try again.</p>
              </div>
            </div>
          <?php endif; ?>
          <div class="mb-7">
            <p class="text-[11px] font-bold uppercase tracking-[3px] text-brand mb-2">Request a proposal</p>
            <h2 class="font-playfair text-navy font-bold" style="font-size:clamp(24px,3vw,34px);"><?php echo esc_html( $plan_form_heading ); ?></h2>
          </div>
          <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="space-y-5">
            <input type="hidden" name="action" value="b2b_travel_booking">
            <?php wp_nonce_field('b2b_booking_nonce', 'booking_nonce'); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex flex-col gap-2">
                <label for="pyt_company_name" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">School / Organisation *</label>
                <input id="pyt_company_name" type="text" name="company_name" autocomplete="organization" required class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
              <div class="flex flex-col gap-2">
                <label for="pyt_designation" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Your Role *</label>
                <input id="pyt_designation" type="text" name="designation" required placeholder="Teacher / Parent / Coordinator" class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div class="flex flex-col gap-2">
                <label for="pyt_contact_name" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Full Name *</label>
                <input id="pyt_contact_name" type="text" name="contact_name" autocomplete="name" required class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
              <div class="flex flex-col gap-2">
                <label for="pyt_work_email" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Email *</label>
                <input id="pyt_work_email" type="email" name="work_email" autocomplete="email" required class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
              <div class="flex flex-col gap-2">
                <label for="pyt_phone" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Phone / WhatsApp *</label>
                <input id="pyt_phone" type="tel" name="phone" autocomplete="tel" required class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex flex-col gap-2">
                <label for="pyt_travel_purpose" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Tour Purpose *</label>
                <select id="pyt_travel_purpose" name="travel_purpose" required class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                  <option value="">Select...</option>
                  <option value="Educational Tour">Educational Tour (School/College)</option>
                  <option value="School Exchange">School Exchange / Cultural Learning</option>
                  <option value="Teacher Workshop / Faculty Exchange">Teacher Workshop / Faculty Exchange</option>
                  <option value="Student Group Tour">Student Group Tour</option>
                  <option value="Custom Group Tour">Custom Group Tour</option>
                </select>
              </div>
              <div class="flex flex-col gap-2">
                <label for="pyt_group_size" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Estimated Group Size *</label>
                <input id="pyt_group_size" type="number" name="group_size" min="1" required placeholder="e.g., 25" class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex flex-col gap-2">
                <label for="pyt_grades" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Grade / Age Group</label>
                <select id="pyt_grades" name="grades" class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                  <option value="">Select grade / age group...</option>
                  <option value="Grades 8–10">Grades 8–10</option>
                  <option value="Grades 11–12">Grades 11–12</option>
                  <option value="Grades 8–12 Mixed">Grades 8–12 Mixed</option>
                  <option value="College / University">College / University</option>
                  <option value="Teachers / Educators">Teachers / Educators</option>
                  <option value="Family / Corporate">Family / Corporate</option>
                </select>
              </div>
              <div class="flex flex-col gap-2">
                <label for="pyt_duration" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Preferred Duration</label>
                <select id="pyt_duration" name="duration" class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                  <option value="">Select duration...</option>
                  <option value="5–6 Days">5–6 Days</option>
                  <option value="7–8 Days">7–8 Days</option>
                  <option value="9–10 Days">9–10 Days</option>
                  <option value="Custom Duration">Custom Duration</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex flex-col gap-2">
                <label for="pyt_destination" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Preferred Destination</label>
                <select id="pyt_destination" name="destination" class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                  <option value="Not Decided">Not decided yet</option>
                  <?php $dq = new WP_Query(array('post_type'=>'destination','posts_per_page'=>100,'orderby'=>'title','order'=>'ASC','no_found_rows'=>true,'update_post_meta_cache'=>false,'update_post_term_cache'=>false));
                  while($dq->have_posts()): $dq->the_post(); $t=get_the_title(); ?>
                    <option value="<?php echo esc_attr($t); ?>" <?php selected($t,$selected_dest); ?>><?php echo esc_html($t); ?></option>
                  <?php endwhile; wp_reset_postdata(); ?>
                </select>
              </div>
              <div class="flex flex-col gap-2">
                <label for="pyt_travel_date" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Tentative Travel Date</label>
                <input id="pyt_travel_date" type="date" name="travel_date" class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
              </div>
            </div>

            <fieldset class="border-0 p-0 m-0 flex flex-col gap-2.5">
              <legend class="text-[11px] font-bold text-navy/70 uppercase tracking-widest mb-2.5">Learning Interests</legend>
              <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                <?php
                $learning_interests = [
                  'School Exchange',
                  'Science & Tech',
                  'Culture & Traditions',
                  'Industry & Careers',
                  'History & Society',
                  'Community & Daily Life',
                  'Teacher Workshop & Pedagogy',
                ];
                foreach ($learning_interests as $idx => $interest):
                  $interest_id = 'pyt_interest_' . (int) $idx;
                ?>
                <label for="<?php echo esc_attr($interest_id); ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-offwhite border border-navy/10 cursor-pointer hover:border-brand/40 transition-all text-[13px] text-navy font-medium select-none">
                  <input id="<?php echo esc_attr($interest_id); ?>" type="checkbox" name="learning_interests[]" value="<?php echo esc_attr($interest); ?>" class="w-4 h-4 rounded border-navy/25 text-brand accent-[#2a6db5] focus:ring-brand/25 shrink-0">
                  <span><?php echo esc_html($interest); ?></span>
                </label>
                <?php endforeach; ?>
              </div>
            </fieldset>

            <div class="flex flex-col gap-2">
              <label for="pyt_requirements" class="text-[11px] font-bold text-navy/70 uppercase tracking-widest">Planning Details</label>
              <textarea id="pyt_requirements" name="requirements" rows="4" placeholder="Budget range, accommodation preference (arranged by us / by your school), dietary/allergy/accessibility needs, learning goals or questions..." class="w-full px-4 py-3.5 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all"></textarea>
            </div>

            <div class="pt-4 border-t border-navy/[0.06] flex flex-col md:flex-row items-center justify-between gap-4">
              <p class="text-[12px] text-muted max-w-sm leading-relaxed">Information is used strictly to prepare your educational tour proposal.</p>
              <div class="flex flex-col items-center md:items-end gap-2 w-full md:w-auto">
                <button type="submit" class="kh-btn kh-btn-primary w-full md:w-auto">Request Proposal <i class="fa-solid fa-arrow-right ml-1"></i></button>
                <p class="text-[12px] text-muted text-center md:text-right">We typically respond within 24 hours &middot; Free, no-obligation school proposal.</p>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

</main>
</div>
<?php get_footer('travel'); ?>