<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . 'class-b4sm-utilities.php';

use amb_dev\b4sm\B4SM_View as B4SM_View;
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/* Ensure that the sermon player scripts are imported if the post this is
 * used within is not a sermon archive or a single sermon post.           */
if ( ! defined( 'SM_ENQUEUE_SCRIPTS_STYLES' ) ) { define( 'SM_ENQUEUE_SCRIPTS_STYLES', true ); }


/**
 * The view class to display a grid of sermons.
 * 
 * In the MVC model, the B4SM_Renderer instances are the Controller,
 * with the Query providing the model.  The View instances are be passed
 * to provide query-specific rendering for the block.
 * 
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.5
 *
 * @package    blocks-for-sermon-manager
 * @subpackage blocks-for-sermon-manager/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Sermon_Grid_View extends B4SM_View {	

	/*
	 * Attribute value arrays which we take from the block attributes
	 * provided, sanitize the values, and then set sanitized values into
	 * the arrays using the appropriate key.
	 * 
	 * @since	1.0.5 
	 */
	protected const DISPLAY_ATTRIBUTE_KEYS = array( 'display_preacher', 'display_description', 'display_files', 'display_media', 'display_meta' );
	protected array $display_attributes = array();

	protected const COLOUR_ATTRIBUTE_KEYS = array( 'sermon_background_color', 'sermon_text_color', 'meta_background_color', 'meta_text_color' );
	protected array $colour_attributes = array();


	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts ) {
		$this->block_class_id = 'b4sm-sermon-grid';
		$this->data_descriptor = 'sermons';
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
	}


	/*
	 * Output the container openings for containers that surround the loop.
	 * 
 	 * @since	1.0.5
	 */
	public function open_surrounding_containers(): void {
		/* Output any preceding divs */
		$this->open_block_container();

		/* Add the sermon container id and class, and add the colour
		 * attributes as styles within this div.                     */
		echo wp_kses_post(
			'<div id="b4sm-sermons-container" class="b4sm-sermons-content"'
		 		  . $this->colour_styles( $this->colour_attributes )
				  . '>' . PHP_EOL
		);
	}


	/*
	 * This is the function the child class must implement that will
	 * output the HTML response for one item from the query.  This function
	 * will be called once for each item returned by the query loop.
	 * 
 	 * @since	1.0.5
	 */
	public function render_item(): void {
		?>
		<div class="b4sm-sermon">

			<div class="b4sm-sermon-inner">

				<?php
				/* If an image is available, display the sermon image */
				Utilities::display_sermon_image();	
				?>

				<div class="b4sm-sermon-main">

					<?php
					/* Display the sermon title */
					Utilities::display_sermon_title();

					/* Display the sermon passage with a prefix of 'Passage: ' */
					Utilities::display_sermon_passage( __( 'Passage: ', 'blocks-for-sermon-manager' ) );

					/* Display the sermon description with a prefix of 'Description:, if a description exists ' */
					if ( $this->display_attributes[ 'display_description' ] ) {
						Utilities::display_sermon_description( __( 'Description: ', 'blocks-for-sermon-manager' ) );
					}

					/* Display the sermon media (if any exists) */
					if ( $this->display_attributes[ 'display_media' ] ) {
						Utilities::display_media();
					}

					/* Display the sermon notes/bulletin (if any exists) */
					if ( $this->display_attributes[ 'display_files' ] ) { 
						Utilities::display_sermon_files( __( 'Sermon Notes / Files', 'blocks-for-sermon-manager' ) );
					}
					
					if ( $this->display_attributes[ 'display_meta' ] ) { ?>
					<div class="b4sm-sermon-footer">
						<div class="b4sm-sermon-meta">
							<div class="b4sm-sermon-meta-items">
								<?php if ( $this->display_attributes[  'display_preacher' ] ) { ?>
									<?php
									/* Display the preachers with a prefix of 'Preacher :' */
									Utilities::display_sermon_preachers( __( 'Preacher: ', 'blocks-for-sermon-manager' ) );
									?>
								<?php } ?>
								<?php
								/* Display the sermon series with a prefix of 'Series :' */
								Utilities::display_sermon_series( __( 'Series: ', 'blocks-for-sermon-manager' ) );
								?>										
								<?php
								/* Display the sermon date with a prefix of 'Preached on :' */
								Utilities::display_sermon_date( __( 'Preached on: ', 'blocks-for-sermon-manager' ) );
								?>
								<?php
								/* Display the service type with a prefix of 'Service Type :' */
								Utilities::display_service_types( __( 'Service Type: ', 'blocks-for-sermon-manager' ) );
								?>
							</div>
						</div>
					</div>
					<?php } ?>

				</div>
				
			</div>
			
		</div>
		<?php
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
