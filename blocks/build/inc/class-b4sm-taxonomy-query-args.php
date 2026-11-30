<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-query-args.php';
use amb_dev\b4sm\B4SM_Query_Args as B4SM_Query_Args;


/**
 * Enables construction of a query arguments array that can be used to
 * query the sermon taxonomies with fully sanitized query values.
 * 
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.6
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Taxonomy_Query_Args extends B4SM_Query_Args {

	/*
	 * Valid values for the sort order direction.
	 *
	 * @since   1.0.6
	 * @access  public
	 * @const   array(string)	ORDER_VALUES	Valid sermon order values
	 */
	public const ORDER_VALUES = array( 'count', 'name', 'term_id', 'none' );


	/*
	 * Valid Taxonomy names to expect to be requested in the attributes.
	 *
	 * @since   1.0.6
	 * @access  public
	 * @const   array(string)	TAXONOMY_NAMES	Legal taxonomy names to query
	 */
	public const TAXONOMY_NAMES = array( 'wpfc_preacher', 'wpfc_sermon_series', 'wpfc_sermon_topics', 'wpfc_bible_book', 'wpfc_service_type' );


	/*
	 * Construct the initial query args values, setting the post type to
	 * sermons which have status 'published', and setting the paging of
	 * the query output from the passed in parameters.  If no other query
	 * arguments are added, this will return all sermons paged appropriately.
	 * 
	 * @since	1.0.4
	 */
	public function __construct() {
		parent::__construct();
	}


	/**
	 * Query Args modifier which adds the taxonomy to be queries, or sets
	 * the taxonomy to be queries to the first in the TAXONOMY_NAMES array
	 * if a taxonomy name not in the TAXONOMY_NAMES array is given.
	 *
	 * @since   1.0.6
	 * @access  public
	 * @param	string	$taxonomy	The taxonomy name to add to the query.
	 */
	protected function add_taxonomy( string $taxonomy = '' ): void {
		$taxonomy = trim( strtolower( $taxonomy ) );
		$taxonomy = in_array( $taxonomy, self::TAXONOMY_NAMES ) ? $taxonomy :  array_first( self::TAXONOMY_NAMES );
		$this->query_args[ 'taxonomy' ] = $taxonomy;
	}


	/**
	 * Query Args modifier which adds the maximum number of preachers to
	 * include in the output.  If the number provided not a positive
	 * integer the query args are not modified.
	 *
	 * @since   1.0.6
	 * @access  public
	 * @param   int	$number	The maximum number of preachers to be output
	 * @param	string	$args_key	The args key to add the valid value to.
	 */
	protected function add_number_of_terms( int $number = 0 ): void {
		if ( $number > 0 ) {
			$this->query_args[ 'number' ] = $number;
		}
	}


	/**
	 * Query Args modifier which adds all the above taxonomy filters using
	 * the array of attributes provided from a Gutenberg block.  The
	 * attribute array is scanned for attributes with keys:
	 *    taxonomy,
	 *    order_by, order_direction, 
   	 *	  include, exclude, number
	 * The values these can take correspond to the parameter requirements
	 * in the functions above.  'taxonomy' is the taxonomy to be queried.
	 * 'include' and 'exclude' are arrays of term IDs to include
	 * (exclusively) or exclude (i.e. all except), where exclude overrides
	 * include if set.  'number' is the maximum number of preachers to be
	 * returned by this query.  Using these, we can limit output to any
	 * specific term(s) or subset of terms.
	 *
	 * @since    1.0.6
	 * @access   public
	 * @param	 $attributes	The attribute array (see above for details)
	 */
	public function add_filters_from_attributes( array $attributes ): void {
		/* Add the Taxonomy to be queried */
		$this->add_taxonomy( isset( $attributes[ 'taxonomy' ] ) ? $attributes[ 'taxonomy' ] : '' );		
		/* Include all terms, no matter if they are unused elsewhere */
		$this->query_args[ 'hide_empty' ] = false;
		/* Return all taxonomy fields */
		$this->query_args[ 'fields' ] = 'all';
		/* If specific preachers to be included, then add their IDs */
		$this->add_IDs( 
			IDs: isset( $attributes[ 'include' ] ) ? $attributes[ 'include' ] : '',
			args_key: 'include'
		);
		/* If to list preachers EXCEPT those excluded, add the excluded IDS */
		$this->add_IDs( 
			IDs: isset( $attributes[ 'exclude' ] ) ? $attributes[ 'exclude' ] : '',
			args_key: 'exclude'
		);
		/* Add any limit to the number of terms to display */
		$this->add_number_of_terms( number: isset( $attributes[ 'number' ] ) ? intval( $attributes[ 'number' ] ) : 0 );
		/* Add the sort order, with order by descending sermon count as the default */
		$this->add_sort_order(
			order_by: isset( $attributes[ 'order_by' ] ) ? $attributes[ 'order_by' ] : 'count',
			order_direction: isset( $attributes[ 'order_direction' ] ) ? $attributes[ 'order_direction' ] : 'DESC',
			order_values: B4SM_Taxonomy_Query_Args::ORDER_VALUES
		);
	}
	
	
}	
