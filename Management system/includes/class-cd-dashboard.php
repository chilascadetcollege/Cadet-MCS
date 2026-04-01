<?php
/**
 * Dashboard UI
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CD_Dashboard {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    public function add_menu() {
        add_menu_page(
            'Cadet CMS',
            'Cadet CMS',
            'read',
            'cadet-cms',
            array( $this, 'render_dashboard' ),
            'dashicons-welcome-learn-more',
            3
        );
    }

    public function enqueue_assets( $hook ) {
        if ( 'toplevel_page_cadet-cms' !== $hook ) {
            return;
        }

        wp_enqueue_script( 'cd-tailwind', 'https://cdn.tailwindcss.com', array(), '3.4.1', false );
        wp_enqueue_script( 'cd-chartjs', 'https://cdn.jsdelivr.net/npm/chart.js', array(), '4.4.1', false );
        wp_enqueue_script( 'cd-jspdf', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js', array(), '2.5.1', false );
        wp_enqueue_script( 'cd-jspdf-autotable', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js', array('cd-jspdf'), '3.8.2', false );
        
        $css_ver = filemtime( CD_PLUGIN_DIR . 'assets/css/app-style.css' );
        $js_ver = filemtime( CD_PLUGIN_DIR . 'assets/js/app-script.js' );
        
        wp_enqueue_style( 'cd-app-style', CD_PLUGIN_URL . 'assets/css/app-style.css', array(), $css_ver );
        wp_enqueue_script( 'cd-app-script', CD_PLUGIN_URL . 'assets/js/app-script.js', array( 'jquery', 'cd-chartjs', 'cd-jspdf', 'cd-jspdf-autotable' ), $js_ver, true );

        wp_localize_script( 'cd-app-script', 'cdAjax', array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'cd_ajax_nonce' ),
            'caps' => array(
                'manage_cadets' => current_user_can('manage_cadets'),
                'manage_house' => current_user_can('manage_house'),
                'manage_fees' => current_user_can('manage_fees'),
                'manage_result_cards' => current_user_can('manage_result_cards'),
                'administrator' => current_user_can('administrator')
            )
        ) );
    }

    public function render_dashboard() {
        include CD_PLUGIN_DIR . 'templates/dashboard-view.php';
    }
}
