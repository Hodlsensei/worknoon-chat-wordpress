<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Worknoon_API {
    public static function init() {
        register_rest_route( 'worknoon/v1', '/status', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'get_status' ],
            'permission_callback' => '__return_true',
        ]);

        register_rest_route( 'worknoon/v1', '/session', [
            'methods'             => 'POST',
            'callback'            => [ __CLASS__, 'create_session' ],
            'permission_callback' => [ __CLASS__, 'is_logged_in' ],
        ]);

        register_rest_route( 'worknoon/v1', '/sessions', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'get_sessions' ],
            'permission_callback' => [ __CLASS__, 'is_logged_in' ],
        ]);

        register_rest_route( 'worknoon/v1', '/proxy/conversations', [
            'methods'             => 'GET',
            'callback'            => [ __CLASS__, 'proxy_conversations' ],
            'permission_callback' => [ __CLASS__, 'is_logged_in' ],
        ]);
    }

    public static function is_logged_in() {
        return is_user_logged_in();
    }

    public static function get_status( $request ) {
        $api_url = get_option( 'worknoon_api_url', 'http://localhost:5000/api' );
        $response = wp_remote_get( $api_url . '/health' );

        if ( is_wp_error( $response ) ) {
            return new WP_REST_Response([
                'status'  => 'offline',
                'message' => 'Cannot reach Worknoon Chat API',
            ], 200 );
        }

        return new WP_REST_Response([
            'status'     => 'online',
            'plugin'     => 'Worknoon Chat',
            'version'    => WORKNOON_CHAT_VERSION,
            'api_url'    => $api_url,
        ], 200 );
    }

    public static function create_session( $request ) {
        $params     = $request->get_json_params();
        $user_id    = get_current_user_id();
        $order_id   = sanitize_text_field( $params['order_id'] ?? '' );
        $product_id = sanitize_text_field( $params['product_id'] ?? '' );
        $title      = sanitize_text_field( $params['title'] ?? 'Chat Session' );

        $post_id = wp_insert_post([
            'post_type'   => 'wn_chat_session',
            'post_title'  => $title,
            'post_status' => 'publish',
            'meta_input'  => [
                'wp_user_id' => $user_id,
                'order_id'   => $order_id,
                'product_id' => $product_id,
            ],
        ]);

        if ( is_wp_error( $post_id ) ) {
            return new WP_Error( 'session_error', 'Could not create session', [ 'status' => 500 ] );
        }

        return new WP_REST_Response([
            'success'    => true,
            'session_id' => $post_id,
            'order_id'   => $order_id,
            'product_id' => $product_id,
        ], 201 );
    }

    public static function get_sessions( $request ) {
        $user_id = get_current_user_id();
        $posts   = get_posts([
            'post_type'  => 'wn_chat_session',
            'meta_query' => [[
                'key'   => 'wp_user_id',
                'value' => $user_id,
            ]],
            'numberposts' => 20,
        ]);

        $sessions = array_map( function( $post ) {
            return [
                'id'             => $post->ID,
                'title'          => $post->post_title,
                'conversation_id'=> get_post_meta( $post->ID, 'conversation_id', true ),
                'order_id'       => get_post_meta( $post->ID, 'order_id', true ),
                'product_id'     => get_post_meta( $post->ID, 'product_id', true ),
                'created_at'     => $post->post_date,
            ];
        }, $posts );

        return new WP_REST_Response([ 'success' => true, 'sessions' => $sessions ], 200 );
    }

    public static function proxy_conversations( $request ) {
        $token    = $request->get_header( 'X-WN-Token' );
        $api_url  = get_option( 'worknoon_api_url', 'http://localhost:5000/api' );

        $response = wp_remote_get( $api_url . '/conversations', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json',
            ],
        ]);

        if ( is_wp_error( $response ) ) {
            return new WP_Error( 'proxy_error', 'Failed to reach chat API', [ 'status' => 502 ] );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        return new WP_REST_Response( $body, wp_remote_retrieve_response_code( $response ) );
    }
}
