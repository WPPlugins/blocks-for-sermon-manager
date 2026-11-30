<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-sermon-grid-view.php';
require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-utilities.php';

use amb_dev\b4sm\B4SM_Sermon_Grid_View as View;
use amb_dev\b4sm\B4SM_Utilities as Utilities;


/**
 * The view class to display a table of sermons.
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
class B4SM_Sermon_Table_View extends B4SM_Sermon_Grid_View {

	/*
	 * Attribute value arrays which we take from the block attributes
	 * provided, sanitize the values, and then set sanitized values into
	 * the arrays using the appropriate key.
	 * 
	 * @since	1.0.5 
	 */
	protected const DISPLAY_ATTRIBUTE_KEYS = array( 'display_table_header', 'display_title', 'display_passage', 'display_series', 'display_preacher', 'display_date', 'display_topics', 'display_service_type' );
	protected const COLOUR_ATTRIBUTE_KEYS = array( 'header_color', 'header_text_color', 'alt_row_color' );

	/*
	 * The column titles of every possible table column, indexed by the
	 * corresponding block attribute value.
	 * 
	 * @since	1.0.5 
	 */
	protected array $column_titles;

	/*
	 * An array containing the column titles of each column that is to be
	 * displayed.  The array is constructed by the constructor function
	 * from the array $table_attributes.  The array is used for the
	 * table header display and to iterate through each field of the
	 * sermon to be displayed for each sermon.
	 * 
	 * @since	1.0.5 
	 */
	private array $table_columns = array();

	/*
	 * Set up variables required for the view from the block-supplied
	 * attributes, sanitizing each attribute value.
	 *
 	 * @since	1.0.5
	 * @param	array() $atts	The attributes passed in from the user
	 * 							interaction with the block.
	 */
	public function __construct( array $atts ) {
		$this->block_class_id = 'b4sm-sermons-table';
		$this->initialise_column_titles();
		$this->data_descriptor = 'sermons';
		$this->sanitize_attributes( $atts );
	}


	/*
	 * Set up the column titles to their values.  The $column_titles
	 * variable is, in effect, a constant.  It is just provided as a variable
	 * to that sub-classes can change the header values without having to
	 * rewrite the constructor entirely.
	 */
	private function initialise_column_titles(): void {
		$this->column_titles = array (
			'display_title' => __( 'Title', 'blocks-for-sermon-manager' ),
			'display_passage' => __( 'Passage', 'blocks-for-sermon-manager' ),
			'display_series' => __( 'Series', 'blocks-for-sermon-manager' ),
			'display_preacher' => __( 'Preacher', 'blocks-for-sermon-manager' ),
			'display_date' => __( 'Date', 'blocks-for-sermon-manager' ),
			'display_topics' => __( 'Topics', 'blocks-for-sermon-manager' ),
			'display_service_type' => __( 'Service', 'blocks-for-sermon-manager' )
		);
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
		/* Use the display attributes to set the required columns in the table */
		$this->create_column_titles();
		/* Sanitize the color attributes */
		$this->colour_attributes = Utilities::sanitize_colour_attributes( $atts, self::COLOUR_ATTRIBUTE_KEYS );
	}

	
	/*
	 * Initialise the array of column titles. This array only contains the column
	 * titles for the columns selected in the block attributes for display.  The
	 * array is a map where the keys are strings that will be used to form the
	 * css selecters for the columns, and the values are the column titles to be
	 * used when displaying the table headings.  The boolean array $display_attributes
	 * that is used to obtain the user choice of which columns to display contains
	 * a extra attribute 'display_table_header' which we have to ignore.
	 *
	 * @since 1.0.5
	 */
	protected function create_column_titles(): void {
		foreach ( $this->display_attributes as $column_attribute => $is_shown ) {
			/* Exclude the table header attribute and any not to be shown */
			if ( ( $column_attribute !== 'display_table_header' ) && $is_shown ) {
				$column_key = str_replace( '_', '-', substr( $column_attribute, 8 ) );
				$this->table_columns[ $column_key ] = $this->column_titles[ $column_attribute ];
			}
		}
	}


	/*
	 * Output the container openings for containers that surround the loop.
	 * 
 	 * @since	1.0.5
	 */
	public function open_surrounding_containers(): void {
		parent::open_surrounding_containers();

		/* If the table header is required, output the table header */
		if ( $this->display_attributes[ 'display_table_header' ] ) {
		    $output = "<div class='b4sm-sermons-table-header'>";
			foreach ( $this->table_columns as $column_key => $title ) {
				$output .= "<div class='b4sm-sermons-table-column b4sm-" . $column_key . "-column' >" . $title . "</div>";
			}
			$output .= "</div>" . PHP_EOL;
			echo wp_kses_post( $output );
		}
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
		<div class='b4sm-sermons-table-row b4sm-sermon'>
		<?php
		foreach ( $this->table_columns as $column_key => $title ) {
			echo wp_kses_post( "<div class='b4sm-sermons-table-column b4sm-" . $column_key . "-column' >" );
			switch ( $column_key ) {
				case 'title':
					Utilities::display_sermon_title();
					break;
				case 'passage':
					Utilities::display_sermon_passage();
					break;
				case 'series':
					Utilities::display_sermon_series();
					break;
				case 'preacher':
					Utilities::display_sermon_preachers();
					break;
				case 'date':
					Utilities::display_sermon_date();							
					break;
				case 'topics':
					Utilities::display_sermon_topics();
					break;
				case 'service-type':
					Utilities::display_service_types();
					break;
			}
			echo "</div>";
		}
		echo "</div>";				
	}

}
