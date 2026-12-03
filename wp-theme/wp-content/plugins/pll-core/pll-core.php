<?php
/**
 * Plugin Name:       PLL Core
 * Description:       The People's Law Library features: site settings, navigation, breadcrumbs, the "In this section" lists, the left sidebar (Ask a Librarian, Related Pages, Disclaimer), the glossary, Quick Exit, search results, and the content importer.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Brianna R. Imm
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       pll-core
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'PLL_CORE_VERSION', '1.0.0' );
define( 'PLL_CORE_FILE', __FILE__ );
define( 'PLL_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'PLL_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once PLL_CORE_DIR . 'includes/settings.php';
require_once PLL_CORE_DIR . 'includes/helpers.php';
require_once PLL_CORE_DIR . 'includes/page-fields.php';
require_once PLL_CORE_DIR . 'includes/glossary.php';
require_once PLL_CORE_DIR . 'includes/blocks.php';
require_once PLL_CORE_DIR . 'includes/front-end.php';
require_once PLL_CORE_DIR . 'includes/import.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once PLL_CORE_DIR . 'includes/cli.php';
}
