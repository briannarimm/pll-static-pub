<?php
/**
 * Small shared helpers.
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn "Title | URL" lines into a list of [title, url] pairs.
 *
 * @param string|array $text Lines.
 * @return array<int, array{title: string, url: string}>
 */
function pll_parse_links( $text ) {
	$lines = is_array( $text ) ? $text : preg_split( '/\r\n|\r|\n/', (string) $text );
	$out   = array();
	foreach ( $lines as $line ) {
		if ( is_array( $line ) ) {
			$title = isset( $line['title'] ) ? (string) $line['title'] : '';
			$url   = isset( $line['url'] ) ? (string) $line['url'] : '';
		} else {
			$parts = explode( '|', (string) $line, 2 );
			if ( count( $parts ) < 2 ) {
				continue;
			}
			$title = $parts[0];
			$url   = $parts[1];
		}
		$title = trim( $title );
		$url   = trim( $url );
		if ( '' !== $title && '' !== $url ) {
			$out[] = array(
				'title' => $title,
				'url'   => $url,
			);
		}
	}
	return $out;
}

/**
 * A link that starts with "/" goes to a page on this site, even when WordPress is in a sub-folder.
 *
 * @param string $url URL.
 * @return string
 */
function pll_url( $url ) {
	$url = (string) $url;
	if ( '' === $url ) {
		return home_url( '/' );
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Same as pll_url() for every href and src in a piece of HTML.
 *
 * @param string $html HTML.
 * @return string
 */
function pll_fix_links( $html ) {
	return preg_replace_callback(
		'/\b(href|src)=(["\'])(\/(?!\/)[^"\']*)\2/',
		function ( $m ) {
			return $m[1] . '=' . $m[2] . esc_url( home_url( $m[3] ) ) . $m[2];
		},
		(string) $html
	);
}

/**
 * Settings HTML, ready to print.
 *
 * @param string $key Setting name.
 * @return string
 */
function pll_setting_html( $key ) {
	return pll_fix_links( wp_kses_post( (string) pll_setting( $key ) ) );
}

/**
 * The short title used in menus, lists and breadcrumbs.
 *
 * @param WP_Post|int $post Page.
 * @return string
 */
function pll_nav_title( $post ) {
	$post  = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$short = (string) get_post_meta( $post->ID, 'pll_nav_title', true );
	return '' !== $short ? $short : get_the_title( $post );
}

/**
 * Sort pages A to Z by title, the way a person would (2 before 10, case ignored).
 *
 * @param WP_Post[] $pages Pages.
 * @return WP_Post[]
 */
function pll_sort_pages( $pages ) {
	usort(
		$pages,
		function ( $a, $b ) {
			return strnatcasecmp( wp_strip_all_tags( $a->post_title ), wp_strip_all_tags( $b->post_title ) );
		}
	);
	return $pages;
}

/**
 * Published child pages, A to Z.
 *
 * @param int $parent_id Parent page ID.
 * @return WP_Post[]
 */
function pll_children( $parent_id ) {
	if ( ! $parent_id ) {
		return array();
	}
	$kids = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_parent'    => (int) $parent_id,
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	return pll_sort_pages( $kids );
}

/**
 * The Research Topics page.
 *
 * @return WP_Post|null
 */
function pll_topics_page() {
	$path = trim( (string) pll_setting( 'topics_page' ), '/' );
	return '' === $path ? null : get_page_by_path( $path );
}

/**
 * Is this page a topic page (anywhere below the Research Topics page)?
 *
 * @param int $post_id Page ID.
 * @return bool
 */
function pll_is_topic( $post_id ) {
	$topics = pll_topics_page();
	if ( ! $topics || ! $post_id || (int) $post_id === (int) $topics->ID ) {
		return false;
	}
	return in_array( (int) $topics->ID, array_map( 'intval', get_post_ancestors( $post_id ) ), true );
}

/**
 * Featured topics, A to Z.
 *
 * @return WP_Post[]
 */
function pll_featured_topics() {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'meta_key'       => 'pll_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		)
	);
	return pll_sort_pages( $pages );
}

/**
 * The page a block is showing: the page being viewed, or the page in the editor.
 *
 * @param WP_Block|null $block Block instance.
 * @return int Page ID, or 0.
 */
function pll_current_page_id( $block = null ) {
	// On the site, use the page being viewed. (WordPress also gives blocks the first
	// search result as "postId", which must not count as the current page.)
	if ( ! pll_is_editor_preview() ) {
		return is_singular() ? (int) get_queried_object_id() : 0;
	}
	if ( $block instanceof WP_Block && ! empty( $block->context['postId'] ) && 'page' === get_post_type( $block->context['postId'] ) ) {
		return (int) $block->context['postId'];
	}
	if ( get_the_ID() && 'page' === get_post_type() ) {
		return (int) get_the_ID();
	}
	return 0;
}

/**
 * Is a page flag turned on? Flags are set in the People's Law Library box on each page.
 *
 * @param int    $post_id Page ID.
 * @param string $flag    Meta key, such as pll_hide_sidebar.
 * @return bool
 */
function pll_flag( $post_id, $flag ) {
	return $post_id && '1' === (string) get_post_meta( $post_id, $flag, true );
}

/**
 * True while the block editor is drawing a preview of a block.
 *
 * @return bool
 */
function pll_is_editor_preview() {
	return defined( 'REST_REQUEST' ) && REST_REQUEST;
}
