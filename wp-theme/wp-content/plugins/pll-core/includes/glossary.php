<?php
/**
 * Glossary terms (admin menu: Legal Terms) and the glossary list.
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'pll_term',
			array(
				'labels'              => array(
					'name'          => __( 'Legal Terms', 'pll-core' ),
					'singular_name' => __( 'Legal Term', 'pll-core' ),
					'add_new_item'  => __( 'Add New Legal Term', 'pll-core' ),
					'edit_item'     => __( 'Edit Legal Term', 'pll-core' ),
					'all_items'     => __( 'All Legal Terms', 'pll-core' ),
					'menu_name'     => __( 'Legal Terms', 'pll-core' ),
				),
				'description'         => __( 'Terms for the Legal Terms Defined page. The title is the term. The text is the definition.', 'pll-core' ),
				'public'              => false,
				'show_ui'             => true,
				'show_in_rest'        => true,
				'exclude_from_search' => true,
				'menu_icon'           => 'dashicons-book-alt',
				'menu_position'       => 21,
				'supports'            => array( 'title', 'editor', 'revisions' ),
				'template'            => array( array( 'core/paragraph', array( 'placeholder' => __( 'A plain-language definition.', 'pll-core' ) ) ) ),
			)
		);
		register_post_meta(
			'pll_term',
			'pll_see_also',
			array(
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
);

add_action(
	'add_meta_boxes_pll_term',
	function () {
		add_meta_box(
			'pll-see-also',
			__( 'See also', 'pll-core' ),
			function ( $post ) {
				wp_nonce_field( 'pll_see_also', 'pll_see_also_nonce' );
				echo '<label for="pll-see-also-field">' . esc_html__( 'Related terms on the glossary page, separated by commas', 'pll-core' ) . '</label>';
				echo '<input type="text" class="widefat" id="pll-see-also-field" name="pll_see_also" value="' . esc_attr( (string) get_post_meta( $post->ID, 'pll_see_also', true ) ) . '">';
			},
			'pll_term',
			'normal'
		);
	}
);

add_action(
	'save_post_pll_term',
	function ( $post_id ) {
		if ( ! isset( $_POST['pll_see_also_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pll_see_also_nonce'] ) ), 'pll_see_also' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$value = isset( $_POST['pll_see_also'] ) ? sanitize_text_field( wp_unslash( $_POST['pll_see_also'] ) ) : '';
		if ( '' === $value ) {
			delete_post_meta( $post_id, 'pll_see_also' );
		} else {
			update_post_meta( $post_id, 'pll_see_also', $value );
		}
	}
);

/**
 * Glossary HTML: intro, A–Z letter links, and the terms.
 *
 * @return string
 */
function pll_render_glossary() {
	$terms = get_posts(
		array(
			'post_type'      => 'pll_term',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
		)
	);
	$terms = pll_sort_pages( $terms );

	$groups = array();
	foreach ( $terms as $term ) {
		$letter = strtoupper( remove_accents( mb_substr( wp_strip_all_tags( $term->post_title ), 0, 1 ) ) );
		$groups[ $letter ][] = $term;
	}

	$html = pll_setting_html( 'glossary_intro' );
	if ( ! $terms ) {
		return $html . ( pll_is_editor_preview() ? '<p><em>' . esc_html__( 'Add terms under Legal Terms in the admin menu.', 'pll-core' ) . '</em></p>' : '' );
	}

	$html .= '<nav aria-label="' . esc_attr__( 'Glossary letters', 'pll-core' ) . '"><ul class="pll-az">';
	foreach ( array_keys( $groups ) as $letter ) {
		$html .= '<li><a href="#letter-' . esc_attr( strtolower( $letter ) ) . '">' . esc_html( $letter ) . '</a></li>';
	}
	$html .= '</ul></nav>';

	$see_label = (string) pll_setting( 'glossary_see_also' );
	foreach ( $groups as $letter => $list ) {
		$html .= '<h2 id="letter-' . esc_attr( strtolower( $letter ) ) . '">' . esc_html( $letter ) . '</h2><dl class="pll-glossary">';
		foreach ( $list as $term ) {
			$definition = trim( preg_replace( '#</?p[^>]*>#', ' ', do_blocks( $term->post_content ) ) );
			$definition = pll_fix_links( wp_kses_post( preg_replace( '/<!--.*?-->/s', '', $definition ) ) );
			$html      .= '<dt id="' . esc_attr( sanitize_title( $term->post_title ) ) . '">' . esc_html( $term->post_title ) . '</dt>';
			$html      .= '<dd>' . trim( $definition );
			$see        = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $term->ID, 'pll_see_also', true ) ) ) );
			if ( $see ) {
				natcasesort( $see );
				$links = array();
				foreach ( $see as $name ) {
					$links[] = '<a href="#' . esc_attr( sanitize_title( $name ) ) . '">' . esc_html( $name ) . '</a>';
				}
				$html .= ' <span>' . esc_html( $see_label ) . ' ' . implode( ', ', $links ) . '.</span>';
			}
			$html .= '</dd>';
		}
		$html .= '</dl>';
	}
	return $html;
}
