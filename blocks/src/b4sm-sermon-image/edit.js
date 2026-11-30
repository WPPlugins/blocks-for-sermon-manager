/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, InspectorControls, RichText } from '@wordpress/block-editor';

import ServerSideRender from '@wordpress/server-side-render';

import {
	TextControl,
	ToggleControl,
	SelectControl,
	PanelBody,
	PanelRow
} from '@wordpress/components';

import { __experimentalNumberControl as NumberControl } from '@wordpress/components';

/**
 * Lets us select data and metadata from the post for display in the editor
 */
import { useEntityRecord } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';


/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit( { attributes, setAttributes, context } ) {	

	function ImageDisplay( { postId } ) {

		/* Find all the series taxonomy values, which we need to index into */
		const allSeries = useSelect(
			select => {
			  return {
				seriesArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_sermon_series' ),
				hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_sermon_series' ] )
			  }
			},
			[]
		);
		/*
		const allSeriesImages = useSelect(
			select => {
			  return {
				seriesImageArray: select( 'core' ).getEntityRecords( 'taxonomy', 'sm_term_image_id' ),
				hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'sm_term_image_id' ] )
			  }
			},
			[]
		);
		*/
		/* Find the sermon record, from which we can access the index array that identifies the taxonomy terms we need to output */
		const { record, isResolving } = useEntityRecord( 'postType', 'wpfc_sermon', postId );
		
		if ( ( ! allSeries.hasResolved ) || isResolving ) {
			return "loading ...";
		}

		/*
		if ( ( ! allSeries.hasResolved ) || (! allSeriesImages.hasResolved ) || isResolving ) {
			return "loading ...";
		}
		*/

		/* Retain only those series from the taxonomy which are in the array of indexes held with the sermon */				
		const seriesToDisplay = allSeries.seriesArray.filter( series =>
		 	record.wpfc_sermon_series.includes( series.id ) );

		if ( record._featured_url && ( typeof record._featured_url === "string" ) && ( record._featured_url.length > 0 ) ) {
			return <a title={ "Permalink to " + record.title.rendered } rel="bookmark" href={ record.link } > <img className="b4sm-sermon-image-img" src={ record._featured_url } /></a>;
		}
		else {
			/* Add code to return the first series image, if one is available */
			return <a title={ "Permalink to " + record.title.rendered } rel="bookmark" href={ record.link } > Display series image </a>;
		}
	}

	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Image Configuration", "b4sm" ) }
					initialOpen={true}
				>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<div id="b4sm-sermon-image-field">
					<div className="b4sm-sermon-image">
						<ImageDisplay postId={ context.postId } />
					</div>
				</div>
			</div>

		</>
	);
}
