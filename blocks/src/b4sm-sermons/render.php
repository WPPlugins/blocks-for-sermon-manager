<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-shortcode-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-shortcode-renderer.php';

use amb_dev\b4sm\B4SM_Shortcode_View as View;
use amb_dev\b4sm\B4SM_Shortcode_Renderer as Renderer;


/**
 * Render the sermons shortcode using the block attributes, so Sermon
 * Manager outputs the sermons found from the query settings chosen
 * in the block editor.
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
 * are output around the output of the Sermon List shortcode.
 * 
 * We could do all this in a single statement:
 *   ( ( new Renderer( $attributes )->render( new View( $attributes ) );
 * but breaking it down makes it all clearer and allows for testing.
 */
$b4sm_renderer = new Renderer( $attributes );
$b4sm_view = new View( $attributes, 
					   block_class_id: 'wpfc-sermons-shortcode',
					   shortcode_name: 'sermons',
					   valid_attributes: array(
							'layout' => '',
							'order' => strtoupper( \SermonManager::getOption( 'archive_order' ) ),
							'orderby' => \SermonManager::getOption( 'archive_orderby' ),
							'group_by_month' => false,
							'image_size' => 'post-thumbnail',
							'per_page' => get_option( 'posts_per_page' ) ?: 10,
							'hide_filters' => true,
							'hide_topics' => \SermonManager::getOption( 'topic_filtering', 'yes' ) ? false : true,
							'hide_series' => \SermonManager::getOption( 'series_filtering', 'yes' ) ? false : true,
							'hide_preachers' => \SermonManager::getOption( 'preacher_filtering', 'yes' ) ? false : true,
							'hide_books' => \SermonManager::getOption( 'book_filtering', 'yes' ) ? false : true,
							'hide_dates' => \SermonManager::getOption( 'month_filtering', 'yes' ) ? false : true,
							'hide_service_types' => \SermonManager::getOption( 'service_type_filtering' ) ? false : true,
							'disable_pagination' => false,
							'include' => '',
							'exclude' => '',
							'year' => '',
							'month' => '',
							'after' => '',
							'before' => '',
							'filter_by' => '',
							'filter_value' => ''
						)
					 );
$b4sm_renderer->render( $b4sm_view );
