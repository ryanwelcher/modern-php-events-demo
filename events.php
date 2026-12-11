<?php
/**
 * Plugin Name:       Events
 * Description:       Demo plugin for the talk "10 Modern PHP Solutions to WordPress Problems". Each git tag is one stage of the talk.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Ryan Welcher
 * License:           GPL-2.0-or-later
 * Text Domain:       events
 */

namespace Events;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/interface-logger.php';
require_once __DIR__ . '/includes/interface-event-repository.php';
require_once __DIR__ . '/includes/interface-event-renderer.php';
require_once __DIR__ . '/includes/class-event.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-wp-event-repository.php';
require_once __DIR__ . '/includes/class-template-renderer.php';
require_once __DIR__ . '/includes/class-event-meta-box.php';
require_once __DIR__ . '/includes/class-settings-page.php';
require_once __DIR__ . '/includes/class-events-controller.php';
require_once __DIR__ . '/includes/class-events-shortcode.php';
require_once __DIR__ . '/includes/class-events-widget.php';
require_once __DIR__ . '/includes/class-events-plugin.php';

$repo     = new WP_Event_Repository();
$renderer = new Template_Renderer();

// Somewhere in the bootstrap file. Good luck.
new Events_Plugin( $repo, $renderer, null, true, false );
