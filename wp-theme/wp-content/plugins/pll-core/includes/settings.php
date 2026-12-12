<?php
/**
 * Site settings (Settings → People's Law Library).
 *
 * Every setting has a default. The settings are stored in one option, "pll_settings".
 * Field types:
 *   text, url, number, checkbox
 *   lines  – plain text, one item per line
 *   links  – one link per line, written as: Title | URL
 *   html   – text with simple HTML, such as <strong> and <a href="">
 *
 * @package PLL_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * The settings: sections, then fields.
 *
 * @return array<string, array>
 */
function pll_settings_schema() {
	return array(
		'masthead'     => array(
			'title'  => __( 'Masthead', 'pll-core' ),
			'intro'  => __( 'The top banner. Add a signature or logo image, or leave the image empty to show only the site title. The site title comes from Settings → General.', 'pll-core' ),
			'fields' => array(
				'signature_image'  => array( 'url', __( 'Signature or logo image (URL)', 'pll-core' ), '', __( 'Upload the image in Media, then paste its file URL here.', 'pll-core' ) ),
				'signature_alt'    => array( 'text', __( 'Image description (alt text)', 'pll-core' ), '' ),
				'signature_link'   => array( 'text', __( 'Image link', 'pll-core' ), '/', __( 'Where the image goes when clicked. "/" is the home page.', 'pll-core' ) ),
				'signature_height' => array( 'text', __( 'Image height', 'pll-core' ), '56px' ),
				'skip_link_label'  => array( 'text', __( 'Skip link text', 'pll-core' ), 'Skip to main content' ),
				'topbar_links'     => array( 'links', __( 'Top bar links', 'pll-core' ), '', __( 'Links in the bar above the masthead, such as your organization. One per line: Title | URL. They show in this order. Leave it empty to hide the bar.', 'pll-core' ) ),
			),
		),
		'navigation'   => array(
			'title'  => __( 'Navigation bar', 'pll-core' ),
			'intro'  => __( 'Each menu item that links to a page with sub-pages gets a dropdown of those sub-pages, A to Z. The Research Topics item lists the featured topics instead. To feature a topic, edit the topic page and tick "Featured topic" in the People\'s Law Library box.', 'pll-core' ),
			'fields' => array(
				'nav_items'         => array( 'links', __( 'Menu items', 'pll-core' ), "How Do I… | /topics/how-do-i/\nResearch Topics | /topics/\nLegal Terms Defined | /glossary/\nAbout | /about/", __( 'One per line: Title | URL. The menu shows them in this order.', 'pll-core' ) ),
				'topics_page'       => array( 'text', __( 'Research Topics page (path)', 'pll-core' ), 'topics', __( 'The page that lists every topic, such as "topics" for /topics/.', 'pll-core' ) ),
				'view_all_label'    => array( 'text', __( '"View all topics" link text', 'pll-core' ), 'View all topics' ),
				'nav_label'         => array( 'text', __( 'Navigation label for screen readers', 'pll-core' ), 'Site pages' ),
				'menu_button_label' => array( 'text', __( 'Menu button text (small screens)', 'pll-core' ), 'Menu' ),
				'home_label'        => array( 'text', __( 'First breadcrumb text', 'pll-core' ), 'Home' ),
			),
		),
		'quick_exit'   => array(
			'title'  => __( 'Quick Exit', 'pll-core' ),
			'fields' => array(
				'quick_exit_enabled' => array( 'checkbox', __( 'Show the Quick Exit button', 'pll-core' ), true ),
				'quick_exit_url'     => array( 'url', __( 'Quick Exit goes to', 'pll-core' ), 'https://www.google.com' ),
				'quick_exit_label'   => array( 'text', __( 'Button text', 'pll-core' ), 'Quick Exit' ),
				'quick_exit_hint'    => array( 'text', __( 'Extra text for screen readers', 'pll-core' ), 'leave this site now' ),
			),
		),
		'search'       => array(
			'title'  => __( 'Search', 'pll-core' ),
			'fields' => array(
				'search_enabled'   => array( 'checkbox', __( 'Show the search box in the navigation bar', 'pll-core' ), true ),
				'search_label'     => array( 'text', __( 'Search box label', 'pll-core' ), 'Search this site' ),
				'search_button'    => array( 'text', __( 'Search button text (results page)', 'pll-core' ), 'Search' ),
				'search_title'     => array( 'text', __( 'Results page title', 'pll-core' ), 'Search' ),
				'search_empty'     => array( 'text', __( 'Text when the search box is empty', 'pll-core' ), 'Type a word or phrase to search.' ),
				'search_none'      => array( 'text', __( 'Text when nothing matches (%q is the search)', 'pll-core' ), 'No results for “%q”. Try another word, or use the Research Topics menu.' ),
				'search_one'       => array( 'text', __( 'Text for one result (%q is the search)', 'pll-core' ), '1 result for “%q”.' ),
				'search_many'      => array( 'text', __( 'Text for more results (%n is the number, %q is the search)', 'pll-core' ), '%n results for “%q”.' ),
			),
		),
		'home'         => array(
			'title'  => __( 'Home page', 'pll-core' ),
			'fields' => array(
				'home_headline'     => array( 'lines', __( 'Headline', 'pll-core' ), "Legal Information\nfor [Your State]", __( 'Each line is a separate block of text.', 'pll-core' ) ),
				'home_hero_image'   => array( 'url', __( 'Hero photo (URL)', 'pll-core' ), '', __( 'At least 1600 pixels wide. Upload it in Media, then paste its file URL here.', 'pll-core' ) ),
				'home_hero_text'    => array( 'text', __( 'Text under the headline', 'pll-core' ), 'Free legal information for the public. Start with a topic, or search for a word or phrase.' ),
				'home_hero_button'  => array( 'text', __( 'Hero button text', 'pll-core' ), 'Explore Research Topics', __( 'Leave empty to hide the button.', 'pll-core' ) ),
				'home_hero_button_url' => array( 'text', __( 'Hero button link', 'pll-core' ), '/topics/' ),
				'home_begin_eyebrow' => array( 'text', __( 'Cards section: small label', 'pll-core' ), 'Free legal information', __( 'A small label above the heading. Leave any small label empty to hide it.', 'pll-core' ) ),
				'home_begin_title'  => array( 'text', __( 'Cards section: heading', 'pll-core' ), 'Find a place to begin.' ),
				'home_welcome_eyebrow' => array( 'text', __( 'Welcome card small label', 'pll-core' ), 'Welcome' ),
				'home_welcome_title' => array( 'text', __( 'Welcome card title', 'pll-core' ), 'Start here.' ),
				'home_video_url'    => array( 'url', __( 'Welcome card video (embed URL)', 'pll-core' ), '', __( 'For example: https://www.youtube-nocookie.com/embed/VIDEO-ID', 'pll-core' ) ),
				'home_video_title'  => array( 'text', __( 'Video title (for screen readers)', 'pll-core' ), 'A brief introduction to the People\'s Law Library' ),
				'home_welcome_text' => array( 'html', __( 'Welcome card text', 'pll-core' ), '<p>The People\'s Law Library gives free legal information to the public. Start with a topic, or search for a word or phrase.</p>' ),
				'home_topics_eyebrow' => array( 'text', __( 'Topics card small label', 'pll-core' ), 'Popular topics' ),
				'home_topics_title' => array( 'text', __( 'Topics card title', 'pll-core' ), 'Research Topics' ),
				'home_topic_buttons' => array( 'number', __( 'How many featured topics to show as buttons (A to Z)', 'pll-core' ), 3 ),
				'home_view_all'     => array( 'text', __( '"View all" button text', 'pll-core' ), 'View All Topics' ),
				'home_ask_eyebrow'  => array( 'text', __( 'Ask card small label', 'pll-core' ), 'Library support' ),
				'home_ask_title'    => array( 'text', __( 'Ask card title', 'pll-core' ), 'Ask Us' ),
				'home_ask_text'     => array( 'html', __( 'Ask card text', 'pll-core' ), '<p><strong>[Library name]</strong><br>Phone: [000-000-0000]<br>Email: [name@example.org]</p><p><a href="/about/contact/">Submit a question</a> and a librarian will reply.</p>' ),
				'home_explore_eyebrow' => array( 'text', __( 'Link tiles: small label', 'pll-core' ), 'Tools for your next step' ),
				'home_explore_title' => array( 'text', __( 'Link tiles: heading', 'pll-core' ), 'Explore legal information.' ),
				'home_explore_card_eyebrow' => array( 'text', __( 'Small label on each tile', 'pll-core' ), 'People\'s Law Library' ),
				'home_explore_link' => array( 'text', __( 'Link text on each tile', 'pll-core' ), 'Explore' ),
				'home_explore_cards' => array( 'lines', __( 'Link tiles', 'pll-core' ), "How Do I… | /topics/how-do-i/\nResearch Topics | /topics/\nLegal Terms Defined | /glossary/", __( 'One per line: Title | URL | Image URL. The image is optional. Upload it in Media, then paste its file URL. Leave the box empty to hide the section.', 'pll-core' ) ),
				'home_connect_eyebrow' => array( 'text', __( 'Contact section: small label', 'pll-core' ), 'Contact' ),
				'home_connect_title' => array( 'text', __( 'Contact section: heading', 'pll-core' ), '', __( 'A dark section near the bottom of the home page. Leave the heading empty to hide the section.', 'pll-core' ) ),
				'home_connect_text' => array( 'html', __( 'Contact section text', 'pll-core' ), '', __( 'Leave empty to repeat the Ask card text.', 'pll-core' ) ),
				'home_connect_image' => array( 'url', __( 'Contact section photo (URL)', 'pll-core' ), '' ),
				'home_connect_image_alt' => array( 'text', __( 'Contact section photo description (alt text)', 'pll-core' ), '' ),
			),
		),
		'sidebar'      => array(
			'title'  => __( 'Left sidebar', 'pll-core' ),
			'intro'  => __( 'Related Pages come from each page\'s People\'s Law Library box.', 'pll-core' ),
			'fields' => array(
				'sidebar_enabled'    => array( 'checkbox', __( 'Show the sidebar', 'pll-core' ), true ),
				'sidebar_label'      => array( 'text', __( 'Sidebar label for screen readers', 'pll-core' ), 'More help' ),
				'ask_enabled'        => array( 'checkbox', __( 'Show Ask a Librarian', 'pll-core' ), true ),
				'ask_title'          => array( 'text', __( 'Ask a Librarian title', 'pll-core' ), 'Ask a Librarian' ),
				'ask_text'           => array( 'html', __( 'Ask a Librarian text', 'pll-core' ), '<p><a href="/about/contact/">Submit a general question form</a> and a reference librarian will follow up.</p>' ),
				'related_title'      => array( 'text', __( 'Related Pages title', 'pll-core' ), 'Related Pages' ),
				'disclaimer_enabled' => array( 'checkbox', __( 'Show the disclaimer', 'pll-core' ), true ),
				'disclaimer_title'   => array( 'text', __( 'Disclaimer title', 'pll-core' ), 'Disclaimer' ),
				'disclaimer_text'    => array( 'html', __( 'Disclaimer text', 'pll-core' ), '<p>The information in the People\'s Law Library is for informational purposes only. <strong>Nothing on this website is legal advice.</strong> The law is complicated and many parts of the law change often. Consider talking to a lawyer. For more information about how to find a lawyer, including free and low-cost options, see the <a href="/topics/how-do-i/finding-a-lawyer/">Find a Lawyer page</a>.</p>' ),
			),
		),
		'subpages'     => array(
			'title'  => __( '"In this section" lists', 'pll-core' ),
			'intro'  => __( 'Topic pages list their sub-pages, A to Z. A sub-page with its own sub-pages becomes a group that opens and closes.', 'pll-core' ),
			'fields' => array(
				'subpages_heading'        => array( 'text', __( 'Heading', 'pll-core' ), 'In this section' ),
				'subpages_overview_label' => array( 'text', __( 'Label before the first link in a group', 'pll-core' ), 'Overview:' ),
				'subpages_open'           => array( 'checkbox', __( 'Open every group when the page loads', 'pll-core' ), false ),
			),
		),
		'page_details' => array(
			'title'  => __( 'Page details bar', 'pll-core' ),
			'fields' => array(
				'details_enabled'    => array( 'checkbox', __( 'Show the page details bar', 'pll-core' ), true ),
				'details_updated'    => array( 'text', __( '"Last updated" label', 'pll-core' ), 'Last Updated:' ),
				'details_date_format' => array( 'text', __( 'Date format', 'pll-core' ), 'F j, Y', __( 'A PHP date format. "F j, Y" shows December 3, 2026.', 'pll-core' ) ),
				'details_show_url'   => array( 'checkbox', __( 'Show the page URL', 'pll-core' ), true ),
				'details_url_label'  => array( 'text', __( 'URL label', 'pll-core' ), 'URL:' ),
				'details_show_print' => array( 'checkbox', __( 'Show the Print Page button', 'pll-core' ), true ),
				'details_print_label' => array( 'text', __( 'Print button text', 'pll-core' ), 'Print Page' ),
			),
		),
		'glossary'     => array(
			'title'  => __( 'Glossary', 'pll-core' ),
			'intro'  => __( 'Add and edit terms under Legal Terms in the admin menu. The glossary page shows them A to Z.', 'pll-core' ),
			'fields' => array(
				'glossary_intro'    => array( 'html', __( 'Text above the glossary', 'pll-core' ), '<p>These definitions explain legal words in plain language. They are not legal advice.</p>' ),
				'glossary_see_also' => array( 'text', __( '"See also" text', 'pll-core' ), 'See also:' ),
			),
		),
		'footer'       => array(
			'title'  => __( 'Footer', 'pll-core' ),
			'fields' => array(
				'footer_unit'     => array( 'text', __( 'Organization name', 'pll-core' ), '[Organization name]' ),
				'footer_unit_url' => array( 'url', __( 'Organization website', 'pll-core' ), '' ),
				'footer_address'  => array( 'lines', __( 'Address', 'pll-core' ), "[Street address]\n[City, State ZIP]" ),
				'footer_email'    => array( 'text', __( 'Email', 'pll-core' ), '' ),
				'footer_phone'    => array( 'text', __( 'Phone', 'pll-core' ), '' ),
				'footer_image'    => array( 'url', __( 'Photo behind the address (URL)', 'pll-core' ), '', __( 'Optional. At least 1600 pixels wide.', 'pll-core' ) ),
				'footer_lines'    => array( 'html', __( 'Notices', 'pll-core' ), '<p>Built with the <a href="https://github.com/briannarimm/pll-static-pub">People\'s Law Library template</a>. Code: MIT License. Content: CC0 1.0.</p>', __( 'Each paragraph is one line.', 'pll-core' ) ),
				'footer_links'    => array( 'links', __( 'Footer links', 'pll-core' ), '', __( 'One per line: Title | URL. They show A to Z.', 'pll-core' ) ),
			),
		),
	);
}

/**
 * Flat list of field definitions: key => [type, label, default, help].
 *
 * @return array<string, array>
 */
function pll_settings_fields() {
	static $fields = null;
	if ( null === $fields ) {
		$fields = array();
		foreach ( pll_settings_schema() as $section ) {
			foreach ( $section['fields'] as $key => $def ) {
				$fields[ $key ] = $def + array( 3 => '' );
			}
		}
	}
	return $fields;
}

/**
 * Get one setting, or its default.
 *
 * @param string $key Setting name.
 * @return mixed
 */
function pll_setting( $key ) {
	$saved = get_option( 'pll_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$fields = pll_settings_fields();
	if ( array_key_exists( $key, $saved ) ) {
		return $saved[ $key ];
	}
	return isset( $fields[ $key ] ) ? $fields[ $key ][2] : '';
}

/**
 * Clean submitted or imported settings.
 *
 * @param array $input Raw values.
 * @param bool  $partial True to keep saved values for keys that are missing (import). False for the settings form, where a missing checkbox means "off".
 * @return array
 */
function pll_sanitize_settings( $input, $partial = false ) {
	$input  = is_array( $input ) ? $input : array();
	$out    = $partial ? (array) get_option( 'pll_settings', array() ) : array();
	foreach ( pll_settings_fields() as $key => $def ) {
		$type = $def[0];
		if ( ! array_key_exists( $key, $input ) ) {
			if ( ! $partial && 'checkbox' === $type ) {
				$out[ $key ] = false;
			}
			continue;
		}
		$value = $input[ $key ];
		switch ( $type ) {
			case 'checkbox':
				$out[ $key ] = ! empty( $value ) && 'false' !== $value;
				break;
			case 'number':
				$out[ $key ] = max( 0, (int) $value );
				break;
			case 'url':
				$out[ $key ] = esc_url_raw( trim( (string) $value ) );
				break;
			case 'html':
				$out[ $key ] = wp_kses_post( (string) $value );
				break;
			case 'lines':
			case 'links':
				if ( is_array( $value ) ) {
					$lines = array();
					foreach ( $value as $line ) {
						$lines[] = is_array( $line ) ? trim( ( $line['title'] ?? '' ) . ' | ' . ( $line['url'] ?? '' ) ) : (string) $line;
					}
					$value = implode( "\n", $lines );
				}
				$out[ $key ] = sanitize_textarea_field( (string) $value );
				break;
			default:
				$out[ $key ] = sanitize_text_field( (string) $value );
		}
	}
	return $out;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'pll_settings_group',
			'pll_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $input ) {
					return pll_sanitize_settings( $input, false );
				},
				'default'           => array(),
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'People\'s Law Library', 'pll-core' ),
			__( 'People\'s Law Library', 'pll-core' ),
			'manage_options',
			'pll-settings',
			'pll_render_settings_page'
		);
	}
);

/**
 * The settings page.
 */
function pll_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'People\'s Law Library settings', 'pll-core' ) . '</h1>';
	echo '<p>' . esc_html__( 'In text boxes marked HTML, you can use simple HTML such as <strong>, <br>, and <a href="">. A link that starts with "/" goes to a page on this site.', 'pll-core' ) . '</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'pll_settings_group' );
	foreach ( pll_settings_schema() as $section_id => $section ) {
		echo '<h2 id="pll-' . esc_attr( $section_id ) . '">' . esc_html( $section['title'] ) . '</h2>';
		if ( ! empty( $section['intro'] ) ) {
			echo '<p>' . esc_html( $section['intro'] ) . '</p>';
		}
		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $section['fields'] as $key => $def ) {
			list( $type, $label ) = $def;
			$help  = isset( $def[3] ) ? $def[3] : '';
			$value = pll_setting( $key );
			$id    = 'pll-' . $key;
			$name  = 'pll_settings[' . $key . ']';
			$desc  = $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '';
			echo '<tr><th scope="row">';
			if ( 'checkbox' !== $type ) {
				echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
			} else {
				echo esc_html( $label );
			}
			echo '</th><td>';
			switch ( $type ) {
				case 'checkbox':
					echo '<label for="' . esc_attr( $id ) . '"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( (bool) $value, true, false ) . $desc . '> ' . esc_html__( 'Yes', 'pll-core' ) . '</label>';
					break;
				case 'html':
				case 'lines':
				case 'links':
					$rows = 'html' === $type ? 5 : 4;
					echo '<textarea class="large-text code" rows="' . (int) $rows . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $desc . '>' . esc_textarea( (string) $value ) . '</textarea>';
					if ( 'html' === $type ) {
						echo '<p class="description">' . esc_html__( 'HTML', 'pll-core' ) . '</p>';
					}
					break;
				case 'number':
					echo '<input type="number" min="0" class="small-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '"' . $desc . '>';
					break;
				default:
					echo '<input type="' . ( 'url' === $type ? 'url' : 'text' ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '"' . $desc . '>';
			}
			if ( $help ) {
				echo '<p class="description" id="' . esc_attr( $id ) . '-help">' . esc_html( $help ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	submit_button();
	echo '</form></div>';
}

add_filter(
	'plugin_action_links_' . plugin_basename( PLL_CORE_FILE ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=pll-settings' ) ) . '">' . esc_html__( 'Settings', 'pll-core' ) . '</a>' );
		return $links;
	}
);
