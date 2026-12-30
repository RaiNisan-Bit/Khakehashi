<?php
/**
 * Travel Gallery Custom Post Type, Category Taxonomy, Admin UI & Query Helper.
 *
 * Manages curated photo gallery entries for the Resources gallery and Homepage
 * carousel without exposing public single/archive URLs or search results.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. TRAVEL GALLERY CPT & CATEGORY TAXONOMY REGISTRATION
 * ============================================================================ */

/**
 * 1. Register `travel_gallery` Custom Post Type & `gallery_category` Taxonomy.
 */
function kh_register_travel_gallery_cpt() {
	$labels = array(
		'name'                  => _x( 'Travel Gallery', 'Post type general name', 'khakehashi' ),
		'singular_name'         => _x( 'Photo', 'Post type singular name', 'khakehashi' ),
		'menu_name'             => _x( 'Travel Gallery', 'Admin Menu text', 'khakehashi' ),
		'name_admin_bar'        => _x( 'Photo', 'Add New on Toolbar', 'khakehashi' ),
		'add_new'               => __( 'Add New Photo', 'khakehashi' ),
		'add_new_item'          => __( 'Add New Photo', 'khakehashi' ),
		'new_item'              => __( 'New Photo', 'khakehashi' ),
		'edit_item'             => __( 'Edit Photo', 'khakehashi' ),
		'view_item'             => __( 'View Photo', 'khakehashi' ),
		'all_items'             => __( 'All Photos', 'khakehashi' ),
		'search_items'          => __( 'Search Photos', 'khakehashi' ),
		'not_found'             => __( 'No gallery photos found.', 'khakehashi' ),
		'not_found_in_trash'    => __( 'No gallery photos found in Trash.', 'khakehashi' ),
		'featured_image'        => __( 'Gallery Photo', 'khakehashi' ),
		'set_featured_image'    => __( 'Set gallery photo', 'khakehashi' ),
		'remove_featured_image' => __( 'Remove gallery photo', 'khakehashi' ),
		'use_featured_image'    => __( 'Use as gallery photo', 'khakehashi' ),
	);

	register_post_type(
		'travel_gallery',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-format-gallery',
			'menu_position'       => 28,
			'supports'            => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	$tax_labels = array(
		'name'              => _x( 'Categories', 'taxonomy general name', 'khakehashi' ),
		'singular_name'     => _x( 'Category', 'taxonomy singular name', 'khakehashi' ),
		'search_items'      => __( 'Search Categories', 'khakehashi' ),
		'all_items'         => __( 'All Categories', 'khakehashi' ),
		'parent_item'       => __( 'Parent Category', 'khakehashi' ),
		'parent_item_colon' => __( 'Parent Category:', 'khakehashi' ),
		'edit_item'         => __( 'Edit Category', 'khakehashi' ),
		'update_item'       => __( 'Update Category', 'khakehashi' ),
		'add_new_item'      => __( 'Add New Category', 'khakehashi' ),
		'new_item_name'     => __( 'New Category Name', 'khakehashi' ),
		'menu_name'         => __( 'Categories', 'khakehashi' ),
	);

	register_taxonomy(
		'gallery_category',
		array( 'travel_gallery' ),
		array(
			'labels'            => $tax_labels,
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
			'show_in_rest'      => false,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'kh_register_travel_gallery_cpt', 10 );

/**
 * 2. Relabel Excerpt Meta Box to "Lightbox Caption (Optional)" on `travel_gallery`.
 */
function kh_relabel_gallery_excerpt_meta_box() {
	remove_meta_box( 'postexcerpt', 'travel_gallery', 'normal' );
	add_meta_box(
		'postexcerpt',
		__( 'Lightbox Caption (Optional)', 'khakehashi' ),
		'kh_render_gallery_caption_meta_box',
		'travel_gallery',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_travel_gallery', 'kh_relabel_gallery_excerpt_meta_box' );

/**
 * Render the relabeled Lightbox Caption meta box.
 *
 * @param WP_Post $post Current post object.
 */
function kh_render_gallery_caption_meta_box( $post ) {
	?>
	<label class="screen-reader-text" for="excerpt"><?php esc_html_e( 'Lightbox Caption (Optional)', 'khakehashi' ); ?></label>
	<textarea rows="3" cols="40" name="excerpt" id="excerpt" style="width:100%;"><?php echo esc_textarea( $post->post_excerpt ); ?></textarea>
	<p class="description">
		<?php esc_html_e( 'Optional caption shown inside the lightbox when visitors click to expand this photo.', 'khakehashi' ); ?>
	</p>
	<?php
}

/**
 * 3. Admin List Table Columns for `travel_gallery`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kh_travel_gallery_admin_columns( $columns ) {
	return array(
		'cb'                        => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'kh_gal_thumb'              => __( 'Photo', 'khakehashi' ),
		'title'                     => __( 'Title', 'khakehashi' ),
		'taxonomy-gallery_category' => __( 'Categories', 'khakehashi' ),
		'kh_gal_order'              => __( 'Order', 'khakehashi' ),
		'date'                      => isset( $columns['date'] ) ? $columns['date'] : __( 'Date', 'khakehashi' ),
	);
}
add_filter( 'manage_travel_gallery_posts_columns', 'kh_travel_gallery_admin_columns' );

/**
 * Populate custom admin columns for `travel_gallery`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kh_travel_gallery_admin_column_content( $column, $post_id ) {
	if ( 'kh_gal_thumb' === $column ) {
		$thumb_id = get_post_thumbnail_id( $post_id );
		if ( $thumb_id ) {
			$thumb_url = wp_get_attachment_image_url( $thumb_id, 'thumbnail' );
			if ( $thumb_url ) {
				echo '<img src="' . esc_url( $thumb_url ) . '" alt="" width="60" height="45" style="width:60px;height:45px;object-fit:cover;border-radius:4px;display:block;border:1px solid #e2e8f0;" />';
				return;
			}
		}
		echo '<span style="display:inline-flex;align-items:center;justify-content:center;width:60px;height:45px;border-radius:4px;background:#f1f5f9;color:#94a3b8;font-size:11px;">No img</span>';
	} elseif ( 'kh_gal_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_travel_gallery_posts_custom_column', 'kh_travel_gallery_admin_column_content', 10, 2 );

/**
 * Make Order column sortable.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function kh_travel_gallery_sortable_columns( $columns ) {
	$columns['kh_gal_order'] = 'menu_order';
	return $columns;
}
add_filter( 'manage_edit-travel_gallery_sortable_columns', 'kh_travel_gallery_sortable_columns' );

/**
 * Styling for `travel_gallery` admin list table.
 */
function kh_travel_gallery_admin_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-travel_gallery' !== $screen->id ) {
		return;
	}
	?>
	<style id="kh-gallery-admin-css">
		.wp-list-table .column-kh_gal_thumb { width: 76px; }
		.wp-list-table .column-kh_gal_order { width: 80px; }
	</style>
	<?php
}
add_action( 'admin_head', 'kh_travel_gallery_admin_styles' );

/**
 * 4. Helper: Return default fallback gallery items so carousels never render empty.
 *
 * @return array[]
 */
function kh_get_gallery_fallback_items() {
	$assets = get_template_directory_uri() . '/assets';

	return array(
		array(
			'title'     => 'Tokyo',
			'caption'   => 'Tokyo — Innovation, STEM discovery, university visits, and modern Japanese culture.',
			'thumb_url' => $assets . '/tokyo-thumb.jpg',
			'full_url'  => $assets . '/tokyo-hero.jpg',
			'alt'       => 'Tokyo educational tour highlight',
			'category'  => 'Destinations',
		),
		array(
			'title'     => 'Kyoto',
			'caption'   => 'Kyoto — Heritage temples, traditional arts, and immersive cultural workshops.',
			'thumb_url' => $assets . '/kyoto-thumb.jpg',
			'full_url'  => $assets . '/kyoto-hero.jpg',
			'alt'       => 'Kyoto educational tour highlight',
			'category'  => 'Destinations',
		),
		array(
			'title'     => 'Osaka',
			'caption'   => 'Osaka — Historic landmarks, vibrant food culture, and interactive learning.',
			'thumb_url' => $assets . '/osaka-thumb.jpg',
			'full_url'  => $assets . '/osaka-hero.jpg',
			'alt'       => 'Osaka educational tour highlight',
			'category'  => 'Destinations',
		),
		array(
			'title'     => 'Student Experience',
			'caption'   => 'Guided group learning, peer collaboration, and memorable cultural exchange.',
			'thumb_url' => $assets . '/student-3-thumb.jpg',
			'full_url'  => $assets . '/student-hero2.jpg',
			'alt'       => 'Students on educational tour in Japan',
			'category'  => 'Student Life',
		),
	);
}

/**
 * 5. Helper: Query Travel Gallery items for templates.
 *
 * Always uses sized intermediates (`medium_large` for thumbnails and `kh_lightbox`
 * or `large` for lightbox full view) — never raw `full` originals.
 * Falls back to the 4 curated default items when 0 `travel_gallery` posts exist.
 *
 * @param int    $limit    Maximum number of photos to return. Default 24.
 * @param string $category Optional `gallery_category` slug (or term ID) to filter by.
 * @return array[] Array of items with keys:
 *                 ['title', 'caption', 'thumb_url', 'full_url', 'alt', 'category'].
 */
function kh_get_gallery_items( $limit = 24, $category = '' ) {
	$query_args = array(
		'post_type'      => 'travel_gallery',
		'post_status'    => 'publish',
		'posts_per_page' => (int) $limit,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	);

	if ( ! empty( $category ) ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'gallery_category',
				'field'    => is_numeric( $category ) ? 'term_id' : 'slug',
				'terms'    => is_numeric( $category ) ? (int) $category : sanitize_title( $category ),
			),
		);
	}

	$query = new WP_Query( $query_args );

	$thumb_ids = array();
	foreach ( $query->posts as $photo_post ) {
		$tid = (int) get_post_thumbnail_id( $photo_post->ID );
		if ( $tid ) {
			$thumb_ids[] = $tid;
		}
	}
	if ( ! empty( $thumb_ids ) ) {
		_prime_post_caches( array_unique( $thumb_ids ), false, true );
	}

	$items = array();

	foreach ( $query->posts as $photo_post ) {
		$thumb_id = get_post_thumbnail_id( $photo_post->ID );
		if ( ! $thumb_id ) {
			continue;
		}

		// Thumbnail: prefer `medium_large`, fall back to `medium` (never raw `full`).
		$thumb_src = wp_get_attachment_image_src( $thumb_id, 'medium_large' );
		if ( ! $thumb_src || empty( $thumb_src[0] ) ) {
			$thumb_src = wp_get_attachment_image_src( $thumb_id, 'medium' );
		}
		$thumb_url = ( $thumb_src && ! empty( $thumb_src[0] ) ) ? $thumb_src[0] : '';

		// Lightbox image: prefer `kh_lightbox` intermediate, else `large` (never raw `full`).
		$lightbox_src = wp_get_attachment_image_src( $thumb_id, 'kh_lightbox' );
		if ( $lightbox_src && ! empty( $lightbox_src[0] ) && ! empty( $lightbox_src[3] ) ) {
			$full_url = $lightbox_src[0];
		} else {
			$large_src = wp_get_attachment_image_src( $thumb_id, 'large' );
			$full_url  = ( $large_src && ! empty( $large_src[0] ) ) ? $large_src[0] : $thumb_url;
		}

		if ( empty( $thumb_url ) ) {
			continue;
		}

		$title   = get_the_title( $photo_post );
		$caption = trim( (string) $photo_post->post_excerpt );
		$alt     = trim( (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$alt = $title;
		}

		$terms    = get_the_terms( $photo_post->ID, 'gallery_category' );
		$cat_name = '';
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			$cat_name = $terms[0]->name;
		}

		$items[] = array(
			'title'     => $title,
			'caption'   => $caption,
			'thumb_url' => $thumb_url,
			'full_url'  => $full_url,
			'alt'       => $alt,
			'category'  => $cat_name,
		);
	}

	if ( empty( $items ) && empty( $category ) ) {
		$fallbacks = kh_get_gallery_fallback_items();
		if ( $limit > 0 ) {
			return array_slice( $fallbacks, 0, (int) $limit );
		}
		return $fallbacks;
	}

	return $items;
}

/* ============================================================================
 * 4. EDUCATION CONSULTANCY GALLERY CPT (`edu_gallery` & `edu_gallery_category`)
 * ============================================================================ */

function kh_register_edu_gallery_cpt() {
	$labels = array(
		'name'                  => _x( 'Education Gallery', 'Post type general name', 'khakehashi' ),
		'singular_name'         => _x( 'Photo', 'Post type singular name', 'khakehashi' ),
		'menu_name'             => _x( 'Education Gallery', 'Admin Menu text', 'khakehashi' ),
		'add_new'               => __( 'Add New Photo', 'khakehashi' ),
		'add_new_item'          => __( 'Add New Photo', 'khakehashi' ),
		'edit_item'             => __( 'Edit Photo', 'khakehashi' ),
		'all_items'             => __( 'All Photos', 'khakehashi' ),
		'featured_image'        => __( 'Gallery Photo', 'khakehashi' ),
		'set_featured_image'    => __( 'Set gallery photo', 'khakehashi' ),
		'remove_featured_image' => __( 'Remove gallery photo', 'khakehashi' ),
		'use_featured_image'    => __( 'Use as gallery photo', 'khakehashi' ),
	);

	register_post_type(
		'edu_gallery',
		array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-images-alt2',
			'menu_position'       => 31,
			'supports'            => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'edu_gallery_category',
		array( 'edu_gallery' ),
		array(
			'labels'            => array(
				'name'          => __( 'Categories', 'khakehashi' ),
				'singular_name' => __( 'Category', 'khakehashi' ),
				'menu_name'     => __( 'Categories', 'khakehashi' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
			'show_in_rest'      => false,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'kh_register_edu_gallery_cpt', 10 );

function kh_relabel_edu_gallery_excerpt_meta_box() {
	remove_meta_box( 'postexcerpt', 'edu_gallery', 'normal' );
	add_meta_box(
		'postexcerpt',
		__( 'Lightbox Caption (Optional)', 'khakehashi' ),
		'kh_render_gallery_caption_meta_box',
		'edu_gallery',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_edu_gallery', 'kh_relabel_edu_gallery_excerpt_meta_box' );

function kh_get_edu_gallery_items( $limit = 16 ) {
	$posts = get_posts(
		array(
			'post_type'      => 'edu_gallery',
			'post_status'    => 'publish',
			'posts_per_page' => (int) $limit,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);

	$items = array();
	foreach ( $posts as $p ) {
		$thumb_id = get_post_thumbnail_id( $p->ID );
		if ( ! $thumb_id ) {
			continue;
		}
		$thumb_url = wp_get_attachment_image_url( $thumb_id, 'large' ) ?: wp_get_attachment_url( $thumb_id );
		$full_url  = wp_get_attachment_image_url( $thumb_id, 'full' ) ?: $thumb_url;
		if ( empty( $thumb_url ) ) {
			continue;
		}
		$terms    = get_the_terms( $p->ID, 'edu_gallery_category' );
		$cat_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Campus & Students';
		$items[]  = array(
			'title'     => get_the_title( $p->ID ),
			'caption'   => trim( wp_strip_all_tags( (string) $p->post_excerpt ) ),
			'thumb_url' => $thumb_url,
			'full_url'  => $full_url,
			'category'  => $cat_name,
		);
	}

	if ( empty( $items ) ) {
		$base = get_template_directory_uri() . '/assets/';
		return array(
			array(
				'title'     => 'Tokyo Campus & Student Life',
				'caption'   => 'Nepali students thriving in Japanese language schools and universities.',
				'thumb_url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=900',
				'full_url'  => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1400',
				'category'  => 'Campus & Students',
			),
			array(
				'title'     => 'Japanese Language Preparation',
				'caption'   => 'Interactive JLPT & JFT-Basic classes at Khakehashi Kathmandu.',
				'thumb_url' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=900',
				'full_url'  => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1400',
				'category'  => 'Kathmandu Classes',
			),
			array(
				'title'     => 'University & Career Guidance',
				'caption'   => 'Personalized counseling for COE documentation and university admissions.',
				'thumb_url' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=900',
				'full_url'  => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=1400',
				'category'  => 'Counseling',
			),
			array(
				'title'     => 'Cultural Immersion in Japan',
				'caption'   => 'Exploring Japanese heritage, teamwork, and everyday student life.',
				'thumb_url' => $base . 'who.jpg',
				'full_url'  => $base . 'who.jpg',
				'category'  => 'Japan Life',
			),
		);
	}

	return $items;
}
