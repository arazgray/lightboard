<?php
defined( 'ABSPATH' ) || exit;

function lightboard_setup() {
    load_theme_textdomain( 'lightboard', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );

}
add_action( 'after_setup_theme', 'lightboard_setup' );

function lightboard_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    $uri = get_template_directory_uri() . '/';
    $dependencies = array();
    wp_enqueue_style( 'lightboard-bootstrap', $uri . 'css/bootstrap.min.css', $dependencies, $version );
    $dependencies = array( 'lightboard-bootstrap' );
    wp_enqueue_style( 'lightboard-bootstrap-theme', $uri . 'css/bootstrap-theme.min.css', $dependencies, $version );
    $dependencies = array( 'lightboard-bootstrap-theme' );
    wp_enqueue_style( 'lightboard-font-awesome', $uri . 'css/font-awesome.min.css', $dependencies, $version );
    $dependencies = array( 'lightboard-font-awesome' );
    wp_enqueue_style( 'lightboard', $uri . 'style.css', $dependencies, $version );
    wp_add_inline_style( 'lightboard', '@media(max-width:767px){.jumbotron a,.jumbotron p{max-width:100%}}' );
    if ( ! is_rtl() ) {
        wp_add_inline_style( 'lightboard', 'article,.bar p,.bar ol li{direction:ltr;text-align:left}' );
    }

    if ( is_child_theme() ) {
        wp_enqueue_style( 'lightboard-child', get_stylesheet_uri(), array( 'lightboard' ), wp_get_theme()->get( 'Version' ) );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'lightboard_assets' );

function lightboard_head() {
    if ( ! has_site_icon() && is_file( get_theme_file_path( 'favicon.ico' ) ) ) {
        printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'favicon.ico' ) ) );
    }
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }

    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'lightboard_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'lightboard_head', 5 );

function lightboard_widgets() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'lightboard' ),
        'id'            => 'sidebar',
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '',
        'after_title'   => '',
    ) );
}
add_action( 'widgets_init', 'lightboard_widgets' );
