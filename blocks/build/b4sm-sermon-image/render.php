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
/* Check if the plugin is active and issue a warning if not */
if ( ! b4sm_not_found_warning() ) {

	/* Just to prompt the first check for posts - sometimes a first call returns false when posts do exist! */
	$b4sm_have_posts = have_posts();

	/* Output the sermon image for the current post, if a current post exists */
	if ( have_posts() ) {
?>
	<div class="b4sm">
		<?php b4sm_display_sermon_image(); ?>
	</div>
<?php
	} else {
?>
	<span class="not-found">
		<span class="entry-content">
			<?php esc_html_e( 'No image available', 'blocks-for-sermon-manager' ); ?>
		</span>
	</span>
<?php
	}
?>

<?php
}
?>

</div>
