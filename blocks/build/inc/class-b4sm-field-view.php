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
 * A base view class for the display of a sermon field by a block.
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
abstract class B4SM_Field_View extends B4SM_View  {

	/*
	 * Attribute value arrays which we take from the block attributes
	 * provided, sanitize the values, and then set sanitized values into
	 * the arrays using the appropriate key.
	 * 
	 * @since	1.0.5 
	 */
	protected const BOOLEAN_ATTRIBUTE_KEYS = array( 'show_empty' );
	protected array $boolean_attributes = array();

	protected const STRING_ATTRIBUTE_KEYS = array( 'prefix', 'suffix' );
    protected array $string_attributes = array();
    
	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
    public function __construct( array $atts ) {
        parent::__construct( $atts );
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
    protected function sanitize_attributes( array $atts ): void {
        $this->string_attributes = Utilities::sanitize_string_attributes( $atts, self::STRING_ATTRIBUTE_KEYS );
        $this->boolean_attributes = Utilities::sanitize_boolean_attributes( $atts, self::BOOLEAN_ATTRIBUTE_KEYS );
    }
    
	/*
	 * Remove any warning about no items to display being found
	 * because some fields can be empty.
	 * 
	 * @since	1.0.5
	 */
	public function no_data_warning(): void {}

}

