<?php
/**
 * Homepage Hero Slides Custom Post Type (`hero_slide`)
 *
 * Moves Education homepage hero slider management out of page ACF fields into a
 * dedicated WordPress CPT so admins can add, reorder, replace Featured Images,
 * and manage unlimited slides from WP Admin -> Hero Slides.
 *
 * @package Khakehashi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. REGISTER `hero_slide` CPT
 * ============================================================================ */

function kh_register_hero_slide_cpt() {
	register_post_type(
		'hero_slide',
		array(
			'labels'              => array(
				'name'               => 'Hero Slides',
				'singular_name'      => 'Hero Slide',
				'menu_name'          => 'Hero Slides',
				'add_new'            => 'Add New Slide',
				'add_new_item'       => 'Add New Hero Slide',
				'edit_item'          => 'Edit Hero Slide',
				'new_item'           => 'New Hero Slide',
				'view_item'          => 'View Hero Slide',
				'search_items'       => 'Search Hero Slides',
				'not_found'          => 'No hero slides found.',
				'featured_image'     => 'Slide Image',
				'set_featured_image' => 'Set slide image',
				'remove_featured_image' => 'Remove slide image',
				'use_featured_image' => 'Use as slide image',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_icon'           => 'dashicons-images-alt2',
			'menu_position'       => 26,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'kh_register_hero_slide_cpt' );

/* ============================================================================
 * 2. METABOX FOR SUBTITLE & CTA BUTTONS
 * ============================================================================ */

function kh_add_hero_slide_metabox() {
	add_meta_box(
		'kh_hero_slide_meta',
		'Hero Slide Content & Buttons',
		'kh_render_hero_slide_metabox',
		'hero_slide',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kh_add_hero_slide_metabox' );

function kh_render_hero_slide_metabox( $post ) {
	wp_nonce_field( 'kh_hero_slide_save', 'kh_hero_slide_nonce' );
	$subtitle  = get_post_meta( $post->ID, '_kh_hs_subtitle', true );
	$btn1_text = get_post_meta( $post->ID, '_kh_hs_btn1_text', true );
	$btn1_url  = get_post_meta( $post->ID, '_kh_hs_btn1_url', true );
	$btn2_text = get_post_meta( $post->ID, '_kh_hs_btn2_text', true );
	$btn2_url  = get_post_meta( $post->ID, '_kh_hs_btn2_url', true );
	$fallback  = get_post_meta( $post->ID, '_kh_hs_image_url', true );
	?>
	<p class="description" style="margin-bottom:12px;">
		Use the <strong>Title</strong> above as the slide heading, set the <strong>Slide Image</strong> (Featured Image) in the right sidebar, and set <strong>Order</strong> under Page Attributes to control slide order (0, 1, 2...).
	</p>
	<table class="form-table">
		<tr>
			<th><label for="kh_hs_subtitle">Subheading</label></th>
			<td>
				<textarea id="kh_hs_subtitle" name="kh_hs_subtitle" rows="2" style="width:100%;" placeholder="Short supporting sentence shown under the hero heading..."><?php echo esc_textarea( $subtitle ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="kh_hs_btn1_text">Primary Button Text</label></th>
			<td>
				<input type="text" id="kh_hs_btn1_text" name="kh_hs_btn1_text" value="<?php echo esc_attr( $btn1_text ); ?>" class="regular-text" placeholder="Chat with a Consultant" />
			</td>
		</tr>
		<tr>
			<th><label for="kh_hs_btn1_url">Primary Button URL</label></th>
			<td>
				<input type="url" id="kh_hs_btn1_url" name="kh_hs_btn1_url" value="<?php echo esc_attr( $btn1_url ); ?>" class="large-text" placeholder="https://wa.me/9779768582326" />
			</td>
		</tr>
		<tr>
			<th><label for="kh_hs_btn2_text">Secondary Button Text</label></th>
			<td>
				<input type="text" id="kh_hs_btn2_text" name="kh_hs_btn2_text" value="<?php echo esc_attr( $btn2_text ); ?>" class="regular-text" placeholder="Our Services" />
			</td>
		</tr>
		<tr>
			<th><label for="kh_hs_btn2_url">Secondary Button URL</label></th>
			<td>
				<input type="url" id="kh_hs_btn2_url" name="kh_hs_btn2_url" value="<?php echo esc_attr( $btn2_url ); ?>" class="large-text" placeholder="<?php echo esc_attr( get_permalink( 18 ) ?: home_url( '/services/' ) ); ?>" />
			</td>
		</tr>
		<?php if ( ! empty( $fallback ) && ! has_post_thumbnail( $post->ID ) ) : ?>
		<tr>
			<th><label for="kh_hs_image_url">Fallback Image URL</label></th>
			<td>
				<input type="url" id="kh_hs_image_url" name="kh_hs_image_url" value="<?php echo esc_attr( $fallback ); ?>" class="large-text" />
				<p class="description">Set a <strong>Slide Image</strong> in the right sidebar to override this URL.</p>
			</td>
		</tr>
		<?php endif; ?>
	</table>
	<?php
}

function kh_save_hero_slide_metabox( $post_id ) {
	if ( ! isset( $_POST['kh_hero_slide_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kh_hero_slide_nonce'] ), 'kh_hero_slide_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_kh_hs_subtitle', isset( $_POST['kh_hs_subtitle'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kh_hs_subtitle'] ) ) : '' );
	update_post_meta( $post_id, '_kh_hs_btn1_text', isset( $_POST['kh_hs_btn1_text'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_hs_btn1_text'] ) ) : '' );
	update_post_meta( $post_id, '_kh_hs_btn1_url', isset( $_POST['kh_hs_btn1_url'] ) ? esc_url_raw( wp_unslash( $_POST['kh_hs_btn1_url'] ) ) : '' );
	update_post_meta( $post_id, '_kh_hs_btn2_text', isset( $_POST['kh_hs_btn2_text'] ) ? sanitize_text_field( wp_unslash( $_POST['kh_hs_btn2_text'] ) ) : '' );
	update_post_meta( $post_id, '_kh_hs_btn2_url', isset( $_POST['kh_hs_btn2_url'] ) ? esc_url_raw( wp_unslash( $_POST['kh_hs_btn2_url'] ) ) : '' );

	if ( isset( $_POST['kh_hs_image_url'] ) ) {
		update_post_meta( $post_id, '_kh_hs_image_url', esc_url_raw( wp_unslash( $_POST['kh_hs_image_url'] ) ) );
	}
}
add_action( 'save_post_hero_slide', 'kh_save_hero_slide_metabox' );

/* ============================================================================
 * 3. ADMIN LIST COLUMNS (THUMBNAIL + SUBHEADING + ORDER)
 * ============================================================================ */

function kh_hero_slide_admin_columns( $columns ) {
	$new = array();
	$new['cb']            = $columns['cb'];
	$new['kh_hs_thumb']   = 'Slide Image';
	$new['title']         = 'Slide Heading';
	$new['kh_hs_sub']     = 'Subheading';
	$new['kh_hs_order']   = 'Order';
	$new['date']          = $columns['date'];
	return $new;
}
add_filter( 'manage_hero_slide_posts_columns', 'kh_hero_slide_admin_columns' );

function kh_hero_slide_admin_column_content( $column, $post_id ) {
	if ( 'kh_hs_thumb' === $column ) {
		$img = kh_get_hero_slide_image_url( $post_id );
		if ( $img ) {
			echo '<img src="' . esc_url( $img ) . '" alt="" style="width:96px;height:54px;object-fit:cover;border-radius:6px;border:1px solid #dcdcde;" />';
		} else {
			echo '<span style="color:#888;">No image</span>';
		}
	} elseif ( 'kh_hs_sub' === $column ) {
		$sub = get_post_meta( $post_id, '_kh_hs_subtitle', true );
		echo esc_html( wp_trim_words( $sub, 14, '...' ) );
	} elseif ( 'kh_hs_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_hero_slide_posts_custom_column', 'kh_hero_slide_admin_column_content', 10, 2 );

/* ============================================================================
 * 4. HELPER: GET SLIDE IMAGE URL & QUERY SLIDES
 * ============================================================================ */

function kh_get_hero_slide_image_url( $post_id ) {
	$thumb = get_the_post_thumbnail_url( $post_id, 'full' );
	if ( $thumb ) {
		return $thumb;
	}
	$fallback = get_post_meta( $post_id, '_kh_hs_image_url', true );
	return $fallback ? (string) $fallback : '';
}

function kh_get_education_hero_slides( $fallback_post_id = 0 ) {
	$slides = array();
	$query  = new WP_Query(
		array(
			'post_type'      => 'hero_slide',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$default_btn2_url = get_permalink( 18 );
	if ( ! $default_btn2_url ) {
		$default_btn2_url = home_url( '/services/' );
	}

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid      = get_the_ID();
			$img_url  = kh_get_hero_slide_image_url( $pid );
			$title    = get_the_title( $pid );
			$subtitle = (string) get_post_meta( $pid, '_kh_hs_subtitle', true );
			$b1_text  = (string) get_post_meta( $pid, '_kh_hs_btn1_text', true );
			$b1_url   = (string) get_post_meta( $pid, '_kh_hs_btn1_url', true );
			$b2_text  = (string) get_post_meta( $pid, '_kh_hs_btn2_text', true );
			$b2_url   = (string) get_post_meta( $pid, '_kh_hs_btn2_url', true );

			$slides[] = array(
				'image'     => $img_url,
				'alt'       => $title ? $title : 'Khakehashi Japan',
				'title'     => $title,
				'subtitle'  => $subtitle,
				'btn1_text' => '' !== trim( $b1_text ) ? $b1_text : 'Chat with a Consultant',
				'btn1_url'  => '' !== trim( $b1_url ) ? $b1_url : 'https://wa.me/9779768582326',
				'btn2_text' => '' !== trim( $b2_text ) ? $b2_text : 'Our Services',
				'btn2_url'  => '' !== trim( $b2_url ) ? $b2_url : $default_btn2_url,
			);
		}
		wp_reset_postdata();
	}

	if ( ! empty( $slides ) ) {
		return $slides;
	}

	// Fallback to legacy Education page custom fields if no CPT slides exist yet.
	$ref_id = $fallback_post_id ? (int) $fallback_post_id : get_the_ID();
	for ( $i = 1; $i <= 3; $i++ ) {
		$img = function_exists( 'kh_get_field' ) ? kh_get_field( "hero_image_{$i}", $ref_id ) : '';
		if ( is_array( $img ) && ! empty( $img['url'] ) ) {
			$img = $img['url'];
		}
		$ttl = function_exists( 'kh_get_field' ) ? (string) kh_get_field( "hero_title_{$i}", $ref_id ) : '';
		$sub = function_exists( 'kh_get_field' ) ? (string) kh_get_field( "sub_heading_{$i}", $ref_id ) : '';

		if ( ! empty( $img ) || '' !== trim( $ttl ) ) {
			$slides[] = array(
				'image'     => (string) $img,
				'alt'       => '' !== trim( $ttl ) ? $ttl : 'Japan Slide ' . $i,
				'title'     => $ttl,
				'subtitle'  => $sub,
				'btn1_text' => 'Chat with a Consultant',
				'btn1_url'  => 'https://wa.me/9779768582326',
				'btn2_text' => 'Our Services',
				'btn2_url'  => $default_btn2_url,
			);
		}
	}

	return $slides;
}

/* ============================================================================
 * 5. ONE-TIME AUTO-MIGRATION FROM LEGACY EDUCATION HERO FIELDS
 * ============================================================================ */

function kh_maybe_seed_hero_slides() {
	if ( get_option( 'kh_hero_slides_seeded_v1' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'hero_slide',
			'post_status'    => array( 'publish', 'draft', 'pending' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		update_option( 'kh_hero_slides_seeded_v1', '1', false );
		return;
	}

	// Locate the Education homepage (by slug `education` or `page-education.php` template).
	$edu_page_id = 0;
	$edu_by_slug = get_page_by_path( 'education' );
	if ( $edu_by_slug && 'publish' === $edu_by_slug->post_status ) {
		$edu_page_id = (int) $edu_by_slug->ID;
	}
	if ( ! $edu_page_id ) {
		$edu_pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'meta_key'       => '_wp_page_template',
				'meta_value'     => 'page-education.php',
				'fields'         => 'ids',
			)
		);
		if ( ! empty( $edu_pages ) ) {
			$edu_page_id = (int) $edu_pages[0];
		}
	}

	if ( ! $edu_page_id ) {
		return;
	}

	$created = 0;

	for ( $i = 1; $i <= 3; $i++ ) {
		$raw_meta_img = get_post_meta( $edu_page_id, "hero_image_{$i}", true );
		$img          = function_exists( 'kh_get_field' ) ? kh_get_field( "hero_image_{$i}", $edu_page_id ) : $raw_meta_img;
		$att_id       = is_numeric( $raw_meta_img ) ? absint( $raw_meta_img ) : 0;

		if ( is_array( $img ) ) {
			if ( ! $att_id && ! empty( $img['ID'] ) ) {
				$att_id = absint( $img['ID'] );
			}
			$img = ! empty( $img['url'] ) ? (string) $img['url'] : '';
		} elseif ( is_numeric( $img ) ) {
			$att_id = absint( $img );
			$img    = (string) wp_get_attachment_url( $att_id );
		} else {
			$img = (string) $img;
		}

		$ttl = function_exists( 'kh_get_field' ) ? trim( (string) kh_get_field( "hero_title_{$i}", $edu_page_id ) ) : '';
		if ( '' === $ttl ) {
			$ttl = trim( (string) get_post_meta( $edu_page_id, "hero_title_{$i}", true ) );
		}
		$sub = function_exists( 'kh_get_field' ) ? trim( (string) kh_get_field( "sub_heading_{$i}", $edu_page_id ) ) : '';
		if ( '' === $sub ) {
			$sub = trim( (string) get_post_meta( $edu_page_id, "sub_heading_{$i}", true ) );
		}

		if ( '' === $img && '' === $ttl ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'   => 'hero_slide',
				'post_status' => 'publish',
				'post_title'  => '' !== $ttl ? $ttl : 'Hero Slide ' . $i,
				'menu_order'  => $i - 1,
			),
			true
		);

		if ( ! is_wp_error( $post_id ) && $post_id ) {
			update_post_meta( $post_id, '_kh_hs_subtitle', $sub );
			if ( ! $att_id && '' !== $img ) {
				$att_id = attachment_url_to_postid( $img );
			}
			if ( $att_id ) {
				set_post_thumbnail( $post_id, $att_id );
			} elseif ( '' !== $img ) {
				update_post_meta( $post_id, '_kh_hs_image_url', esc_url_raw( $img ) );
			}
			$created++;
		}
	}

	if ( $created > 0 ) {
		update_option( 'kh_hero_slides_seeded_v1', '1', false );
	}
}
add_action( 'init', 'kh_maybe_seed_hero_slides', 25 );
