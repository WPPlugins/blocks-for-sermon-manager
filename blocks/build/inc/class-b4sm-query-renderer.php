<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-utilities.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-sermon-query-args.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-renderer.php';

use amb_dev\b4sm\B4SM_Utilities as Utilities;
use amb_dev\b4sm\B4SM_Sermon_Query_Args as B4SM_Sermon_Query_Args;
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
class B4SM_Query_Renderer extends B4SM_Renderer  {
        
 	/**
	 * The common attributes needed to render a page from a query.
	 *
	 * @since    1.0.5
	 * @access   protected
	 * @var      Query_Args	$query_args	The constructed query arguments array
	 * @var      WP_Query	$query		The result of the page query
	 */
	protected B4SM_Sermon_Query_Args $the_query_args;
	protected \WP_Query $query;
	
	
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
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 * @param	array()	$args	If a custom query is to be done, the args
	 * 							instance should be provided.  It won't yet
	 * 							have any values in it - these will be added
	 * 							by actions done within this class.  But an
	 * 							instance is needed to provide the functions
	 * 							that this class will call. If null, them no
	 */
	public function __construct( array $atts, B4SM_Sermon_Query_Args $args = null ) {
		parent::__construct( $atts );
		if ( $this->plugin_found && ( isset( $atts[ 'query_type' ] ) && ( $atts[ 'query_type' ] === 'custom' ) ) ) {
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
 	 * @since	1.0.5
 	 */
	protected function create_query(): void {
		if ( isset( $this->the_query_args ) ) {
			$this->create_custom_query();
		} else {
			global $wp_query;
			$this->query = clone $wp_query;
		}
	}


	/*
	 * Set the query to a new custom query using the attributes the
	 * Query_Args instance which will dispatch to the appropriate set of
	 * Query Args for the query needed.
	 * 
	 * This function is only used internally - called from the constructor
 	 * @since	1.0.5
	 */
	private function create_custom_query(): void {
		// Add the filters we need from the attributes
		$this->the_query_args->add_filters_from_attributes( $this->block_attributes );
		// Add the filters from the Sermon Manager Filter bar - overrides other filters
		$this->the_query_args->add_user_filters( retain_filters: false );
		/* Create the new query using the query arguments set above */
		$this->query = new \WP_Query( $this->the_query_args->get_query_args() );
	}


	/**
	 * Displays the correct pagination. The default Sermon Manager
	 * pagination looks at the current $wp_query global variable, and so
	 * doesn't fetch the correct pagination details if we are running a
	 * custom query.  So, when we run a custom query this replaces the
	 * Sermon Management pagination with pagination that uses information
	 * from the query passed in.  Where possible it defaults to the
	 * normal Sermon Manager pagination.
	 * 
	 * @since	0.0.5
	 */
	protected function render_pagination(): void {
        $display_pagination = ( isset ( $this->block_attributes[ 'disable_pagination' ] ) && Utilities::is_true( $this->block_attributes[ 'disable_pagination' ] ) ) === false;
 		if ( $display_pagination ) {
			$max_pages = $this->query->max_num_pages ?: 1;
			if ( $max_pages > 1 ) {
				?>
				<div id="b4sm-pagination">
					<?php
					if ( isset( $this->the_query_args ) ) {
					/* Pagination for the custom query */
					?>
						<div class="pagination">
						<?php
							/* Set up custom pagination to cope with the custom query */
							$paged = ( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( get_query_var( 'page' ) ? get_query_var( 'page') : 1 ) );
							$big = '999999999'; // need an unlikely large integer
							echo wp_kses_post( paginate_links( array(
												'total' => $max_pages,
												'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big) ) ),
												'format' => '?paged=%#%',
												'current' => max( 1, $paged ),
							) ) );
						?>
						</div>
					<?php
					} else {
						sm_pagination();
					}
					?>
				</div>
			<?php
			}
		}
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
	 */
	protected function render_block_inner( View $view ): void {
		/* This is unnecesary, in theory. But needed to get the have_posts()
		 * test to actually work in the if statement that follows!           */
		$kicker = $this->query->have_posts();
		/* If there are posts, render the start of the containing divs, then
		 * all the sermons, then any pagination and finally the closures of
		 * the containing divs.  If no posts, render a 'no sermons' message */
        if ( $this->query->have_posts() ) {
            $view->open_surrounding_containers();
            while ( $this->query->have_posts() ) {
                $this->query->the_post();	
                $view->render_item();
            }
            $view->close_surrounding_containers();
            $this->render_pagination();
        } else {
            $view->no_data_warning();
        }
        /* Allow post data to be re-used by another block or piece of code */
        wp_reset_postdata();
	}

}
