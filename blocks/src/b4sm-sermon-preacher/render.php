<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-utilities.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-preacher-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-renderer.php';

use amb_dev\b4sm\B4SM_Utilities as Utilities;
use amb_dev\b4sm\B4SM_Preacher_View as View;
use amb_dev\b4sm\B4SM_Renderer as Renderer;


/**
 * Render the sermon preacher field.
 *
 * @link       https://gitlab.com/AlwynBarry
 * @since      0.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */


/*
 * Create the renderer with the view to render the preacher field.
 * 
 * We could do all this in a single statement:
 *   ( ( new Renderer( $attributes, new Sermon_Query_Args() )->render( new Sermon_Grid_View( $attributes );
 * but breaking it down makes it all clearer and allows for testing.
 */
$b4sm_renderer = new Renderer( $attributes );
$b4sm_view = new View( $attributes );
$b4sm_renderer->render( $b4sm_view );

