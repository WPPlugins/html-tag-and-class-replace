<?php
/**
 * Plugin Name:       HTML Tag and Class Replace
 * Plugin URI:        https://wordpress.org/plugins/html-tag-and-class-replace/
 * Description:       Replace HTML tags and CSS classes on your website without editing theme or plugin files.
 * Version:           1.2.0
 * Requires at least: 6.0
 * Tested up to:      7.2
 * Requires PHP:      7.4
 * Author:            jahidcse
 * Author URI:        https://profiles.wordpress.org/jahidcse/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       html-tag-and-class-replace
 *
 * @package HTCReplace
 */

defined( 'ABSPATH' ) || exit;

define( 'HTCREPLACE_VERSION', '1.2.0' );
define( 'HTCREPLACE_FILE', __FILE__ );
define( 'HTCREPLACE_PATH', plugin_dir_path( __FILE__ ) );
define( 'HTCREPLACE_URL', plugin_dir_url( __FILE__ ) );

require_once HTCREPLACE_PATH . 'includes/class-htcreplace-rules.php';
require_once HTCREPLACE_PATH . 'includes/class-htcreplace-admin.php';

HTCReplace_Rules::init();
HTCReplace_Admin::init();
