<?php
/**
 * Custom Authentication & Login Handling
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CD_Auth {

    public static function get_staff_roles() {
        return array('cd_staff', 'cd_house_master', 'cd_accountant', 'cd_controller_exam');
    }

    public function __construct() {
        // We no longer intercept wp-login.php
        // Redirect after generic login based on role

        // Redirect after generic login based on role
        add_filter( 'login_redirect', array( $this, 'redirect_after_login' ), 10, 3 );

        // Restrict Staff from wp-admin area
        add_action( 'admin_init', array( $this, 'restrict_admin_access' ) );

        // Template Redirect for standalone login
        add_action( 'template_redirect', array( $this, 'staff_login_interceptor' ) );

        // Custom logout redirect
        add_action( 'wp_logout', array( $this, 'redirect_after_logout' ) );
        
        // Auto-grant 'read' capability to ensure staff aren't blocked from admin.php
        add_action( 'init', array( $this, 'ensure_staff_read_cap' ) );

        add_filter( 'auth_cookie_expiration', array( $this, 'extend_admin_session' ), 10, 3 );
        
        // Shortcode for Staff Login Tab
        add_shortcode( 'cadet_staff_login', array( $this, 'render_login_shortcode' ) );
        add_action( 'admin_post_nopriv_cd_custom_login', array( $this, 'handle_custom_login' ) );
        add_action( 'admin_post_cd_custom_login', array( $this, 'handle_custom_login' ) );
        
        add_action( 'admin_post_nopriv_cd_custom_signup', array( $this, 'handle_custom_signup' ) );
        add_action( 'admin_post_cd_custom_signup', array( $this, 'handle_custom_signup' ) );

        // Hook to bypass email sending on localhost to prevent "email could not be sent" error
        add_filter( 'retrieve_password_message', array( $this, 'bypass_email_on_localhost' ), 10, 4 );
    }

    public function bypass_email_on_localhost( $message, $key, $user_login, $user_data ) {
        $is_localhost = false;
        if ( in_array( $_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1') ) ) {
            $is_localhost = true;
        }
        if ( isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') !== false ) {
            $is_localhost = true;
        }

        if ( $is_localhost ) {
            $reset_link = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user_login), 'login');
            
            $html = '<div style="font-family:sans-serif; text-align:center; padding: 50px; background:#1e2333; color:#fff; min-height:100vh;">';
            $html .= '<h2 style="color:#cdbd78; font-size: 24px; margin-bottom: 20px;">Localhost Detected - Email Bypassed</h2>';
            $html .= '<p style="margin-bottom: 30px; font-size: 16px; color:#aaa;">Since your website is currently running on a local server (XAMPP/localhost), it cannot send emails natively. To help you continue developing without interruption, we generated your password reset link below.</p>';
            $html .= '<a href="' . esc_url($reset_link) . '" style="display:inline-block; padding:15px 30px; background:linear-gradient(135deg, #10B981 0%, #059669 100%); color:#fff; text-decoration:none; border-radius:30px; font-weight:bold; box-shadow:0 10px 20px rgba(16,185,129,0.3);">Reset Password Now</a>';
            $html .= '</div>';
            
            wp_die($html, 'Password Reset (Localhost Bypass)', array('response' => 200));
        }

        return $message;
    }

    public function render_login_shortcode() {
        $is_elementor_edit_mode = false;
        if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
            $is_elementor_edit_mode = true;
        }

        if ( is_user_logged_in() && ! $is_elementor_edit_mode ) {
            $user = wp_get_current_user();
            return '<div style="padding: 20px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; text-align: center; font-family: Segoe UI, Arial, sans-serif;">You are already logged in as <strong>' . esc_html( $user->display_name ) . '</strong>. <a href="' . esc_url($this->get_dashboard_url($user)) . '" style="color: #166534; font-weight: bold; text-decoration: underline;">Go to Dashboard &rarr;</a></div>';
        }

        // Enqueue Dashicons for frontend
        wp_enqueue_style( 'dashicons' );

        // Tell the template it is inside a shortcode (frontend)
        $cd_is_shortcode = true;

        ob_start();
        include CD_PLUGIN_DIR . 'templates/login-view.php';
        return ob_get_clean();
    }

    public function handle_custom_login() {
        if ( ! isset( $_POST['cd_login_nonce'] ) || ! wp_verify_nonce( $_POST['cd_login_nonce'], 'cd_custom_login_action' ) ) {
            wp_die( 'Security check failed.' );
        }

        $creds = array(
            'user_login'    => sanitize_user( $_POST['log'] ),
            'user_password' => $_POST['pwd'],
            'remember'      => isset( $_POST['rememberme'] )
        );

        $user = wp_signon( $creds, is_ssl() );

        if ( is_wp_error( $user ) ) {
            $redirect_url = add_query_arg( 'login_error', '1', wp_get_referer() );
            $redirect_url = remove_query_arg( 'signup_success', $redirect_url );
            wp_redirect( $redirect_url );
            exit;
        }

        // Check if account is pending approval
        $approval_status = get_user_meta( $user->ID, 'cd_approval_status', true );
        if ( $approval_status === 'pending' ) {
            wp_logout();
            $redirect_url = add_query_arg( 'login_error', 'pending', wp_get_referer() );
            $redirect_url = remove_query_arg( 'signup_success', $redirect_url );
            wp_redirect( $redirect_url );
            exit;
        }

        // Verify if user is an allowed staff member or administrator
        $allowed_roles = array_merge( self::get_staff_roles(), array( 'administrator' ) );
        $user_roles = (array) $user->roles;
        
        if ( ! array_intersect( $allowed_roles, $user_roles ) ) {
            wp_logout();
            $redirect_url = add_query_arg( 'login_error', 'unauthorized', wp_get_referer() );
            $redirect_url = remove_query_arg( 'signup_success', $redirect_url );
            wp_redirect( $redirect_url );
            exit;
        }

        wp_redirect( $this->get_dashboard_url( $user ) );
        exit;
    }

    public function handle_custom_signup() {
        if ( ! isset( $_POST['cd_signup_nonce'] ) || ! wp_verify_nonce( $_POST['cd_signup_nonce'], 'cd_custom_signup_action' ) ) {
            wp_die( 'Security check failed.' );
        }

        $user_login = sanitize_user( $_POST['log'] );
        $user_email = sanitize_email( $_POST['user_email'] );
        $user_pass  = $_POST['pwd'];
        $full_name  = sanitize_text_field( $_POST['full_name'] );
        $req_role   = sanitize_text_field( $_POST['requested_role'] );
        $assigned_house = isset( $_POST['assigned_house'] ) ? sanitize_text_field( $_POST['assigned_house'] ) : '';
        $phone_no   = isset( $_POST['phone_no'] ) ? sanitize_text_field( $_POST['country_code'] . ' ' . $_POST['phone_no'] ) : '';

        $referer = wp_get_referer();
        if ( ! $referer && isset( $_POST['redirect_to'] ) ) {
            $referer = esc_url_raw( $_POST['redirect_to'] );
        }
        if ( ! $referer ) {
            $referer = home_url( '/' ); // Fallback
        }
        
        $referer = remove_query_arg( array('login_error', 'signup_error', 'signup_success'), $referer );

        if ( username_exists( $user_login ) ) {
            wp_redirect( add_query_arg( 'signup_error', urlencode('Username already exists.'), $referer ) );
            exit;
        }
        if ( email_exists( $user_email ) ) {
            wp_redirect( add_query_arg( 'signup_error', urlencode('Email address already exists.'), $referer ) );
            exit;
        }

        $user_id = wp_create_user( $user_login, $user_pass, $user_email );

        if ( is_wp_error( $user_id ) ) {
            wp_redirect( add_query_arg( 'signup_error', urlencode($user_id->get_error_message()), $referer ) );
            exit;
        }

        // Set name
        wp_update_user( array(
            'ID' => $user_id,
            'display_name' => $full_name,
            'first_name' => $full_name
        ) );

        // Give them the requested role, but mark as pending
        $user_obj = new WP_User( $user_id );
        $user_obj->set_role( $req_role );
        
        update_user_meta( $user_id, 'cd_approval_status', 'pending' );
        if ( ! empty( $assigned_house ) ) {
            update_user_meta( $user_id, 'cd_assigned_house', $assigned_house );
        }
        if ( ! empty( $phone_no ) ) {
            update_user_meta( $user_id, 'cd_phone_no', $phone_no );
        }

        // Add a pending notification meta for the admin Dashboard
        update_option( 'cd_has_pending_staff', 'yes' );

        wp_redirect( add_query_arg( 'signup_success', '1', $referer ) );
        exit;
    }

    // Default WP Login handlers

    public function redirect_after_login( $redirect_to, $request, $user ) {
        if ( isset( $user->roles ) && is_array( $user->roles ) ) {
            $staff_roles = self::get_staff_roles();
            if ( array_intersect( $staff_roles, $user->roles ) ) {
                return $this->get_dashboard_url( $user );
            }
        }
        return $redirect_to;
    }

    public function restrict_admin_access() {
        if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
            return;
        }

        $user = wp_get_current_user();
        $is_staff = array_intersect( self::get_staff_roles(), (array) $user->roles );
        $is_admin = in_array( 'administrator', (array) $user->roles );
        
        if ( $is_staff && ! $is_admin ) {
            $pagenow = isset( $GLOBALS['pagenow'] ) ? $GLOBALS['pagenow'] : '';
            $page = isset( $_GET['page'] ) ? $_GET['page'] : '';
            
            // Strictly allow only the custom dashboard page or admin-post handler
            if ( $pagenow === 'admin.php' && $page === 'cadet-cms' ) {
                return;
            }
            if ( $pagenow === 'admin-post.php' ) {
                return;
            }
            
            wp_redirect( $this->get_dashboard_url( $user ) );
            exit;
        }
    }

    public function staff_login_interceptor() {
        if ( isset( $_GET['staff_login'] ) && $_GET['staff_login'] == '1' ) {
            include CD_PLUGIN_DIR . 'templates/login-view.php';
            exit;
        }
    }

    public function redirect_after_logout() {
        wp_redirect( home_url( '/?staff_login=1' ) );
        exit;
    }

    public function extend_admin_session( $length, $user_id, $remember ) {
        $user = get_userdata( $user_id );
        if ( $user && in_array( 'administrator', (array) $user->roles ) ) {
            return $remember ? 1209600 : 172800; // Return to strict WP defaults (14 days or 2 days) to prevent 1-year hijacking risk
        }
        return $length;
    }

    public function ensure_staff_read_cap() {
        $staff_roles = array(
            'cd_staff'           => array( 'label' => 'Staff', 'caps' => array() ),
            'cd_house_master'    => array( 'label' => 'House Master', 'caps' => array( 'manage_cadets', 'manage_house' ) ),
            'cd_accountant'      => array( 'label' => 'Accountant', 'caps' => array( 'manage_fees' ) ),
            'cd_controller_exam' => array( 'label' => 'Controller of Examination', 'caps' => array( 'manage_result_cards' ) ),
        );

        foreach ( $staff_roles as $r_name => $role_data ) {
            $role = get_role( $r_name );
            $caps_to_add = array_merge( array( 'read' ), $role_data['caps'] );
            
            if ( ! $role ) {
                $role_caps = array();
                foreach( $caps_to_add as $c ) {
                    $role_caps[$c] = true;
                }
                add_role( $r_name, $role_data['label'], $role_caps );
            } else {
                foreach( $caps_to_add as $c ) {
                    if ( ! $role->has_cap( $c ) ) {
                        $role->add_cap( $c );
                    }
                }
            }
        }
        
        // Also give all capabilities to administrator
        $admin_role = get_role( 'administrator' );
        if ( $admin_role ) {
            $all_custom_caps = array( 'manage_cadets', 'manage_house', 'manage_fees', 'manage_result_cards' );
            foreach ( $all_custom_caps as $c ) {
                if ( ! $admin_role->has_cap( $c ) ) {
                    $admin_role->add_cap( $c );
                }
            }
        }
    }

    private function get_dashboard_url( $user ) {
        // Refetch user to absolutely guarantee role population after wp_signon
        if ( isset( $user->ID ) ) {
            $user = new WP_User( $user->ID );
        }
        
        $staff_roles = self::get_staff_roles();
        
        // If it's a staff member, force them to the Cadet CMS page
        if ( array_intersect( $staff_roles, (array) $user->roles ) ) {
            return admin_url( 'admin.php?page=cadet-cms' );
        }

        // Admins can also go to Cadet CMS by default, or regular dashboard if they prefer
        if ( in_array( 'administrator', (array) $user->roles ) ) {
            return admin_url( 'admin.php?page=cadet-cms' );
        }

        return home_url();
    }
}
