<?php
/**
 * Template Name: Student Stories
 * The template for Student Stories page
 *
 * @package khakehashi
 */

get_header();

$theme_uri = get_template_directory_uri();

$stories_query = new WP_Query(
	array(
		'post_type'      => 'testimonial',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$stories = array();
if ( $stories_query->have_posts() ) {
	while ( $stories_query->have_posts() ) {
		$stories_query->the_post();
		$quote = kh_get_field( 'testimonial_text', false, '' );
		if ( '' === $quote ) {
			$quote = wp_strip_all_tags( get_the_content() );
		}
		$name = kh_get_field( 'student_name', false, '' ) ?: get_the_title();
		$uni  = kh_get_field( 'student_university', false, '' ) ?: kh_get_field( 'university', false, 'Japan Student' );
		$img  = kh_get_field( 'student_photo', false, '' );
		if ( is_array( $img ) && ! empty( $img['url'] ) ) {
			$photo_url = $img['url'];
		} elseif ( is_numeric( $img ) ) {
			$photo_url = wp_get_attachment_image_url( (int) $img, 'thumbnail' );
		} elseif ( is_string( $img ) && '' !== $img ) {
			$photo_url = $img;
		} elseif ( has_post_thumbnail() ) {
			$photo_url = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
		} else {
			$photo_url = $theme_uri . '/assets/who.jpg';
		}

		if ( '' !== trim( (string) $quote ) ) {
			$stories[] = array(
				'quote' => trim( (string) $quote ),
				'name'  => (string) $name,
				'uni'   => (string) $uni,
				'photo' => (string) $photo_url,
			);
		}
	}
	wp_reset_postdata();
}

if ( empty( $stories ) ) {
	$stories = array(
		array(
			'quote' => "Khakehashi Education Consultancy provided a level of support I couldn't have imagined. From initial counseling to visa preparation, they were with me every step. I'm now studying at my dream university in Osaka, and it's all thanks to their meticulous guidance.",
			'name'  => 'Sushil Shrestha',
			'uni'   => 'Osaka University of Technology',
			'photo' => $theme_uri . '/assets/student%201.jpg',
		),
		array(
			'quote' => 'The visa process felt so overwhelming, but their team’s file review and mock interviews gave me so much confidence. I knew exactly what to expect.',
			'name'  => 'Anisha Lama',
			'uni'   => 'Tokyo Metropolitan University',
			'photo' => $theme_uri . '/assets/student%203.jpg',
		),
		array(
			'quote' => 'Their personalized approach to shortlisting universities was exactly what I needed. They helped me find a program in Kyoto that perfectly aligned with my academic interests and career goals.',
			'name'  => 'Ram Karki',
			'uni'   => 'Kyoto University',
			'photo' => $theme_uri . '/assets/student%202.jpg',
		),
		array(
			'quote' => 'I was amazed by the detailed pre-departure support. They gave me tips on everything from finding accommodation to setting up a bank account. I felt completely prepared and confident when I landed.',
			'name'  => 'Priya Yadav',
			'uni'   => 'Waseda University',
			'photo' => $theme_uri . '/assets/lisa.jpg',
		),
		array(
			'quote' => 'The language preparation sessions were incredibly helpful. I was able to pass the JLPT N3 exam, which made my university application even stronger.',
			'name'  => 'Pujan Siwakoti',
			'uni'   => 'Ritsumeikan Asia Pacific University',
			'photo' => $theme_uri . '/assets/who.jpg',
		),
	);
}

$col1 = array();
$col2 = array();
foreach ( $stories as $idx => $story ) {
	if ( $idx % 2 === 0 ) {
		$col1[] = $story;
	} else {
		$col2[] = $story;
	}
}
?>

<!-- Hero -->
<section class="py-20 bg-gray-100 text-center">
  <div class="max-w-4xl mx-auto px-4">
    <h1 class="text-4xl font-extrabold text-gray-800">Student Success Stories</h1>
    <p class="mt-4 text-lg text-gray-600">
      Hear directly from students who trusted us with their journey to Japan. Their stories are a testament to our commitment and guidance.
    </p>
  </div>
</section>

<!-- Testimonial / Stories Section -->
<section class="py-20">
  <div class="max-w-6xl mx-auto px-4">

    <style>
      .testimonial-grid { display:block; }
      .testimonial-column { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:1.5rem; }

      .quote-mark {
        position:absolute;
        top:1rem;
        left:1rem;
        color: rgba(167,167,167,0.18);
        font-size:3.25rem;
        font-family: serif;
        line-height:1;
      }

      .testimonial-text { margin-top: 0.5rem; color: #374151; }

      @media (min-width: 1024px) {
        .testimonial-grid {
          display: flex;
          gap: 2rem;
          align-items: flex-start;
        }
        .testimonial-column {
          flex: 1;
          gap: 2rem;
          margin-bottom: 0;
        }
        .testimonial-column:nth-child(2) > article:first-child {
          transform: translateY(2.2rem);
        }
      }

      @media (max-width: 1023px) {
        .quote-mark { font-size: 2.6rem; top: 0.75rem; left: 0.75rem; }
      }
    </style>

    <div class="testimonial-grid">
      <div class="testimonial-column">
        <?php foreach ( $col1 as $item ) : ?>
          <article class="bg-white p-8 lg:p-10 rounded-3xl shadow-lg relative">
            <span class="quote-mark" aria-hidden="true">“</span>
            <p class="testimonial-text italic leading-relaxed">
              &ldquo;<?php echo esc_html( $item['quote'] ); ?>&rdquo;
            </p>
            <div class="flex items-center mt-6">
              <img src="<?php echo esc_url( $item['photo'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" class="w-12 h-12 rounded-full object-cover mr-4 shadow-sm" loading="lazy">
              <div>
                <span class="block text-md font-semibold text-gray-900"><?php echo esc_html( $item['name'] ); ?></span>
                <span class="block text-sm text-gray-500"><?php echo esc_html( $item['uni'] ); ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="testimonial-column">
        <?php foreach ( $col2 as $item ) : ?>
          <article class="bg-white p-8 lg:p-10 rounded-3xl shadow-lg relative">
            <span class="quote-mark" aria-hidden="true">“</span>
            <p class="testimonial-text italic leading-relaxed">
              &ldquo;<?php echo esc_html( $item['quote'] ); ?>&rdquo;
            </p>
            <div class="flex items-center mt-6">
              <img src="<?php echo esc_url( $item['photo'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>" class="w-12 h-12 rounded-full object-cover mr-4 shadow-sm" loading="lazy">
              <div>
                <span class="block text-md font-semibold text-gray-900"><?php echo esc_html( $item['name'] ); ?></span>
                <span class="block text-sm text-gray-500"><?php echo esc_html( $item['uni'] ); ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="bg-red-600 text-white py-20 text-center">
  <div class="max-w-4xl mx-auto px-4">
    <h2 class="text-3xl md:text-4xl font-extrabold leading-tight">Ready to Write Your Own Story?</h2>
    <p class="mt-4 text-lg md:text-xl opacity-90">
      We're here to help you begin your adventure. Contact us to start your journey today.
    </p>
    <a href="<?php echo esc_url( home_url( '/apply/' ) ); ?>" class="mt-8 inline-block bg-white text-red-600 px-8 py-4 rounded-full font-bold shadow-lg hover:bg-gray-100 transition transform hover:scale-105">
      Get Free Counseling
    </a>
  </div>
</section>

<?php get_footer(); ?>
