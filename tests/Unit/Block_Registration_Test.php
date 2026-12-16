<?php
/**
 * Block registration smoke test.
 *
 * @package ucsc
 */

declare(strict_types=1);

namespace UCSC\Blocks\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use UCSC\Blocks\Core;

/**
 * Checks the path contract between Core's block registry and the files on disk.
 *
 * Core::init_blocks() registers each block from build/views/<dir>/block.json,
 * Core::render_template() includes the template from src/views/<dir>/, and
 * Assets_Enqueuer finds a block's assets in build/views/<last segment of its
 * name>/. A mismatch in any of these skips the block with no error. The
 * Magazine block was unregistered for four releases that way (#100).
 *
 * The build/ checks need `npm run build` first. Without a build the tests
 * are skipped locally, but fail in CI, so the gate cannot pass without them.
 */
class Block_Registration_Test extends TestCase {

	/**
	 * Prefix of every block name the plugin registers.
	 *
	 * @var string
	 */
	private const NAMESPACE_PREFIX = 'ucsc-custom-functionality/';

	/**
	 * Every registered block directory, from both registry constants.
	 *
	 * @return array<string, array{string}> Directory names, keyed by the same.
	 */
	public static function registered_blocks(): array {
		$cases = [];

		foreach ( array_merge( Core::BLOCKS_PUBLIC, Core::BLOCKS_NEWS_ONLY ) as $path ) {
			$dir           = basename( $path );
			$cases[ $dir ] = [ $dir ];
		}

		return $cases;
	}

	/**
	 * Each registry path points into build/views/ and has a built block.json
	 * whose name ends in the same directory name.
	 *
	 * @param string $dir The block's directory name.
	 *
	 * @return void
	 */
	#[DataProvider( 'registered_blocks' )]
	public function test_registered_block_has_a_built_block_json_named_after_its_directory( string $dir ): void {
		$this->require_build();

		$file = self::root() . '/build/views/' . $dir . '/block.json';

		$this->assertFileExists( $file, "Core registers {$dir}, but the build has no block.json for it." );

		$name = self::read_block_json( $file )['name'] ?? '';

		$this->assertStringStartsWith( self::NAMESPACE_PREFIX, $name );
		$this->assertSame(
			$dir,
			substr( $name, strlen( self::NAMESPACE_PREFIX ) ),
			"The block name {$name} must end in its directory name, or Assets_Enqueuer finds no assets."
		);
	}

	/**
	 * Each registry path is the /build/views/<dir> form that Core and
	 * render_template() expect.
	 *
	 * @return void
	 */
	public function test_registry_paths_point_into_build_views(): void {
		foreach ( array_merge( Core::BLOCKS_PUBLIC, Core::BLOCKS_NEWS_ONLY ) as $path ) {
			$this->assertMatchesRegularExpression( '#^/build/views/[a-z0-9-]+$#', $path );
		}
	}

	/**
	 * Each registry key is a class that can be loaded, except PHOTOS_LOOP,
	 * which has no field-group class. Core::init_blocks() registers a block
	 * whose class is missing without its fields, with no error.
	 *
	 * @return void
	 */
	public function test_registry_keys_are_loadable_classes(): void {
		foreach ( array_keys( array_merge( Core::BLOCKS_PUBLIC, Core::BLOCKS_NEWS_ONLY ) ) as $block_class ) {
			if ( Core::PHOTOS_LOOP === $block_class ) {
				continue;
			}

			$this->assertTrue( class_exists( $block_class ), "Core registers {$block_class}, but the class does not exist." );
		}
	}

	/**
	 * Each registered block has the render template that render_template()
	 * includes from src/views/.
	 *
	 * @param string $dir The block's directory name.
	 *
	 * @return void
	 */
	#[DataProvider( 'registered_blocks' )]
	public function test_registered_block_has_its_render_template_in_src( string $dir ): void {
		$file = self::root() . '/src/views/' . $dir . '/block.json';

		$this->assertFileExists( $file, "Core registers {$dir}, but src/views/ has no block.json for it." );

		$template = self::read_block_json( $file )['acf']['renderTemplate'] ?? '';

		$this->assertNotSame( '', $template, "{$dir}/block.json declares no acf.renderTemplate." );
		$this->assertFileExists( self::root() . '/src/views/' . $dir . '/' . $template );
	}

	/**
	 * Every block in src/views/ is in a registry constant, so a new block
	 * cannot be left unregistered.
	 *
	 * @return void
	 */
	public function test_every_source_block_is_registered(): void {
		$source = array_map(
			static fn ( string $file ): string => basename( dirname( $file ) ),
			glob( self::root() . '/src/views/*/block.json' )
		);

		$this->assertNotEmpty( $source );

		$registered = array_keys( self::registered_blocks() );

		sort( $source );
		sort( $registered );

		$this->assertSame( $source, $registered );
	}

	/**
	 * Skip without a build, except in CI, where a missing build is a failure.
	 *
	 * @return void
	 */
	private function require_build(): void {
		if ( is_dir( self::root() . '/build/views' ) ) {
			return;
		}

		if ( getenv( 'CI' ) ) {
			$this->fail( 'build/views/ is missing. Run `npm run build` before `composer test`.' );
		}

		$this->markTestSkipped( 'Run `npm run build` first.' );
	}

	/**
	 * Decode a block.json file.
	 *
	 * @param string $file Absolute path to the file.
	 *
	 * @return array The decoded metadata.
	 */
	private static function read_block_json( string $file ): array {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file, read without WordPress loaded.
		$data = json_decode( (string) file_get_contents( $file ), true );

		return is_array( $data ) ? $data : [];
	}

	/**
	 * The plugin's root directory.
	 *
	 * @return string
	 */
	private static function root(): string {
		return dirname( __DIR__, 2 );
	}
}
