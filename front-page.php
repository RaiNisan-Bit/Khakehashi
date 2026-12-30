<?php
/**
 * Template Name: Main Gate Portal
 *
 * @package khakehashi
 */

// =================================================================
// WORDPRESS HEADER INCLUSION (हेडर फाइल लोड गर्ने)
// =================================================================
get_header( 'maingate' ); 


// =================================================================
// MAIN GATE SETTINGS DATA FETCHING (ड्यासबोर्डबाट डेटा तान्ने सेक्सन)
// =================================================================
$mg = function_exists( 'kh_get_maingate_settings' ) ? kh_get_maingate_settings( get_the_ID() ) : array();

$portal_logo        = isset( $mg['portal_logo'] ) ? $mg['portal_logo'] : '';
$portal_name        = isset( $mg['portal_name'] ) ? $mg['portal_name'] : 'Khakehashi Group';
$hero_badge         = isset( $mg['hero_badge'] ) ? $mg['hero_badge'] : 'Operational Divisions';
$hero_title         = isset( $mg['hero_title'] ) ? $mg['hero_title'] : 'Select Your Specialized Portal';
$hero_description   = isset( $mg['hero_description'] ) ? $mg['hero_description'] : 'Navigate directly to our dedicated management platforms using the system linkages below.';
$edu_logo           = isset( $mg['edu_logo'] ) ? $mg['edu_logo'] : '';
$edu_badge          = isset( $mg['edu_badge'] ) ? $mg['edu_badge'] : 'Language & Visa Consultancy';
$edu_title          = isset( $mg['edu_title'] ) ? $mg['edu_title'] : 'Khakehashi Education';
$edu_subtitle       = isset( $mg['edu_subtitle'] ) ? $mg['edu_subtitle'] : 'Study & Work in Japan from Nepal';
$edu_description    = isset( $mg['edu_description'] ) ? $mg['edu_description'] : '';
$edu_btn_text       = isset( $mg['edu_btn_text'] ) ? $mg['edu_btn_text'] : 'Access Education Portal';
$edu_btn_url        = isset( $mg['edu_btn_url'] ) ? $mg['edu_btn_url'] : home_url( '/education/' );
$travel_logo        = isset( $mg['travel_logo'] ) ? $mg['travel_logo'] : '';
$travel_badge       = isset( $mg['travel_badge'] ) ? $mg['travel_badge'] : 'Educational Tours';
$travel_title       = isset( $mg['travel_title'] ) ? $mg['travel_title'] : 'Khakehashi Educational Tours';
$travel_subtitle    = isset( $mg['travel_subtitle'] ) ? $mg['travel_subtitle'] : 'Structured Japan Tours for Schools & Colleges';
$travel_description = isset( $mg['travel_description'] ) ? $mg['travel_description'] : '';
$travel_btn_text    = isset( $mg['travel_btn_text'] ) ? $mg['travel_btn_text'] : 'Access Tours Portal';
$travel_btn_url     = isset( $mg['travel_btn_url'] ) ? $mg['travel_btn_url'] : home_url( '/travelsandtours/' );
?>


<section class="min-h-screen flex flex-col justify-center relative bg-slate-50 overflow-hidden py-16 sm:py-24">
    
    <div id="sakura-canvas" class="absolute inset-0 pointer-events-none"></div>
    <div class="absolute top-[-25%] left-[-15%] w-[550px] h-[550px] bg-gradient-to-br from-teal-500/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[650px] h-[650px] bg-gradient-to-tl from-orange-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-6">
            
            <div class="space-y-4">
                <div class="transition-transform duration-300 hover:scale-105 inline-block">
                    <?php if ( $portal_logo ) : ?>
                        <img src="<?php echo esc_url( $portal_logo ); ?>" alt="<?php echo esc_attr( $portal_name ); ?>" class="h-28 sm:h-36 w-auto object-contain block mx-auto">
                    <?php else : ?>
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/1x/no-bg-logo.png" alt="Default Logo" class="h-28 sm:h-36 w-auto object-contain block mx-auto">
                    <?php endif; ?>
                </div>

                <?php if ( $portal_name ) : ?>
                    <h1 class="text-2xl sm:text-4xl font-black text-slate-800 tracking-wide uppercase">
                        <?php echo esc_html( $portal_name ); ?>
                    </h1>
                <?php endif; ?>
            </div>

            <div class="w-16 h-1 bg-gradient-to-r from-teal-500 to-orange-500 mx-auto rounded-full opacity-60"></div>

            <div class="space-y-3">
                <span class="text-xs font-bold text-teal-600 uppercase tracking-widest bg-teal-50 px-3 py-1 rounded-full inline-block">
                    <?php echo esc_html( $hero_badge ); ?>
                </span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight sm:text-4xl">
                    <?php echo esc_html( $hero_title ); ?>
                </h2>
                <p class="text-base text-slate-500">
                    <?php echo esc_html( $hero_description ); ?>
                </p>
            </div>
            
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-stretch max-w-5xl mx-auto">
            
            <div class="flex flex-col justify-between bg-white rounded-3xl border border-slate-100 shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-8 sm:p-12 space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="w-20 h-20 p-2 bg-white rounded-2xl flex items-center justify-center border border-slate-100 shadow-inner group-hover:scale-105 transition-transform">
                            <?php if ( $edu_logo ) : ?>
                                <img src="<?php echo esc_url( $edu_logo ); ?>" alt="Education Logo" class="max-w-full max-h-full object-contain">
                            <?php else : ?>
                                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/1x/no-bg-logo.png" alt="Education Logo" class="max-w-full max-h-full object-contain">
                            <?php endif; ?>
                        </div>
                        <span class="text-xs font-extrabold tracking-wider text-orange-600 bg-orange-50 px-3 py-1 rounded-md uppercase">
                            <?php echo esc_html( $edu_badge ); ?>
                        </span>
                    </div>
                    
                    <div class="space-y-2">
                        <h3 class="text-2xl font-bold text-slate-900 tracking-tight"><?php echo esc_html( $edu_title ); ?></h3>
                        <p class="text-sm font-semibold text-teal-600"><?php echo esc_html( $edu_subtitle ); ?></p>
                    </div>
                    <p class="text-slate-500 leading-relaxed text-sm sm:text-base">
                        <?php echo esc_html( $edu_description ); ?>
                    </p>
                </div>
                
                <div class="p-8 sm:p-12 bg-slate-50/80 border-t border-slate-100">
                    <a href="<?php echo esc_url( $edu_btn_url ); ?>" class="w-full inline-flex items-center justify-center text-center py-4 px-6 font-bold text-white rounded-xl bg-gradient-to-r from-teal-600 to-orange-500 hover:from-teal-700 hover:to-orange-600 shadow-md transition-all group-hover:translate-y-[-2px]">
                        <?php echo esc_html( $edu_btn_text ); ?>
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>


            <div class="flex flex-col justify-between bg-white rounded-3xl border border-slate-100 shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-8 sm:p-12 space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="w-20 h-20 p-2 bg-white rounded-2xl flex items-center justify-center border border-slate-100 shadow-inner group-hover:scale-105 transition-transform">
                            <?php if ( $travel_logo ) : ?>
                                <img src="<?php echo esc_url( $travel_logo ); ?>" alt="Travels Logo" class="max-w-full max-h-full object-contain">
                            <?php else : ?>
                                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/travellogo.jpg" alt="Travels Logo" class="max-w-full max-h-full object-contain">
                            <?php endif; ?>
                        </div>
                        <span class="text-xs font-extrabold tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-md uppercase">
                            <?php echo esc_html( $travel_badge ); ?>
                        </span>
                    </div>
                    
                    <div class="space-y-2">
                        <h3 class="text-2xl font-bold text-slate-900 tracking-tight"><?php echo esc_html( $travel_title ); ?></h3>
                        <p class="text-sm font-semibold text-blue-900"><?php echo esc_html( $travel_subtitle ); ?></p>
                    </div>
                    <p class="text-slate-500 leading-relaxed text-sm sm:text-base">
                        <?php echo esc_html( $travel_description ); ?>
                    </p>
                </div>
                
                <div class="p-8 sm:p-12 bg-slate-50/80 border-t border-slate-100">
                    <a href="<?php echo esc_url( $travel_btn_url ); ?>" class="w-full inline-flex items-center justify-center text-center py-4 px-6 font-bold text-white rounded-xl bg-[#0b2545] hover:bg-[#134074] shadow-md transition-all group-hover:translate-y-[-2px]">
                        <?php echo esc_html( $travel_btn_text ); ?>
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

        </div> </div>
</section>


<?php
get_template_part( 'template-parts/season-canvas' );
wp_footer();
?>
</body>
</html>