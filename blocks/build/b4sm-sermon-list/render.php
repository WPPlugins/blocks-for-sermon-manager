<?php

namespace amb_dev\b4sm;


if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . '../inc/common.php';


/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

/* Fetch the block wrapper attributes for display at the start of the block */
$b4sm_wrapper_attributes = get_block_wrapper_attributes();

?>
<div <?php echo( wp_kses_data( $b4sm_wrapper_attributes ) ); ?> >
<?php

	/* Check if the sermon plugin is active and issue a warning if not */
	if ( ! b4sm_not_found_warning() ) {
		/* The sermons plugin is active, so render the sermon list shortcode */

		/* Create the shortcode from the shortcode name and the attributes */
		$b4sm_valid_attributes = array( 
			'display' => 'series',
			'order'   => 'ASC',
			'orderby' => 'name',
		);

		$b4sm_shortcode = '[list_sermons';
		foreach ( $b4sm_valid_attributes as $b4sm_key => $b4sm_value ) {
			if ( isset( $attributes[ $b4sm_key ] ) ) {
				$b4sm_shortcode .= ' ' . $b4sm_key . '=' . '"' . $attributes[ $b4sm_key ] . '"';
			}
		}
		$b4sm_shortcode .= ']';
		
		/* Call the shortcode render function with the attributes */
		?>
		<div class="b4sm">
			<?php
			/* Don't need to run wp_kses on output, since the shortcode does that */
			echo do_shortcode( $b4sm_shortcode );
			?>
		</div>

		<?php
	}
?>

</div>
