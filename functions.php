<?php
/**
 * Twenty Twenty-Four functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Twenty Twenty-Four
 * @since Twenty Twenty-Four 1.0
 */

/**
 * Register block styles.
 */
if ( ! function_exists( 'twentytwentyfour_block_styles' ) ) :
	function twentytwentyfour_block_styles() {

		register_block_style(
			'core/details',
			array(
				'name'         => 'arrow-icon-details',
				'label'        => __( 'Arrow icon', 'twentytwentyfour' ),
				'inline_style' => '
				.is-style-arrow-icon-details {
					padding-top: var(--wp--preset--spacing--10);
					padding-bottom: var(--wp--preset--spacing--10);
				}

				.is-style-arrow-icon-details summary {
					list-style-type: "\2193\00a0\00a0\00a0";
				}

				.is-style-arrow-icon-details[open]>summary {
					list-style-type: "\2192\00a0\00a0\00a0";
				}',
			)
		);

		register_block_style(
			'core/post-terms',
			array(
				'name'         => 'pill',
				'label'        => __( 'Pill', 'twentytwentyfour' ),
				'inline_style' => '
				.is-style-pill a,
				.is-style-pill span:not([class], [data-rich-text-placeholder]) {
					display: inline-block;
					background-color: var(--wp--preset--color--base-2);
					padding: 0.375rem 0.875rem;
					border-radius: var(--wp--preset--spacing--20);
				}

				.is-style-pill a:hover {
					background-color: var(--wp--preset--color--contrast-3);
				}',
			)
		);

		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'twentytwentyfour' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);

		register_block_style(
			'core/navigation-link',
			array(
				'name'         => 'arrow-link',
				'label'        => __( 'With arrow', 'twentytwentyfour' ),
				'inline_style' => '
				.is-style-arrow-link .wp-block-navigation-item__label:after {
					content: "\2197";
					padding-inline-start: 0.25rem;
					vertical-align: middle;
					text-decoration: none;
					display: inline-block;
				}',
			)
		);

		register_block_style(
			'core/heading',
			array(
				'name'         => 'asterisk',
				'label'        => __( 'With asterisk', 'twentytwentyfour' ),
				'inline_style' => "
				.is-style-asterisk:before {
					content: '';
					width: 1.5rem;
					height: 3rem;
					background: var(--wp--preset--color--contrast-2, currentColor);
					clip-path: path('M11.93.684v8.039l5.633-5.633 1.216 1.23-5.66 5.66h8.04v1.737H13.2l5.701 5.701-1.23 1.23-5.742-5.742V21h-1.737v-8.094l-5.77 5.77-1.23-1.217 5.743-5.742H.842V9.98h8.162l-5.701-5.7 1.23-1.231 5.66 5.66V.684h1.737Z');
					display: block;
				}

				.is-style-asterisk:empty:before { content: none; }
				.is-style-asterisk:-moz-only-whitespace:before { content: none; }
				.is-style-asterisk.has-text-align-center:before { margin: 0 auto; }
				.is-style-asterisk.has-text-align-right:before { margin-left: auto; }
				.rtl .is-style-asterisk.has-text-align-left:before { margin-right: auto; }",
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfour_block_styles' );

/**
 * Enqueue block stylesheets.
 */
if ( ! function_exists( 'twentytwentyfour_block_stylesheets' ) ) :
	function twentytwentyfour_block_stylesheets() {
		wp_enqueue_block_style(
			'core/button',
			array(
				'handle' => 'twentytwentyfour-button-style-outline',
				'src'    => get_parent_theme_file_uri( 'assets/css/button-outline.css' ),
				'ver'    => wp_get_theme( get_template() )->get( 'Version' ),
				'path'   => get_parent_theme_file_path( 'assets/css/button-outline.css' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfour_block_stylesheets' );

/**
 * Register pattern categories.
 */
if ( ! function_exists( 'twentytwentyfour_pattern_categories' ) ) :
	function twentytwentyfour_pattern_categories() {
		register_block_pattern_category(
			'twentytwentyfour_page',
			array(
				'label'       => _x( 'Pages', 'Block pattern category', 'twentytwentyfour' ),
				'description' => __( 'A collection of full page layouts.', 'twentytwentyfour' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfour_pattern_categories' );

/**
 * Theme Customizer
 */
function mytheme_customize_register($wp_customize) {
    // --- Background Color ---
    $wp_customize->add_section('mytheme_colors', array(
        'title' => __('Theme Colors', 'mytheme'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('background_color', array(
        'default' => '#ffffff',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'background_color_control', array(
        'label' => __('Background Color', 'mytheme'),
        'section' => 'mytheme_colors',
        'settings' => 'background_color',
    )));

    // --- Logo Upload ---
    $wp_customize->add_setting('mytheme_logo', array(
        'transport' => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'mytheme_logo_control', array(
        'label' => __('Upload Logo', 'mytheme'),
        'section' => 'title_tagline',
        'settings' => 'mytheme_logo',
    )));

    // --- Site Title Color ---
    $wp_customize->add_setting('mytheme_site_title_color', array(
        'default' => '#000000',
        'transport' => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'mytheme_site_title_color_control', array(
        'label' => __('Site Title Color', 'mytheme'),
        'section' => 'colors',
        'settings' => 'mytheme_site_title_color',
    )));

    // --- Footer Text ---
    $wp_customize->add_setting('mytheme_footer_text', array(
        'default' => '© 2025 My Website',
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    $wp_customize->add_control('mytheme_footer_text_control', array(
        'label' => __('Footer Text', 'mytheme'),
        'section' => 'title_tagline',
        'type' => 'text',
        'settings' => 'mytheme_footer_text',
    ));
}
add_action('customize_register', 'mytheme_customize_register');

/**
 * Add custom styles to wp_head
 */
function mytheme_customize_css() {
    ?>
    <style type="text/css">
        body {
            background-color: <?php echo get_theme_mod('background_color', '#ffffff'); ?>;
        }
        .site-title {
            color: <?php echo get_theme_mod('mytheme_site_title_color', '#000000'); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'mytheme_customize_css');

/**
 * Enqueue Customizer Live Preview Script
 */
function mytheme_customizer_live_preview() {
    wp_enqueue_script(
        'mytheme-customizer',
        get_template_directory_uri() . '/assets/js/customizer.js',
        array('jquery', 'customize-preview'),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('customize_preview_init', 'mytheme_customizer_live_preview');
