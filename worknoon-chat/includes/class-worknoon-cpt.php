<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Worknoon_CPT {
    public static function init() {
        add_action( 'init', [ __CLASS__, 'register_chat_session_cpt' ] );
    }

    public static function register_chat_session_cpt() {
        $labels = [
            'name'               => 'Chat Sessions',
            'singular_name'      => 'Chat Session',
            'menu_name'          => 'Chat Sessions',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Chat Session',
            'edit_item'          => 'Edit Chat Session',
            'new_item'           => 'New Chat Session',
            'view_item'          => 'View Chat Session',
            'search_items'       => 'Search Chat Sessions',
            'not_found'          => 'No chat sessions found',
            'not_found_in_trash' => 'No chat sessions found in trash',
        ];

        $args = [
            'labels'              => $labels,
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => false,
            'show_in_rest'        => true,
            'capability_type'     => 'post',
            'hierarchical'        => false,
            'supports'            => [ 'title', 'custom-fields' ],
            'menu_icon'           => 'dashicons-format-chat',
        ];

        register_post_type( 'wn_chat_session', $args );

        // Register meta fields
        register_post_meta( 'wn_chat_session', 'conversation_id', [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
        ]);

        register_post_meta( 'wn_chat_session', 'order_id', [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
        ]);

        register_post_meta( 'wn_chat_session', 'product_id', [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
        ]);

        register_post_meta( 'wn_chat_session', 'wp_user_id', [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'integer',
        ]);
    }
}
