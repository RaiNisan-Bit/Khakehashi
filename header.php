<?php
/**
 * The header for our khakehashi theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package khakehashi
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php remove_action( 'wp_head', 'wp_site_icon', 99 ); ?>
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/1x/no-bg-logo.png' ); ?>" sizes="32x32" />
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/1x/no-bg-logo.png' ); ?>" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/1x/no-bg-logo.png' ); ?>" />
    <?php wp_head(); ?> 
</head>

<body <?php body_class('text-gray-800'); ?>>
<?php wp_body_open(); ?> 

<div id="page" class="site">
    
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e( 'Skip to content', 'khakehashi' ); ?>
    </a>

    <header id="masthead" class="site-header sticky top-0 z-[9998] bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="<?php echo esc_url( get_permalink(376) ?: home_url( '/education/' ) ); ?>" 
                   class="flex items-center gap-2.5 font-bold text-lg sm:text-xl text-[#EC4724] hover:text-[#5F849A] transition-colors duration-300 whitespace-nowrap">

                    <?php if ( function_exists('the_custom_logo') && has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/1x/no-bg-logo.png' ); ?>"
                             alt="<?php bloginfo('name'); ?>"
                             class="h-10 sm:h-12 w-auto object-contain">
                        <span><?php bloginfo('name'); ?></span>
                    <?php endif; ?>
                </a>
            </div>

            

            <!-- Mobile & Tablet Toggle -->
            <button id="menuBtn" type="button"
                    class="lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-lg border border-slate-200 bg-white">
                <span class="sr-only"><?php esc_html_e( 'Toggle Menu', 'khakehashi' ); ?></span>

                <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" 
                     class="h-6 w-6 text-slate-700 transition-transform duration-300"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Desktop Menu + Language Switcher -->
            <div class="hidden lg:flex items-center gap-5 shrink-0">
                <nav class="flex gap-5 text-sm font-semibold whitespace-nowrap">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'menu-1',
                        'container'      => false,
                        'menu_class'     => 'flex items-center gap-5 whitespace-nowrap',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </nav>
                <?php
                if ( function_exists( 'kh_render_edu_lang_switcher' ) ) {
                    kh_render_edu_lang_switcher();
                }
                ?>
            </div>

        </div>

        <!-- Mobile & Tablet Menu -->
        <div id="mobileNav" class="lg:hidden max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-white border-t border-slate-200 shadow-lg">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-1',
                'container'      => false,
                'menu_class'     => 'px-4 py-3 flex flex-col gap-2 text-sm font-semibold',
                'depth'          => 1,
                'fallback_cb'    => false,
            ) );
            ?>
            <div class="px-4 pb-4 pt-1 border-t border-slate-100">
                <?php
                if ( function_exists( 'kh_render_edu_lang_switcher' ) ) {
                    kh_render_edu_lang_switcher();
                }
                ?>
            </div>
        </div>

    
    </header>

    <main id="primary" class="site-main">
    <?php  ?>