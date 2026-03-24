<?php
namespace Codetrappers\CodetrappersWpPluginBoilerplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Application {
	public function boot() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	public function load_textdomain() {
		load_plugin_textdomain( 'codetrappers-wp-plugin-boilerplate', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
}
