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

		/* Create the shortcode from the shortcode name and the attributes */
		$b4sm_valid_attributes = array(
			'display'          => 'series',
			'order'            => 'ASC',
			'orderby'          => 'name',
			'size'             => 'sermon_medium',
			'hide_title'       => false,
			'show_description' => false,
			'show_empty'       => false,
		);
	
		$b4sm_shortcode = '[sermon_images';
		foreach ( $b4sm_valid_attributes as $b4sm_key => $b4sm_value ) {
			if ( isset( $attributes[ $b4sm_key ] ) ) {
				/* Remove attributes with empty value ("") or whose value is the default,
				 * and change bools or ints to strings where needed */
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
			<?php
			/* Don't need to run wp_kses on output, since the shortcode does that */
			echo do_shortcode( $b4sm_shortcode );
			?>
		</div>
		<?php
	}

?>

</div>
