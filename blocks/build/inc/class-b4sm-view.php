<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-utilities.php';
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/**
 * The base view class for the detailed output of any block.  Instances
 * of descendants of this class are created for each block to provide the
 * detailed output of the block.  The instance is passed to a Renderer
 * instance when calling the render(), and the Renderer will output the
 * common surrounding html and then call the functions in the View
 * instance to output the specific html for the view of the current
 * query.
 * 
 * Instances of descendants of this class will have these functions called
 * (in order) so that the correct output is produced:
 * 1.  * 
 * 
 * In the MVC model, the B4SM_Renderer instances are the Controller,
 * with the Query providing the model.  The View instances are be passed
 * to provide query-specific rendering for the block.
 * 
 * To create a view for a block, extend this class and provide
 * implementations of the functions:
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.5
 *
 * @package    blocks-for-sermon-manager
 * @subpackage blocks-for-sermon-manager/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
abstract class B4SM_View {	

	/*
	 * The class name that identifies this block for css to target.
	 * This is output in a surrounding div within the .b4sm div so that
	 * we can target the css with (for example): .b4sm #wpfc-sermons
	 * 
	 * If this value is not set, this is a flag to say that no block id should
	 * be written out.  This will impact the ability of CSS to target the block.
	 * 
	 * @since	1.0.5
	 */
	protected string $block_class_id;
	
	/*
	 * The short string that identifies the data that this block will be displaying.
	 * This is output in the warning when there is no query data to be displayed.
	 * 
	 * If this value is not set, this is a flag to say that no warning should
	 * be written out.  This is not usually good practice!
	 * 
	 * @since	1.0.5
	 */
	protected string $data_descriptor;


	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts ) {
		$this->sanitize_attributes( $atts );
	}


	/*
	 * Sanitizes copies the block attribute array passed into the constructor
     * setting internal variables to sanitized values of the block attributes.
	 *
	 * This function should be overridden to add any additional attribute
	 * santizing needed by subclasses.
	 * NOTE: The child class implementation should ensure it calls 
	 * parent::sanitize_attributes( $atts ) so that the sanitizing
	 * provided here is also done in the child class.
	 * 
	 * This function is only used internally, called from the constructor
	 * 
 	 * @since	1.0.5
	 */
	protected abstract function sanitize_attributes( array $atts ): void;


	/*
	 * Helper function to output the container style required to add in
	 * any supplied colour attribute values for each colour attribute key
	 * which is in the block attributes.  Colour attribute keys will become
	 * the css variables set with the colour value supplied, and so keys
	 * which would make illegal css variables and values which are not
	 * hex colour values or 'transparent' are all stripped out.
	 * 
	 * PRE-CONDITION: $colour_attributes is the result of calling
	 * 				  B$SM_Utilites::sanitize_colour_attributes()
	 * 
	 * @param	array	$colour_attributes	The attribute key to colour value map
	 * 										These keys must be valid css variable
	 * 										names and colour values valid hex
	 * 										colours or 'transparent'	
 	 * @since	1.0.5
	 */
	protected function colour_styles( array $colour_attributes ): string {
		$result = '';
		if ( sizeof( $colour_attributes ) > 0 ) {
			$result .= ' style="';
			foreach ( $colour_attributes as $colour_key => $colour_value ) {
				$result .= '--' . $colour_key . ': ' . $colour_value . '; ';
			}
			$result .= '"';
		}
		return $result;
	}


	/*
	 * Echos a warning about no items to display being found.
	 * Called from the renderer if there is no data to display
	 * 
	 * @since	1.0.5
	 */
	public function no_data_warning(): void {
		if ( isset( $this->data_descriptor ) ) {
            ?>
            <div class="b4sm-not-found">
                <h2 class="b4sm-entry-title">
                    <?php echo esc_html__( 'Not Found', 'blocks-for-sermon-manager' ); ?>
                </h2>
                <div class="b4sm-entry-content">
                    <?php echo esc_html( __( 'No', 'blocks-for-sermon-manager' ) . ' ' . $this->data_descriptor . ' ' . __( 'to display', 'blocks-for-sermon-manager' ) ); ?>
                </div>
            </div>
            <?php
		}
	}


	/*
	 * Output the default start of the main block container.  This is a
	 * convenience function for child classes to use if they wanted to
	 * rewrite the open_surrounding_containers() function.
	 * 
 	 * @since	1.0.5
	 */
	protected function open_block_container(): void {
	    $output = '<div';
	    if ( isset( $this->block_class_id ) ) {
	        $output .= " id='" . $this->block_class_id . "'";
	    }
	    $output .= '>' . PHP_EOL;
	    echo wp_kses_post( $output );
	}


	/*
	 * Output the container openings for containers that surround the data.
	 *
	 * A child class may override this to output their own container
	 * surrounds needed for their block, but as the first line in the
	 * overriding function should be a call to:
	 * 	   parent::open_surrounding_containers();
	 * 
 	 * @since	1.0.5
	 */
	public function open_surrounding_containers(): void {
	    $this->open_block_container();
	}


	/*
	 * This is the function the child class must implement that will
	 * output the HTML response for one item from the query.  In a query
	 * this function will be called once for each item returned by the query
	 * loop.
	 * 
 	 * @since	1.0.5
	 */
	public abstract function render_item(): void;


	/*
	 * Output the container closing for containers that surround the data.
	 *
	 * A child class may override this to output their own container
	 * surrounds needed for their block, but as the first line in the
	 * overriding function should be a call to:
	 * 	   parent::close_surrounding_containers();
	 * 
 	 * @since	1.0.5
	 */
	public function close_surrounding_containers(): void {
		$this->close_block_container();
	}


	/*
	 * Output the default ending to the main block container.  This is a
	 * convenience function for child classes to use if they wanted to
	 * rewrite the open_surrounding_containers() function.
	 * 
 	 * @since	1.0.5
	 */
	protected function close_block_container(): void {
	    echo '</div>';
	}

}
