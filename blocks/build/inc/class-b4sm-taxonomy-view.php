<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-utilities.php';

use amb_dev\b4sm\B4SM_View as B4SM_View;
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/**
 * The view class to display a grid of taxonomy details.
 * 
 * In the MVC model, the B4SM_Renderer instances are the Controller,
 * with the Query providing the model.  The View instances are be passed
 * to provide query-specific rendering for the block.
 * 
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.6
 *
 * @package    blocks-for-sermon-manager
 * @subpackage blocks-for-sermon-manager/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Taxonomy_View extends B4SM_View {	

	/*
	 * Attribute value arrays which we take from the block attributes
	 * provided, sanitize the values, and then set sanitized values into
	 * the arrays using the appropriate key.
	 * 
	 * @since	1.0.7
	 */
	protected const DISPLAY_ATTRIBUTE_KEYS = array( 'display_photo', 'display_name', 'display_description', 'display_count' );
	protected array $display_attributes = array();

	protected const COLOUR_ATTRIBUTE_KEYS = array( 'background_color', 'text_color', 'count_background_color', 'count_text_color' );
	protected array $colour_attributes = array();

	protected const IMAGE_ATTRIBUTE_SIZES = array( 'thumbnail', 'sermon-small', 'sermon_medium', 'sermon_wide', 'large', 'full' );
	protected string $image_size = 'full';


	/*
	 * The string to use as a base for all the class names to be used within
	 * the block.  Whereas the block_id describes the whole taxonomy output,
	 * the base class describes each term's output.  Eg. a grid output of a
	 * taxonomny of preachers may have an id of b4sm_preachers_grid but would
	 * then have a class base of b4sm_preacher which is used by this class to
	 * create classes b4sm_preacher_content, b4sm_preacher_image etc.
	 *
	 * @since	1.0.7
	 * @var		string	$class_base	The base of the class descriptors used
	 * 								for all the parts of the term output.
	 */
	protected string $class_base;


	/*
	 * Holds the current term to be output in a subsequent call to render_item()
	 * Used by the Taxonomy_Renderer to set each term before it is rendered.
	 * 
	 * Note: We cannot simply add this as a parameter to render_item() because
	 * null initialised parameters are now deprecated but a non initialised
	 * parameter would be incompatible with the View definition of render_item()
	 * 
	 * @since	1.0.7
	 * @var		string	$current_term	The base of the class descriptors used
	 * 									for all the parts of the term output.
	 */
	protected \WP_Term $current_term;


	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.7
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts, string $block_id, string $class_base, string $data_descriptor = 'term' ) {
		$this->block_class_id = sanitize_html_class( $block_id );
		$this->class_base = sanitize_html_class( $class_base );
		$this->data_descriptor = sanitize_text_field( $data_descriptor );
		$this->sanitize_attributes( $atts );
	}


	/*
	 * Sanitizes copies the block attribute array passed into the constructor
	 * so we have a local copy, and then sets internal variables to
	 * sanitized values of the block attributes.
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
	protected function sanitize_attributes( array $atts ): void {
		/* Sanitize the attributes from $attributes which we are going to be using */
		$this->display_attributes = Utilities::sanitize_boolean_attributes( $atts, self::DISPLAY_ATTRIBUTE_KEYS );
		/* Sanitize the color attributes */
		$this->colour_attributes = Utilities::sanitize_colour_attributes( $atts, self::COLOUR_ATTRIBUTE_KEYS );
		/* Sanitize other needed attributes */
		if ( isset( $atts[ 'image_size' ] ) && in_array( $atts[ 'image_size' ], self::IMAGE_ATTRIBUTE_SIZES ) ) {
			$this->image_size = $atts[ 'image_size' ];
		}
	}


	/*
	 * Output the container openings for containers that surround the loop.
	 * 
 	 * @since	1.0.5
	 */
	public function open_surrounding_containers(): void {
		/* Output any preceding divs */
		$this->open_block_container();

		/* Add the preachers container id and class, and add the colour
		 * attributes as styles within this div.                     */
		echo wp_kses_post(
			'<div id="' . $this->class_base . '-container' . '"'
						. '" class="' . $this->class_base . '-content"'
		 				. $this->colour_styles( $this->colour_attributes )
						. '>' . PHP_EOL
		);
	}


	/*
	 * Set the term to be rendered in a subsequent call to render_term()
	 * 
	 * @since	1.0.7
	 */
	public function set_term( \WP_Term $term ) : void {
		$this->current_term = $term;
	}


	/*
	 * This is the function the child class must implement that will
	 * output the HTML response for one item from the query.  This function
	 * will be called once for each item returned by the query loop.
	 * 
 	 * @since	1.0.5
	 */
	public function render_item(): void {
		if ( isset( $this->current_term ) ) {
			?>
			<div class="<?php echo $this->class_base; ?>">

				<div class="<?php echo $this->class_base; ?>-inner">

					<?php
					/* If an image is available and wanted, display the preacher image */
					if ( $this->display_attributes[ 'display_photo' ] ) {
						Utilities::display_taxonomy_image( $this->current_term, $this->class_base, $this->image_size );
					}	
					?>

					<div class="<?php echo $this->class_base; ?>-main">

						<?php
						/* Display the preacher name (if available) */
						if ( $this->display_attributes[ 'display_name' ] ) {
							Utilities::display_taxonomy_name( $this->current_term, $this->class_base );
						}

						/* Display the sermon description with a prefix of 'Description:, if a description exists ' */
						if ( $this->display_attributes[ 'display_description' ] ) {
							Utilities::display_taxonomy_description( $this->current_term, $this->class_base );
						}
						
						if ( $this->display_attributes[ 'display_count' ] ) {
							echo '<div class="' . $this->class_base . '-footer">';
								Utilities::display_taxonomy_count( $this->current_term, $this->class_base, __( 'Sermons: ', 'blocks-for-sermon-manager' ) );
							echo '</div>';
						}
						?>

					</div>
					
				</div>
				
			</div>
			<?php
		}
	}
	

	/*
	 * Output the closing of the containers that surround the loop.
	 * 
 	 * @since	1.0.5
	 */
	public function close_surrounding_containers(): void {
		/* Output the end of the div for the ID wpfc-sermons-container */
		echo '</div>' . PHP_EOL;
		
		/* Now output the end of any surrounding divs */
		$this->close_block_container();
	}

}
