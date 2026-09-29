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
	/* Check if the plugin is active and issue a warning if not */
	if ( ! b4sm_not_found_warning() ) {

		/* Transform the attributes into those required by the shortcode */
		$b4sm_valid_attributes = array( 'hide_topics', 'hide_series', 'hide_preachers', 'hide_books', 'hide_service_type', 'hide_dates' );
		$b4sm_shortcode_attributes = array();
		foreach ( $b4sm_valid_attributes as $b4sm_key => $b4sm_value ) {
			if ( isset( $attributes[ $b4sm_value ] ) ) {
				$b4sm_shortcode_attributes[ $b4sm_value ] = ( $attributes[ $b4sm_value ] ? 'yes' : '' );
			}
		}

		/* Call the shortcode render function with the attributes */
		?>
		<div class="b4sm">
			<?php
			$b4sm_filter_output = render_wpfc_sorting( $b4sm_shortcode_attributes );
			echo( wp_kses( $b4sm_filter_output, ambdev\b4sm\b4sm_views_allowed_html() ) );
			?>
		</div>
		<?php
	}
?>
</div>
