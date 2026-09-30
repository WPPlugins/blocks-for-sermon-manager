<?php
/**
 * Plugin Name:       Blocks For Sermon Manager
 * Plugin URI:        https://gitlab.com/AlwynBarry/blocks-for-sermon-manager
 * Description:       Gutenberg blocks to display Data for Sermons in Sermon Manager
 * Version:           1.0.1
 * Requires at least: 6.7
 * Requires PHP:      8.0
 * Author:            dramb
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       blocks-for-sermon-manager
 * Domain Path:       /languages
 *
 * @package b4sm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function b4sm_blocks4sm_block_init() {

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/blocks/build', __DIR__ . '/blocks/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/blocks/build', __DIR__ . '/blocks/build/blocks-manifest.php' );
	}

	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/blocks/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/blocks/build/{$block_type}" );
	}

}
add_action( 'init', 'b4sm_blocks4sm_block_init' );


/**
 * Add helpful block patterns which make it easier to reuse the sermon
 * field blocks in a website by providing editable pre-built sets of blocks.
 * 
 * @since	0.0.4
 */
 
 function b4sm_pattern_category_registration() {

	register_block_pattern_category(
		'sermon-patterns',
		array( 'label' => __( 'Sermon Patterns', 'blocks-for-sermon-manager' ) )
	);

}
add_action( 'init', 'b4sm_pattern_category_registration' );

	 
function b4sm_pattern_registration() {

	register_block_pattern(
		'b4sm/sermon-grid-with-filters',
		array(
			'title'       => __( 'Sermon query loop grid pattern', 'blocks-for-sermon-manager' ),
			'description' => _x( 'A query loop over sermons which outputs sermons in a grid', 'Block pattern description', 'blocks-for-sermon-manager' ),
			'categories'  => array( 'sermon-patterns' ),
            'keywords'    => array( 'sermon', 'grid', 'sermon manager', 'mattytap sermons' ),
			'content'     => '
<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:b4sm/b4sm-sermon-filters {"hide_dates":true,"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"primary"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull">
	<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|60","margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:b4sm/b4sm-sermon-grid /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
			',
		)
	);
}
add_action( 'init', 'b4sm_pattern_registration' );


/**
 * Add the new query variable so the user can choose the taxonomy to display,
 * which is only used to make the block applicable for the different sermon
 * manager taxonomies which will each show a list of sermons, and to set the
 * classnames so the output can be styled for each taxonomy if needed.
 *
 * This is necessary because WP filters query variables out unless added to the filter.
 * 
 * @since	0.0.2
 */
function b4sm_query_vars( $qvars ) {
	$qvars[] = 'taxonomy, display_media';
	return $qvars;
}
add_filter( 'query_vars', 'b4sm_query_vars' );


/**
 * Add block categories so that all Sermon Manager blocks are shown together
 * within appropriate distinct categories within the Gutenberg block picker
 * 
 * @since	0.0.4
 */
function b4sm_new_block_category( $block_categories ) {

	$block_categories[] = array(
		'slug' => 'sermon-manager-new-blocks',
		'title' => 'Sermon Manager Blocks'
	);
	$block_categories[] = array(
		'slug' => 'sermon-manager-shortcodes',
		'title' => 'Sermon Manager Shortcodes'
	);
	$block_categories[] = array(
		'slug' => 'sermon-manager-template-parts',
		'title' => 'Sermon Manager Template Parts'
	);

	return $block_categories;
	
}
add_filter( 'block_categories_all', 'b4sm_new_block_category' );
