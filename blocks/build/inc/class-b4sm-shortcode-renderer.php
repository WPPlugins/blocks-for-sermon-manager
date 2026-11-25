<?php

namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-renderer.php';

use amb_dev\b4sm\Sermon_Query_Args as Sermon_Query_Args;
use amb_dev\b4sm\B4SM_View as View;
use amb_dev\b4sm\B4SM_Renderer as Renderer;


/**
 * The base class of blocks providing output from a shortcode
 * 
 * This class will:
 * 1. Check that a Sermon Manager compatible plugin is available. If no
 *    appropriate plugin is available a flag is set so that no further
 *    processing takes place and on a call to render() an appropriate
 *    error message is returned.
 * 2. If a sermon plugin is available, the constructor will process any
 *    common attributes to sanitize all input from the block editor. It
 *    is the responsibility of subclasses to add their own attribute
 *    sanitization in sanitize_attributes() which should also call the
 *    parent sanitize_attributes() function.
 * This completes the work of the constructor.
 * 4. The render() function does the work of output the response of
 *    the class instance.  If there is no Sermon Manager plugin available
 *    it will return a warning message.  If the query has no posts, a
 *    warning message will be returned.  Otherwise, the loop is executed,
 *    on each iteration calling the supplied View instance that provides
 *    the bespoke rendering for each block type.
 *    Once the loop is completed, the pagination is printed out and the
 *    call to wp_reset_postdata() is done to that other queries can
 *    be run on the same page.
 * 
 * 
 * In the MVC model, the B4SM_Renderer instances are the Controller,
 * with the Query providing the model.  The View instance is the view
 * passed to the render() function which the B4SM_Renderer instance uses
 * to provide the bespoke HTML output for each distinct block.
 * 
 * Where it is necessary to create a bespoke display controller for a
 * block working on the results of a query, extend this class and override
 * sanitise_attributes() to provide for different attributes, and/or
 * render_block_inner() to provide a different output around the view.
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.5
 *
 * @package    blocks-for-sermon-manager
 * @subpackage blocks-for-sermon-manager/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Shortcode_Renderer extends B4SM_Renderer  {

	/*
	 * Set up the block-supplied attributes.
	 *
	 * The constructor first does a test for an installed Sermon Manager
	 * or compatible plugin, and an error message is output if one is
	 * not available.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts ) {
		parent::__construct( $atts );
	}


	/*
	 * Perform the main output of the renderer for the item or loop.  The
	 * default simply does three things:
	 * 1. Call the view to render the opening of the surrounding data containers
	 * 2. Call the view to render the data item(s) to be rendered
	 * 3. Call the view to render the closing of the surrounding containers
	 *
	 * Provided so that child classes do not have to repeat the code required
	 * of every block.
	 *  
	 */
	protected function render_block_inner( View $view ) {
	    ?>
	    <div class="b4sm">
            <?php
            $view->open_surrounding_containers();
            $view->render_item();
            $view->close_surrounding_containers();
            ?>
        </div>
        <?php
	}

}
