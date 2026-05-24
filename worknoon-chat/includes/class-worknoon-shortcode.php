<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Worknoon_Shortcode {
    public static function init() {
        add_shortcode( 'worknoon_chat', [ __CLASS__, 'render' ] );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts([
            'title'      => 'Chat with Support',
            'order_id'   => '',
            'product_id' => '',
            'height'     => '500px',
        ], $atts, 'worknoon_chat' );

        ob_start();
        ?>
        <div class="worknoon-chat-wrap" 
             data-order="<?php echo esc_attr( $atts['order_id'] ); ?>"
             data-product="<?php echo esc_attr( $atts['product_id'] ); ?>"
             style="height: <?php echo esc_attr( $atts['height'] ); ?>">

            <div class="wn-chat-header">
                <div class="wn-chat-header-icon">💬</div>
                <div>
                    <div class="wn-chat-title"><?php echo esc_html( $atts['title'] ); ?></div>
                    <div class="wn-chat-status" id="wn-status">Connecting...</div>
                </div>
            </div>

            <?php if ( ! is_user_logged_in() ) : ?>
                <div class="wn-chat-auth">
                    <p>Please log in to use the chat.</p>
                    <a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>" class="wn-btn">Login</a>
                </div>
            <?php else : ?>
                <div class="wn-chat-body" id="wn-messages">
                    <div class="wn-chat-loading">Loading messages...</div>
                </div>

                <div class="wn-chat-input-wrap">
                    <input type="text" id="wn-input" class="wn-chat-input" placeholder="Type a message..." />
                    <button id="wn-send" class="wn-btn wn-btn-send">Send</button>
                </div>

                <?php if ( ! empty( $atts['order_id'] ) ) : ?>
                <div class="wn-chat-context">
                    🛒 Order #<?php echo esc_html( $atts['order_id'] ); ?>
                    <?php if ( ! empty( $atts['product_id'] ) ) : ?>
                        &nbsp;|&nbsp; Product #<?php echo esc_html( $atts['product_id'] ); ?>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
