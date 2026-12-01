<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-taxonomy-query-args.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-taxonomy-renderer.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-taxonomy-view.php';

use amb_dev\b4sm\B4SM_Taxonomy_Query_Args as Taxonomy_Query_Args;
use amb_dev\b4sm\B4SM_Taxonomy_Renderer as Renderer;
use amb_dev\b4sm\B4SM_Taxonomy_View as View;


/**
 * Render series from the series taxonomy, each with a card
 * within a grid of sermon series.
 *
 * @link       https://gitlab.com/AlwynBarry
 * @since      1.0.6
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */


/*
 * Create the query args base array and then create the renderer,
 * setting the custom query up if requested in the attributes, then
 * create the Sermon Grid View instance, sanitizing the required
 * attributes, and finally use the renderer with the view to render
 * the query out as HTML.
 * 
 * We could do all this in a single statement:
 *   ( ( new Renderer( $attributes, new Query_Args() )->render( new View( $attributes );
 * but breaking it down makes it all clearer and allows for testing.
 */

$b4sm_query_args = new Taxonomy_Query_Args();
$b4sm_renderer = new Renderer( $attributes, $b4sm_query_args );
$b4sm_view = new View( $attributes, 'b4sm-sermon-series-grid', 'b4sm-sermon-series', 'sermon series' );
$b4sm_renderer->render( $b4sm_view );
