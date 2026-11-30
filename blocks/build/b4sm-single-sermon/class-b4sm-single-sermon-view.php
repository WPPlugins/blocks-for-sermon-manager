<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;


// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-sermon-grid-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-utilities.php';

use amb_dev\b4sm\B4SM_Sermon_Grid_View as B4SM_View;
use amb_dev\b4sm\B4SM_Sermon_Grid_View as B4SM_Sermon_Grid_View;
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/**
 * The view class to display a single sermon.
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
class B4SM_Single_Sermon_View extends B4SM_Sermon_Grid_View {

	/*
	 * Attribute value arrays which we take from the block attributes
	 * provided, sanitize the values, and then set sanitized values into
	 * the arrays using the appropriate key.
	 * 
	 * @since	1.0.5 
	 */
	protected const DISPLAY_ATTRIBUTE_KEYS = array( 'display_title', 'display_passage', 'display_series', 'display_description', 'display_media', 'display_files', 'display_details', 'display_series', 'display_preacher', 'display_date', 'display_topics', 'display_service_type' );

	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts ) {
		$this->block_class_id = 'b4sm-single-sermon';
		$this->data_descriptor = 'sermon';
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
		/* No colour attributes at the present */
		$this->colour_attributes = Utilities::sanitize_colour_attributes( $atts, self::COLOUR_ATTRIBUTE_KEYS );
	}


	/*
	 * Output the container openings for containers that surround the loop.
	 * 
 	 * @since	1.0.5
	 */
	public function open_surrounding_containers(): void {
		/* Main block div */
		$this->open_block_container();

		/* Add the sermon container id and class, and add the colour
		 * attributes as styles within this div.                     */
		echo wp_kses_post(
			'<div id="b4sm-sermons-container" class="b4sm-single-sermon-content"'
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
        if ( ! post_password_required( get_post() ) ) {
        ?>
            <article class="b4sm-sermon">

                <div class="b4sm-sermon-inner">
                    <?php
                    /* If an image is available, display the sermon image */
                    Utilities::display_sermon_image( show_empty: Utilities::HIDE_IF_EMPTY );
                    ?>
                    <div class="b4sm-sermon-main">
                        <?php
                        if ( $this->display_attributes[ 'display_title' ] ) {
                            Utilities::display_sermon_title();
                        }
                        if ( $this->display_attributes[ 'display_passage' ] ) {
                            Utilities::display_sermon_passage( __( 'Passage: ', 'blocks-for-sermon-manager' ) , show_empty: Utilities::HIDE_IF_EMPTY );
                        }
                        if ( $this->display_attributes[ 'display_description' ] ) {
                            Utilities::display_sermon_description( __( 'Description: ', 'blocks-for-sermon-manager' ), show_empty: Utilities::HIDE_IF_EMPTY );
                        }
                        if ( $this->display_attributes[ 'display_media' ] ) {
                            Utilities::display_media();
                        }
                        if ( $this->display_attributes[ 'display_files' ] ) { 
                            Utilities::display_sermon_files( __( 'Sermon Notes / Files', 'blocks-for-sermon-manager' ) );
                        }
                        if ( $this->display_attributes[ 'display_details' ] ) { ?>
                        <div class="b4sm-sermon-footer">
                            <div class="b4sm-sermon-meta">
                                <div class="b4sm-sermon-meta-items">
                                    <?php
                                    if ( $this->display_attributes[ 'display_series' ] ) {
                                        Utilities::display_sermon_series( __( 'Series: ', 'blocks-for-sermon-manager' ), show_empty: Utilities::HIDE_IF_EMPTY );
                                    }
                                    if ( $this->display_attributes[ 'display_preacher' ] ) {
                                        Utilities::display_sermon_preachers( __( 'Preacher: ', 'blocks-for-sermon-manager' ), show_empty: Utilities::HIDE_IF_EMPTY );
                                    }
                                    if ( $this->display_attributes[ 'display_date' ] ) {
                                        Utilities::display_sermon_date( __( 'Preached on: ', 'blocks-for-sermon-manager' ), show_empty: Utilities::HIDE_IF_EMPTY );
                                    }
                                    if ( $this->display_attributes[ 'display_topics' ] ) {
                                        Utilities::display_sermon_topics( __( 'Topics: ', 'blocks-for-sermon-manager' ), show_empty: Utilities::HIDE_IF_EMPTY );
                                    }
                                    if ( $this->display_attributes[ 'display_service_type' ] ) {
                                        Utilities::display_service_types( __( 'Service Type: ', 'blocks-for-sermon-manager' ), show_empty: Utilities::HIDE_IF_EMPTY );
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    
                    </div>

                </div>

            </article>

        <?php
        } else {
            echo wp_kses( get_the_password_form( $post ) );
        }
    }

}
