<?php
/**
 * Plugin Name:       Connector for Mobilizon
 * Author:            Daniel Waxweiler
 * Author URI:        https://www.danielwaxweiler.net/
 * Description:       Display Mobilizon events in WordPress.
 * Version:           0.6.2
 * Requires at least: 5.6
 * Requires PHP:      5.4
 * License:           Apache-2.0
 */

require_once __DIR__ . '/includes/constants.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/events-list-shortcut.php';
require_once __DIR__ . '/includes/events-list-widget.php';

// Exit if this file is called directly.
if (!defined('ABSPATH')) {
  exit;
}

function mobilizon_connector_activate() {
	MobilizonConnector\Settings::setDefaultOptions();
}
register_activation_hook(__FILE__, 'mobilizon_connector_activate');

function mobilizon_connector_initialize() {
  MobilizonConnector\Settings::init();
  MobilizonConnector\EventsListShortcut::init();
}
add_action('init', 'mobilizon_connector_initialize');

function mobilizon_connector_load_scripts() {
  wp_enqueue_script(MobilizonConnector\NAME . '-js', plugins_url('front/events-loader.js', __FILE__ ));
}
add_action('wp_enqueue_scripts', 'mobilizon_connector_load_scripts');

function mobilizon_connector_register_events_list_widget() {
  register_widget('MobilizonConnector\EventsListWidget');
}
add_action('widgets_init', 'mobilizon_connector_register_events_list_widget');
