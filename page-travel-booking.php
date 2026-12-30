<?php
/**
 * Template Name: Educational Tour Booking Portal
 * Dedicated tour proposal and booking request portal with multi-step school, contact, and itinerary details form.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
$selected_dest  = isset($_GET['dest']) ? sanitize_text_field(wp_unslash($_GET['dest'])) : ( isset($_GET['package']) ? sanitize_text_field(wp_unslash($_GET['package'])) : '' );
$selected_price = isset($_GET['price']) ? sanitize_text_field(wp_unslash($_GET['price'])) : '';
$booking_sent   = isset($_GET['booking']) && $_GET['booking'] === 'success';
$booking_error  = isset($_GET['booking']) && $_GET['booking'] === 'error';
include( get_template_directory() . '/headertravel.php' );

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

$book_hero_eyebrow = $kh_field( 'book_hero_eyebrow', 'Educational Tours' );
$book_hero_title   = $kh_field( 'book_hero_title', 'Request a Tour Proposal' );
$book_hero_desc    = $kh_field( 'book_hero_desc', 'Plan a safe, meaningful educational journey to Japan for your school, college, family or group. Share your details below and our team will prepare a tailored proposal.' );

// Resolve matched Destination post & Featured Image when arriving from a destination page (?dest=Hokkaido).
$selected_dest_img  = '';
$selected_dest_post = null;
if ( ! empty( $selected_dest ) ) {
    $dest_lookup = get_posts( array(
        'post_type'      => 'destination',
        'post_status'    => 'publish',
        'posts_per_page' => 50,
        'no_found_rows'  => true,
    ) );
    foreach ( $dest_lookup as $dp ) {
        if ( strcasecmp( $dp->post_title, $selected_dest ) === 0 || strcasecmp( $dp->post_name, sanitize_title( $selected_dest ) ) === 0 ) {
            $selected_dest_post = $dp;
            $selected_dest      = $dp->post_title;
            $selected_dest_img  = get_the_post_thumbnail_url( $dp->ID, 'full' );
            break;
        }
    }
}
?>

<div id="primary" class="content-area w-full m-0 p-0 bg-offwhite">
    <main id="main" class="site-main w-full m-0 p-0 kh-page">

        <!-- === SECTION: Hero (Dynamic Destination Image & Title when pre-selected) === -->
        <section class="relative pt-32 pb-20 px-[5%] bg-navy overflow-hidden">
            <?php if ( ! empty( $selected_dest_img ) ) : ?>
                <img src="<?php echo esc_url( $selected_dest_img ); ?>" alt="<?php echo esc_attr( $selected_dest . ' — Japan educational tour' ); ?>" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-b from-navy/85 via-navy/75 to-navy/90"></div>
            <?php else : ?>
                <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(circle at 20% 20%, #fff 1px, transparent 1px); background-size: 28px 28px;"></div>
            <?php endif; ?>
            <div class="relative max-w-5xl mx-auto text-center">
                <div class="inline-flex items-center gap-3 mb-5 justify-center">
                    <span class="w-8 h-[1px] bg-brand-light"></span>
                    <span class="text-brand-light font-bold uppercase tracking-[3px] text-[10px]">
                        <?php echo esc_html( ! empty( $selected_dest ) ? 'Selected Tour Programme' : $book_hero_eyebrow ); ?>
                    </span>
                    <span class="w-8 h-[1px] bg-brand-light"></span>
                </div>
                <h1 class="font-playfair text-white font-bold leading-[1.12] tracking-[-0.5px] mb-5" style="font-size: clamp(34px,5.5vw,58px);">
                    <?php echo esc_html( ! empty( $selected_dest ) ? $selected_dest . ' — Tour Proposal' : $book_hero_title ); ?>
                </h1>
                <p class="text-white/80 max-w-2xl mx-auto text-[15px] md:text-[17px] leading-[1.8] font-light">
                    <?php
                    if ( ! empty( $selected_dest ) ) {
                        echo esc_html( 'Share your school, group size, and preferred dates below — our team will prepare an itemised ' . $selected_dest . ' educational tour proposal within 24 hours.' );
                    } else {
                        echo esc_html( $book_hero_desc );
                    }
                    ?>
                </p>
            </div>
        </section>

        <!-- === SECTION: Tour Proposal Request Form === -->
        <section class="py-16 md:py-24 px-[5%]">
            <div class="max-w-5xl mx-auto">
                <?php if ( $booking_sent ) : ?>
                    <div role="status" aria-live="polite" class="mb-8 p-5 bg-green-50 border border-green-200 text-green-800 rounded-2xl flex items-start gap-3">
                        <i class="fa-solid fa-circle-check text-green-600 mt-0.5"></i>
                        <div>
                            <p class="font-bold">Proposal request received.</p>
                            <p class="text-sm text-green-700">Thank you for contacting Khakehashi. Our team will review your details and get back to you with a custom proposal.</p>
                        </div>
                    </div>
                <?php elseif ( $booking_error ) : ?>
                    <div role="alert" class="mb-8 p-5 bg-red-50 border border-red-200 text-red-800 rounded-2xl flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-600 mt-0.5"></i>
                        <div>
                            <p class="font-bold">Unable to submit your request.</p>
                            <p class="text-sm text-red-700">Please complete all required fields with a valid email address and try again.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(13,34,64,0.08)] overflow-hidden border border-navy/[0.06]">
                    <?php if ( ! empty( $selected_dest ) ) : ?>
                        <div class="bg-navy text-white px-6 md:px-12 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-brand/25 text-brand-light flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[2px] text-brand-light">Selected Tour Programme</p>
                                    <p class="font-playfair text-lg font-bold text-white leading-snug">
                                        <?php echo esc_html( $selected_dest ); ?>
                                        <span class="font-dm text-xs font-normal text-white/70 ml-2">— Itinerary &amp; proposal will be tailored for this destination</span>
                                    </p>
                                </div>
                            </div>
                            <a href="#bk_destination_wrap" class="text-xs font-semibold text-brand-light hover:text-white transition-colors no-underline shrink-0">
                                Change below <i class="fa-solid fa-arrow-down text-[10px] ml-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="p-6 md:p-12">
                        <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" class="space-y-10">
                            <input type="hidden" name="action" value="b2b_travel_booking">
                            <?php wp_nonce_field('b2b_booking_nonce', 'booking_nonce'); ?>

                            <!-- Section 1 -->
                            <div>
                                <div class="flex items-center gap-3.5 mb-6">
                                    <span class="w-11 h-11 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0"><i class="fa-solid fa-school"></i></span>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-[2px] text-brand">Step 1</p>
                                        <h2 class="font-playfair text-[24px] font-bold text-navy">School / Organisation Details</h2>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_company_name" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">School / Organisation Name *</label>
                                        <input id="bk_company_name" type="text" name="company_name" autocomplete="organization" required placeholder="e.g., ABC Secondary School" class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_designation" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Your Role / Designation *</label>
                                        <input id="bk_designation" type="text" name="designation" required placeholder="e.g., Teacher, Coordinator, Parent, Administrator" class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2 -->
                            <div>
                                <div class="flex items-center gap-3.5 mb-6">
                                    <span class="w-11 h-11 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0"><i class="fa-solid fa-address-card"></i></span>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-[2px] text-brand">Step 2</p>
                                        <h2 class="font-playfair text-[24px] font-bold text-navy">Contact Person</h2>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_contact_name" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Full Name *</label>
                                        <input id="bk_contact_name" type="text" name="contact_name" autocomplete="name" required class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_work_email" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Email *</label>
                                        <input id="bk_work_email" type="email" name="work_email" autocomplete="email" required class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_phone" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Phone / WhatsApp *</label>
                                        <input id="bk_phone" type="tel" name="phone" autocomplete="tel" required class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                </div>
                            </div>

                            <!-- Section 3 -->
                            <div>
                                <div class="flex items-center gap-3.5 mb-6">
                                    <span class="w-11 h-11 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0"><i class="fa-solid fa-map-location-dot"></i></span>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-[2px] text-brand">Step 3</p>
                                        <h2 class="font-playfair text-[24px] font-bold text-navy">Trip Details</h2>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_travel_purpose" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Tour Purpose *</label>
                                        <select id="bk_travel_purpose" name="travel_purpose" required class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                            <option value="">Select purpose...</option>
                                            <option value="Educational Tour">Educational Tour (School/College)</option>
                                            <option value="School Exchange">School Exchange / Cultural Learning</option>
                                            <option value="Teacher Workshop / Faculty Exchange">Teacher Workshop / Faculty Exchange</option>
                                            <option value="Student Group Tour">Student Group Tour</option>
                                            <option value="Family Educational Travel">Family Educational Travel</option>
                                            <option value="Custom Group Tour">Custom Group Tour</option>
                                        </select>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_group_size" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Estimated Group Size *</label>
                                        <input id="bk_group_size" type="number" name="group_size" min="1" placeholder="e.g., 22" required class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_grades" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Grade / Age Group</label>
                                        <select id="bk_grades" name="grades" class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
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
                                        <label for="bk_duration" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Preferred Duration</label>
                                        <select id="bk_duration" name="duration" class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                            <option value="">Select duration...</option>
                                            <option value="5–6 Days">5–6 Days</option>
                                            <option value="7–8 Days">7–8 Days</option>
                                            <option value="9–10 Days">9–10 Days</option>
                                            <option value="Custom Duration">Custom Duration</option>
                                        </select>
                                    </div>
                                    <div id="bk_destination_wrap" class="flex flex-col gap-2 scroll-mt-36">
                                        <label for="bk_destination" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Preferred Destination</label>
                                        <select id="bk_destination" name="destination" class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                            <option value="Not Decided">Not decided yet</option>
                                            <?php
                                            $dest_query = new WP_Query(array('post_type' => 'destination', 'posts_per_page' => 100, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true, 'update_post_meta_cache' => false, 'update_post_term_cache' => false));
                                            while ( $dest_query->have_posts() ) : $dest_query->the_post();
                                                $current_title = get_the_title();
                                                $is_selected = ($current_title === $selected_dest) ? 'selected' : '';
                                                echo '<option value="' . esc_attr($current_title) . '" ' . $is_selected . '>' . esc_html($current_title) . '</option>';
                                            endwhile;
                                            wp_reset_postdata();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_travel_date" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Tentative Travel Date</label>
                                        <input id="bk_travel_date" type="date" name="travel_date" class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all">
                                    </div>
                                </div>
                            </div>

                            <!-- Section 4 -->
                            <div>
                                <div class="flex items-center gap-3.5 mb-6">
                                    <span class="w-11 h-11 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0"><i class="fa-solid fa-clipboard-list"></i></span>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-[2px] text-brand">Step 4</p>
                                        <h2 class="font-playfair text-[24px] font-bold text-navy">Planning Details</h2>
                                    </div>
                                </div>
                                <div class="space-y-6">
                                    <fieldset class="border-0 p-0 m-0 flex flex-col gap-2.5">
                                        <legend class="text-[12px] font-bold text-navy/70 uppercase tracking-widest mb-2.5">Learning Interests</legend>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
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
                                            foreach ( $learning_interests as $idx => $interest ) :
                                                $interest_id = 'bk_interest_' . (int) $idx;
                                            ?>
                                            <label for="<?php echo esc_attr( $interest_id ); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-offwhite border border-navy/10 cursor-pointer hover:border-brand/40 transition-all text-[14px] text-navy font-medium select-none">
                                                <input id="<?php echo esc_attr( $interest_id ); ?>" type="checkbox" name="learning_interests[]" value="<?php echo esc_attr( $interest ); ?>" class="w-4 h-4 rounded border-navy/25 text-brand accent-[#2a6db5] focus:ring-brand/25 shrink-0">
                                                <span><?php echo esc_html( $interest ); ?></span>
                                            </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </fieldset>
                                    <div class="flex flex-col gap-2">
                                        <label for="bk_requirements" class="text-[12px] font-bold text-navy/70 uppercase tracking-widest">Requirements / Notes</label>
                                        <textarea id="bk_requirements" name="requirements" rows="6" placeholder="Helpful details: number of teachers, budget range per person, accommodation preference (arranged by us / by your school), dietary needs, allergies, accessibility needs, learning objectives, or questions." class="w-full px-5 py-4 bg-offwhite border border-navy/10 rounded-xl focus:border-brand focus:ring-2 focus:ring-brand/15 outline-none transition-all"><?php if ( ! empty( $selected_price ) ) { echo esc_html( "Interested in package price: " . $selected_price . "\n" ); } ?></textarea>
                                        <p class="text-[12px] text-muted mt-1"><i class="fa-solid fa-circle-info text-brand mr-1"></i> Share only information you’re comfortable providing. Information is used strictly to prepare your educational tour proposal.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-6 border-t border-navy/10 flex flex-col md:flex-row items-center justify-between gap-6">
                                <p class="text-[13px] text-muted max-w-md leading-relaxed">Our team will review your request and respond with a tailored educational tour proposal. Pricing, inclusions and safety policies are confirmed before final booking.</p>
                                <div class="flex flex-col items-center md:items-end gap-2 w-full md:w-auto">
                                    <button type="submit" class="kh-btn kh-btn-primary px-10 py-4 text-base w-full md:w-auto">
                                        Request Proposal <i class="fa-solid fa-arrow-right ml-1"></i>
                                    </button>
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
