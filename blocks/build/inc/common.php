<?php

namespace amb_dev\b4sm;

// Exit if accessed directly.
defined( 'ABSPATH' ) or die;


/**
 * Functions that are useful for all blocks to access Sermon Manager content
 *
 * @link       https://gitlab.com/AlwynBarry
 * @since      0.0.4
 *
 * @package    b4sm
 * @subpackage b4sm/inc
 * @author     Alwyn Barry <alwyn_barry@yahoo.co.uk>
 */


/**
 * Constant values to help make param values clearer.  Use with b4sm_display_prefix_suffix()
 *
 * @since    0.0.4
 * @access   public
 * @const    bool 	Consts to identify whether PREFIX or SUFFIC, META or NORMAL
 */
define("B4SM_PREFIX", true);
define("B4SM_SUFFIX", false);
define("B4SM_META", true);
define("B4SM_NOT_META", false);


/**
 * Constant values to help make param values clearer.  Use with any function
 * which has a $hide_empty parameter.
 *
 * @since    0.0.4
 * @access   public
 * @const    bool 	Consts to identify whether to display the surrounding div
 * 					if there is no field data to display within it.
 */
define("B4SM_SHOW_IF_EMPTY", true);
define("B4SM_HIDE_IF_EMPTY", false);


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
function b4sm_views_allowed_html() {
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
 * Check if the plugin is active.  Use a function that should be imported to test.
 * We do it this way because is_plugin_active depends on the plugin being
 * unpacked in a particular named directory, but it could have been unzipped
 * to a different directory on installation and is_plugin_active return false
 * even though it is actually installed and activated.
 * 
 * Prints a warning about uninstalled plugins and returns false if either
 * of the plugins was not installed.
 * No output, but returns true if either plugin is installed.
 * 
 * Use in a leading conditional that will only allow plugin code to be
 * called if the plugins are installed.
 * 
 * @since	0.0.4
 * @return	bool	true if Sermon Manager or MattyTap Sermons has been installed
 * 					If false, a warning about plugins not installed will be printed
 */
function b4sm_not_found_warning() {
	$result = ! function_exists('sm_get_the_date' );
	if ( $result ) {
	?>
		<section class="not-found">
			<h2 class="entry-title"><?php esc_html_e( 'Sermon Manager plugin not found', 'blocks-for-sermon-manager' ); ?></h2>
			<div class="entry-content">
				<?php esc_html_e( 'You need to install and/or activate Sermon Manager or Mattytap Sermons to use this block', 'blocks-for-sermon-manager' ); ?>
			</div><!-- .entry-content -->
		</section><!-- .not-found -->
	<?php
	}
	return $result;
}


/**
 * A utility function which will display a container set by the param $container
 * in which is the text for the prefix or suffix of a field, if there is prefix
 * or suffix text supplied. If there is an empty string in param $text, nothing
 * is displayed.
 * 
 * The param $prefix should be set to B4SM_PREFIX (the default) if it is a prefix,
 * and must be set to B$SM_SUFFIX if it is a suffix. 
 * The param $metadata should be set to B$SM_META if this is meta data (the default)
 * and must be set to B4SM_NOT_META if it is a 'normal' sermon field.
 * 
 * The output of the prefix/suffix containers have wpfc-prefix/-suffix classes
 * and (if appropriate) wpfc-sermon-meta-prefix/-suffix, compatible with the
 * sermon manager plugin output.
 * 
 * @since	0.0.4
 * @param	string	$text		The string value of the prefix or suffix text
 * @param	bool	$prefix		Use B4SM_PREFIX to indicate a prefix (default),
 * 								or B4SM_SUFFIX for a suffix
 * @param	bool	$metadata	Use B4SM_META to indicate it is a meta data field
 * 								(the default), or B4SM_NOT_META for a normal sermon field
 * @param	string	$container	A string representing the html container ("div" or "span")
 * Output						Outputs a div or span containing the prefix or suffix
 * 								with the correct sermon manager css classes added.
 */
function b4sm_display_prefix_suffix( string $text, bool $prefix = B4SM_PREFIX, bool $metadata = B4SM_META, string $container = 'span' ) {
	if ( ( isset( $text ) && ( strlen( trim( $text ) > 0 ) ) ) &&
		( ( $container === 'span' ) || ( $container === 'div' ) ) ) {
		$classes = ( $prefix ? 'wpfc-prefix' : 'wpfc-suffix' );
		$classes .= ( $metadata ? ' wpfc-sermon-meta-' . ( $prefix ? 'prefix' : 'suffix' ) : '' );
		$result = '<' . $container . ' class="' . $classes . '">' . PHP_EOL
					. '    ' . $text . PHP_EOL
					. '</' . $container . '>' . PHP_EOL;
		echo wp_kses_post( $result );
	}
}


/**
 * Call through to plugin code to fetch the sermon image (or series image
 * if the sermon does not have an image) and output this image in a div
 * with the class wpfc-sermon-image, and image class wpfc-sermon-image-img
 * for compatibility with the sermon manager plugin classes.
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
function b4sm_display_sermon_image( bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	$image_available = get_sermon_image_url();
	if ( $show_empty || ( ( ! $show_empty ) && $image_available ) ) {
	?>
		<div class="wpfc-sermon-image">
			<a href="<?php echo esc_url( get_permalink() ); ?>" 
				title="<?php echo esc_attr__( 'Permalink to', 'blocks-for-sermon-manager' ) . ' ' . esc_attr( get_the_title() ); ?>" 
				rel="bookmark">
				<?php if ( $image_available ) { ?>
					<img class="wpfc-sermon-image-img" 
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
 * divs - one is class wpfc-sermon-header, and inside is wpfc-sermon-header-main.
 * This allows many options to style the sermon title within containers.
 * The title itself can have prefix or suffix text supplied (default none).
 * The sermon title is in a h3 class wpfc-sermon-title, and it is hyperlinked
 * to the sermon page for that sermon.
 * 
 * @since	0.0.4
 * @param	$prefix	The prefix text that will go in a div prior to the title (default: '')
 * @param	$suffix	The suffix text that will go in a div after the title (default: '')
 * Output			Outputs two surrounding divs (to enable styling), a div containing
 * 					the prefix (if one is supplied), then an h3 with the title hyperlinked
 * 					to the single sermon page, and finally a div with the suffix (if supplied)
 */
function b4sm_display_sermon_title( string $prefix = "", string $suffix = "" ) {
?>
	<div class="wpfc-sermon-header">
		<div class="wpfc-sermon-header-main">
			<?php b4sm_display_prefix_suffix( $prefix, B4SM_PREFIX, B4SM_NOT_META, 'div' ); ?>
			<h3 class="wpfc-sermon-title">
				<a href="<?php echo esc_url( get_permalink() ); ?>" 
					title="<?php echo esc_attr__( 'Permalink to', 'blocks-for-sermon-manager' ) . ' ' . esc_attr( get_the_title() ); ?>" 
					rel="bookmark">
					<?php echo esc_attr( get_the_title() ); ?></a>
			</h3>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX, B4SM_NOT_META, 'div' ); ?>
		</div>
	</div>
<?php
}


/**
 * Display a sermon passage, optionally preceded by prefix text and/or followed
 * by suffix text.  The passage (and prefix/suffix) are contained in a div class
 * wpfc-sermon-meta-item and wpfc-sermon-meta-passage.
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
function b4sm_display_sermon_passage( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && get_post_meta( get_the_ID(), 'bible_passage', true ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-meta-passage">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php echo esc_html( wpfc_sermon_meta( 'bible_passage', '', '' ) ); ?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}


/**
 * Display a sermon description div, optionally preceded by prefix text and/or followed
 * by suffix text.  The description (and prefix/suffix) are contained in a div class
 * wpfc-sermon-description with the text of the description nested in a div class
 * wpfc-sermon-description-text.
 * 
 * If no sermon description exists the description div with prefix/suffix will NOT be
 * output unless the $show_empty parameter is set to true.

 * @since	0.0.4
 * @param	$prefix		The prefix text that will go in a div prior to the description (default: '')
 * @param	$suffix		The suffix text that will go in a div after the description (default: '')
 * @param	$show_empty	Nothing will be output if there is no description. Set this parameter to
 * 						B4SM_SHOW_IF_EMPTY to render the div and prefix/suffix when there is no description
 * Output				Outputs a surrounding div, a div containing the prefix (if one is supplied),
 * 						a div containing the description text, and a div with the suffix (if supplied)
 */
function b4sm_display_sermon_description( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_HIDE_IF_EMPTY ) {
	$description = trim( wpfc_sermon_description( '', '', true ) );
	if ( $show_empty || ( ( ! $show_empty ) && ( strlen( $description ) > 0 ) ) ) {
	?>
		<div class="wpfc-sermon-description">
			<?php b4sm_display_prefix_suffix( $prefix, B4SM_PREFIX, B4SM_NOT_META, 'div' ); ?>
			<div class="wpfc-sermon-description-text">
				<?php echo wp_kses_post( $description ); ?>
			</div>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX, B4SM_NOT_META, 'div' ); ?>
		</div>
	<?php
	}
}


/**
 * Display all sermon media.  All the media is contained in a div class wpfc-sermon-media
 * and within this are [where appropriate] divs for video (class wpfc-sermon-video) and
 * for audio (class wpfc-sermon-audio).  Where there is no media the outer div is still
 * provided but the inner divs will not be output.
 * 
 * @since	0.0.4
 * Output				Outputs a surrounding div and nested divs for video or audio if
 * 						either is available.
 */
function b4sm_display_media() {
?>
	<div class="wpfc-sermon-media">
		<?php if ( get_wpfc_sermon_meta( 'sermon_video_link' ) ) { ?>
		<div class="wpfc-sermon-video">
			<?php
			$b4sm_video_render = wpfc_render_video( get_wpfc_sermon_meta( 'sermon_video_link' ) ); 
			/* sm_template_allowed_html() is only available in Mattytap Sermons, and so we use it
			 * if we can, or revert to a local version of the allowed html filter. */
			echo ( function_exists( 'sm_template_allowed_html' ) )
				? wp_kses( $b4sm_video_render, sm_template_allowed_html() ) 
				: wp_kses( $b4sm_video_render, ambdev\b4sm\b4sm_views_allowed_html() );
			echo PHP_EOL;
			?>
		</div>
		<?php } ?>
		<?php if ( get_wpfc_sermon_meta( 'sermon_video' ) ) { ?>
		<div class="wpfc-sermon-video">
			<?php echo do_shortcode( get_wpfc_sermon_meta( 'sermon_video' ) ); ?>
		</div>
		<?php } ?>
		<?php
		$b4sm_sermon_audio_id  = get_wpfc_sermon_meta( 'sermon_audio_id' );
		$b4sm_sermon_audio_wp  = $b4sm_sermon_audio_id ? wp_get_attachment_url( (int) $b4sm_sermon_audio_id ) : false;
		$b4sm_sermon_audio_url = ( $b4sm_sermon_audio_id && $b4sm_sermon_audio_wp ) ? $b4sm_sermon_audio_wp : get_wpfc_sermon_meta( 'sermon_audio' );
		if ( $b4sm_sermon_audio_url ) {
		?>
			<div class="wpfc-sermon-audio">
				<?php 
				$b4sm_audio_render = wpfc_render_audio( $b4sm_sermon_audio_url );
				/* sm_template_allowed_html() is only available in Mattytap Sermons, and so we use it
				 * if we can, or revert to a local version of the allowed html filter */
				echo ( function_exists( 'sm_template_allowed_html' ) )
					? wp_kses( $b4sm_audio_render, sm_template_allowed_html() )
					: wp_kses( $b4sm_audio_render, ambdev\b4sm\b4sm_views_allowed_html() );
				?>
			</div>
		<?php } ?>
	</div>
<?php
}


/**
 * Display all sermon files, such as a bulletin or sermon notes. All the files are
 * contained in a div with classes wpfc-sermon-meta-item and wpfc-sermon-files. Where
 * files are available they are placed inside a div class wpfc-sermon-attachments.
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
function b4sm_display_sermon_files( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_HIDE_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && ( get_wpfc_sermon_meta( 'sermon_notes' ) || get_wpfc_sermon_meta( 'sermon_bulletin' ) ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-files">
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_PREFIX, B4SM_META, 'div' ); ?>
			<div class="wpfc-sermon-attachments">
				<?php echo wp_kses_post( wpfc_sermon_attachments() ); ?>
			</div>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX, B4SM_META, 'div' ); ?>
		</div>
	<?php
	}
}


/**
 * Display the sermon preachers, optionally preceded by prefix text and/or followed
 * by suffix text.  The preacher names (and prefix/suffix) are contained in a div class
 * wpfc-sermon-meta-item and wpfc-sermon-meta-preacher. The prefix and suffix are
 * output in spans.  The preachers are in an outer span class wpfc-sermon-meta-text
 * and each preacher is in their own span class wpfc-sermon-meta-preacher.  CSS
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
function b4sm_display_sermon_preachers( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_preacher', get_the_ID() ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-preacher">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php
				the_terms( get_the_ID(), 'wpfc_preacher', '<span class="wpfc-sermon-meta-preacher">', '</span><span class="wpfc-sermon-meta-preacher">', '</span>' );
				echo PHP_EOL;
				?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}


/**
 * Display the sermon series (potentially more than one), optionally preceded by
 * prefix text and/or followed by suffix text.  The series titles (and
 * prefix/suffix) are contained in a div class wpfc-sermon-meta-item and
 * wpfc-sermon-meta-series. The prefix and suffix are output in spans.
 * The series are each in an outer span class wpfc-sermon-meta-text
 * and each series title is in its own span class wpfc-sermon-meta-series-title.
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
function b4sm_display_sermon_series( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_sermon_series', get_the_ID() ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-meta-series">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php
				the_terms( get_the_ID(), 'wpfc_sermon_series', '<span class="wpfc-sermon-meta-series-title">', '</span><span class="wpfc-sermon-meta-series-title">', '</span>' );
				echo PHP_EOL;
				?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}


/**
 * Display the sermon date preached, optionally preceded by prefix text and/or
 * followed by suffix text.  The sermon date (and prefix/suffix) are contained
 * in a div class wpfc-sermon-meta-item and wpfc-sermon-meta-date. The
 * prefix and suffix are output in spans. The date is output in an outer span
 * class wpfc-sermon-meta-text.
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
function b4sm_display_sermon_date( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	$formatted_date = sm_get_the_date( 'j F, Y' );
	if ( $show_empty || ( ( ! $show_empty ) && ( strlen( $formatted_date ) > 0 ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-meta-date">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php echo esc_html( $formatted_date ); ?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}


/**
 * Display the service types, optionally preceded by prefix text and/or followed
 * by suffix text. The service types (and prefix/suffix) are contained in a div
 * class wpfc-sermon-meta-item and wpfc-sermon-meta-service. The prefix and suffix
 * are output in spans. The service types are each in an outer span class wpfc-sermon-meta-text
 * and each service type is in its own span class wpfc-sermon-meta-service-type.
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
function b4sm_display_service_types( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_service_type', get_the_ID() ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-meta-service">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php
				the_terms( get_the_ID(), 'wpfc_service_type', '<span class="wpfc-sermon-meta-service-type">', '</span><span class="wpfc-sermon-meta-service-type">', '</span>' );
				echo PHP_EOL;
				?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}


/**
 * Display the sermon topics, optionally preceded by prefix text and/or followed
 * by suffix text. The service types (and prefix/suffix) are contained in a div
 * class wpfc-sermon-meta-item and wpfc-sermon-meta-topics. The prefix and suffix
 * are output in spans. The service types are each in an outer span class wpfc-sermon-meta-text
 * and each sermon topic is in its own span class wpfc-sermon-meta-topic.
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
 function b4sm_display_sermon_topics( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_sermon_topics', get_the_ID() ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-meta-topics">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php
				the_terms( get_the_ID(), 'wpfc_sermon_topics', '<span class="wpfc-sermon-meta-topic">', '</span><span class="wpfc-sermon-meta-topic">', '</span>' );
				echo PHP_EOL;
				?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}


/**
 * Display the bible books, optionally preceded by prefix text and/or followed
 * by suffix text. The bible books (and prefix/suffix) are contained in a div
 * class wpfc-sermon-meta-item and wpfc-sermon-meta-books. The prefix and suffix
 * are output in spans. The bible bookss are each in an outer span class
 * wpfc-sermon-meta-text and each bible book is in its own span class
 * wpfc-sermon-meta-bible-book. CSS styles should be used to provide separator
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
function b4sm_display_bible_books( string $prefix = "", string $suffix = "", bool $show_empty = B4SM_SHOW_IF_EMPTY ) {
	if ( $show_empty || ( ( ! $show_empty ) && has_term( '', 'wpfc_bible_book', get_the_ID() ) ) ) {
	?>
		<div class="wpfc-sermon-meta-item wpfc-sermon-meta-books">
			<?php b4sm_display_prefix_suffix( $prefix ); ?>
			<span class="wpfc-sermon-meta-text">
				<?php
				the_terms( get_the_ID(), 'wpfc_bible_book', '<span class="wpfc-sermon-meta-bible-book">', '</span><span class="wpfc-sermon-meta-bible-book">', '</span>' );
				echo PHP_EOL;
				?>
			</span>
			<?php b4sm_display_prefix_suffix( $suffix, B4SM_SUFFIX ); ?>
		</div>
	<?php
	}
}
