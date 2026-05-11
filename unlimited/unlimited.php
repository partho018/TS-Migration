<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Kangaroos cannot jump here' );
}

// Block license check
add_filter( 'pre_http_request', function( $pre, $parsed_args, $url ){
	if ( strpos( $url, 'https://redirect.wp-migration.com/v1/check/unlimited-extension/' ) !== false ) {
		return new WP_Error();
	} else {
		return $pre;
	}
}, 10, 3 );

// Plugin Basename
define( 'AI1WMUE_PLUGIN_BASENAME', 'all-in-one-wp-migration/unlimited/unlimited.php' );

// Plugin Path
define( 'AI1WMUE_PATH', dirname( __FILE__ ) );

// Plugin URL
define( 'AI1WMUE_URL', untrailingslashit( AI1WM_URL . '/unlimited' ) );



// Include constants
require_once AI1WMUE_PATH . DIRECTORY_SEPARATOR . 'constants.php';

// Include functions
require_once AI1WMUE_PATH . DIRECTORY_SEPARATOR . 'functions.php';

// Include loader
require_once AI1WMUE_PATH . DIRECTORY_SEPARATOR . 'loader.php';

// ===========================================================================
// = All app initialization is done in Ai1wmue_Main_Controller __constructor =
// ===========================================================================
$unlimited_controller = new Ai1wmue_Main_Controller( 'AI1WMUE', 'file' );

