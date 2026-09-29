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

	/* Sanitize the attributes from $attributes which we are going to be using */
	$b4sm_true_values = array( 'true', 'yes', '1', 'on' );
	$b4sm_display_preacher = isset( $attributes[ 'display_preacher' ] ) ? in_array( trim( strtolower( $attributes[ 'display_preacher' ] ) ), $b4sm_true_values ) : false;
	$b4sm_display_description = isset( $attributes[ 'display_description' ] ) ? in_array( trim( strtolower( $attributes[ 'display_description' ] ) ), $b4sm_true_values ) : false;
	$b4sm_display_files = isset( $attributes[ 'display_files' ] ) ? in_array( trim( strtolower( $attributes[ 'display_files' ] ) ), $b4sm_true_values ) : false;
	$b4sm_display_media = isset( $attributes[ 'display_media' ] ) ? in_array( trim( strtolower( $attributes[ 'display_media' ] ) ), $b4sm_true_values ) : false;
	$b4sm_display_details = isset( $attributes[ 'display_details' ] ) ? in_array( trim( strtolower( $attributes[ 'display_details' ] ) ), $b4sm_true_values ) : false;

	
	/* Output the post data for the sermon in the post loop for the current page */
?>
	<!-- /* BEGIN: Sermon Manager Content */ -->
	
	<section class="b4sm b4sm-single-sermon" >
		
		<div id="wpfc-sermons-container" class="wpfc-single-sermon-content">

		<?php
		global $post;
		/* The following line is superfluous! But if it's not here, the if ( have_posts() ) test
		 * returns false!  I haven't a clue why this should be the case! But adding this works!!
		 */
		$b4sm_have_posts = have_posts();
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				if ( ! post_password_required( $post ) ) {
		?>
					<article class="wpfc-sermon">
						
						<div class="wpfc-sermon-inner">

							<?php
							/* If an image is available, display the sermon image */
							b4sm_display_sermon_image();
							?>

							<div class="wpfc-sermon-main">
								
								<?php
								/* Display the sermon title */
								b4sm_display_sermon_title();

								/* Display the sermon passage with a prefix of 'Passage: ' */
								b4sm_display_sermon_passage( __( 'Passage: ', 'blocks-for-sermon-manager' ) );

								/* Display the sermon description with a prefix of 'Description:, if a description exists ' */
								if ( $b4sm_display_description ) {
									b4sm_display_sermon_description( __( 'Description: ', 'blocks-for-sermon-manager' ), B4SM_HIDE_IF_EMPTY );
								}

								/* Display the sermon media (if any exists) */
								if ( $b4sm_display_media ) {
									b4sm_display_media();
								}
								
								/* Display the sermon notes/bulletin (if any exists) */
								if ( $b4sm_display_files ) { 
									b4sm_display_sermon_files( __( 'Sermon Notes / Files', 'blocks-for-sermon-manager' ) );
								}

								if ( $b4sm_display_details ) { ?>
								<div class="wpfc-sermon-footer">
									<div class="wpfc-sermon-meta">
										<ul class="wpfc-sermon-meta-items">
											<?php if ( $b4sm_display_preacher ) { ?>
											<li>
												<?php
												/* Display the preachers with a prefix of 'Preacher :' */
												b4sm_display_sermon_preachers( __( 'Preacher: ', 'blocks-for-sermon-manager' ), B4SM_HIDE_IF_EMPTY );
												?>
											</li>
										    <?php } ?>
											<li>
												<?php
												/* Display the sermon series with a prefix of 'Series :' */
												b4sm_display_sermon_series( __( 'Series: ', 'blocks-for-sermon-manager' ), B4SM_HIDE_IF_EMPTY );
												?>
											</li>
											<li>
												<?php
												/* Display the sermon date with a prefix of 'Preached on :' */
												b4sm_display_sermon_date( __( 'Preached on: ', 'blocks-for-sermon-manager' ), B4SM_HIDE_IF_EMPTY );
												?>
											</li>
											<li>
												<?php
												/* Display the service type with a prefix of 'Service Type :' */
												b4sm_display_service_types( __( 'Service Type: ', 'blocks-for-sermon-manager' ), B4SM_HIDE_IF_EMPTY );
												?>
											</li>
										</ul>
									</div>
								</div>
								<?php } ?>
							
							</div>

						</div>

					</article>

			<?php
				} else {
					echo wp_kses( get_the_password_form( $post ) );
				} /* end if */
			} /* while */

		} else {
		?>
			<div class="b4sm-not-found">
				<h2 class="entry-title">
					<?php echo esc_html__( 'Not Found', 'blocks-for-sermon-manager' ); ?>
				</h2>
				<div class="entry-content">
					<?php echo esc_html__( 'There are currently no sermons to display', 'blocks-for-sermon-manager' ); ?>
				</div>
			</div>
		<?php
		} /* end if */
		?>

		</div>

	</section>
	
	<!-- /* END: Sermon Manager Content */ -->

<?php
}
?>
</div>

<?php
