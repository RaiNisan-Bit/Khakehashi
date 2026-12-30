<?php
/**
 * Khakehashi Read-Only Booking & Inquiry CRM + Printable A4 Slip.
 *
 * - Locks `travel_booking` and `inquiry` CPTs against customer data tampering
 * - Restricts record deletion to Administrators (`manage_options`)
 * - Adds status workflow, internal staff notes, and status activity log
 * - Provides upgraded admin list columns, status filtering, and a standalone A4 print slip
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. CRM CONFIGURATION, STATUSES & PARSING HELPERS
 * ============================================================================ */

/**
 * Managed CRM post types.
 *
 * @return array
 */
function kh_crm_post_types() {
	return array( 'travel_booking', 'inquiry' );
}

/**
 * Shared status definitions for Bookings & Inquiries.
 *
 * @return array
 */
function kh_crm_get_statuses() {
	return array(
		'new'           => array(
			'label'  => 'New',
			'bg'     => '#fef3c7',
			'color'  => '#92400e',
			'border' => '#fde68a',
		),
		'proposal_sent' => array(
			'label'  => 'Proposal Sent',
			'bg'     => '#e0f2fe',
			'color'  => '#075985',
			'border' => '#bae6fd',
		),
		'confirmed'     => array(
			'label'  => 'Confirmed',
			'bg'     => '#d1fae5',
			'color'  => '#065f46',
			'border' => '#a7f3d0',
		),
		'completed'     => array(
			'label'  => 'Completed',
			'bg'     => '#e0e7ff',
			'color'  => '#3730a3',
			'border' => '#c7d2fe',
		),
		'cancelled'     => array(
			'label'  => 'Cancelled',
			'bg'     => '#ffe4e6',
			'color'  => '#9f1239',
			'border' => '#fecdd3',
		),
	);
}

/**
 * Retrieve normalized status key for a post (defaults to 'new').
 *
 * @param int $post_id Post ID.
 * @return string
 */
function kh_crm_get_post_status_key( $post_id ) {
	$statuses = kh_crm_get_statuses();
	$saved    = get_post_meta( $post_id, '_kh_status', true );
	if ( is_string( $saved ) && isset( $statuses[ $saved ] ) ) {
		return $saved;
	}
	return 'new';
}

/**
 * Render an inline-styled status pill badge.
 *
 * @param string $status_key Status key.
 * @return string HTML markup.
 */
function kh_crm_render_status_badge( $status_key ) {
	$statuses = kh_crm_get_statuses();
	$info     = isset( $statuses[ $status_key ] ) ? $statuses[ $status_key ] : $statuses['new'];

	return sprintf(
		'<span class="kh-crm-badge" style="background:%1$s;color:%2$s;border-color:%3$s;">%4$s</span>',
		esc_attr( $info['bg'] ),
		esc_attr( $info['color'] ),
		esc_attr( $info['border'] ),
		esc_html( $info['label'] )
	);
}

/**
 * Format reference number for a booking or inquiry.
 *
 * @param int    $post_id   Post ID.
 * @param string $post_type Optional post type.
 * @return string
 */
function kh_crm_get_ref_code( $post_id, $post_type = '' ) {
	if ( '' === $post_type ) {
		$post_type = get_post_type( $post_id );
	}
	$num = str_pad( (string) absint( $post_id ), 4, '0', STR_PAD_LEFT );
	if ( 'inquiry' === $post_type ) {
		return '#KH-INQ-' . $num;
	}
	return '#KH-' . $num;
}

/**
 * Build nonced URL for the standalone A4 Print Slip.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function kh_crm_get_print_url( $post_id ) {
	$post_id = absint( $post_id );
	$url     = add_query_arg(
		array(
			'action'  => 'kh_print_submission',
			'post_id' => $post_id,
		),
		admin_url( 'admin-post.php' )
	);
	return wp_nonce_url( $url, 'kh_print_submission_' . $post_id );
}

/**
 * Ordered field definitions for `travel_booking` submissions.
 *
 * @return array
 */
function kh_crm_get_booking_fields() {
	return array(
		'company'      => 'School / Organisation',
		'designation'  => 'Designation',
		'contact'      => 'Contact Person',
		'email'        => 'Email Address',
		'phone'        => 'Phone / WhatsApp',
		'purpose'      => 'Tour Purpose',
		'grades'       => 'Student Grades / Age Group',
		'group_size'   => 'Group Size',
		'destination'  => 'Destination',
		'duration'     => 'Preferred Duration',
		'date'         => 'Travel Date',
		'interests'    => 'Learning Interests',
		'requirements' => 'Special Requirements',
	);
}

/**
 * Parse an `inquiry` post into structured read-only fields with raw fallback.
 *
 * @param WP_Post $post Inquiry post object.
 * @return array
 */
function kh_crm_parse_inquiry( $post ) {
	$raw_content = isset( $post->post_content ) ? (string) $post->post_content : '';
	$normalized  = str_replace( array( "\r\n", "\r" ), "\n", $raw_content );

	$parsed = array(
		'is_structured' => false,
		'from'          => '',
		'email'         => '',
		'type'          => '',
		'message'       => '',
		'raw_title'     => isset( $post->post_title ) ? (string) $post->post_title : '',
		'raw_content'   => $raw_content,
	);

	if ( preg_match( '/^From:\s*(.*)$/mi', $normalized, $m_from ) ) {
		$parsed['from'] = trim( $m_from[1] );
	}
	if ( preg_match( '/^Email:\s*(.*)$/mi', $normalized, $m_email ) ) {
		$parsed['email'] = trim( $m_email[1] );
	}
	if ( preg_match( '/^Type:\s*(.*)$/mi', $normalized, $m_type ) ) {
		$parsed['type'] = trim( $m_type[1] );
	}
	if ( preg_match( '/^Message:\s*\n?(.*)$/mis', $normalized, $m_msg ) ) {
		$parsed['message'] = trim( $m_msg[1] );
	}

	if ( '' !== $parsed['from'] || '' !== $parsed['email'] || '' !== $parsed['type'] || '' !== $parsed['message'] ) {
		$parsed['is_structured'] = true;
	}

	return $parsed;
}

/**
 * 1. Lock CPT editor supports so customer submissions cannot be edited in the WP editor.
 */
function kh_crm_lock_cpt_editor_support() {
	remove_post_type_support( 'travel_booking', 'title' );
	remove_post_type_support( 'inquiry', 'title' );
	remove_post_type_support( 'inquiry', 'editor' );
}
add_action( 'init', 'kh_crm_lock_cpt_editor_support', 20 );

/**
 * 2. Prevent non-Administrators from deleting or trashing `travel_booking` / `inquiry` records.
 *
 * @param array  $caps    Primitive capabilities required.
 * @param string $cap     Capability being checked.
 * @param int    $user_id User ID.
 * @param array  $args    Additional context arguments.
 * @return array
 */
function kh_crm_restrict_deletion_to_admins( $caps, $cap, $user_id, $args ) {
	if ( 'delete_post' !== $cap ) {
		return $caps;
	}

	$post_id = isset( $args[0] ) ? absint( $args[0] ) : 0;
	if ( ! $post_id ) {
		return $caps;
	}

	if ( in_array( get_post_type( $post_id ), kh_crm_post_types(), true ) ) {
		return array( 'manage_options' );
	}

	return $caps;
}
add_filter( 'map_meta_cap', 'kh_crm_restrict_deletion_to_admins', 10, 4 );

/**
 * 2b. Remove bulk Trash/Delete actions for non-Administrators on CRM list tables.
 *
 * @param array $actions Registered bulk actions.
 * @return array
 */
function kh_crm_filter_bulk_actions( $actions ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		unset( $actions['trash'], $actions['delete'] );
	}
	return $actions;
}
add_filter( 'bulk_actions-edit-travel_booking', 'kh_crm_filter_bulk_actions' );
add_filter( 'bulk_actions-edit-inquiry', 'kh_crm_filter_bulk_actions' );

/**
 * 2c. Preserve original customer `post_title` and `post_content` on updates so
 * existing submissions cannot be altered even via crafted POST requests.
 *
 * @param array $data    Slashed post data to be saved.
 * @param array $postarr Raw post array including ID.
 * @return array
 */
function kh_crm_lock_submission_post_data( $data, $postarr ) {
	if ( empty( $data['post_type'] ) || ! in_array( $data['post_type'], kh_crm_post_types(), true ) ) {
		return $data;
	}

	if ( empty( $postarr['ID'] ) ) {
		return $data;
	}

	$original = get_post( absint( $postarr['ID'] ) );
	if ( $original && in_array( $original->post_type, kh_crm_post_types(), true ) ) {
		$data['post_title']   = wp_slash( $original->post_title );
		$data['post_content'] = wp_slash( $original->post_content );
	}

	return $data;
}
add_filter( 'wp_insert_post_data', 'kh_crm_lock_submission_post_data', 20, 2 );

/**
 * 3. Dashboard List Columns for `travel_booking`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kh_crm_booking_columns( $columns ) {
	return array(
		'cb'              => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'kh_ref'          => 'Ref No.',
		'title'           => 'School / Request',
		'kh_status'       => 'Status',
		'b2b_contact'     => 'Contact Person',
		'b2b_destination' => 'Destination',
		'b2b_grades'      => 'Grades',
		'b2b_group_size'  => 'Group Size',
		'b2b_date'        => 'Travel Date',
		'date'            => 'Submitted',
	);
}
add_filter( 'manage_travel_booking_posts_columns', 'kh_crm_booking_columns' );

/**
 * Render custom column cells for `travel_booking`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kh_crm_booking_column_content( $column, $post_id ) {
	if ( 'kh_ref' === $column ) {
		$ref  = kh_crm_get_ref_code( $post_id, 'travel_booking' );
		$link = get_edit_post_link( $post_id );
		if ( $link ) {
			echo '<a class="kh-crm-ref-link" href="' . esc_url( $link ) . '">' . esc_html( $ref ) . '</a>';
		} else {
			echo '<span class="kh-crm-ref-link">' . esc_html( $ref ) . '</span>';
		}
		return;
	}

	if ( 'kh_status' === $column ) {
		echo kh_crm_render_status_badge( kh_crm_get_post_status_key( $post_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	if ( 0 === strpos( $column, 'b2b_' ) ) {
		$value = get_post_meta( $post_id, '_' . $column, true );
		echo '' !== $value ? esc_html( $value ) : '<span class="kh-crm-muted">&mdash;</span>';
	}
}
add_action( 'manage_travel_booking_posts_custom_column', 'kh_crm_booking_column_content', 10, 2 );

/**
 * 4. Dashboard List Columns for `inquiry`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function kh_crm_inquiry_columns( $columns ) {
	return array(
		'cb'        => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'kh_ref'    => 'Ref No.',
		'title'     => 'Inquiry',
		'kh_status' => 'Status',
		'date'      => 'Submitted',
	);
}
add_filter( 'manage_inquiry_posts_columns', 'kh_crm_inquiry_columns' );

/**
 * Render custom column cells for `inquiry`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function kh_crm_inquiry_column_content( $column, $post_id ) {
	if ( 'kh_ref' === $column ) {
		$ref  = kh_crm_get_ref_code( $post_id, 'inquiry' );
		$link = get_edit_post_link( $post_id );
		if ( $link ) {
			echo '<a class="kh-crm-ref-link" href="' . esc_url( $link ) . '">' . esc_html( $ref ) . '</a>';
		} else {
			echo '<span class="kh-crm-ref-link">' . esc_html( $ref ) . '</span>';
		}
		return;
	}

	if ( 'kh_status' === $column ) {
		echo kh_crm_render_status_badge( kh_crm_get_post_status_key( $post_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'manage_inquiry_posts_custom_column', 'kh_crm_inquiry_column_content', 10, 2 );

/**
 * 5. Filter by Status dropdown on both list tables.
 *
 * @param string $post_type Current post type.
 */
function kh_crm_status_filter_dropdown( $post_type ) {
	if ( ! in_array( $post_type, kh_crm_post_types(), true ) ) {
		return;
	}

	$statuses = kh_crm_get_statuses();
	$selected = isset( $_GET['kh_status_filter'] ) ? sanitize_key( wp_unslash( $_GET['kh_status_filter'] ) ) : '';
	?>
	<label for="kh-status-filter" class="screen-reader-text">Filter by Status</label>
	<select name="kh_status_filter" id="kh-status-filter">
		<option value="">All Statuses</option>
		<?php foreach ( $statuses as $key => $info ) : ?>
			<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $selected, $key ); ?>>
				<?php echo esc_html( $info['label'] ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'kh_crm_status_filter_dropdown' );

/**
 * Apply status filter to main admin list query.
 *
 * @param WP_Query $query Current query instance.
 */
function kh_crm_apply_status_filter( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	if ( ! in_array( $post_type, kh_crm_post_types(), true ) ) {
		return;
	}

	$selected = isset( $_GET['kh_status_filter'] ) ? sanitize_key( wp_unslash( $_GET['kh_status_filter'] ) ) : '';
	$statuses = kh_crm_get_statuses();

	if ( '' === $selected || ! isset( $statuses[ $selected ] ) ) {
		return;
	}

	$meta_query = $query->get( 'meta_query' );
	if ( ! is_array( $meta_query ) ) {
		$meta_query = array();
	}

	if ( 'new' === $selected ) {
		$meta_query[] = array(
			'relation' => 'OR',
			array(
				'key'     => '_kh_status',
				'value'   => 'new',
				'compare' => '=',
			),
			array(
				'key'     => '_kh_status',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => '_kh_status',
				'value'   => '',
				'compare' => '=',
			),
		);
	} else {
		$meta_query[] = array(
			'key'     => '_kh_status',
			'value'   => $selected,
			'compare' => '=',
		);
	}

	$query->set( 'meta_query', $meta_query );
}
add_action( 'pre_get_posts', 'kh_crm_apply_status_filter' );

/**
 * 6. Row Actions: add "Print Slip" and remove "Quick Edit" to protect read-only title.
 *
 * @param array   $actions Existing row actions.
 * @param WP_Post $post    Current post object.
 * @return array
 */
function kh_crm_row_actions( $actions, $post ) {
	if ( ! $post || ! in_array( $post->post_type, kh_crm_post_types(), true ) ) {
		return $actions;
	}

	// Remove Quick Edit so customer submission titles cannot be altered from the list table.
	unset( $actions['inline hide-if-no-js'] );

	if ( current_user_can( 'edit_post', $post->ID ) && 'trash' !== $post->post_status ) {
		$print_url                = kh_crm_get_print_url( $post->ID );
		$actions['kh_print_slip'] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer" class="kh-crm-row-print">Print Slip</a>',
			esc_url( $print_url )
		);
	}

	return $actions;
}
add_filter( 'post_row_actions', 'kh_crm_row_actions', 10, 2 );

/**
 * 7. Register Edit Screen Meta Boxes for `travel_booking` and `inquiry`.
 */
function kh_crm_register_meta_boxes() {
	foreach ( kh_crm_post_types() as $post_type ) {
		add_meta_box(
			'kh_submission_readonly',
			'Customer Submission (Read-Only)',
			'kh_crm_render_readonly_metabox',
			$post_type,
			'normal',
			'high'
		);

		add_meta_box(
			'kh_submission_workflow',
			'Status, Staff Notes & Activity Log',
			'kh_crm_render_workflow_metabox',
			$post_type,
			'normal',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'kh_crm_register_meta_boxes' );

/**
 * Render Box 1: Customer Submission (Read-Only).
 *
 * @param WP_Post $post Current post object.
 */
function kh_crm_render_readonly_metabox( $post ) {
	$ref_code   = kh_crm_get_ref_code( $post->ID, $post->post_type );
	$status_key = kh_crm_get_post_status_key( $post->ID );
	$submitted  = get_the_date( 'M j, Y \a\t g:i A', $post );
	$print_url  = kh_crm_get_print_url( $post->ID );
	$type_label = ( 'inquiry' === $post->post_type ) ? 'General Travel Inquiry' : 'Educational Tour Booking Request';

	// Resolve client email for optional 1-click Open in Gmail compose link (zero SMTP dependency).
	$client_email = '';
	if ( 'travel_booking' === $post->post_type ) {
		$client_email = sanitize_email( (string) get_post_meta( $post->ID, '_b2b_email', true ) );
	} else {
		$inq_preview  = kh_crm_parse_inquiry( $post );
		$client_email = sanitize_email( (string) $inq_preview['email'] );
	}
	$gmail_url = '';
	if ( is_email( $client_email ) ) {
		$subject   = 'Re: ' . ( $post->post_title ? $post->post_title : $type_label ) . ' (' . $ref_code . ')';
		$gmail_url = add_query_arg(
			array(
				'view' => 'cm',
				'fs'   => '1',
				'to'   => $client_email,
				'su'   => $subject,
			),
			'https://mail.google.com/mail/'
		);
	}
	?>
	<div class="kh-crm-card">
		<div class="kh-crm-header">
			<div class="kh-crm-header-info">
				<div class="kh-crm-header-top">
					<span class="kh-crm-ref-pill"><?php echo esc_html( $ref_code ); ?></span>
					<span class="kh-crm-type-tag"><?php echo esc_html( $type_label ); ?></span>
				</div>
				<h2 class="kh-crm-record-title"><?php echo esc_html( $post->post_title ? $post->post_title : 'Untitled Submission' ); ?></h2>
				<div class="kh-crm-submitted-meta">Submitted on <?php echo esc_html( $submitted ); ?></div>
			</div>
			<div class="kh-crm-header-actions">
				<?php echo kh_crm_render_status_badge( $status_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $gmail_url ) : ?>
					<a href="<?php echo esc_url( $gmail_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-crm-gmail-btn">
						&#9993;&#65039; Open in Gmail
					</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( $print_url ); ?>" target="_blank" rel="noopener noreferrer" class="kh-crm-print-btn">
					&#128424;&#65039; Print / Save PDF Slip
				</a>
			</div>
		</div>

		<div class="kh-crm-body">
			<?php if ( 'travel_booking' === $post->post_type ) : ?>
				<div class="kh-crm-grid">
					<?php
					$fields      = kh_crm_get_booking_fields();
					$wide_fields = array( 'interests', 'requirements' );
					foreach ( $fields as $key => $label ) :
						$raw        = (string) get_post_meta( $post->ID, '_b2b_' . $key, true );
						$is_wide    = in_array( $key, $wide_fields, true );
						$item_class = $is_wide ? 'kh-crm-field kh-crm-field-wide' : 'kh-crm-field';
						?>
						<div class="<?php echo esc_attr( $item_class ); ?>">
							<div class="kh-crm-field-label"><?php echo esc_html( $label ); ?></div>
							<div class="kh-crm-field-value">
								<?php
								if ( '' === trim( $raw ) ) {
									echo '<span class="kh-crm-muted">&mdash;</span>';
								} elseif ( 'requirements' === $key ) {
									echo nl2br( esc_html( $raw ) );
								} else {
									echo esc_html( $raw );
								}
								?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<?php $inq = kh_crm_parse_inquiry( $post ); ?>
				<div class="kh-crm-grid">
					<?php if ( $inq['is_structured'] ) : ?>
						<div class="kh-crm-field">
							<div class="kh-crm-field-label">Sender Name</div>
							<div class="kh-crm-field-value"><?php echo '' !== $inq['from'] ? esc_html( $inq['from'] ) : '<span class="kh-crm-muted">&mdash;</span>'; ?></div>
						</div>
						<div class="kh-crm-field">
							<div class="kh-crm-field-label">Email Address</div>
							<div class="kh-crm-field-value"><?php echo '' !== $inq['email'] ? esc_html( $inq['email'] ) : '<span class="kh-crm-muted">&mdash;</span>'; ?></div>
						</div>
						<div class="kh-crm-field kh-crm-field-wide">
							<div class="kh-crm-field-label">Inquiry Category / Type</div>
							<div class="kh-crm-field-value"><?php echo '' !== $inq['type'] ? esc_html( $inq['type'] ) : '<span class="kh-crm-muted">&mdash;</span>'; ?></div>
						</div>
						<div class="kh-crm-field kh-crm-field-wide">
							<div class="kh-crm-field-label">Message</div>
							<div class="kh-crm-field-value">
								<?php echo '' !== $inq['message'] ? nl2br( esc_html( $inq['message'] ) ) : '<span class="kh-crm-muted">&mdash;</span>'; ?>
							</div>
						</div>
					<?php else : ?>
						<div class="kh-crm-field kh-crm-field-wide">
							<div class="kh-crm-field-label">Subject / Title</div>
							<div class="kh-crm-field-value"><?php echo '' !== trim( $inq['raw_title'] ) ? esc_html( $inq['raw_title'] ) : '<span class="kh-crm-muted">&mdash;</span>'; ?></div>
						</div>
						<div class="kh-crm-field kh-crm-field-wide">
							<div class="kh-crm-field-label">Submitted Details</div>
							<div class="kh-crm-field-value">
								<?php echo '' !== trim( $inq['raw_content'] ) ? nl2br( esc_html( $inq['raw_content'] ) ) : '<span class="kh-crm-muted">&mdash;</span>'; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="kh-crm-lock-notice">
				&#128274; Original customer submission is read-only to protect record integrity.
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render Box 2: Status, Staff Notes & Activity Log.
 *
 * @param WP_Post $post Current post object.
 */
function kh_crm_render_workflow_metabox( $post ) {
	wp_nonce_field( 'kh_save_workflow_action', 'kh_workflow_nonce' );

	$statuses       = kh_crm_get_statuses();
	$current_status = kh_crm_get_post_status_key( $post->ID );
	$staff_notes    = (string) get_post_meta( $post->ID, '_kh_staff_notes', true );
	$activity_log   = get_post_meta( $post->ID, '_kh_activity_log', true );
	if ( ! is_array( $activity_log ) ) {
		$activity_log = array();
	}
	?>
	<div class="kh-crm-workflow">
		<div class="kh-crm-workflow-controls">
			<div class="kh-crm-control-group">
				<label for="kh_status" class="kh-crm-control-label">Workflow Status</label>
				<select name="kh_status" id="kh_status" class="kh-crm-select">
					<?php foreach ( $statuses as $key => $info ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current_status, $key ); ?>>
							<?php echo esc_html( $info['label'] ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="kh-crm-control-group">
				<label for="kh_staff_notes" class="kh-crm-control-label">
					Internal Office Notes
					<span class="kh-crm-control-hint">&mdash; not shown on printed slip</span>
				</label>
				<textarea
					name="kh_staff_notes"
					id="kh_staff_notes"
					rows="3"
					class="widefat kh-crm-textarea"
					placeholder="Record internal coordination notes, follow-up dates, or proposal remarks..."
				><?php echo esc_textarea( $staff_notes ); ?></textarea>
			</div>
		</div>

		<div class="kh-crm-activity-panel">
			<div class="kh-crm-activity-heading">Status Activity Log</div>
			<?php if ( empty( $activity_log ) ) : ?>
				<div class="kh-crm-activity-empty">
					No status changes recorded yet. Current status is
					<?php echo kh_crm_render_status_badge( $current_status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>.
				</div>
			<?php else : ?>
				<ul class="kh-crm-activity-list">
					<?php foreach ( $activity_log as $entry ) :
						if ( ! is_array( $entry ) ) {
							continue;
						}
						$e_status = isset( $entry['status'] ) ? (string) $entry['status'] : 'new';
						$e_user   = isset( $entry['user'] ) ? (string) $entry['user'] : 'Staff';
						$e_time   = isset( $entry['time'] ) ? (string) $entry['time'] : '';
						?>
						<li class="kh-crm-activity-item">
							<span class="kh-crm-activity-dot" aria-hidden="true"></span>
							<div class="kh-crm-activity-content">
								<div class="kh-crm-activity-row">
									<?php echo kh_crm_render_status_badge( $e_status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="kh-crm-activity-user">by <?php echo esc_html( $e_user ); ?></span>
								</div>
								<?php if ( '' !== $e_time ) : ?>
									<div class="kh-crm-activity-time"><?php echo esc_html( $e_time ); ?></div>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * 8. Save Handler for Workflow Status, Activity Log & Staff Notes.
 *
 * @param int $post_id Post ID.
 */
function kh_crm_save_workflow_meta( $post_id ) {
	if ( ! isset( $_POST['kh_workflow_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['kh_workflow_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'kh_save_workflow_action' ) ) {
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

	$statuses = kh_crm_get_statuses();
	if ( isset( $_POST['kh_status'] ) ) {
		$new_status = sanitize_key( wp_unslash( $_POST['kh_status'] ) );
		if ( isset( $statuses[ $new_status ] ) ) {
			$prev_status = kh_crm_get_post_status_key( $post_id );

			update_post_meta( $post_id, '_kh_status', $new_status );

			if ( $new_status !== $prev_status ) {
				$log = get_post_meta( $post_id, '_kh_activity_log', true );
				if ( ! is_array( $log ) ) {
					$log = array();
				}

				$current_user = wp_get_current_user();
				$user_name    = ( $current_user && ! empty( $current_user->display_name ) ) ? $current_user->display_name : 'Staff';

				array_unshift(
					$log,
					array(
						'status' => $new_status,
						'user'   => $user_name,
						'time'   => current_time( 'M j, Y g:i A' ),
					)
				);

				update_post_meta( $post_id, '_kh_activity_log', $log );
			}
		}
	}

	if ( isset( $_POST['kh_staff_notes'] ) ) {
		$notes = sanitize_textarea_field( wp_unslash( $_POST['kh_staff_notes'] ) );
		update_post_meta( $post_id, '_kh_staff_notes', $notes );
	}
}
add_action( 'save_post_travel_booking', 'kh_crm_save_workflow_meta' );
add_action( 'save_post_inquiry', 'kh_crm_save_workflow_meta' );

/**
 * 9. Scoped Admin Styles for `travel_booking` and `inquiry` screens.
 */
function kh_crm_admin_styles() {
	if ( ! function_exists( 'get_current_screen' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, kh_crm_post_types(), true ) ) {
		return;
	}
	?>
	<style id="kh-booking-crm-css">
		/* Status Badge */
		.kh-crm-badge {
			display: inline-flex;
			align-items: center;
			padding: 3px 10px;
			border-radius: 999px;
			border: 1px solid transparent;
			font-size: 11.5px;
			font-weight: 700;
			line-height: 1.4;
			letter-spacing: 0.01em;
			white-space: nowrap;
		}
		.kh-crm-ref-link {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-weight: 700;
			font-size: 12.5px;
			color: #1a2d4f;
			text-decoration: none;
		}
		.kh-crm-ref-link:hover {
			color: #2a6db5;
			text-decoration: underline;
		}
		.kh-crm-row-print {
			color: #2a6db5 !important;
			font-weight: 600;
		}
		.kh-crm-muted {
			color: #94a3b8;
		}

		/* List table column widths */
		.column-kh_ref {
			width: 115px;
		}
		.column-kh_status {
			width: 125px;
		}

		/* Read-Only Submission Meta Box */
		#kh_submission_readonly .inside {
			margin: 0;
			padding: 0;
		}
		.kh-crm-card {
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			background: #f8f9fb;
		}
		.kh-crm-header {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			padding: 18px 20px;
			background: #1a2d4f;
			color: #ffffff;
			border-bottom: 4px solid #2a6db5;
		}
		.kh-crm-header-top {
			display: flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 6px;
		}
		.kh-crm-ref-pill {
			display: inline-block;
			padding: 2px 9px;
			border-radius: 4px;
			background: rgba(255, 255, 255, 0.14);
			border: 1px solid rgba(255, 255, 255, 0.25);
			color: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12px;
			font-weight: 700;
			letter-spacing: 0.03em;
		}
		.kh-crm-type-tag {
			font-size: 11.5px;
			font-weight: 600;
			color: #cbd5e1;
			text-transform: uppercase;
			letter-spacing: 0.05em;
		}
		.kh-crm-record-title {
			margin: 0 0 4px !important;
			padding: 0 !important;
			font-size: 18px !important;
			font-weight: 700 !important;
			color: #ffffff !important;
			line-height: 1.3 !important;
		}
		.kh-crm-submitted-meta {
			font-size: 12px;
			color: #cbd5e1;
		}
		.kh-crm-header-actions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 10px;
		}
		.kh-crm-print-btn {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 8px 14px;
			background: #2a6db5;
			color: #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.25);
			border-radius: 6px;
			font-size: 13px;
			font-weight: 600;
			text-decoration: none !important;
			line-height: 1.3;
			transition: background 0.15s ease;
		}
		.kh-crm-print-btn:hover {
			background: #225a96;
			color: #ffffff !important;
		}

		.kh-crm-body {
			padding: 18px 20px 16px;
		}
		.kh-crm-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
		}
		@media (max-width: 782px) {
			.kh-crm-grid {
				grid-template-columns: 1fr;
			}
		}
		.kh-crm-field {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
			padding: 11px 14px;
		}
		.kh-crm-field-wide {
			grid-column: 1 / -1;
		}
		.kh-crm-field-label {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: #64748b;
			margin-bottom: 4px;
		}
		.kh-crm-field-value {
			font-size: 13.5px;
			font-weight: 500;
			color: #1a2d4f;
			line-height: 1.5;
			word-break: break-word;
		}
		.kh-crm-lock-notice {
			margin-top: 14px;
			padding: 9px 12px;
			background: #eef2f7;
			border: 1px solid #d5e0ec;
			border-radius: 6px;
			font-size: 12px;
			font-weight: 500;
			color: #334155;
		}

		/* Workflow & Activity Meta Box */
		.kh-crm-workflow {
			display: grid;
			grid-template-columns: 1.25fr 1fr;
			gap: 20px;
			padding-top: 4px;
		}
		@media (max-width: 960px) {
			.kh-crm-workflow {
				grid-template-columns: 1fr;
			}
		}
		.kh-crm-control-group {
			margin-bottom: 14px;
		}
		.kh-crm-control-group:last-child {
			margin-bottom: 0;
		}
		.kh-crm-control-label {
			display: block;
			font-size: 12.5px;
			font-weight: 700;
			color: #1a2d4f;
			margin-bottom: 6px;
		}
		.kh-crm-control-hint {
			font-weight: 400;
			color: #64748b;
		}
		.kh-crm-select {
			min-width: 240px;
			max-width: 100%;
			height: 36px;
			border-color: #cbd5e1;
			border-radius: 6px;
			font-weight: 600;
			color: #1a2d4f;
		}
		.kh-crm-textarea {
			border-color: #cbd5e1;
			border-radius: 6px;
			padding: 8px 10px;
			line-height: 1.5;
		}
		.kh-crm-activity-panel {
			background: #f8f9fb;
			border: 1px solid #e2e8f0;
			border-radius: 6px;
			padding: 14px 16px;
		}
		.kh-crm-activity-heading {
			font-size: 11.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: #1a2d4f;
			padding-bottom: 8px;
			margin-bottom: 12px;
			border-bottom: 1px solid #e2e8f0;
		}
		.kh-crm-activity-empty {
			font-size: 12.5px;
			color: #64748b;
			line-height: 1.6;
		}
		.kh-crm-activity-list {
			list-style: none;
			margin: 0;
			padding: 0;
			position: relative;
		}
		.kh-crm-activity-item {
			display: flex;
			align-items: flex-start;
			gap: 10px;
			padding-bottom: 12px;
			position: relative;
		}
		.kh-crm-activity-item:last-child {
			padding-bottom: 0;
		}
		.kh-crm-activity-item:not(:last-child)::before {
			content: "";
			position: absolute;
			left: 4px;
			top: 14px;
			bottom: 0;
			width: 2px;
			background: #dbe3ee;
		}
		.kh-crm-activity-dot {
			width: 10px;
			height: 10px;
			border-radius: 50%;
			background: #2a6db5;
			margin-top: 5px;
			flex-shrink: 0;
		}
		.kh-crm-activity-content {
			min-width: 0;
			flex: 1;
		}
		.kh-crm-activity-row {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 6px;
		}
		.kh-crm-activity-user {
			font-size: 12.5px;
			font-weight: 600;
			color: #334155;
		}
		.kh-crm-activity-time {
			font-size: 11.5px;
			color: #64748b;
			margin-top: 2px;
		}
		.kh-crm-gmail-btn {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 8px 13px;
			border-radius: 7px;
			background: rgba(255, 255, 255, 0.14);
			color: #ffffff;
			border: 1px solid rgba(255, 255, 255, 0.28);
			font-size: 12.5px;
			font-weight: 600;
			text-decoration: none;
			transition: background 0.15s ease, border-color 0.15s ease;
		}
		.kh-crm-gmail-btn:hover,
		.kh-crm-gmail-btn:focus {
			background: rgba(255, 255, 255, 0.24);
			border-color: rgba(255, 255, 255, 0.45);
			color: #ffffff;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'kh_crm_admin_styles' );

/**
 * 10. Standalone Theme-Matched Printable A4 Slip Handler (`admin_post_kh_print_submission`).
 */
function kh_crm_handle_print_submission() {
	if ( ! is_user_logged_in() ) {
		wp_die( 'You must be logged in to view this slip.', 'Unauthorized', array( 'response' => 403 ) );
	}

	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	if ( ! $post_id ) {
		wp_die( 'Invalid submission ID.', 'Bad Request', array( 'response' => 400 ) );
	}

	$post = get_post( $post_id );
	if ( ! $post || ! in_array( $post->post_type, kh_crm_post_types(), true ) ) {
		wp_die( 'Submission record not found.', 'Not Found', array( 'response' => 404 ) );
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( 'You do not have permission to print this submission.', 'Forbidden', array( 'response' => 403 ) );
	}

	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'kh_print_submission_' . $post_id ) ) {
		wp_die( 'Security token expired or invalid. Please reopen the print slip from the dashboard.', 'Invalid Nonce', array( 'response' => 403 ) );
	}

	$ref_code   = kh_crm_get_ref_code( $post->ID, $post->post_type );
	$status_key = kh_crm_get_post_status_key( $post->ID );
	$statuses   = kh_crm_get_statuses();
	$status     = isset( $statuses[ $status_key ] ) ? $statuses[ $status_key ] : $statuses['new'];
	$submitted  = get_the_date( 'M j, Y · g:i A', $post );
	$printed_at = current_time( 'M j, Y · g:i A' );

	// Dynamic site logo, brand name, and contact details (auto-updates from Customizer & Trust & Display).
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	$dynamic_logo   = $custom_logo_id ? wp_get_attachment_image_url( $custom_logo_id, 'medium' ) : '';
	$logo_url       = $dynamic_logo ? $dynamic_logo : ( get_template_directory_uri() . '/assets/travellogo.jpg' );
	$brand_name     = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Khakehashi Educational Tours';
	$site_contact   = function_exists( 'kh_get_site_contact' ) ? kh_get_site_contact() : array();
	$brand_address  = ! empty( $site_contact['office_address'] ) ? $site_contact['office_address'] : 'Bagbazar Purple House, Kathmandu';
	$brand_phone    = ! empty( $site_contact['office_phone'] ) ? $site_contact['office_phone'] : '+977 9747533190';
	$brand_email    = ! empty( $site_contact['office_email'] )
		? $site_contact['office_email']
		: ( get_option( 'admin_email' ) ? get_option( 'admin_email' ) : 'info@khakehashi.com' );
	$doc_title      = ( 'inquiry' === $post->post_type ) ? 'General Inquiry Slip' : 'Tour Booking Request Slip';

	// Build structured rows for print table (strictly excluding _kh_staff_notes).
	$rows = array();
	if ( 'travel_booking' === $post->post_type ) {
		foreach ( kh_crm_get_booking_fields() as $key => $label ) {
			$raw = (string) get_post_meta( $post->ID, '_b2b_' . $key, true );
			$rows[] = array(
				'label'     => $label,
				'value'     => '' !== trim( $raw ) ? $raw : '—',
				'multiline' => ( 'requirements' === $key ),
				'full'      => in_array( $key, array( 'interests', 'requirements' ), true ),
			);
		}
	} else {
		$inq = kh_crm_parse_inquiry( $post );
		if ( $inq['is_structured'] ) {
			$rows[] = array( 'label' => 'Sender Name', 'value' => '' !== $inq['from'] ? $inq['from'] : '—', 'multiline' => false, 'full' => false );
			$rows[] = array( 'label' => 'Email Address', 'value' => '' !== $inq['email'] ? $inq['email'] : '—', 'multiline' => false, 'full' => false );
			$rows[] = array( 'label' => 'Inquiry Category', 'value' => '' !== $inq['type'] ? $inq['type'] : '—', 'multiline' => false, 'full' => true );
			$rows[] = array( 'label' => 'Message', 'value' => '' !== $inq['message'] ? $inq['message'] : '—', 'multiline' => true, 'full' => true );
		} else {
			$rows[] = array( 'label' => 'Subject / Title', 'value' => '' !== trim( $inq['raw_title'] ) ? $inq['raw_title'] : '—', 'multiline' => false, 'full' => true );
			$rows[] = array( 'label' => 'Submission Details', 'value' => '' !== trim( $inq['raw_content'] ) ? $inq['raw_content'] : '—', 'multiline' => true, 'full' => true );
		}
	}

	// Pair consecutive half-width rows into a crisp 2-column A4 table.
	$table_rows = array();
	$pending    = null;
	foreach ( $rows as $row ) {
		if ( $row['full'] ) {
			if ( null !== $pending ) {
				$table_rows[] = array( 'type' => 'pair', 'left' => $pending, 'right' => null );
				$pending      = null;
			}
			$table_rows[] = array( 'type' => 'full', 'item' => $row );
		} else {
			if ( null === $pending ) {
				$pending = $row;
			} else {
				$table_rows[] = array( 'type' => 'pair', 'left' => $pending, 'right' => $row );
				$pending      = null;
			}
		}
	}
	if ( null !== $pending ) {
		$table_rows[] = array( 'type' => 'pair', 'left' => $pending, 'right' => null );
	}

	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( $ref_code . ' — ' . $doc_title . ' | ' . $brand_name ); ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
	<style>
		@page {
			size: A4;
			margin: 14mm;
		}
		* {
			box-sizing: border-box;
		}
		body {
			margin: 0;
			padding: 0;
			background: #eef2f7;
			color: #1a2d4f;
			font-family: "DM Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			font-size: 13px;
			line-height: 1.5;
			-webkit-print-color-adjust: exact;
			print-color-adjust: exact;
		}

		/* Screen-only Print Toolbar */
		.print-toolbar {
			max-width: 210mm;
			margin: 18px auto 14px;
			padding: 10px 16px;
			background: #1a2d4f;
			color: #ffffff;
			border-radius: 8px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			box-shadow: 0 6px 18px rgba(26, 45, 79, 0.16);
		}
		.print-toolbar-title {
			font-size: 13px;
			font-weight: 600;
			letter-spacing: 0.01em;
		}
		.print-toolbar-actions {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.tb-btn {
			appearance: none;
			border: none;
			border-radius: 6px;
			padding: 8px 14px;
			font-family: inherit;
			font-size: 12.5px;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.tb-btn-primary {
			background: #2a6db5;
			color: #ffffff;
		}
		.tb-btn-primary:hover {
			background: #225a96;
		}
		.tb-btn-ghost {
			background: rgba(255, 255, 255, 0.14);
			color: #ffffff;
		}
		.tb-btn-ghost:hover {
			background: rgba(255, 255, 255, 0.24);
		}

		/* A4 Sheet */
		.sheet {
			max-width: 210mm;
			min-height: 268mm;
			margin: 0 auto 28px;
			background: #ffffff;
			border-radius: 6px;
			overflow: hidden;
			box-shadow: 0 12px 32px rgba(26, 45, 79, 0.12);
			display: flex;
			flex-direction: column;
		}
		.accent-bar {
			height: 6px;
			background: linear-gradient(90deg, #1a2d4f 0%, #2a6db5 100%);
		}
		.sheet-inner {
			padding: 24px 28px 26px;
			flex: 1;
			display: flex;
			flex-direction: column;
		}

		/* Letterhead */
		.letterhead {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 20px;
			padding-bottom: 18px;
			border-bottom: 1.5px solid #dbe3ee;
		}
		.brand-block {
			display: flex;
			align-items: center;
			gap: 14px;
		}
		.brand-logo {
			width: 58px;
			height: 58px;
			object-fit: cover;
			border-radius: 8px;
			border: 1px solid #dbe3ee;
			flex-shrink: 0;
		}
		.brand-name {
			margin: 0 0 3px;
			font-family: "Playfair Display", Georgia, "Times New Roman", serif;
			font-size: 21px;
			font-weight: 700;
			color: #1a2d4f;
			line-height: 1.2;
		}
		.brand-contact {
			font-size: 11.5px;
			color: #475569;
		}

		.doc-meta {
			text-align: right;
			flex-shrink: 0;
		}
		.doc-type {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: #2a6db5;
			margin-bottom: 4px;
		}
		.doc-ref {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 16px;
			font-weight: 700;
			color: #1a2d4f;
			margin-bottom: 4px;
		}
		.doc-date {
			font-size: 11.5px;
			color: #64748b;
			margin-bottom: 7px;
		}
		.status-pill {
			display: inline-block;
			padding: 3px 11px;
			border-radius: 999px;
			border: 1px solid <?php echo esc_attr( $status['border'] ); ?>;
			background: <?php echo esc_attr( $status['bg'] ); ?>;
			color: <?php echo esc_attr( $status['color'] ); ?>;
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 0.02em;
		}

		/* Section Title */
		.section-bar {
			margin: 18px 0 12px;
			padding: 7px 12px;
			background: #f8f9fb;
			border-left: 3.5px solid #2a6db5;
			border-radius: 0 4px 4px 0;
			font-size: 11.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: #1a2d4f;
		}

		/* Details Table */
		.details-table {
			width: 100%;
			border-collapse: collapse;
			table-layout: fixed;
		}
		.details-table td {
			width: 50%;
			vertical-align: top;
			padding: 10px 12px;
			border: 1px solid #e2e8f0;
		}
		.details-table tr:nth-child(even) td {
			background: #fcfdff;
		}
		.cell-label {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: #64748b;
			margin-bottom: 3px;
		}
		.cell-value {
			font-size: 13px;
			font-weight: 500;
			color: #1a2d4f;
			word-break: break-word;
		}

		/* Office Verification Footer */
		.verification-section {
			margin-top: auto;
			padding-top: 26px;
		}
		.verification-box {
			border: 1px solid #dbe3ee;
			border-radius: 6px;
			background: #f8f9fb;
			padding: 16px 18px 18px;
		}
		.verification-title {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: #1a2d4f;
			margin: 0 0 28px;
		}
		.sig-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 36px;
		}
		.sig-line {
			border-top: 1px solid #94a3b8;
			padding-top: 6px;
			font-size: 11.5px;
			font-weight: 600;
			color: #475569;
		}
		.sheet-footer {
			margin-top: 14px;
			display: flex;
			justify-content: space-between;
			font-size: 10.5px;
			color: #94a3b8;
		}

		@media print {
			body {
				background: #ffffff;
			}
			.no-print {
				display: none !important;
			}
			.sheet {
				max-width: none;
				min-height: 0;
				margin: 0;
				border-radius: 0;
				box-shadow: none;
			}
			.sheet-inner {
				padding: 14px 4px 0;
			}
		}
	</style>
</head>
<body>
	<div class="print-toolbar no-print">
		<div class="print-toolbar-title">
			A4 Print Preview &mdash; <?php echo esc_html( $ref_code ); ?>
		</div>
		<div class="print-toolbar-actions">
			<button type="button" class="tb-btn tb-btn-primary" onclick="window.print()">Print / Save as PDF</button>
			<button type="button" class="tb-btn tb-btn-ghost" onclick="window.close()">Close</button>
		</div>
	</div>

	<div class="sheet">
		<div class="accent-bar"></div>
		<div class="sheet-inner">
			<header class="letterhead">
				<div class="brand-block">
					<img class="brand-logo" src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $brand_name ); ?> Logo">
					<div>
						<h1 class="brand-name"><?php echo esc_html( $brand_name ); ?></h1>
						<div class="brand-contact"><?php echo esc_html( $brand_address . ' · ' . $brand_phone . ' · ' . $brand_email ); ?></div>
					</div>
				</div>
				<div class="doc-meta">
					<div class="doc-type"><?php echo esc_html( $doc_title ); ?></div>
					<div class="doc-ref"><?php echo esc_html( $ref_code ); ?></div>
					<div class="doc-date">Submitted: <?php echo esc_html( $submitted ); ?></div>
					<span class="status-pill"><?php echo esc_html( $status['label'] ); ?></span>
				</div>
			</header>

			<div class="section-bar">Customer Submission Details</div>

			<table class="details-table">
				<tbody>
					<?php foreach ( $table_rows as $tr ) : ?>
						<?php if ( 'full' === $tr['type'] ) : ?>
							<tr>
								<td colspan="2">
									<div class="cell-label"><?php echo esc_html( $tr['item']['label'] ); ?></div>
									<div class="cell-value">
										<?php
										echo $tr['item']['multiline']
											? nl2br( esc_html( $tr['item']['value'] ) )
											: esc_html( $tr['item']['value'] );
										?>
									</div>
								</td>
							</tr>
						<?php else : ?>
							<tr>
								<td>
									<div class="cell-label"><?php echo esc_html( $tr['left']['label'] ); ?></div>
									<div class="cell-value">
										<?php
										echo $tr['left']['multiline']
											? nl2br( esc_html( $tr['left']['value'] ) )
											: esc_html( $tr['left']['value'] );
										?>
									</div>
								</td>
								<td>
									<?php if ( null !== $tr['right'] ) : ?>
										<div class="cell-label"><?php echo esc_html( $tr['right']['label'] ); ?></div>
										<div class="cell-value">
											<?php
											echo $tr['right']['multiline']
												? nl2br( esc_html( $tr['right']['value'] ) )
												: esc_html( $tr['right']['value'] );
											?>
										</div>
									<?php endif; ?>
								</td>
							</tr>
						<?php endif; ?>
					<?php endforeach; ?>
				</tbody>
			</table>

			<section class="verification-section">
				<div class="verification-box">
					<div class="verification-title">Office Verification</div>
					<div class="sig-grid">
						<div class="sig-line">Prepared / Verified By</div>
						<div class="sig-line">Office Stamp &amp; Signature</div>
					</div>
				</div>
				<div class="sheet-footer">
					<span><?php echo esc_html( $brand_name ); ?> &middot; Official Record Copy</span>
					<span>Printed: <?php echo esc_html( $printed_at ); ?></span>
				</div>
			</section>
		</div>
	</div>
</body>
</html>
	<?php
	exit;
}
add_action( 'admin_post_kh_print_submission', 'kh_crm_handle_print_submission' );
