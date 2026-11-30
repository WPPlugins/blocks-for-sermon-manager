<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


require_once plugin_dir_path( __FILE__ ) . '../inc/class-b4sm-query-args.php';
use amb_dev\b4sm\B4SM_Query_Args as B4SM_Query_Args;


/**
 * Enables construction of a query arguments array that can be used to create
 * custom sermon queries for which the query is fully sanitized and correct.
 * 
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Sermon_Query_Args extends B4SM_Query_Args {

	/*
	 * Valid values for the sermon order and the order direction.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @const   array(string)	ORDER_VALUES	Valid sermon order values
	 */
	public const ORDER_VALUES = array( 'date_preached', 'date_published', 'id', 'random', 'title' );


	/*
	 * A mapping between potential filter values and the Sermon Manager
	 * Taxonomy name that corresponds to each value.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @const	array(string => string)	FILTER_WPFC_TAXONOMY_MAP	Filter value to sermon manager taxonomy map
	 */
	public const FILTER_WPFC_TAXONOMY_MAP = array (
		'series_filter'       => 'wpfc_sermon_series',
		'preacher_filter'     => 'wpfc_preacher',
		'topic_filter'        => 'wpfc_sermon_topics',
		'bible_book_filter'   => 'wpfc_bible_book',
		'service_type_filter' => 'wpfc_service_type',
	);


	/*
	 * Construct the initial query args values, setting the post type to
	 * sermons which have status 'published', and setting the paging of
	 * the query output from the passed in parameters.  If no other query
	 * arguments are added, this will return all sermons paged appropriately.
	 * 
	 * @since	1.0.4
	 */
	public function __construct() {
		$this->query_args = array( 'post_type'       => array( 'wpfc_sermon', ),
								   'post_status'     => array( 'publish', ) );
	}


	/**
	 * Query Args modifier which uses the sort order parameters provided to
	 * change the Query Args to reflect these filter values.
	 * 'date_preached' has to be ordered within the query meta data array,
	 * whereas the other sermon orders can be ordered within the main query
	 * array. This function sets the order data in the query array
	 * appropriate to the order requested.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   string	$order_by			A string whose value should be one of the
	 * 										values in const SERMON_ORDER_VALUES.  If
	 * 										the value passed in is not one of these,
	 * 										the default value 'date_preached' is used.
	 * @param	string	$order_direction	'ASC' or 'DESC'. If an illegal value is
	 * 										given the default order 'DESC' is used.
	 */
	protected function add_sort_order( string $order_by = 'date_preached',
									   string $order_direction = 'DESC',
									   array $order_values = B4SM_Sermon_Query_Args::ORDER_VALUES,
									   array $order_direction_values = B4SM_Query_Args::ORDER_DIRECTION_VALUES ): void {
		/* Sanitize the order attributes */
		$order_by = B4SM_Query_Args::sanitize_order_by( $order_by, $order_values );
		$order_direction = B4SM_Query_Args::sanitize_order_direction( $order_direction, $order_direction_values );

		if ( $order_by === 'date_preached' ) {
			/* Add the meta query array to the query arguments if not already there */
			if ( ! isset( $this->query_args[ 'meta_query' ] ) ) {
				$this->query_args[ 'meta_query' ] = array();
				/* Since we may have other meta queries added later, ensure there is an 'AND' of them all */
				$this->query_args[ 'meta_query' ][ 'relation' ] = 'AND';
			}
			$this->query_args[ 'meta_query' ][ 'order_by_sermon_date' ] = array( 'key' => 'sermon_date', 'compare' => 'EXISTS' );
			$this->query_args[ 'orderby' ] = array( 'order_by_sermon_date' => $order_direction );
		} else {
			$this->query_args[ 'orderby' ] = ( $order_by === 'date_published' ) ? 'date' : $order_by;
			$this->query_args[ 'order' ] = $order_direction;
		}
	}


	/**
	 * Query Args modifier which looks at the taxonomy filters requested in
	 * the array passed in and adds a new taxonomy filter for each one set.
	 * 
	 * The valid taxonomy filters in the array are the keys from the constant
	 * FILTER_WPFC_TAXONOMY_MAP, and the value from each key should be the
	 * ID of the taxonomy value wanted for that taxonomy.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param	array	$taxonomy_filters	An array of keys which are valid FILTER_WPFC_TAXONOMY_MAP
	 * 										keys to int values which are valid taxonomy IDs of the
	 *										taxonomy value wanted for that taxonomy.
	 * 										We only look for valid FILTER_WPFC_TAXONOMY_MAP keys in
	 * 										the array, and so the array may carry other information
	 * 										(such as block attributes) which are ignored here.
	 */
	protected function add_taxonomy_filters( array $taxonomy_filters ): void {
		
		/* Iterate through the possible taxonomy filters and set a new
		 * taxonomy filter for each one found.                         */
		foreach ( self::FILTER_WPFC_TAXONOMY_MAP as $filter_name => $taxonomy_name ) {
			if ( isset( $taxonomy_filters[ $filter_name ] ) && ( $taxonomy_filters[ $filter_name ] !== '' ) ) {
				/* Ensure there is a tax query array if none is set so far */
				if ( ! isset( $this->query_args[ 'tax_query' ] ) ) {
					$this->query_args[ 'tax_query' ] = array();
				}
				array_push( $this->query_args[ 'tax_query' ], 
					array( 
						'taxonomy' => $taxonomy_name,
						'field'    => 'id',
						'terms'    => $taxonomy_filters[ $filter_name ],
					)
				);
			}
		}
	}


	/**
	 * Query Args modifier which looks at the year and month provided and
	 * and changes the Query Args to reflect these values.  If the year or
	 * month values passed are 0, then no filter is set for these.
	 * 
	 * The year and month have to be set together because the query needs
	 * a year or else the current year to be used if the year is not set.
	 * 
	 * We filter on 'sermon_date', not 'date' since 'date' is the publication
	 * date; the sermon date is set in the meta data and could be different.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   int	$month	A month number (1-12), or 0 if no month filter
	 * @param	int $year	A year number (1970 on), or 0 if no year filter
	 */
	protected function add_month_year_filters( int $month = 0, int $year = 0 ): void {

		/* Ensure that the year and month values are valid. Set to 0 if not */
		$month = ( ( $month >= 1 ) && ( $month <= 12 ) ) ? $month : 0;
		$year = ( $year > 1970 ) ? $year : 0;

		/* if we will be adding a meta value query, add the base array to
		 * the query if the meta query array doesn't already exist. */
		if ( ( $month > 0 ) || ( $year > 0 ) && ( ! isset( $this->query_args[ 'meta_query' ] ) ) ) {
			$this->query_args[ 'meta_query' ] = array();
			/* Since we will have two meta queries, ensure there is an 'AND' of them both */
			$this->query_args[ 'meta_query' ][ 'relation' ] = 'AND';
		}

		/* Add any month query, if one exists */
		if ( $month > 0 ) {
			/* If there is a year query, use that year, else use the current year */
			$month_year = ( $year > 0 ) ? $year : date("Y");
			/* Add the appropriate month filter as two unix timestamps */
			/* Firstly, add the start of the month specified */
			array_push( $this->query_args[ 'meta_query' ],
				array(
					'key' => 'sermon_date',
					'type' => 'CHAR',
					'value' => strval( mktime( 0, 0, 0, $month, 1, $month_year ) ),
					'compare' => '>='
				)
			);
			/* Secondly, add the end of the month specified */
			$days_in_month = date( "t", mktime( 0, 0, 0, $month, 1, $month_year ) );
			array_push( $this->query_args[ 'meta_query' ],
				array(
					'key' => 'sermon_date',
					'type' => 'CHAR',
					'value' => strval( mktime( 23, 59, 59, $month, $days_in_month, $month_year ) ),
					'compare' => '<='
				)
			);
		}

		/* If needed, add the year query. Only needed if there is no month
		 * query and a year value has been specified.                      */
		if ( ( $year > 0 ) && ( $month === 0 ) ) {
			/* Add the appropriate year filter as two unix timestamps */
			/* Firstly, add the start of the year specified */
			array_push( $this->query_args[ 'meta_query' ],
				array(
					'key' => 'sermon_date',
					'type' => 'CHAR',
					'value' => strval( mktime( 0, 0, 0, 1, 1, $year ) ),
					'compare' => '>='
				)
			);
			/* Secondly, add the end of the year specified */
			array_push( $this->query_args[ 'meta_query' ],
				array(
					'key' => 'sermon_date',
					'type' => 'CHAR',
					'value' => strval( mktime( 23, 59, 59, 12, 31, $year ) ),
					'compare' => '<='
				)
			);
		}

	}


	/*
	 * A helper function to check for a valid date and to set the time
	 * to the start or end of the day dependant on the boolean value
	 * 
	 * @since	1.0.5
	 * @param	string	$date	A Y-m-d format string giving a date
	 * @param	bool	$start	True if the start of the day, false otherwise
	 * @result	string			A unix timestamp of the date, or null
	 * 							if the date supplied was an invalid value
	 */
	protected function sanitize_date( string $date, bool $start = true ): ?string {
		$result = null;
		if ( isset( $date ) && ( $date !== '' ) ) {
			/* Check that the date passed as a string is in the correct format and a valid date */
			$date_check = \DateTime::createFromFormat("Y-m-d", $date );
			if ( ( $date_check !== false ) && ( $date_check::getLastErrors() === false ) ) {
				/* Set the time to start of day and convert the date to Unix Timestamp format */
				if ( $start ) { $date_check->setTime( 0, 0, 0 ); } else { $date_check->setTime( 23, 59, 59 ); }
				$result = strval( $date_check->getTimestamp() );
			}
		}
		return $result;
	}


	/**
	 * Query Args modifier which looks at the before and after parameters,
	 * which are strings giving a date in Y-m-d format, and changes the
	 * Query Args to add in filters to fetch only sermons from the $after
	 * date and up until the $before date. If a date is not set then only
	 * the dates set are used (i.e. $after === '' means from the first
	 * sermon and $before === '' means until the current date).
	 * 
	 * This query filters on the 'sermon_date' meta-data, not 'date' since
	 * 'date' is the publication date but the sermon date set in the meta
	 * data and could be different.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   string	$after	The date from which sermons should be included,
	 * 							given in Y-m-d time format.  Invalid date strings
	 * 							are ignored.
	 * @param	string	$before	The date before which sermons should be included,
	 * 							given in Y-m-d time format.  Invalid date strings
	 * 							are ignored.
	 */
	protected function add_after_before_filters( string $after = '', string $before = '' ):void  {

		$date_after = $this->sanitize_date( $after, true );
		$date_before = $this->sanitize_date( $before, false );

		/* if we will be adding a meta value query, add the base array to
		 * the query if the meta query array doesn't already exist. */
		if ( ( isset( $date_after ) || isset( $date_before ) ) && ( ! isset( $this->query_args[ 'meta_query' ] ) ) ) {
			$this->query_args[ 'meta_query' ] = array();
		}

		/* Add the after and before dates to the meta query, if set */
		if ( isset( $date_after ) ) {
			array_push( $this->query_args[ 'meta_query' ],
				array(
					'key' => 'sermon_date',
					'type' => 'CHAR',
					'value' => $date_after,
					'compare' => '>='
				)
			);
		}
		if ( isset( $date_before ) ) {
			array_push( $this->query_args[ 'meta_query' ],
				array(
					'key' => 'sermon_date',
					'type' => 'CHAR',
					'value' => $date_before,
					'compare' => '<='
				)
			);
		}
		
		/* If both before and after dates are set, there needs to be an AND relationship */
		if ( isset( $date_before) && isset( $date_after ) ) {
			$this->query_args[ 'meta_query' ][ 'relation' ] = 'AND';
		}

	}


	/**
	 * Query Args modifier which adds all the above sermon filters using
	 * the array of attributes provided from a Gutenberg block.  The
	 * attribute array is scanned for attributes with keys:
	 *    sermons_per_page, order_by, order_direction, 
   	 *	  series_filter, preacher_filter, topic_filter,
	 *	  bible_book_filter, service_type_filter,
	 *    year, month, after, before
	 * The values these can take correspond to the parameter requirements
	 * in the functions above.  series_filter, preacher_filter, topic_filter,
	 * bible_book_filter and service_type_filter are the taxonomy filters
	 * and have values which are the ID values of the taxonomy value requested.
	 *
	 * @since    1.0.4
	 * @access   public
	 * @param	 $attributes	The attribute array (see above for details)
	 */
	public function add_filters_from_attributes( array $attributes ): void {
		$this->add_paging(
			no_paging: isset( $attributes[ 'no_paging' ] ) ? $attributes[ 'no_paging' ] :
							( isset( $attributes[ 'sermons_per_page' ] )
								? ( intval( $attributes[ 'sermons_per_page' ] ) === 0 )
								: false ),
			per_page: isset( $attributes[ 'sermons_per_page' ] )
								? intval( $attributes[ 'sermons_per_page' ] )
								: get_option( 'posts_per_page' )
		);
		$this->add_sort_order(
			order_by: isset( $attributes[ 'order_by' ] ) ? $attributes[ 'order_by' ] : 'date_preached',
			order_direction: isset( $attributes[ 'order_direction' ] ) ? $attributes[ 'order_direction' ] : 'DESC'
		);
		if ( isset( $attributes[ 'include' ] ) ) { $this->add_IDs( $attributes[ 'include' ] ); }
		$this->add_taxonomy_filters( $attributes );
		$this->add_month_year_filters(
			month: isset( $attributes[ 'month' ] ) ? intval( $attributes[ 'month' ] ) : 0,
			year: isset( $attributes[ 'year' ] ) ? intval( $attributes[ 'year' ] ) : 0
		);
		$this->add_after_before_filters(
			after: isset( $attributes[ 'after' ] ) ? $attributes[ 'after' ] : '',
			before: isset( $attributes[ 'before' ] ) ? $attributes[ 'before' ] : ''
		);
		$this->add_user_filters();
	}
	
}	
