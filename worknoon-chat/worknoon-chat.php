<?php
/**
 * Plugin Name: Worknoon Chat
 * Plugin URI:  https://github.com/Hodlsensei/worknoon-chat-wordpress
 * Description: Real-time chat widget for Worknoon eCommerce platform. Integrates with the Worknoon Chat backend via REST API.
 * Version:     1.0.0
 * Author:      Worknoon
 * License:     GPL2
 * Text Domain: worknoon-chat
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'WORKNOON_CHAT_VERSION', '1.0.0' );
define( 'WORKNOON_CHAT_PATH', plugin_dir_path( __FILE__ ) );
define( 'WORKNOON_CHAT_URL', plugin_dir_url( __FILE__ ) );
define( 'WORKNOON_CHAT_API', get_option( 'worknoon_api_url', 'http://localhost:5000/api' ) );

// Load modules
require_once WORKNOON_CHAT_PATH . 'includes/class-worknoon-cpt.php';
require_once WORKNOON_CHAT_PATH . 'includes/class-worknoon-api.php';
require_once WORKNOON_CHAT_PATH . 'includes/class-worknoon-shortcode.php';
require_once WORKNOON_CHAT_PATH . 'includes/class-worknoon-admin.php';
require_once WORKNOON_CHAT_PATH . 'includes/class-worknoon-widget.php';

// Activation
register_activation_hook( __FILE__, 'worknoon_chat_activate' );
function worknoon_chat_activate() {
    add_option( 'worknoon_api_url', 'http://localhost:5000/api' );
    add_option( 'worknoon_socket_url', 'http://localhost:5000' );
    flush_rewrite_rules();
}

// Deactivation
register_deactivation_hook( __FILE__, 'worknoon_chat_deactivate' );
function worknoon_chat_deactivate() {
    flush_rewrite_rules();
}

// Init all modules
add_action( 'init', function() {
    Worknoon_CPT::init();
    Worknoon_Shortcode::init();
    Worknoon_Widget::init();
});

add_action( 'rest_api_init', function() {
    Worknoon_API::init();
});

add_action( 'admin_menu', function() {
    Worknoon_Admin::init();
});

// Enqueue frontend assets
add_action( 'wp_enqueue_scripts', 'worknoon_enqueue_assets' );
function worknoon_enqueue_assets() {
    wp_enqueue_style(
        'worknoon-chat',
        WORKNOON_CHAT_URL . 'assets/chat.css',
        [],
        WORKNOON_CHAT_VERSION
    );

    wp_enqueue_script(
        'socket-io',
        'https://cdn.socket.io/4.7.5/socket.io.min.js',
        [],
        '4.7.5',
        true
    );

    wp_enqueue_script(
        'worknoon-chat',
        WORKNOON_CHAT_URL . 'assets/chat.js',
        [ 'socket-io' ],
        WORKNOON_CHAT_VERSION,
        true
    );

    wp_localize_script( 'worknoon-chat', 'worknoonConfig', [
        'apiUrl'    => get_option( 'worknoon_api_url', 'http://localhost:5000/api' ),
        'socketUrl' => get_option( 'worknoon_socket_url', 'http://localhost:5000' ),
        'nonce'     => wp_create_nonce( 'worknoon_nonce' ),
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'isLoggedIn'=> is_user_logged_in() ? 'true' : 'false',
        'userId'    => get_current_user_id(),
    ]);
}
