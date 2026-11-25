<?php

namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-view.php';

use amb_dev\b4sm\B4SM_View as View;


/**
 * The base class of the block output for any block.  Also the base class for the
 * renderers for all blocks - more complex renderers will be derived from this
 * class.
 * 
 * This class will:
 * 1. Check that a Sermon Manager compatible plugin is available. If no
 *    appropriate plugin is available a flag is set so that no further
 *    processing takes place and on a call to render() an appropriate
 *    error message is returned.
 * 2. If a sermon plugin is available, the constructor will process the
 *    block attributes to sanitize all input from the block editor. It
 *    is the responsibility of subclasses to add their own attribute
 *    sanitization in sanitize_attributes() which may also call the parent
 *    sanitize_attributes() function to sanitize common attributes.
 * This completes the work of the constructor.
 * 4. The render() function does the work of output the response of
 *    the class instance.  If there is no Sermon Manager plugin available
 *    it will return a warning message.  Otherwise the supplied View instance
 *    that provides the bespoke rendering for the block will be used to provide
 *    the block output.
 * 
 * In the MVC model, the B4SM_Renderer instances are the Controller,
 * with the Query providing the model.  The View instance is the view
 * passed to the render() function which the B4SM_Renderer instance uses
 * to provide the bespoke HTML output for each distinct block.
 * 
 * Where it is necessary to create a bespoke display controller for a
 * block, extend this class and override sanitise_attributes()
 * to provide for different attributes, and/or render() to provide a
 * different output or order of rendering, and add other features as required.
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.5
 *
 * @package    blocks-for-sermon-manager
 * @subpackage blocks-for-sermon-manager/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Renderer {
        
 	/*
	 * The common attributes needed to render a page with a data item.
	 *
	 * @since    1.0.5
	 * @access   protected
	 * @var      bool  $plugin_found	    True if the Sermon Manager or a compatible
	                                        plugin has been found.  Used to prevent
	                                        processing if Sermon Manager is not installed.
	 * @var      array $block_attributes	A conveniece local copy of the block attributes
	                                        we will be using to tailor the data display.
	 */
	protected readonly bool $plugin_found;
	protected array $block_attributes;
	
	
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
		$this->plugin_found = ( function_exists( 'sm_get_the_date' ) );
		if ( $this->plugin_found ) {
			$this->sanitize_attributes( $atts );
		}	
	}


	/*
	 * Allow callers to see whether the Sermon Manager plugin or a
	 * compatible plugin is available.  We cannot continue if not.
	 *
	 * @since	1.0.5
 	 * @access	public
	 * @return	bool	True if a Sermon Manager compatible plugin is not available 
	 */
    public function plugin_not_found() {
		return $this->plugin_found === false;
	}

	/*
	 * Output an appropriate error message for when an appropriate plugin
	 * has not been found.
	 *
 	 * @since	1.0.5
 	 * @access	private
	 * @return	bool	True if a Sermon Manager compatible plugin is not available 
	 */
	protected static function render_plugin_not_found_warning() {
		?>
		<section class='b4sm-not-found'>
			<h2 class='b4sm-entry-title'><?php esc_html_e( 'Sermon Manager plugin not found', 'blocks-for-sermon-manager' ); ?></h2>
			<div class='b4sm-entry-content'>
				<?php esc_html_e( 'You need to install and/or activate Sermon Manager or Mattytap Sermons to use this block', 'blocks-for-sermon-manager' ); ?>
			</div>
		</section>
		<?php
	}


	/*
	 * Copies the block attribute array passed into the constructor
	 * so we have a local copy, and then sets internal variables to
	 * sanitized values of the block attributes.
	 *
	 * This function should be overridden to add any additional attribute
	 * santizing needed by subclasses.
	 * NOTE: The child class implementation should ensure it calls 
	 * parent::sanitize_attributes( $atts ) so that the sanitizing
	 * provided here is also done in the child class.
	 * 
	 * This function is only used internally - called from the constructor
	 * 
 	 * @since	1.0.5
	 */
	protected function sanitize_attributes( array $atts ) {
		$this->block_attributes = $atts;
	}

	/*
	 * Perform the main output of the renderer for the item or loop.  The
	 * default simply does four things:
	 * 1. Check if there is data to display.  If not, return a warning message.
	 * Otherwise:
	 * 2. Call the view to render the opening of the surrounding data containers
	 * 3. Call the view to render the data item(s) to be rendered
	 * 3. Call the view to render the closing of the surrounding containers
	 * A child class may override this to process a query loop, for example.
	 *
	 * Provided so that child classes do not have to repeat the code required
	 * of every block.
	 *  
	 */
	protected function render_block_inner( View $view ) {
	    if ( have_posts() ) {
            $view->open_surrounding_containers();
            $view->render_item();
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
	public function render( View $view ) {
		/* Fetch the block wrapper attributes for display at the start of the block */
		$b4sm_wrapper_attributes = get_block_wrapper_attributes();
		?>
		<div <?php echo( wp_kses_data( $b4sm_wrapper_attributes ) ); ?> >
			<?php
			if ( $this->plugin_not_found() ) {
				self::render_plugin_not_found_warning();
			} else {
			    /* For some reason this is needed to get the first query
			     * item if we are inside a custom query loop - strange!  */
			    $test = have_posts();
			    /* Now we have 'kicked' the have_posts() test, do the render */
			    $this->render_block_inner( $view );
			}
			?>
		</div>
		<?php
 	}

}
