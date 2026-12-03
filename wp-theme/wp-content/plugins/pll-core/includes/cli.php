<?php
/**
 * WP-CLI command: wp pll import <file> [--overwrite] [--skip-settings]
 * In WordPress Studio, run it as: studio wp pll import import/pll-site.json
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

WP_CLI::add_command(
	'pll import',
	function ( $args, $assoc ) {
		$file = $args[0];
		if ( ! is_file( $file ) && is_file( ABSPATH . $file ) ) {
			$file = ABSPATH . $file;
		}
		$result = pll_import_file(
			$file,
			array(
				'overwrite' => ! empty( $assoc['overwrite'] ),
				'settings'  => empty( $assoc['skip-settings'] ),
			)
		);
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}
		foreach ( $result['errors'] as $e ) {
			WP_CLI::warning( $e );
		}
		WP_CLI::success( sprintf( 'Pages created: %d. Updated: %d. Left as they were: %d. Legal terms: %d.', $result['created'], $result['updated'], $result['skipped'], $result['terms'] ) );
	},
	array(
		'shortdesc' => 'Import a People\'s Law Library import file.',
		'synopsis'  => array(
			array(
				'type'        => 'positional',
				'name'        => 'file',
				'description' => 'Path to the JSON file, such as import/pll-site.json.',
			),
			array(
				'type'        => 'flag',
				'name'        => 'overwrite',
				'optional'    => true,
				'description' => 'Replace pages and terms that already exist.',
			),
			array(
				'type'        => 'flag',
				'name'        => 'skip-settings',
				'optional'    => true,
				'description' => 'Leave the site name, settings, and home page as they are.',
			),
		),
	)
);
