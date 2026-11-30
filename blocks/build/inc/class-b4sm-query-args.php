<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


/**
 * Enables construction of a query arguments array that can be used to
 * create custom queries for which the query is fully sanitized and correct.
 * 
 *
 * @link       https://https://gitlab.com/AlwynBarry
 * @since      1.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Query_Args {

	/*
	 * A mapping between potential sermon manager user filter values which
	 * appear in the URL and the Sermon Manager taxonomy name that
	 * corresponds to each value.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @const	array(string => string)	URL_WPFC_TAXONOMY_MAP	URL get value to sermon manager taxonomy map
	 */
	public const URL_WPFC_TAXONOMY_MAP = array(
		'sermons'		=> 'wpfc_sermon',
		'series'		=> 'wpfc_sermon_series',
		'preacher'		=> 'wpfc_preacher',
		'topics'		=> 'wpfc_sermon_topics',
		'bible_book'	=> 'wpfc_bible_book',
		'service_type'	=> 'wpfc_service_type',
	);


	/*
	 * Valid values for the sort order direction.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @const   array(string)	ORDER_VALUES			Valid sermon order values
	 * @const	array(string)	ORDER_DIRECTION_VALUES	Valid order directions
	 */
	public const ORDER_VALUES = array( 'date_published', 'id', 'random', 'title' );
	public const ORDER_DIRECTION_VALUES = array( 'DESC', 'ASC' );


	/*
	 * The array variable into which the query arg is constructed
	 *
	 * @since   1.0.4
	 * @access  protected
	 */
	protected array $query_args;


	/*
	 * Construct the initial query args values, setting the post type to
	 * sermons which have status 'published', and setting the paging of
	 * the query output from the passed in parameters.  If no other query
	 * arguments are added, this will return all sermons paged appropriately.
	 * 
	 * @since	1.0.4
	 */
	public function __construct() {
		$this->query_args = array();
	}


	/**
	 * Return a copy of the query_args array for use in calling WP_Query
	 * Note - the state of the query_args will always produce a valid 
	 * custom sermons query.
	 *
	 * @since	1.0.4
	 * @access	public
	 * @return	array	A clone of the current query array.
	 */
	public function get_query_args(): array {
		/* array_slice() returns a copy of the array */
		return array_slice( $this->query_args, 0 );
	}


	/**
	 * Query Args modifier which adds IDs identified in the comma
	 * separated string of integer values to the query to limit the
	 * query to posts which have ids in that list.  Any invalid id values
	 * are discarded (i.e. non integers or integers less than 1).
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   bool	$id_string	A string of comma separated integer post IDs
	 */
	protected function add_IDs( int|string $IDs = '', string $args_key = 'post__in' ): void {
		$id_array = array();
		if ( is_string( $IDs ) ) {
			/* Sanitize the string values to an array of integers */
			$id_string_array = explode( ',', $IDs );
			foreach ( $id_string_array as $id_value ) {
				if ( intval( $id_value ) > 0 ) {
					$id_array[] = intval( $id_value );
				}
			}
		}
		else {
			/* We have an int value, so change it to a string */
			if ( $IDs > 0 ) {
				$id_array = strval( $IDs );
			}
		}
		/* Modify the query to include only those posts with the valid ids */
		if ( sizeof( $id_array ) > 0 ) {
			$this->query_args[ $args_key ] = $id_array;
		}
	}


	/**
	 * Query Args modifier which adds paging settings.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   bool	$no_paging			true if no paging to be used; default: false
	 * @param	int		$per_page			items to display per page; default: 0 will fetch posts_per_page
	 * @param	int		$paged				If -1, the function will find the page we are on.  If a current
	 * 										page is found, it will use that, or else it will set it to 1.
	 * 										Otherwise it will set the current page to the value given.
	 */
	protected function add_paging( bool $no_paging = false, int $per_page = 15, int $paged = -1 ): void {
		$this->query_args[ 'nopaging' ] = $no_paging;
		$this->query_args[ 'posts_per_page' ]  = ( $per_page > 0 ) ? $per_page : get_option( 'posts_per_page' );
		if ( $paged < 0 ) {
			/* Find the current page we are on. */
			$paged = ( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( get_query_var( 'page' ) ? get_query_var( 'page') : 1 ) );
		}
		/* Set the paged number to the value given, or the first page if no current page found */
		$this->query_args[ 'paged' ] = ( $paged >= 0 ) ? $paged : 1;
	}


	/*
	 * Sanitize helper function to sanitize an order_by value.  If the
	 * lowercase version of the parameter value in order_by is in the
	 * array order_by_values, then return that order_by, else return
	 * the default order_by value.
	 * 
	 * @since 1.0.5
	 * @access protected
	 * @param	string	$order_by		The string value to be sanitised.
	 * @param	string	$order_values	The legal values order_by can have.
	 * 									The first value in the array is taken
	 * 									to be the normal default value.
	 * @result	string					A value from within $order_values
	 * 									which is the lower case version of
	 * 									the $order_by value, or is the default
	 * 									order value if the value is illegal.
	 */
	protected static function sanitize_order_by( string $order_by, array $order_values = B4SM_Query_Args::ORDER_DIRECTION_VALUES ): string {
		$order_default = array_first( $order_values ) ?: 'date_published';
		$order_by = isset( $order_by ) ? trim( strtolower( $order_by ) ) : $order_default;
		$order_by = in_array( $order_by, $order_values ) ? $order_by : 'date_published';
		return $order_by;
	}

	/*
	 * Sanitize helper function to sanitize an order_direction value.
	 * If the uppercase version of the parameter value in order_by is in
	 * the array direction_values, then return that direction, else return
	 * the default direction.
	 * 
	 * @since 1.0.5
	 * @access protected
	 * @param	string	$direction			The string value to be sanitised.
	 * @param	string	$direction_values	The legal values order_by can have.
	 * 										The first value in the array is taken
	 * 										to be the normal default value.
	 * @result	string						A value from within $direction_values
	 * 										which is the lower case version of
	 * 										the $direction value, or is the default
	 * 										order value if the value is illegal.
	 */
	 protected static function sanitize_order_direction( string $direction, array $direction_values = B4SM_Query_Args::ORDER_DIRECTION_VALUES ): string {
		$direction_default = array_first( $direction_values ) ?: 'DESC';
		$direction = isset( $direction ) ? trim( strtoupper( $direction ) ) : $direction_default;
		$direction = in_array( $direction, $direction_values ) ? $direction : 'DESC';
		return $direction;
	}


	/**
	 * Query Args modifier which uses the sort order parameters provided to
	 * change the Query Args to reflect these filter values.
	 * Sets the order data in the query array to the order requested.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   string	$order_by						A string whose value should be one of the
	 * 													values in string array $order_values.  If
	 * 													the value passed in is not one of these,
	 * 													the default value 'date_published' is used.
	 * @param	string	$order_direction				'ASC' or 'DESC'. If an illegal value is
	 * 													given the default order 'DESC' is used.
	 * @param	array(string) $order_values				The legal values of attribute keys for ordering.
	 * @param	array(string) $order_direction_values	The legal values of attribute keys for the
	 * 													direction of the sort order ('ASC' and 'DESC')
	 */
	protected function add_sort_order( string $order_by = 'id',
									   string $order_direction = 'DESC',
									   array $order_values = B4SM_Query_Args::ORDER_VALUES,
									   array $order_direction_values = B4SM_Query_Args::ORDER_DIRECTION_VALUES ): void {
		/* Sanitize the order attributes */
		$order_by = B4SM_Query_Args::sanitize_order_by( $order_by, $order_values );
		$order_direction = B4SM_Query_Args::sanitize_order_direction( $order_direction, $order_direction_values );
		/* Set the order in the query arguments */
		/* If 'date_published' used, change to 'date'.  We have both
		 * 'date_preached' and 'date_published' as possibilities but
		 * 'date_published' is the normal 'date' query.              */
		$this->query_args[ 'orderby' ] = ( $order_by === 'date_published' ) ? 'date' : $order_by;
		$this->query_args[ 'order' ] = $order_direction;
	}


	/**
	 * Query Args modifier which looks at the taxonomy filters requested in
	 * the array passed in and adds a new taxonomy filter for each one set.
	 * 
	 * This does nothing at the moment.  Just provided so that it is called
	 * in add_filters_from_attributes() and so can be overloaded by subclasses
	 * to add taxonomy filters relevant to the subclass without having to
	 * rewrite the add_filters_from_attributes() function.
	 * 
	 * @since   1.0.4
	 * @access  public
	 * @param	array	$taxonomy_filters	An array of keys which are valid
	 * 										taxonomy names which you want to
	 * 										filter against
	 */
	protected function add_taxonomy_filters( array $taxonomy_filters ): void {
		/* Does nothing at the moment - just provided so that subclasses can add this */
	}


	/**
	 * Query Args modifier which looks at the year and month provided and
	 * and changes the Query Args to reflect these values.  If the year or
	 * month values passed are 0, then no filter is set for these.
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
		if ( $month > 0 ) {
			/* Add the month filter */
			$this->query_args[ 'monthnum' ] = $month;
		}
		if ( $year > 0 ) {
			/* Add the year filter */
			$this->query_args[ 'year' ] = $year;
		}

	}


	/*
	 * A helper function to check for a valid date and to set the time
	 * to the start or end of the day dependant on the boolean value
	 * 
	 * @since	1.0.5
	 * @param	string	$date	A Y-m-d format string giving a date
	 * @param	bool	$start	True if the start of the day, false otherwise
	 * @result	string			A valid Y-m-d date value, or null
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
				$result = $date_check->format( 'Y-m-d' );
			}
		}
		return $result;
	}


	/**
	 * Query Args modifier which looks at the before and after parameters,
	 * which are strings giving a date in Y-m-d format, and changes the
	 * Query Args to add in filters to fetch only items from the $after
	 * date and up until the $before date. If a date is not set then only
	 * the dates set are used (i.e. $after === '' means from the first
	 * sermon and $before === '' means until the current date).
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   string	$after	The date from which items should be included,
	 * 							given in Y-m-d time format.  Invalid date strings
	 * 							are ignored.
	 * @param	string	$before	The date before which items should be included,
	 * 							given in Y-m-d time format.  Invalid date strings
	 * 							are ignored.
	 */
	protected function add_after_before_filters( string $after = '', string $before = '' ): void {
		$date_after = $this->sanitize_date( $after );
		$date_before = $this->sanitize_date( $before );

		/* if we will be adding a date query, add the base array to
		 * the query if the date query array doesn't already exist. */
		if ( ( isset( $date_after ) || isset( $date_before ) ) && ( ! isset( $this->query_args[ 'date_query' ] ) ) ) {
			$this->query_args[ 'date_query' ] = array();
		}

		/* Add the after and before dates to the meta query, if set */
		if ( isset( $date_after ) ) { $this->query_args[ 'date_query' ][ 'after' ] = $date_after; }		
		if ( isset( $date_before ) ) { $this->query_args[ 'date_query' ][ 'before' ] = $date_before; }
		/* If both before and after dates are set, the test should be inclusive of these dates */
		if ( isset( $date_before) && isset( $date_after ) ) { $this->query_args[ 'date_query' ][ 'inclusive' ] = true; }
	}


	/**
	 * Query Args modifier which adds all the above sermon filters using
	 * the array of attributes provided from a Gutenberg block.  The
	 * attribute array is scanned for attributes with keys:
	 *    per_page, order_by, order_direction, 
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
							( isset( $attributes[ 'per_page' ] )
								? ( intval( $attributes[ 'per_page' ] ) === 0 )
								: false ),
			per_page: isset( $attributes[ 'per_page' ] )
									? intval( $attributes[ 'per_page' ] )
									: get_option( 'posts_per_page' )
		);
		$this->add_sort_order(
			order_by: isset( $attributes[ 'order_by' ] ) ? $attributes[ 'order_by' ] : 'date_published',
			order_direction: isset( $attributes[ 'order_direction' ] ) ? $attributes[ 'order_direction' ] : 'DESC'
		);
		if ( isset( $attributes[ 'include' ] ) ) { $this->add_IDs( $attributes[ 'include' ], 'post__in' ); }
		$this->add_taxonomy_filters( $attributes );
		$this->add_month_year_filters(
			month: isset( $attributes[ 'month' ] ) ? intval( $attributes[ 'month' ] ) : 0,
			year: isset( $attributes[ 'year' ] ) ? intval( $attributes[ 'year' ] ) : 0
		);
		$this->add_after_before_filters(
			after: isset( $attributes[ 'after' ] ) ? $attributes[ 'after' ] : '',
			before: isset( $attributes[ 'before' ] ) ? $attributes[ 'before' ] : ''
		);
	}
	

	/**
	 * Query Args modifier which looks at the GET values in the URL which have been
	 * set by the Sermon Manager Sermon Filter, and changes the Query Args to
	 * reflect the currently set sermon filter.
	 *
	 * @since    1.0.4
	 * @access   public
	 * @param	 $retain_filters The normal behaviour is to override any existing
	 * 							 taxonomy filters.  If set to true, existing
	 * 							 filters will be retained.
	 */
	public function add_user_filters( bool $retain_filters = false ): void {

		$category = null;
		/* Only one of the possible filters will be set. Iterate to find which one */
		foreach ( B4SM_Query_Args::URL_WPFC_TAXONOMY_MAP as $key => $value) {
			if (! empty( $_GET[ $value ] ) ) {
				$category = $value;
				$category_term = sanitize_text_field( wp_unslash( $_GET[ $value ] ) );
				break;
			}
		}
		/* If a filter has been set, add its taxonomy to the query args */
		if ( isset( $category ) ) {
			/* If there is currently no taxonomy query, or we want to replace
			 * the current taxonomy queries with the new filter, add the array
			 * for the taxonomy filters.                                       */
			if ( ( ! isset( $this->query_args[ 'tax_query' ] ) ) || ( $retain_filters === false ) ) {
				$this->query_args[ 'tax_query' ] = array();
			}
			/* If we are not replacing the taxonomy queries, we want the relationship
			 * between the taxonomy queries to be an AND relationship.                */
			if ( $retain_filters === true ) {
				$this->query_args[ 'meta_query' ][ 'relation' ] = 'AND';
			}
			/* Now add the new filter to the taxonomy queries */
			array_push( $this->query_args[ 'tax_query' ],  
				array( 
					'taxonomy' => $category,
					'field'    => 'slug',
					'terms'    => $category_term,
				)
			);
		}
	}
	
	
}	
