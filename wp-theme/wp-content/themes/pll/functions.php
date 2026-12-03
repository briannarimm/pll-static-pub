<?php
/**
 * People's Law Library theme.
 *
 * Most of the site's features live in the PLL Core plugin. This file loads the theme's
 * stylesheet and warns administrators when the plugin is not active.
 *
 * @package PLL
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$theme = wp_get_theme( get_template() );
		wp_enqueue_style( 'pll-theme', get_template_directory_uri() . '/style.css', array(), $theme->get( 'Version' ) );
	}
);

add_action(
	'admin_notices',
	function () {
		if ( ! function_exists( 'pll_setting' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'The People\'s Law Library theme needs the PLL Core plugin. Activate it in Plugins.', 'pll' ) . '</p></div>';
		}
	}
);
