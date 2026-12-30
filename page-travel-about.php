<?php
/**
 * Template Name: Travel about
 * About Us page template presenting Khakehashi's story, mission, core values, verified partners, and team members.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */
include( get_template_directory() . '/headertravel.php' ); 

$kh_f = static function ( $selector, $post_id = false, $default = '' ) {
    if ( function_exists( 'kh_get_field' ) ) {
        return kh_get_field( $selector, $post_id, $default );
    }
    if ( function_exists( 'get_field' ) ) {
        $val = get_field( $selector, $post_id );
        if ( is_string( $val ) ) {
            return trim( $val ) !== '' ? $val : $default;
        }
        return ! empty( $val ) ? $val : $default;
    }
    return $default;
};

// 1. HERO SECTION DATA & FALLBACKS
$hero_bg_text   = $kh_f('about_hero_bg_text', false, '架け橋');
$hero_tagline   = $kh_f('about_hero_tagline', false, 'Nepal to Japan — Our Story');
$hero_title     = $kh_f('about_hero_title', false, 'Crafting the <br> <span class="italic text-brand">Perfect Bridge</span> <br> to Japan.');
$hero_desc      = $kh_f('about_hero_desc', false, 'We design structured, safety-first educational tours to Japan for Grades 8–12 — connecting Nepalese schools, parents, and students with authentic Japanese learning experiences.');
$hero_stat1_num = $kh_f('about_hero_stat1_num', false, '12+');
$hero_stat1_lbl = $kh_f('about_hero_stat1_lbl', false, 'Curated Routes');
$hero_stat2_num = $kh_f('about_hero_stat2_num', false, '100%');
$hero_stat2_lbl = $kh_f('about_hero_stat2_lbl', false, 'Customised');
$hero_image     = $kh_f('about_hero_image', false, 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1000&q=80');

// 2. HOW IT ALL STARTED DATA & FALLBACKS
$start_image     = $kh_f('about_start_image', false, 'https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=800&q=80');
$start_quote     = $kh_f('about_start_quote', false, '"We didn\'t just want to arrange flights; we wanted to build safe, meaningful educational bridges between Nepalese schools and Japan."');
$start_tagline   = $kh_f('about_start_tagline', false, 'Our Genesis');
$start_title     = $kh_f('about_start_title', false, 'How it all started');
$start_desc1     = $kh_f('about_start_desc1', false, 'Founded in the heart of <span class="text-navy font-medium">Kathmandu</span> with a singular vision to connect Nepalese schools with Japan’s world-class learning environments, <strong class="text-brand font-medium">Khakehashi</strong> started as a focused educational travel consultancy.');
$start_desc2     = $kh_f('about_start_desc2', false, 'We noticed a recurring gap: conventional group trips hurried students past landmarks without real learning — missing the depth of Japanese classrooms, STEM innovation hubs, and living cultural heritage.');
$start_p1_title  = $kh_f('about_start_p1_title', false, 'Integrity');
$start_p1_desc   = $kh_f('about_start_p1_desc', false, 'Transparent planning and ethical travel that respects local culture.');
$start_p2_title  = $kh_f('about_start_p2_title', false, 'Reliability');
$start_p2_desc   = $kh_f('about_start_p2_desc', false, 'Dedicated local coordinators and structured support for seamless journeys.');
$start_desc3     = $kh_f('about_start_desc3', false, 'Today, we partner with Nepalese schools, teachers, and families to deliver structured Grades 8–12 educational tours — combining vetted logistics, local Japan coordinators, and transparent parent communication.');
$start_btn_label = $kh_f('about_start_btn_label', false, 'Join our story');
$start_btn_url   = $kh_f('about_start_btn_url', false, home_url('/travel-contact/'));

// 3. MESSAGE FROM TEAM DATA & FALLBACKS
$msg_image     = $kh_f('about_msg_image', false, 'https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=800&q=80');
$msg_caption   = $kh_f('about_msg_caption', false, 'Cultural discovery in Kyoto for Nepalese students');
$msg_tagline   = $kh_f('about_msg_tagline', false, 'The Beginning');
$msg_title     = $kh_f('about_msg_title', false, 'Message From the Team');
$msg_desc1     = $kh_f('about_msg_desc1', false, 'Founded in <span class="text-navy font-medium italic">Kathmandu</span> with a mission to connect Nepal and Japan, <strong class="text-brand font-semibold">Khakehashi</strong> builds structured educational journeys where students experience Japanese schools, science centres, and cultural traditions firsthand.');
$msg_quote     = $kh_f('about_msg_quote', false, '"हाम्रो उद्देश्य केवल भ्रमण गराउनु मात्र होइन, बरु जापानको वास्तविक संस्कृति र आधुनिकता बीचको एउटा बलियो \'पुल\' बन्नु हो।"');
$msg_desc2     = $kh_f('about_msg_desc2', false, 'Today, our Kathmandu and Japan-based coordinators manage every itinerary with safety-first standards, clear documentation, and curriculum-aligned outcomes that inspire students long after they return home.');
$msg_signature = $kh_f('about_msg_signature', false, 'Khakehashi Team.');
$msg_stat_num  = $kh_f('about_msg_stat_num', false, 'Grades 8–12');
$msg_stat_lbl  = $kh_f('about_msg_stat_lbl', false, 'Student Programmes');

// 4. CORE VALUES HEADER DATA
$val_tagline = $kh_f('about_val_tagline', false, 'Core Values');
$val_title   = $kh_f('about_val_title', false, 'The Khakehashi Way');
$val_desc    = $kh_f('about_val_desc', false, 'Our philosophy is simple: we don\'t just organize trips; we create bridges between cultures with precision and heart.');

// 5. TEAM HEADER DATA
$team_tagline = $kh_f('about_team_tagline', false, 'Our People');
$team_title   = $kh_f('about_team_title', false, 'The Minds Behind the Bridge');
$team_desc    = $kh_f('about_team_desc', false, 'A collective of educators, cultural experts, and logistics coordinators dedicated to safe, meaningful student discovery in Japan.');
?>

<main id="main" class="kh-page">

    <!-- === SECTION: Hero === -->
    <section class="relative pt-32 pb-20 px-[5%] bg-offwhite overflow-hidden">
        <!-- Background Vertical Text (Decorative) -->
        <div class="absolute top-10 right-10 opacity-[0.04] select-none pointer-events-none hidden lg:block text-navy">
            <span class="text-[12rem] font-playfair tracking-tighter leading-none" style="writing-mode: vertical-rl;"><?php echo esc_html($hero_bg_text); ?></span>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                
                <!-- Left: Content -->
                <div class="w-full lg:w-1/2 order-2 lg:order-1">
                    <div class="inline-flex items-center gap-3 mb-6">
                        <span class="w-8 h-[1.5px] bg-brand"></span>
                        <span class="text-brand font-bold uppercase tracking-[3px] text-[10px]"><?php echo esc_html($hero_tagline); ?></span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-playfair font-bold text-navy leading-[1.1] mb-8">
                        <?php echo wp_kses_post($hero_title); ?>
                    </h1>
                    
                    <p class="text-muted text-lg font-light leading-relaxed max-w-md mb-10">
                        <?php echo esc_html($hero_desc); ?>
                    </p>

                    <div class="flex items-center gap-8">
                        <div class="flex flex-col">
                            <span class="text-2xl font-playfair font-bold text-navy"><?php echo esc_html($hero_stat1_num); ?></span>
                            <span class="text-[10px] uppercase tracking-wider text-muted"><?php echo esc_html($hero_stat1_lbl); ?></span>
                        </div>
                        <div class="w-[1px] h-10 bg-mgray"></div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-playfair font-bold text-navy"><?php echo esc_html($hero_stat2_num); ?></span>
                            <span class="text-[10px] uppercase tracking-wider text-muted"><?php echo esc_html($hero_stat2_lbl); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right: Elegant Image Frame -->
                <div class="w-full lg:w-1/2 order-1 lg:order-2">
                    <div class="relative">
                        <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl transform lg:rotate-2 hover:rotate-0 transition-transform duration-700">
                            <img src="<?php echo esc_url($hero_image); ?>" class="w-full h-[320px] sm:h-[420px] lg:h-[500px] object-cover" alt="Khakehashi Japan Bridge">
                        </div>
                        <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-brand/10 rounded-full blur-3xl"></div>
                        <div class="absolute -top-10 -right-10 w-64 h-64 border border-mgray rounded-full pointer-events-none"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- === SECTION: Our Mission === -->
    <section class="py-16 md:py-24 px-[5%] bg-white border-y border-mgray">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-3 mb-6 justify-center">
                <span class="w-8 h-[1.5px] bg-brand"></span>
                <span class="text-brand font-bold uppercase tracking-[3px] text-[10px]">Our Mission</span>
                <span class="w-8 h-[1.5px] bg-brand"></span>
            </div>
            <h2 class="text-3xl md:text-4xl font-playfair font-bold text-navy leading-snug mb-6">
                To give students in Nepal safe, meaningful learning experiences in Japan — <em class="text-brand">beyond the classroom</em>.
            </h2>
            <p class="text-muted text-base md:text-lg font-light leading-relaxed max-w-2xl mx-auto">
                We design educational tours for Grades 8–12 around clear learning themes, careful planning, and transparent information for schools and parents — while continuing to craft thoughtful journeys for individual travellers.
            </p>
        </div>
    </section>

    <!-- === SECTION: How It All Started === -->
    <section class="py-16 md:py-24 px-[5%] bg-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-brand/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-20">
                
                <!-- Image Side -->
                <div class="w-full lg:w-1/2 order-2 lg:order-1 relative">
                    <div class="relative z-10">
                        <img src="<?php echo esc_url($start_image); ?>" alt="Students and educators exploring Japanese cultural heritage on a Khakehashi educational tour" loading="lazy" decoding="async" class="rounded-3xl shadow-2xl w-full object-cover aspect-[4/5] md:aspect-auto md:h-[580px]">
                        
                        <!-- Floating Quote Box -->
                        <?php if ($start_quote) : ?>
                        <div class="absolute -bottom-6 -right-6 md:right-10 bg-white p-8 rounded-2xl shadow-xl max-w-xs hidden sm:block border-t-4 border-brand">
                            <svg class="w-8 h-8 text-brand mb-4 opacity-50" fill="currentColor" viewBox="0 0 32 32" aria-hidden="true">
                                <path d="M10 8c-3.3 0-6 2.7-6 6v10h10V14H7.2c.5-2.2 2.5-4 4.8-4V8zm14 0c-3.3 0-6 2.7-6 6v10h10V14h-6.8c.5-2.2 2.5-4 4.8-4V8z"/>
                            </svg>
                            <p class="text-navy italic font-medium leading-relaxed text-sm">
                                <?php echo esc_html($start_quote); ?>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="absolute -top-10 -left-10 w-40 h-40 border-8 border-brand/10 rounded-full z-0"></div>
                    <div class="absolute -bottom-10 -left-5 w-20 h-20 bg-brand rounded-lg rotate-12 z-0 opacity-10"></div>
                </div>

                <!-- Content Side -->
                <div class="w-full lg:w-1/2 order-1 lg:order-2 space-y-8">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-[1.5px] bg-brand"></span>
                            <span class="text-brand font-bold tracking-[3px] uppercase text-[10px]"><?php echo esc_html($start_tagline); ?></span>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-playfair font-bold text-navy leading-[1.18]"><?php echo esc_html($start_title); ?></h2>
                    </div>

                    <div class="space-y-6 text-muted text-base md:text-lg leading-relaxed font-light">
                        <p><?php echo wp_kses_post($start_desc1); ?></p>
                        <p><?php echo wp_kses_post($start_desc2); ?></p>
                        
                        <!-- Feature Points with Icons -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
                            <div class="flex items-start gap-4">
                                <div class="kh-icon-badge flex-shrink-0 w-12 h-12 bg-brand/10 rounded-2xl flex items-center justify-center text-brand">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-navy font-playfair font-bold text-lg"><?php echo esc_html($start_p1_title); ?></h3>
                                    <p class="text-sm text-muted"><?php echo esc_html($start_p1_desc); ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="kh-icon-badge flex-shrink-0 w-12 h-12 bg-brand/10 rounded-2xl flex items-center justify-center text-brand">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-navy font-playfair font-bold text-lg"><?php echo esc_html($start_p2_title); ?></h3>
                                    <p class="text-sm text-muted"><?php echo esc_html($start_p2_desc); ?></p>
                                </div>
                            </div>
                        </div>

                        <p class="pt-2"><?php echo wp_kses_post($start_desc3); ?></p>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-2">
                        <a href="<?php echo esc_url($start_btn_url); ?>" class="inline-flex items-center gap-3 px-8 py-4 bg-navy text-white rounded-full text-sm font-semibold hover:bg-brand transition-all duration-300 group shadow-lg">
                            <span><?php echo esc_html($start_btn_label); ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- === SECTION: Message From the Team === -->
    <section class="py-16 md:py-24 px-[5%] bg-offwhite overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-20">
                
                <!-- Image Side -->
                <div class="w-full lg:w-1/2 order-2 lg:order-1 relative">
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-brand/10 rounded-full -z-10"></div>
                    <div class="relative group">
                        <div class="absolute inset-0 bg-brand rounded-2xl rotate-3 group-hover:rotate-0 transition-transform duration-500"></div>
                        <img src="<?php echo esc_url($msg_image); ?>" alt="Cultural learning moments in Kyoto during a Khakehashi Japan educational tour" loading="lazy" decoding="async" class="relative rounded-2xl shadow-2xl grayscale hover:grayscale-0 transition-all duration-700 object-cover w-full h-[480px]">
                    </div>
                    
                    <?php if ($msg_caption) : ?>
                    <div class="mt-6 flex items-center gap-4">
                        <div class="w-12 h-[1px] bg-mgray"></div>
                        <p class="text-xs text-muted uppercase tracking-widest italic"><?php echo esc_html($msg_caption); ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Content Side -->
                <div class="w-full lg:w-1/2 order-1 lg:order-2 space-y-8">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-3">
                            <span class="w-8 h-[1.5px] bg-brand"></span>
                            <span class="text-brand font-bold tracking-[3px] uppercase text-[10px]"><?php echo esc_html($msg_tagline); ?></span>
                        </div>
                        <h2 class="text-3xl md:text-5xl font-playfair font-bold leading-tight text-navy"><?php echo esc_html($msg_title); ?></h2>
                    </div>

                    <div class="space-y-6 text-muted text-base md:text-lg leading-relaxed font-light">
                        <p><?php echo wp_kses_post($msg_desc1); ?></p>
                        
                        <?php if ($msg_quote) : ?>
                        <p class="bg-white p-6 border-l-4 border-brand rounded-r-2xl shadow-sm italic text-navy">
                            <?php echo esc_html($msg_quote); ?>
                        </p>
                        <?php endif; ?>

                        <p><?php echo wp_kses_post($msg_desc2); ?></p>
                    </div>

                    <!-- Signature & Stats -->
                    <div class="pt-4 flex items-center gap-8">
                        <div>
                            <p class="text-2xl font-playfair font-bold text-navy"><?php echo esc_html($msg_signature); ?></p>
                        </div>
                        <div class="w-[1px] h-10 bg-mgray"></div>
                        <div>
                            <p class="text-2xl font-playfair font-bold text-navy"><?php echo esc_html($msg_stat_num); ?></p>
                            <p class="text-xs text-muted uppercase tracking-wider"><?php echo esc_html($msg_stat_lbl); ?></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- === SECTION: Core Values (The Khakehashi Way) === -->
    <section class="py-16 md:py-24 px-[5%] bg-white relative">
        <div class="max-w-7xl mx-auto">
            
            <!-- Section Header -->
            <div class="text-center mb-16">
                <div class="inline-flex items-center justify-center gap-3 mb-4">
                    <span class="w-8 h-[1.5px] bg-brand"></span>
                    <span class="text-brand font-bold tracking-[3px] uppercase text-[10px]"><?php echo esc_html($val_tagline); ?></span>
                    <span class="w-8 h-[1.5px] bg-brand"></span>
                </div>
                <h2 class="text-4xl md:text-5xl font-playfair font-bold text-navy mb-5"><?php echo esc_html($val_title); ?></h2>
                <p class="text-muted max-w-xl mx-auto font-light leading-relaxed">
                    <?php echo esc_html($val_desc); ?>
                </p>
            </div>
            
            <!-- Features Grid (Looping 1 to 3) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                $default_cards = [
                    1 => ['icon' => 'fa-solid fa-torii-gate', 'title' => 'Cultural Integrity', 'desc' => 'We don\'t just visit sites; we respect them. Our tours are designed to support local artisans and preserve traditions through conscious travel.'],
                    2 => ['icon' => 'fa-solid fa-couch', 'title' => 'Curated Comfort', 'desc' => 'From authentic Ryokans to seamless tech-driven logistics, we balance traditional hospitality with modern, professional efficiency.'],
                    3 => ['icon' => 'fa-solid fa-compass', 'title' => 'Authentic Discovery', 'desc' => 'Go beyond the tourist trail. We unlock hidden gems and off-beat destinations that only locals and seasoned experts know about.']
                ];

                for ($v = 1; $v <= 3; $v++) {
                    $c_title = $kh_f("about_value_{$v}_title", false, $default_cards[$v]['title']);
                    $c_desc  = $kh_f("about_value_{$v}_desc", false, $default_cards[$v]['desc']);
                    $c_icon  = $default_cards[$v]['icon'];
                ?>
                    <!-- Card <?php echo $v; ?> -->
                    <div class="kh-card group p-8 rounded-2xl bg-offwhite border border-mgray hover:bg-white transition-all duration-300">
                        <div class="kh-icon-badge w-12 h-12 bg-brand/10 text-brand rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand group-hover:text-white transition-all duration-300">
                            <i class="<?php echo esc_attr($c_icon); ?> text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-playfair font-bold mb-3 text-navy"><?php echo esc_html($c_title); ?></h3>
                        <p class="text-muted text-[15px] leading-relaxed font-light">
                            <?php echo esc_html($c_desc); ?>
                        </p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- === SECTION: Verified Partners Directory === -->
    <?php get_template_part( 'template-parts/partners-directory', null, array( 'bg_class' => 'bg-offwhite', 'section_id' => 'about-partners' ) ); ?>

    <!-- === SECTION: Team Directory === -->
    <?php
    $team_query = new WP_Query(array(
        'post_type'              => 'travel_team',
        'posts_per_page'         => 24,
        'no_found_rows'          => true,
        'update_post_term_cache' => false,
    ));
    if ( $team_query->have_posts() ) :
        $team_fallback_img = get_template_directory_uri() . '/assets/student-hero2.jpg';
    ?>
    <section class="py-16 md:py-24 px-[5%] bg-offwhite relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Header Part -->
            <div class="flex flex-col items-center text-center max-w-3xl mx-auto mb-16 border-b border-mgray pb-10">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <span class="w-8 h-[1.5px] bg-brand"></span>
                    <span class="text-brand font-bold tracking-[3px] uppercase text-[10px]"><?php echo esc_html($team_tagline); ?></span>
                    <span class="w-8 h-[1.5px] bg-brand"></span>
                </div>
                <h2 class="text-4xl md:text-5xl font-playfair font-bold text-navy mb-5"><?php echo esc_html($team_title); ?></h2>
                <p class="text-muted max-w-xl font-light leading-relaxed">
                    <?php echo esc_html($team_desc); ?>
                </p>
            </div>
            
            <!-- Team Grid (Custom Post Type Loop) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php
                while ( $team_query->have_posts() ) : $team_query->the_post();
                    $post_id = get_the_ID();
                    $name    = get_the_title();
                    $pos     = $kh_f('travel_position', $post_id);
                    $img     = get_the_post_thumbnail_url($post_id, 'large') ?: $team_fallback_img;
                ?>
                    <div class="group">
                        <div class="relative overflow-hidden rounded-2xl bg-lgray aspect-[4/5] mb-5 border border-mgray">
                            <img src="<?php echo esc_url($img); ?>" 
                                 alt="<?php echo esc_attr($name); ?>" 
                                 loading="lazy" decoding="async"
                                 class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-in-out">
                        </div>
                        <div class="text-center md:text-left">
                            <h3 class="text-2xl font-playfair font-bold text-navy"><?php echo esc_html($name); ?></h3>
                            <?php if ( $pos ) : ?>
                                <p class="text-brand text-[11px] font-bold uppercase tracking-[3px] mt-1.5"><?php echo esc_html($pos); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php 
get_footer('travel'); 
?>
