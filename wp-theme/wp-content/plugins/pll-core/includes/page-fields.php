<?php
/**
 * The "People's Law Library" box on each page: related pages, short title, last updated date,
 * featured topic, and what to show on the page.
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page fields: meta key => [type, label, help].
 *
 * @return array<string, array>
 */
function pll_page_fields() {
	return array(
		'pll_related'         => array( 'links', __( 'Related Pages', 'pll-core' ), __( 'One per line: Title | URL. They show in the left sidebar, A to Z. A URL that starts with "/" goes to a page on this site.', 'pll-core' ) ),
		'pll_nav_title'       => array( 'text', __( 'Short title', 'pll-core' ), __( 'Optional. Used in menus, lists, and breadcrumbs instead of the full title.', 'pll-core' ) ),
		'pll_last_updated'    => array( 'date', __( 'Last updated', 'pll-core' ), __( 'Shown in the page details bar. Change it when you review the page.', 'pll-core' ) ),
		'pll_featured'        => array( 'checkbox', __( 'Featured topic', 'pll-core' ), __( 'Shows this page in the Research Topics menu and on the home page.', 'pll-core' ) ),
		'pll_hide_summary'    => array( 'checkbox', __( 'Hide the summary under the title', 'pll-core' ), __( 'The summary is the page excerpt. It is also used in search results, the topic list, and search engines.', 'pll-core' ) ),
		'pll_hide_sidebar'    => array( 'checkbox', __( 'Hide the left sidebar', 'pll-core' ), '' ),
		'pll_hide_subpages'   => array( 'checkbox', __( 'Hide the "In this section" list', 'pll-core' ), '' ),
		'pll_open_subpages'   => array( 'checkbox', __( 'Open every group in the "In this section" list', 'pll-core' ), '' ),
		'pll_hide_breadcrumbs' => array( 'checkbox', __( 'Hide the breadcrumbs', 'pll-core' ), '' ),
		'pll_hide_details'    => array( 'checkbox', __( 'Hide the page details bar', 'pll-core' ), '' ),
		'pll_source_models'   => array( 'lines', __( 'Notes for editors', 'pll-core' ), __( 'Not shown on the site. For example, the pages this page was modeled on.', 'pll-core' ) ),
	);
}

add_action(
	'init',
	function () {
		add_post_type_support( 'page', 'excerpt' );
		foreach ( pll_page_fields() as $key => $def ) {
			register_post_meta(
				'page',
				$key,
				array(
					'type'          => 'pll_related' === $key ? 'array' : 'string',
					'single'        => true,
					'show_in_rest'  => 'pll_related' === $key ? array(
						'schema' => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'title' => array( 'type' => 'string' ),
									'url'   => array( 'type' => 'string' ),
								),
							),
						),
					) : true,
					'auth_callback' => function () {
						return current_user_can( 'edit_pages' );
					},
				)
			);
		}
	}
);

add_action(
	'add_meta_boxes_page',
	function () {
		add_meta_box( 'pll-page-fields', __( 'People\'s Law Library', 'pll-core' ), 'pll_render_page_fields', 'page', 'normal', 'high' );
	}
);

/**
 * Draw the box.
 *
 * @param WP_Post $post Page.
 */
function pll_render_page_fields( $post ) {
	wp_nonce_field( 'pll_page_fields', 'pll_page_fields_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( pll_page_fields() as $key => $def ) {
		list( $type, $label, $help ) = $def;
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'pll-field-' . $key;
		$desc  = $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '';
		echo '<tr><th scope="row">';
		echo 'checkbox' === $type ? esc_html( $label ) : '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		echo '</th><td>';
		switch ( $type ) {
			case 'links':
				$lines = array();
				foreach ( pll_parse_links( is_array( $value ) ? $value : array() ) as $link ) {
					$lines[] = $link['title'] . ' | ' . $link['url'];
				}
				echo '<textarea class="large-text code" rows="4" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '"' . $desc . '>' . esc_textarea( implode( "\n", $lines ) ) . '</textarea>';
				break;
			case 'lines':
				echo '<textarea class="large-text code" rows="2" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '"' . $desc . '>' . esc_textarea( (string) $value ) . '</textarea>';
				break;
			case 'checkbox':
				echo '<label for="' . esc_attr( $id ) . '"><input type="checkbox" value="1" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '"' . checked( '1', (string) $value, false ) . $desc . '> ' . esc_html__( 'Yes', 'pll-core' ) . '</label>';
				break;
			case 'date':
				echo '<input type="date" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( (string) $value ) . '"' . $desc . '>';
				break;
			default:
				echo '<input type="text" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( (string) $value ) . '"' . $desc . '>';
		}
		if ( $help ) {
			echo '<p class="description" id="' . esc_attr( $id ) . '-help">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! isset( $_POST['pll_page_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pll_page_fields_nonce'] ) ), 'pll_page_fields' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		foreach ( pll_page_fields() as $key => $def ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			pll_save_page_field( $post_id, $key, $def[0], $raw );
		}
	}
);

/**
 * Save one page field.
 *
 * @param int    $post_id Page ID.
 * @param string $key     Meta key.
 * @param string $type    Field type.
 * @param mixed  $raw     Value.
 */
function pll_save_page_field( $post_id, $key, $type, $raw ) {
	switch ( $type ) {
		case 'links':
			$links = array();
			foreach ( pll_parse_links( $raw ) as $link ) {
				$links[] = array(
					'title' => sanitize_text_field( $link['title'] ),
					'url'   => esc_url_raw( $link['url'] ),
				);
			}
			$value = $links;
			break;
		case 'checkbox':
			$value = ( ! empty( $raw ) && 'false' !== $raw ) ? '1' : '';
			break;
		case 'date':
			$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $raw ) ? (string) $raw : '';
			break;
		case 'lines':
			$value = sanitize_textarea_field( is_array( $raw ) ? implode( "\n", $raw ) : (string) $raw );
			break;
		default:
			$value = sanitize_text_field( (string) $raw );
	}
	if ( array() === $value || '' === $value ) {
		delete_post_meta( $post_id, $key );
	} else {
		update_post_meta( $post_id, $key, $value );
	}
}
