<?php
/**
 * CSV Importer - Fixed & Enhanced
 * Supported columns (any order): Cadet No, Name, Father Name, Class, House, Monthly Fee, Phone, DOB, Blood Group, Address
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CD_Importer {

    public function __construct() {
        add_action( 'wp_ajax_cd_import_csv', array( $this, 'import_csv' ) );
    }

    public function import_csv() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'cd_ajax_nonce' ) ) {
            wp_send_json_error( 'Unauthorized request.' );
            exit;
        }

        if ( empty( $_FILES['csv_file'] ) ) {
            wp_send_json_error( 'No file uploaded.' );
        }

        $file = $_FILES['csv_file']['tmp_name'];
        if ( ! is_readable( $file ) ) {
            wp_send_json_error( 'File is not readable.' );
        }

        $handle = fopen( $file, 'r' );
        if ( ! $handle ) {
            wp_send_json_error( 'Could not open file.' );
        }

        global $wpdb;
        $table = $wpdb->prefix . 'cd_cadets';

        // Read header row - map column names to positions (case-insensitive)
        $raw_header = fgetcsv( $handle );
        if ( ! $raw_header ) {
            fclose( $handle );
            wp_send_json_error( 'CSV file is empty or header row is missing.' );
        }

        // Normalize header names
        $header = array_map( function( $h ) {
            return strtolower( trim( $h ) );
        }, $raw_header );

        // Map known column name aliases to DB fields
        $col_map = array(
            'cadet no'      => 'cadet_no',
            'cadet_no'      => 'cadet_no',
            'roll no'       => 'cadet_no',
            'roll_no'       => 'cadet_no',
            'no'            => 'cadet_no',
            'id'            => 'cadet_no',
            'name'          => 'name',
            'cadet name'    => 'name',
            'father name'   => 'father_name',
            'father_name'   => 'father_name',
            "father's name" => 'father_name',
            'class'         => 'class',
            'house'         => 'house',
            'monthly fee'   => 'monthly_fee',
            'monthly_fee'   => 'monthly_fee',
            'fee'           => 'monthly_fee',
            'phone'         => 'phone',
            'mobile'        => 'phone',
            'contact'       => 'phone',
            'dob'           => 'dob',
            'date of birth' => 'dob',
            'blood group'   => 'blood_group',
            'blood_group'   => 'blood_group',
            'blood'         => 'blood_group',
            'address'       => 'address',
        );

        // Build position-to-db-field index
        $field_index = array();
        foreach ( $header as $pos => $col_name ) {
            if ( isset( $col_map[ $col_name ] ) ) {
                $field_index[ $pos ] = $col_map[ $col_name ];
            }
        }

        // Must have at least cadet_no and name
        $has_cadet_no = in_array( 'cadet_no', $field_index );
        $has_name     = in_array( 'name', $field_index );

        if ( ! $has_cadet_no || ! $has_name ) {
            fclose( $handle );
            wp_send_json_error( 'CSV must have "Cadet No" (or Roll No) and "Name" columns. Found headers: ' . implode( ', ', $raw_header ) );
        }

        $success_count = 0;
        $update_count  = 0;
        $error_count   = 0;
        $errors        = array();

        while ( ( $row = fgetcsv( $handle ) ) !== false ) {
            // Skip blank rows
            if ( count( array_filter( $row, 'strlen' ) ) === 0 ) {
                continue;
            }

            $data = array();
            foreach ( $field_index as $pos => $db_field ) {
                $val = isset( $row[ $pos ] ) ? trim( $row[ $pos ] ) : '';
                if ( $db_field === 'monthly_fee' ) {
                    $data[ $db_field ] = intval( $val );
                } else {
                    $data[ $db_field ] = sanitize_text_field( $val );
                }
            }

            $cadet_no = isset( $data['cadet_no'] ) ? $data['cadet_no'] : '';
            $name     = isset( $data['name'] )     ? $data['name']     : '';

            if ( empty( $cadet_no ) || empty( $name ) ) {
                $error_count++;
                $errors[] = 'Skipped row with empty Cadet No or Name.';
                continue;
            }

            // Check if cadet already exists
            $existing_id = $wpdb->get_var( $wpdb->prepare(
                "SELECT id FROM $table WHERE cadet_no = %s", $cadet_no
            ) );

            if ( $existing_id ) {
                // Update existing cadet (all fields except cadet_no)
                $update_data = $data;
                unset( $update_data['cadet_no'] );
                if ( ! empty( $update_data ) ) {
                    $wpdb->update( $table, $update_data, array( 'id' => $existing_id ) );
                }
                $update_count++;
            } else {
                // Insert new cadet
                $inserted = $wpdb->insert( $table, $data );
                if ( $inserted ) {
                    $success_count++;
                } else {
                    $error_count++;
                    $errors[] = "Insert failed for $cadet_no: " . $wpdb->last_error;
                }
            }
        }

        fclose( $handle );

        $message = "Import complete! New: $success_count | Updated: $update_count | Errors: $error_count.";
        if ( ! empty( $errors ) ) {
            $message .= ' Issues: ' . implode( '; ', array_slice( $errors, 0, 3 ) ) . ( count( $errors ) > 3 ? '...' : '' );
        }

        wp_send_json_success( $message );
    }
}

new CD_Importer();
