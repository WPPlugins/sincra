<?php
/**
 * Plugin Name:       Sincra – AI Chatbot for Your Website
 * Plugin URI:        https://sincra.cloud/en/docs/install/wordpress
 * Description:       Adds the Sincra AI chatbot to every page of your site. It answers visitors from your own content and emails you each lead.
 * Version:           1.0.4
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Sincra
 * Author URI:        https://sincra.cloud
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sincra
 *
 * @package Sincra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SINCRA_VERSION', '1.0.4' );
define( 'SINCRA_OPTION_ACCOUNT_ID', 'sincra_account_id' );
define( 'SINCRA_OPTION_REVIEW_DISMISSED', 'sincra_review_dismissed' );
define( 'SINCRA_APP_URL', 'https://sincra.cloud' );

/*
 * Public site key of the Cloudflare Turnstile check that protects the chat.
 * It is the same key the Sincra dashboard puts in the install code.
 */
define( 'SINCRA_TURNSTILE_SITE_KEY', '0x4AAAAAAD9fxj1afuaZGKjJ' );

/**
 * Returns the saved Sincra account ID, or an empty string.
 *
 * @return string
 */
function sincra_get_account_id() {
	$account_id = get_option( SINCRA_OPTION_ACCOUNT_ID, '' );

	return is_string( $account_id ) ? $account_id : '';
}

/**
 * Returns the host name of this site, as Sincra expects it in "Allowed domains".
 *
 * @return string
 */
function sincra_get_site_host() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );

	return is_string( $host ) ? $host : '';
}

/**
 * Keeps only the account ID from what the user typed or pasted.
 *
 * Accepts the account ID alone or the whole install code from the Sincra
 * dashboard. Anything else is rejected and the previous value is kept.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function sincra_sanitize_account_id( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';

	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '/data-tenant-id\s*=\s*["\']([A-Za-z0-9_-]{6,128})["\']/', $value, $matches ) ) {
		return $matches[1];
	}

	if ( preg_match( '/^[A-Za-z0-9_-]{6,128}$/', $value ) ) {
		return $value;
	}

	add_settings_error(
		SINCRA_OPTION_ACCOUNT_ID,
		'sincra_invalid_account_id',
		__( 'That does not look like a Sincra account ID or install code. Nothing was changed.', 'sincra' )
	);

	return sincra_get_account_id();
}

/**
 * Registers the single setting of the plugin.
 */
function sincra_register_settings() {
	register_setting(
		'sincra',
		SINCRA_OPTION_ACCOUNT_ID,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sincra_sanitize_account_id',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'sincra_register_settings' );

/**
 * Adds the settings page under Settings.
 */
function sincra_add_settings_page() {
	add_options_page(
		__( 'Sincra', 'sincra' ),
		__( 'Sincra', 'sincra' ),
		'manage_options',
		'sincra',
		'sincra_render_settings_page'
	);
}
add_action( 'admin_menu', 'sincra_add_settings_page' );

/**
 * Adds a Settings link on the Plugins screen.
 *
 * @param string[] $links Existing links.
 * @return string[]
 */
function sincra_plugin_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=sincra' ) ),
		esc_html__( 'Settings', 'sincra' )
	);

	array_unshift( $links, $settings_link );

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'sincra_plugin_action_links' );

/**
 * Returns the sign-up URL opened from the settings page.
 *
 * Since 1.0.2 it opens the Spanish sign-up page when the WordPress dashboard of the person who clicks is in Spanish, and it
 * carries three fixed UTM values so Sincra can tell that the sign-up came from this plugin. Since 1.0.4 it adds a fourth,
 * utm_content=woocommerce, when WooCommerce is active. They are the same for every site and identify no one. Nothing is
 * sent from the WordPress server: the address is only opened when the administrator clicks the button.
 *
 * @param string $site_host Host of this site.
 * @return string
 */
function sincra_get_register_url( $site_host ) {
	$locale = function_exists( 'get_user_locale' ) ? get_user_locale() : get_locale();
	$path   = ( 0 === strpos( (string) $locale, 'es' ) ) ? '/es/register' : '/en/register';

	$args = array(
		'website'      => rawurlencode( $site_host ),
		'utm_source'   => 'wordpress',
		'utm_medium'   => 'plugin',
		'utm_campaign' => 'settings',
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$args['utm_content'] = 'woocommerce';
	}

	return add_query_arg( $args, SINCRA_APP_URL . $path );
}

/**
 * Renders the settings page.
 */
function sincra_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$account_id   = sincra_get_account_id();
	$site_host    = sincra_get_site_host();
	$register_url = sincra_get_register_url( $site_host );
	$widget_url   = SINCRA_APP_URL . '/en/dashboard/widget';
	$show_review  = '' !== $account_id && ! get_option( SINCRA_OPTION_REVIEW_DISMISSED, false );
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Sincra', 'sincra' ); ?></h1>

		<p>
			<?php echo esc_html__( 'Sincra is an AI chatbot that answers your visitors from your own content. This plugin adds it to every page of this site.', 'sincra' ); ?>
		</p>

		<?php if ( '' === $account_id ) : ?>
			<div class="notice notice-info inline">
				<p>
					<strong><?php echo esc_html__( 'Not connected yet.', 'sincra' ); ?></strong>
					<?php echo esc_html__( 'The chatbot is not shown on this site until you save your account ID below.', 'sincra' ); ?>
				</p>
				<p>
					<a class="button button-secondary" href="<?php echo esc_url( $register_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html__( 'Create your free Sincra account', 'sincra' ); ?>
					</a>
				</p>
			</div>
		<?php else : ?>
			<div class="notice notice-success inline">
				<p>
					<strong><?php echo esc_html__( 'Connected.', 'sincra' ); ?></strong>
					<?php echo esc_html__( 'The Sincra code is added to every page of this site.', 'sincra' ); ?>
				</p>
				<p id="sincra-connection-status" aria-live="polite" hidden></p>
				<p>
					<?php echo esc_html__( 'On WooCommerce product pages it also adds a spot for the Sincra question box. Turn the box on in Sincra, under Widget > Question box on product pages.', 'sincra' ); ?>
				</p>
			</div>
			<div class="notice notice-warning inline" id="sincra-domains-warning">
				<p>
					<?php
					printf(
						/* translators: %s: host name of this site, for example example.com */
						esc_html__( 'One more step in Sincra: the chatbot only answers on the domains listed under Allowed domains. This site is %s. Add it there if it is not on the list yet.', 'sincra' ),
						'<code>' . esc_html( $site_host ) . '</code>'
					);
					?>
				</p>
				<p>
					<a class="button button-secondary" href="<?php echo esc_url( $widget_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html__( 'Open Widget in Sincra', 'sincra' ); ?>
					</a>
				</p>
			</div>
			<?php if ( $show_review ) : ?>
				<div class="notice notice-info inline" id="sincra-review" hidden>
					<p><?php echo esc_html__( 'Is Sincra helping on your site? A short review on WordPress.org helps other site owners decide.', 'sincra' ); ?></p>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="sincra_dismiss_review" />
						<?php wp_nonce_field( 'sincra_dismiss_review' ); ?>
						<p>
							<a class="button button-primary" href="https://wordpress.org/support/plugin/sincra/reviews/#new-post" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Write a review', 'sincra' ); ?></a>
							<button type="submit" class="button button-secondary"><?php echo esc_html__( "Don't show again", 'sincra' ); ?></button>
						</p>
					</form>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<form action="options.php" method="post">
			<?php settings_fields( 'sincra' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="sincra_account_id"><?php echo esc_html__( 'Account ID', 'sincra' ); ?></label>
					</th>
					<td>
						<input
							type="text"
							class="regular-text code"
							id="sincra_account_id"
							name="<?php echo esc_attr( SINCRA_OPTION_ACCOUNT_ID ); ?>"
							value="<?php echo esc_attr( $account_id ); ?>"
							autocomplete="off"
							spellcheck="false"
						/>
						<p class="description">
							<?php echo esc_html__( 'In Sincra, open Widget and copy your install code. Paste the whole code here: the plugin keeps only your account ID. Leave the field empty to remove the chatbot from this site.', 'sincra' ); ?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Since 1.0.4: on Settings > Sincra, once the account ID is saved, checks from the administrator's browser whether Sincra
 * answers on this site. The browser asks sincra.cloud for the public settings of the chatbot with check=1, which tells
 * Sincra not to count the request as a visit. Nothing is sent from the WordPress server.
 *
 * @param string $hook_suffix The current admin page.
 */
function sincra_admin_enqueue( $hook_suffix ) {
	if ( 'settings_page_sincra' !== $hook_suffix ) {
		return;
	}
	$account_id = sincra_get_account_id();
	if ( '' === $account_id ) {
		return;
	}

	wp_enqueue_script(
		'sincra-admin',
		plugins_url( 'admin.js', __FILE__ ),
		array(),
		SINCRA_VERSION,
		array( 'in_footer' => true )
	);
	wp_localize_script(
		'sincra-admin',
		'sincraAdmin',
		array(
			'appUrl'    => SINCRA_APP_URL,
			'accountId' => $account_id,
			'i18n'      => array(
				'checking' => __( 'Checking whether Sincra answers on this site…', 'sincra' ),
				'active'   => __( 'Sincra answers on this site.', 'sincra' ),
				'notYet'   => sprintf(
					/* translators: %s: host name of this site, for example example.com */
					__( 'Sincra doesn\'t answer on this site yet. In Sincra, check that %s is under Widget > Allowed domains, that "Show the widget on your website" is on, and that your account is active: a new account becomes active when you verify your email.', 'sincra' ),
					sincra_get_site_host()
				),
				'error'    => __( 'We couldn\'t check whether Sincra answers on this site. Reload this page to try again.', 'sincra' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sincra_admin_enqueue' );

/**
 * Since 1.0.4: "Don't show again" on the review notice of Settings > Sincra.
 */
function sincra_dismiss_review() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'sincra_dismiss_review' );
	update_option( SINCRA_OPTION_REVIEW_DISMISSED, 1, false );
	wp_safe_redirect( admin_url( 'options-general.php?page=sincra' ) );
	exit;
}
add_action( 'admin_post_sincra_dismiss_review', 'sincra_dismiss_review' );

/**
 * Loads the Sincra widget script on the public pages of the site.
 */
function sincra_enqueue_widget() {
	if ( '' === sincra_get_account_id() ) {
		return;
	}

	wp_enqueue_script(
		'sincra-widget',
		SINCRA_APP_URL . '/embed.js',
		array(),
		SINCRA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sincra_enqueue_widget' );

/**
 * Keeps optimization plugins from copying, combining or delaying the widget script, so every
 * site always loads the current version from Sincra.
 *
 * LiteSpeed Cache skips scripts marked data-no-optimize. WP Rocket skips data-no-minify when it
 * minifies and nowprocket when it delays JavaScript.
 *
 * @param string $tag    The script tag.
 * @param string $handle The script handle.
 * @return string
 */
function sincra_script_loader_tag( $tag, $handle ) {
	if ( 'sincra-widget' !== $handle || false !== strpos( $tag, 'data-no-optimize' ) ) {
		return $tag;
	}

	return preg_replace( '/<script\b/', '<script data-no-optimize="1" data-no-minify="1" nowprocket', $tag, 1 );
}
add_filter( 'script_loader_tag', 'sincra_script_loader_tag', 10, 2 );

/**
 * Adds the widget script to the external files that WP Rocket and SiteGround Optimizer must
 * not minify or combine.
 *
 * @param mixed $paths Excluded external paths.
 * @return array
 */
function sincra_exclude_external_js( $paths ) {
	$paths   = is_array( $paths ) ? $paths : array();
	$paths[] = 'sincra.cloud/embed.js';

	return $paths;
}
add_filter( 'rocket_minify_excluded_external_js', 'sincra_exclude_external_js' );
add_filter( 'sgo_javascript_combine_excluded_external_paths', 'sincra_exclude_external_js' );

/**
 * Prints the widget element with the account ID in the footer.
 */
function sincra_print_widget_element() {
	$account_id = sincra_get_account_id();

	if ( '' === $account_id ) {
		return;
	}

	printf(
		'<sincra-widget data-tenant-id="%1$s" data-turnstile-sitekey="%2$s" data-api-host="%3$s" data-mode="web"></sincra-widget>' . "\n",
		esc_attr( $account_id ),
		esc_attr( SINCRA_TURNSTILE_SITE_KEY ),
		esc_url( SINCRA_APP_URL )
	);
}
add_action( 'wp_footer', 'sincra_print_widget_element', 5 );

/**
 * Since 1.0.3. Prints the empty spot where Sincra shows its question box, on WooCommerce product
 * pages: below the product summary and above the tabs (woocommerce_after_single_product_summary,
 * before the tabs at priority 10). It stays empty and takes no space until the question box is
 * turned on in Sincra. Nothing is sent from the WordPress server.
 *
 * To stop the plugin from adding it: add_filter( 'sincra_auto_question_box', '__return_false' );
 */
function sincra_print_question_box() {
	if ( '' === sincra_get_account_id() ) {
		return;
	}

	if ( ! apply_filters( 'sincra_auto_question_box', true ) ) {
		return;
	}

	echo '<div data-sincra-ask></div>' . "\n";
}
add_action( 'woocommerce_after_single_product_summary', 'sincra_print_question_box', 5 );

/**
 * Since 1.0.3. The [sincra_ask] shortcode places the question box anywhere, for themes or page
 * builders that do not run the WooCommerce product hooks.
 *
 * @return string
 */
function sincra_question_box_shortcode() {
	if ( '' === sincra_get_account_id() ) {
		return '';
	}

	return '<div data-sincra-ask></div>';
}
add_shortcode( 'sincra_ask', 'sincra_question_box_shortcode' );
