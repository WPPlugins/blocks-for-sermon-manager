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
 * The view class for service types field of the sermon, which displays the sermon
 * service types, and optionally prefix and/or suffix strings.  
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
class B4SM_Service_Types_View extends B4SM_Field_View {

   public function __construct( array $atts ) {
		$this->block_class_id = 'b4sm-service-types-field';	   
        parent::__construct( $atts );
    }

    public function render_item(): void {
		Utilities::display_service_types( $this->string_attributes[ 'prefix' ], $this->string_attributes[ 'suffix' ] ?? '', $this->boolean_attributes[ 'show_empty' ] );
	}

}
