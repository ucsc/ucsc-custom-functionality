<?php
/**
 * Tests for lib/functions/settings.php.
 *
 * @package ucsc
 */

declare(strict_types=1);

namespace UCSC\Blocks\Tests\Unit;

use Brain\Monkey\Functions;

/**
 * Covers the plugin file path read by the settings page (#106) and the
 * News block cache form (#108).
 */
class Settings_Test extends Test_Case {

	/**
	 * Load plugin.php, which includes settings.php, stubbing what it calls
	 * at file scope.
	 *
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'plugin_dir_url' )->justReturn( 'https://example.test/wp-content/plugins/ucsc-custom-functionality/' );
		Functions\when( 'get_file_data' )->justReturn( [ 'Version' => '0.0.0' ] );
		Functions\when( 'add_shortcode' )->justReturn( true );
		Functions\when( 'register_activation_hook' )->justReturn( null );
		Functions\when( 'register_deactivation_hook' )->justReturn( null );

		require_once dirname( __DIR__, 2 ) . '/plugin.php';
	}

	/**
	 * The header is read from this plugin's own file, wherever its directory
	 * is, not from a hardcoded directory name under WP_PLUGIN_DIR.
	 *
	 * @return void
	 */
	public function test_settings_page_reads_the_plugin_file_it_was_loaded_from(): void {
		$this->stub_page_functions();
		Functions\expect( 'get_plugin_data' )
			->once()
			->with( UCSC_DIR . '/plugin.php' )
			->andReturn(
				[
					'Name'        => 'UCSC Custom Functionality',
					'Version'     => '0.0.0',
					'Description' => '',
				]
			);

		ob_start();
		ucsc_render_plugin_settings_page();
		$output = ob_get_clean();

		$this->assertStringContainsString( 'UCSC Custom Functionality', $output );
	}

	/**
	 * The page has a nonce-protected form that posts the clear action to
	 * admin-post.php, and no notice until the action has run.
	 *
	 * @return void
	 */
	public function test_settings_page_renders_the_clear_cache_form(): void {
		$output = $this->render_page();

		$this->assertStringContainsString( 'action="https://example.test/wp-admin/admin-post.php"', $output );
		$this->assertStringContainsString( 'name="action" value="ucsc_clear_news_cache"', $output );
		$this->assertStringContainsString( 'nonce:ucsc_clear_news_cache', $output );
		$this->assertStringNotContainsString( 'notice-success', $output );
	}

	/**
	 * The redirect back from the handler shows a success notice.
	 *
	 * @return void
	 */
	public function test_settings_page_shows_a_notice_after_clearing(): void {
		$_GET['ucsc-news-cache'] = 'cleared';

		$output = $this->render_page();

		unset( $_GET['ucsc-news-cache'] );
		$this->assertStringContainsString( 'notice-success', $output );
	}

	/**
	 * A user without manage_options is refused before the nonce is checked
	 * and before anything is deleted.
	 *
	 * @return void
	 */
	public function test_clear_cache_refuses_users_without_manage_options(): void {
		Functions\stubEscapeFunctions();
		Functions\stubTranslationFunctions();
		Functions\when( 'current_user_can' )->justReturn( false );
		Functions\when( 'wp_die' )->alias(
			static function (): void {
				throw new \RuntimeException( 'wp_die' );
			}
		);
		Functions\expect( 'check_admin_referer' )->never();
		Functions\expect( 'wp_using_ext_object_cache' )->never();

		$this->expectExceptionMessage( 'wp_die' );
		ucsc_handle_clear_news_cache();
	}

	/**
	 * An allowed request checks the nonce, clears the cache, and returns
	 * to the settings page with the notice flag.
	 *
	 * @return void
	 */
	public function test_clear_cache_purges_and_redirects(): void {
		Functions\when( 'current_user_can' )->justReturn( true );
		Functions\expect( 'check_admin_referer' )->once()->with( 'ucsc_clear_news_cache' );
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( true );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\expect( 'delete_transient' )->once()->with( 'news_query_block_taxonomies' );
		Functions\when( 'admin_url' )->alias(
			static function ( string $path ): string {
				return 'https://example.test/wp-admin/' . $path;
			}
		);
		Functions\when( 'add_query_arg' )->alias(
			static function ( array $args, string $url ): string {
				return $url . '?' . http_build_query( $args );
			}
		);
		Functions\when( 'wp_safe_redirect' )->alias(
			static function ( string $location ): void {
				// Stops the handler before its exit.
				throw new \RuntimeException( $location ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- test double.
			}
		);

		$this->expectExceptionMessage( 'https://example.test/wp-admin/options-general.php?page=ucsc-custom-functionality-settings&ucsc-news-cache=cleared' );
		ucsc_handle_clear_news_cache();
	}

	/**
	 * Render the settings page with the WordPress functions it calls stubbed.
	 *
	 * @return string
	 */
	private function render_page(): string {
		$this->stub_page_functions();
		Functions\when( 'get_plugin_data' )->justReturn(
			[
				'Name'        => 'UCSC Custom Functionality',
				'Version'     => '0.0.0',
				'Description' => '',
			]
		);

		ob_start();
		ucsc_render_plugin_settings_page();
		return (string) ob_get_clean();
	}

	/**
	 * Stub every WordPress function the settings page calls except
	 * get_plugin_data().
	 *
	 * @return void
	 */
	private function stub_page_functions(): void {
		Functions\stubEscapeFunctions();
		Functions\stubTranslationFunctions();
		Functions\when( 'current_user_can' )->justReturn( true );
		Functions\when( 'wp_kses_post' )->returnArg();
		Functions\when( 'do_shortcode' )->justReturn( '' );
		Functions\when( 'admin_url' )->alias(
			static function ( string $path ): string {
				return 'https://example.test/wp-admin/' . $path;
			}
		);
		Functions\when( 'wp_nonce_field' )->alias(
			static function ( string $action ): void {
				echo '<input type="hidden" name="_wpnonce" value="nonce:' . $action . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- test double.
			}
		);
		Functions\when( 'submit_button' )->justReturn( null );
	}
}
