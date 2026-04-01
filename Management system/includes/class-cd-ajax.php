<?php
/**
 * AJAX Handlers for Cadet Management System
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CD_Ajax {

    public function __construct() {
        add_action( 'wp_ajax_cd_add_cadet', array( $this, 'add_cadet' ) );
        add_action( 'wp_ajax_cd_edit_cadet', array( $this, 'edit_cadet' ) );
        add_action( 'wp_ajax_cd_get_cadets', array( $this, 'get_cadets' ) );
        add_action( 'wp_ajax_cd_get_warned_cadets', array( $this, 'get_warned_cadets' ) );
        add_action( 'wp_ajax_cd_upload_document', array( $this, 'upload_document' ) );
        add_action( 'wp_ajax_cd_get_documents', array( $this, 'get_documents' ) );
        add_action( 'wp_ajax_cd_delete_cadet', array( $this, 'delete_cadet' ) );
        add_action( 'wp_ajax_cd_bulk_delete_cadets', array( $this, 'bulk_delete_cadets' ) );
        add_action( 'wp_ajax_cd_delete_document', array( $this, 'delete_document' ) );
        add_action( 'wp_ajax_cd_generate_dummy_data', array( $this, 'generate_dummy_data' ) );
        add_action( 'wp_ajax_cd_generate_dummy', array( $this, 'generate_dummy_data' ) ); // alias used in JS

        // Staff Management
        add_action( 'wp_ajax_cd_add_staff', array( $this, 'add_staff' ) );
        add_action( 'wp_ajax_cd_get_staff', array( $this, 'get_staff' ) );
        add_action( 'wp_ajax_cd_approve_staff', array( $this, 'approve_staff' ) );
        add_action( 'wp_ajax_cd_delete_staff', array( $this, 'delete_staff' ) );

        // AI Integration
        add_action( 'wp_ajax_cd_save_ai_settings', array( $this, 'save_ai_settings' ) );
        add_action( 'wp_ajax_cd_generate_ai_report', array( $this, 'generate_ai_report' ) );

        // Dynamic Subjects
        add_action( 'wp_ajax_cd_save_subjects', array( $this, 'save_subjects' ) );

        // Dashboard Stats
        add_action( 'wp_ajax_cd_get_dashboard_stats', array( $this, 'get_dashboard_stats' ) );

        // Fee Update (Accountant)
        add_action( 'wp_ajax_cd_update_fee', array( $this, 'update_fee' ) );
    }

    private function verify_nonce() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'cd_ajax_nonce' ) ) {
            wp_send_json_error( 'Security token expired. Please refresh the page and try again.' );
            exit;
        }
    }

    public function add_cadet() {
        $this->verify_nonce();
        global $wpdb;

        $table = $wpdb->prefix . 'cd_cadets';
        $cadet_no = sanitize_text_field( $_POST['cadet_no'] );
        $name = sanitize_text_field( $_POST['name'] );
        $father_name = sanitize_text_field( $_POST['father_name'] );
        $class = sanitize_text_field( $_POST['class'] );
        $house = isset($_POST['house']) ? sanitize_text_field( $_POST['house'] ) : '';
        $monthly_fee = isset($_POST['monthly_fee']) ? intval( $_POST['monthly_fee'] ) : 0;
        $phone = sanitize_text_field( $_POST['phone'] );

        $user = wp_get_current_user();
        $is_admin = current_user_can('administrator');
        $is_housemaster = in_array('cd_house_master', (array)$user->roles);

        if ( !$is_admin && !$is_housemaster ) {
            wp_send_json_error( 'Permission denied. Only Administrators and House Masters can add cadets.' );
            return;
        }

        if ( $is_housemaster && !$is_admin ) {
            // Force house master to only add cadet into their own assigned house
            $assigned_house = get_user_meta( $user->ID, 'cd_assigned_house', true );
            $house = $assigned_house;
        }

        if ( empty( $cadet_no ) || empty( $name ) || empty( $class ) ) {
            wp_send_json_error( 'Required fields are missing.' );
        }

        // Check duplicate cadet number
        $exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE cadet_no = %s", $cadet_no ) );
        if ( $exists ) {
            wp_send_json_error( 'Cadet number already exists.' );
        }

        $profile_pic_url = '';
        if ( ! empty( $_FILES['profile_pic']['name'] ) ) {
            $uploadedfile = $_FILES['profile_pic'];
            $file_data = file_get_contents($uploadedfile['tmp_name']);
            $filename = sanitize_file_name($cadet_no . '_' . $uploadedfile['name']);
            $upload_file = wp_upload_bits( $filename, null, $file_data );
            
            if ( ! $upload_file['error'] ) {
                $profile_pic_url = $upload_file['url'];
            }
        }

        $inserted = $wpdb->insert(
            $table,
            array(
                'cadet_no' => $cadet_no,
                'name' => $name,
                'father_name' => $father_name,
                'class' => $class,
                'house' => $house,
                'monthly_fee' => $monthly_fee,
                'phone' => $phone,
                'profile_pic' => $profile_pic_url
            )
        );

        if ( false === $inserted ) {
            // Fallback for cases where dbDelta hasn't added the new columns yet
            $inserted = $wpdb->insert(
                $table,
                array(
                    'cadet_no' => $cadet_no,
                    'name' => $name,
                    'father_name' => $father_name,
                    'class' => $class,
                    'phone' => $phone,
                    'profile_pic' => $profile_pic_url
                )
            );
            if ( $inserted ) {
               $wpdb->query("ALTER TABLE $table ADD COLUMN house VARCHAR(50) DEFAULT NULL, ADD COLUMN monthly_fee INT(11) DEFAULT 0");
               $wpdb->update($table, array('house' => $house, 'monthly_fee' => $monthly_fee), array('id' => $wpdb->insert_id));
               wp_send_json_success( 'Cadet added and DB schema auto-updated.' );
               return;
            }
        }

        if ( $inserted ) {
            wp_send_json_success( 'Cadet added.' );
        } else {
            wp_send_json_error( 'Database error: ' . $wpdb->last_error );
        }
    }

    public function edit_cadet() {
        $this->verify_nonce();
        global $wpdb;

        $table = $wpdb->prefix . 'cd_cadets';
        $id = intval( $_POST['id'] );
        $cadet_no = sanitize_text_field( $_POST['cadet_no'] );
        $name = sanitize_text_field( $_POST['name'] );
        $father_name = sanitize_text_field( $_POST['father_name'] );
        $class = sanitize_text_field( $_POST['class'] );
        $house = isset($_POST['house']) ? sanitize_text_field( $_POST['house'] ) : '';
        $monthly_fee = isset($_POST['monthly_fee']) ? intval( $_POST['monthly_fee'] ) : 0;
        $phone = sanitize_text_field( $_POST['phone'] );

        $user = wp_get_current_user();
        if ( !current_user_can('administrator') && !in_array('cd_house_master', (array)$user->roles) ) {
            wp_send_json_error( 'Permission denied.' );
            return;
        }

        if ( empty( $id ) || empty( $name ) || empty( $class ) ) {
            wp_send_json_error( 'Required fields are missing.' );
        }

        $data = array(
            'cadet_no' => $cadet_no,
            'name' => $name,
            'father_name' => $father_name,
            'class' => $class,
            'house' => $house,
            'monthly_fee' => $monthly_fee,
            'phone' => $phone
        );

        if ( ! empty( $_FILES['profile_pic']['name'] ) ) {
            $uploadedfile = $_FILES['profile_pic'];
            $file_data = file_get_contents($uploadedfile['tmp_name']);
            $filename = sanitize_file_name($cadet_no . '_upd_' . $uploadedfile['name']);
            $upload_file = wp_upload_bits( $filename, null, $file_data );
            
            if ( ! $upload_file['error'] ) {
                $data['profile_pic'] = $upload_file['url'];
            }
        }

        $updated = $wpdb->update( $table, $data, array( 'id' => $id ) );

        if ( false === $updated ) {
            wp_send_json_error( 'Database error: ' . $wpdb->last_error );
        } else {
            wp_send_json_success( 'Cadet updated successfully.' );
        }
    }

    public function get_cadets() {
        $this->verify_nonce();
        global $wpdb;

        $table = $wpdb->prefix . 'cd_cadets';
        $search = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
        $filter_class = isset( $_POST['filter_class'] ) ? sanitize_text_field( $_POST['filter_class'] ) : '';
        $filter_house = isset( $_POST['filter_house'] ) ? sanitize_text_field( $_POST['filter_house'] ) : '';

        $query = "SELECT * FROM $table WHERE 1=1";
        $where_clauses = array();

        if ( ! empty( $search ) ) {
            $like = '%' . $wpdb->esc_like( $search ) . '%';
            $where_clauses[] = $wpdb->prepare( "(name LIKE %s OR cadet_no LIKE %s)", $like, $like );
        }

        $user = wp_get_current_user();
        if ( in_array('cd_house_master', (array)$user->roles) ) {
            $assigned = get_user_meta( $user->ID, 'cd_assigned_house', true );
            if ( !empty($assigned) ) {
                $where_clauses[] = $wpdb->prepare( "house = %s", $assigned );
            }
        } else {
            // General House filtering for non-House Master roles
            if ( ! empty( $filter_house ) ) {
                $where_clauses[] = $wpdb->prepare( "house = %s", $filter_house );
            }
        }

        if ( ! empty( $filter_class ) ) {
            $where_clauses[] = $wpdb->prepare( "class = %s", $filter_class );
        }

        $total_query_where = "";
        
        if ( ! empty( $where_clauses ) ) {
            $query .= " AND " . implode( ' AND ', $where_clauses );
        }
        
        if ( in_array('cd_house_master', (array)$user->roles) ) {
            $assigned = get_user_meta( $user->ID, 'cd_assigned_house', true );
            if ( !empty($assigned) ) {
                $total_query_where = $wpdb->prepare( " WHERE house = %s", $assigned );
            }
        }

        $query .= " ORDER BY id DESC LIMIT 100";

        $results = $wpdb->get_results( $query, ARRAY_A );
        $total = $wpdb->get_var( "SELECT COUNT(id) FROM $table" . $total_query_where );
        
        wp_send_json_success( array(
            'cadets' => $results,
            'total' => $total
        ) );
    }

    public function get_warned_cadets() {
        $this->verify_nonce();
        global $wpdb;

        $table_cadets = $wpdb->prefix . 'cd_cadets';
        $table_docs = $wpdb->prefix . 'cd_documents';

        $query = "SELECT c.*, COUNT(d.id) as warnings_count 
                  FROM $table_cadets c 
                  JOIN $table_docs d ON c.id = d.cadet_id 
                  WHERE d.doc_type = 'Warning Letter' 
                  GROUP BY c.id 
                  ORDER BY warnings_count DESC, c.id DESC";

        $user = wp_get_current_user();
        if ( in_array('cd_house_master', (array)$user->roles) ) {
            $assigned = get_user_meta( $user->ID, 'cd_assigned_house', true );
            if ( !empty($assigned) ) {
                $query = $wpdb->prepare("SELECT c.*, COUNT(d.id) as warnings_count 
                  FROM $table_cadets c 
                  JOIN $table_docs d ON c.id = d.cadet_id 
                  WHERE d.doc_type = 'Warning Letter' AND c.house = %s
                  GROUP BY c.id 
                  ORDER BY warnings_count DESC, c.id DESC", $assigned);
            }
        }

        $results = $wpdb->get_results( $query, ARRAY_A );
        wp_send_json_success( $results );
    }

    public function upload_document() {
        $this->verify_nonce();
        global $wpdb;

        $cadet_id = intval( $_POST['cadet_id'] );
        $doc_type = sanitize_text_field( $_POST['doc_type'] );

        $user = wp_get_current_user();
        $is_admin = current_user_can('administrator');
        $is_controller = in_array('cd_controller_exam', (array)$user->roles);
        $is_housemaster = in_array('cd_house_master', (array)$user->roles);
        $is_accountant = in_array('cd_accountant', (array)$user->roles);

        if ( $doc_type === 'Result Card' && !$is_admin && !$is_controller ) {
            wp_send_json_error( 'Only Controllers and Admins can upload Result Cards.' );
        }
        
        if ( ($doc_type === 'Warning Letter' || $doc_type === 'Performance Letter' || $doc_type === 'Other') ) {
            if ( $is_admin ) {
                // allowed
            } elseif ( $is_housemaster ) {
                $cadet = $wpdb->get_row( $wpdb->prepare( "SELECT house FROM " . $wpdb->prefix . "cd_cadets WHERE id = %d", $cadet_id ) );
                $assigned_house = get_user_meta( $user->ID, 'cd_assigned_house', true );
                if ( ! $cadet || $cadet->house !== $assigned_house ) {
                    wp_send_json_error( 'You can only upload documents for cadets in your assigned house.' );
                }
            } else {
                wp_send_json_error( 'Only House Masters and Admins can upload this document type.' );
            }
        }

        if ( $doc_type === 'Fee Voucher' && !$is_admin && !$is_accountant ) {
            wp_send_json_error( 'Only Accountants and Admins can upload Fee Vouchers.' );
        }

        if ( $doc_type === 'Other' && isset( $_POST['doc_type_other'] ) && ! empty( trim( $_POST['doc_type_other'] ) ) ) {
            $doc_type = sanitize_text_field( $_POST['doc_type_other'] );
        }

        if ( empty( $cadet_id ) || empty( $doc_type ) || empty( $_FILES['file'] ) ) {
            wp_send_json_error( 'Missing data or file.' );
        }

        if ( ! function_exists( 'wp_handle_upload' ) ) {
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
        }

        $uploadedfile = $_FILES['file'];
        $upload_overrides = array( 'test_form' => false );
        $movefile = wp_handle_upload( $uploadedfile, $upload_overrides );

        if ( $movefile && ! isset( $movefile['error'] ) ) {
            $table = $wpdb->prefix . 'cd_documents';
            $wpdb->insert(
                $table,
                array(
                    'cadet_id' => $cadet_id,
                    'doc_type' => $doc_type,
                    'file_name' => basename( $movefile['file'] ),
                    'file_url'  => $movefile['url']
                )
            );
            
            $warning_alert = false;
            if ( $doc_type === 'Warning Letter' ) {
                $warning_count = $wpdb->get_var( $wpdb->prepare("SELECT COUNT(*) FROM $table WHERE cadet_id = %d AND doc_type = 'Warning Letter'", $cadet_id) );
                if ( $warning_count >= 3 ) {
                    $warning_alert = true;
                }
            }

            wp_send_json_success( array( 'message' => 'Document uploaded.', 'warning_alert' => $warning_alert ) );
        } else {
            wp_send_json_error( $movefile['error'] );
        }
    }

    public function get_documents() {
        $this->verify_nonce();
        global $wpdb;

        $cadet_id = intval( $_POST['cadet_id'] );
        $table = $wpdb->prefix . 'cd_documents';

        $results = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE cadet_id = %d ORDER BY id DESC", $cadet_id ), ARRAY_A );

        $user = wp_get_current_user();
        $is_admin = current_user_can('administrator');
        $is_controller = in_array('cd_controller_exam', (array)$user->roles);
        $is_housemaster = in_array('cd_house_master', (array)$user->roles);
        $is_accountant = in_array('cd_accountant', (array)$user->roles);

        $cadet = $wpdb->get_row( $wpdb->prepare( "SELECT house FROM " . $wpdb->prefix . "cd_cadets WHERE id = %d", $cadet_id ) );
        $assigned_house = get_user_meta( $user->ID, 'cd_assigned_house', true );

        foreach ( $results as &$doc ) {
            $doc['can_delete'] = false;
            if ( $is_admin ) {
                $doc['can_delete'] = true;
            } elseif ( $doc['doc_type'] === 'Result Card' && $is_controller ) {
                $doc['can_delete'] = true;
            } elseif ( ($doc['doc_type'] === 'Warning Letter' || $doc['doc_type'] === 'Performance Letter' || $doc['doc_type'] === 'Other') && $is_housemaster ) {
                if ( $cadet && $cadet->house === $assigned_house ) {
                    $doc['can_delete'] = true;
                }
            } elseif ( $doc['doc_type'] === 'Fee Voucher' && $is_accountant ) {
                $doc['can_delete'] = true;
            }
        }

        wp_send_json_success( $results );
    }

    public function delete_cadet() {
        $this->verify_nonce();
        global $wpdb;

        $cadet_id = intval( $_POST['cadet_id'] );
        if ( empty( $cadet_id ) ) wp_send_json_error( 'Invalid cadet ID.' );

        $table_cadets = $wpdb->prefix . 'cd_cadets';
        $table_docs = $wpdb->prefix . 'cd_documents';

        $wpdb->delete( $table_docs, array( 'cadet_id' => $cadet_id ) );
        $deleted = $wpdb->delete( $table_cadets, array( 'id' => $cadet_id ) );

        if ( $deleted ) {
            wp_send_json_success( 'Cadet and all associated records deleted successfully.' );
        } else {
            wp_send_json_error( 'Failed to delete cadet.' );
        }
    }

    public function bulk_delete_cadets() {
        $this->verify_nonce();
        global $wpdb;

        $cadet_ids = isset( $_POST['cadet_ids'] ) ? $_POST['cadet_ids'] : array();
        if ( empty( $cadet_ids ) || ! is_array( $cadet_ids ) ) {
            wp_send_json_error( 'No cadets selected.' );
        }

        $user = wp_get_current_user();
        $is_admin = current_user_can( 'administrator' );
        $is_housemaster = in_array( 'cd_house_master', (array) $user->roles );

        if ( ! $is_admin && ! $is_housemaster ) {
            wp_send_json_error( 'Permission denied.' );
        }

        $table_cadets = $wpdb->prefix . 'cd_cadets';
        $table_docs = $wpdb->prefix . 'cd_documents';

        $success_count = 0;
        $assigned_house = $is_housemaster ? get_user_meta( $user->ID, 'cd_assigned_house', true ) : '';

        foreach ( $cadet_ids as $id ) {
            $id = intval( $id );
            
            // If house master, check if cadet belongs to their house
            if ( $is_housemaster && ! $is_admin ) {
                $cadet_house = $wpdb->get_var( $wpdb->prepare( "SELECT house FROM $table_cadets WHERE id = %d", $id ) );
                if ( $cadet_house !== $assigned_house ) {
                    continue; // Skip this cadet
                }
            }

            $wpdb->delete( $table_docs, array( 'cadet_id' => $id ) );
            $deleted = $wpdb->delete( $table_cadets, array( 'id' => $id ) );
            if ( $deleted ) {
                $success_count++;
            }
        }

        if ( $success_count > 0 ) {
            wp_send_json_success( "$success_count cadets and their records deleted successfully." );
        } else {
            wp_send_json_error( 'No cadets were deleted. Either they do not exist or you do not have permission.' );
        }
    }

    public function delete_document() {
        $this->verify_nonce();
        global $wpdb;

        $doc_id = intval( $_POST['doc_id'] );
        if ( empty( $doc_id ) ) wp_send_json_error( 'Invalid document ID.' );

        $table_docs = $wpdb->prefix . 'cd_documents';
        
        $doc = $wpdb->get_row( $wpdb->prepare( "SELECT doc_type FROM $table_docs WHERE id = %d", $doc_id ) );
        if ( ! $doc ) wp_send_json_error( 'Document not found.' );

        $user = wp_get_current_user();
        $is_admin = current_user_can('administrator');
        $is_controller = in_array('cd_controller_exam', (array)$user->roles);
        $is_housemaster = in_array('cd_house_master', (array)$user->roles);
        $is_accountant = in_array('cd_accountant', (array)$user->roles);

        $can_delete = false;
        if ( $is_admin ) {
            $can_delete = true;
        } elseif ( $doc->doc_type === 'Result Card' && $is_controller ) {
            $can_delete = true;
        } elseif ( ($doc->doc_type === 'Warning Letter' || $doc->doc_type === 'Performance Letter' || $doc->doc_type === 'Other') && $is_housemaster ) {
            $document_row = $wpdb->get_row( $wpdb->prepare( "SELECT cadet_id FROM $table_docs WHERE id = %d", $doc_id ) );
            $cadet = $wpdb->get_row( $wpdb->prepare( "SELECT house FROM " . $wpdb->prefix . "cd_cadets WHERE id = %d", $document_row->cadet_id ) );
            $assigned_house = get_user_meta( $user->ID, 'cd_assigned_house', true );
            
            if ( $cadet && $cadet->house === $assigned_house ) {
                $can_delete = true;
            }
        } elseif ( $doc->doc_type === 'Fee Voucher' && $is_accountant ) {
            $can_delete = true;
        }

        if ( ! $can_delete ) {
            wp_send_json_error( 'Permission denied. You cannot delete this document.' );
        }

        $deleted = $wpdb->delete( $table_docs, array( 'id' => $doc_id ) );

        if ( $deleted ) {
            wp_send_json_success( 'Document removed.' );
        } else {
            wp_send_json_error( 'Failed to delete.' );
        }
    }

    public function generate_dummy_data() {
        $this->verify_nonce();
        global $wpdb;

        $table_cadets = $wpdb->prefix . 'cd_cadets';
        $table_docs   = $wpdb->prefix . 'cd_documents';

        // Random suffix so every generation produces unique cadet numbers
        $suffix = rand( 1000, 9999 );

        $houses = array( 'Jinnah', 'Iqbal', 'Jauhar' );
        $classes = array( 'Pre 9th', '9th', '10th', '11th', '12th' );

        $dummy_cadets = array(
            array(
                'cadet_no'    => 'CCO-' . $suffix . '-1',
                'name'        => 'Ali Khan',
                'father_name' => 'Tariq Khan',
                'class'       => $classes[ array_rand( $classes ) ],
                'house'       => $houses[ array_rand( $houses ) ],
                'monthly_fee' => 8000,
                'phone'       => '0300-1234567',
                'profile_pic' => '',
            ),
            array(
                'cadet_no'    => 'CCO-' . $suffix . '-2',
                'name'        => 'Bilal Ahmed',
                'father_name' => 'Waqar Ahmed',
                'class'       => $classes[ array_rand( $classes ) ],
                'house'       => $houses[ array_rand( $houses ) ],
                'monthly_fee' => 9000,
                'phone'       => '0333-7654321',
                'profile_pic' => '',
            ),
            array(
                'cadet_no'    => 'CCO-' . $suffix . '-3',
                'name'        => 'Hussain Raza',
                'father_name' => 'Zain Raza',
                'class'       => $classes[ array_rand( $classes ) ],
                'house'       => $houses[ array_rand( $houses ) ],
                'monthly_fee' => 7500,
                'phone'       => '0321-1122334',
                'profile_pic' => '',
            ),
            array(
                'cadet_no'    => 'CCO-' . $suffix . '-4',
                'name'        => 'Omar Farooq',
                'father_name' => 'Usman Farooq',
                'class'       => $classes[ array_rand( $classes ) ],
                'house'       => $houses[ array_rand( $houses ) ],
                'monthly_fee' => 8500,
                'phone'       => '0345-9988776',
                'profile_pic' => '',
            ),
            array(
                'cadet_no'    => 'CCO-' . $suffix . '-5',
                'name'        => 'Zayd Bin Haris',
                'father_name' => 'Haris Jameel',
                'class'       => $classes[ array_rand( $classes ) ],
                'house'       => $houses[ array_rand( $houses ) ],
                'monthly_fee' => 10000,
                'phone'       => '0311-4455667',
                'profile_pic' => '',
            ),
        );

        $inserted_count = 0;
        foreach ( $dummy_cadets as $index => $cadet ) {
            $result = $wpdb->insert( $table_cadets, $cadet );
            if ( false !== $result ) {
                $cadet_id = $wpdb->insert_id;
                $inserted_count++;
                // Add sample warning letters to first cadet in batch
                if ( $index === 0 ) {
                    $wpdb->insert( $table_docs, array( 'cadet_id' => $cadet_id, 'doc_type' => 'Warning Letter', 'file_name' => 'warn1.pdf', 'file_url' => '#' ) );
                    $wpdb->insert( $table_docs, array( 'cadet_id' => $cadet_id, 'doc_type' => 'Warning Letter', 'file_name' => 'warn2.pdf', 'file_url' => '#' ) );
                }
            }
        }

        if ( $inserted_count > 0 ) {
            wp_send_json_success( "Successfully added $inserted_count dummy cadets (batch #{$suffix})." );
        } else {
            wp_send_json_error( 'Failed to insert dummy data. DB Error: ' . $wpdb->last_error );
        }
    }

    public function get_dashboard_stats() {
        $this->verify_nonce();
        global $wpdb;
        $table_cadets = $wpdb->prefix . 'cd_cadets';

        // Class distribution — all 5 classes
        $classes = array( 'Pre 9th', '9th', '10th', '11th', '12th' );
        $class_data = array();
        $max_count = 1;

        foreach ( $classes as $cls ) {
            $count = (int) $wpdb->get_var( $wpdb->prepare(
                "SELECT COUNT(id) FROM $table_cadets WHERE class = %s", $cls
            ) );
            $class_data[ $cls ] = $count;
            if ( $count > $max_count ) $max_count = $count;
        }

        // Total cadets
        $total = (int) $wpdb->get_var( "SELECT COUNT(id) FROM $table_cadets" );

        wp_send_json_success( array(
            'class_data' => $class_data,
            'max_count'  => $max_count,
            'total'      => $total,
        ) );
    }

    public function update_fee() {
        $this->verify_nonce();

        $user = wp_get_current_user();
        $is_accountant = in_array( 'cd_accountant', (array) $user->roles );

        if ( ! $is_accountant ) {
            wp_send_json_error( 'Permission denied. Only Accountants can update fees.' );
        }

        $cadet_id   = intval( $_POST['cadet_id'] );
        $new_fee    = intval( $_POST['monthly_fee'] );

        if ( $cadet_id <= 0 ) {
            wp_send_json_error( 'Invalid cadet ID.' );
        }

        global $wpdb;
        $table = $wpdb->prefix . 'cd_cadets';

        $updated = $wpdb->update(
            $table,
            array( 'monthly_fee' => $new_fee ),
            array( 'id' => $cadet_id )
        );

        if ( $updated !== false ) {
            wp_send_json_success( array( 'message' => 'Fee updated.', 'new_fee' => $new_fee ) );
        } else {
            wp_send_json_error( 'Database error: ' . $wpdb->last_error );
        }
    }

    public function add_staff() {
        $this->verify_nonce();
        if ( ! current_user_can( 'administrator' ) ) wp_send_json_error( 'Permission denied.' );

        $username = sanitize_user( $_POST['username'] );
        $password = $_POST['password'];
        $full_name = sanitize_text_field( $_POST['full_name'] );
        $designation = sanitize_text_field( $_POST['designation'] );
        $mobile = sanitize_text_field( $_POST['mobile'] );
        $role = isset($_POST['role']) ? sanitize_text_field( $_POST['role'] ) : 'cd_staff';
        $assigned_house = isset($_POST['assigned_house']) ? sanitize_text_field( $_POST['assigned_house'] ) : '';

        if ( username_exists( $username ) ) {
            wp_send_json_error( 'Username already exists.' );
        }

        $user_id = wp_create_user( $username, $password );

        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( $user_id->get_error_message() );
        }

        $user = new WP_User( $user_id );
        $user->set_role( $role );

        wp_update_user( array(
            'ID' => $user_id,
            'display_name' => $full_name,
            'first_name' => $full_name
        ));

        update_user_meta( $user_id, 'cd_designation', $designation );
        update_user_meta( $user_id, 'cd_mobile', $mobile );
        if ( $role === 'cd_house_master' ) {
            update_user_meta( $user_id, 'cd_assigned_house', $assigned_house );
        }

        if ( ! empty( $_FILES['staff_pic']['name'] ) ) {
            $uploadedfile = $_FILES['staff_pic'];
            $file_data = file_get_contents( $uploadedfile['tmp_name'] );
            $filename = sanitize_file_name( $username . '_' . $uploadedfile['name'] );
            $upload_file = wp_upload_bits( $filename, null, $file_data );
            
            if ( ! $upload_file['error'] ) {
                update_user_meta( $user_id, 'cd_profile_pic', $upload_file['url'] );
            }
        }

        wp_send_json_success( 'Staff account created.' );
    }

    public function get_staff() {
        $this->verify_nonce();
        if ( ! current_user_can( 'administrator' ) ) wp_send_json_error( 'Permission denied.' );

        $staff_users = get_users( array(
            'role__in' => array('cd_staff', 'cd_house_master', 'cd_accountant', 'cd_controller_exam'),
            'orderby' => 'ID',
            'order' => 'DESC'
        ));

        $data = array();
        foreach ( $staff_users as $user ) {
            $r = isset($user->roles[0]) ? $user->roles[0] : 'cd_staff';
            $rTitle = 'Staff';
            if ($r === 'cd_house_master') $rTitle = 'House Master';
            elseif ($r === 'cd_controller_exam') $rTitle = 'Controller Exam';
            elseif ($r === 'cd_accountant') $rTitle = 'Accountant';

            $data[] = array(
                'ID' => $user->ID,
                'user_email' => $user->user_email,
                'display_name' => $user->display_name,
                'designation' => get_user_meta( $user->ID, 'cd_designation', true ),
                'role_title' => $rTitle,
                'mobile' => get_user_meta( $user->ID, 'cd_mobile', true ) ?: get_user_meta( $user->ID, 'cd_phone_no', true ),
                'profile_pic' => get_user_meta( $user->ID, 'cd_profile_pic', true ),
                'approval_status' => get_user_meta( $user->ID, 'cd_approval_status', true ) ?: 'approved'
            );
        }

        wp_send_json_success( $data );
    }

    public function approve_staff() {
        $this->verify_nonce();
        if ( ! current_user_can('administrator') ) {
            wp_send_json_error( 'Permission denied.' );
        }
        $user_id = intval( $_POST['user_id'] );
        if ( $user_id <= 0 ) {
            wp_send_json_error( 'Invalid User ID.' );
        }
        update_user_meta( $user_id, 'cd_approval_status', 'approved' );
        wp_send_json_success( 'Staff account approved.' );
    }

    public function delete_staff() {
        $this->verify_nonce();
        
        if ( ! current_user_can('administrator') ) {
            wp_send_json_error( 'Permission denied.' );
        }

        $user_id = intval( $_POST['user_id'] );
        if ( $user_id <= 0 ) {
            wp_send_json_error( 'Invalid user ID.' );
        }

        require_once( ABSPATH . 'wp-admin/includes/user.php' );

        if ( wp_delete_user( $user_id ) ) {
            wp_send_json_success( 'Staff account deleted.' );
        } else {
            wp_send_json_error( 'Failed to delete staff account.' );
        }
    }

    public function save_ai_settings() {
        $this->verify_nonce();
        if ( ! current_user_can('administrator') ) {
            wp_send_json_error('Permission denied.');
        }
        $key = sanitize_text_field( $_POST['api_key'] );
        update_option( 'cd_gemini_api_key', $key );
        wp_send_json_success('Saved.');
    }

    public function save_subjects() {
        $this->verify_nonce();
        if ( ! current_user_can('administrator') ) {
            wp_send_json_error('Permission denied.');
        }
        $subs = sanitize_textarea_field( $_POST['subjects'] );
        update_option( 'cd_subjects', $subs );
        wp_send_json_success('Subjects Saved.');
    }

    public function generate_ai_report() {
        $this->verify_nonce();
        
        $api_key = get_option('cd_gemini_api_key', '');
        if ( empty($api_key) ) {
            wp_send_json_error('No Gemini API key configured.');
        }

        $cadet_id = intval( $_POST['cadet_id'] );
        if ( empty( $cadet_id ) ) {
            wp_send_json_error('Invalid cadet ID.');
        }

        global $wpdb;
        $table_cadets = $wpdb->prefix . 'cd_cadets';
        $table_docs = $wpdb->prefix . 'cd_documents';

        $cadet = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_cadets WHERE id = %d", $cadet_id ), ARRAY_A );
        if ( ! $cadet ) wp_send_json_error('Cadet not found.');

        $docs = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_docs WHERE cadet_id = %d ORDER BY uploaded_at ASC", $cadet_id ), ARRAY_A );
        
        $warnings = 0;
        $results = 0;
        $others = 0;
        
        $history = [];
        foreach($docs as $d) {
            $date = date('d/M/Y', strtotime($d['uploaded_at']));
            $history[] = "- $date: " . $d['doc_type'];
            if ($d['doc_type'] == 'Warning Letter') $warnings++;
            elseif ($d['doc_type'] == 'Result Card') $results++;
            else $others++;
        }
        
        $history_str = empty($history) ? "No disciplinary or academic history recorded." : implode("\n", $history);

        $prompt = "You are the Principal of Cadet College Okara. Write a brief, formal, and highly professional analytical performance report (max 150 words) for the following cadet.\n\n";
        $prompt .= "Cadet Name: {$cadet['name']}\nClass: {$cadet['class']}\nFather's Name: {$cadet['father_name']}\n";
        $prompt .= "Total Warning Letters: {$warnings}\nTotal Result Cards: {$results}\nOther Appreciations/Letters: {$others}\n\n";
        $prompt .= "History timeline:\n{$history_str}\n\n";
        $prompt .= "ANALYSIS REQUIREMENT: Based on the timeline and document counts above, provide a comprehensive but concise paragraph assessing their performance and discipline. Focus on the facts provided. Use formal vocabulary suitable for a military cadet college. Do not generate introductory greetings, sign-offs, or placeholder signatures. Just generate the analytical paragraph text itself. Do not invent any academic grades, just assess if they are participating based on the documents.";

        // Using v1beta for better model compatibility
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $api_key;
        
        $body = array(
            'contents' => array(
                array(
                    'parts' => array(
                        array('text' => $prompt)
                    )
                )
            )
        );

        $args = array(
            'body'        => wp_json_encode( $body ),
            'timeout'     => 60,
            'headers'     => array( 'Content-Type' => 'application/json' ),
            'sslverify'   => false
        );

        $response = wp_remote_post( $url, $args );

        if ( is_wp_error( $response ) ) {
            wp_send_json_error( 'Connection to AI failed: ' . $response->get_error_message() );
        }

        $code = wp_remote_retrieve_response_code( $response );
        $body = wp_remote_retrieve_body( $response );
        $data = json_decode( $body, true );

        if ( isset( $data['candidates'][0]['content']['parts'][0]['text'] ) ) {
            wp_send_json_success( trim($data['candidates'][0]['content']['parts'][0]['text']) );
        } else {
            $err_msg = "Failed (HTTP $code).";
            if ( isset( $data['error']['message'] ) ) {
                $err_msg .= ' Detail: ' . $data['error']['message'];
            } elseif ( empty($body) ) {
                $err_msg .= ' Empty response from server.';
            } else {
                $err_msg .= ' Raw: ' . substr(strip_tags($body), 0, 100);
            }
            wp_send_json_error( $err_msg );
        }
    }
}
