<?php
/**
 * Tests for plugin.php.
 *
 * @package ucsc
 */

declare(strict_types=1);

namespace UCSC\Blocks\Tests\Unit;

use Brain\Monkey\Functions;
use WP_Screen;

/**
 * Covers the current-screen guard in ucsc_enqueue_admin_styles() (#104) and
 * the text domain loader (#110).
 */
class Plugin_Test extends Test_Case {

	/**
	 * Load plugin.php, stubbing what it calls at file scope.
	 *
	 * The file is only ever loaded once per process; the stubs are re-declared
	 * per test because Brain Monkey resets them between tests.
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
	 * With no current screen the function bails instead of reading ->base
	 * on null.
	 *
	 * @return void
	 */
	public function test_admin_styles_bail_when_there_is_no_current_screen(): void {
		Functions\when( 'get_current_screen' )->justReturn( null );
		Functions\expect( 'wp_register_style' )->never();
		Functions\expect( 'wp_enqueue_style' )->never();

		ucsc_enqueue_admin_styles( 'index.php' );
	}

	/**
	 * Other admin screens are left alone.
	 *
	 * @return void
	 */
	public function test_admin_styles_are_not_enqueued_on_other_screens(): void {
		$screen       = new WP_Screen();
		$screen->base = 'dashboard';

		Functions\when( 'get_current_screen' )->justReturn( $screen );
		Functions\expect( 'wp_register_style' )->never();
		Functions\expect( 'wp_enqueue_style' )->never();

		ucsc_enqueue_admin_styles( 'index.php' );
	}

	/**
	 * The settings screen gets its stylesheet.
	 *
	 * @return void
	 */
	public function test_admin_styles_are_enqueued_on_the_settings_screen(): void {
		$screen       = new WP_Screen();
		$screen->base = 'settings_page_ucsc-custom-functionality-settings';

		Functions\when( 'get_current_screen' )->justReturn( $screen );
		Functions\expect( 'wp_register_style' )->once()->with( 'ucsc-cf-admin-settings', \Mockery::type( 'string' ), [], '0.0.0' );
		Functions\expect( 'wp_enqueue_style' )->once()->with( 'ucsc-cf-admin-settings' );

		ucsc_enqueue_admin_styles( 'settings_page_ucsc-custom-functionality-settings' );
	}

	/**
	 * The ucsc text domain loads from the languages/ directory of the
	 * plugin's own folder, resolved relative to WP_PLUGIN_DIR.
	 *
	 * @return void
	 */
	public function test_textdomain_loads_from_the_plugin_languages_directory(): void {
		Functions\when( 'plugin_basename' )->justReturn( 'renamed-dir/plugin.php' );
		Functions\expect( 'load_plugin_textdomain' )
			->once()
			->with( 'ucsc', false, 'renamed-dir/languages' )
			->andReturn( true );

		ucsc_load_textdomain();
	}

	/**
	 * The header declares the text domain WordPress uses for just-in-time
	 * loading, the requirements that block activation on older stacks, and
	 * an Update URI that keeps WordPress.org updates off the plugin.
	 *
	 * @return void
	 */
	public function test_plugin_header_declares_requirements_and_text_domain(): void {
		$header = file_get_contents( dirname( __DIR__, 2 ) . '/plugin.php', false, null, 0, 8192 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file, read without WordPress loaded.

		$this->assertMatchesRegularExpression( '/^ \* Requires at least: 6\.9$/m', $header );
		$this->assertMatchesRegularExpression( '/^ \* Requires PHP: 8\.3$/m', $header );
		$this->assertMatchesRegularExpression( '/^ \* Text Domain: ucsc$/m', $header );
		$this->assertMatchesRegularExpression( '/^ \* Domain Path: \/languages$/m', $header );
		$this->assertMatchesRegularExpression( '/^ \* Update URI: https:\/\/github\.com\/ucsc\/ucsc-custom-functionality$/m', $header );
	}
}
