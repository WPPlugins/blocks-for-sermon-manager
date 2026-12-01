<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-utilities.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-taxonomy-query-args.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-renderer.php';

use amb_dev\b4sm\B4SM_Utilities as Utilities;
use amb_dev\b4sm\B4SM_Taxonomy_Query_Args as Taxonomy_Query_Args;
use amb_dev\b4sm\B4SM_View as View;
use amb_dev\b4sm\B4SM_Renderer as Renderer;


/**
 * The base class of blocks providing output from a query or custom query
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
 * 3. If a custom query is required, the query args will be parsed and
 *    the custom query will be created.  Subclasses can replace the
 *    create_custom_query() function with their own. The default uses
 *    the global wp_query variable.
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
class B4SM_Taxonomy_Renderer extends B4SM_Renderer  {
        
 	/**
	 * The common attributes needed to render a page from a query.
	 *
	 * @since    1.0.6
	 * @access   protected
	 * @var      Query_Args	$query_args	The constructed query arguments array
	 * @var      array		$query		The result of the taxonomy query
	 */
	protected Taxonomy_Query_Args $the_query_args;
	protected array $query;
	
	
	/*
	 * Set up the block-supplied attributes, and if a custom query is needed
	 * then use the supplied instance to help create the custom query
	 * arguments from the attributes.  If the $args parameter is not
	 * supplied then we will not be doing a custom query.
	 * 
	 * The constructor first does a test for an installed Sermon Manager
	 * or compatible plugin, and an error message is output if one is
	 * not available.
	 *
 	 * @since	1.0.6
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 * @param	array()	$args	If a custom query is to be done, the args
	 * 							instance should be provided.  It won't yet
	 * 							have any values in it - these will be added
	 * 							by actions done within this class.  But an
	 * 							instance is needed to provide the functions
	 * 							that this class will call. If null, them no
	 */
	public function __construct( array $atts, Taxonomy_Query_Args $args = null ) {
		parent::__construct( $atts );
		if ( $this->plugin_found ) {
			$this->the_query_args = $args;
		}	
		$this->create_query();
	}


	/* 
	 * Test if there is to be a custom query, then create the custom query from
	 * the block attributes using the custom query class supplied to the
	 * constructor.  Otherwise, clone the global page query instance so that
	 * we can use the global query freely.
	 * 
	 * This function is only used internally - called from the constructor
	 *
 	 * @since	1.0.6
 	 */
	protected function create_query(): void {
		if ( isset( $this->the_query_args ) ) {
			$this->create_taxonomy_query();
		}
	}


	/*
	 * Set the query to a new custom query using the attributes the
	 * Query_Args instance which will dispatch to the appropriate set of
	 * Query Args for the query needed.
	 * 
	 * This function is only used internally - called from the constructor
	 * 
 	 * @since	1.0.6
	 */
	protected function create_taxonomy_query(): void {
		// Add the filters we need from the attributes
		$this->the_query_args->add_filters_from_attributes( $this->block_attributes );
		/* Create the new query using the query arguments set above */
		$this->query = get_terms( $this->the_query_args->get_query_args() );
	}


	/*
	 * Perform the main output of the renderer for the item or loop.  The
	 * default simply does three things:
	 * 1. Call the view to render the opening of the surrounding data containers
	 * 2. Call the view to render the data item(s) to be rendered
	 * 3. Call the view to render the closing of the surrounding containers
	 * A child class may override this to process a query loop, for example.
	 *
	 * Provided so that child classes do not have to repeat the code required
	 * of every block, which is provided in the main render() function.
	 * 
	 * @since 1.0.6
	 */
	protected function render_block_inner( View $view ): void {
		/* If there are terms, render the start of the containing divs, then
		 * all the terms, and finally the closures of the containing divs.
		 * If no terms, render a 'no items' message */
        if ( $this->query !== [] ) {
            $view->open_surrounding_containers();
			foreach ( $this->query as $term ) {
				$view->set_term( $term );
				$view->render_item();
			}
            $view->close_surrounding_containers();
        } else {
            $view->no_data_warning();
        }
	}


	/*
	 * This is called by the block to output the common block html around the
	 * data to be rendered by the view.  This function does 4 things:
	 * 1.   Output the block container, having fetched the block attributes
	 * 2.   If no Sermon Manager compatible plugin is available, output a warning
	 *      Otherwise:
	 * 3.   Call render_block_inner() to display the block output
	 * 4.   Close the block container.
	 * 
  	 * @since	1.0.5
  	 * @param View  $view    The view to use to render the data
	 */
	public function render( View $view ): void {
		/* Fetch the block wrapper attributes for display at the start of the block */
		$b4sm_wrapper_attributes = get_block_wrapper_attributes();
		?>
		<div <?php echo( wp_kses_data( $b4sm_wrapper_attributes ) ); ?> >
			<?php
			if ( $this->plugin_not_found() ) {
				self::render_plugin_not_found_warning();
			} else {
			    $this->render_block_inner( $view );
			}
			?>
		</div>
		<?php
 	}

}
