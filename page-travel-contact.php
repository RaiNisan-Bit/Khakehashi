<?php
/**
 * Template Name: Travel Contact
 * Contact page template displaying Kathmandu studio details, direct contact cards, inquiry form, and embedded location map.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

include( get_template_directory() . '/headertravel.php' );

$kh_f = function( $key, $default = '' ) {
    if ( ! function_exists( 'get_field' ) ) {
        return $default;
    }
    $val = get_field( $key );
    if ( is_string( $val ) ) {
        $val = trim( $val );
    }
    return ( $val !== null && $val !== '' && $val !== false ) ? $val : $default;
};

// 1. HERO SECTION DATA & FALLBACKS
$hero_bg_text = $kh_f('contact_hero_bg_text', 'お問い合わせ');
$hero_tagline = $kh_f('contact_hero_tagline', 'Get In Touch');
$hero_title   = $kh_f('contact_hero_title', 'Start the <br><span class="italic text-brand">Conversation</span>');
$hero_desc    = $kh_f('contact_hero_desc', 'Whether you\'re planning a Japan educational tour or school exchange programme for Grades 8–12, or coordinating a student group itinerary, our Kathmandu team is ready to assist you.');

// 2. CONTACT INFO CARDS DATA & FALLBACKS
$card1_icon    = $kh_f('contact_card1_icon', 'fa-solid fa-location-dot');
$card1_title   = $kh_f('contact_card1_title', 'Our Studio');
$card1_content = $kh_f('contact_card1_content', 'Purple House Bagbazar<br>Kathmandu, Bagmati Province<br>Nepal');

$card2_icon    = $kh_f('contact_card2_icon', 'fa-solid fa-phone-volume');
$card2_title   = $kh_f('contact_card2_title', 'Direct Lines');
$card2_content = $kh_f('contact_card2_content', '+977 9747533190<br>info@khakehashi.com');
$card2_badge   = $kh_f('contact_card2_badge', 'WhatsApp Available');

$card3_icon    = $kh_f('contact_card3_icon', 'fa-solid fa-clock');
$card3_title   = $kh_f('contact_card3_title', 'Business Hours');
$card3_content = $kh_f('contact_card3_content', 'Sunday - Friday<br>10:00 AM - 5:00 PM (NPT)<br><span class="text-muted/70 italic">Saturday: Closed</span>');

// 3. FORM & MAP DATA & FALLBACKS
$form_title      = $kh_f('contact_form_title', 'Send an Inquiry');
$default_map_url = 'https://maps.google.com/maps?q=27.705773376183473,85.31969497526559&z=15&output=embed';
$raw_map_url     = $kh_f('contact_map_url', $default_map_url);
$map_parts       = function_exists('wp_parse_url') ? wp_parse_url($raw_map_url) : parse_url($raw_map_url);
$map_scheme      = isset($map_parts['scheme']) ? strtolower($map_parts['scheme']) : '';
$map_host        = isset($map_parts['host']) ? strtolower($map_parts['host']) : '';
$map_path        = isset($map_parts['path']) ? $map_parts['path'] : '';
$is_valid_map    = ( $map_scheme === 'https' ) && (
    $map_host === 'maps.google.com' ||
    ( $map_host === 'www.google.com' && strpos($map_path, '/maps') === 0 )
);
$map_url        = $is_valid_map ? $raw_map_url : $default_map_url;
$map_badge_tag  = $kh_f('contact_map_badge_tag', 'Visit Our Hub');
$map_badge_head = $kh_f('contact_map_badge_head', 'Kathmandu, Nepal');
?>

<main id="main" class="kh-page">

    <!-- === SECTION: Hero === -->
    <section class="relative pt-32 pb-28 px-[5%] bg-offwhite overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-10 right-10 opacity-[0.04] select-none pointer-events-none hidden lg:block text-navy">
            <span class="text-[12rem] font-playfair tracking-tighter leading-none" style="writing-mode: vertical-rl;"><?php echo esc_html($hero_bg_text); ?></span>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="max-w-4xl">
                <div class="inline-flex items-center gap-3 mb-6">
                    <span class="w-8 h-[1.5px] bg-brand"></span>
                    <span class="text-brand font-bold uppercase tracking-[3px] text-[10px]"><?php echo esc_html($hero_tagline); ?></span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-playfair font-bold text-navy leading-[1.1] mb-8">
                    <?php echo wp_kses_post($hero_title); ?>
                </h1>
                
                <p class="text-muted text-lg font-light leading-relaxed max-w-2xl">
                    <?php echo esc_html($hero_desc); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- === SECTION: Contact Info Cards === -->
    <section class="py-12 px-[5%] bg-white relative z-20">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 -mt-24">
                
                <!-- Office / Studio -->
                <div class="kh-card bg-white p-8 rounded-2xl border border-mgray hover:border-brand/30 transition-colors group">
                    <div class="kh-icon-badge w-12 h-12 bg-brand/10 text-brand rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand group-hover:text-white transition-all">
                        <i class="<?php echo esc_attr($card1_icon); ?>"></i>
                    </div>
                    <h2 class="font-playfair font-bold text-xl text-navy mb-3"><?php echo esc_html($card1_title); ?></h2>
                    <p class="text-muted text-sm leading-relaxed font-light">
                        <?php echo wp_kses_post($card1_content); ?>
                    </p>
                </div>

                <!-- Contact / Lines -->
                <div class="kh-card bg-white p-8 rounded-2xl border border-mgray hover:border-brand/30 transition-colors group">
                    <div class="kh-icon-badge w-12 h-12 bg-brand/10 text-brand rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand group-hover:text-white transition-all">
                        <i class="<?php echo esc_attr($card2_icon); ?>"></i>
                    </div>
                    <h2 class="font-playfair font-bold text-xl text-navy mb-3"><?php echo esc_html($card2_title); ?></h2>
                    <p class="text-muted text-sm leading-relaxed font-light mb-4">
                        <?php echo wp_kses_post($card2_content); ?>
                    </p>
                    <?php if ( $card2_badge ) : ?>
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-brand bg-brand/10 px-3 py-1 rounded-full">
                            <?php echo esc_html($card2_badge); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Hours -->
                <div class="kh-card bg-white p-8 rounded-2xl border border-mgray hover:border-brand/30 transition-colors group">
                    <div class="kh-icon-badge w-12 h-12 bg-brand/10 text-brand rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand group-hover:text-white transition-all">
                        <i class="<?php echo esc_attr($card3_icon); ?>"></i>
                    </div>
                    <h2 class="font-playfair font-bold text-xl text-navy mb-3"><?php echo esc_html($card3_title); ?></h2>
                    <p class="text-muted text-sm leading-relaxed font-light">
                        <?php echo wp_kses_post($card3_content); ?>
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- === SECTION: Inquiry Form & Office Map === -->
    <section class="py-16 md:py-24 px-[5%] bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 xl:gap-20 items-start">
                
                <!-- Contact Form -->
                <div class="bg-offwhite p-8 md:p-12 rounded-3xl border border-mgray">
                    <h2 class="text-3xl font-playfair font-bold text-navy mb-8"><?php echo esc_html($form_title); ?></h2>

                    <!-- Success / Error Messages -->
                    <?php if (isset($_GET['success']) && $_GET['success'] == '1') : ?>
                        <div role="status" aria-live="polite" class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-xl">
                            <p class="font-bold">Message Sent!</p>
                            <p class="text-sm">Thank you for contacting Khakehashi. We'll get back to you soon.</p>
                        </div>
                    <?php elseif (isset($_GET['error']) && $_GET['error'] === '1') : ?>
                        <div role="alert" class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-xl">
                            <p class="font-bold">Unable to send your message.</p>
                            <p class="text-sm">Please complete all required fields with a valid email address and try again.</p>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="space-y-6">
                        <input type="hidden" name="action" value="submit_inquiry">
                        <?php wp_nonce_field('submit_inquiry_action', 'inquiry_nonce'); ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div class="space-y-2">
                                <label for="ct_full_name" class="text-[10px] font-bold uppercase tracking-widest text-muted ml-1">Full Name *</label>
                                <input id="ct_full_name" type="text" name="full_name" autocomplete="name" required 
                                       class="w-full bg-white border border-mgray rounded-xl px-4 py-4 text-sm text-navy placeholder:text-muted/60 focus:outline-none focus:border-brand transition-colors" 
                                       placeholder="e.g. Arjun Thapa">
                            </div>
                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="ct_email" class="text-[10px] font-bold uppercase tracking-widest text-muted ml-1">Email Address *</label>
                                <input id="ct_email" type="email" name="email" autocomplete="email" required 
                                       class="w-full bg-white border border-mgray rounded-xl px-4 py-4 text-sm text-navy placeholder:text-muted/60 focus:outline-none focus:border-brand transition-colors" 
                                       placeholder="name@example.com">
                            </div>
                        </div>

                        <!-- Inquiry Type (Dropdown) -->
                        <div class="space-y-2">
                            <label for="ct_inquiry_type" class="text-[10px] font-bold uppercase tracking-widest text-muted ml-1">Type of Inquiry</label>
                            <select id="ct_inquiry_type" name="inquiry_type" 
                                    class="w-full bg-white border border-mgray rounded-xl px-4 py-4 text-sm text-navy focus:outline-none focus:border-brand transition-colors cursor-pointer">
                                <option value="School Partnership / Educational Tour">School Partnership / Educational Tour</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Curated Travel Packages">Curated Travel Packages</option>
                                <option value="Educational Exchange">Educational Exchange</option>
                                <option value="Corporate Travel">Corporate Travel</option>
                            </select>
                        </div>

                        <!-- Message Body -->
                        <div class="space-y-2">
                            <label for="ct_message" class="text-[10px] font-bold uppercase tracking-widest text-muted ml-1">Your Message *</label>
                            <textarea id="ct_message" name="message" rows="5" required 
                                      class="w-full bg-white border border-mgray rounded-xl px-4 py-4 text-sm text-navy placeholder:text-muted/60 focus:outline-none focus:border-brand transition-colors resize-none" 
                                      placeholder="How can we help you plan your journey?"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-navy text-white py-5 rounded-xl text-[11px] font-bold uppercase tracking-[3px] hover:bg-brand transition-all duration-300 shadow-lg">
                            Submit Inquiry
                        </button>
                    </form>
                </div>

                <!-- Map View -->
                <div class="h-full">
                    <div class="relative h-[420px] lg:h-full min-h-[500px] rounded-3xl overflow-hidden grayscale hover:grayscale-0 transition-all duration-1000 border border-mgray shadow-xl">
                        <iframe 
                            src="<?php echo esc_url($map_url); ?>" 
                            title="Khakehashi Office Location Map"
                            class="absolute inset-0 w-full h-full border-0" 
                            allowfullscreen="" loading="lazy">
                        </iframe>
                        
                        <!-- Floating Badge -->
                        <div class="absolute bottom-8 left-8 bg-white p-6 rounded-2xl shadow-2xl border border-mgray">
                            <span class="text-brand font-bold uppercase tracking-widest text-[9px] mb-1 block"><?php echo esc_html($map_badge_tag); ?></span>
                            <h3 class="font-playfair font-bold text-navy text-lg leading-none"><?php echo esc_html($map_badge_head); ?></h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php 
get_footer('travel'); 
?>
