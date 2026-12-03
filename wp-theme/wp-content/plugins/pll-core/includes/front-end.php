<?php
/**
 * Front-end pieces that are not blocks: the skip link, Quick Exit, scripts, page titles,
 * the meta description, and search settings.
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'pll-core' );
		wp_enqueue_script( 'pll-core', PLL_CORE_URL . 'assets/pll.js', array(), PLL_CORE_VERSION, array( 'strategy' => 'defer' ) );
	}
);

// The plugin prints its own skip link first, before Quick Exit, so WordPress's is not needed.
add_action(
	'after_setup_theme',
	function () {
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
		remove_action( 'wp_footer', 'the_block_template_skip_link' );
	}
);

add_action(
	'wp_body_open',
	function () {
		echo '<a class="pll-skip" href="#main">' . esc_html( (string) pll_setting( 'skip_link_label' ) ) . '</a>';
		if ( pll_setting( 'quick_exit_enabled' ) ) {
			$url = (string) pll_setting( 'quick_exit_url' );
			$url = '' !== $url ? $url : 'https://www.google.com';
			echo '<aside class="pll-quick-exit" aria-label="' . esc_attr__( 'Quick exit', 'pll-core' ) . '">';
			echo '<a class="pll-quick-exit__btn" href="' . esc_url( $url ) . '" data-quick-exit="' . esc_url( $url ) . '" rel="noreferrer">' . esc_html( (string) pll_setting( 'quick_exit_label' ) );
			echo '<span class="pll-vh"> – ' . esc_html( (string) pll_setting( 'quick_exit_hint' ) ) . '</span></a></aside>';
		}
	},
	5
);

// The <main> element can take focus from the skip link.
add_filter(
	'render_block_core/group',
	function ( $html ) {
		if ( false !== strpos( $html, '<main' ) ) {
			$p = new WP_HTML_Tag_Processor( $html );
			if ( $p->next_tag( 'main' ) && 'main' === $p->get_attribute( 'id' ) ) {
				$p->set_attribute( 'tabindex', '-1' );
				$html = $p->get_updated_html();
			}
		}
		return $html;
	}
);

// Leave out the home page's content area when the page has no text.
add_filter(
	'render_block_core/post-content',
	function ( $html ) {
		if ( is_front_page() && '' === trim( wp_strip_all_tags( $html ) ) ) {
			return '';
		}
		return $html;
	}
);

// Page titles: "Page | Site". The home page is just the site name.
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);
add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_front_page() ) {
			return array( 'title' => get_bloginfo( 'name' ) );
		}
		unset( $parts['tagline'] );
		return $parts;
	}
);

add_action(
	'wp_head',
	function () {
		$desc = '';
		if ( is_singular() ) {
			$desc = (string) get_post_field( 'post_excerpt', get_queried_object_id() );
		}
		if ( '' === trim( $desc ) ) {
			$desc = (string) get_bloginfo( 'description' );
		}
		if ( '' !== trim( $desc ) ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n";
		}
	},
	1
);

// Search covers pages only, 50 results at a time.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
			$query->set( 'post_type', 'page' );
			$query->set( 'posts_per_page', 50 );
		}
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'pll';
		return $classes;
	}
);
