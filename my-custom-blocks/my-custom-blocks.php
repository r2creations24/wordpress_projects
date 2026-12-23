<?php
/**
 * Plugin Name:       My Custom Blocks
 * Description:       Custom blocks created by R2creations24.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            R2creations24
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       my-custom-blocks
 *
 * @package R2creations24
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
function r2creations24_my_custom_blocks_block_init() {
	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
	}
	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/build/{$block_type}" );
	}
}
add_action( 'init', 'r2creations24_my_custom_blocks_block_init' );


function r2creations24_my_custom_blocks_enqueue_script()
{   
	wp_dequeue_script( 'r2creations24_my_custom_blocks_script_canvasjs');
	wp_dequeue_script( 'r2creations24_my_custom_blocks_script_mypiechart');
	wp_dequeue_script( 'r2creations24_my_custom_blocks_script_custom_threejs');



	if(has_block('r2creations24/my-custom-blocks-canvasjs')){
    	wp_enqueue_style( 'r2creations24_my_custom_blocks_style_canvasjs');
		wp_enqueue_script( 'r2creations24_my_custom_blocks_script_canvasjs', plugin_dir_url( __FILE__ ) . 'assets/scripts/canvasjs.min.js');
	}
	if(has_block('r2creations24/my-custom-blocks-mypiechart')){
		wp_enqueue_style( 'r2creations24_my_custom_blocks_style_canvasjs');
		wp_enqueue_script( 'r2creations24_my_custom_blocks_script_mypiechart', plugin_dir_url( __FILE__ ) . 'assets/scripts/custom_piechart.js' );
	}
	if(has_block('r2creations24/my-custom-blocks-threejs') || has_block('r2creations24/my-custom-blocks-threejs-char')){
		wp_enqueue_style( 'r2creations24_my_custom_blocks_style_canvasjs');
		wp_enqueue_script( 'r2creations24_my_custom_blocks_script_custom_threejs', plugin_dir_url( __FILE__ ) . 'assets/scripts/custom_threejs.js' );
	}
}

add_action('wp_enqueue_scripts', 'r2creations24_my_custom_blocks_enqueue_script');

/* function r2creations24_my_custom_blocks_enqueue_script()
{   
    wp_enqueue_script( 'r2creations24_my_custom_blocks_script_canvasjs', plugin_dir_url( __FILE__ ) . 'assets/scripts/canvasjs.min.js');
	wp_enqueue_script( 'r2creations24_my_custom_blocks_script_mypiechart', plugin_dir_url( __FILE__ ) . 'assets/scripts/custom_piechart.js' );
	wp_enqueue_script( 'r2creations24_my_custom_blocks_script_custom_threejs', plugin_dir_url( __FILE__ ) . 'assets/scripts/custom_threejs.js' );
}

add_action('wp_enqueue_scripts', 'r2creations24_my_custom_blocks_enqueue_script'); */