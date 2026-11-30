<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-sermon-query-args.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-query-renderer.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-sermon-rows-view.php';

use amb_dev\b4sm\B4SM_Sermon_Query_Args as B4SM_Sermon_Query_Args;
use amb_dev\b4sm\B4SM_Query_Renderer as Renderer;
use amb_dev\b4sm\B4SM_Sermon_Rows_View as View;


/**
 * Render sermons, potentially from a custom query or as provided on a 
 * page or post, as vertical display of landscape cards, one sermon per row.
 *
 * @link       https://gitlab.com/AlwynBarry
 * @since      0.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */


/*
 * Create the query args base array and then create the renderer,
 * setting the custom query up if requested in the attributes, then
 * create the Sermon Rows View instance, sanitizing the required
 * attributes, and finally use the renderer with the view to render
 * the query out as HTML.
 * 
 * We could do all this in a single statement:
 *   ( ( new Renderer( $attributes, new Sermon_Query_Args() )->render( new Sermon_Rows_View( $attributes );
 * but breaking it down makes it all clearer and allows for testing.
 */
$b4sm_sermon_query_args = new B4SM_Sermon_Query_Args();
$b4sm_sermon_renderer = new Renderer( $attributes, $b4sm_sermon_query_args );
$b4sm_sermon_view = new View( $attributes );
$b4sm_sermon_renderer->render( $b4sm_sermon_view );

