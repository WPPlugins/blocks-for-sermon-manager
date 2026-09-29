<?php

namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/common.php';


/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 *
 * Fetch the block wrapper attributes for display at the start of the block
 */
$b4sm_wrapper_attributes = get_block_wrapper_attributes();

?>
<div <?php echo( wp_kses_data( $b4sm_wrapper_attributes ) ); ?> >
<?php

	/* Check if the sermon plugin is active and issue a warning if not */
	if ( ! b4sm_not_found_warning() ) {
		/* The sermons plugin is active, so render the sermons shortcode */

		/** 
		 * Set up the valid attributes.  The defaults MUST be the same as the
		 * $args variable set in class-sm-shortcodes.php function display_sermons().
		 * Sadly, there is no constant we can use set by sermon manager.
		 */
		$b4sm_valid_attributes = array(
			'layout' => '',
			'order' => strtoupper( \SermonManager::getOption( 'archive_order' ) ),
			'orderby' => \SermonManager::getOption( 'archive_orderby' ),
			'group_by_month' => false,
			'image_size' => 'post-thumbnail',
			'per_page' => get_option( 'posts_per_page' ) ?: 10,
			'hide_filters' => true,
			'hide_topics' => \SermonManager::getOption( 'topic_filtering', 'yes' ) ? false : true,
			'hide_series' => \SermonManager::getOption( 'series_filtering', 'yes' ) ? false : true,
			'hide_preachers' => \SermonManager::getOption( 'preacher_filtering', 'yes' ) ? false : true,
			'hide_books' => \SermonManager::getOption( 'book_filtering', 'yes' ) ? false : true,
			'hide_dates' => \SermonManager::getOption( 'month_filtering', 'yes' ) ? false : true,
			'hide_service_types' => \SermonManager::getOption( 'service_type_filtering' ) ? false : true,
			'disable_pagination' => false,
			'include' => '',
			'exclude' => '',
			'year' => '',
			'month' => '',
			'after' => '',
			'before' => '',
			'filter_by' => '',
			'filter_value' => ''
			);

		/* Create the shortcode from the shortcode name and the attributes */
		$b4sm_shortcode = '[sermons';
		foreach ( $b4sm_valid_attributes as $b4sm_key => $b4sm_value ) {
			if ( isset( $attributes[ $b4sm_key ] ) ) {
				/* Remove attributes with empty value ("") or whose value is the
				 * default, and change bools or ints to strings where needed */
				$b4sm_valid_value = '';
				/* Don't pass on any attribute that is set to the default value */
				if ( $attributes[ $b4sm_key ] !== $b4sm_valid_attributes[ $b4sm_key ] ) {
					/* If the attribute is a string, only pass on non empty strings
					 * because in the shortcode empty strings indicate to ignore that attribute) */
					if ( is_string( $attributes[ $b4sm_key ] )
							&& ( strlen( trim( $attributes[ $b4sm_key ] ) ) > 0 )
							&& ( $attributes[ $b4sm_key ] !== '""' ) ) {
						$b4sm_valid_value = trim( $attributes[ $b4sm_key ] );
					} else {
						/* If the value is a boolean, change that to a string 'yes' / 'no' */
						if ( is_bool( $attributes[ $b4sm_key ] ) ) {
							$b4sm_valid_value = ( $attributes[ $b4sm_key ] ? 'yes' : 'no' );
						} else {
							/* If the value is an int, change that to a string */
							if ( is_int( $attributes[ $b4sm_key ] ) ) {
								$b4sm_valid_value = strval( $attributes[ $b4sm_key ] );
							}
						}
					}
				}
				// Add valid non-empty, non-default attributes to the shortcode, with attribute values in quotes
				if ( strlen( $b4sm_valid_value ) > 0 ) {
					$b4sm_shortcode .= ' ' . $b4sm_key . '=' . '"' . $b4sm_valid_value . '"';
				}
			}
		}
		$b4sm_shortcode .= ']';

		/* Call the shortcode render function with the attributes */
		?>
		<div class="b4sm">
			<?php // echo "<p>Shortcode: '" . substr( $b4sm_shortcode, 1) . "' </p>" . PHP_EOL; ?>
			<?php
			/* Don't need to run wp_kses on output, since the shortcode does that */
			echo do_shortcode( $b4sm_shortcode ); 
			?>
		</div>
		<?php
	}

?>
</div>
