<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-shortcode-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-shortcode-renderer.php';

use amb_dev\b4sm\B4SM_Shortcode_View as View;
use amb_dev\b4sm\B4SM_Shortcode_Renderer as Renderer;


/**
 * Render the series or preacher images using the sermon_images shortcode
 * with configuration taken from the block attributes.
 *
 * @link       https://gitlab.com/AlwynBarry
 * @since      0.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */


/*
 * Create the renderer with the view, so that the surrounding block containers
 * are output around the output of the Sermon Images shortcode.
 * 
 * We could do all this in a single statement:
 *   ( ( new Renderer( $attributes )->render( new View( $attributes ) );
 * but breaking it down makes it all clearer and allows for testing.
 */
$b4sm_renderer = new Renderer( $attributes );
$b4sm_view = new View( $attributes, 
					   block_class_id: 'wpfc-sermon-images',
					   shortcode_name: 'sermon_images',
					   valid_attributes: array(
							'display'          => 'series',
							'order'            => 'ASC',
							'orderby'          => 'name',
							'size'             => 'sermon_medium',
							'hide_title'       => false,
							'show_description' => false,
							'show_empty'       => false,
						)
					 );
$b4sm_renderer->render( $b4sm_view );
