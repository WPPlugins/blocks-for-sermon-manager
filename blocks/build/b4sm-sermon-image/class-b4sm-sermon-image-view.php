<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-field-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-utilities.php';

use amb_dev\b4sm\B4SM_Field_View as B4SM_Field_View;
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/**
 * The view class for date field of the sermon, which displays the sermon image.
 *
 * To use, create an instance of this class, and an instance of the B4SM_Renderer
 * class, passing the block attributes to the constructor of each.  Then call
 * the render() function of the renderer instance, passing it the view instance.
 * The renderer will ensure that all the required html to render the block
 * correctly is output around the html for the field which is provided by the
 * render_item() function in this class.
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.5
 *
 * @package    blocks-for-sermon-manager
 * @subpackage blocks-for-sermon-manager/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Sermon_Image_View extends B4SM_Field_View {

    /*
	 * The Image View doesn't have any block attributes to use, so reset
	 * the class constants to have no attributes.
	 * 
	 * @since	1.0.5 
	 */
	protected const BOOLEAN_ATTRIBUTE_KEYS = array();
	protected const STRING_ATTRIBUTE_KEYS = array();


    public function __construct( array $atts ) {
   		$this->block_class_id = 'b4sm-sermon-image-field';
        parent::__construct( $atts );
    }

    /*
     * There are no attributes captured in the block editor for sermon image
     * and so we are overriding this function so that we don't look for any
     * attributes despite the defaults.
     */
    protected function sanitize_attributes( array $atts ): void {
        // $this->string_attributes = Utilities::sanitize_string_attributes( $atts, self::STRING_ATTRIBUTE_KEYS );
        // $this->boolean_attributes = Utilities::sanitize_boolean_attributes( $atts, self::BOOLEAN_ATTRIBUTE_KEYS );
    }
    
    public function render_item(): void {
		Utilities::display_sermon_image();
	}

}
