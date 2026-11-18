<?php

namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


/**
 * Enables construction of a query arguments array that can be used to create
 * custom sermon queries for which the query is fully sanitized and correct.
 * 
 *
 * @link       https://https://github.com/AlwynBarry
 * @since      1.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class Sermon_Query_Args {

	/*
	 * Valid values for the sermon order and the order direction.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @const   array(string)	SERMON_ORDER_VALUES		Valid sermon order values
	 * @const	array(string)	ORDER_DIRECTION_VALUES	Valid order directions
	 */
	public const SERMON_ORDER_VALUES = array( 'date_preached', 'date_published', 'id', 'random', 'title' );
	public const ORDER_DIRECTION_VALUES = array( 'ASC', 'DESC' );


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
	 * The array variable into which the sermon query arg is constructed
	 *
	 * @since   1.0.4
	 * @access  private
	 */
	private array $query_args;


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
	 * Return a copy of the query_args array for use in calling WP_Query
	 * Note - the state of the query_args will always produce a valid 
	 * custom sermons query.
	 *
	 * @since	1.0.4
	 * @access	public
	 * @return	array	A clone of the current query array.
	 */
	public function get_query_args() {
		/* array_slice() returns a copy of the array */
		return array_slice( $this->query_args, 0 );
	}


	/**
	 * Query Args modifier which adds paging settings.
	 *
	 * @since   1.0.4
	 * @access  public
	 * @param   bool	$no_paging			true if no paging to be used; default: false
	 * @param	int		$sermons_per_page	sermons to display per page; default: 0 will fetch posts_per_page
	 * @param	int		$paged				If -1, the function will find the page we are on.  If a current
	 * 										page is found, it will use that, or else it will set it to 1.
	 * 										Otherwise it will set the current page to the value given.
	 */
	public function add_paging( bool $no_paging = false, int $sermons_per_page = 15, int $paged = -1 ) {
		$this->query_args[ 'nopaging' ] = $no_paging;
		$this->query_args[ 'posts_per_page' ]  = ( $sermons_per_page > 0 ) ? $sermons_per_page : get_option( 'posts_per_page' );
		if ( $paged < 0 ) {
			/* Find the current page we are on. */
			$paged = ( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( get_query_var( 'page' ) ? get_query_var( 'page') : 1 ) );
		}
		/* Set the paged number to the value given, or the first page if no current page found */
		$this->query_args[ 'paged' ] = ( $paged >= 0 ) ? $paged : 1;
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
	public function add_sort_order( string $order_by = 'date_preached', string $order_direction = 'DESC' ) {

		/* Sanitize the order attributes */
		$order_by = isset( $order_by ) ? trim( strtolower( $order_by ) ) : 'date_preached';
		$order_by = in_array( $order_by, Sermon_Query_Args::SERMON_ORDER_VALUES ) ? $order_by : 'date_preached';
		$order_direction = isset( $order_direction ) ? trim( strtoupper( $order_direction ) ) : 'DESC';
		$order_direction = in_array( $order_direction, Sermon_Query_Args::ORDER_DIRECTION_VALUES ) ? $order_direction : 'DESC';

		if ( $order_by === 'date_preached' ) {
			/* Add the meta query array to the query arguments if not already there */
			if ( ! isset( $this->query_args[ 'meta_query' ] ) ) {
				$this->query_args[ 'meta_query' ] = array();
				/* Since we may have other meta queries, ensure there is an 'AND' of them all */
				$this->query_args[ 'meta_query' ][ 'relation' ] = 'AND';
			}
			$this->query_args[ 'meta_query' ][ 'order_by_sermon_date' ] = array( 'key' => 'sermon_date', 'compare' => 'EXISTS' );
			$this->query_args[ 'orderby' ] = array( 'order_by_sermon_date' => $order_direction );
		} else {
			$this->query_args[ 'orderby' ] = ( $order_by === 'date_published' ) ? 'date' : $order_by;
			$this->query_args[ 'order_direction' ] = $order_direction;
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
	 * @param	array	$taxonomyFilters	An array of keys which are valid FILTER_WPFC_TAXONOMY_MAP
	 * 										keys to int values which are valid taxonomy IDs of the
	 *										taxonomy value wanted for that taxonomy.
	 * 										We only look for valid FILTER_WPFC_TAXONOMY_MAP keys in
	 * 										the array, and so the array may carry other information
	 * 										(such as block attributes) which are ignored here.
	 */
	public function add_taxonomy_filters( array $taxonomyFilters ) {
		
		/* Iterate through the possible taxonomy filters and set a new
		 * taxonomy filter for each one found.                         */
		foreach ( Sermon_Query_Args::FILTER_WPFC_TAXONOMY_MAP as $filter_name => $taxonomy_name ) {
			if ( isset( $taxonomyFilters[ $filter_name ] ) && ( $taxonomyFilters[ $filter_name ] !== '' ) ) {
				/* Ensure there is a tax query array if none is set so far */
				if ( ! isset( $this->query_args[ 'tax_query' ] ) ) {
					$this->query_args[ 'tax_query' ] = array();
				}
				array_push( $this->query_args[ 'tax_query' ], 
					array( 
						'taxonomy' => $taxonomy_name,
						'field'    => 'id',
						'terms'    => $taxonomyFilters[ $filter_name ],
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
	public function add_month_year_filters( int $month = 0, int $year = 0 ) {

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
	public function add_after_before_filters( string $after = '', string $before = '' ) {

		$date_after = null;
		if ( isset( $after ) && ( $after !== '' ) ) {
			/* Check that the date passed as a string is in the correct format and a valid date */
			$date_check = \DateTime::createFromFormat("Y-m-d", $after );
			if ( ( $date_check !== false ) && ( $date_check::getLastErrors() === false ) ) {
				/* Set the time to start of day and convert the date to Unix Timestamp format */
				$date_check->setTime( 0, 0, 0 );
				$date_after = strval( $date_check->getTimestamp() );
			}
		}
		$date_before = null;
		if ( isset( $before ) && ( $before !== '' ) ) {
			/* Check that the date passed as a string is in the correct format and a valid date */
			$date_check = \DateTime::createFromFormat("Y-m-d", $before );
			if ( ( $date_check !== false ) && ( $date_check::getLastErrors() === false ) ) {
				/* Set the time to end of day and convert the date to Unix Timestamp format */
				$date_check->setTime( 23, 59, 59 );
				$date_before = strval( $date_check->getTimestamp() );
			}
		}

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
	public function add_filters_from_attributes( array $attributes ) {
		$this->add_paging(
			no_paging: isset( $attributes[ 'sermons_per_page' ] )
							? ( intval( $attributes[ 'sermons_per_page' ] ) === 0 )
							: false,
			sermons_per_page: isset( $attributes[ 'sermons_per_page' ] )
									? intval( $attributes[ 'sermons_per_page' ] )
									: get_option( 'posts_per_page' )
		);
		$this->add_sort_order(
			order_by: isset( $attributes[ 'order_by' ] ) ? $attributes[ 'order_by' ] : 'date_preached',
			order_direction: isset( $attributes[ 'order_direction' ] ) ? $attributes[ 'order_direction' ] : 'DESC'
		);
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
	public function add_user_filters( bool $retain_filters = false ) {

		$category = null;
		/* Only one of the possible filters will be set. Iterate to find which one */
		foreach ( Sermon_Query_Args::URL_WPFC_TAXONOMY_MAP as $key => $value) {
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
