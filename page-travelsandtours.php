<?php
/**
 * Template Name: Travel Site Portal
 * Main landing page template showcasing Japan educational tours, destinations, pathway, gallery, social proof, and FAQs.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

// Load custom travel header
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
?>

<div id="primary" class="content-area w-full m-0 p-0">
    <main id="main" class="site-main w-full m-0 p-0 kh-page">

        <!-- === SECTION: Hero === -->
        <section class="relative h-screen min-h-[600px] max-h-[820px] pt-32 pb-20 px-[5%] flex items-center justify-center overflow-hidden w-full m-0">

            <div class="absolute inset-0 z-0" style="background: linear-gradient(135deg, #e8f2fb 0%, #f0f6fc 35%, #d4e8f7 65%, #b8d9f0 100%);">
                <div class="absolute inset-0" style="background: radial-gradient(ellipse at 70% 50%, rgba(42,109,181,0.12) 0%, transparent 60%), radial-gradient(ellipse at 20% 80%, rgba(26,45,79,0.08) 0%, transparent 50%);"></div>
                <div class="float-f1 absolute rounded-full bg-brand/[0.06]" style="width:400px;height:400px;top:-100px;right:5%;"></div>
                <div class="float-f2 absolute rounded-full bg-brand/[0.06]" style="width:200px;height:200px;bottom:10%;left:10%;"></div>
                <div class="float-f3 absolute rounded-full bg-brand/[0.06]" style="width:300px;height:300px;top:20%;right:25%;"></div>

                <div class="hero-video-wrap absolute inset-0 w-full h-full object-cover z-[-1] overflow-hidden">
                    <video autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( get_template_directory_uri() . '/assets/tokyo-hero.jpg' ); ?>" id="heroVideo" class="w-full h-full object-cover">
                        <?php
                        $hero_video = $kh_f('hero_video_url');
                        $video_src  = '';

                        if ( is_array($hero_video) && isset($hero_video['url']) ) {
                            $video_src = $hero_video['url'];
                        } elseif ( is_string($hero_video) && !empty($hero_video) ) {
                            $video_src = $hero_video;
                        }

                        if ( $video_src ) :
                        ?>
                            <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
                        <?php else : ?>
                            <source src="<?php echo esc_url( get_template_directory_uri() . '/assets/M.mp4' ); ?>" type="video/mp4">
                        <?php endif; ?>
                    </video>
                </div>
            </div>

            <div class="relative z-10 text-center max-w-[900px] mx-auto animate-hero-fade">
                <div class="hero-slides-container">
                    <?php
                    $active_slides = [];

                    for ($i = 1; $i <= 4; $i++) {
                        $tagline     = $kh_f("slide_{$i}_tagline");
                        $heading     = $kh_f("slide_{$i}_heading");
                        $description = $kh_f("slide_{$i}_description");

                        if ($i === 1) {
                            if (!$tagline)     $tagline     = $kh_f('hero_tagline', false, 'Educational Tours to Japan · Grades 8–12');
                            if (!$heading)     $heading     = $kh_f('hero_heading', false, 'Beyond the Classroom.<br>Into <em class="italic text-brand">Japan</em>.');
                            if (!$description) $description = $kh_f('hero_description', false, 'Structured, safe educational journeys to Japan designed for Nepalese schools, parents and students.');
                        }

                        if ($heading) {
                            $active_slides[] = [
                                'tagline'     => $tagline,
                                'heading'     => $heading,
                                'description' => $description,
                            ];
                        }
                    }

                    foreach ($active_slides as $index => $slide) :
                        $display_class = ($index === 0) ? 'block' : 'hidden';
                        $heading_tag   = ($index === 0) ? 'h1' : 'h2';
                    ?>
                        <div class="hero-slide-item <?php echo $display_class; ?> duration-500 ease-in-out">
                            <div class="inline-flex items-center gap-2 bg-white/90 border border-brand/20 rounded-full px-[18px] py-[6px] text-[11.5px] font-medium text-brand tracking-[2px] uppercase mb-7 backdrop-blur-[10px]">
                                <i class="fa-solid fa-plane-departure text-[11px]" aria-hidden="true"></i>
                                <span><?php echo esc_html($slide['tagline']); ?></span>
                            </div>

                            <<?php echo $heading_tag; ?> class="font-playfair font-bold text-navy leading-[1.1] mb-[22px] tracking-[-1px]" style="font-size: clamp(42px, 7vw, 78px);">
                                <?php echo wp_kses_post($slide['heading']); ?>
                            </<?php echo $heading_tag; ?>>

                            <p class="text-navy font-medium leading-[1.7] max-w-[600px] mx-auto mb-10 tracking-[0.2px]" style="font-size: clamp(15px, 2vw, 18px); text-shadow: 0 2px 4px rgba(255, 255, 255, 0.9), 0 1px 1px rgba(255, 255, 255, 0.8);">
                                <?php echo esc_html($slide['description']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex items-center justify-center gap-4 flex-wrap mt-4 relative z-20">
                    <?php
                    $btn1_text = $kh_f('button_1_text', false, 'Request a Proposal');
                    $btn1_url  = $kh_f('button_1_url', false, home_url('/booking/'));

                    $btn2_text = $kh_f('button_2_text', false, 'Explore Programmes');
                    $btn2_url  = $kh_f('button_2_url', false, home_url('/programmes/'));
                    ?>

                    <a href="<?php echo esc_url($btn1_url); ?>" class="kh-btn kh-btn-primary">
                        <?php echo esc_html($btn1_text); ?>
                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>

                    <a href="<?php echo esc_url($btn2_url); ?>" class="kh-btn kh-btn-secondary">
                        <?php echo esc_html($btn2_text); ?>
                    </a>
                </div>

                <?php if (count($active_slides) > 1) : ?>
                    <div class="hero-simple-dots flex items-center justify-center gap-2 mt-8">
                        <?php foreach ($active_slides as $index => $slide) : ?>
                            <button type="button"
                                    onclick="changeHeroSlide(<?php echo $index; ?>)"
                                    class="hero-dot-btn h-2.5 rounded-full transition-all duration-300 cursor-pointer <?php echo ($index === 0) ? 'bg-brand w-6' : 'bg-navy/20 w-2.5'; ?>"
                                    aria-label="Slide <?php echo $index + 1; ?>"
                                    aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="scroll-indicator text-muted text-[11px] tracking-[2px] uppercase">Scroll</div>
        </section>

        <!-- === SECTION: Trusted Partner Schools & Institutions === -->
        <?php get_template_part( 'template-parts/partners-marquee', null, array( 'bg_class' => 'bg-white' ) ); ?>

        <!-- === SECTION: Audiences (Schools, Parents & Students) === -->
        <section class="bg-white py-12 md:py-16 px-[5%] border-b border-navy/[0.06]">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-10">
                    <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-semibold text-brand tracking-[3px] uppercase mb-3">
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                        Built for Every Decision-Maker
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                    </p>
                    <h2 class="font-playfair font-bold text-navy leading-[1.2] tracking-[-0.5px]" style="font-size: clamp(28px, 3.8vw, 44px);">
                        One Journey, Three Perspectives
                    </h2>
                    <p class="mt-3 text-[15px] text-muted font-light leading-[1.7] max-w-[580px] mx-auto">
                        Educational tours crafted for Nepalese schools — with structured learning, transparent safety planning and clear answers for every stakeholder.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="kh-card p-6 flex flex-col">
                        <div class="kh-icon-badge mb-4">
                            <i class="fa-solid fa-school text-xl"></i>
                        </div>
                        <div class="text-[11px] font-semibold text-brand uppercase tracking-[2px] mb-1.5">For Schools</div>
                        <h3 class="font-playfair text-[20px] font-semibold text-navy mb-2.5">Plan a programme with us</h3>
                        <p class="text-[14px] text-muted leading-[1.65] mb-5 flex-grow">
                            Curriculum-aligned Grades 8–12 student tours, Teacher Workshops and tailored group proposals for your next educational journey to Japan.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>" class="inline-flex items-center gap-2 text-[14px] font-semibold text-brand hover:text-navy transition-colors no-underline">
                            Explore Programmes <i class="fa-solid fa-arrow-right text-[12px]"></i>
                        </a>
                    </div>

                    <div class="kh-card p-6 flex flex-col">
                        <div class="kh-icon-badge mb-4">
                            <i class="fa-solid fa-people-roof text-xl"></i>
                        </div>
                        <div class="text-[11px] font-semibold text-brand uppercase tracking-[2px] mb-1.5">For Parents</div>
                        <h3 class="font-playfair text-[20px] font-semibold text-navy mb-2.5">Everything you need to decide</h3>
                        <p class="text-[14px] text-muted leading-[1.65] mb-5 flex-grow">
                            Day-by-day itineraries, supervision standards, accommodation details, costs and FAQs — clear information before you say yes.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/safety-info/' ) ); ?>" class="inline-flex items-center gap-2 text-[14px] font-semibold text-brand hover:text-navy transition-colors no-underline">
                            Safety &amp; Info <i class="fa-solid fa-arrow-right text-[12px]"></i>
                        </a>
                    </div>

                    <div class="kh-card p-6 flex flex-col">
                        <div class="kh-icon-badge mb-4">
                            <i class="fa-solid fa-user-graduate text-xl"></i>
                        </div>
                        <div class="text-[11px] font-semibold text-brand uppercase tracking-[2px] mb-1.5">For Students</div>
                        <h3 class="font-playfair text-[20px] font-semibold text-navy mb-2.5">Japan as your classroom</h3>
                        <p class="text-[14px] text-muted leading-[1.65] mb-5 flex-grow">
                            School exchanges, robotics, cultural heritage, history and everyday life — hands-on discovery that stays with you long after you return.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>" class="inline-flex items-center gap-2 text-[14px] font-semibold text-brand hover:text-navy transition-colors no-underline">
                            Start Exploring <i class="fa-solid fa-arrow-right text-[12px]"></i>
                        </a>
                    </div>
                </div>

                <div class="mt-8 max-w-3xl mx-auto bg-offwhite border border-navy/[0.08] rounded-2xl px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 text-center sm:text-left">
                        <span class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-briefcase"></i>
                        </span>
                        <p class="text-[14px] text-navy/85 leading-snug m-0">
                            Planning individual, university or corporate travel to Japan?
                        </p>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/travel-contact/' ) ); ?>" class="inline-flex items-center gap-2 bg-white text-navy border border-navy/15 px-4 py-2 rounded-xl text-[13px] font-semibold hover:border-brand hover:text-brand transition-all no-underline shrink-0">
                        Talk to Our Team <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- === SECTION: Top Destinations === -->
        <section class="bg-offwhite py-12 md:py-16 px-[5%] border-b border-navy/[0.06]">
            <div class="max-w-7xl mx-auto">
                <?php
                $top_picks        = $kh_f('top_picks', false, 'Curated Study Routes');
                $top_destinations = $kh_f('top_destinations', false, 'Top Japan Destinations');
                $top_desc         = $kh_f('top_desc', false, 'Signature cities and regions across Japan designed for safe, engaging student exploration.');
                ?>
                <div class="text-center mb-10">
                    <p class="inline-flex items-center justify-center gap-3 text-[11px] font-semibold text-brand tracking-[3px] uppercase mb-3">
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                        <?php echo esc_html($top_picks); ?>
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                    </p>
                    <h2 class="font-playfair font-bold text-navy leading-[1.2] mb-3 tracking-[-0.5px]" style="font-size: clamp(28px, 4vw, 44px);">
                        <?php echo esc_html($top_destinations); ?>
                    </h2>
                    <p class="text-[15px] text-muted font-light leading-[1.7] max-w-[540px] mx-auto">
                        <?php echo esc_html($top_desc); ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-kh-cpt-locked="1">
                    <?php
                    $args = array(
                        'post_type'              => 'destination',
                        'posts_per_page'         => 3,
                        'no_found_rows'          => true,
                        'update_post_term_cache' => false,
                        'meta_query'             => array(
                            array(
                                'key'     => 'top_destination',
                                'value'   => '1',
                                'compare' => 'LIKE',
                            ),
                        ),
                    );
                    $top_query = new WP_Query($args);

                    if ( $top_query->have_posts() ) :
                        while ( $top_query->have_posts() ) : $top_query->the_post();
                            $post_id     = get_the_ID();
                            $prefecture  = $kh_f('prefecture_name', $post_id);
                            $sub_heading = $kh_f('sub_heading', $post_id);
                            $price       = $kh_f('price', $post_id);
                            $image_url   = get_the_post_thumbnail_url($post_id, 'large') ?: ( get_template_directory_uri() . '/assets/tokyo-thumb.jpg' );
                            $img_alt     = get_the_title() . ' — Japan educational tour destination';
                            $link        = get_permalink();
                    ?>
                        <article class="kh-card overflow-hidden flex flex-col h-full bg-white">
                            <a href="<?php echo esc_url($link); ?>" class="block h-[210px] relative overflow-hidden bg-offwhite" aria-label="<?php the_title_attribute(); ?>">
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">

                                <?php if ($prefecture) : ?>
                                    <div class="absolute top-4 left-4 bg-white/95 text-navy text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                        <i class="fa-solid fa-location-dot text-brand mr-1" aria-hidden="true"></i><?php echo esc_html($prefecture); ?>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="p-6 flex flex-col flex-grow">
                                <?php if ($sub_heading) : ?>
                                    <p class="text-brand text-[11px] font-semibold uppercase tracking-[1.5px] mb-1.5"><?php echo esc_html($sub_heading); ?></p>
                                <?php endif; ?>

                                <h3 class="font-playfair text-[20px] font-semibold text-navy leading-[1.25] mb-2">
                                    <a href="<?php echo esc_url($link); ?>" class="hover:text-brand transition-colors no-underline text-navy"><?php the_title(); ?></a>
                                </h3>

                                <div class="text-[14px] text-muted font-light leading-[1.65] mb-5 flex-grow line-clamp-3">
                                    <?php the_excerpt(); ?>
                                </div>

                                <div class="flex items-center justify-between border-t border-navy/10 pt-4 mt-auto gap-3">
                                    <div class="text-[13px] text-muted">
                                        <strong class="text-[19px] font-bold text-navy mr-0.5"><?php echo $price ? esc_html($price) : 'On Request'; ?></strong><?php if ($price) : ?>/person<?php endif; ?>
                                    </div>
                                    <a href="<?php echo esc_url($link); ?>" class="inline-flex items-center gap-1.5 border border-navy/20 text-navy text-[13px] font-semibold py-2 px-4 rounded-xl hover:bg-navy hover:text-white hover:border-navy transition-all duration-300 no-underline">
                                        View Itinerary &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p class="text-center text-muted col-span-full py-10">No top destinations selected yet.</p>';
                    endif;
                    ?>
                </div>

                <div class="mt-10 text-center">
                    <a href="<?php echo esc_url( home_url( '/destinations/' ) ); ?>" class="kh-btn kh-btn-primary">
                        Explore All Destinations <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- === SECTION: Impact Counters === -->
        <?php get_template_part( 'template-parts/impact-counters' ); ?>

        <!-- === SECTION: 4-Step Tour Pathway === -->
        <section id="how-it-works" class="bg-white py-12 md:py-16 px-[5%] border-b border-navy/[0.06]">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-10">
                    <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-semibold text-brand tracking-[3px] uppercase mb-3">
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                        Tour Pathway
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                    </p>
                    <h2 class="font-playfair font-bold text-navy leading-[1.2] tracking-[-0.5px]" style="font-size: clamp(28px, 3.8vw, 44px);">
                        How It Works: From Idea to Japan
                    </h2>
                    <p class="mt-3 text-[15px] text-muted font-light leading-[1.7] max-w-[600px] mx-auto">
                        A clear, school-friendly four-step journey from initial planning to safe departure and on-ground support in Japan.
                    </p>
                </div>

                <div class="relative">
                    <div class="hidden lg:block absolute top-10 left-[12.5%] right-[12.5%] h-[1.5px] bg-brand/20 z-0" aria-hidden="true"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 relative z-10">
                        <?php
                        $pathway_steps = [
                            [
                                'icon'  => 'fa-compass',
                                'title' => '01 · Choose Focus',
                                'desc'  => 'Select grade levels (Grades 8–12), preferred Japan cities, and curriculum themes.',
                                'url'   => home_url( '/programmes/' ),
                                'cta'   => 'Explore Programmes',
                            ],
                            [
                                'icon'  => 'fa-file-signature',
                                'title' => '02 · Request Proposal',
                                'desc'  => 'Share approximate group size, travel window, and budget range — no upfront commitment.',
                                'url'   => home_url( '/plan-your-tour/#proposal-form' ),
                                'cta'   => 'Request Proposal',
                            ],
                            [
                                'icon'  => 'fa-people-roof',
                                'title' => '03 · Review & Briefing',
                                'desc'  => 'Receive an itemised itinerary, clear quotation, and written safety pack for school & parent approval.',
                                'url'   => home_url( '/safety-info/' ),
                                'cta'   => 'Safety & Briefing Pack',
                            ],
                            [
                                'icon'  => 'fa-plane-departure',
                                'title' => '04 · Prepare & Travel',
                                'desc'  => 'Complete visa checklists, attend pre-departure orientation, and travel with local Japan coordinators.',
                                'url'   => home_url( '/resources/' ),
                                'cta'   => 'Preparation Resources',
                            ],
                        ];

                        foreach ( $pathway_steps as $step ) :
                        ?>
                            <div class="kh-card p-5 flex flex-col bg-white">
                                <div class="kh-icon-badge mb-4">
                                    <i class="fa-solid <?php echo esc_attr( $step['icon'] ); ?> text-lg"></i>
                                </div>
                                <h3 class="font-playfair text-[18px] font-semibold text-navy mb-2">
                                    <?php echo esc_html( $step['title'] ); ?>
                                </h3>
                                <p class="text-[13.5px] text-muted leading-[1.65] mb-4 flex-grow">
                                    <?php echo esc_html( $step['desc'] ); ?>
                                </p>
                                <a href="<?php echo esc_url( $step['url'] ); ?>" class="inline-flex items-center gap-2 text-[13px] font-semibold text-brand hover:text-navy transition-colors no-underline mt-auto">
                                    <?php echo esc_html( $step['cta'] ); ?> <i class="fa-solid fa-arrow-right text-[11px]"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-10 text-center">
                    <a href="<?php echo esc_url( home_url( '/plan-your-tour/' ) ); ?>" class="kh-btn kh-btn-secondary">
                        Start Planning Your Tour <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- === SECTION: Gallery Preview Carousel === -->
        <section class="bg-offwhite py-12 md:py-16 px-[5%] border-b border-navy/[0.06]">
            <div class="max-w-7xl mx-auto">
                <?php
                get_template_part( 'template-parts/gallery-carousel', null, array(
                    'limit'         => 12,
                    'group'         => 'home-gallery',
                    'show_full_cta' => true,
                ) );
                ?>
            </div>
        </section>

        <!-- === SECTION: Testimonials & Feedback === -->
        <?php get_template_part( 'template-parts/testimonials-marquee', null, array( 'bg_class' => 'bg-offwhite' ) ); ?>

        <!-- === SECTION: Why Choose Us === -->
        <section class="bg-white py-12 md:py-16 px-[5%]">
            <div class="max-w-7xl mx-auto">
                <?php
                $why_title = $kh_f('why_choose_title', false, 'Why Khakehashi');
                $why_desc  = $kh_f('why_choose_desc', false, 'Dedicated local coordination, transparent proposals and structured care from first enquiry to safe homecoming.');
                ?>
                <div class="mb-10 flex flex-col items-center text-center w-full fade-up">
                    <p class="inline-flex items-center justify-center gap-2.5 text-[11px] font-semibold text-brand tracking-[3px] uppercase mb-3">
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                        <?php echo esc_html($why_title); ?>
                        <span class="inline-block w-7 h-[1.5px] bg-brand"></span>
                    </p>
                    <h2 class="font-playfair font-bold text-navy leading-[1.2] mb-3 tracking-[-0.5px] w-full" style="font-size: clamp(28px, 4vw, 44px);">
                        The Khakehashi Difference
                    </h2>
                    <p class="text-[15px] text-muted font-light leading-[1.7] max-w-[560px]">
                        <?php echo esc_html($why_desc); ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php
                    for ($i = 1; $i <= 6; $i++) {
                        $icon  = $kh_f("feature_{$i}_icon");
                        $title = $kh_f("feature_{$i}_title");
                        $desc  = $kh_f("feature_{$i}_description");

                        if ($i === 1) {
                            if (!$icon)  $icon  = 'fa-solid fa-map-location-dot';
                            if (!$title) $title = 'Local Japan Expertise';
                            if (!$desc)  $desc  = 'On-ground coordinators who understand Japanese culture, school protocols and student-friendly logistics across every destination.';
                        } elseif ($i === 2) {
                            if (!$icon)  $icon  = 'fa-solid fa-shield-halved';
                            if (!$title) $title = 'Planned With Care';
                            if (!$desc)  $desc  = 'Structured risk planning, vetted accommodations, clear parent briefings and a single point of contact from first enquiry to homecoming.';
                        } elseif ($i === 3) {
                            if (!$icon)  $icon  = 'fa-solid fa-wand-magic-sparkles';
                            if (!$title) $title = 'Tailor-Made Programmes';
                            if (!$desc)  $desc  = 'Every itinerary is customised around your school’s grade level, learning themes, schedule and budget — never a generic package.';
                        } elseif ($i === 4) {
                            if (!$icon)  $icon  = 'fa-solid fa-tags';
                            if (!$title) $title = 'Transparent Quotations';
                            if (!$desc)  $desc  = 'Clear, itemised proposals showing all inclusions and exclusions upfront so schools and parents can decide with confidence.';
                        } elseif ($i === 5) {
                            if (!$icon)  $icon  = 'fa-solid fa-leaf';
                            if (!$title) $title = 'Responsible Travel';
                            if (!$desc)  $desc  = 'Meaningful cultural exchange and respectful community engagement built thoughtfully into every student itinerary.';
                        } elseif ($i === 6) {
                            if (!$icon)  $icon  = 'fa-solid fa-headset';
                            if (!$title) $title = 'Dedicated Support';
                            if (!$desc)  $desc  = 'Responsive guidance before, during and after the tour — reach our coordinators directly by phone, email or WhatsApp.';
                        }

                        if ($title) :
                            $animation_delay = ($i - 1) * 80;
                    ?>
                        <div class="kh-card p-5 flex items-start gap-4 fade-up" style="transition-delay: <?php echo $animation_delay; ?>ms;">
                            <div class="kh-icon-badge shrink-0">
                                <i class="<?php echo esc_attr($icon); ?> text-lg"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-playfair text-[18px] font-semibold text-navy mb-1.5 leading-snug">
                                    <?php echo esc_html($title); ?>
                                </h3>
                                <p class="text-[13.5px] text-muted leading-[1.6] m-0">
                                    <?php echo esc_html($desc); ?>
                                </p>
                            </div>
                        </div>
                    <?php
                        endif;
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- === SECTION: Frequently Asked Questions === -->
        <?php
        get_template_part( 'template-parts/faq-section', null, array(
            'context'           => 'homepage',
            'limit'             => 5,
            'bg_class'          => 'bg-offwhite border-t border-navy/[0.06]',
            'section_id'        => 'home-faq',
            'eyebrow'           => 'Common Questions',
            'heading'           => 'Answers for Schools & Parents',
            'subtitle'          => 'Quick answers to the questions schools and families ask most before planning an educational tour to Japan.',
            'show_gallery_link' => false,
        ) );
        ?>

        <!-- === SECTION: Final Proposal CTA === -->
        <section class="bg-white py-12 md:py-16 px-[5%] border-t border-navy/[0.06]">
            <div class="max-w-7xl mx-auto">
                <div class="bg-navy text-white rounded-3xl p-8 md:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 relative overflow-hidden">
                    <div class="max-w-2xl relative z-10">
                        <p class="text-[11px] font-semibold text-brand-light uppercase tracking-[3px] mb-3">Partner With Us</p>
                        <h2 class="font-playfair font-bold leading-[1.2] mb-3" style="font-size: clamp(26px, 3.6vw, 40px);">
                            Ready to plan your school’s Japan educational tour?
                        </h2>
                        <p class="text-white/75 text-[15px] leading-[1.7] m-0">
                            Share your preferred dates, grade level and learning goals. Our team will prepare a customised itinerary and clear, itemised proposal for your school.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3.5 shrink-0 relative z-10">
                        <a href="<?php echo esc_url( home_url( '/booking/' ) ); ?>" class="kh-btn bg-white text-navy hover:bg-brand hover:text-white">
                            Request a Proposal <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/travel-contact/' ) ); ?>" class="kh-btn border border-white/25 text-white hover:bg-white/10">
                            Contact Our Team
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>

<?php
get_footer('travel');
?>
