<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" sizes="32x32" />
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" />
    <meta name="msapplication-TileImage" content="<?php echo esc_url( get_template_directory_uri() . '/assets/Group.png' ); ?>" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Testimonial Active Slide Styles */
        .slide-item { display: none; }
        .slide-item.active { display: block; animation: smoothFade 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes smoothFade {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <?php
    remove_action( 'wp_head', 'wp_site_icon', 99 );
    wp_head();
    ?>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-900 antialiased' ); ?>>
<?php wp_body_open(); ?>
