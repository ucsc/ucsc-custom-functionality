<?php
/**
 * Uninstall routine.
 *
 * WordPress runs this file, not plugin.php, when the plugin is deleted from
 * the Plugins screen. See UCSC\Blocks\Lifecycle::uninstall() for what is
 * removed.
 *
 * @package ucsc
 */

declare(strict_types=1);

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	return;
}

require_once __DIR__ . '/vendor/autoload.php';

\UCSC\Blocks\Lifecycle::uninstall();
