<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-sermon-grid-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-utilities.php';

use amb_dev\b4sm\B4SM_View as View;
use amb_dev\b4sm\B4SM_Sermon_Grid_View as B4SM_Sermon_Grid_View;
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/**
 * The view class to display sermons on landscape cards, one sermon per row.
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
class B4SM_Sermon_Rows_View extends B4SM_Sermon_Grid_View {	

	/*
	 * Override the colour attribute keys - the Row view needs fewer
	 * colour attributes than the grid view because we don't treat the
	 * meta data section as having different colours in this block.
	 * 
	 * @since	1.0.5 
	 */
	protected const COLOUR_ATTRIBUTE_KEYS = array( 'background_color', 'text_color' );


	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts ) {
		$this->block_class_id = 'b4sm-sermon-rows';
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
		$this->display_attributes = Utilities::sanitize_boolean_attributes( $atts, parent::DISPLAY_ATTRIBUTE_KEYS );
		/* Sanitize the color attributes */
		$this->colour_attributes = Utilities::sanitize_colour_attributes( $atts, self::COLOUR_ATTRIBUTE_KEYS );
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

					<div class="b4sm-sermon-header">
						<?php
						Utilities::display_sermon_series( show_empty: Utilities::HIDE_IF_EMPTY );
						Utilities::display_sermon_title();
						Utilities::display_sermon_passage();
						?>
					</div>

					<?php
					if ( $this->display_attributes[ 'display_description' ] ) {
						Utilities::display_sermon_description();
					}

					if ( $this->display_attributes[ 'display_media' ] ) {
						Utilities::display_media();
					}

					if ( $this->display_attributes[ 'display_files' ] ) { 
						Utilities::display_sermon_files( __( 'Sermon Notes / Files', 'blocks-for-sermon-manager' ) );
					}
					
					if ( $this->display_attributes[ 'display_meta' ] ) { ?>
					<div class="b4sm-sermon-footer">
						<div class="b4sm-sermon-meta">
							<?php
							if ( $this->display_attributes[  'display_preacher' ] ) {
								Utilities::display_sermon_preachers( show_empty: Utilities::HIDE_IF_EMPTY );
							}
							Utilities::display_sermon_date( show_empty: Utilities::HIDE_IF_EMPTY );
							Utilities::display_service_types( show_empty: Utilities::HIDE_IF_EMPTY );
							?>
						</div>
					</div>
					<?php
					}
					?>

				</div>
				
			</div>

		</div>
		<?php
	}

}
