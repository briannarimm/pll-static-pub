<?php
/**
 * Content importer (Tools → Import PLL Content, or "wp pll import").
 *
 * An import file is JSON:
 * {
 *   "format": "pll-import", "version": 1,
 *   "site":  { "name": "...", "description": "..." },
 *   "settings": { ...keys from Settings → People's Law Library... },
 *   "front_page": "home",
 *   "pages": [ { "path": "topics/family-law", "title": "...", "excerpt": "...", "content": "<!-- wp:... -->", "fields": { "pll_related": [...], ... } } ],
 *   "terms": [ { "term": "...", "definition": "<!-- wp:paragraph -->...", "see_also": ["..."] } ]
 * }
 *
 * Pages are matched by path. Pages that already exist are left alone unless "overwrite" is on.
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Folder the importer looks in for import files: "import" next to wp-config.php's folder.
 *
 * @return string
 */
function pll_import_dir() {
	return trailingslashit( ABSPATH ) . 'import/';
}

/**
 * Run an import.
 *
 * @param array $data      Decoded import file.
 * @param array $options   overwrite (bool): replace pages and terms that exist. settings (bool): import settings.
 * @return array|WP_Error  Counts.
 */
function pll_import( $data, $options = array() ) {
	$options = wp_parse_args(
		$options,
		array(
			'overwrite' => false,
			'settings'  => true,
		)
	);
	if ( ! is_array( $data ) || ( $data['format'] ?? '' ) !== 'pll-import' ) {
		return new WP_Error( 'pll_import_format', __( 'This is not a People\'s Law Library import file.', 'pll-core' ) );
	}

	// Content in the file is trusted, the same as content an administrator pastes in.
	kses_remove_filters();
	wp_defer_term_counting( true );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}

	$report = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
		'terms'   => 0,
		'errors'  => array(),
	);

	if ( $options['settings'] ) {
		if ( ! empty( $data['settings'] ) && is_array( $data['settings'] ) ) {
			update_option( 'pll_settings', pll_sanitize_settings( $data['settings'], true ) );
		}
		if ( ! empty( $data['site']['name'] ) ) {
			update_option( 'blogname', sanitize_text_field( $data['site']['name'] ) );
		}
		if ( isset( $data['site']['description'] ) ) {
			update_option( 'blogdescription', sanitize_text_field( $data['site']['description'] ) );
		}
	}

	// Pages, parents first.
	$pages = isset( $data['pages'] ) && is_array( $data['pages'] ) ? $data['pages'] : array();
	usort(
		$pages,
		function ( $a, $b ) {
			return substr_count( trim( $a['path'], '/' ), '/' ) <=> substr_count( trim( $b['path'], '/' ), '/' );
		}
	);
	$ids = array();
	foreach ( $pages as $page ) {
		$path = trim( (string) ( $page['path'] ?? '' ), '/' );
		if ( '' === $path ) {
			continue;
		}
		$slug        = basename( $path );
		$parent_path = dirname( $path );
		$parent_id   = 0;
		if ( '.' !== $parent_path ) {
			if ( isset( $ids[ $parent_path ] ) ) {
				$parent_id = $ids[ $parent_path ];
			} else {
				$parent    = get_page_by_path( $parent_path );
				$parent_id = $parent ? $parent->ID : 0;
			}
			if ( ! $parent_id ) {
				/* translators: %s: page path */
				$report['errors'][] = sprintf( __( 'No parent page for %s', 'pll-core' ), $path );
				continue;
			}
		}

		$existing = get_page_by_path( $path );
		if ( $existing && ! $options['overwrite'] ) {
			$ids[ $path ] = $existing->ID;
			++$report['skipped'];
			continue;
		}

		$postarr = array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => (string) ( $page['title'] ?? $slug ),
			'post_name'      => $slug,
			'post_parent'    => $parent_id,
			'post_excerpt'   => (string) ( $page['excerpt'] ?? '' ),
			'post_content'   => (string) ( $page['content'] ?? '' ),
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		);
		if ( $existing ) {
			$postarr['ID'] = $existing->ID;
			$id            = wp_update_post( wp_slash( $postarr ), true );
		} else {
			$id = wp_insert_post( wp_slash( $postarr ), true );
		}
		if ( is_wp_error( $id ) ) {
			$report['errors'][] = $path . ': ' . $id->get_error_message();
			continue;
		}
		$ids[ $path ] = $id;
		++$report[ $existing ? 'updated' : 'created' ];

		$fields = isset( $page['fields'] ) && is_array( $page['fields'] ) ? $page['fields'] : array();
		foreach ( pll_page_fields() as $key => $def ) {
			if ( array_key_exists( $key, $fields ) ) {
				pll_save_page_field( $id, $key, $def[0], $fields[ $key ] );
			} elseif ( $existing ) {
				delete_post_meta( $id, $key );
			}
		}
	}

	// Glossary terms.
	$terms = isset( $data['terms'] ) && is_array( $data['terms'] ) ? $data['terms'] : array();
	foreach ( $terms as $t ) {
		$title = trim( (string) ( $t['term'] ?? '' ) );
		if ( '' === $title ) {
			continue;
		}
		$found = get_posts(
			array(
				'post_type'      => 'pll_term',
				'title'          => $title,
				'post_status'    => 'any',
				'posts_per_page' => 1,
			)
		);
		if ( $found && ! $options['overwrite'] ) {
			continue;
		}
		$postarr = array(
			'post_type'    => 'pll_term',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => (string) ( $t['definition'] ?? '' ),
		);
		if ( $found ) {
			$postarr['ID'] = $found[0]->ID;
		}
		$id = $found ? wp_update_post( wp_slash( $postarr ), true ) : wp_insert_post( wp_slash( $postarr ), true );
		if ( is_wp_error( $id ) ) {
			$report['errors'][] = $title . ': ' . $id->get_error_message();
			continue;
		}
		$see = isset( $t['see_also'] ) ? implode( ', ', array_map( 'sanitize_text_field', (array) $t['see_also'] ) ) : '';
		if ( '' === $see ) {
			delete_post_meta( $id, 'pll_see_also' );
		} else {
			update_post_meta( $id, 'pll_see_also', $see );
		}
		++$report['terms'];
	}

	// Home page, and URLs that match the page paths.
	if ( $options['settings'] && ! empty( $data['front_page'] ) ) {
		$front = get_page_by_path( trim( (string) $data['front_page'], '/' ) );
		if ( $front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front->ID );
		}
	}
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules( false );

	wp_defer_term_counting( false );
	kses_init();
	return $report;
}

/**
 * Read and run an import file.
 *
 * @param string $file    Path.
 * @param array  $options Options for pll_import().
 * @return array|WP_Error
 */
function pll_import_file( $file, $options = array() ) {
	if ( ! is_readable( $file ) ) {
		return new WP_Error( 'pll_import_read', __( 'The import file could not be read.', 'pll-core' ) );
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( null === $data ) {
		return new WP_Error( 'pll_import_json', __( 'The import file is not valid JSON.', 'pll-core' ) );
	}
	return pll_import( $data, $options );
}

add_action(
	'admin_menu',
	function () {
		add_management_page( __( 'Import PLL Content', 'pll-core' ), __( 'Import PLL Content', 'pll-core' ), 'manage_options', 'pll-import', 'pll_render_import_page' );
	}
);

/**
 * Tools → Import PLL Content.
 */
function pll_render_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$result = null;
	if ( isset( $_POST['pll_import_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pll_import_nonce'] ) ), 'pll_import' ) ) {
		$options = array(
			'overwrite' => ! empty( $_POST['pll_overwrite'] ),
			'settings'  => ! empty( $_POST['pll_settings'] ),
		);
		$choice  = isset( $_POST['pll_file'] ) ? sanitize_file_name( wp_unslash( $_POST['pll_file'] ) ) : '';
		if ( ! empty( $_FILES['pll_upload']['tmp_name'] ) && is_uploaded_file( $_FILES['pll_upload']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$result = pll_import_file( $_FILES['pll_upload']['tmp_name'], $options ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		} elseif ( '' !== $choice && is_file( pll_import_dir() . $choice ) ) {
			$result = pll_import_file( pll_import_dir() . $choice, $options );
		} else {
			$result = new WP_Error( 'pll_import_none', __( 'Choose an import file.', 'pll-core' ) );
		}
	}

	echo '<div class="wrap"><h1>' . esc_html__( 'Import People\'s Law Library content', 'pll-core' ) . '</h1>';
	if ( is_wp_error( $result ) ) {
		echo '<div class="notice notice-error"><p>' . esc_html( $result->get_error_message() ) . '</p></div>';
	} elseif ( is_array( $result ) ) {
		/* translators: 1: pages created, 2: pages updated, 3: pages skipped, 4: terms */
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( __( 'Done. Pages created: %1$d. Pages updated: %2$d. Pages left as they were: %3$d. Legal terms imported: %4$d.', 'pll-core' ), $result['created'], $result['updated'], $result['skipped'], $result['terms'] ) ) . '</p>';
		if ( $result['errors'] ) {
			echo '<p>' . esc_html__( 'Problems:', 'pll-core' ) . '</p><ul>';
			foreach ( $result['errors'] as $e ) {
				echo '<li>' . esc_html( $e ) . '</li>';
			}
			echo '</ul>';
		}
		echo '<p><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'View the site', 'pll-core' ) . '</a></p></div>';
	}

	$files = glob( pll_import_dir() . '*.json' );
	echo '<p>' . esc_html__( 'This adds the pages, the Legal Terms, and the site settings from a People\'s Law Library import file. It also sets the home page and turns on page-name URLs.', 'pll-core' ) . '</p>';
	echo '<form method="post" enctype="multipart/form-data">';
	wp_nonce_field( 'pll_import', 'pll_import_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	echo '<tr><th scope="row">' . esc_html__( 'Import file', 'pll-core' ) . '</th><td><fieldset><legend class="screen-reader-text">' . esc_html__( 'Import file', 'pll-core' ) . '</legend>';
	if ( $files ) {
		foreach ( $files as $i => $f ) {
			$name = basename( $f );
			echo '<label><input type="radio" name="pll_file" value="' . esc_attr( $name ) . '"' . checked( 0, $i, false ) . '> ' . esc_html( 'import/' . $name ) . '</label><br>';
		}
		echo '<p class="description">' . esc_html__( 'Files in the import folder of this site. Or upload a file instead:', 'pll-core' ) . '</p>';
	}
	echo '<label for="pll-upload" class="screen-reader-text">' . esc_html__( 'Upload an import file', 'pll-core' ) . '</label><input type="file" id="pll-upload" name="pll_upload" accept=".json,application/json">';
	echo '</fieldset></td></tr>';
	echo '<tr><th scope="row">' . esc_html__( 'Options', 'pll-core' ) . '</th><td><fieldset><legend class="screen-reader-text">' . esc_html__( 'Options', 'pll-core' ) . '</legend>';
	echo '<label><input type="checkbox" name="pll_settings" value="1" checked> ' . esc_html__( 'Import the site name and the People\'s Law Library settings, and set the home page', 'pll-core' ) . '</label><br>';
	echo '<label><input type="checkbox" name="pll_overwrite" value="1"> ' . esc_html__( 'Replace pages and terms that already exist (your changes to them will be lost)', 'pll-core' ) . '</label>';
	echo '</fieldset></td></tr></tbody></table>';
	submit_button( __( 'Import', 'pll-core' ) );
	echo '</form></div>';
}
