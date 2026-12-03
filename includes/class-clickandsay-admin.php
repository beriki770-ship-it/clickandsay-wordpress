<?php
/**
 * Settings > ClickAndSay screen.
 *
 * @package ClickAndSay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin page built on the Settings API.
 */
class ClickAndSay_Admin {

	const PAGE  = 'clickandsay';
	const CHECK = 'clickandsay_check';

	/**
	 * Hook in.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'styles' ) );
		add_action( 'admin_post_' . self::CHECK, array( __CLASS__, 'handle_check' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( CLICKANDSAY_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Add the page under Settings.
	 */
	public static function menu() {
		add_options_page( 'ClickAndSay', 'ClickAndSay', 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
	}

	/**
	 * "Settings" link on the Plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=' . self::PAGE );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'clickandsay' ) . '</a>' );
		return $links;
	}

	/**
	 * Register the option and fields.
	 */
	public static function register() {
		register_setting(
			self::PAGE,
			ClickAndSay_Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'ClickAndSay_Settings', 'sanitize' ),
				'default'           => ClickAndSay_Settings::defaults(),
			)
		);

		add_settings_section( 'clickandsay_connect', __( '1. Connect your project', 'clickandsay' ), array( __CLASS__, 'section_connect' ), self::PAGE );
		add_settings_field( 'clickandsay_token', __( 'Project key', 'clickandsay' ), array( __CLASS__, 'field_token' ), self::PAGE, 'clickandsay_connect', array( 'label_for' => 'clickandsay_token' ) );

		add_settings_section( 'clickandsay_show', __( '2. Turn it on', 'clickandsay' ), '__return_false', self::PAGE );
		add_settings_field( 'clickandsay_enabled', __( 'Widget', 'clickandsay' ), array( __CLASS__, 'field_enabled' ), self::PAGE, 'clickandsay_show', array( 'label_for' => 'clickandsay_enabled' ) );
		add_settings_field( 'clickandsay_visibility', __( 'Load it for', 'clickandsay' ), array( __CLASS__, 'field_visibility' ), self::PAGE, 'clickandsay_show' );
	}

	/**
	 * Page CSS, only on our screen.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public static function styles( $hook ) {
		if ( 'settings_page_' . self::PAGE !== $hook ) {
			return;
		}
		wp_enqueue_style( 'clickandsay-admin', CLICKANDSAY_URL . 'assets/admin.css', array(), CLICKANDSAY_VERSION );
	}

	/**
	 * Intro for the connect section.
	 */
	public static function section_connect() {
		echo '<p>' . esc_html__( 'Open your ClickAndSay dashboard, copy the feedback link of this project and paste it here. The plugin keeps only the key from it.', 'clickandsay' ) . '</p>';
		printf(
			'<p><a class="button clickandsay-open" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a></p>',
			esc_url( CLICKANDSAY_BASE . 'admin.html' ),
			esc_html__( 'Open ClickAndSay dashboard', 'clickandsay' ),
			esc_html__( '(opens in a new tab)', 'clickandsay' )
		);
	}

	/**
	 * Project key field.
	 */
	public static function field_token() {
		$s = ClickAndSay_Settings::get();
		printf(
			'<input type="text" class="regular-text code" id="clickandsay_token" name="%1$s[token]" value="%2$s" autocomplete="off" spellcheck="false" aria-describedby="clickandsay_token_help" />',
			esc_attr( ClickAndSay_Settings::OPTION ),
			esc_attr( $s['token'] )
		);
		echo '<p class="description" id="clickandsay_token_help">' . esc_html__( 'The key or the whole link, for example https://clickandsay.com/?feedback=abc123xyz0. The widget loads without it, but this site then stays unlinked from your project: ClickAndSay cannot confirm the site is yours and the Check connection button does not work. Paste it here.', 'clickandsay' ) . '</p>';
	}

	/**
	 * On/off switch.
	 */
	public static function field_enabled() {
		$s = ClickAndSay_Settings::get();
		printf(
			'<label><input type="checkbox" id="clickandsay_enabled" name="%1$s[enabled]" value="1" %2$s /> %3$s</label>',
			esc_attr( ClickAndSay_Settings::OPTION ),
			checked( 1, (int) $s['enabled'], false ),
			esc_html__( 'Load the ClickAndSay script on my site', 'clickandsay' )
		);
		echo '<p class="description">' . esc_html__( 'Until you tick this, the plugin adds nothing to your pages and contacts no outside server. The script loads in the footer and stays invisible until someone opens your feedback link.', 'clickandsay' ) . '</p>';
	}

	/**
	 * Who gets the script.
	 */
	public static function field_visibility() {
		$s    = ClickAndSay_Settings::get();
		$name = ClickAndSay_Settings::OPTION;
		$opts = array(
			'everyone'  => __( 'Everyone', 'clickandsay' ),
			'logged_in' => __( 'Logged-in users only', 'clickandsay' ),
			'roles'     => __( 'Only these roles', 'clickandsay' ),
		);
		echo '<fieldset><legend class="screen-reader-text">' . esc_html__( 'Load it for', 'clickandsay' ) . '</legend>';
		foreach ( $opts as $value => $label ) {
			printf(
				'<label class="clickandsay-radio"><input type="radio" name="%1$s[visibility]" value="%2$s" %3$s /> %4$s</label><br />',
				esc_attr( $name ),
				esc_attr( $value ),
				checked( $s['visibility'], $value, false ),
				esc_html( $label )
			);
		}
		echo '<div class="clickandsay-roles">';
		foreach ( wp_roles()->get_names() as $role => $role_name ) {
			printf(
				'<label><input type="checkbox" name="%1$s[roles][]" value="%2$s" %3$s /> %4$s</label>',
				esc_attr( $name ),
				esc_attr( $role ),
				checked( in_array( $role, (array) $s['roles'], true ), true, false ),
				esc_html( translate_user_role( $role_name ) )
			);
		}
		echo '</div></fieldset>';
		echo '<p class="description">' . esc_html__( 'Handy while a site is still in review: load the widget only for your client\'s account.', 'clickandsay' ) . '</p>';
	}

	/**
	 * Ask clickandsay.com whether the key belongs to a live project. Runs only when the admin presses the button.
	 */
	public static function handle_check() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'clickandsay' ), 403 );
		}
		check_admin_referer( self::CHECK );

		$s      = ClickAndSay_Settings::get();
		$result = array( 'ok' => false );
		if ( '' !== $s['token'] ) {
			$url  = add_query_arg(
				array(
					'action' => 'status',
					'token'  => $s['token'],
				),
				CLICKANDSAY_BASE . 'api.php'
			);
			$resp = wp_safe_remote_get( $url, array( 'timeout' => 8 ) );
			if ( is_wp_error( $resp ) ) {
				$result['error'] = 'unreachable';
			} else {
				$body = json_decode( wp_remote_retrieve_body( $resp ), true );
				if ( is_array( $body ) && ! empty( $body['ok'] ) ) {
					$result = array(
						'ok'     => true,
						'active' => ! empty( $body['active'] ),
						'name'   => isset( $body['siteName'] ) ? sanitize_text_field( (string) $body['siteName'] ) : '',
					);
				} else {
					$result['error'] = 'unknown';
				}
			}
		} else {
			$result['error'] = 'nokey';
		}
		set_transient( 'clickandsay_check_' . get_current_user_id(), $result, 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'options-general.php?page=' . self::PAGE . '&clickandsay_checked=1' ) );
		exit;
	}

	/**
	 * Status box at the top of the page.
	 *
	 * @param array $s Settings.
	 */
	private static function status_box( $s ) {
		$items = array();
		if ( '' === $s['token'] ) {
			$items[] = array( 'todo', __( 'No project connected yet.', 'clickandsay' ) );
		} else {
			$items[] = array( 'done', __( 'Project key saved.', 'clickandsay' ) );
		}
		$items[] = $s['enabled']
			? array( 'done', __( 'The script loads in the footer of your public pages. Never in wp-admin.', 'clickandsay' ) )
			: array( 'todo', __( 'Widget is off. Nothing is added to your pages.', 'clickandsay' ) );

		$key   = 'clickandsay_check_' . get_current_user_id();
		$check = get_transient( $key );
		if ( is_array( $check ) ) {
			delete_transient( $key );
			if ( ! empty( $check['ok'] ) ) {
				if ( $check['name'] ) {
					/* translators: %s: project name from the ClickAndSay dashboard. */
					$msg = sprintf( __( 'Connected to "%s".', 'clickandsay' ), $check['name'] );
				} else {
					$msg = __( 'Connected.', 'clickandsay' );
				}
				if ( $check['active'] ) {
					$items[] = array( 'done', $msg );
				} else {
					$items[] = array( 'todo', $msg . ' ' . __( 'The project is paused in your dashboard.', 'clickandsay' ) );
				}
			} elseif ( isset( $check['error'] ) && 'unreachable' === $check['error'] ) {
				$items[] = array( 'todo', __( 'clickandsay.com did not answer. Try again in a minute.', 'clickandsay' ) );
			} else {
				$items[] = array( 'todo', __( 'ClickAndSay does not know this key. Copy the link again from your dashboard.', 'clickandsay' ) );
			}
		}

		echo '<ul class="clickandsay-status">';
		foreach ( $items as $item ) {
			printf(
				'<li class="is-%1$s"><span class="screen-reader-text">%2$s </span>%3$s</li>',
				esc_attr( $item[0] ),
				'done' === $item[0] ? esc_html__( 'Done:', 'clickandsay' ) : esc_html__( 'Open:', 'clickandsay' ),
				esc_html( $item[1] )
			);
		}
		echo '</ul>';
	}

	/**
	 * Render the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s = ClickAndSay_Settings::get();
		?>
		<div class="wrap clickandsay-wrap">
			<h1 class="clickandsay-title">
				<img src="<?php echo esc_url( CLICKANDSAY_URL . 'assets/logo.svg' ); ?>" width="36" height="36" alt="" />
				ClickAndSay
			</h1>
			<p class="clickandsay-lead"><?php esc_html_e( 'Your clients click on the spot that bugs them and say what should change. You get it as a task with a screenshot.', 'clickandsay' ); ?></p>
			<?php
			self::status_box( $s );
			?>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
			<?php if ( '' !== $s['token'] ) : ?>
				<div class="clickandsay-card">
					<h2><?php esc_html_e( 'Check and share', 'clickandsay' ); ?></h2>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="clickandsay-inline">
						<input type="hidden" name="action" value="<?php echo esc_attr( self::CHECK ); ?>" />
						<?php wp_nonce_field( self::CHECK ); ?>
						<?php submit_button( __( 'Check connection', 'clickandsay' ), 'secondary', 'submit', false ); ?>
					</form>
					<a class="button" href="<?php echo esc_url( add_query_arg( 'feedback', $s['token'], home_url( '/' ) ) ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Try the feedback link', 'clickandsay' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'clickandsay' ); ?></span>
					</a>
					<p class="description"><?php esc_html_e( '"Check connection" asks clickandsay.com for this project\'s name and status. It sends only the project key.', 'clickandsay' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
