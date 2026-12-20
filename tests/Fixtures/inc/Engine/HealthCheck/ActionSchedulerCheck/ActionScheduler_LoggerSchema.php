<?php

if ( ! class_exists( 'ActionScheduler_LoggerSchema' ) ) {
    class ActionScheduler_LoggerSchema {
        public function tables_exist() {
            return ! array_diff( [ 'wp_actionscheduler_logs' ], $GLOBALS['wpdb']->get_col() );
        }

        public function register_tables( $force_update = false ) {
            return true;
        }
    }
}