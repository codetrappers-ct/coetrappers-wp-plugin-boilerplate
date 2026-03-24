<?php
/**
 * Plugin Name: Codetrappers WP Plugin Boilerplate
 * Description: Opinionated starter for building maintainable WordPress plugins.
 * Version: 0.1.0
 * Author: Codetrappers
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/src/Application.php';

$app = new \Codetrappers\CodetrappersWpPluginBoilerplate\Application();
$app->boot();
