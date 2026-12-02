<?php
/**
 * Activation, deactivation and uninstall.
 *
 * @package ucsc
 */

declare(strict_types=1);

namespace UCSC\Blocks;

use UCSC\Blocks\Blocks\News_Block;
use UCSC\Blocks\Components\News_Block_Controller;
use UCSC\Blocks\Post_Types\Photo_Of_The_Week\Photo_Of_The_Week;

/**
 * Plugin lifecycle callbacks.
 *
 * The activate() and deactivate() callbacks are registered from plugin.php.
 * The uninstall() callback is called from uninstall.php, where plugin.php is
 * not loaded, so nothing here may depend on plugin.php constants.
 *
 * The plugin stores no options. What it leaves behind is rewrite rules for
 * the Photo of the Week post type, News block transients, and the wp_template
 * posts that versions before #109 created.
 */
class Lifecycle {

	/**
	 * The wp_theme term the pre-#109 templates were filed under.
	 *
	 * @var string
	 */
	public const LEGACY_TEMPLATE_THEME = 'ucsc-2022';

	/**
	 * Slugs of the wp_template posts that versions before #109 created.
	 *
	 * @var string[]
	 */
	public const LEGACY_TEMPLATE_SLUGS = [
		'post-single',
		'photo-of-the-week-archive',
	];

	/**
	 * Register the post type and rebuild the rewrite rules.
	 *
	 * The activation request includes the plugin after init has fired, so the
	 * post type is not registered yet and is registered here before the flush.
	 * Without ACF the plugin does not boot, so the post type never exists and
	 * is not registered here either.
	 *
	 * On network activation, the rules of the other sites are deleted. Each
	 * site rebuilds them on its next request, with the plugin active.
	 *
	 * @param bool $network_wide Whether the plugin is activated for the network.
	 *
	 * @return void
	 */
	public static function activate( $network_wide = false ): void {
		if ( self::registers_post_type() && ! post_type_exists( Photo_Of_The_Week::NAME ) ) {
			( new Photo_Of_The_Week() )->register();
		}

		flush_rewrite_rules();

		if ( $network_wide && is_multisite() ) {
			self::for_each_site( [ self::class, 'reset_rewrite_rules' ], true );
		}
	}

	/**
	 * Remove the post type's rewrite rules and clear the News block caches.
	 *
	 * The post type is still registered during the deactivation request, so
	 * it is unregistered first. Otherwise the flush writes its rules back.
	 *
	 * On network deactivation, the other sites have their caches cleared and
	 * their rules deleted. Each site rebuilds its rules on its next request,
	 * with the plugin inactive. The current site's post type is unregistered
	 * here, but the other sites' post types are not, so a flush there would
	 * write the rules back.
	 *
	 * @param bool $network_wide Whether the plugin is deactivated for the network.
	 *
	 * @return void
	 */
	public static function deactivate( $network_wide = false ): void {
		if ( post_type_exists( Photo_Of_The_Week::NAME ) ) {
			unregister_post_type( Photo_Of_The_Week::NAME );
		}

		flush_rewrite_rules();
		self::purge_transients();

		if ( $network_wide && is_multisite() ) {
			self::for_each_site(
				static function (): void {
					self::reset_rewrite_rules();
					self::purge_transients();
				},
				true
			);
		}
	}

	/**
	 * Remove the plugin's data from every site.
	 *
	 * @return void
	 */
	public static function uninstall(): void {
		if ( ! is_multisite() ) {
			self::uninstall_site();
			return;
		}

		self::for_each_site( [ self::class, 'uninstall_site' ] );
	}

	/**
	 * Delete the current site's rewrite rules, so its next request rebuilds them.
	 *
	 * The flush_rewrite_rules() function is not used, because after
	 * switch_to_blog() it builds the rules from the permalink settings and
	 * post types of the site that runs the request.
	 *
	 * @return void
	 */
	protected static function reset_rewrite_rules(): void {
		delete_option( 'rewrite_rules' );
	}

	/**
	 * Delete every News block transient.
	 *
	 * Called on deactivation and on uninstall.
	 *
	 * With transients in the options table, every key the News block writes
	 * is found by prefix and deleted. With an external object cache, keys
	 * cannot be listed, so only the editor dropdown caches are deleted. The
	 * posts caches expire on their own within a day.
	 *
	 * @return void
	 */
	public static function purge_transients(): void {
		if ( wp_using_ext_object_cache() ) {
			self::purge_dropdown_transients();
			return;
		}

		global $wpdb;

		$where = [];
		$args  = [];
		foreach ( self::transient_prefixes() as $prefix ) {
			$where[] = 'option_name LIKE %s';
			$args[]  = $wpdb->esc_like( '_transient_' . $prefix ) . '%';
		}

		// Transients cannot be listed through the API. Each clause is a fixed
		// %s placeholder, and each match is deleted through delete_transient().
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
		$names = $wpdb->get_col(
			$wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE " . implode( ' OR ', $where ), $args )
		);
		// phpcs:enable

		foreach ( (array) $names as $name ) {
			delete_transient( substr( (string) $name, strlen( '_transient_' ) ) );
		}
	}

	/**
	 * Delete the wp_template posts that versions before #109 created.
	 *
	 * Only posts with a legacy slug filed under the legacy theme term are
	 * deleted. They no longer apply, because the templates are now registered
	 * with register_block_template(). Site Editor customizations of the
	 * current templates are saved under the active theme and are kept.
	 *
	 * @return void
	 */
	public static function delete_legacy_templates(): void {
		$post_ids = get_posts(
			[
				'post_type'        => 'wp_template',
				'post_name__in'    => self::LEGACY_TEMPLATE_SLUGS,
				'post_status'      => 'any',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- runs once, at uninstall.
				'tax_query'        => [
					[
						'taxonomy' => 'wp_theme',
						'field'    => 'name',
						'terms'    => self::LEGACY_TEMPLATE_THEME,
					],
				],
			]
		);

		foreach ( $post_ids as $post_id ) {
			wp_delete_post( (int) $post_id, true );
		}
	}

	/**
	 * Run a callback in the context of each site of the network.
	 *
	 * @param callable $callback     Called with no arguments, once for each site.
	 * @param bool     $skip_current Whether to skip the current site.
	 *
	 * @return void
	 */
	protected static function for_each_site( callable $callback, bool $skip_current = false ): void {
		$current = get_current_blog_id();
		$sites   = get_sites(
			[
				'fields' => 'ids',
				'number' => 0,
			]
		);

		foreach ( $sites as $site_id ) {
			if ( $skip_current && (int) $site_id === $current ) {
				continue;
			}

			switch_to_blog( (int) $site_id );
			$callback();
			restore_current_blog();
		}
	}

	/**
	 * Remove the plugin's data from the current site.
	 *
	 * @return void
	 */
	protected static function uninstall_site(): void {
		self::purge_transients();
		self::delete_legacy_templates();
	}

	/**
	 * Delete the cached taxonomy list and the term list of each taxonomy in it.
	 *
	 * The taxonomy list is keyed by REST base, and each term list key ends
	 * with its REST base, so the term list keys are read from the taxonomy
	 * list before it is deleted. Key composition matches News_Blocks_Hooks.
	 *
	 * @return void
	 */
	protected static function purge_dropdown_transients(): void {
		$taxonomies = get_transient( self::taxonomies_transient() );

		if ( is_array( $taxonomies ) ) {
			foreach ( array_keys( $taxonomies ) as $rest_base ) {
				delete_transient( News_Block::NAME . '_' . News_Block::TAX_ITEMS . '_' . $rest_base );
			}
		}

		delete_transient( self::taxonomies_transient() );
	}

	/**
	 * Whether the plugin registers the Photo of the Week post type.
	 *
	 * Mirrors the gates in plugin.php and Core: ACF present and a news site.
	 *
	 * @return bool
	 */
	protected static function registers_post_type(): bool {
		return function_exists( 'acf_add_local_field_group' ) && Core::is_news_site();
	}

	/**
	 * The key of the cached taxonomy list.
	 *
	 * Composed the same way as News_Blocks_Hooks::get_taxonomy_choices().
	 *
	 * @return string
	 */
	protected static function taxonomies_transient(): string {
		return News_Block::NAME . '_' . News_Block::TAXONOMIES;
	}

	/**
	 * Prefixes of every transient key the News block writes.
	 *
	 * News_Block::NAME covers the taxonomy and term lists. The others cover
	 * the posts cache, its stale and failed entries, and the default author.
	 *
	 * @return string[]
	 */
	protected static function transient_prefixes(): array {
		return [
			News_Block::NAME . '_',
			News_Block_Controller::POSTS . '_',
			'stale_' . News_Block_Controller::POSTS . '_',
			'failed_' . News_Block_Controller::POSTS . '_',
			'news_coauthor_',
		];
	}
}
