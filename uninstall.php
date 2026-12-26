<?php
/**
 * Removes plugin data on uninstall.
 *
 * @package HTCReplace
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

foreach ( array( 'html_tag_replace', 'html_class_replace', 'html_tag_replace_migration', 'html_old_class', 'html_new_class', 'html_old_tag', 'html_new_tag' ) as $htcreplace_option ) {
	delete_option( $htcreplace_option );
}
