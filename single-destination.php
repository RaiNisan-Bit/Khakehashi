<?php
/**
 * Single Destination Template
 *
 * Displays a destination package with an interactive Japan route map,
 * day-by-day itinerary, programme overview, practical details, and booking sidebar.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

// Load custom travel header template.
include( get_template_directory() . '/headertravel.php' ); 

$kh_f = static function ( $selector, $post_id = false, $default = '' ) {
    $pid = $post_id ? (int) $post_id : get_the_ID();
    if ( function_exists( 'kh_get_field' ) ) {
        $val = kh_get_field( $selector, $pid, '' );
    } elseif ( function_exists( 'get_field' ) ) {
        $val = get_field( $selector, $pid );
    } else {
        $val = get_post_meta( $pid, $selector, true );
    }
    if ( is_string( $val ) ) {
        return trim( $val ) !== '' ? $val : $default;
    }
    return ! empty( $val ) ? $val : $default;
};

while (have_posts()) : the_post(); 
    $current_post_id = get_the_ID();

    // ACF Fields — preserve all existing fields with safe fallback
    $duration        = $kh_f('package_duration', $current_post_id);
    $subtitle        = $kh_f('package_subtitle', $current_post_id);
    $price           = $kh_f('price', $current_post_id) ?: $kh_f('package_price', $current_post_id);
    $group_size      = $kh_f('group_size', $current_post_id);
    $tour_level      = $kh_f('tour_level', $current_post_id);
    $suitable_grades = $kh_f('suitable_grades', $current_post_id, 'Grades 8–12');
    $included        = $kh_f('included_items', $current_post_id);
    $excluded        = $kh_f('excluded_items', $current_post_id);

    // Collect day-by-day rows (only days with content render)
    $days = array();
    for ( $i = 1; $i <= 15; $i++ ) {
        $t = $kh_f( 'day_' . $i . '_title', $current_post_id );
        $a = $kh_f( 'day_' . $i . '_activity', $current_post_id );
        if ( $t || $a ) {
            $days[ $i ] = array( 'title' => $t, 'activity' => $a );
        }
    }

    // Real Japan landmark & city latitude/longitude dictionary (specific landmarks FIRST!)
    $jp_cities = array(
        // Tokyo specific landmarks & neighborhoods
        'meiji'           => array('name' => 'Meiji Shrine & Harajuku', 'lat' => 35.6764, 'lng' => 139.6993),
        'harajuku'        => array('name' => 'Meiji Shrine & Harajuku', 'lat' => 35.6764, 'lng' => 139.6993),
        'takeshita'       => array('name' => 'Meiji Shrine & Harajuku', 'lat' => 35.6715, 'lng' => 139.7031),
        'asakusa'         => array('name' => 'Asakusa & Senso-ji',      'lat' => 35.7148, 'lng' => 139.7967),
        'senso-ji'        => array('name' => 'Asakusa & Senso-ji',      'lat' => 35.7148, 'lng' => 139.7967),
        'sensoji'         => array('name' => 'Asakusa & Senso-ji',      'lat' => 35.7148, 'lng' => 139.7967),
        'akihabara'       => array('name' => 'Akihabara',               'lat' => 35.7023, 'lng' => 139.7745),
        'imperial palace' => array('name' => 'Imperial Palace',         'lat' => 35.6852, 'lng' => 139.7528),
        'palace'          => array('name' => 'Imperial Palace',         'lat' => 35.6852, 'lng' => 139.7528),
        'teamlab'         => array('name' => 'Odaiba & teamLab',        'lat' => 35.6193, 'lng' => 139.7764),
        'miraikan'        => array('name' => 'Odaiba & Miraikan',       'lat' => 35.6193, 'lng' => 139.7764),
        'odaiba'          => array('name' => 'Odaiba',                  'lat' => 35.6267, 'lng' => 139.7755),
        'shibuya'         => array('name' => 'Shibuya',                 'lat' => 35.6580, 'lng' => 139.7016),
        'shinjuku'        => array('name' => 'Shinjuku',                'lat' => 35.6938, 'lng' => 139.7034),
        'ueno'            => array('name' => 'Ueno (National Museum)',  'lat' => 35.7188, 'lng' => 139.7765),
        'national museum' => array('name' => 'Ueno (National Museum)',  'lat' => 35.7188, 'lng' => 139.7765),
        'ginza'           => array('name' => 'Ginza',                   'lat' => 35.6717, 'lng' => 139.7649),
        'roppongi'        => array('name' => 'Roppongi',                'lat' => 35.6628, 'lng' => 139.7314),
        'tsukiji'         => array('name' => 'Tsukiji / Toyosu',        'lat' => 35.6655, 'lng' => 139.7707),
        'narita'          => array('name' => 'Narita Airport',          'lat' => 35.7720, 'lng' => 140.3929),
        'haneda'          => array('name' => 'Haneda Airport',          'lat' => 35.5494, 'lng' => 139.7798),
        // Kyoto / Osaka specific landmarks
        'arashiyama'      => array('name' => 'Arashiyama (Kyoto)',      'lat' => 35.0094, 'lng' => 135.6668),
        'fushimi inari'   => array('name' => 'Fushimi Inari (Kyoto)',   'lat' => 34.9671, 'lng' => 135.7727),
        'kiyomizu'        => array('name' => 'Kiyomizu-dera (Kyoto)',   'lat' => 34.9949, 'lng' => 135.7850),
        'kinkaku'         => array('name' => 'Kinkaku-ji (Kyoto)',      'lat' => 35.0394, 'lng' => 135.7292),
        'dotonbori'       => array('name' => 'Dotonbori (Osaka)',       'lat' => 34.6687, 'lng' => 135.5013),
        'universal'       => array('name' => 'Universal Studios Osaka', 'lat' => 34.6654, 'lng' => 135.4323),
        // Major Japan cities & regions
        'sapporo'         => array('name' => 'Sapporo',   'lat' => 43.0618, 'lng' => 141.3545),
        'hokkaido'        => array('name' => 'Hokkaido',  'lat' => 43.2203, 'lng' => 142.8635),
        'sendai'          => array('name' => 'Sendai',    'lat' => 38.2682, 'lng' => 140.8694),
        'nikko'           => array('name' => 'Nikko',     'lat' => 36.7580, 'lng' => 139.5988),
        'yokohama'        => array('name' => 'Yokohama',  'lat' => 35.4437, 'lng' => 139.6380),
        'kamakura'        => array('name' => 'Kamakura',  'lat' => 35.3192, 'lng' => 139.5467),
        'hakone'          => array('name' => 'Hakone',    'lat' => 35.2324, 'lng' => 139.1069),
        'fuji'            => array('name' => 'Mt. Fuji',  'lat' => 35.3606, 'lng' => 138.7274),
        'kawaguchiko'     => array('name' => 'Mt. Fuji',  'lat' => 35.5171, 'lng' => 138.7518),
        'nagano'          => array('name' => 'Nagano',    'lat' => 36.6485, 'lng' => 138.1942),
        'kanazawa'        => array('name' => 'Kanazawa',  'lat' => 36.5613, 'lng' => 136.6562),
        'takayama'        => array('name' => 'Takayama',  'lat' => 36.1461, 'lng' => 137.2522),
        'nagoya'          => array('name' => 'Nagoya',    'lat' => 35.1815, 'lng' => 136.9066),
        'kyoto'           => array('name' => 'Kyoto',     'lat' => 35.0116, 'lng' => 135.7681),
        'nara'            => array('name' => 'Nara',      'lat' => 34.6851, 'lng' => 135.8048),
        'kansai'          => array('name' => 'Kansai Airport', 'lat' => 34.4320, 'lng' => 135.2304),
        'osaka'           => array('name' => 'Osaka',     'lat' => 34.6937, 'lng' => 135.5023),
        'kobe'            => array('name' => 'Kobe',      'lat' => 34.6901, 'lng' => 135.1956),
        'himeji'          => array('name' => 'Himeji',    'lat' => 34.8151, 'lng' => 134.6853),
        'hiroshima'       => array('name' => 'Hiroshima', 'lat' => 34.3853, 'lng' => 132.4553),
        'miyajima'        => array('name' => 'Miyajima',  'lat' => 34.2960, 'lng' => 132.3198),
        'fukuoka'         => array('name' => 'Fukuoka',   'lat' => 33.5902, 'lng' => 130.4017),
        'oita'            => array('name' => 'Oita',      'lat' => 33.2382, 'lng' => 131.6126),
        'beppu'           => array('name' => 'Beppu',     'lat' => 33.2846, 'lng' => 131.4912),
        'nagasaki'        => array('name' => 'Nagasaki',  'lat' => 32.7503, 'lng' => 129.8777),
        'kumamoto'        => array('name' => 'Kumamoto',  'lat' => 32.8031, 'lng' => 130.7079),
        'okinawa'         => array('name' => 'Okinawa',   'lat' => 26.2124, 'lng' => 127.6809),
        'tokyo'           => array('name' => 'Tokyo',     'lat' => 35.6762, 'lng' => 139.6503),
    );

    $detect_city = function( $text ) use ( $jp_cities ) {
        $lower = strtolower( wp_strip_all_tags( (string) $text ) );
        foreach ( $jp_cities as $key => $info ) {
            if ( strpos( $lower, $key ) !== false ) {
                return $info;
            }
        }
        return null;
    };

    $detect_transport = function( $text, $is_local_hop = false ) {
        $lower = strtolower( wp_strip_all_tags( (string) $text ) );
        if ( preg_match( '/shinkansen|bullet\s*train/', $lower ) ) {
            return array( 'mode' => 'shinkansen', 'label' => 'Shinkansen', 'icon' => 'fa-train' );
        }
        if ( preg_match( '/flight|fly|airport|arrival|departure|narita|haneda|kansai\s*airport/', $lower ) ) {
            return array( 'mode' => 'flight', 'label' => 'Flight', 'icon' => 'fa-plane' );
        }
        if ( preg_match( '/ferry|boat|cruise|ship/', $lower ) ) {
            return array( 'mode' => 'ferry', 'label' => 'Ferry', 'icon' => 'fa-ship' );
        }
        if ( preg_match( '/train|metro|subway|\bjr\b|rail/', $lower ) ) {
            return array( 'mode' => 'train', 'label' => 'Local Train', 'icon' => 'fa-train-subway' );
        }
        if ( preg_match( '/bus|coach|drive|transfer/', $lower ) ) {
            return array( 'mode' => 'bus', 'label' => 'Private Coach', 'icon' => 'fa-bus' );
        }
        if ( preg_match( '/\bwalk|stroll|on\s*foot/', $lower ) ) {
            return array( 'mode' => 'walk', 'label' => 'Walking Tour', 'icon' => 'fa-person-walking' );
        }
        return $is_local_hop
            ? array( 'mode' => 'bus', 'label' => 'Private Coach', 'icon' => 'fa-bus' )
            : array( 'mode' => 'shinkansen', 'label' => 'Shinkansen', 'icon' => 'fa-train' );
    };

    // Saved editor route map overrides from WP Admin Meta Box (_kh_route_days)
    $saved_route_days = get_post_meta( get_the_ID(), '_kh_route_days', true );
    if ( ! is_array( $saved_route_days ) ) {
        $saved_route_days = array();
    }

    $transport_catalog = array(
        'shinkansen' => array( 'mode' => 'shinkansen', 'label' => 'Shinkansen',    'icon' => 'fa-train' ),
        'train'      => array( 'mode' => 'train',      'label' => 'Local Train',   'icon' => 'fa-train-subway' ),
        'bus'        => array( 'mode' => 'bus',        'label' => 'Private Coach', 'icon' => 'fa-bus' ),
        'flight'     => array( 'mode' => 'flight',     'label' => 'Flight',        'icon' => 'fa-plane' ),
        'ferry'      => array( 'mode' => 'ferry',      'label' => 'Ferry',         'icon' => 'fa-ship' ),
        'walk'       => array( 'mode' => 'walk',       'label' => 'Walking Tour',  'icon' => 'fa-person-walking' ),
    );

    $default_city = $detect_city( get_the_title() . ' ' . (string) $kh_f('prefecture_name', $current_post_id) );
    if ( ! $default_city ) {
        $default_city = $jp_cities['tokyo'];
    }

    $route_stops = array();
    $prev_city   = null;
    foreach ( $days as $i => $day ) {
        $custom = isset( $saved_route_days[ $i ] ) ? $saved_route_days[ $i ] : array();
        $found_city = null;

        // 1. Editor-entered exact Lat/Lng takes highest priority (works for ANY place in Japan!)
        if ( ! empty( $custom['lat'] ) && ! empty( $custom['lng'] ) && is_numeric( $custom['lat'] ) && is_numeric( $custom['lng'] ) ) {
            $found_city = array(
                'name' => ! empty( $custom['place'] ) ? $custom['place'] : ( $day['title'] ? wp_strip_all_tags( $day['title'] ) : 'Japan' ),
                'lat'  => (float) $custom['lat'],
                'lng'  => (float) $custom['lng'],
            );
        } elseif ( ! empty( $custom['place'] ) ) {
            $found_city = $detect_city( $custom['place'] );
        }

        // 2. Fallback: auto-detect from Day title FIRST (most specific), then activity
        if ( ! $found_city ) {
            $found_city = $detect_city( $day['title'] );
        }
        if ( ! $found_city ) {
            $found_city = $detect_city( $day['activity'] );
        }
        if ( ! $found_city ) {
            $found_city = $prev_city ? $prev_city : $default_city;
        }

        $same_city = ( $prev_city && $prev_city['name'] === $found_city['name'] );
        $is_local_hop = $same_city;
        if ( ! $is_local_hop && $prev_city ) {
            // Distance approx in km: if < 65 km, treat as local train/coach hop (not Shinkansen!)
            $dlat = ( $found_city['lat'] - $prev_city['lat'] ) * 111.0;
            $dlng = ( $found_city['lng'] - $prev_city['lng'] ) * 91.0;
            if ( sqrt( $dlat * $dlat + $dlng * $dlng ) < 65.0 ) {
                $is_local_hop = true;
            }
        }

        // Transport: editor dropdown first, else auto-detect
        if ( ! empty( $custom['transport'] ) && isset( $transport_catalog[ $custom['transport'] ] ) ) {
            $transport = $transport_catalog[ $custom['transport'] ];
        } else {
            $transport = $detect_transport( $day['title'] . ' ' . $day['activity'], $is_local_hop );
        }
        $prev_city = $found_city;

        $days[ $i ]['city']      = $found_city['name'];
        $days[ $i ]['transport'] = $transport;

        $route_stops[] = array(
            'day'            => (int) $i,
            'dayLabel'       => 'Day ' . str_pad( $i, 2, '0', STR_PAD_LEFT ),
            'title'          => $day['title'] ? wp_strip_all_tags( $day['title'] ) : ( 'Day ' . $i ),
            'city'           => $found_city['name'],
            'lat'            => $found_city['lat'],
            'lng'            => $found_city['lng'],
            'transportMode'  => $transport['mode'],
            'transportLabel' => $transport['label'],
            'transportIcon'  => $transport['icon'],
        );
    }

    // International Flight Route Configuration (Nepal <-> Transit <-> Japan)
    $kh_airports = array(
        'KTM' => array( 'code' => 'KTM', 'name' => 'Kathmandu',       'lat' => 27.6966, 'lng' => 85.3591 ),
        // Transit hubs
        'BKK' => array( 'code' => 'BKK', 'name' => 'Bangkok',         'lat' => 13.6900, 'lng' => 100.7501 ),
        'HKG' => array( 'code' => 'HKG', 'name' => 'Hong Kong',       'lat' => 22.3080, 'lng' => 113.9185 ),
        'KUL' => array( 'code' => 'KUL', 'name' => 'Kuala Lumpur',    'lat' => 2.7456,  'lng' => 101.7099 ),
        'SIN' => array( 'code' => 'SIN', 'name' => 'Singapore',       'lat' => 1.3644,  'lng' => 103.9915 ),
        'ICN' => array( 'code' => 'ICN', 'name' => 'Seoul',           'lat' => 37.4602, 'lng' => 126.4407 ),
        'DEL' => array( 'code' => 'DEL', 'name' => 'New Delhi',       'lat' => 28.5562, 'lng' => 77.1000 ),
        'CAN' => array( 'code' => 'CAN', 'name' => 'Guangzhou',       'lat' => 23.3924, 'lng' => 113.2988 ),
        'TFU' => array( 'code' => 'TFU', 'name' => 'Chengdu',         'lat' => 30.3125, 'lng' => 104.4413 ),
        // Japan airports
        'NRT' => array( 'code' => 'NRT', 'name' => 'Tokyo Narita',    'lat' => 35.7720, 'lng' => 140.3929 ),
        'HND' => array( 'code' => 'HND', 'name' => 'Tokyo Haneda',    'lat' => 35.5494, 'lng' => 139.7798 ),
        'KIX' => array( 'code' => 'KIX', 'name' => 'Osaka Kansai',    'lat' => 34.4320, 'lng' => 135.2304 ),
        'FUK' => array( 'code' => 'FUK', 'name' => 'Fukuoka',         'lat' => 33.5859, 'lng' => 130.4511 ),
        'NGO' => array( 'code' => 'NGO', 'name' => 'Nagoya',          'lat' => 34.8584, 'lng' => 136.8054 ),
        'CTS' => array( 'code' => 'CTS', 'name' => 'Sapporo',         'lat' => 42.7752, 'lng' => 141.6923 ),
    );
    $jp_airport_codes = array( 'NRT', 'HND', 'KIX', 'FUK', 'NGO', 'CTS' );

    $saved_flight = get_post_meta( get_the_ID(), '_kh_route_flight', true );
    if ( ! is_array( $saved_flight ) ) {
        $saved_flight = array();
    }

    $show_flight         = isset( $saved_flight['show_flight'] ) && (string) $saved_flight['show_flight'] === '1';
    $outbound_transit_id = ! empty( $saved_flight['outbound_transit'] ) ? strtoupper( sanitize_text_field( $saved_flight['outbound_transit'] ) ) : 'DIRECT';
    $arrival_id          = ! empty( $saved_flight['arrival_airport'] ) ? strtoupper( sanitize_text_field( $saved_flight['arrival_airport'] ) ) : 'AUTO';
    $departure_id        = ! empty( $saved_flight['departure_airport'] ) ? strtoupper( sanitize_text_field( $saved_flight['departure_airport'] ) ) : 'SAME';
    $return_transit_id   = ! empty( $saved_flight['return_transit'] ) ? strtoupper( sanitize_text_field( $saved_flight['return_transit'] ) ) : 'SAME';

    // Pick nearest Japan airport to stops[0] when arrival_airport === 'auto'
    if ( $arrival_id === 'AUTO' || ! in_array( $arrival_id, $jp_airport_codes, true ) ) {
        $arrival_id = 'NRT';
        if ( ! empty( $route_stops ) ) {
            $first_lat = $route_stops[0]['lat'];
            $first_lng = $route_stops[0]['lng'];
            $best_dist = PHP_FLOAT_MAX;
            foreach ( $jp_airport_codes as $code ) {
                $ap   = $kh_airports[ $code ];
                $dist = pow( $ap['lat'] - $first_lat, 2 ) + pow( $ap['lng'] - $first_lng, 2 );
                if ( $dist < $best_dist ) {
                    $best_dist  = $dist;
                    $arrival_id = $code;
                }
            }
        }
    }

    if ( $departure_id === 'SAME' || ! in_array( $departure_id, $jp_airport_codes, true ) ) {
        $departure_id = $arrival_id;
    }

    $outbound_transit = ( $outbound_transit_id !== 'DIRECT' && isset( $kh_airports[ $outbound_transit_id ] ) )
        ? $kh_airports[ $outbound_transit_id ]
        : null;

    if ( $return_transit_id === 'SAME' ) {
        $return_transit = $outbound_transit;
    } elseif ( $return_transit_id !== 'DIRECT' && isset( $kh_airports[ $return_transit_id ] ) ) {
        $return_transit = $kh_airports[ $return_transit_id ];
    } else {
        $return_transit = null;
    }

    $flight_config = array(
        'show'            => $show_flight,
        'origin'          => $kh_airports['KTM'],
        'outboundTransit' => $outbound_transit,
        'arrival'         => $kh_airports[ $arrival_id ],
        'departure'       => $kh_airports[ $departure_id ],
        'returnTransit'   => $return_transit,
    );

    $outbound_summary = $outbound_transit
        ? 'KTM → ' . $outbound_transit['code'] . ' (Transit) → ' . $arrival_id
        : 'KTM → ' . $arrival_id . ' (Direct)';
    $return_summary = $return_transit
        ? $departure_id . ' → ' . $return_transit['code'] . ' (Transit) → KTM'
        : $departure_id . ' → KTM (Direct)';

    // Cached OSRM road geometry from WordPress post meta
    $cached_geometry = get_post_meta( get_the_ID(), '_kh_route_geometry_cache', true );
    if ( ! is_array( $cached_geometry ) ) {
        $cached_geometry = array();
    }

    // Configuration payload passed to assets/js/destination-map.js
    $kh_map_config = array(
        'stops'            => $route_stops,
        'routeCache'       => $cached_geometry,
        'flight'           => $flight_config,
        'postId'           => (int) get_the_ID(),
        'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
        'nonce'            => wp_create_nonce( 'kh_route_cache_nonce' ),
        'destinationTitle' => get_the_title(),
    );
?>

<main id="main" class="kh-page bg-offwhite">

    <!-- === SECTION: Hero Banner === -->
    <header class="pt-[72px]">
        <div class="relative w-full h-[52vh] sm:h-[58vh] md:h-[66vh] bg-navy overflow-hidden">
            <img src="<?php echo esc_url( get_the_post_thumbnail_url(get_the_ID(), 'full') ?: 'https://images.unsplash.com/photo-1542051841857-5f90071e7989?auto=format&fit=crop&w=1920&q=80' ); ?>" alt="<?php echo esc_attr( get_the_title() . ' — Japan educational tour destination' ); ?>" fetchpriority="high" class="w-full h-full object-cover">
            
            <div class="absolute inset-0 bg-gradient-to-t from-navy/85 via-navy/45 to-navy/30"></div>
            
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-[5%] z-10 max-w-5xl mx-auto">
                <?php if ( $duration ) : ?>
                    <span class="inline-flex items-center gap-2.5 text-white/95 text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.25em] mb-4 bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-1.5 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-light"></span>
                        <?php echo esc_html($duration); ?> Programme
                    </span>
                <?php endif; ?>
                <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-playfair font-bold text-white leading-[1.12] mb-4 sm:mb-5"><?php the_title(); ?></h1>
                <?php if ( $subtitle ) : ?>
                    <p class="text-white/90 text-sm sm:text-base md:text-xl font-light max-w-2xl leading-relaxed"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- === SECTION: Quick Snapshot Bar === -->
    <section class="relative z-20 -mt-8 sm:-mt-10 px-[5%]">
        <div class="max-w-7xl mx-auto">
            <div class="kh-card bg-white rounded-2xl border border-mgray shadow-sm p-5 sm:p-6 md:p-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 md:gap-8">
                    <div class="flex items-center sm:items-start gap-3.5 sm:gap-4 min-w-0">
                        <div class="kh-icon-badge w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-school text-base sm:text-lg" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-muted mb-0.5">Programme For</p>
                            <p class="font-playfair font-bold text-navy text-base sm:text-lg leading-snug break-words"><?php echo esc_html( ( ! empty( $suitable_grades ) && $suitable_grades !== 'Grades 8–12' ) ? $suitable_grades : 'Schools, Teachers & Grades 8–12' ); ?></p>
                        </div>
                    </div>

                    <div class="flex items-center sm:items-start gap-3.5 sm:gap-4 min-w-0">
                        <div class="kh-icon-badge w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                            <i class="fa-regular fa-calendar text-base sm:text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-muted mb-0.5">Duration</p>
                            <p class="font-playfair font-bold text-navy text-base sm:text-lg leading-snug break-words"><?php echo $duration ? esc_html($duration) : 'Flexible Schedule'; ?></p>
                        </div>
                    </div>

                    <div class="flex items-center sm:items-start gap-3.5 sm:gap-4 min-w-0">
                        <div class="kh-icon-badge w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-users text-base sm:text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-muted mb-0.5">Group Size</p>
                            <p class="font-playfair font-bold text-navy text-base sm:text-lg leading-snug break-words"><?php echo $group_size ? esc_html($group_size) : 'School & Custom Groups'; ?></p>
                        </div>
                    </div>

                    <div class="flex items-center sm:items-start gap-3.5 sm:gap-4 min-w-0">
                        <div class="kh-icon-badge w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-compass text-base sm:text-lg" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-muted mb-0.5">Tour Level</p>
                            <p class="font-playfair font-bold text-navy text-base sm:text-lg leading-snug break-words"><?php echo $tour_level ? esc_html($tour_level) : 'Guided Educational'; ?></p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-4 border-t border-navy/[0.07] flex flex-wrap items-center justify-center sm:justify-between gap-3 text-[12px] text-muted">
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-shield-halved text-brand" aria-hidden="true"></i> 24/7 Japan–Nepal Supervision</span>
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-comments text-brand" aria-hidden="true"></i> Direct Parent &amp; School Updates</span>
                    <span class="inline-flex items-center gap-2"><i class="fa-solid fa-file-invoice text-brand" aria-hidden="true"></i> 100% Itemised School Quotation</span>
                </div>
            </div>
        </div>
    </section>

    <!-- === SECTION: Hybrid Itinerary & Interactive Map Grid === -->
    <section class="pt-14 md:pt-20 pb-12 md:pb-16 px-[5%]">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-3 mb-2">
                        <span class="w-8 h-[1.5px] bg-brand"></span>
                        <span class="text-brand font-bold uppercase tracking-[3px] text-[10px]">Interactive Route &amp; Schedule</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-playfair font-bold text-navy">Daily Itinerary &amp; Japan Route Map</h2>
                </div>
                <?php if ( $days ) : ?>
                <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
                    <button type="button" id="khPlayRouteBtn" aria-pressed="false" class="inline-flex items-center justify-center gap-2 bg-navy text-white text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl hover:bg-brand transition-colors cursor-pointer border-0 shadow-sm">
                        <i class="fa-solid fa-play text-[10px]" aria-hidden="true"></i>
                        <span>Play Route</span>
                    </button>
                    <button type="button" id="khResetMapBtn" class="inline-flex items-center justify-center gap-2 bg-white text-navy text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl border border-mgray hover:border-brand hover:text-brand transition-colors cursor-pointer">
                        <i class="fa-solid fa-expand text-[10px]" aria-hidden="true"></i>
                        <span>Full Route</span>
                    </button>
                    <?php if ( $show_flight ) : ?>
                    <button type="button" id="khFlightRouteBtn" aria-pressed="false" class="kh-flight-btn inline-flex items-center justify-center gap-2 text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl cursor-pointer shadow-sm">
                        <span aria-hidden="true">✈️</span>
                        <span>Flight Route</span>
                    </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <?php if ( $days ) : ?>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    <!-- LEFT (7 cols): Clean Hybrid Itinerary Table (Stacks cleanly on Mobile) -->
                    <div class="lg:col-span-7 order-2 lg:order-1">
                        <div class="kh-card bg-white rounded-2xl border border-mgray overflow-hidden">
                            <!-- Desktop Table Header -->
                            <div class="hidden md:grid md:grid-cols-12 bg-offwhite border-b border-mgray px-5 py-3.5 text-[11px] text-navy font-bold uppercase tracking-wider">
                                <div class="col-span-2">Day</div>
                                <div class="col-span-4">Destination &amp; Transport</div>
                                <div class="col-span-6">Experience Details</div>
                            </div>

                            <!-- Rows (Responsive: Card-stack on mobile, Table-row on md+) -->
                            <div class="divide-y divide-mgray">
                                <?php $idx = 0; foreach ( $days as $i => $day ) : ?>
                                    <div class="kh-day-row <?php echo $idx === 0 ? 'is-active' : ''; ?> grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4 p-5 items-start" data-stop-index="<?php echo esc_attr( $idx ); ?>" tabindex="0" role="button" aria-label="View <?php echo esc_attr( 'Day ' . $i . ' - ' . $day['city'] ); ?> on map">
                                        
                                        <!-- Day Badge -->
                                        <div class="md:col-span-2 flex items-center justify-between md:justify-start gap-3">
                                            <div class="kh-day-badge w-11 h-11 rounded-full bg-navy text-white flex flex-col items-center justify-center shadow-sm shrink-0">
                                                <span class="text-[8px] font-bold uppercase tracking-wider text-brand-light leading-none">Day</span>
                                                <span class="font-playfair font-bold text-sm leading-tight"><?php echo str_pad( $i, 2, '0', STR_PAD_LEFT ); ?></span>
                                            </div>
                                            <!-- Mobile-only quick badges -->
                                            <div class="flex md:hidden flex-wrap items-center gap-1.5">
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-navy bg-offwhite border border-mgray px-2.5 py-0.5 rounded-full">
                                                    <i class="fa-solid fa-location-dot text-brand text-[10px]"></i>
                                                    <?php echo esc_html( $day['city'] ); ?>
                                                </span>
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand bg-brand/10 px-2.5 py-0.5 rounded-full">
                                                    <i class="fa-solid <?php echo esc_attr( $day['transport']['icon'] ); ?> text-[10px]"></i>
                                                    <?php echo esc_html( $day['transport']['label'] ); ?>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Title + City & Transport Badges -->
                                        <div class="md:col-span-4 min-w-0">
                                            <?php if ( $day['title'] ) : ?>
                                                <strong class="block font-playfair font-bold text-navy text-base leading-snug mb-2">
                                                    <?php echo esc_html( $day['title'] ); ?>
                                                </strong>
                                            <?php endif; ?>
                                            <div class="hidden md:flex flex-wrap items-center gap-1.5">
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-navy bg-offwhite border border-mgray px-2.5 py-0.5 rounded-full">
                                                    <i class="fa-solid fa-location-dot text-brand text-[10px]"></i>
                                                    <?php echo esc_html( $day['city'] ); ?>
                                                </span>
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand bg-brand/10 px-2.5 py-0.5 rounded-full">
                                                    <i class="fa-solid <?php echo esc_attr( $day['transport']['icon'] ); ?> text-[10px]"></i>
                                                    <?php echo esc_html( $day['transport']['label'] ); ?>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Activity Details -->
                                        <div class="md:col-span-6 min-w-0">
                                            <?php if ( $day['activity'] ) : ?>
                                                <div class="text-sm text-muted leading-relaxed space-y-1.5">
                                                    <?php echo wp_kses_post( $day['activity'] ); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                <?php $idx++; endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT (5 cols): Sticky Interactive Leaflet.js Japan Route Map -->
                    <div class="lg:col-span-5 order-1 lg:order-2 lg:sticky lg:top-24">
                        <div class="kh-card bg-white rounded-2xl border border-mgray overflow-hidden shadow-sm">
                            <!-- Map Top Bar -->
                            <div class="px-4 py-3 bg-offwhite border-b border-mgray flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 text-xs font-bold text-navy">
                                    <i class="fa-solid fa-map-location-dot text-brand"></i>
                                    Japan Route Map
                                </span>
                                <div class="flex flex-wrap items-center gap-2.5 text-[10px] sm:text-[11px] text-muted font-medium">
                                    <span class="inline-flex items-center gap-1"><i class="fa-solid fa-train text-brand"></i> Shinkansen</span>
                                    <span class="inline-flex items-center gap-1"><i class="fa-solid fa-bus text-brand"></i> Coach</span>
                                    <span class="inline-flex items-center gap-1"><i class="fa-solid fa-plane text-brand"></i> Flight</span>
                                </div>
                            </div>

                            <!-- Real Leaflet Map Container -->
                            <div id="khLeafletMap" class="kh-leaflet-map w-full h-[300px] sm:h-[360px] lg:h-[460px] bg-[#eef4fa]"></div>

                            <!-- Active Stop Details Strip -->
                            <div id="khInfoStrip" aria-live="polite" class="px-4 py-3.5 bg-white border-t border-mgray flex flex-wrap items-center justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span id="khInfoDay" class="inline-flex items-center px-2.5 py-1 rounded-lg bg-navy text-white text-[10px] font-bold uppercase tracking-wider shrink-0">Day 01</span>
                                    <div class="min-w-0">
                                        <span id="khInfoCity" class="font-playfair font-bold text-navy text-sm sm:text-base block leading-tight truncate"></span>
                                        <span id="khInfoTitle" class="text-muted text-xs block truncate"></span>
                                    </div>
                                </div>
                                <span id="khInfoTransport" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-brand/10 text-brand text-[11px] font-semibold shrink-0"></span>
                            </div>

                            <?php if ( $show_flight ) : ?>
                            <!-- Compact International Flight Summary Strip -->
                            <div class="kh-flight-strip px-4 py-2.5 text-[11px] leading-relaxed text-navy">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-semibold">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-plane-departure text-amber-600 text-[10px]"></i>
                                        <span>Outbound:</span>
                                        <span class="text-brand"><?php echo esc_html( $outbound_summary ); ?></span>
                                    </span>
                                    <span class="hidden sm:inline text-muted/60">|</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-plane-arrival text-amber-600 text-[10px]"></i>
                                        <span>Return:</span>
                                        <span class="text-brand"><?php echo esc_html( $return_summary ); ?></span>
                                    </span>
                                </div>
                                <p class="text-[10px] text-muted mt-0.5 mb-0">Flight routing subject to airline schedule</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                <script>
                window.khDestinationMapConfig = <?php echo wp_json_encode( $kh_map_config ); ?>;
                </script>
            <?php else : ?>
                <div class="kh-card bg-white rounded-2xl border border-mgray p-8 text-center">
                    <div class="kh-icon-badge w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center mx-auto mb-4">
                        <i class="fa-regular fa-map text-lg"></i>
                    </div>
                    <h3 class="font-playfair font-bold text-xl text-navy mb-2">Tailored Day-by-Day Schedule</h3>
                    <p class="text-muted text-sm leading-relaxed max-w-lg mx-auto mb-6">
                        We customise the daily learning schedule around your school calendar, student age group, and curriculum focus. Get in touch to receive the full day-by-day itinerary pack.
                    </p>
                    <a href="<?php echo esc_url( home_url('/booking/') . '?dest=' . urlencode( get_the_title() ) ); ?>" class="inline-flex items-center gap-2 bg-brand text-white text-xs font-bold uppercase tracking-widest px-6 py-3.5 rounded-xl hover:bg-navy transition-colors">
                        Request Detailed Schedule &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- === SECTION: Learning Outcomes & Programme Overview === -->
    <section class="py-12 md:py-20 px-[5%] border-t border-mgray bg-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 xl:gap-16 relative z-10">
            
            <!-- Left Column: Overview + Learning Objectives -->
            <div class="lg:col-span-7 xl:col-span-8 space-y-12">

                <!-- Programme Description -->
                <div>
                    <div class="inline-flex items-center gap-3 mb-3">
                        <span class="w-8 h-[1.5px] bg-brand"></span>
                        <span class="text-brand font-bold uppercase tracking-[3px] text-[10px]">Programme Overview</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-playfair font-bold text-navy mb-5">About This Journey</h2>
                    <div class="text-muted text-[15px] leading-relaxed space-y-4">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- === SECTION: Practical Details === -->
                <div class="kh-card bg-offwhite rounded-2xl border border-mgray p-6 sm:p-8">
                    <div class="mb-6 pb-5 border-b border-mgray">
                        <span class="text-brand font-bold uppercase tracking-[3px] text-[10px] block mb-2">Practical Details</span>
                        <h3 class="text-2xl font-playfair font-bold text-navy">Learning Objectives &amp; Practical Overview</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex items-start gap-4">
                            <div class="kh-icon-badge w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-bed text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-navy text-lg mb-1">Accommodation</h4>
                                <p class="text-muted text-sm leading-relaxed">Carefully vetted student-friendly hotels and traditional ryokans with safe, convenient neighbourhood access.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="kh-icon-badge w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-utensils text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-navy text-lg mb-1">Meals</h4>
                                <p class="text-muted text-sm leading-relaxed">Balanced daily meals blending Japanese cuisine with vegetarian, halal-friendly, and allergy-aware options.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="kh-icon-badge w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-train-subway text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-navy text-lg mb-1">Transport</h4>
                                <p class="text-muted text-sm leading-relaxed">Seamless airport transfers, private chartered coaches, and iconic Shinkansen bullet train journeys.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="kh-icon-badge w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-book-open-reader text-base"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-navy text-lg mb-1">Guided Learning</h4>
                                <p class="text-muted text-sm leading-relaxed">Dedicated bilingual coordinators, curated STEM &amp; cultural workshops, and structured reflection sessions.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- === SECTION: Booking CTA Sidebar === -->
            <div class="lg:col-span-5 xl:col-span-4">
                <div class="sticky top-28 space-y-8">
                    
                    <!-- Package Investment Card -->
                    <div class="bg-navy text-white p-7 sm:p-8 rounded-2xl shadow-lg border border-white/10">
                        <span class="text-brand-light text-[10px] font-bold uppercase tracking-[0.22em] mb-3 block">Package Investment</span>
                        <div class="mb-6 border-b border-white/10 pb-6">
                            <p class="text-3xl sm:text-4xl font-playfair font-bold tracking-tight mb-2"><?php echo $price ? esc_html($price) : 'On Request'; ?></p>
                            <p class="text-xs text-white/75 font-light">Request a tailored quote for your school or travel group</p>
                        </div>
                        
                        <div class="space-y-3.5 mb-8 text-sm">
                            <div class="flex justify-between items-center py-1 border-b border-white/5 gap-3">
                                <span class="text-white/70">Suitable Grades</span>
                                <span class="font-semibold text-white text-right"><?php echo esc_html($suitable_grades); ?></span>
                            </div>
                            <?php if ( $duration ) : ?>
                            <div class="flex justify-between items-center py-1 border-b border-white/5 gap-3">
                                <span class="text-white/70">Duration</span>
                                <span class="font-semibold text-white text-right"><?php echo esc_html($duration); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if ( $group_size ) : ?>
                            <div class="flex justify-between items-center py-1 border-b border-white/5 gap-3">
                                <span class="text-white/70">Group Size</span>
                                <span class="font-semibold text-white text-right"><?php echo esc_html($group_size); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if ( $tour_level ) : ?>
                            <div class="flex justify-between items-center py-1 gap-3">
                                <span class="text-white/70">Tour Level</span>
                                <span class="font-semibold text-white text-right"><?php echo esc_html($tour_level); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <a href="<?php echo esc_url( home_url('/booking/') . '?dest=' . urlencode( get_the_title() ) ); ?>" class="block text-center w-full bg-brand text-white py-4 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-white hover:text-navy transition-all duration-300 shadow-sm no-underline">
                            Request a Tour Proposal
                        </a>
                    </div>

                    <!-- === SECTION: Inclusions & Exclusions === -->
                    <?php if ( $included || $excluded ) : ?>
                    <div class="kh-card bg-white rounded-2xl border border-mgray overflow-hidden">
                        <div class="divide-y divide-mgray">
                            <?php if ( $included ) : ?>
                            <div class="p-6 sm:p-7">
                                <div class="flex items-center gap-2.5 mb-4">
                                    <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs font-bold">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-navy">What&rsquo;s Included</h3>
                                </div>
                                <ul class="space-y-2.5 text-sm text-muted list-disc pl-5 leading-relaxed">
                                    <?php echo wp_kses_post($included); ?>
                                </ul>
                            </div>
                            <?php endif; ?>

                            <?php if ( $excluded ) : ?>
                            <div class="p-6 sm:p-7 bg-offwhite/60">
                                <div class="flex items-center gap-2.5 mb-4">
                                    <span class="w-7 h-7 rounded-full bg-rose-50 text-rose-700 flex items-center justify-center text-xs font-bold">
                                        <i class="fa-solid fa-xmark"></i>
                                    </span>
                                    <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-navy">Not Included</h3>
                                </div>
                                <ul class="space-y-2.5 text-sm text-muted list-disc pl-5 leading-relaxed">
                                    <?php echo wp_kses_post($excluded); ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php else : ?>
                    <div class="kh-card bg-white rounded-2xl border border-mgray p-6 sm:p-7">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="kh-icon-badge w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-list-check text-sm"></i>
                            </div>
                            <h3 class="font-playfair font-bold text-lg text-navy">Inclusions &amp; Logistics</h3>
                        </div>
                        <p class="text-muted text-sm leading-relaxed mb-4">
                            Every proposal includes a transparent breakdown of accommodation, meals, ground transport, guided workshops, and optional travel insurance.
                        </p>
                        <a href="<?php echo esc_url( home_url('/travel-contact/') ); ?>" class="text-brand text-xs font-bold uppercase tracking-widest hover:text-navy transition-colors inline-flex items-center gap-1.5 no-underline">
                            Ask for Full Breakdown &rarr;
                        </a>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </section>

</main>

<?php 
endwhile; 
// Standard WordPress Footer for 'footer-travel.php'
get_footer('travel');
?>
