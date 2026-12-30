<?php
/**
 * Study in Japan & Work in Japan — Editor-Friendly Tabbed Content Manager.
 *
 * Replaces fragile 100+ ACF Free fields with clean JSON-backed options (`kh_study_page_data`
 * and `kh_work_page_data`), avoiding PHP `max_input_vars` limits while preserving all
 * existing CPTs (`language_course`, `vocational_program`, `scholarship`, `work_visa`,
 * `ssw_sector`, `titp_sector`).
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. DEFAULTS & GETTERS
 * ============================================================================ */

function kh_get_study_page_defaults() {
	return array(
		'hero_heading'         => 'Study in Japan from Nepal',
		'hero_subheading'      => 'Complete guidance for Japanese Language Schools, Vocational Colleges (Senmon Gakkou), Universities, and Scholarships.',
		'lang_title'           => 'Japanese Language Schools',
		'lang_desc'            => 'Language schools in Japan offer structured courses to build strong Japanese proficiency (N5 to N1) and prepare students for university entrance or vocational colleges.',
		'lang_duration'        => '6 months to 2 years',
		'lang_visa_note'       => 'Yes (part-time work permitted up to 28 hrs/week)',
		'lang_entry_level'     => 'Beginner (N5) to Advanced',
		'lang_class_size'      => '15–20 students average',
		'lang_image'           => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800',
		'vocational_heading'   => 'Vocational Programs (Senmon Gakkou)',
		'vocational_sub'       => 'Career-focused 2-year diplomas in IT, Hospitality, Automobile, Business, and Caregiving.',
		'scholarship_heading'  => 'Scholarships for Nepali Students',
		'scholarship_sub'      => 'Explore MEXT, JASSO, and institutional tuition-reduction scholarships.',
		'cta_heading'          => 'Ready to Start Your Study in Japan Journey?',
		'cta_subheading'       => 'Book a free 1-on-1 counseling session at our Bagbazar office or online.',
		'cta_btn_text'         => 'Apply for Study in Japan',
	);
}

function kh_get_study_page_data() {
	$defaults = kh_get_study_page_defaults();
	$saved    = get_option( 'kh_study_page_data', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$out = array();
	foreach ( $defaults as $k => $v ) {
		$out[ $k ] = ( isset( $saved[ $k ] ) && '' !== trim( (string) $saved[ $k ] ) ) ? (string) $saved[ $k ] : $v;
	}
	return $out;
}

function kh_get_work_page_defaults() {
	return array(
		'hero_badge'        => 'SSW • TITP • Engineer / Specialist Visa',
		'hero_heading'      => 'Work in Japan from Nepal',
		'hero_subheading'   => 'Build a stable international career in Japan through legally verified SSW (Specified Skilled Worker), TITP, and Skilled Work Visa pathways.',
		'visa_heading'      => 'Japan Work Visa Pathways',
		'visa_sub'          => 'Choose the right legal pathway based on your education, Japanese language level, and skill test.',
		'ssw_heading'       => 'SSW (Specified Skilled Worker) Sectors',
		'ssw_sub'           => 'Direct employment in Japan with equal pay to Japanese nationals and up to 5 years residency (SSW Type 1).',
		'ssw_salary'        => '¥180,000 – ¥250,000 / month (approx.)',
		'ssw_language'      => 'JLPT N4 or JFT-Basic A2 + Sector Skill Test',
		'titp_heading'      => 'TITP (Technical Intern Training) Sectors',
		'titp_sub'          => 'Hands-on industrial training in Japan (3 to 5 years) with pathway to SSW Type 1.',
		'cta_heading'       => 'Start Your Japan Career Preparation Today',
		'cta_subheading'    => 'Join our JFT-Basic, JLPT N4, and SSW Skill Test preparation batches in Kathmandu.',
		'cta_btn_text'      => 'Apply for Work in Japan',
	);
}

function kh_get_work_page_data() {
	$defaults = kh_get_work_page_defaults();
	$saved    = get_option( 'kh_work_page_data', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$out = array();
	foreach ( $defaults as $k => $v ) {
		$out[ $k ] = ( isset( $saved[ $k ] ) && '' !== trim( (string) $saved[ $k ] ) ) ? (string) $saved[ $k ] : $v;
	}
	return $out;
}

/* ============================================================================
 * 2. SANITIZERS & ADMIN MENU
 * ============================================================================ */

function kh_sanitize_study_page_data( $input ) {
	$defaults = kh_get_study_page_defaults();
	$clean    = array();
	$ta_keys  = array( 'hero_subheading', 'lang_desc', 'vocational_sub', 'scholarship_sub', 'cta_subheading' );
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	foreach ( array_keys( $defaults ) as $k ) {
		$raw = isset( $input[ $k ] ) ? wp_unslash( $input[ $k ] ) : '';
		if ( 'lang_image' === $k ) {
			$clean[ $k ] = esc_url_raw( trim( (string) $raw ) );
		} elseif ( in_array( $k, $ta_keys, true ) ) {
			$clean[ $k ] = sanitize_textarea_field( (string) $raw );
		} else {
			$clean[ $k ] = sanitize_text_field( (string) $raw );
		}
	}
	return $clean;
}

function kh_sanitize_work_page_data( $input ) {
	$defaults = kh_get_work_page_defaults();
	$clean    = array();
	$ta_keys  = array( 'hero_subheading', 'visa_sub', 'ssw_sub', 'titp_sub', 'cta_subheading' );
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	foreach ( array_keys( $defaults ) as $k ) {
		$raw = isset( $input[ $k ] ) ? wp_unslash( $input[ $k ] ) : '';
		if ( in_array( $k, $ta_keys, true ) ) {
			$clean[ $k ] = sanitize_textarea_field( (string) $raw );
		} else {
			$clean[ $k ] = sanitize_text_field( (string) $raw );
		}
	}
	return $clean;
}

function kh_register_study_work_admin() {
	add_menu_page(
		'Study & Work Pages',
		'Study & Work Pages',
		'edit_pages',
		'kh-study-work-editor',
		'kh_render_study_work_editor_page',
		'dashicons-edit-page',
		28
	);
}
add_action( 'admin_menu', 'kh_register_study_work_admin' );

add_filter(
	'option_page_capability_kh_study_page_group',
	function () {
		return 'edit_pages';
	}
);
add_filter(
	'option_page_capability_kh_work_page_group',
	function () {
		return 'edit_pages';
	}
);

function kh_register_study_work_settings_init() {
	register_setting( 'kh_study_page_group', 'kh_study_page_data', array( 'type' => 'array', 'sanitize_callback' => 'kh_sanitize_study_page_data' ) );
	register_setting( 'kh_work_page_group', 'kh_work_page_data', array( 'type' => 'array', 'sanitize_callback' => 'kh_sanitize_work_page_data' ) );
}
add_action( 'admin_init', 'kh_register_study_work_settings_init' );

function kh_study_work_admin_scripts( $hook ) {
	if ( 'toplevel_page_kh-study-work-editor' === $hook ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'kh_study_work_admin_scripts' );

function kh_render_study_work_editor_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$active_tab = isset( $_GET['tab'] ) && 'work' === $_GET['tab'] ? 'work' : 'study';
	$study      = kh_get_study_page_data();
	$work       = kh_get_work_page_data();
	?>
	<div class="wrap">
		<h1>Study in Japan &amp; Work in Japan — Content Editor</h1>
		<p class="description">Edit page headings, intros, and CTAs cleanly without breaking layouts. Manage dynamic cards via the linked CPT menus on the left (<strong>Study Programs</strong> &amp; <strong>Work Visas</strong>).</p>

		<h2 class="nav-tab-wrapper" style="margin:16px 0 18px;">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=kh-study-work-editor&tab=study' ) ); ?>" class="nav-tab <?php echo 'study' === $active_tab ? 'nav-tab-active' : ''; ?>">Study in Japan Page</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=kh-study-work-editor&tab=work' ) ); ?>" class="nav-tab <?php echo 'work' === $active_tab ? 'nav-tab-active' : ''; ?>">Work in Japan Page</a>
		</h2>

		<?php if ( 'study' === $active_tab ) : ?>
			<div style="margin-bottom:14px;">
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=language_course' ) ); ?>" class="button">Manage Language Courses</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=vocational_program' ) ); ?>" class="button">Manage Vocational Programs</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=scholarship' ) ); ?>" class="button">Manage Scholarships</a>
			</div>
			<form method="post" action="options.php" style="max-width:920px;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<?php settings_fields( 'kh_study_page_group' ); ?>
				<table class="form-table">
					<tr><th>Hero Heading</th><td><input type="text" name="kh_study_page_data[hero_heading]" value="<?php echo esc_attr( $study['hero_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Hero Subheading</th><td><textarea name="kh_study_page_data[hero_subheading]" rows="2" style="width:100%;"><?php echo esc_textarea( $study['hero_subheading'] ); ?></textarea></td></tr>
					<tr><th>Language School Title</th><td><input type="text" name="kh_study_page_data[lang_title]" value="<?php echo esc_attr( $study['lang_title'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Language School Intro</th><td><textarea name="kh_study_page_data[lang_desc]" rows="3" style="width:100%;"><?php echo esc_textarea( $study['lang_desc'] ); ?></textarea></td></tr>
					<tr><th>Duration</th><td><input type="text" name="kh_study_page_data[lang_duration]" value="<?php echo esc_attr( $study['lang_duration'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Student Visa Note</th><td><input type="text" name="kh_study_page_data[lang_visa_note]" value="<?php echo esc_attr( $study['lang_visa_note'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Entry Level</th><td><input type="text" name="kh_study_page_data[lang_entry_level]" value="<?php echo esc_attr( $study['lang_entry_level'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Class Size</th><td><input type="text" name="kh_study_page_data[lang_class_size]" value="<?php echo esc_attr( $study['lang_class_size'] ); ?>" style="width:100%;" /></td></tr>
					<tr>
						<th>Language School Image</th>
						<td>
							<input type="url" id="kh_study_lang_img" name="kh_study_page_data[lang_image]" value="<?php echo esc_url( $study['lang_image'] ); ?>" style="width:74%;" />
							<button type="button" class="button kh-sw-media" data-target="kh_study_lang_img">Choose Image</button>
						</td>
					</tr>
					<tr><th>Vocational Section Heading</th><td><input type="text" name="kh_study_page_data[vocational_heading]" value="<?php echo esc_attr( $study['vocational_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Vocational Subheading</th><td><textarea name="kh_study_page_data[vocational_sub]" rows="2" style="width:100%;"><?php echo esc_textarea( $study['vocational_sub'] ); ?></textarea></td></tr>
					<tr><th>Scholarship Section Heading</th><td><input type="text" name="kh_study_page_data[scholarship_heading]" value="<?php echo esc_attr( $study['scholarship_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Scholarship Subheading</th><td><textarea name="kh_study_page_data[scholarship_sub]" rows="2" style="width:100%;"><?php echo esc_textarea( $study['scholarship_sub'] ); ?></textarea></td></tr>
					<tr><th>Bottom CTA Heading</th><td><input type="text" name="kh_study_page_data[cta_heading]" value="<?php echo esc_attr( $study['cta_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Bottom CTA Subheading</th><td><textarea name="kh_study_page_data[cta_subheading]" rows="2" style="width:100%;"><?php echo esc_textarea( $study['cta_subheading'] ); ?></textarea></td></tr>
					<tr><th>Bottom CTA Button</th><td><input type="text" name="kh_study_page_data[cta_btn_text]" value="<?php echo esc_attr( $study['cta_btn_text'] ); ?>" class="regular-text" /></td></tr>
				</table>
				<?php submit_button( 'Save Study in Japan Content' ); ?>
			</form>
		<?php else : ?>
			<div style="margin-bottom:14px;">
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=work_visa' ) ); ?>" class="button">Manage Work Visas</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ssw_sector' ) ); ?>" class="button">Manage SSW Sectors</a>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=titp_sector' ) ); ?>" class="button">Manage TITP Sectors</a>
			</div>
			<form method="post" action="options.php" style="max-width:920px;background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;">
				<?php settings_fields( 'kh_work_page_group' ); ?>
				<table class="form-table">
					<tr><th>Hero Badge</th><td><input type="text" name="kh_work_page_data[hero_badge]" value="<?php echo esc_attr( $work['hero_badge'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Hero Heading</th><td><input type="text" name="kh_work_page_data[hero_heading]" value="<?php echo esc_attr( $work['hero_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Hero Subheading</th><td><textarea name="kh_work_page_data[hero_subheading]" rows="2" style="width:100%;"><?php echo esc_textarea( $work['hero_subheading'] ); ?></textarea></td></tr>
					<tr><th>Work Visa Section Heading</th><td><input type="text" name="kh_work_page_data[visa_heading]" value="<?php echo esc_attr( $work['visa_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Work Visa Subheading</th><td><textarea name="kh_work_page_data[visa_sub]" rows="2" style="width:100%;"><?php echo esc_textarea( $work['visa_sub'] ); ?></textarea></td></tr>
					<tr><th>SSW Section Heading</th><td><input type="text" name="kh_work_page_data[ssw_heading]" value="<?php echo esc_attr( $work['ssw_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>SSW Subheading</th><td><textarea name="kh_work_page_data[ssw_sub]" rows="2" style="width:100%;"><?php echo esc_textarea( $work['ssw_sub'] ); ?></textarea></td></tr>
					<tr><th>SSW Typical Salary</th><td><input type="text" name="kh_work_page_data[ssw_salary]" value="<?php echo esc_attr( $work['ssw_salary'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>SSW Language Requirement</th><td><input type="text" name="kh_work_page_data[ssw_language]" value="<?php echo esc_attr( $work['ssw_language'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>TITP Section Heading</th><td><input type="text" name="kh_work_page_data[titp_heading]" value="<?php echo esc_attr( $work['titp_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>TITP Subheading</th><td><textarea name="kh_work_page_data[titp_sub]" rows="2" style="width:100%;"><?php echo esc_textarea( $work['titp_sub'] ); ?></textarea></td></tr>
					<tr><th>Bottom CTA Heading</th><td><input type="text" name="kh_work_page_data[cta_heading]" value="<?php echo esc_attr( $work['cta_heading'] ); ?>" style="width:100%;" /></td></tr>
					<tr><th>Bottom CTA Subheading</th><td><textarea name="kh_work_page_data[cta_subheading]" rows="2" style="width:100%;"><?php echo esc_textarea( $work['cta_subheading'] ); ?></textarea></td></tr>
					<tr><th>Bottom CTA Button</th><td><input type="text" name="kh_work_page_data[cta_btn_text]" value="<?php echo esc_attr( $work['cta_btn_text'] ); ?>" class="regular-text" /></td></tr>
				</table>
				<?php submit_button( 'Save Work in Japan Content' ); ?>
			</form>
		<?php endif; ?>
	</div>
	<script>
	jQuery(function($){
		$('.kh-sw-media').on('click', function(e){
			e.preventDefault();
			var target = $('#' + $(this).data('target'));
			var frame = wp.media({ title: 'Select Image', button: { text: 'Use Image' }, multiple: false });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				if (att && att.url) target.val(att.url);
			});
			frame.open();
		});
	});
	</script>
	<?php
}
