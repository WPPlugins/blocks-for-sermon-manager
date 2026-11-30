<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-shortcode-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-shortcode-renderer.php';

use amb_dev\b4sm\B4SM_Shortcode_View as View;
use amb_dev\b4sm\B4SM_Shortcode_Renderer as Renderer;


/**
 * Render the sermon filter shortcode, which Sermon Manager will use to
 * output the sermon taxonomy filters selected in the block manager.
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
 * are output around the output of the Sermon Sort Fields shortcode.
 * 
 * We could do all this in a single statement:
 *   ( ( new Renderer( $attributes )->render( new View( $attributes ) );
 * but breaking it down makes it all clearer and allows for testing.
 */
$b4sm_renderer = new Renderer( $attributes );
$b4sm_view = new View( $attributes,
					   block_class_id: 'wpfc-sermon-sort-fields',
					   shortcode_name: 'sermon_sort_fields',
					   valid_attributes: array(
  							'hide_topics' => \SermonManager::getOption( 'topic_filtering', 'yes' ) ? false : true,
							'hide_series' => \SermonManager::getOption( 'series_filtering', 'yes' ) ? false : true,
							'hide_preachers' => \SermonManager::getOption( 'preacher_filtering', 'yes' ) ? false : true,
							'hide_books' => \SermonManager::getOption( 'book_filtering', 'yes' ) ? false : true,
							'hide_dates' => \SermonManager::getOption( 'month_filtering', 'yes' ) ? false : true,
							'hide_service_types' => \SermonManager::getOption( 'service_type_filtering' ) ? false : true,
						)
					 );
$b4sm_renderer->render( $b4sm_view );
