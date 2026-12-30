<?php
/**
 * Theme setup and asset registration for Altigen Digital.
 *
 * @package Altigen_Digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALTIGEN_DIGITAL_VERSION', '1.0.0' );

/**
 * Returns the URL for a theme asset path.
 *
 * @param string $relative_path Path relative to the theme root directory.
 * @return string Full URL to the asset.
 */
function altigen_digital_asset_url( $relative_path ) {
	return get_template_directory_uri() . '/' . ltrim( $relative_path, '/' );
}

/**
 * Returns a cache-busting version string using file modification time when available.
 *
 * @param string $relative_path Path relative to the theme root directory.
 * @return string Version string.
 */
function altigen_digital_asset_version( $relative_path ) {
	$full_path = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	if ( file_exists( $full_path ) ) {
		return (string) filemtime( $full_path );
	}
	return ALTIGEN_DIGITAL_VERSION;
}

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function altigen_digital_setup() {
	load_theme_textdomain( 'altigen-digital', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'utility' => __( 'Header Utility Menu', 'altigen-digital' ),
			'primary' => __( 'Primary Navigation Menu', 'altigen-digital' ),
		)
	);
}
add_action( 'after_setup_theme', 'altigen_digital_setup' );

/**
 * Adds preconnect hints for Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type Hint relation type.
 * @return array Filtered URLs.
 */
function altigen_digital_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'altigen_digital_resource_hints', 10, 2 );

/**
 * Returns true when rendering the Schools page template.
 *
 * @return bool
 */
function altigen_digital_is_schools_page() {
	return is_page_template( 'page-schools.php' ) || is_page( 'schools' );
}

/**
 * Enqueues theme fonts, stylesheets, and scripts.
 */
function altigen_digital_enqueue_assets() {
	wp_enqueue_style(
		'altigen-digital-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'altigen-digital-style',
		get_stylesheet_uri(),
		array(),
		altigen_digital_asset_version( 'style.css' )
	);

	wp_enqueue_style(
		'altigen-digital-header-footer',
		altigen_digital_asset_url( 'css/header-footer.css' ),
		array( 'altigen-digital-fonts', 'altigen-digital-style' ),
		altigen_digital_asset_version( 'css/header-footer.css' )
	);

	wp_enqueue_style(
		'altigen-digital-components',
		altigen_digital_asset_url( 'css/components.css' ),
		array( 'altigen-digital-header-footer' ),
		altigen_digital_asset_version( 'css/components.css' )
	);

	wp_enqueue_script(
		'altigen-digital-header-footer',
		altigen_digital_asset_url( 'js/header-footer.js' ),
		array(),
		altigen_digital_asset_version( 'js/header-footer.js' ),
		true
	);

	if ( is_front_page() ) {
		wp_enqueue_style(
			'altigen-digital-homepage',
			altigen_digital_asset_url( 'css/homepage.css' ),
			array( 'altigen-digital-components' ),
			altigen_digital_asset_version( 'css/homepage.css' )
		);

		wp_enqueue_script(
			'altigen-digital-hero-video',
			altigen_digital_asset_url( 'js/hero-video.js' ),
			array(),
			altigen_digital_asset_version( 'js/hero-video.js' ),
			true
		);
	} elseif ( altigen_digital_is_schools_page() ) {
		wp_enqueue_style(
			'altigen-digital-schools',
			altigen_digital_asset_url( 'css/schools.css' ),
			array( 'altigen-digital-components' ),
			altigen_digital_asset_version( 'css/schools.css' )
		);

		wp_enqueue_script(
			'altigen-digital-hero-video',
			altigen_digital_asset_url( 'js/hero-video.js' ),
			array(),
			altigen_digital_asset_version( 'js/hero-video.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'altigen_digital_enqueue_assets' );

/**
 * Outputs theme favicon links when no custom Site Icon is configured in WordPress.
 */
function altigen_digital_favicon_tags() {
	if ( has_site_icon() ) {
		return;
	}
	?>
	<link rel="icon" href="<?php echo esc_url( altigen_digital_asset_url( 'assets/favicon/favicon.ico' ) ); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( altigen_digital_asset_url( 'assets/favicon/favicon-32x32.png' ) ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( altigen_digital_asset_url( 'assets/favicon/favicon-16x16.png' ) ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( altigen_digital_asset_url( 'assets/favicon/apple-touch-icon.png' ) ); ?>">
	<?php
}
add_action( 'wp_head', 'altigen_digital_favicon_tags', 5 );
