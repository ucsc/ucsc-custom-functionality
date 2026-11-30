<?php
/**
 * Add Plugin settings and info page
 *
 * This file contains functions to add a settings/info page below WordPress Settings menu
 *
 * @package      ucsc
 * @since        1.7.0
 * @link         https://github.com/ucsc/ucsc-custom-functionality.git
 * @author       UC Santa Cruz
 * @license      http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

if ( ! function_exists( 'ucsc_add_settings_page' ) ) {
	/**
	 * Register the plugin's page under the Settings menu.
	 *
	 * @return void
	 */
	function ucsc_add_settings_page() {
		add_options_page( 'UCSC Custom Functionality plugin page', 'UCSC Custom Functionality', 'manage_options', 'ucsc-custom-functionality-settings', 'ucsc_render_plugin_settings_page' );
	}
}
add_action( 'admin_menu', 'ucsc_add_settings_page' );


if ( ! function_exists( 'ucsc_render_plugin_settings_page' ) ) {
	/**
	 * Render the settings page.
	 *
	 * Note: this page registers no settings, so there is no Settings API
	 * usage. It lists what the plugin provides, links to the release notes,
	 * and has one form, which clears the News block cache through
	 * ucsc_handle_clear_news_cache().
	 *
	 * @link https://developer.wordpress.org/plugins/settings/custom-settings-page/
	 *
	 * @return void
	 */
	function ucsc_render_plugin_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$plugin_data = get_plugin_data( UCSC_DIR . '/plugin.php' );
		// Set by ucsc_handle_clear_news_cache() on its redirect; only selects a notice.
		$cache_status = isset( $_GET['ucsc-news-cache'] ) ? sanitize_key( wp_unslash( $_GET['ucsc-news-cache'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wrap cf-admin-settings-page">
			<h1><?php echo esc_html( $plugin_data['Name'] ); ?></h1>
			<?php if ( 'cleared' === $cache_status ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'The News block cache is cleared.', 'ucsc' ); ?></p></div>
			<?php endif; ?>
			<h2>Version: <?php echo esc_html( $plugin_data['Version'] ); ?> <a href="https://github.com/ucsc/ucsc-custom-functionality/releases">(release notes)</a></h2>
			<p><?php echo wp_kses_post( $plugin_data['Description'] ); ?></p>
			<hr>
			<h3>Features added by this plugin:</h3>
			<ul>
				<li><strong>Google Analytics 4</strong> and <strong>Site Improve</strong> scripts to site footer</li>
				<li><strong>Shortcodes:</strong>
					<ul>
						<li><code>[site-search]</code>: Inserts the HTML script tag to display <strong>Google Site Search</strong> results on a page</li>
						<li><code>[copyright]</code>: Displays copyright symbol and year (<?php echo do_shortcode( '[copyright]' ); ?>)</li>
						<li><code>[last-modified]</code>: Displays the <i>last modified</i> date of a page</li>
					</ul>
				</li>
			</ul>
			<hr>
			<p>XML-RPC is disabled by this plugin for security. See <a href="https://docs.pantheon.io/guides/wordpress-developer/xml-rpc-attacks" rel="noopener noreferrer">Pantheon&rsquo;s guidance on XML-RPC attacks</a>.</p>
			<hr>
			<h3><?php esc_html_e( 'News block cache', 'ucsc' ); ?></h3>
			<p><?php esc_html_e( 'The News block keeps posts, taxonomies and terms from the news site for 30 minutes. If the block or its editor dropdowns show old data, clear the cache.', 'ucsc' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="ucsc_clear_news_cache">
				<?php wp_nonce_field( 'ucsc_clear_news_cache' ); ?>
				<?php submit_button( __( 'Clear News block cache', 'ucsc' ), 'secondary', 'submit', false ); ?>
			</form>
		</div>
		<?php
	}
}

if ( ! function_exists( 'ucsc_handle_clear_news_cache' ) ) {
	/**
	 * Clear the News block cache from the settings page form.
	 *
	 * Runs on admin-post.php. Requires the same capability as the settings
	 * page and a valid nonce, then returns to the settings page with a notice.
	 *
	 * @return void
	 */
	function ucsc_handle_clear_news_cache() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to clear the News block cache.', 'ucsc' ), 403 );
		}

		check_admin_referer( 'ucsc_clear_news_cache' );

		\UCSC\Blocks\Lifecycle::purge_transients();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'            => 'ucsc-custom-functionality-settings',
					'ucsc-news-cache' => 'cleared',
				),
				admin_url( 'options-general.php' )
			)
		);
		exit;
	}
}
add_action( 'admin_post_ucsc_clear_news_cache', 'ucsc_handle_clear_news_cache' );
