<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Worknoon_Widget {
    public static function init() {
        add_action( 'wp_footer', [ __CLASS__, 'render_widget' ] );
    }

    public static function render_widget() {
        if ( get_option( 'worknoon_widget_enabled', '1' ) !== '1' ) return;
        $position = get_option( 'worknoon_widget_position', 'bottom-right' );
        $side = $position === 'bottom-left' ? 'left:24px;' : 'right:24px;';
        ?>
        <div id="wn-float-btn" style="position:fixed;bottom:24px;<?php echo $side ?>z-index:9999;cursor:pointer;">
            <div style="width:56px;height:56px;background:#6c63ff;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(108,99,255,0.4);">
                <svg width="24" height="24" fill="white" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            </div>
        </div>
        <div id="wn-float-panel" style="display:none;position:fixed;bottom:90px;<?php echo $side ?>z-index:9998;width:340px;height:480px;background:#16161f;border:1px solid #2a2a38;border-radius:16px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,0.5);">
            <iframe src="<?php echo esc_url( get_option('worknoon_chat_frontend_url', 'http://localhost:3001/chat') ); ?>" style="width:100%;height:100%;border:none;"></iframe>
        </div>
        <script>
        document.getElementById('wn-float-btn').addEventListener('click', function() {
            var panel = document.getElementById('wn-float-panel');
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        });
        </script>
        <?php
    }
}
