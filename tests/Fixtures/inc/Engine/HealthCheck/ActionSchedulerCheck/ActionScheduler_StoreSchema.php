<?php

if ( ! class_exists( 'ActionScheduler_StoreSchema' ) ) {
    class ActionScheduler_StoreSchema {
        public function tables_exist() {
            return ! array_diff( [ 'wp_actionscheduler_actions', 'wp_actionscheduler_claims', 'wp_actionscheduler_groups' ], $GLOBALS['wpdb']->get_col() );
        }

        public function register_tables( $force_update = false ) {
            return true;
        }
    }
}