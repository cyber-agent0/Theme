<?php
// Theme setup and asset enqueue
function themepro_setup() {
    load_theme_textdomain( 'theme-pro', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery' ) );
    add_theme_support( 'woocommerce' ); // enable WooCommerce support
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'theme-pro' ),
        'footer'  => __( 'Footer Menu', 'theme-pro' ),
    ) );
    add_image_size( 'product-grid', 600, 600, true );
}
add_action( 'after_setup_theme', 'themepro_setup' );

// Enqueue styles and scripts
function themepro_assets() {
    // Google Fonts: Poppins and Inter
    wp_enqueue_style( 'themepro-googlefonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Poppins:wght@400;600&display=swap', array(), null );
    wp_enqueue_style( 'themepro-main', get_theme_file_uri( '/assets/css/main.css' ), array(), '1.0.0' );
    // Swiper for carousels (optional)
    wp_enqueue_style( 'swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', array(), '8.0' );
    wp_enqueue_script( 'swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', array(), '8.0', true );
    wp_enqueue_script( 'themepro-main', get_theme_file_uri( '/assets/js/main.js' ), array( 'jquery' ), '1.0.0', true );
    // Chart.js for admin analytics
    wp_enqueue_script( 'chartjs', 'https://cdn.jsdelivr.net/npm/chart.js', array(), '4.0', true );
}
add_action( 'wp_enqueue_scripts', 'themepro_assets' );
add_action( 'admin_enqueue_scripts', 'themepro_assets' );

// Include admin dashboard helper
require_once get_template_directory() . '/inc/admin-dashboard.php';

// Register widget area for footer newsletter or other widgets
function themepro_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Column 4', 'theme-pro' ),
        'id'            => 'footer-col-4',
        'description'   => __( 'Right-most footer column (newsletter)', 'theme-pro' ),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'themepro_widgets_init' );

// AJAX endpoint stub for live search suggestions
add_action( 'wp_ajax_themepro_search_suggest', 'themepro_search_suggest' );
add_action( 'wp_ajax_nopriv_themepro_search_suggest', 'themepro_search_suggest' );
function themepro_search_suggest() {
    $q = isset($_GET['q']) ? sanitize_text_field($_GET['q']) : '';
    $results = array();
    if ( function_exists('wc_get_products') && $q ) {
        $products = wc_get_products( array( 'limit' => 5, 'search' => $q ) );
        foreach ( $products as $p ) {
            $results[] = array(
                'id' => $p->get_id(),
                'title' => $p->get_name(),
                'price' => wc_price($p->get_price()),
                'link' => get_permalink( $p->get_id() ),
                'image' => get_the_post_thumbnail_url( $p->get_id(), 'thumbnail' )
            );
        }
    }
    wp_send_json_success( $results );
}