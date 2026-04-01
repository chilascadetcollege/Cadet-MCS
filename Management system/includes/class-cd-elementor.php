<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class CD_Elementor_Init {

    public function __construct() {
        // Register widget safely if Elementor is active
        add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
    }

    public function register_widgets( $widgets_manager ) {
        // Only load the widget class when Elementor is loading widgets
        require_once CD_PLUGIN_DIR . 'includes/class-cd-login-widget.php';
        
        $widgets_manager->register( new \CD_Login_Widget() );
    }
}

new CD_Elementor_Init();
