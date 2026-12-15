<?php
/**
 * Plugin Name: UCF Degree Blocks
 * Plugin URI: https://github.com/UCF/ucf-degree-blocks-plugin
 * Description: Degree journey blocks for UCF sites, built from the UCF React component library (UCF/ucf-react-component-library).
 * Version: 1.0.0-alpha.1
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * Author: UCF Web Communications
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * GitHub Plugin URI: UCF/ucf-degree-blocks-plugin
 * Update URI: https://packagist.org/packages/ucf/ucf-degree-blocks-plugin
 *
 * @package ucf-degree-blocks-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The blocks, written into blocks/ by ucf-react-component-library's release workflow.
 *
 * WHY file_exists: the plugin activates cleanly before its first release pull request is merged.
 * A second active copy (the library's standalone ucf-degrees zip) is handled inside the loader.
 */
if ( file_exists( __DIR__ . '/blocks/ucf-degrees.php' ) ) {
	require_once __DIR__ . '/blocks/ucf-degrees.php';
}
