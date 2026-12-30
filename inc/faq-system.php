<?php
/**
 * Travel FAQ Custom Post Type, Admin UI, Query Helper & Initial Seeder.
 *
 * Manages Frequently Asked Questions for the Resources page and Homepage
 * without exposing public single/archive URLs or search results.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. TRAVEL FAQ CUSTOM POST TYPE REGISTRATION
 * ============================================================================ */

/**
 * 1. Register `travel_faq` Custom Post Type.
 */
function kh_register_travel_faq_cpt() {
	$labels = array(
		'name'                  => _x( 'Travel FAQs', 'Post type general name', 'khakehashi' ),
		'singular_name'         => _x( 'FAQ', 'Post type singular name', 'khakehashi' ),
		'menu_name'             => _x( 'Travel FAQs', 'Admin Menu text', 'khakehashi' ),
		'name_admin_bar'        => _x( 'FAQ', 'Add New on Toolbar', 'khakehashi' ),
		'add_new'               => __( 'Add New FAQ', 'khakehashi' ),
		'add_new_item'          => __( 'Add New FAQ', 'khakehashi' ),
		'new_item'              => __( 'New FAQ', 'khakehashi' ),
		'edit_item'             => __( 'Edit FAQ', 'khakehashi' ),
		'view_item'             => __( 'View FAQ', 'khakehashi' ),
		'all_items'             => __( 'All FAQs', 'khakehashi' ),
		'search_items'          => __( 'Search FAQs', 'khakehashi' ),
		'not_found'             => __( 'No FAQs found.', 'khakehashi' ),
		'not_found_in_trash'    => __( 'No FAQs found in Trash.', 'khakehashi' ),
	);

	register_post_type(
		'travel_faq',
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
			'menu_icon'           => 'dashicons-editor-help',
			'menu_position'       => 27,
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'kh_register_travel_faq_cpt', 10 );

/**
 * 2. Register "Display Settings" Meta Box on `travel_faq`.
 */
function kh_register_faq_meta_boxes() {
	add_meta_box(
		'kh_faq_options',
		__( 'Display Settings', 'khakehashi' ),
		'kh_render_faq_options_meta_box',
		'travel_faq',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes_travel_faq', 'kh_register_faq_meta_boxes' );

/**
 * Render the Display Settings meta box.
 *
 * @param WP_Post $post Current post object.
 */
function kh_render_faq_options_meta_box( $post ) {
	wp_nonce_field( 'kh_save_faq_options', 'kh_faq_options_nonce' );
	$show_home = get_post_meta( $post->ID, '_kh_faq_show_home', true );
	?>
	<p>
		<label for="kh_faq_show_home" style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
			<input
				type="checkbox"
				id="kh_faq_show_home"
				name="kh_faq_show_home"
				value="1"
				<?php checked( $show_home, '1' ); ?>
			/>
			<span><?php esc_html_e( 'Show on Homepage', 'khakehashi' ); ?></span>
		</label>
	</p>
	<p class="description">
		<?php esc_html_e( 'Feature this FAQ in the homepage accordion. Use Page Attributes → Order to control display sequence.', 'khakehashi' ); ?>
	</p>
	<?php
}

/**
 * Save Display Settings meta box value.
 *
 * @param int $post_id Post ID.
 */
function kh_save_faq_options_meta( $post_id ) {
	if ( ! isset( $_POST['kh_faq_options_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kh_faq_options_nonce'] ) ), 'kh_save_faq_options' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['kh_faq_show_home'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['kh_faq_show_home'] ) ) ) {
		update_post_meta( $post_id, '_kh_faq_show_home', '1' );
	} else {
		delete_post_meta( $post_id, '_kh_faq_show_home' );
	}
}
add_action( 'save_post_travel_faq', 'kh_save_faq_options_meta' );

/**
 * 3. Admin List Table Columns for `travel_faq`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kh_travel_faq_admin_columns( $columns ) {
	return array(
		'cb'           => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'title'        => __( 'Question', 'khakehashi' ),
		'kh_faq_home'  => __( 'Homepage', 'khakehashi' ),
		'kh_faq_order' => __( 'Order', 'khakehashi' ),
		'date'         => isset( $columns['date'] ) ? $columns['date'] : __( 'Date', 'khakehashi' ),
	);
}
add_filter( 'manage_travel_faq_posts_columns', 'kh_travel_faq_admin_columns' );

/**
 * Populate custom admin columns for `travel_faq`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kh_travel_faq_admin_column_content( $column, $post_id ) {
	if ( 'kh_faq_home' === $column ) {
		$show_home = get_post_meta( $post_id, '_kh_faq_show_home', true );
		if ( '1' === $show_home ) {
			echo '<span class="kh-faq-pill-yes">' . esc_html__( 'Yes', 'khakehashi' ) . '</span>';
		} else {
			echo '<span style="color:#94a3b8;">&mdash;</span>';
		}
	} elseif ( 'kh_faq_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_travel_faq_posts_custom_column', 'kh_travel_faq_admin_column_content', 10, 2 );

/**
 * Make Order column sortable.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function kh_travel_faq_sortable_columns( $columns ) {
	$columns['kh_faq_order'] = 'menu_order';
	return $columns;
}
add_filter( 'manage_edit-travel_faq_sortable_columns', 'kh_travel_faq_sortable_columns' );

/**
 * Styling for `travel_faq` admin list table.
 */
function kh_travel_faq_admin_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-travel_faq' !== $screen->id ) {
		return;
	}
	?>
	<style id="kh-faq-admin-css">
		.wp-list-table .column-kh_faq_home { width: 110px; }
		.wp-list-table .column-kh_faq_order { width: 80px; }
		.kh-faq-pill-yes {
			display: inline-block;
			padding: 2px 10px;
			border-radius: 9999px;
			background: #dcfce7;
			color: #166534;
			font-size: 12px;
			font-weight: 600;
			line-height: 1.5;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'kh_travel_faq_admin_styles' );

/**
 * 4. Helper: Query Travel FAQs for templates.
 *
 * @param array $args {
 *     Optional arguments.
 *     @type string $context 'all' or 'homepage'. Default 'all'.
 *     @type int    $limit   Number of FAQs to return. Default -1 for 'all', 5 for 'homepage'.
 * }
 * @return array[] Array of associative arrays:
 *                 ['id', 'question', 'answer', 'show_home', 'order'].
 */
function kh_get_travel_faqs( $args = array() ) {
	$context = isset( $args['context'] ) && 'homepage' === $args['context'] ? 'homepage' : 'all';

	if ( isset( $args['limit'] ) && is_numeric( $args['limit'] ) ) {
		$limit = (int) $args['limit'];
	} else {
		$limit = ( 'homepage' === $context ) ? 5 : -1;
	}

	$base_query_args = array(
		'post_type'              => 'travel_faq',
		'post_status'            => 'publish',
		'posts_per_page'         => $limit,
		'orderby'                => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	);

	$query_args = $base_query_args;

	if ( 'homepage' === $context ) {
		$query_args['meta_query'] = array(
			array(
				'key'     => '_kh_faq_show_home',
				'value'   => '1',
				'compare' => '=',
			),
		);
	}

	$query = new WP_Query( $query_args );
	$posts = $query->posts;

	// Fallback for homepage: if no FAQs are explicitly flagged for homepage, show top published FAQs.
	if ( 'homepage' === $context && empty( $posts ) ) {
		$fallback_query = new WP_Query( $base_query_args );
		$posts          = $fallback_query->posts;
	}

	$items = array();
	foreach ( $posts as $faq_post ) {
		$items[] = array(
			'id'        => (int) $faq_post->ID,
			'question'  => get_the_title( $faq_post ),
			'answer'    => apply_filters( 'the_content', $faq_post->post_content ),
			'show_home' => '1' === get_post_meta( $faq_post->ID, '_kh_faq_show_home', true ),
			'order'     => (int) $faq_post->menu_order,
		);
	}

	return $items;
}

/**
 * 5. One-Time Seeder for Initial Travel FAQs.
 */
function kh_seed_initial_travel_faqs() {
	if ( get_option( 'kh_travel_faqs_seeded_v1' ) ) {
		return;
	}

	$counts = wp_count_posts( 'travel_faq' );
	if ( $counts && isset( $counts->publish ) && (int) $counts->publish > 0 ) {
		update_option( 'kh_travel_faqs_seeded_v1', 1, false );
		return;
	}

	$seed_faqs = array(
		array(
			'title'     => 'Who are these educational tours designed for?',
			'content'   => 'Our educational tours are designed primarily for Grades 8–12 school groups from Nepal, with tailored options available for colleges, families, and custom institutional groups.',
			'show_home' => true,
			'order'     => 1,
		),
		array(
			'title'     => 'How do we request a tailored school proposal?',
			'content'   => 'Use the Plan Your Tour or Request a Proposal form to share your approximate group size, preferred travel window, grade levels, and learning themes. Our team prepares an itemised itinerary and quotation for school leadership and parents to review.',
			'show_home' => true,
			'order'     => 2,
		),
		array(
			'title'     => 'What safety and supervision information is provided?',
			'content'   => 'Visit our Safety & Info page for our core safety framework. Confirmed supervision ratios, vetted accommodation and transport partners, travel insurance documentation, and 24/7 emergency protocols are provided in writing in every school’s pre-departure safety pack.',
			'show_home' => true,
			'order'     => 3,
		),
		array(
			'title'     => 'Can we customise the itinerary for our curriculum and budget?',
			'content'   => 'Yes. Sample itineraries are starting points — every school programme is customised around your academic objectives, preferred learning themes, trip duration, and target budget range.',
			'show_home' => true,
			'order'     => 4,
		),
		array(
			'title'     => 'What passport, visa, and consent documents are required?',
			'content'   => 'Every participant needs a valid passport with at least six months remaining, signed parent/guardian consent and medical disclosure forms, and Japan group visa documentation. We provide a step-by-step document checklist and coordinator guidance well ahead of departure.',
			'show_home' => true,
			'order'     => 5,
		),
		array(
			'title'     => 'What is the recommended group size and teacher supervision?',
			'content'   => 'Most school groups range from 15 to 35 students accompanied by school teachers or chaperones alongside our local Japan coordinators. Exact group sizing and supervision ratios are confirmed during the proposal stage based on student age and activities.',
			'show_home' => false,
			'order'     => 6,
		),
	);

	foreach ( $seed_faqs as $faq ) {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'travel_faq',
				'post_status'  => 'publish',
				'post_title'   => $faq['title'],
				'post_content' => $faq['content'],
				'menu_order'   => $faq['order'],
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) && ! empty( $faq['show_home'] ) ) {
			update_post_meta( $post_id, '_kh_faq_show_home', '1' );
		}
	}

	update_option( 'kh_travel_faqs_seeded_v1', 1, false );
}
add_action( 'init', 'kh_seed_initial_travel_faqs', 20 );
