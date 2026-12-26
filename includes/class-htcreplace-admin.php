<?php
/**
 * Settings screen.
 *
 * @package HTCReplace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings screen built on the WordPress Settings API.
 */
class HTCReplace_Admin {

	const PAGE = 'html-tag-and-class-replace';

	/**
	 * Hook suffix of the settings screen.
	 *
	 * @var string
	 */
	private static $hook = '';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'in_admin_header', array( __CLASS__, 'hide_notices' ), 99 );
		add_filter( 'plugin_action_links_' . plugin_basename( HTCREPLACE_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Add the page under Settings.
	 */
	public static function add_menu() {
		self::$hook = (string) add_options_page(
			__( 'Tag and Class Replace', 'html-tag-and-class-replace' ),
			__( 'Tag and Class Replace', 'html-tag-and-class-replace' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Register both options. Core checks the nonce and the capability on save.
	 */
	public static function register() {
		register_setting(
			self::PAGE,
			HTCReplace_Rules::TAGS,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_tags' ),
			)
		);
		register_setting(
			self::PAGE,
			HTCReplace_Rules::CLASSES,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_classes' ),
			)
		);
	}

	/**
	 * Rows from a submitted value.
	 *
	 * @param mixed $input Raw value.
	 * @return array
	 */
	private static function rows( $input ) {
		$rows = is_array( $input ) && isset( $input['repeater_data'] ) ? $input['repeater_data'] : array();

		return is_array( $rows ) ? array_filter( $rows, 'is_array' ) : array();
	}

	/**
	 * Sanitize tag rules.
	 *
	 * @param mixed $input Raw value.
	 * @return array
	 */
	public static function sanitize_tags( $input ) {
		$clean      = array();
		$incomplete = false;

		foreach ( self::rows( $input ) as $row ) {
			$old = isset( $row['html_old_tag'] ) && is_string( $row['html_old_tag'] ) ? sanitize_text_field( $row['html_old_tag'] ) : '';
			$new = HTCReplace_Rules::clean_tag( isset( $row['html_new_tag'] ) ? $row['html_new_tag'] : '' );

			if ( '' === $old ) {
				continue;
			}

			$incomplete = $incomplete || '' === $new;
			$clean[]    = array(
				'html_old_tag' => $old,
				'html_new_tag' => $new,
			);
		}

		if ( $incomplete && function_exists( 'add_settings_error' ) && ! get_settings_errors( HTCReplace_Rules::TAGS ) ) {
			add_settings_error(
				HTCReplace_Rules::TAGS,
				'htcreplace_new_tag',
				__( 'Settings saved, but some tag rules will not run. Enter a valid new tag, such as h2, for each one.', 'html-tag-and-class-replace' ),
				'warning'
			);
		}

		return array( 'repeater_data' => $clean );
	}

	/**
	 * Sanitize class rules.
	 *
	 * @param mixed $input Raw value.
	 * @return array
	 */
	public static function sanitize_classes( $input ) {
		$clean = array();

		foreach ( self::rows( $input ) as $row ) {
			$old = HTCReplace_Rules::clean_class( isset( $row['html_old_class'] ) ? $row['html_old_class'] : '' );

			if ( '' !== $old ) {
				$clean[] = array(
					'html_old_class' => $old,
					'html_new_class' => HTCReplace_Rules::clean_class( isset( $row['html_new_class'] ) ? $row['html_new_class'] : '' ),
				);
			}
		}

		return array( 'repeater_data' => $clean );
	}

	/**
	 * Load assets on the settings screen only.
	 *
	 * @param string $hook Current screen hook.
	 */
	public static function enqueue( $hook ) {
		if ( '' === self::$hook || $hook !== self::$hook ) {
			return;
		}

		wp_enqueue_style( 'htcreplace-admin', HTCREPLACE_URL . 'assets/admin/admin.css', array(), HTCREPLACE_VERSION );
		wp_enqueue_script( 'htcreplace-admin', HTCREPLACE_URL . 'assets/admin/admin.js', array(), HTCREPLACE_VERSION, true );
	}

	/**
	 * Keep notices from other plugins off this settings screen only.
	 */
	public static function hide_notices() {
		$screen = get_current_screen();

		if ( ! $screen || '' === self::$hook || $screen->id !== self::$hook ) {
			return;
		}

		foreach ( array( 'admin_notices', 'all_admin_notices', 'user_admin_notices', 'network_admin_notices' ) as $hook ) {
			remove_all_actions( $hook );
		}
	}

	/**
	 * Render one rule row.
	 *
	 * @param array      $group Group definition from groups().
	 * @param int|string $index Row index.
	 * @param array      $row   Saved values.
	 */
	private static function render_row( $group, $index, $row ) {
		$name = $group['option'] . '[repeater_data][' . $index . ']';
		$old  = isset( $row[ $group['old_key'] ] ) && is_string( $row[ $group['old_key'] ] ) ? $row[ $group['old_key'] ] : '';
		$new  = isset( $row[ $group['new_key'] ] ) && is_string( $row[ $group['new_key'] ] ) ? $row[ $group['new_key'] ] : '';
		?>
		<div class="htcreplace-row">
			<input type="text" spellcheck="false" autocapitalize="off" autocomplete="off"
				aria-label="<?php echo esc_attr( $group['old_label'] ); ?>"
				placeholder="<?php echo esc_attr( $group['old_hint'] ); ?>"
				name="<?php echo esc_attr( $name . '[' . $group['old_key'] . ']' ); ?>"
				value="<?php echo esc_attr( $old ); ?>">
			<span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
			<input type="text" spellcheck="false" autocapitalize="off" autocomplete="off"
				aria-label="<?php echo esc_attr( $group['new_label'] ); ?>"
				placeholder="<?php echo esc_attr( $group['new_hint'] ); ?>"
				name="<?php echo esc_attr( $name . '[' . $group['new_key'] . ']' ); ?>"
				value="<?php echo esc_attr( $new ); ?>">
			<button type="button" class="htcreplace-remove" aria-label="<?php esc_attr_e( 'Remove rule', 'html-tag-and-class-replace' ); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>
		</div>
		<?php
	}

	/**
	 * The two groups of rules on the settings screen.
	 *
	 * @return array
	 */
	private static function groups() {
		return array(
			array(
				'option'    => HTCReplace_Rules::TAGS,
				'title'     => __( 'Replace tags', 'html-tag-and-class-replace' ),
				'help'      => __( 'Turn one HTML tag into another. Text, classes and other attributes stay the same.', 'html-tag-and-class-replace' ),
				'old_key'   => 'html_old_tag',
				'new_key'   => 'html_new_tag',
				'old_label' => __( 'Old tag or selector', 'html-tag-and-class-replace' ),
				'new_label' => __( 'New tag', 'html-tag-and-class-replace' ),
				'old_hint'  => '.widget h6',
				'new_hint'  => 'h2',
			),
			array(
				'option'    => HTCReplace_Rules::CLASSES,
				'title'     => __( 'Replace classes', 'html-tag-and-class-replace' ),
				'help'      => __( 'Swap a class name everywhere it is used. Leave the new class empty to remove the old one.', 'html-tag-and-class-replace' ),
				'old_key'   => 'html_old_class',
				'new_key'   => 'html_new_class',
				'old_label' => __( 'Old class', 'html-tag-and-class-replace' ),
				'new_label' => __( 'New class', 'html-tag-and-class-replace' ),
				'old_hint'  => 'old-class',
				'new_hint'  => 'new-class',
			),
		);
	}

	/**
	 * Our other plugins that are not active on this site.
	 *
	 * @return array
	 */
	private static function other_plugins() {
		$plugins = array(
			'bookelvia/bookelvia.php' => array(
				'name' => 'Bookelvia',
				'text' => __( 'Take bookings for appointments, events, hotels, car rental and tours.', 'html-tag-and-class-replace' ),
				'icon' => 'bookelvia.png',
				'url'  => 'https://wordpress.org/plugins/bookelvia/',
			),
			'disabled-source-disabled-right-click-and-content-protection/disabled-source-and-content-protection.php' => array(
				'name' => 'Disabled Source, Disabled Right Click and Content Protection',
				'text' => __( 'Discourage visitors from copying your content.', 'html-tag-and-class-replace' ),
				'icon' => 'disabled-source.jpg',
				'url'  => 'https://wordpress.org/plugins/disabled-source-disabled-right-click-and-content-protection/',
			),
		);

		foreach ( array_keys( $plugins ) as $file ) {
			if ( is_plugin_active( $file ) ) {
				unset( $plugins[ $file ] );
			}
		}

		return $plugins;
	}

	/**
	 * Render the settings screen.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap htcreplace">
			<h1><?php esc_html_e( 'Tag and Class Replace', 'html-tag-and-class-replace' ); ?></h1>
			<div class="htcreplace-layout">
				<form method="post" action="options.php">
					<?php settings_fields( self::PAGE ); ?>
					<?php foreach ( self::groups() as $group ) : ?>
						<?php $rows = HTCReplace_Rules::get_rows( $group['option'] ); ?>
						<div class="htcreplace-card" data-next="<?php echo esc_attr( (string) max( 1, count( $rows ) ) ); ?>">
							<h2><?php echo esc_html( $group['title'] ); ?></h2>
							<p><?php echo esc_html( $group['help'] ); ?></p>
							<div class="htcreplace-labels" aria-hidden="true">
								<span><?php echo esc_html( $group['old_label'] ); ?></span>
								<span><?php echo esc_html( $group['new_label'] ); ?></span>
							</div>
							<div class="htcreplace-rows">
								<?php
								foreach ( $rows ? $rows : array( array() ) as $index => $row ) {
									self::render_row( $group, $index, $row );
								}
								?>
							</div>
							<template><?php self::render_row( $group, '__INDEX__', array() ); ?></template>
							<button type="button" class="button htcreplace-add"><?php esc_html_e( 'Add rule', 'html-tag-and-class-replace' ); ?></button>
						</div>
					<?php endforeach; ?>
					<?php submit_button(); ?>
				</form>
				<aside class="htcreplace-side">
					<div class="htcreplace-card">
						<h2><?php esc_html_e( 'Choosing what to replace', 'html-tag-and-class-replace' ); ?></h2>
						<p><code>h6</code><br><?php esc_html_e( 'Every h6 on the page.', 'html-tag-and-class-replace' ); ?></p>
						<p><code>.widget h6</code><br><?php esc_html_e( 'Only h6 tags inside an element with the class widget.', 'html-tag-and-class-replace' ); ?></p>
						<p><code>h6.title</code><br><?php esc_html_e( 'Only h6 tags with the class title.', 'html-tag-and-class-replace' ); ?></p>
					</div>
					<div class="htcreplace-card">
						<h2><?php esc_html_e( 'Checking the result', 'html-tag-and-class-replace' ); ?></h2>
						<p><?php esc_html_e( 'Replacements run in the browser. Right-click the element and choose Inspect to see them. View Source shows the original HTML.', 'html-tag-and-class-replace' ); ?></p>
						<p><?php esc_html_e( 'If nothing changes, clear your site cache and reload.', 'html-tag-and-class-replace' ); ?></p>
					</div>
					<?php $plugins = self::other_plugins(); ?>
					<?php if ( $plugins ) : ?>
						<div class="htcreplace-card">
							<h2><?php esc_html_e( 'More free plugins from us', 'html-tag-and-class-replace' ); ?></h2>
							<?php foreach ( $plugins as $plugin ) : ?>
								<div class="htcreplace-promo">
									<img src="<?php echo esc_url( HTCREPLACE_URL . 'assets/admin/images/' . $plugin['icon'] ); ?>" width="48" height="48" alt="">
									<div>
										<a href="<?php echo esc_url( $plugin['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $plugin['name'] ); ?></a>
										<p><?php echo esc_html( $plugin['text'] ); ?></p>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<div class="htcreplace-card">
						<h2><?php esc_html_e( 'Need help?', 'html-tag-and-class-replace' ); ?></h2>
						<p>
							<a href="https://wordpress.org/support/plugin/html-tag-and-class-replace/" target="_blank" rel="noopener"><?php esc_html_e( 'Get support', 'html-tag-and-class-replace' ); ?></a><br>
							<a href="https://wpassisthub.com/contact/" target="_blank" rel="noopener"><?php esc_html_e( 'Hire us for custom work', 'html-tag-and-class-replace' ); ?></a><br>
							<a href="https://wordpress.org/support/plugin/html-tag-and-class-replace/reviews/#new-post" target="_blank" rel="noopener"><?php esc_html_e( 'Rate the plugin', 'html-tag-and-class-replace' ); ?></a>
						</p>
					</div>
				</aside>
			</div>
		</div>
		<?php
	}

	/**
	 * Add a Settings link to the plugin row.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$links[] = sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ), esc_html__( 'Settings', 'html-tag-and-class-replace' ) );

		return $links;
	}
}
