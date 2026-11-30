<?php
declare( strict_types = 1 );


namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


/**
 * A utility class to provide functions that are useful for many blocks
 *
 * @link       https://gitlab.com/AlwynBarry
 * @since      0.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */
class B4SM_Utilities {

	/**
	 * Constant giving accepted string values that correspond to 'true'.
	 *
	 * @since    0.0.5
	 * @access   public
	 * @const    array 	Consts to identify string values that represent true
	 */
	final public const TRUE_VALUES = array( 'true', 'yes', '1', 'on' );


	/**
	 * Constant values to help make param values clearer.
	 * Use with display_prefix_suffix()
	 *
	 * @since    0.0.4
	 * @access   public
	 * @const    bool 	Consts to identify whether PREFIX or SUFFIX, META or NORMAL
	 */
	final public const PREFIX = true;
	final public const SUFFIX = false;
	final public const META = true;
	final public const NOT_META =false;


	/**
	 * Constant values to help make param values clearer.  Use with any function
	 * which has a $hide_empty parameter.
	 *
	 * @since    0.0.4
	 * @access   public
	 * @const    bool 	Consts to identify whether to display the surrounding div
	 * 					if there is no field data to display within it.
	 */
	final public const SHOW_IF_EMPTY = true;
	final public const HIDE_IF_EMPTY = false;


	/**
	 * Allowed HTML for video output to be passed through wp_kses().
	 *
	 * Extends wp_kses_allowed_html( 'post' ) with the markup the sermon-manager
	 * plugin view would strip:
	 *   - attributes for the Plyr player branches
	 *   - the onchange handler on the sorting-widget select
	 *   - the Facebook embed div attributes
	 *
	 * From: sm-template-functions.php function sm_template_allowed_html()
	 * Since: sermon-manager / mattytap sermons 3.1
	 * NB - Needs to be kept in sync with the code in mattytap sermons
	 *
	 * @since	0.0.4
	 * @param	string	any string value
	 * @return	string	the supplied string sanitized to a-zA-Z and then transformed to lowercase
	 */
	public static function views_allowed_html(): string {
		$allowed = wp_kses_allowed_html( 'post' );

		if ( ! isset( $allowed['select'] ) || ! is_array( $allowed['select'] ) ) {
			$allowed['select'] = array();
		}
		$allowed['select']['onchange']     = true;
		$allowed['select']['name']         = true;
		$allowed['select']['id']           = true;
		$allowed['select']['title']        = true;
		$allowed['select']['autocomplete'] = true;
		$allowed['select']['disabled']     = true;

		$allowed['option'] = array(
			'value'    => true,
			'selected' => true,
			'disabled' => true,
			'label'    => true,
		);

		$allowed['form'] = array(
			'action' => true,
			'method' => true,
			'id'     => true,
			'class'  => true,
		);

		$allowed['input'] = array(
			'type'  => true,
			'name'  => true,
			'value' => true,
			'id'    => true,
			'class' => true,
		);

		$allowed['noscript'] = array();

		if ( ! isset( $allowed['div'] ) || ! is_array( $allowed['div'] ) ) {
			$allowed['div'] = array();
		}
		$allowed['div']['data-plyr-provider']   = true;
		$allowed['div']['data-plyr-embed-id']   = true;
		$allowed['div']['data-plyr_seek']       = true;
		$allowed['div']['data-href']            = true;
		$allowed['div']['data-width']           = true;
		$allowed['div']['data-allowfullscreen'] = true;

		if ( ! isset( $allowed['audio'] ) || ! is_array( $allowed['audio'] ) ) {
			$allowed['audio'] = array();
		}
		$allowed['audio']['controls']       = true;
		$allowed['audio']['preload']        = true;
		$allowed['audio']['data-plyr_seek'] = true;

		if ( ! isset( $allowed['video'] ) || ! is_array( $allowed['video'] ) ) {
			$allowed['video'] = array();
		}
		$allowed['video']['controls']       = true;
		$allowed['video']['preload']        = true;
		$allowed['video']['poster']         = true;
		$allowed['video']['data-plyr_seek'] = true;

		if ( ! isset( $allowed['source'] ) || ! is_array( $allowed['source'] ) ) {
			$allowed['source'] = array();
		}
		$allowed['source']['src']    = true;
		$allowed['source']['type']   = true;
		$allowed['source']['media']  = true;
		$allowed['source']['srcset'] = true;

		// The legacy sermon_video meta stores pasted embed codes, so sermon
		// templates must let provider iframes (YouTube, Vimeo, etc.) through.
		$allowed['iframe'] = array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'title'           => true,
			'frameborder'     => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'loading'         => true,
			'referrerpolicy'  => true,
			'class'           => true,
			'id'              => true,
		);

		return $allowed;
	}


	/**
	 * Check a value is equivalent to a value within the TRUE_VALUES array
	 * Whatever value is passed in is converted to a sting value, whitespace
	 * is trimmed and then the value obtained is tested against the possible
	 * string true values.
	 * 
	 * @since 1.0.5
	 * @param	mixed	$value	The value to be tested
	 * @return	bool			True if the value is in the array of true values
	 */
	public static function is_true( $value ): bool {
		return in_array( trim( strtolower( strval( $value ) ) ), SELF::TRUE_VALUES );
	}


	/**
	 * Check an attribute array containing keys to string values, and for each
	 * of the key values supplied, add a key => bool map in the result array
	 * with a bool value of true if the original string value was one of the
	 * strings representing a true value, or set the result value to false
	 * otherwise.  If the attribute is not set or null or an illegal value,
	 * the result value will always be false.
	 * 
	 * @since	0.0.5
	 * @param	array	$the_attributes	An array of string keys to string values which
	 * 									should contain the keys supplied in $the_keys.
	 * @param	array	$the_keys		An array of string key values to be checked for
	 * 									in the array $the_attributes.
	 * @return	array 					For each key supplied the result array will contain
	 * 									a key mapping to a boolean true or false value.
	 */
	public static function sanitize_boolean_attributes( array $the_attributes, array $the_keys ): array {
		$result = array();
		foreach ( $the_keys as $key ) {
			$result[ $key ] = isset( $the_attributes[ $key ] ) ? SELF::is_true( $the_attributes[ $key ] ) : false;
		}
		return $result;
	}


    /**
     * Check an attribute array containing keys to string values, and for each
     * of the key values supplied, add a key => string map in the result array
     * with a valid string value if the original string value has been set, and
     * (optionally) if the string matches the supplied regular expression.
     * 
     * @since	0.0.5
     * @param	array	$the_attributes	An array of string keys to string values which
     * 									should contain the keys supplied in $the_keys.
     * @param	array	$the_keys		An array of string key values to be checked for
     * 									in the array $the_attributes.
     * @param   string  $regexp         Optional regular expression check for valid string
     * @return	array 					For each key supplied the result array will contain
     * 									a key mapping to a boolean true or false value.
     */
    public static function sanitize_string_attributes( array $the_attributes, array $the_keys, string $regexp = '' ): array {
        $result = array();
        foreach ( $the_keys as $key ) {
            $result[ $key ] = '';
            if ( isset( $the_attributes[ $key ] ) ) {
                if ( ( $regexp === '' ) || ( ( $regexp !== '' ) && preg_match( $regexp, $the_attributes[ $key ] ) ) ) {
                    $result[ $key ] = $the_attributes[ $key ];
                }
            }
        }
        return $result;
    }


    /**
	 * Check an attribute array containing string keys to string values. 
	 * The key values must be values which can become valid css class
	 * identifiers, and this function will replace underscores with hyphens
	 * to create valid css classes for each valid key.  For any valid key
	 * it will check for a valid hex RGB value (with leading #) or 'transparent'
	 * and will add the valid css compatible key => hex colour value map to the
	 * result array. if the original value is valid.  
	 * 
	 * @since	0.0.5
	 * @param	array	$the_attributes	An array of string keys to string values which
	 * 									should contain the keys supplied in $the_keys.
	 * @param	array	$the_keys		An array of string key values to be checked for
	 * 									in the array $the_attributes. The key value
	 * 									should consist of alphanumeric and underscores only.
	 * 									Invalid key values will be ignored.
	 * @return	array 					For each key supplied the result array will contain
	 * 									a key mapping to a boolean true or false value.
	 */
	public static function sanitize_colour_attributes( array $the_attributes, array $the_keys ): array {
		$result = array();
		foreach ( $the_keys as $key ) {
			if ( preg_match( '/([a-zA-Z][a-zA-Z0-9_]*)/', $key ) &&
				 isset( $the_attributes[ $key ] ) && 
					 ( ( $the_attributes[ $key ] === 'transparent' ) || preg_match( '/#?[0-9a-fA-F]{6}/', $the_attributes[ $key ] ) ) ) {
				/* Transform underscores to dashes in the result keys to make them valid css selectors */
				$result[ str_replace( '_', '-', $key ) ] = $the_attributes[ $key ];
			}
		}
		return $result;
	}


    /**
	 * Check an attribute array containing string keys to string values. For
	 * each of the keys supplied in the keys array, add a key => string
	 * map in the result array with the original valid hex colour value (or
	 * the value 'transparent') if the original value is valid.  Don't include
	 * a value in the results array where the attribute value is not a valid
	 * hex colour value or the string 'transparent'.
	 * 
	 * @since	0.0.5
	 * @param	array	$the_attributes	An array of string keys to string values which
	 * 									should contain the keys supplied in $the_keys.
	 * @param	array	$the_keys		An array of string key values to be checked for
	 * 									in the array $the_attributes. The key value
	 * 									should consist of alphanumeric and underscores only.
	 * 									Invalid key values will be ignored.
	 * @param	int		$min			The minimum valid int value allowed (default: 0)
	 * @param	int		$max			The maximum valid int value allowed (default: PHP_INT_MAX)
	 * @return	array 					For each key supplied the result array will contain
	 * 									a key mapping to a boolean true or false value.
	 */
	public static function sanitize_int_attributes( array $the_attributes, array $the_keys, int $min = 0, int $max = PHP_INT_MAX ): array {
		$result = array();
		foreach ( $the_keys as $key ) {
			if ( isset( $the_attributes[ $key ] ) && is_int( $the_attributes[ $key ] ) &&
					 ( intval( $the_attributes[ $key ] ) >= min ) && ( intval( $the_attributes[ $key ] ) <= max ) ) {
				$result[ $key ] = intval( $the_attributes[ $key ] );
			}
		}
		return $result;
	}


	/**
	 * A utility function which will display a container set by the param $container
	 * in which is the text for the prefix or suffix of a field, if there is prefix
	 * or suffix text supplied. If there is an empty string in param $text, nothing
	 * is displayed.
	 * 
	 * The param $prefix should be set to B4SM_Utilities::PREFIX (the default) if it
	 * is a prefix, and must be set to B4SM_Utilities::SUFFIX if it is a suffix. 
	 * The param $metadata should be set to B4SM_Utilities::META if this is meta data
	 * (the default) and must be set to B4SM_Utilities::NOT_META if it is a 'normal'
	 * sermon field.
	 * 
	 * @since	0.0.4
	 * @param	string	$text		The string value of the prefix or suffix text
	 * @param	bool	$prefix		Use B4SM_Utilities::PREFIX to indicate a prefix (default),
	 * 								or B4SM_Utilities::SUFFIX for a suffix
	 * @param	bool	$metadata	Use B4SM_Utilities::META to indicate it is a meta data field
	 * 								(the default), or B4SM_Utilities::NOT_META for a normal sermon field
	 * @param	string	$container	A string representing the html container ("div" or "span")
	 * Output						Outputs a div or span containing the prefix or suffix
	 * 								with the correct sermon manager css classes added.
	 */
	private static function display_prefix_suffix( string $text = '', bool $prefix = self::PREFIX, bool $metadata = self::META, string $container = 'span' ): void {
		if ( ( isset( $text ) && ( strlen( trim( $text ) ) > 0 ) ) &&
			( ( 'span' === $container ) || ( 'div' === $container ) ) ) {
			$classes = ( $prefix ? 'b4sm-prefix' : 'b4sm-suffix' );
			$classes .= ( $metadata ? ' b4sm-sermon-meta-' . ( $prefix ? 'prefix' : 'suffix' ) : '' );
			$result = '<' . $container . ' class="' . $classes . '">' . PHP_EOL
						. '    ' . $text . PHP_EOL
						. '</' . $container . '>' . PHP_EOL;
			echo wp_kses_post( $result );
		}
	}


	/**
	 * Call through to plugin code to fetch the sermon image (or series image
	 * if the sermon does not have an image) and output this image in a div
	 * with the class b4sm-sermon-image, and image class b4sm-sermon-image-img.
	 * 
	 * If there is no image available, then if the $show_empty parameter is set
	 * we will still output the div, but with no image within it so that the
	 * css styles can size the image div and set a background instead.
	 * 
	 * @since	0.0.4
	 * @param	bool	$show_empty	If set to false then don't show an empty image div
	 * 								Defaults to true.
	 * @return	string	the supplied string sanitized to a-zA-Z and then transformed to lowercase
	 */
	public static function display_sermon_image( bool $show_empty = self::SHOW_IF_EMPTY ): void {
		$image_available = get_sermon_image_url();
		if ( $show_empty || ( ( ! $show_empty ) && $image_available ) ) {
		?>
			<div class="b4sm-sermon-image">
				<a href="<?php echo esc_url( get_permalink() ); ?>" 
					title="<?php echo esc_attr__( 'Permalink to', 'blocks-for-sermon-manager' ) . ' ' . esc_attr( get_the_title() ); ?>" 
					rel="bookmark">
					<?php if ( $image_available ) { ?>
						<img class="b4sm-sermon-image-img" 
							alt="<?php echo esc_attr( get_the_title() ); ?>" 
							src="<?php echo esc_url( get_sermon_image_url() ); ?>" />
					<?php } ?>
				</a>
			</div>
		<?php
		}
	}


	/**
	 * Display a sermon title.  Every sermon has to have a title and so this will
	 * always result in the title being displayed.  The sermon is wrapped in two
	 * divs - one is class b4sm-sermon-header, and inside is b4sm-sermon-header-main.
	 * This allows many options to style the sermon title within containers.
	 * The title itself can have prefix or suffix text supplied (default none).
	 * The sermon title is in a h3 class b4sm-sermon-title, and it is hyperlinked
	 * to the sermon page for that sermon.
	 * 
	 * @since	0.0.4
	 * @param	$prefix	The prefix text that will go in a div prior to the title (default: '')
	 * @param	$suffix	The suffix text that will go in a div after the title (default: '')
	 * Output			Outputs two surrounding divs (to enable styling), a div containing
	 * 					the prefix (if one is supplied), then an h3 with the title hyperlinked
	 * 					to the single sermon page, and finally a div with the suffix (if supplied)
	 */
	public static function display_sermon_title( string $prefix = "", string $suffix = "" ): void {
		self::display_prefix_suffix( $prefix, self::PREFIX, self::NOT_META, 'div' );
		?>
		<h3 class="b4sm-sermon-title">
			<a href="<?php echo esc_url( get_permalink() ); ?>" 
				title="<?php echo esc_attr__( 'Permalink to', 'blocks-for-sermon-manager' ) . ' ' . esc_attr( get_the_title() ); ?>" 
				rel="bookmark">
				<?php echo esc_attr( get_the_title() ); ?></a>
		</h3>
		<?php
		self::display_prefix_suffix( $suffix, self::SUFFIX, self::NOT_META, 'div' );
	}


	/**
	 * Display a sermon passage, optionally preceded by prefix text and/or followed
	 * by suffix text.  The passage (and prefix/suffix) are contained in a div class
	 * b4sm-sermon-meta-item and b4sm-sermon-meta-passage.
	 * 
	 * If no sermon passage exists the passage div with prefix/suffix will still be
	 * output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the passage (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the passage (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there is no passage
	 * 						set.  The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is supplied),
	 * 						a span containing the passage text, and finally a span with the suffix (if supplied)
	 */
	public static function display_sermon_passage( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && get_post_meta( get_the_ID(), 'bible_passage', true ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-meta-passage">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php echo esc_html( wpfc_sermon_meta( 'bible_passage', '', '' ) ); ?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display a sermon description div, optionally preceded by prefix text and/or followed
	 * by suffix text.  The description (and prefix/suffix) are contained in a div class
	 * b4sm-sermon-description with the text of the description nested in a div class
	 * b4sm-sermon-description-text.
	 * 
	 * If no sermon description exists the description div with prefix/suffix will NOT be
	 * output unless the $show_empty parameter is set to true.

	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a div prior to the description (default: '')
	 * @param	$suffix		The suffix text that will go in a div after the description (default: '')
	 * @param	$show_empty	Nothing will be output if there is no description. Set this parameter to
	 * 						B4SM_Utilities::SHOW_IF_EMPTY to render the div and prefix/suffix when
	 * 						there is no description.
	 * Output				Outputs a surrounding div, a div containing the prefix (if one is supplied),
	 * 						a div containing the description text, and a div with the suffix (if supplied)
	 */
	public static function display_sermon_description( string $prefix = "", string $suffix = "", bool $show_empty = self::HIDE_IF_EMPTY ): void {
		$description = trim( wpfc_sermon_description( '', '', true ) );
		if ( $show_empty || ( ( ! $show_empty ) && ( strlen( $description ) > 0 ) ) ) {
		?>
			<div class="b4sm-sermon-description">
				<?php self::display_prefix_suffix( $prefix, self::PREFIX, self::NOT_META, 'div' ); ?>
				<div class="b4sm-sermon-description-text">
					<?php echo wp_kses_post( $description ); ?>
				</div>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX, self::NOT_META, 'div' ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display all sermon media.  All the media is contained in a div class b4sm-sermon-media
	 * and within this are [where appropriate] divs for video (class b4sm-sermon-video) and
	 * for audio (class b4sm-sermon-audio).  Where there is no media the outer div is still
	 * provided but the inner divs will not be output.
	 * 
	 * @since	0.0.4
	 * Output				Outputs a surrounding div and nested divs for video or audio if
	 * 						either is available.
	 */
	public static function display_media(): void {
	?>
		<div class="b4sm-sermon-media">
			<?php if ( get_wpfc_sermon_meta( 'sermon_video_link' ) ) { ?>
			<div class="b4sm-sermon-video">
				<?php
				$video_render = wpfc_render_video( get_wpfc_sermon_meta( 'sermon_video_link' ) ); 
				// sm_template_allowed_html() is only available in Mattytap Sermons, and so we use it
				// if we can, or revert to a local version of the allowed html filter.
				echo ( function_exists( 'sm_template_allowed_html' ) )
					? wp_kses( $video_render, sm_template_allowed_html() ) 
					: wp_kses( $video_render, ambdev\b4sm\b4sm_views_allowed_html() );
				echo PHP_EOL;
				?>
			</div>
			<?php } ?>
			<?php if ( get_wpfc_sermon_meta( 'sermon_video' ) ) { ?>
			<div class="b4sm-sermon-video">
				<?php echo do_shortcode( get_wpfc_sermon_meta( 'sermon_video' ) ); ?>
			</div>
			<?php } ?>
			<?php
			$sermon_audio_id  = get_wpfc_sermon_meta( 'sermon_audio_id' );
			$sermon_audio_wp  = $sermon_audio_id ? wp_get_attachment_url( (int) $sermon_audio_id ) : false;
			$sermon_audio_url = ( $sermon_audio_id && $sermon_audio_wp ) ? $sermon_audio_wp : get_wpfc_sermon_meta( 'sermon_audio' );
			if ( $sermon_audio_url ) {
			?>
				<div class="b4sm-sermon-audio">
					<?php 
					$audio_render = wpfc_render_audio( $sermon_audio_url );
					/* sm_template_allowed_html() is only available in Mattytap Sermons, and so we use it
					 * if we can, or revert to a local version of the allowed html filter */
					echo ( function_exists( 'sm_template_allowed_html' ) )
						? wp_kses( $audio_render, sm_template_allowed_html() )
						: wp_kses( $audio_render, ambdev\b4sm\b4sm_views_allowed_html() );
					?>
				</div>
			<?php } ?>
		</div>
	<?php
	}


	/**
	 * Display all sermon files, such as a bulletin or sermon notes. All the files are
	 * contained in a div with classes b4sm-sermon-meta-item and b4sm-sermon-files. Where
	 * files are available they are placed inside a div class b4sm-sermon-attachments.
	 * These classes are compatible with those output by the sermon-manager plugin.
	 * The files are preceded by prefix text and/or followed by suffix text if
	 * supplied.
	 * 
	 * If no sermon files exist NOTHING will be output unless the $show_empty parameter
	 * is set to true.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a div prior to the files (default: '')
	 * @param	$suffix		The suffix text that will go in a div after the files (default: '')
	 * @param	$show_empty	Nothing will be output if there are no files. Set this parameter to
	 * 						true to still render the div and prefix/suffix when there are no files
	 */
	public static function display_sermon_files( string $prefix = "", string $suffix = "", bool $show_empty = self::HIDE_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && ( get_wpfc_sermon_meta( 'sermon_notes' ) || get_wpfc_sermon_meta( 'sermon_bulletin' ) ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-files">
				<?php self::display_prefix_suffix( $suffix, self::PREFIX, self::META, 'div' ); ?>
				<div class="b4sm-sermon-attachments">
					<?php echo wp_kses_post( wpfc_sermon_attachments() ); ?>
				</div>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX, self::META, 'div' ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display the sermon preachers, optionally preceded by prefix text and/or followed
	 * by suffix text.  The preacher names (and prefix/suffix) are contained in a div class
	 * b4sm-sermon-meta-item and b4sm-sermon-meta-preacher. The prefix and suffix are
	 * output in spans.  The preachers are in an outer span class b4sm-sermon-meta-text
	 * and each preacher is in their own span class b4sm-sermon-meta-preacher.  CSS
	 * styles should be used to provide separator output between each preacher.
	 * 
	 * If no record of the sermon preacher(s) exists the preachers div with prefix/suffix
	 * will still be output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the preachers (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the preachers (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there are no preachers
	 * 						set.  The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is
	 * 						supplied), a span containing the preachers, each in their own span,
	 * 						and finally a span with the suffix (if supplied)
	 */
	public static function display_sermon_preachers( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_preacher', get_the_ID() ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-preacher">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php
					the_terms( get_the_ID(), 'wpfc_preacher', '<span class="b4sm-sermon-meta-preacher">', '</span><span class="b4sm-sermon-meta-preacher">', '</span>' );
					echo PHP_EOL;
					?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display the sermon series (potentially more than one), optionally preceded by
	 * prefix text and/or followed by suffix text.  The series titles (and
	 * prefix/suffix) are contained in a div class b4sm-sermon-meta-item and
	 * b4sm-sermon-meta-series. The prefix and suffix are output in spans.
	 * The series are each in an outer span class b4sm-sermon-meta-text
	 * and each series title is in its own span class b4sm-sermon-meta-series-title.
	 * CSS styles should be used to provide separator output between each series title.
	 * 
	 * If no record of the sermon series exists the series div with prefix/suffix
	 * will still be output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the series titles (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the series titles (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there are no series
	 * 						set.  The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is
	 * 						supplied), a span containing the series titles, each in their own span,
	 * 						and finally a span with the suffix (if supplied)
	 */
	public static function display_sermon_series( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_sermon_series', get_the_ID() ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-meta-series">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php
					the_terms( get_the_ID(), 'wpfc_sermon_series', '<span class="b4sm-sermon-meta-series-title">', '</span><span class="b4sm-sermon-meta-series-title">', '</span>' );
					echo PHP_EOL;
					?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display the sermon date preached, optionally preceded by prefix text and/or
	 * followed by suffix text.  The sermon date (and prefix/suffix) are contained
	 * in a div class b4sm-sermon-meta-item and b4sm-sermon-meta-date. The
	 * prefix and suffix are output in spans. The date is output in an outer span
	 * class b4sm-sermon-meta-text.
	 * 
	 * If no record of the sermon date exists the date div with prefix/suffix
	 * will still be output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the date (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the date (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there is not date set.
	 * 						The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is
	 * 						supplied), a span containing the date, and finally a span with the
	 * 						suffix (if supplied)
	 */
	public static function display_sermon_date( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		$formatted_date = sm_get_the_date( 'j F, Y' );
		if ( $show_empty || ( ( ! $show_empty ) && ( strlen( $formatted_date ) > 0 ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-meta-date">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php echo esc_html( $formatted_date ); ?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display the service types, optionally preceded by prefix text and/or followed
	 * by suffix text. The service types (and prefix/suffix) are contained in a div
	 * class b4sm-sermon-meta-item and b4sm-sermon-meta-service. The prefix and suffix
	 * are output in spans. The service types are each in an outer span class b4sm-sermon-meta-text
	 * and each service type is in its own span class b4sm-sermon-meta-service-type.
	 * CSS styles should be used to provide separator output between each service type.
	 * 
	 * If no record of the sermon series exists the series div with prefix/suffix
	 * will still be output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the service types (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the service types (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there are no service types
	 * 						set.  The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is
	 * 						supplied), a span containing the service types, each in their own span,
	 * 						and finally a span with the suffix (if supplied)
	 */
	public static function display_service_types( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_service_type', get_the_ID() ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-meta-service">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php
					the_terms( get_the_ID(), 'wpfc_service_type', '<span class="b4sm-sermon-meta-service-type">', '</span><span class="b4sm-sermon-meta-service-type">', '</span>' );
					echo PHP_EOL;
					?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display the sermon topics, optionally preceded by prefix text and/or followed
	 * by suffix text. The service types (and prefix/suffix) are contained in a div
	 * class b4sm-sermon-meta-item and b4sm-sermon-meta-topics. The prefix and suffix
	 * are output in spans. The service types are each in an outer span class b4sm-sermon-meta-text
	 * and each sermon topic is in its own span class b4sm-sermon-meta-topic.
	 * CSS styles should be used to provide separator output between each topic.
	 * 
	 * If no record of the sermon series exists the series div with prefix/suffix
	 * will still be output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the sermon topics (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the sermon topics (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there are no sermon topics
	 * 						set.  The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is
	 * 						supplied), a span containing the sermon topics, each in their own span,
	 * 						and finally a span with the suffix (if supplied)
	 */
	 public static function display_sermon_topics( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_sermon_topics', get_the_ID() ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-meta-topics">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php
					the_terms( get_the_ID(), 'wpfc_sermon_topics', '<span class="b4sm-sermon-meta-topic">', '</span><span class="b4sm-sermon-meta-topic">', '</span>' );
					echo PHP_EOL;
					?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}


	/**
	 * Display the bible books, optionally preceded by prefix text and/or followed
	 * by suffix text. The bible books (and prefix/suffix) are contained in a div
	 * class b4sm-sermon-meta-item and b4sm-sermon-meta-books. The prefix and suffix
	 * are output in spans. The bible bookss are each in an outer span class
	 * b4sm-sermon-meta-text and each bible book is in its own span class
	 * b4sm-sermon-meta-bible-book. CSS styles should be used to provide separator
	 * output between each bible book.
	 * 
	 * If no record of the sermon bible books exists the series div with prefix/suffix
	 * will still be output unless the $show_empty parameter is set to false.
	 * 
	 * @since	0.0.4
	 * @param	$prefix		The prefix text that will go in a span prior to the bible books (default: '')
	 * @param	$suffix		The suffix text that will go in a span after the bible books (default: '')
	 * @param	$show_empty	If set to false, nothing will be output if there are no bible books
	 * 						set.  The default is to output the div with the prefix/suffix anyway.
	 * Output				Outputs a surrounding div, a span containing the prefix (if one is
	 * 						supplied), a span containing the bible books, each in their own span,
	 * 						and finally a span with the suffix (if supplied)
	 */
	public static function display_bible_books( string $prefix = "", string $suffix = "", bool $show_empty = self::SHOW_IF_EMPTY ): void {
		if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_bible_book', get_the_ID() ) ) ) {
		?>
			<div class="b4sm-sermon-meta-item b4sm-sermon-meta-books">
				<?php self::display_prefix_suffix( $prefix ); ?>
				<span class="b4sm-sermon-meta-text">
					<?php
					the_terms( get_the_ID(), 'wpfc_bible_book', '<span class="b4sm-sermon-meta-bible-book">', '</span><span class="b4sm-sermon-meta-bible-book">', '</span>' );
					echo PHP_EOL;
					?>
				</span>
				<?php self::display_prefix_suffix( $suffix, self::SUFFIX ); ?>
			</div>
		<?php
		}
	}
	

	/*
	 * Translate a sermon manager taxonomy name to a class name.
	 * If the string passed does not start with wpfc_ or is not a valid name
	 * for a taxonomy then the result will be ''
	 * 
	 * @since 1.0.6
	 * @param string	$taxonomy	The name of the taxonomy
	 * @return string				The taxonomy name in lower case, with the
	 * 								underscores now hyphens and the leading
	 * 								'wpfc_' replace with 'b4sm-', or we return
	 * 								'' if the taxonomy name supplied is illegal.
	 */
	private static function class_name_from_taxonomy( string $taxonomy ): string {
		$result = '';
		if ( ( 'wpfc_' === substr( $taxonomy, 0, 5 ) ) && preg_match( '/^[a-zA-Z_\x7f-\xff][a-zA-Z0-9_]*$/', $taxonomy ) ) {
			/* We have a valid Sermon Manager taxonomy name, so change _ for - and add leading 'b4sm-' */
			$result = 'b4sm-' . strtolower( preg_replace( '#_#', '-', substr( $taxonomy, 5 ) ) );
		}
		return $result;
	}


	/*
	 * Fetch the taxonomy image whose ID is found in the taxonomy object
	 * and render it within the taxonomy image containers.  If the image
	 * url can't be fetched, nothing is output.  The function creates the
	 * css classnames from the name of the taxonomy - i.e. a taxonomy called
	 * wpfc_preacher would create the class name b4sm-preacher-image
	 * 
	 * @since 1.0.6
	 * @param	Object	$taxonomy_term	A Preachers taxonomy object
	 * $param	string	$image_size		A valid image size value (e.g. 'thumbnail'
	 * 									'medium', 'large', 'full')
	 */
	public static function display_taxonomy_image( Object $taxonomy_term, string $image_size = 'full' ): void {
		if ( isset( $taxonomy_term?->term_id ) ) {
			$meta = get_term_meta( $taxonomy_term->term_id );
			if ( isset( $meta ) && isset( $meta['sm_term_image_id'] ) && isset( $meta['sm_term_image_id'][0] ) ) {
				$image_ID = $meta[ 'sm_term_image_id' ][0];
				if ( ! empty( $image_ID ) ) {
					$image_url = wp_get_attachment_image_url( $image_ID, $image_size );
					if ( ! empty( $image_url ) ) {
						$class_start = self::class_name_from_taxonomy( $taxonomy_term->taxonomy );
						?>
						<div class="<?php echo $class_start; ?>-image">
							<img class="<?php echo $class_start; ?>-image-img" src="<?php echo esc_url( $image_url ) ?>" />
						</div>
						<?php
					}
				}
			}
		}
	}


	/*
	 * Fetch the preacher name from the taxonomy object and render it
	 * within the preacher name container.  If the name can't be found
	 * nothing is output. The function creates the css classnames from
	 * the name of the taxonomy - i.e. a taxonomy called wpfc_preacher
	 * would create the class name b4sm-preacher-name
	 * 
	 * @since 1.0.6
	 * @param	Object	$taxonomy_term	A Preachers taxonomy object
	 */
	public static function display_taxonomy_name( Object $taxonomy_term ): void {
		if ( isset( $taxonomy_term?->name ) ) {
			$name = $taxonomy_term->name;
			if ( ! empty( $name ) ) {
				$class_start = self::class_name_from_taxonomy( $taxonomy_term->taxonomy );
				?>
				<div class="<?php echo $class_start; ?>-item <?php echo $class_start; ?>-name">
					<h3 class="<?php echo $class_start; ?>-item-text">
						<?php echo wp_kses_post( $name ); ?>
					</h3>
				</div>
				<?php
			}
		}	
	}


	/*
	 * Fetch the taxonomy description from the taxonomy object and render
	 * it within the taxonomy description container.  If the description
	 * can't be found nothing is output. The function creates the css
	 * classnames from the name of the taxonomy - i.e. a taxonomy called
	 * wpfc_preacher would create the class name b4sm-preacher-description
	 * 
	 * @since 1.0.6
	 * @param	Object	$taxonomy_term	A Preachers taxonomy object
	 */
	public static function display_taxonomy_description( Object $taxonomy_term ): void {
		if ( isset( $taxonomy_term?->description ) ) {
			$description = $taxonomy_term->description;
			if ( ! empty( $description ) ) {
				$class_start = self::class_name_from_taxonomy( $taxonomy_term->taxonomy );
				?>
				<div class="<?php echo $class_start; ?>-item <?php echo $class_start; ?>-description">
					<div class="<?php echo $class_start; ?>-item-text">
						<?php echo wp_kses_post( $description ); ?>
					</div>
				</div>
				<?php
			}
		}	
	}


	/*
	 * Fetch the taxonomy count (i.e the count of the number of times
	 * this taxonomy term is used in the wpfc_sermons entries) from the
	 * taxonomy object and render it within the count container,
	 * optionally with a preceding prefix and/or following suffix.
	 * If the count can't be found nothing is output. The function
	 * creates the css classnames from the name of the taxonomy - i.e.
	 * a taxonomy called wpfc_preacher would create the class name
	 * b4sm-preacher-count
	 * 
	 * @since 1.0.6
	 * @param	Object	$taxonomy_term	A Preachers taxonomy object
	 */
	public static function display_taxonomy_count( Object $taxonomy_term, string $prefix = '', string $suffix = '' ): void {
		if ( isset( $taxonomy_term?->count ) ) {
			$count = intval( $taxonomy_term->count );
			if ( ! empty( $count ) ) {
				$class_start = self::class_name_from_taxonomy( $taxonomy_term->taxonomy );
				?>
				<div class="<?php echo $class_start; ?>-item <?php echo $class_start; ?>-count">
					<?php self::display_prefix_suffix( $prefix, metadata: self::NOT_META ); ?>
					<span class="<?php echo $class_start; ?>-item-text">
					<?php echo wp_kses_post( strval( $count ) ); ?>
					</span>
					<?php self::display_prefix_suffix( $suffix, self::SUFFIX, self::NOT_META ); ?>
				</div>
				<?php
			}
		}
	}
	
	
}

