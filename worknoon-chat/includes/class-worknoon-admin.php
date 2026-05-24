<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Worknoon_Admin {
    public static function init() {
        add_menu_page(
            'Worknoon Chat',
            'Worknoon Chat',
            'manage_options',
            'worknoon-chat',
            [ __CLASS__, 'settings_page' ],
            'dashicons-format-chat',
            30
        );

        add_submenu_page(
            'worknoon-chat',
            'Chat Sessions',
            'Chat Sessions',
            'manage_options',
            'edit.php?post_type=wn_chat_session'
        );

        add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
    }

    public static function register_settings() {
        register_setting( 'worknoon_chat_settings', 'worknoon_api_url' );
        register_setting( 'worknoon_chat_settings', 'worknoon_socket_url' );
        register_setting( 'worknoon_chat_settings', 'worknoon_widget_enabled' );
        register_setting( 'worknoon_chat_settings', 'worknoon_widget_position' );
    }

    public static function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) return;

        if ( isset( $_POST['worknoon_save'] ) ) {
            check_admin_referer( 'worknoon_settings' );
            update_option( 'worknoon_api_url', sanitize_url( $_POST['worknoon_api_url'] ) );
            update_option( 'worknoon_socket_url', sanitize_url( $_POST['worknoon_socket_url'] ) );
            update_option( 'worknoon_widget_enabled', isset( $_POST['worknoon_widget_enabled'] ) ? '1' : '0' );
            update_option( 'worknoon_widget_position', sanitize_text_field( $_POST['worknoon_widget_position'] ) );
            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }

        $api_url    = get_option( 'worknoon_api_url', 'http://localhost:5000/api' );
        $socket_url = get_option( 'worknoon_socket_url', 'http://localhost:5000' );
        $enabled    = get_option( 'worknoon_widget_enabled', '1' );
        $position   = get_option( 'worknoon_widget_position', 'bottom-right' );

        // Test API connection
        $response   = wp_remote_get( $api_url . '/health', [ 'timeout' => 5 ] );
        $connected  = ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200;
        ?>
        <div class="wrap">
            <h1>⚡ Worknoon Chat Settings</h1>

            <div style="background:#fff;padding:20px;border-radius:8px;margin:20px 0;border:1px solid #ddd;">
                <h2>API Status</h2>
                <p>
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?php echo $connected ? '#22c55e' : '#ef4444'; ?>;margin-right:8px;"></span>
                    <?php echo $connected ? '✅ Connected to Worknoon Chat API' : '❌ Cannot reach API — make sure backend is running'; ?>
                </p>
            </div>

            <form method="post">
                <?php wp_nonce_field( 'worknoon_settings' ); ?>
                <table class="form-table">
                    <tr>
                        <th>API URL</th>
                        <td><input type="url" name="worknoon_api_url" value="<?php echo esc_attr( $api_url ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>Socket URL</th>
                        <td><input type="url" name="worknoon_socket_url" value="<?php echo esc_attr( $socket_url ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th>Floating Widget</th>
                        <td><label><input type="checkbox" name="worknoon_widget_enabled" <?php checked( $enabled, '1' ); ?> /> Enable floating chat widget on all pages</label></td>
                    </tr>
                    <tr>
                        <th>Widget Position</th>
                        <td>
                            <select name="worknoon_widget_position">
                                <option value="bottom-right" <?php selected( $position, 'bottom-right' ); ?>>Bottom Right</option>
                                <option value="bottom-left" <?php selected( $position, 'bottom-left' ); ?>>Bottom Left</option>
                            </select>
                        </td>
                    </tr>
                </table>

                <h2>Shortcode Usage</h2>
                <p>Use this shortcode on any page or post:</p>
                <code>[worknoon_chat title="Chat with Support"]</code><br><br>
                <p>With WooCommerce order context:</p>
                <code>[worknoon_chat title="Order Support" order_id="123" product_id="456"]</code>

                <p class="submit">
                    <input type="submit" name="worknoon_save" class="button-primary" value="Save Settings" />
                </p>
            </form>
        </div>
        <?php
    }
}
