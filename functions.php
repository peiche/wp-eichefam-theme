<?php
/**
 * Eiche Fam — functions.php
 *
 * Minimal PHP for a modern block theme, built on the Block Theme
 * Generator "Basic" base. Most presentation lives in theme.json,
 * templates/, parts/ and patterns/. This file provides:
 *  - theme supports and enqueues (fonts, stylesheet, filter script)
 *  - reading time (~200 words per minute, no plugin)
 *  - masthead brand shortcode [eichefam_brand] (dynamic site name)
 *  - site-name shortcode [eichefam_site_name]
 *  - breadcrumbs shortcode [eichefam_breadcrumbs]
 *  - dynamic top-five categories shortcode [eichefam_top_categories]
 *  - top-five tags filter shortcode [eichefam_top_tags] (category
 *    archives only; plain vanilla JS, no Interactivity API)
 *
 * Taxonomy recategorisation (person categories Namine/Jessica -> tags,
 * main topics promoted to categories) is a SEPARATE migration, NOT
 * done by this theme. See README.md.
 *
 * @package wp-eichefam-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EICHEFAM_VERSION', '0.1.0' );

/**
 * Theme setup: supports, menus, editor styles.
 */
function eichefam_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary', 'wp-eichefam-theme' ),
			'footer'  => __( 'Footer', 'wp-eichefam-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'eichefam_setup' );

/**
 * Enqueues: theme stylesheet, Google Fonts (Newsreader + Atkinson
 * Hyperlegible), and the category-archive filter script.
 *
 * The filter script is plain vanilla JavaScript with NO dependencies:
 * it fetches from the WordPress REST API directly. An earlier version
 * depended on 'wp-interactivity', which is not registered on the
 * front end by default and produced a PHP notice ("enqueued with
 * dependencies that are not registered: wp-interactivity") on every
 * category archive. Do not re-add that dependency.
 */
function eichefam_enqueue() {
	wp_enqueue_style(
		'wp-eichefam-theme',
		get_stylesheet_uri(),
		array(),
		EICHEFAM_VERSION
	);
	wp_enqueue_style(
		'wp-eichefam-theme-fonts',
		'https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,700;6..72,800&family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);
	if ( is_category() ) {
		wp_enqueue_script(
			'wp-eichefam-theme-filter',
			get_theme_file_uri( 'assets/js/category-filter.js' ),
			array(),
			EICHEFAM_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'eichefam_enqueue' );

/**
 * Reading time for a post, at ~200 words per minute.
 * Returns e.g. "4 min read". Core WordPress does not calculate this.
 *
 * @param int|null $post_id Post ID. Defaults to the current post.
 * @return string
 */
function eichefam_reading_time( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: number of minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'wp-eichefam-theme' ), $minutes );
}
add_shortcode(
	'reading_time',
	function () {
		return esc_html( eichefam_reading_time() );
	}
);

/**
 * Masthead brand: Nucleo acorn icon + the actual site name from
 * Settings > General — never hard-coded. One home link, icon and
 * name vertically centred by .eiche-brand (flex) in style.css.
 * The accessible name is the site name itself, so no aria-label.
 *
 * Usage: [eichefam_brand]
 *
 * @return string
 */
function eichefam_brand() {
	$svg = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><g stroke-linecap="round" stroke-linejoin="round"><path d="M18,12v5c0,3.314-5,6-6,6s-6-2.686-6-6V12" fill="none" stroke="currentColor" stroke-width="2"></path><path d="M12,4h0a8,8,0,0,1,8,8v0a0,0,0,0,1,0,0H4a0,0,0,0,1,0,0v0A8,8,0,0,1,12,4Z" fill="none" stroke="currentColor" stroke-width="2"></path><line x1="12" y1="1" x2="12" y2="4" fill="none" stroke="currentColor" stroke-width="2"></line></g></svg>';
	return '<a class="eiche-brand" href="' . esc_url( home_url( '/' ) ) . '">' . $svg . '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>';
}
add_shortcode( 'eichefam_brand', 'eichefam_brand' );

/**
 * The site name from Settings > General, for places that need it as
 * text (e.g. the footer credit line) without hard-coding it.
 *
 * Usage: [eichefam_site_name]
 *
 * @return string
 */
function eichefam_site_name() {
	return esc_html( get_bloginfo( 'name' ) );
}
add_shortcode( 'eichefam_site_name', 'eichefam_site_name' );

/**
 * Footer credit line: "<Site name> · Proudly powered by WordPress
 * and the Eiche Fam block theme. · Say hello: peiche@gmail.com".
 * A shortcode (rather than a shortcode inside a Paragraph block,
 * which WordPress does not reliably expand) so the site name stays
 * dynamic. The email link sits in running text, so it keeps its
 * underline at rest — see style.css.
 *
 * Usage: [eichefam_footer_credit]
 *
 * @return string
 */
function eichefam_footer_credit() {
	return '<p><strong>' . esc_html( get_bloginfo( 'name' ) ) . '</strong> · ' . esc_html__( 'Proudly powered by WordPress and the Eiche Fam block theme.', 'wp-eichefam-theme' ) . ' · ' . esc_html__( 'Say hello:', 'wp-eichefam-theme' ) . ' <a href="mailto:peiche@gmail.com">peiche@gmail.com</a></p>';
}
add_shortcode( 'eichefam_footer_credit', 'eichefam_footer_credit' );

/**
 * Breadcrumbs.
 *
 * - No breadcrumb on the home page.
 * - Tag archive:   Home / Tags / [tag]
 * - Category archive: Home / Categories / [category]
 * - Single post:  Home / [top category] / Post Title
 * - Date archive: Home / March 2012 (month and year, that order)
 * - Author archive: Home / [author name]
 * - Page:          Home / Page Title
 * The current page is plain text with aria-current="page", never a link.
 * Home and the category/tags segments are links. The "Categories"
 * segment links to the blog page when one is set (WordPress has no
 * categories index of its own); the "Tags" segment links home.
 *
 * Usage: [eichefam_breadcrumbs]
 *
 * @return string
 */
function eichefam_breadcrumbs() {
	if ( is_front_page() || is_home() ) {
		return '';
	}

	$crumbs = array();
	$crumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'wp-eichefam-theme' ) . '</a>';

	if ( is_category() ) {
		$blog_url = get_permalink( get_option( 'page_for_posts' ) );
		$crumbs[] = '<a href="' . esc_url( $blog_url ? $blog_url : home_url( '/' ) ) . '">' . esc_html__( 'Categories', 'wp-eichefam-theme' ) . '</a>';
		$crumbs[] = '<span aria-current="page">' . esc_html( single_cat_title( '', false ) ) . '</span>';
	} elseif ( is_tag() ) {
		$crumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Tags', 'wp-eichefam-theme' ) . '</a>';
		$crumbs[] = '<span aria-current="page">' . esc_html( single_tag_title( '', false ) ) . '</span>';
	} elseif ( is_single() ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$top = $categories[0];
			$crumbs[] = '<a href="' . esc_url( get_category_link( $top ) ) . '">' . esc_html( $top->name ) . '</a>';
		}
		$crumbs[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		$crumbs[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_date() ) {
		/* Month and year, that order — "March 2012", not "2012 March". */
		$crumbs[] = '<span aria-current="page">' . esc_html( get_the_date( 'F Y' ) ) . '</span>';
	} elseif ( is_author() ) {
		$crumbs[] = '<span aria-current="page">' . esc_html( get_the_author() ) . '</span>';
	} elseif ( is_search() ) {
		$crumbs[] = '<span aria-current="page">' . esc_html__( 'Search', 'wp-eichefam-theme' ) . '</span>';
	} elseif ( is_404() ) {
		$crumbs[] = '<span aria-current="page">' . esc_html__( 'Not found', 'wp-eichefam-theme' ) . '</span>';
	} else {
		$crumbs[] = '<span aria-current="page">' . esc_html( wp_title( '', false ) ) . '</span>';
	}

	return '<nav class="eiche-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'wp-eichefam-theme' ) . '">' . implode( ' <span aria-hidden="true">/</span> ', $crumbs ) . '</nav>';
}
add_shortcode( 'eichefam_breadcrumbs', 'eichefam_breadcrumbs' );

/**
 * Round a post count down to the nearest hundred, e.g. 435 -> "400+",
 * 293 -> "200+". Used for the first (top) category only.
 *
 * @param int $count Post count.
 * @return string
 */
function eichefam_rounded_count( $count ) {
	$count = (int) $count;
	if ( $count < 100 ) {
		return (string) $count;
	}
	return (string) ( floor( $count / 100 ) * 100 ) . '+';
}

/**
 * Dynamic top-five categories, by post count.
 * The first (top) category alone shows its rounded count, e.g.
 * "Accessibility 400+ posts". The other four show their name only.
 *
 * Usage: [eichefam_top_categories]
 *
 * @return string
 */
function eichefam_top_categories() {
	$categories = get_categories(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 5,
			'hide_empty' => true,
		)
	);
	if ( empty( $categories ) ) {
		return '';
	}

	$out = '<ul class="eiche-top-categories">';
	foreach ( $categories as $index => $category ) {
		$out .= '<li><a href="' . esc_url( get_category_link( $category ) ) . '">' . esc_html( $category->name );
		if ( 0 === $index ) {
			/* translators: %s: rounded post count, e.g. "400+". */
			$out .= ' <small>' . esc_html( sprintf( __( '%s posts', 'wp-eichefam-theme' ), eichefam_rounded_count( $category->count ) ) ) . '</small>';
		}
		$out .= '</a></li>';
	}
	$out .= '</ul>';
	return $out;
}
add_shortcode( 'eichefam_top_categories', 'eichefam_top_categories' );

/**
 * Top-five tags for the Category Archive live filter.
 *
 * Category archives ONLY — the Tag Archive has no live filter, so this
 * returns nothing there (an earlier version showed the pills and their
 * explanatory text on tag archives too, where they did nothing).
 *
 * The pills are real links to the tag archives, so without JavaScript
 * they still work as plain navigation. With JavaScript,
 * assets/js/category-filter.js intercepts the click and updates the
 * Query Loop in place via the REST API. Selected state is dark fill +
 * checkmark, NOT an underline.
 *
 * Usage: [eichefam_top_tags]
 *
 * @return string
 */
function eichefam_top_tags() {
	if ( ! is_category() ) {
		return '';
	}
	$tags = get_tags(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 5,
			'hide_empty' => true,
		)
	);
	if ( empty( $tags ) ) {
		return '';
	}
	$queried = get_queried_object();
	$cat_id  = ( $queried && isset( $queried->term_id ) ) ? (int) $queried->term_id : 0;

	$out  = '<div class="eiche-filter" data-category-id="' . esc_attr( $cat_id ) . '">';
	$out .= '<a href="' . esc_url( get_category_link( $cat_id ) ) . '" class="eiche-filter-pill" aria-pressed="true" data-tag="all">' . esc_html__( 'All', 'wp-eichefam-theme' ) . '</a>';
	foreach ( $tags as $tag ) {
		$out .= '<a href="' . esc_url( get_tag_link( $tag ) ) . '" class="eiche-filter-pill" aria-pressed="false" data-tag="' . esc_attr( $tag->slug ) . '">' . esc_html( $tag->name ) . '</a>';
	}
	$out .= '</div>';
	$out .= '<p class="eiche-filter-note">' . esc_html__( 'These pills are the site’s top five Tags by post count. They update the list in place, without leaving the page.', 'wp-eichefam-theme' ) . '</p>';
	return $out;
}
add_shortcode( 'eichefam_top_tags', 'eichefam_top_tags' );

/**
 * Pattern categories used by patterns/*.php.
 */
function eichefam_pattern_categories() {
	register_block_pattern_category( 'eichefam', array( 'label' => __( 'Eiche Fam', 'wp-eichefam-theme' ) ) );
}
add_action( 'init', 'eichefam_pattern_categories' );
