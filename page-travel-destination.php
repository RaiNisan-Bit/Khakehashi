<?php
/**
 * Template Name: Destinations Archive
 * Description: Displays all published Japan educational tour destination packages.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

// Load custom travel header template.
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

$dest_tag   = $kh_f('destination_tag', false, 'Japan Study Routes');
$dest_title = $kh_f('destination_title', false, 'Explore Our Destinations');
$dest_desc  = $kh_f('destination_page_desc', false, 'Curated Japanese cities and educational itineraries designed for Grades 8–12 school groups.');
?>

<main id="main" class="kh-page bg-offwhite min-h-screen">

    <!-- === SECTION: Hero Banner === -->
    <section class="bg-navy pt-32 pb-20 px-[5%] text-center relative overflow-hidden">
        <div class="max-w-4xl mx-auto relative z-10">
            <p class="flex items-center justify-center gap-3 text-[11px] font-semibold text-brand-light tracking-[3px] uppercase mb-4">
                <span class="inline-block w-7 h-[1.5px] bg-brand-light"></span>
                <?php echo esc_html( $dest_tag ); ?>
                <span class="inline-block w-7 h-[1.5px] bg-brand-light"></span>
            </p>
            <h1 class="font-playfair font-bold text-white leading-[1.18] mb-5" style="font-size: clamp(36px, 5vw, 56px);">
                <?php echo wp_kses_post( $dest_title ); ?>
            </h1>
            <p class="text-[15px] md:text-base text-white/75 font-light leading-[1.75] max-w-[540px] mx-auto">
                <?php echo esc_html( $dest_desc ); ?>
            </p>
        </div>
    </section>

    <!-- === SECTION: Destinations Archive Grid === -->
    <section class="py-16 md:py-24 px-[5%] max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-kh-cpt-locked="1">

            <?php 
            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
            
            $args = array(
                'post_type'      => 'destination',
                'posts_per_page' => 9,
                'paged'          => $paged,
                'post_status'    => 'publish'
            );
            $destination_query = new WP_Query( $args );

            if ( $destination_query->have_posts() ) :
                $card_index = 0;
                while ( $destination_query->have_posts() ) : $destination_query->the_post(); 
                    $post_id = get_the_ID();
                    
                    // Fetching ACF Fields
                    $prefecture  = $kh_f('prefecture_name', $post_id);
                    $sub_heading = $kh_f('sub_heading', $post_id);
                    $price       = $kh_f('price', $post_id);
                    
                    // Fetching WP Default Fields
                    $image_url   = get_the_post_thumbnail_url($post_id, 'large');
                    $img_alt     = get_the_title() . ' — Japan educational tour destination';
                    $lazy_attrs  = ($card_index >= 3) ? ' loading="lazy" decoding="async"' : '';
                    $link        = get_permalink();
            ?>
                    
                    <!-- Individual Card -->
                    <article class="kh-card bg-white rounded-2xl border border-mgray overflow-hidden flex flex-col h-full group">
                        
                        <!-- Image Area (linked to the package detail / itinerary page) -->
                        <a href="<?php echo esc_url($link); ?>" class="block h-60 relative bg-lgray overflow-hidden" aria-label="<?php the_title_attribute(); ?>">
                            <?php if($image_url): ?>
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($img_alt); ?>"<?php echo $lazy_attrs; ?> class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <?php else: ?>
                                <div class="w-full h-full bg-navy/10 flex items-center justify-center text-navy/40 text-xs font-bold uppercase tracking-widest">No Image Set</div>
                            <?php endif; ?>
                            
                            <!-- Prefecture Tag over Image -->
                            <?php if($prefecture): ?>
                                <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-navy text-[11px] font-bold px-3.5 py-1.5 rounded-full shadow-sm">
                                    <i class="fa-solid fa-location-dot text-brand mr-1.5" aria-hidden="true"></i><?php echo esc_html($prefecture); ?>
                                </div>
                            <?php endif; ?>
                        </a>

                        <!-- Card Content Area -->
                        <div class="p-7 flex flex-col flex-grow">
                            <!-- Title (linked) -->
                            <h2 class="font-playfair text-[22px] font-bold text-navy mb-2 leading-snug">
                                <a href="<?php echo esc_url($link); ?>" class="hover:text-brand transition-colors"><?php the_title(); ?></a>
                            </h2>
                            
                            <!-- Sub Heading -->
                            <?php if($sub_heading): ?>
                                <p class="text-brand text-[13px] font-semibold mb-3 tracking-wide">
                                    <?php echo esc_html($sub_heading); ?>
                                </p>
                            <?php endif; ?>
                            
                            <!-- Short Description (Excerpt) -->
                            <div class="text-muted text-[14px] font-light leading-[1.65] mb-6 flex-grow line-clamp-3">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <!-- Footer: Price & CTA Button -->
                            <div class="flex items-center justify-between gap-4 mt-auto pt-5 border-t border-mgray">
                                
                                <!-- Price -->
                                <div class="text-[13px] text-muted">
                                    <strong class="text-[20px] font-bold text-navy mr-0.5">
                                        <?php echo $price ? esc_html($price) : 'On Request'; ?>
                                    </strong><?php if ( $price ) : ?>/person<?php endif; ?>
                                </div>
                                
                                <!-- CTA Button: opens the package detail page with the day-by-day itinerary -->
                                <a href="<?php echo esc_url($link); ?>"
                                   class="border-2 border-navy text-navy text-xs font-bold uppercase tracking-wider py-2.5 px-5 rounded-xl hover:bg-navy hover:text-white transition-all duration-300 whitespace-nowrap">
                                    View Itinerary &rarr;
                                </a>
                            </div>
                        </div>
                    </article>

            <?php 
                $card_index++;
                endwhile;
            ?>
        </div>

        <!-- === SECTION: Pagination === -->
        <div class="mt-16 flex justify-center gap-2 pagination-links">
            <?php 
                echo paginate_links( array(
                    'total'     => $destination_query->max_num_pages,
                    'current'   => $paged,
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; Prev',
                    'next_text' => 'Next &raquo;',
                ) );
            ?>
        </div>

        <?php 
            wp_reset_postdata(); 
            else :
                echo '<div class="text-center py-20 w-full col-span-3"><p class="text-muted text-lg">No destinations available at the moment. Please check back later.</p></div>';
            endif; 
        ?>

    </section>

</main>

<?php 
// Standard WordPress Footer for 'footer-travel.php'
get_footer('travel'); 
?>
