<?php
/**
 * Database Setup
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CD_DB {

    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $table_cadets = $wpdb->prefix . 'cd_cadets';
        $table_documents = $wpdb->prefix . 'cd_documents';

        $sql1 = "CREATE TABLE $table_cadets (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            cadet_no varchar(50) NOT NULL,
            name varchar(100) NOT NULL,
            father_name varchar(100) NOT NULL,
            class varchar(50) NOT NULL,
            house varchar(50) DEFAULT NULL,
            monthly_fee int(11) DEFAULT 0,
            dob date DEFAULT NULL,
            blood_group varchar(10) DEFAULT NULL,
            address text DEFAULT NULL,
            phone varchar(50) DEFAULT NULL,
            profile_pic text DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY cadet_no (cadet_no)
        ) $charset_collate;";

        $sql2 = "CREATE TABLE $table_documents (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            cadet_id mediumint(9) NOT NULL,
            doc_type varchar(50) NOT NULL,
            file_name varchar(255) NOT NULL,
            file_url varchar(1000) NOT NULL,
            uploaded_at timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        $table_attendance = $wpdb->prefix . 'cd_attendance';
        $sql3 = "CREATE TABLE $table_attendance (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            cadet_id mediumint(9) NOT NULL,
            date date NOT NULL,
            status varchar(20) NOT NULL,
            marked_by mediumint(9) NOT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY cadet_date (cadet_id, date)
        ) $charset_collate;";

        $table_fees = $wpdb->prefix . 'cd_fees';
        $sql4 = "CREATE TABLE $table_fees (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            cadet_id mediumint(9) NOT NULL,
            fee_month varchar(20) NOT NULL,
            amount int(11) NOT NULL,
            paid_amount int(11) DEFAULT 0,
            status varchar(20) DEFAULT 'unpaid',
            due_date date NOT NULL,
            generated_at timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY cadet_month (cadet_id, fee_month)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql1 );
        dbDelta( $sql2 );
        dbDelta( $sql3 );
        dbDelta( $sql4 );

        // Add custom Staff role (General/Legacy)
        add_role( 'cd_staff', 'Cadet Staff', array( 'read' => true ) );
        
        // Add Specific Roles
        add_role( 'cd_house_master', 'House Master', array( 'read' => true ) );
        add_role( 'cd_accountant', 'Accountant', array( 'read' => true ) );
        add_role( 'cd_controller_exam', 'Controller of Examination', array( 'read' => true ) );
    }
}
