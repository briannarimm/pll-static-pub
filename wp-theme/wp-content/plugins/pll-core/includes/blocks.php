<?php
/**
 * Blocks. Each one is drawn on the server from the site settings and the page's fields,
 * so the theme's templates stay simple and every page stays in step.
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block name => [title, description, render function].
 *
 * @return array<string, array>
 */
function pll_blocks() {
	return array(
		'masthead'       => array( __( 'PLL Masthead', 'pll-core' ), __( 'Signature or logo, the site title, the main menu, and the search box.', 'pll-core' ), 'pll_render_masthead' ),
		'navbar'         => array( __( 'PLL Navigation Bar', 'pll-core' ), __( 'Main menu and search box. Only needed in a header that has no PLL Masthead block.', 'pll-core' ), 'pll_render_navbar' ),
		'breadcrumbs'    => array( __( 'PLL Breadcrumbs', 'pll-core' ), __( 'The path from the home page to this page.', 'pll-core' ), 'pll_render_breadcrumbs' ),
		'lede'           => array( __( 'PLL Summary', 'pll-core' ), __( 'The page summary (excerpt), under the title.', 'pll-core' ), 'pll_render_lede' ),
		'subpages'       => array( __( 'PLL In This Section', 'pll-core' ), __( 'Lists the sub-pages of a topic page, A to Z.', 'pll-core' ), 'pll_render_subpages' ),
		'sidebar'        => array( __( 'PLL Sidebar', 'pll-core' ), __( 'Ask a Librarian, Related Pages, and the Disclaimer.', 'pll-core' ), 'pll_render_sidebar' ),
		'page-details'   => array( __( 'PLL Page Details', 'pll-core' ), __( 'Last updated date, page URL, and Print Page button.', 'pll-core' ), 'pll_render_page_details' ),
		'footer'         => array( __( 'PLL Footer', 'pll-core' ), __( 'Contact details, notices, and footer links.', 'pll-core' ), 'pll_render_footer' ),
		'home-hero'      => array( __( 'PLL Home Hero', 'pll-core' ), __( 'The home page: headline, cards, link tiles, and the contact section.', 'pll-core' ), 'pll_render_home_hero' ),
		'topic-grid'     => array( __( 'PLL Topic List', 'pll-core' ), __( 'Every topic, A to Z, with its summary.', 'pll-core' ), 'pll_render_topic_grid' ),
		'glossary'       => array( __( 'PLL Glossary', 'pll-core' ), __( 'Every legal term, A to Z.', 'pll-core' ), 'pll_render_glossary' ),
		'search-results' => array( __( 'PLL Search Results', 'pll-core' ), __( 'Search box and results.', 'pll-core' ), 'pll_render_search_results' ),
	);
}

add_filter(
	'block_categories_all',
	function ( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'pll',
				'title' => __( 'People\'s Law Library', 'pll-core' ),
			)
		);
		return $categories;
	}
);

add_action(
	'init',
	function () {
		wp_register_script(
			'pll-core-editor',
			PLL_CORE_URL . 'assets/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor', 'wp-data', 'wp-i18n' ),
			PLL_CORE_VERSION,
			true
		);
		wp_register_style( 'pll-core', PLL_CORE_URL . 'assets/pll-core.css', array(), PLL_CORE_VERSION );

		foreach ( pll_blocks() as $slug => $def ) {
			$render = $def[2];
			register_block_type(
				'pll/' . $slug,
				array(
					'api_version'     => 3,
					'title'           => $def[0],
					'description'     => $def[1],
					'category'        => 'pll',
					'icon'            => 'book',
					'supports'        => array(
						'html'     => false,
						'multiple' => true,
					),
					'uses_context'    => array( 'postId', 'postType' ),
					'editor_script'   => 'pll-core-editor',
					'style'           => 'pll-core',
					'render_callback' => function ( $attributes, $content, $block ) use ( $render ) {
						return (string) call_user_func( $render, $block );
					},
				)
			);
		}

		register_block_style(
			'core/quote',
			array(
				'name'  => 'pll-prompt',
				'label' => __( 'Writing prompt', 'pll-core' ),
			)
		);
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'pll-stub-note',
				'label' => __( 'Starter-page note', 'pll-core' ),
			)
		);
	}
);

/**
 * SVG icons.
 *
 * @param string $name chevron or search.
 * @return string
 */
function pll_icon( $name ) {
	if ( 'chevron' === $name ) {
		return '<svg class="pll-chevron" width="10" height="10" viewBox="0 0 10 10" aria-hidden="true" focusable="false"><path d="M1.5 3.5 5 7l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	}
	return '<svg width="18" height="18" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="8.5" cy="8.5" r="6" fill="none" stroke="currentColor" stroke-width="2"/><path d="m13 13 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
}

/**
 * Path of the page being viewed, relative to the site, such as "/topics/family-law/".
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_current_path( $block = null ) {
	$id = pll_current_page_id( $block );
	if ( $id && (int) get_option( 'page_on_front' ) === $id ) {
		return '/';
	}
	if ( $id ) {
		$url = get_permalink( $id );
	} elseif ( is_search() ) {
		return '/search/';
	} elseif ( is_front_page() ) {
		return '/';
	} else {
		$url = isset( $_SERVER['REQUEST_URI'] ) ? home_url( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : home_url( '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	}
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $base && 0 === strpos( $path, $base ) ) {
		$path = substr( $path, strlen( $base ) - 1 );
	}
	return trailingslashit( '/' . ltrim( $path, '/' ) );
}

/* ----------------------------------------------------------------------------- Masthead */

/**
 * Masthead.
 *
 * @return string
 */
function pll_render_masthead( $block = null ) {
	$img   = (string) pll_setting( 'signature_image' );
	$html  = '<div class="pll-masthead"><div class="pll-wrap pll-masthead__row"><div class="pll-masthead__brand">';
	if ( '' !== $img ) {
		$height = (string) pll_setting( 'signature_height' );
		$html  .= '<a class="pll-masthead__signature" href="' . esc_url( pll_url( (string) pll_setting( 'signature_link' ) ) ) . '">';
		$html  .= '<img src="' . esc_url( pll_url( $img ) ) . '" alt="' . esc_attr( (string) pll_setting( 'signature_alt' ) ) . '"' . ( '' !== $height ? ' style="height:' . esc_attr( $height ) . '"' : '' ) . '>';
		$html  .= '</a>';
	}
	$html .= '<a class="pll-masthead__title" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a></div>';
	// The menu and search box sit in the masthead, on the same row as the signature.
	$html .= pll_navbar_html( $block );
	$GLOBALS['pll_navbar_in_masthead'] = true;
	return $html . '</div></div>';
}

/**
 * Quick Exit link, for the top bar and the footer.
 *
 * @return string
 */
function pll_quick_exit_html() {
	if ( ! pll_setting( 'quick_exit_enabled' ) ) {
		return '';
	}
	$url = (string) pll_setting( 'quick_exit_url' );
	$url = '' !== $url ? $url : 'https://www.google.com';
	return '<a class="pll-quick-exit__btn" href="' . esc_url( $url ) . '" data-quick-exit="' . esc_url( $url ) . '" rel="noreferrer">' . esc_html( (string) pll_setting( 'quick_exit_label' ) )
		. '<span class="pll-quick-exit__hint"> — ' . esc_html( (string) pll_setting( 'quick_exit_hint' ) ) . '</span></a>';
}

/**
 * The bar above the masthead: organization links and Quick Exit.
 *
 * @return string
 */
function pll_topbar_html() {
	$links = pll_parse_links( (string) pll_setting( 'topbar_links' ) );
	$exit  = pll_quick_exit_html();
	if ( ! $links && '' === $exit ) {
		return '';
	}
	$html = '<div class="pll-topbar"><div class="pll-wrap pll-topbar__row">';
	if ( $links ) {
		$parts = array();
		foreach ( $links as $l ) {
			$parts[] = '<a href="' . esc_url( pll_url( $l['url'] ) ) . '">' . esc_html( $l['title'] ) . '</a>';
		}
		$html .= '<p class="pll-topbar__org">' . implode( '<span aria-hidden="true">/</span>', $parts ) . '</p>';
	}
	if ( '' !== $exit ) {
		$html .= '<aside class="pll-quick-exit" aria-label="' . esc_attr__( 'Quick exit', 'pll-core' ) . '">' . $exit . '</aside>';
	}
	return $html . '</div></div>';
}

/* ----------------------------------------------------------------------------- Navigation bar */

/**
 * Navigation bar.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_render_navbar( $block = null ) {
	// The masthead block already holds the menu. A header that still has both blocks shows it once.
	if ( ! empty( $GLOBALS['pll_navbar_in_masthead'] ) && ! pll_is_editor_preview() ) {
		return '';
	}
	return '<div class="pll-masthead"><div class="pll-wrap pll-masthead__row">' . pll_navbar_html( $block ) . '</div></div>';
}

/**
 * The menu and the search box.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_navbar_html( $block = null ) {
	$items   = pll_parse_links( (string) pll_setting( 'nav_items' ) );
	$current = pll_current_path( $block );
	$topics  = pll_topics_page();
	$front   = (int) get_option( 'page_on_front' );

	// The active item is the one whose URL is the longest match for this page.
	$active = -1;
	$best   = 0;
	foreach ( $items as $i => $item ) {
		$u = $item['url'];
		if ( '/' !== $u[0] ) {
			continue;
		}
		$u = trailingslashit( $u );
		if ( '/' === $u ) {
			if ( '/' === $current && $best < 1 ) {
				$active = $i;
				$best   = 1;
			}
		} elseif ( 0 === strpos( $current, $u ) && strlen( $u ) > $best ) {
			$active = $i;
			$best   = strlen( $u );
		}
	}

	$html  = '<div class="pll-navbar"><nav class="pll-navbar__row" aria-label="' . esc_attr( (string) pll_setting( 'nav_label' ) ) . '">';
	$html .= '<button class="pll-navbar__toggle" type="button" aria-expanded="false" aria-controls="pll-menu">' . esc_html( (string) pll_setting( 'menu_button_label' ) ) . '</button>';
	$html .= '<ul class="pll-menu" id="pll-menu">';
	foreach ( $items as $i => $item ) {
		$kids = '';
		if ( '/' === $item['url'][0] && '/' !== $item['url'] ) {
			$page = get_page_by_path( trim( $item['url'], '/' ) );
			if ( $page && $topics && (int) $page->ID === (int) $topics->ID ) {
				foreach ( pll_featured_topics() as $p ) {
					$kids .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( pll_nav_title( $p ) ) . '</a></li>';
				}
				$kids .= '<li><a href="' . esc_url( get_permalink( $topics ) ) . '">' . esc_html( (string) pll_setting( 'view_all_label' ) ) . '</a></li>';
			} elseif ( $page && (int) $page->ID !== $front ) {
				foreach ( pll_children( $page->ID ) as $p ) {
					$kids .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( pll_nav_title( $p ) ) . '</a></li>';
				}
			}
		}
		$here    = trailingslashit( $item['url'] ) === $current;
		$classes = 'pll-menu__item' . ( '' !== $kids ? ' pll-menu__item--has-menu' : '' ) . ( $i === $active ? ' is-active' : '' );
		$html   .= '<li class="' . esc_attr( $classes ) . '">';
		$html   .= '<a class="pll-menu__link" href="' . esc_url( pll_url( $item['url'] ) ) . '"' . ( $here ? ' aria-current="page"' : '' ) . ( '' !== $kids ? ' aria-haspopup="true" aria-expanded="false"' : '' ) . '>';
		$html   .= esc_html( $item['title'] ) . ( '' !== $kids ? pll_icon( 'chevron' ) : '' ) . '</a>';
		if ( '' !== $kids ) {
			$html .= '<ul class="pll-submenu">' . $kids . '</ul>';
		}
		$html .= '</li>';
	}
	$html .= '</ul></nav>';

	if ( pll_setting( 'search_enabled' ) ) {
		$label = (string) pll_setting( 'search_label' );
		$html .= '<form class="pll-search" role="search" aria-label="' . esc_attr__( 'Site search', 'pll-core' ) . '" action="' . esc_url( home_url( '/' ) ) . '" method="get">';
		$html .= '<label class="pll-vh" for="pll-search-input">' . esc_html( $label ) . '</label>';
		$html .= '<input id="pll-search-input" name="s" type="search" placeholder="' . esc_attr( $label ) . '" autocomplete="off">';
		$html .= '<button type="submit" aria-label="' . esc_attr__( 'Search', 'pll-core' ) . '">' . pll_icon( 'search' ) . '</button></form>';
	}
	return $html . '</div>';
}

/* ----------------------------------------------------------------------------- Breadcrumbs */

/**
 * Breadcrumbs.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_render_breadcrumbs( $block = null ) {
	$id = pll_current_page_id( $block );
	if ( ( $id && (int) get_option( 'page_on_front' ) === $id ) || ( ! $id && is_front_page() ) || pll_flag( $id, 'pll_hide_breadcrumbs' ) ) {
		return '';
	}
	$crumbs = array();
	if ( $id ) {
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $ancestor ) {
			$crumbs[] = '<li><a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( pll_nav_title( $ancestor ) ) . '</a></li>';
		}
		$crumbs[] = '<li><a href="' . esc_url( get_permalink( $id ) ) . '" aria-current="page">' . esc_html( pll_nav_title( $id ) ) . '</a></li>';
	} elseif ( is_search() ) {
		$crumbs[] = '<li><a href="' . esc_url( get_search_link() ) . '" aria-current="page">' . esc_html( (string) pll_setting( 'search_title' ) ) . '</a></li>';
	} elseif ( is_404() ) {
		$crumbs[] = '<li><span aria-current="page">' . esc_html__( 'Page not found', 'pll-core' ) . '</span></li>';
	} elseif ( pll_is_editor_preview() ) {
		$crumbs[] = '<li><a href="#" aria-current="page">' . esc_html__( 'This page', 'pll-core' ) . '</a></li>';
	} else {
		return '';
	}
	$home = '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( (string) pll_setting( 'home_label' ) ) . '</a></li>';
	return '<div class="pll-wrap"><nav class="pll-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'pll-core' ) . '"><ol>' . $home . implode( '', $crumbs ) . '</ol></nav></div>';
}

/* ----------------------------------------------------------------------------- Summary */

/**
 * Summary (excerpt) under the title.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_render_lede( $block = null ) {
	$id = pll_current_page_id( $block );
	if ( ! $id || pll_flag( $id, 'pll_hide_summary' ) ) {
		return '';
	}
	$post = get_post( $id );
	if ( ! $post || '' === trim( $post->post_excerpt ) ) {
		return '';
	}
	return '<p class="pll-lede">' . esc_html( wp_strip_all_tags( $post->post_excerpt ) ) . '</p>';
}

/* ----------------------------------------------------------------------------- In this section */

/**
 * The "In this section" list on topic pages.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_render_subpages( $block = null ) {
	$id = pll_current_page_id( $block );
	if ( ! $id || pll_flag( $id, 'pll_hide_subpages' ) || ! pll_is_topic( $id ) ) {
		return '';
	}
	$kids = pll_children( $id );
	if ( ! $kids ) {
		return '';
	}
	$open  = pll_setting( 'subpages_open' ) || pll_flag( $id, 'pll_open_subpages' );
	$items = '';
	foreach ( $kids as $kid ) {
		$grandkids = pll_children( $kid->ID );
		if ( $grandkids ) {
			$items .= '<li class="pll-subpages__group"><details' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( pll_nav_title( $kid ) ) . '</summary><ul>';
			$items .= '<li><a href="' . esc_url( get_permalink( $kid ) ) . '">' . esc_html( trim( pll_setting( 'subpages_overview_label' ) . ' ' . pll_nav_title( $kid ) ) ) . '</a></li>';
			foreach ( $grandkids as $g ) {
				$items .= '<li><a href="' . esc_url( get_permalink( $g ) ) . '">' . esc_html( pll_nav_title( $g ) ) . '</a></li>';
			}
			$items .= '</ul></details></li>';
		} else {
			$items .= '<li><a href="' . esc_url( get_permalink( $kid ) ) . '">' . esc_html( pll_nav_title( $kid ) ) . '</a></li>';
		}
	}
	return '<section class="pll-subpages" aria-labelledby="pll-subpages-heading"><h2 id="pll-subpages-heading">' . esc_html( (string) pll_setting( 'subpages_heading' ) ) . '</h2><ul>' . $items . '</ul></section>';
}

/* ----------------------------------------------------------------------------- Sidebar */

/**
 * The left sidebar.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_render_sidebar( $block = null ) {
	$id = pll_current_page_id( $block );
	if ( ! pll_setting( 'sidebar_enabled' ) || pll_flag( $id, 'pll_hide_sidebar' ) ) {
		return '';
	}
	$html = '<aside class="pll-sidebar" aria-label="' . esc_attr( (string) pll_setting( 'sidebar_label' ) ) . '">';
	if ( pll_setting( 'ask_enabled' ) ) {
		$html .= '<section class="pll-sidebar__block"><h2>' . esc_html( (string) pll_setting( 'ask_title' ) ) . '</h2>' . pll_setting_html( 'ask_text' ) . '</section>';
	}
	$related = $id ? pll_parse_links( (array) get_post_meta( $id, 'pll_related', true ) ) : array();
	if ( ! $id && pll_is_editor_preview() ) {
		$related = array(
			array(
				'title' => __( 'Related pages from the page\'s People\'s Law Library box', 'pll-core' ),
				'url'   => '#',
			),
		);
	}
	if ( $related ) {
		usort(
			$related,
			function ( $a, $b ) {
				return strnatcasecmp( $a['title'], $b['title'] );
			}
		);
		$html .= '<section class="pll-sidebar__block"><h2>' . esc_html( (string) pll_setting( 'related_title' ) ) . '</h2><ul class="pll-related">';
		foreach ( $related as $r ) {
			$html .= '<li><a href="' . esc_url( pll_url( $r['url'] ) ) . '">' . esc_html( $r['title'] ) . '</a></li>';
		}
		$html .= '</ul></section>';
	}
	if ( pll_setting( 'disclaimer_enabled' ) ) {
		$html .= '<section class="pll-sidebar__block pll-disclaimer"><h2>' . esc_html( (string) pll_setting( 'disclaimer_title' ) ) . '</h2>' . pll_setting_html( 'disclaimer_text' ) . '</section>';
	}
	return $html . '</aside>';
}

/* ----------------------------------------------------------------------------- Page details */

/**
 * Page details bar.
 *
 * @param WP_Block|null $block Block.
 * @return string
 */
function pll_render_page_details( $block = null ) {
	$id = pll_current_page_id( $block );
	if ( ! pll_setting( 'details_enabled' ) || ( ! $id && ! pll_is_editor_preview() ) || pll_flag( $id, 'pll_hide_details' ) ) {
		return '';
	}
	$parts   = array();
	$updated = $id ? (string) get_post_meta( $id, 'pll_last_updated', true ) : '';
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $updated ) ) {
		$ts      = strtotime( $updated . ' 12:00:00 UTC' );
		$parts[] = '<span><strong>' . esc_html( (string) pll_setting( 'details_updated' ) ) . '</strong> <time datetime="' . esc_attr( $updated ) . '">' . esc_html( wp_date( (string) pll_setting( 'details_date_format' ), $ts, new DateTimeZone( 'UTC' ) ) ) . '</time></span>';
	}
	if ( pll_setting( 'details_show_url' ) ) {
		$url     = $id ? get_permalink( $id ) : home_url( '/' );
		$parts[] = '<span><strong>' . esc_html( (string) pll_setting( 'details_url_label' ) ) . '</strong> ' . esc_html( (string) $url ) . '</span>';
	}
	if ( pll_setting( 'details_show_print' ) ) {
		$parts[] = '<span class="pll-details__print"><button type="button" class="pll-linkbutton" data-print>' . esc_html( (string) pll_setting( 'details_print_label' ) ) . '</button></span>';
	}
	if ( ! $parts ) {
		return '';
	}
	return '<section class="pll-details" aria-label="' . esc_attr__( 'Page details', 'pll-core' ) . '"><div class="pll-wrap pll-details__row">' . implode( '', $parts ) . '</div></section>';
}

/* ----------------------------------------------------------------------------- Footer */

/**
 * Footer.
 *
 * @return string
 */
function pll_render_footer() {
	$unit     = (string) pll_setting( 'footer_unit' );
	$unit_url = (string) pll_setting( 'footer_unit_url' );
	$address  = trim( (string) pll_setting( 'footer_address' ) );
	$email    = trim( (string) pll_setting( 'footer_email' ) );
	$phone    = trim( (string) pll_setting( 'footer_phone' ) );
	$image    = (string) pll_setting( 'footer_image' );

	$html  = '<div class="pll-footer"><div class="pll-footer__contact' . ( '' !== $image ? ' pll-footer__contact--image' : '' ) . '"';
	$html .= ( '' !== $image ? ' style="background-image:url(\'' . esc_url( pll_url( $image ) ) . '\')"' : '' ) . '><div class="pll-wrap">';
	if ( '' !== $unit ) {
		$html .= '<p class="pll-eyebrow pll-footer__unit">' . ( '' !== $unit_url ? '<a href="' . esc_url( pll_url( $unit_url ) ) . '">' . esc_html( $unit ) . '</a>' : esc_html( $unit ) ) . '</p>';
	}
	if ( '' !== $address ) {
		$html .= '<p class="pll-footer__address">' . nl2br( esc_html( $address ), false ) . '</p>';
	}
	if ( '' !== $email || '' !== $phone ) {
		$html .= '<p class="pll-footer__reach">';
		if ( '' !== $email ) {
			$html .= '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>';
		}
		if ( '' !== $phone ) {
			$html .= '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a>';
		}
		$html .= '</p>';
	}
	$html .= '</div></div><div class="pll-footer__base"><div class="pll-wrap pll-footer__row"><div class="pll-footer__legal">';
	$links = pll_parse_links( (string) pll_setting( 'footer_links' ) );
	if ( $links ) {
		usort(
			$links,
			function ( $a, $b ) {
				return strnatcasecmp( $a['title'], $b['title'] );
			}
		);
		$html .= '<ul class="pll-footer__links">';
		foreach ( $links as $l ) {
			$html .= '<li><a href="' . esc_url( pll_url( $l['url'] ) ) . '">' . esc_html( $l['title'] ) . '</a></li>';
		}
		$html .= '</ul>';
	}
	$html .= pll_setting_html( 'footer_lines' ) . '</div>';
	$exit  = pll_quick_exit_html();
	if ( '' !== $exit ) {
		$html .= '<div class="pll-footer__exit">' . $exit . '</div>';
	}
	return $html . '</div></div></div>';
}

/* ----------------------------------------------------------------------------- Home page */

/**
 * Home page hero and cards.
 *
 * @return string
 */
function pll_render_home_hero() {
	$eyebrow = function ( $key ) {
		$text = trim( (string) pll_setting( $key ) );
		return '' !== $text ? '<p class="pll-eyebrow">' . esc_html( $text ) . '</p>' : '';
	};

	// Hero.
	$img   = (string) pll_setting( 'home_hero_image' );
	$style = '' !== $img ? ' style="background-image:url(\'' . esc_url( pll_url( $img ) ) . '\')"' : '';
	$html  = '<section class="pll-hero' . ( '' !== $img ? ' pll-hero--image' : '' ) . '"' . $style . '><div class="pll-wrap">';
	$html .= '<h1 class="pll-hero__title"><span class="pll-eyebrow">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	$lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) pll_setting( 'home_headline' ) ) ) );
	if ( $lines ) {
		$html .= '<span class="pll-hero__headline">';
		foreach ( $lines as $line ) {
			$html .= '<span>' . esc_html( $line ) . '</span> ';
		}
		$html .= '</span>';
	}
	$html .= '</h1>';
	$text  = trim( (string) pll_setting( 'home_hero_text' ) );
	if ( '' !== $text ) {
		$html .= '<p class="pll-hero__text">' . esc_html( $text ) . '</p>';
	}
	$topics = pll_topics_page();
	$button = trim( (string) pll_setting( 'home_hero_button' ) );
	if ( '' !== $button ) {
		$html .= '<p class="pll-hero__action"><a class="pll-cta" href="' . esc_url( pll_url( (string) pll_setting( 'home_hero_button_url' ) ) ) . '">' . esc_html( $button ) . '</a></p>';
	}
	$html .= '</div></section>';

	// Cards.
	$html .= '<section class="pll-band pll-band--tint" aria-labelledby="home-begin"><div class="pll-wrap"><div class="pll-band__head">' . $eyebrow( 'home_begin_eyebrow' );
	$html .= '<h2 id="home-begin">' . esc_html( (string) pll_setting( 'home_begin_title' ) ) . '</h2></div><div class="pll-cards">';

	$html .= '<section class="pll-card pll-card--welcome" aria-labelledby="card-welcome">' . $eyebrow( 'home_welcome_eyebrow' ) . '<h3 id="card-welcome">' . esc_html( (string) pll_setting( 'home_welcome_title' ) ) . '</h3>';
	$video = (string) pll_setting( 'home_video_url' );
	if ( '' !== $video ) {
		$html .= '<div class="pll-card__video"><iframe src="' . esc_url( $video ) . '" title="' . esc_attr( (string) pll_setting( 'home_video_title' ) ) . '" loading="lazy" allowfullscreen></iframe></div>';
	}
	$html .= pll_setting_html( 'home_welcome_text' ) . '</section>';

	$html .= '<section class="pll-card" aria-labelledby="card-topics">' . $eyebrow( 'home_topics_eyebrow' ) . '<h3 id="card-topics">' . esc_html( (string) pll_setting( 'home_topics_title' ) ) . '</h3><ul class="pll-buttons">';
	$max   = (int) pll_setting( 'home_topic_buttons' );
	foreach ( array_slice( pll_featured_topics(), 0, $max ) as $p ) {
		$html .= '<li><a class="pll-btn" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( pll_nav_title( $p ) ) . '</a></li>';
	}
	$html .= '<li><a class="pll-btn pll-btn--outline" href="' . esc_url( $topics ? get_permalink( $topics ) : home_url( '/topics/' ) ) . '">' . esc_html( (string) pll_setting( 'home_view_all' ) ) . '</a></li>';
	$html .= '</ul></section>';

	$html .= '<section class="pll-card pll-card--text" aria-labelledby="card-ask">' . $eyebrow( 'home_ask_eyebrow' ) . '<h3 id="card-ask">' . esc_html( (string) pll_setting( 'home_ask_title' ) ) . '</h3>' . pll_setting_html( 'home_ask_text' ) . '</section>';
	$html .= '</div></div></section>';

	// Link tiles. Each line is: Title | URL | Image URL (the image is optional).
	$tiles = '';
	foreach ( preg_split( '/\r\n|\r|\n/', (string) pll_setting( 'home_explore_cards' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) < 2 || '' === $parts[0] || '' === $parts[1] ) {
			continue;
		}
		$image  = isset( $parts[2] ) ? $parts[2] : '';
		$tiles .= '<li class="pll-tile' . ( '' !== $image ? ' pll-tile--image' : '' ) . '">';
		if ( '' !== $image ) {
			$tiles .= '<img class="pll-tile__image" src="' . esc_url( pll_url( $image ) ) . '" alt="" loading="lazy">';
		}
		$tiles .= '<div class="pll-tile__body">' . $eyebrow( 'home_explore_card_eyebrow' ) . '<h3><a href="' . esc_url( pll_url( $parts[1] ) ) . '">' . esc_html( $parts[0] ) . '</a></h3>';
		$tiles .= '<span class="pll-arrow" aria-hidden="true">' . esc_html( (string) pll_setting( 'home_explore_link' ) ) . '</span></div></li>';
	}
	if ( '' !== $tiles ) {
		$html .= '<section class="pll-band" aria-labelledby="home-explore"><div class="pll-wrap"><div class="pll-band__head">' . $eyebrow( 'home_explore_eyebrow' );
		$html .= '<h2 id="home-explore">' . esc_html( (string) pll_setting( 'home_explore_title' ) ) . '</h2></div><ul class="pll-tiles">' . $tiles . '</ul></div></section>';
	}

	// Contact section.
	$connect = trim( (string) pll_setting( 'home_connect_title' ) );
	if ( '' !== $connect ) {
		$image = (string) pll_setting( 'home_connect_image' );
		$body  = '' !== trim( wp_strip_all_tags( (string) pll_setting( 'home_connect_text' ) ) ) ? pll_setting_html( 'home_connect_text' ) : pll_setting_html( 'home_ask_text' );
		$html .= '<section class="pll-band pll-band--dark" aria-labelledby="home-connect"><div class="pll-wrap"><div class="pll-band__head">' . $eyebrow( 'home_connect_eyebrow' );
		$html .= '<h2 id="home-connect">' . esc_html( $connect ) . '</h2></div><div class="pll-connect' . ( '' !== $image ? ' pll-connect--image' : '' ) . '">';
		if ( '' !== $image ) {
			$html .= '<img class="pll-connect__image" src="' . esc_url( pll_url( $image ) ) . '" alt="' . esc_attr( (string) pll_setting( 'home_connect_image_alt' ) ) . '" loading="lazy">';
		}
		$html .= '<div class="pll-connect__body">' . $body . '</div></div></div></section>';
	}

	return $html;
}

/* ----------------------------------------------------------------------------- Topic list */

/**
 * Every topic (the Research Topics page's sub-pages), A to Z.
 *
 * @return string
 */
function pll_render_topic_grid() {
	$topics = pll_topics_page();
	if ( ! $topics ) {
		return pll_is_editor_preview() ? '<p><em>' . esc_html__( 'Set the Research Topics page in Settings → People\'s Law Library.', 'pll-core' ) . '</em></p>' : '';
	}
	$html = '<ul class="pll-topic-grid">';
	foreach ( pll_children( $topics->ID ) as $p ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>';
		if ( '' !== trim( $p->post_excerpt ) ) {
			$html .= '<p>' . esc_html( wp_strip_all_tags( $p->post_excerpt ) ) . '</p>';
		}
		$html .= '</li>';
	}
	return $html . '</ul>';
}

/* ----------------------------------------------------------------------------- Search */

/**
 * Search box and results, for the search template.
 *
 * @return string
 */
function pll_render_search_results() {
	global $wp_query;
	$q     = get_search_query( false );
	$label = (string) pll_setting( 'search_label' );

	$html  = '<div class="pll-search-page">';
	$html .= '<form action="' . esc_url( home_url( '/' ) ) . '" method="get" role="search" aria-label="' . esc_attr__( 'Search results page', 'pll-core' ) . '">';
	$html .= '<label class="pll-vh" for="pll-search-page-input">' . esc_html( $label ) . '</label>';
	$html .= '<input id="pll-search-page-input" name="s" type="search" value="' . esc_attr( $q ) . '">';
	$html .= '<button type="submit">' . esc_html( (string) pll_setting( 'search_button' ) ) . '</button></form>';

	if ( '' === trim( $q ) || ! is_search() ) {
		return $html . '<p role="status">' . esc_html( (string) pll_setting( 'search_empty' ) ) . '</p></div>';
	}

	$count = (int) $wp_query->found_posts;
	if ( 0 === $count ) {
		$status = (string) pll_setting( 'search_none' );
	} elseif ( 1 === $count ) {
		$status = (string) pll_setting( 'search_one' );
	} else {
		$status = (string) pll_setting( 'search_many' );
	}
	$status = str_replace( array( '%n', '%q' ), array( number_format_i18n( $count ), $q ), $status );
	$html  .= '<p role="status">' . esc_html( $status ) . '</p>';

	if ( $count ) {
		$html .= '<ul class="pll-results">';
		foreach ( $wp_query->posts as $post ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>';
			$trail = array();
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $a ) {
				$trail[] = pll_nav_title( $a );
			}
			if ( $trail ) {
				$html .= '<p class="pll-results__path">' . esc_html( implode( ' › ', $trail ) ) . '</p>';
			}
			if ( '' !== trim( $post->post_excerpt ) ) {
				$html .= '<p>' . esc_html( wp_strip_all_tags( $post->post_excerpt ) ) . '</p>';
			}
			$html .= '</li>';
		}
		$html .= '</ul>';
		$pages = paginate_links(
			array(
				'total'     => (int) $wp_query->max_num_pages,
				'current'   => max( 1, (int) get_query_var( 'paged' ) ),
				'type'      => 'list',
				'prev_text' => __( 'Previous', 'pll-core' ),
				'next_text' => __( 'Next', 'pll-core' ),
			)
		);
		if ( $pages ) {
			$html .= '<nav class="pll-pagination" aria-label="' . esc_attr__( 'More results', 'pll-core' ) . '">' . $pages . '</nav>';
		}
	}
	return $html . '</div>';
}
