<?php
/**
 * Replacement rules: storage, sanitizing and front-end output.
 *
 * @package HTCReplace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads, cleans and outputs the rules.
 */
class HTCReplace_Rules {

	const TAGS    = 'html_tag_replace';
	const CLASSES = 'html_class_replace';

	/**
	 * Tags that can never be used as a replacement.
	 */
	const BLOCKED_TAGS = array( 'script', 'style', 'iframe', 'object', 'embed', 'link', 'meta', 'base', 'html', 'head', 'body', 'template', 'noscript', 'title' );

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'migrate' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 100 );
	}

	/**
	 * Saved rows of one option.
	 *
	 * @param string $option Option name.
	 * @return array
	 */
	public static function get_rows( $option ) {
		$value = get_option( $option );
		$rows  = is_array( $value ) && isset( $value['repeater_data'] ) ? $value['repeater_data'] : array();

		return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : array();
	}

	/**
	 * Reduce a value to a safe tag name, or an empty string.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function clean_tag( $value ) {
		if ( ! is_string( $value ) || ! preg_match( '/^[\s<]*([a-z][a-z0-9-]*)/i', $value, $match ) ) {
			return '';
		}

		$tag = strtolower( $match[1] );

		return in_array( $tag, self::BLOCKED_TAGS, true ) ? '' : $tag;
	}

	/**
	 * Clean a list of class names. Leading dots are removed.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function clean_class( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}

		$names = preg_split( '/\s+/', sanitize_text_field( $value ), -1, PREG_SPLIT_NO_EMPTY );

		foreach ( $names as $index => $name ) {
			$names[ $index ] = ltrim( $name, '.' );
		}

		return implode( ' ', array_filter( $names, 'strlen' ) );
	}

	/**
	 * Tag rules that are complete and safe to run.
	 *
	 * @return array
	 */
	public static function tag_rules() {
		$rules = array();

		foreach ( self::get_rows( self::TAGS ) as $row ) {
			$old = isset( $row['html_old_tag'] ) && is_string( $row['html_old_tag'] ) ? trim( $row['html_old_tag'] ) : '';
			$new = self::clean_tag( isset( $row['html_new_tag'] ) ? $row['html_new_tag'] : '' );

			if ( '' !== $old && '' !== $new ) {
				$rules[] = array(
					'html_old_tag' => $old,
					'html_new_tag' => $new,
				);
			}
		}

		return $rules;
	}

	/**
	 * Class rules that are complete.
	 *
	 * @return array
	 */
	public static function class_rules() {
		$rules = array();

		foreach ( self::get_rows( self::CLASSES ) as $row ) {
			$old = self::clean_class( isset( $row['html_old_class'] ) ? $row['html_old_class'] : '' );

			if ( '' !== $old ) {
				$rules[] = array(
					'html_old_class' => $old,
					'html_new_class' => self::clean_class( isset( $row['html_new_class'] ) ? $row['html_new_class'] : '' ),
				);
			}
		}

		return $rules;
	}

	/**
	 * Load the front-end script when there is something to replace.
	 */
	public static function enqueue() {
		$tags    = self::tag_rules();
		$classes = self::class_rules();

		if ( ! $tags && ! $classes ) {
			return;
		}

		wp_enqueue_script( 'htcreplace', HTCREPLACE_URL . 'assets/app/js/replace.js', array( 'jquery' ), HTCREPLACE_VERSION, true );
		wp_localize_script(
			'htcreplace',
			'htc_data',
			array(
				'html_tag_replace'   => $tags,
				'html_class_replace' => $classes,
			)
		);
	}

	/**
	 * Move settings saved before 1.1.0 to the current format, once.
	 */
	public static function migrate() {
		if ( get_option( 'html_tag_replace_migration' ) ) {
			return;
		}

		$old_class = wp_unslash( (string) get_option( 'html_old_class', '' ) );
		$new_class = wp_unslash( (string) get_option( 'html_new_class', '' ) );
		$old_tag   = wp_unslash( (string) get_option( 'html_old_tag', '' ) );
		$new_tag   = wp_unslash( (string) get_option( 'html_new_tag', '' ) );

		if ( '' !== $old_class && '' !== $new_class ) {
			update_option(
				self::CLASSES,
				array(
					'repeater_data' => array(
						array(
							'html_old_class' => $old_class,
							'html_new_class' => $new_class,
						),
					),
				)
			);
		}

		if ( '' !== $old_tag && '' !== $new_tag ) {
			$rows = array();

			foreach ( array_filter( array_map( 'trim', explode( ',', $old_tag ) ), 'strlen' ) as $tag ) {
				$rows[] = array(
					'html_old_tag' => $tag,
					'html_new_tag' => $new_tag,
				);
			}

			update_option( self::TAGS, array( 'repeater_data' => $rows ) );
		}

		update_option( 'html_tag_replace_migration', 1 );
	}
}
