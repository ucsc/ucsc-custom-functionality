<?php
/**
 * Lifecycle tests.
 *
 * @package ucsc
 */

declare(strict_types=1);

namespace UCSC\Blocks\Tests\Unit;

use Brain\Monkey\Functions;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use UCSC\Blocks\Lifecycle;

/**
 * Covers the activation, deactivation and uninstall callbacks (#108).
 *
 * The ACF and UCSC_NEWS_SITE gates cannot be undone once set in a process,
 * so the tests that set them run in a separate process.
 */
class Lifecycle_Test extends Test_Case {

	/**
	 * Option names the fake $wpdb returns, and the SQL and LIKE patterns it
	 * was given.
	 *
	 * @var object
	 */
	private object $wpdb;

	/**
	 * Install a fake $wpdb that records the transient query.
	 *
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();

		$this->wpdb = new class() {
			/**
			 * Options table name.
			 *
			 * @var string
			 */
			public string $options = 'wp_options';

			/**
			 * Rows get_col() returns.
			 *
			 * @var string[]
			 */
			public array $rows = [];

			/**
			 * LIKE patterns passed to prepare().
			 *
			 * @var string[]
			 */
			public array $patterns = [];

			/**
			 * Whether get_col() ran.
			 *
			 * @var bool
			 */
			public bool $queried = false;

			/**
			 * Escape LIKE wildcards.
			 *
			 * @param string $text Text.
			 *
			 * @return string
			 */
			public function esc_like( string $text ): string {
				return addcslashes( $text, '_%\\' );
			}

			/**
			 * Record the patterns and return the query unchanged.
			 *
			 * @param string $query SQL.
			 * @param array  $args  Placeholder values.
			 *
			 * @return string
			 */
			public function prepare( string $query, array $args ): string {
				$this->patterns = $args;
				return $query;
			}

			/**
			 * Return the configured rows.
			 *
			 * @param string $query SQL.
			 *
			 * @return string[]
			 */
			public function get_col( string $query ): array { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- matches wpdb.
				$this->queried = true;
				return $this->rows;
			}
		};

		$GLOBALS['wpdb'] = $this->wpdb; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- test double.
	}

	/**
	 * Remove the fake $wpdb.
	 *
	 * @return void
	 */
	protected function tearDown(): void {
		unset( $GLOBALS['wpdb'] );
		parent::tearDown();
	}

	/**
	 * Without the news-site constant the post type is not registered, but
	 * the rules are still flushed.
	 *
	 * @return void
	 */
	public function test_activate_flushes_without_registering_on_other_sites(): void {
		Functions\when( 'post_type_exists' )->justReturn( false );
		Functions\expect( 'register_post_type' )->never();
		Functions\expect( 'flush_rewrite_rules' )->once();

		Lifecycle::activate();
	}

	/**
	 * On a news site without ACF the plugin does not boot, so the post type
	 * is not registered at activation either.
	 *
	 * @return void
	 */
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_activate_does_not_register_without_acf(): void {
		define( 'UCSC_NEWS_SITE', true );

		Functions\when( 'post_type_exists' )->justReturn( false );
		Functions\expect( 'register_post_type' )->never();
		Functions\expect( 'flush_rewrite_rules' )->once();

		Lifecycle::activate();
	}

	/**
	 * On a news site with ACF the post type is registered before the flush,
	 * so its rewrite rules are written.
	 *
	 * @return void
	 */
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_activate_registers_post_type_before_flushing(): void {
		define( 'UCSC_NEWS_SITE', true );

		$calls = [];
		Functions\when( 'acf_add_local_field_group' )->justReturn( true );
		Functions\when( 'esc_html__' )->returnArg();
		Functions\when( 'post_type_exists' )->justReturn( false );
		Functions\when( 'register_post_type' )->alias(
			static function ( string $name ) use ( &$calls ): void {
				$calls[] = 'register:' . $name;
			}
		);
		Functions\when( 'flush_rewrite_rules' )->alias(
			static function () use ( &$calls ): void {
				$calls[] = 'flush';
			}
		);

		Lifecycle::activate();

		$this->assertSame( [ 'register:photo_of_the_week', 'flush' ], $calls );
	}

	/**
	 * Deactivation unregisters the post type before the flush, so its rules
	 * are not written back, and clears the caches.
	 *
	 * @return void
	 */
	public function test_deactivate_unregisters_flushes_and_purges(): void {
		$this->wpdb->rows = [ '_transient_news_query_block_taxonomies' ];

		$calls = [];
		Functions\when( 'post_type_exists' )->justReturn( true );
		Functions\when( 'unregister_post_type' )->alias(
			static function ( string $name ) use ( &$calls ): void {
				$calls[] = 'unregister:' . $name;
			}
		);
		Functions\when( 'flush_rewrite_rules' )->alias(
			static function () use ( &$calls ): void {
				$calls[] = 'flush';
			}
		);
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( false );
		Functions\when( 'delete_transient' )->alias(
			static function ( string $key ) use ( &$calls ): void {
				$calls[] = 'delete:' . $key;
			}
		);

		Lifecycle::deactivate();

		$this->assertSame(
			[ 'unregister:photo_of_the_week', 'flush', 'delete:news_query_block_taxonomies' ],
			$calls
		);
		$this->assertTrue( $this->wpdb->queried );
	}

	/**
	 * Every transient the News block writes is found by prefix and deleted
	 * through the transient API, so its timeout row goes too.
	 *
	 * @return void
	 */
	public function test_purge_deletes_every_news_block_transient(): void {
		$this->wpdb->rows = [
			'_transient_news_query_block_taxonomies',
			'_transient_news_query_block_taxonomy_items_categories',
			'_transient_news_items_categories_1_2',
			'_transient_stale_news_items_categories_1_2',
			'_transient_failed_news_items_categories_1_2',
			'_transient_news_coauthor_11',
		];

		$deleted = [];
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( false );
		Functions\when( 'delete_transient' )->alias(
			static function ( string $key ) use ( &$deleted ): void {
				$deleted[] = $key;
			}
		);

		Lifecycle::purge_transients();

		$this->assertSame(
			[
				'news_query_block_taxonomies',
				'news_query_block_taxonomy_items_categories',
				'news_items_categories_1_2',
				'stale_news_items_categories_1_2',
				'failed_news_items_categories_1_2',
				'news_coauthor_11',
			],
			$deleted
		);
		$this->assertSame(
			[
				'\_transient\_news\_query\_block\_%',
				'\_transient\_news\_items\_%',
				'\_transient\_stale\_news\_items\_%',
				'\_transient\_failed\_news\_items\_%',
				'\_transient\_news\_coauthor\_%',
			],
			$this->wpdb->patterns
		);
	}

	/**
	 * With an external object cache the options table holds no transients,
	 * so it is not queried. The term list keys are read from the cached
	 * taxonomy list, which is deleted last.
	 *
	 * @return void
	 */
	public function test_purge_clears_dropdowns_with_an_object_cache(): void {
		$deleted = [];
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( true );
		Functions\when( 'get_transient' )->justReturn(
			[
				'categories' => 'Categories',
				'tags'       => 'Tags',
			]
		);
		Functions\when( 'delete_transient' )->alias(
			static function ( string $key ) use ( &$deleted ): void {
				$deleted[] = $key;
			}
		);

		Lifecycle::purge_transients();

		$this->assertSame(
			[
				'news_query_block_taxonomy_items_categories',
				'news_query_block_taxonomy_items_tags',
				'news_query_block_taxonomies',
			],
			$deleted
		);
		$this->assertFalse( $this->wpdb->queried );
	}

	/**
	 * With an object cache and no cached taxonomy list, only the taxonomy
	 * key is deleted.
	 *
	 * @return void
	 */
	public function test_purge_with_an_object_cache_and_no_taxonomy_list(): void {
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( true );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\expect( 'delete_transient' )->once()->with( 'news_query_block_taxonomies' );

		Lifecycle::purge_transients();

		$this->assertFalse( $this->wpdb->queried );
	}

	/**
	 * Only the legacy slugs under the legacy theme term are queried, and
	 * each match is deleted permanently.
	 *
	 * @return void
	 */
	public function test_delete_legacy_templates(): void {
		$query = [];
		Functions\when( 'get_posts' )->alias(
			static function ( array $args ) use ( &$query ): array {
				$query = $args;
				return [ 12, 34 ];
			}
		);
		Functions\expect( 'wp_delete_post' )->once()->with( 12, true );
		Functions\expect( 'wp_delete_post' )->once()->with( 34, true );

		Lifecycle::delete_legacy_templates();

		$this->assertSame( 'wp_template', $query['post_type'] );
		$this->assertSame( [ 'post-single', 'photo-of-the-week-archive' ], $query['post_name__in'] );
		$this->assertSame( 'ucsc-2022', $query['tax_query'][0]['terms'] );
	}

	/**
	 * On multisite every site is cleaned, each inside its own blog context.
	 *
	 * @return void
	 */
	public function test_uninstall_cleans_every_site_on_multisite(): void {
		$calls = [];
		Functions\when( 'is_multisite' )->justReturn( true );
		Functions\when( 'get_current_blog_id' )->justReturn( 1 );
		Functions\when( 'get_sites' )->justReturn( [ 1, 2 ] );
		Functions\when( 'switch_to_blog' )->alias(
			static function ( int $id ) use ( &$calls ): void {
				$calls[] = 'switch:' . $id;
			}
		);
		Functions\when( 'restore_current_blog' )->alias(
			static function () use ( &$calls ): void {
				$calls[] = 'restore';
			}
		);
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( true );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\when( 'delete_transient' )->justReturn( true );
		Functions\when( 'get_posts' )->alias(
			static function () use ( &$calls ): array {
				$calls[] = 'templates';
				return [];
			}
		);

		Lifecycle::uninstall();

		$this->assertSame( [ 'switch:1', 'templates', 'restore', 'switch:2', 'templates', 'restore' ], $calls );
	}

	/**
	 * Network deactivation cleans the current site directly, then resets
	 * the rules and clears the caches of each other site in its own context.
	 *
	 * @return void
	 */
	public function test_network_deactivate_cleans_every_site(): void {
		$calls = $this->record_multisite_calls();
		Functions\when( 'post_type_exists' )->justReturn( true );
		Functions\when( 'unregister_post_type' )->alias(
			static function () use ( &$calls ): void {
				$calls[] = 'unregister';
			}
		);

		Lifecycle::deactivate( true );

		$this->assertSame(
			[
				'unregister',
				'flush',
				'purge',
				'switch:2',
				'delete_option:rewrite_rules',
				'purge',
				'restore',
				'switch:3',
				'delete_option:rewrite_rules',
				'purge',
				'restore',
			],
			$calls->getArrayCopy()
		);
	}

	/**
	 * Network activation flushes the current site and resets the rules of
	 * each other site, which rebuild them with the plugin active.
	 *
	 * @return void
	 */
	public function test_network_activate_resets_rules_on_every_site(): void {
		$calls = $this->record_multisite_calls();
		Functions\when( 'post_type_exists' )->justReturn( false );

		Lifecycle::activate( true );

		$this->assertSame(
			[
				'flush',
				'switch:2',
				'delete_option:rewrite_rules',
				'restore',
				'switch:3',
				'delete_option:rewrite_rules',
				'restore',
			],
			$calls->getArrayCopy()
		);
	}

	/**
	 * Deactivation on one site of a network leaves the other sites alone.
	 *
	 * @return void
	 */
	public function test_site_deactivate_on_multisite_cleans_only_the_current_site(): void {
		$calls = $this->record_multisite_calls();
		Functions\when( 'post_type_exists' )->justReturn( false );

		Lifecycle::deactivate( false );

		$this->assertSame( [ 'flush', 'purge' ], $calls->getArrayCopy() );
	}

	/**
	 * Stub a three-site network, with site 1 current, and record the calls
	 * that change state.
	 *
	 * A purge with an object cache and no cached taxonomy list deletes one
	 * key, so each purge is recorded as one call.
	 *
	 * @return \ArrayObject<int, string>
	 */
	private function record_multisite_calls(): \ArrayObject {
		$calls = new \ArrayObject();

		Functions\when( 'is_multisite' )->justReturn( true );
		Functions\when( 'get_current_blog_id' )->justReturn( 1 );
		Functions\when( 'get_sites' )->justReturn( [ 1, 2, 3 ] );
		Functions\when( 'switch_to_blog' )->alias(
			static function ( int $id ) use ( $calls ): void {
				$calls[] = 'switch:' . $id;
			}
		);
		Functions\when( 'restore_current_blog' )->alias(
			static function () use ( $calls ): void {
				$calls[] = 'restore';
			}
		);
		Functions\when( 'delete_option' )->alias(
			static function ( string $name ) use ( $calls ): void {
				$calls[] = 'delete_option:' . $name;
			}
		);
		Functions\when( 'flush_rewrite_rules' )->alias(
			static function () use ( $calls ): void {
				$calls[] = 'flush';
			}
		);
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( true );
		Functions\when( 'get_transient' )->justReturn( false );
		Functions\when( 'delete_transient' )->alias(
			static function () use ( $calls ): void {
				$calls[] = 'purge';
			}
		);

		return $calls;
	}
}
