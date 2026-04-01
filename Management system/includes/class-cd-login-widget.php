<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class CD_Login_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cd_staff_login';
    }

    public function get_title() {
        return 'Cadet Staff Login';
    }

    public function get_icon() {
        return 'eicon-lock-user';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function render() {
        echo do_shortcode( '[cadet_staff_login]' );
    }
}
