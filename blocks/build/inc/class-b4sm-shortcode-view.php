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
 * A base view class for the display of sermon manager shortcodes by a block.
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
class B4SM_Shortcode_View extends B4SM_View  {
    
	/*
	 * Attribute value arrays which we take from the block attributes
	 * provided, and use to create the shortcode parameter string to pass
	 * to the shortcode when it is called.
	 * 
	 * @var array VALID_ATTRIBUTES    a map of attribute keys to default values
	 * @since	1.0.5
	 */
	protected array $valid_attributes;


    /*
     * The name of the shortcode, which will be used, together with the shortcode
     * parameters computed from the block attributes, to create the shortcode
     * string. This should be set by the constructor.
     *
     * @since	1.0.5
     * @var string  $shortcode_name  the name of the shortcode to call
     */
    protected string $shortcode_name;


	/*
	 * The string we accumulate the shortcode parameters into prior to calling
	 * the shortcode.
	 *
	 * NOTE: we don't need to sanitize these, because the shortcode itself does
	 *       the validation and output sanitization.
	 *
	 * @var    string    $shortcode_arguments    the string of shortcode arguments
	 *                                           created from the block attributes
	 */
	protected string $shortcode_arguments = '';


	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
    public function __construct( array $atts, string $block_class_id, string $shortcode_name, array $valid_attributes ) {
		$this->block_class_id = sanitize_html_class( $block_class_id );
        $this->shortcode_name = $shortcode_name;
		$this->valid_attributes = $valid_attributes;
        parent::__construct( $atts );
    }


	/* 
	 * This function is now only used to construct the shortcode_arguments string
	 * because the shortcode does all the remaining validation and sanitization
	 * on that string.  Each valid attribute key which is present in the block
	 * attributes is written as a space separated string of key="value" entries
	 * in the $shortcode_arguments string apart from:
	 *    - if a shortcode attribute is missing from the block attributes
	 *    - if an attribute value is already the default value
	 *    - if an attribue has as its value the empty string,
	 * In these circumstances nothing is written to the string so that we don't
	 * require the shortcode to check on any attribute value for which the
	 * default value is already set.
	 * 
 	 * @since	1.0.5
	 */
    protected function sanitize_attributes( array $atts ): void {
		$this->shortcode_arguments = '';
		foreach ( $this->valid_attributes as $key => $default ) {
			if ( isset( $atts[ $key ] ) &&
			    ( $atts[ $key ] !== $default )  && ( $atts[ $key ] !== '' ) ) {
				$this->shortcode_arguments .= ' ' . $key . '=' . '"' . $atts[ $key ] . '"';
			}
		}
    }


	/*
	 * The shortcode will output any warnings needed - so this does nothing.
	 * 
	 * @since	1.0.5
	 */
	public function no_data_warning(): void {}


	/*
	 * Construct the shortcode command from the shortcode name and arguments
	 * which must have been created in the constructor, and then call the
	 * shortcode to output the HTML response.
	 * 
 	 * @since	1.0.5
	 */
    public function render_item(): void {
        /* We don't need to run wp_kses on output - the shortcode sanitizes the output */
        echo do_shortcode( '[' . $this->shortcode_name . $this->shortcode_arguments . ']' );
		// DEBUG:
		// echo '<p>' . $this->shortcode_arguments . '</p>';
 	}

}

