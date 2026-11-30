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

import {
	TextControl,
	ToggleControl,
	SelectControl,
	PanelBody,
	PanelRow
} from '@wordpress/components';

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

	function SermonTopicsDisplay( { postId } ) {

		/* Find all the taxonomy string values, which we need to index into */
		const taxonomy = useSelect(
			select => {
			  return {
				sermonTopicsArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_sermon_topics' ),
				hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_sermon_topics' ] )
			  }
			},
			[]
		);
		/* Find the sermon record, from which we can access the index array that identifies the taxonomy terms we need to output */
		const { record, isResolving } = useEntityRecord( 'postType', 'wpfc_sermon', postId );
		
		if ( ( ! taxonomy.hasResolved ) || isResolving ) {
			return "loading ...";
		}
		
		/* Retain only those topics from the taxonomy which are in the array of indexes held with the sermon */				
		const sermonTopicsToDisplay = taxonomy.sermonTopicsArray.filter( sermonTopic =>
		 	record.wpfc_sermon_topics.includes( sermonTopic.id ) );

		/* Iterate over the topics which remain to display each one */
		return (
			<span className="b4sm-sermon-meta-text">
			{ sermonTopicsToDisplay.map( ( sermonTopic ) =>
				<span key={ sermonTopic.id } className="b4sm-sermon-meta-topic">
					<a href={ sermonTopic.link }>{ sermonTopic.name }</a>
				</span>
				) }
			</span>
		);

	}
	

	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Topic block configuration", "b4sm" ) }
					initialOpen={true}
				>
				
					<PanelRow>
						<ToggleControl
							label={ __( "Show even if no topics to display?", "b4sm" ) }
							checked={ attributes.show_empty }
							onChange={ ( new_show_empty ) => setAttributes( { show_empty : new_show_empty } ) }
							value={ attributes.show_empty }
							help={ attributes.show_empty ? __( "Display even if no topics", "b4sm" ) : __( "Don't display if no topics", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<div id="b4sm-topics-field">
					<span className="b4sm-sermon-meta-item wpfc-sermon-meta-topics">
						<RichText
							tagName="span"
							className="b4sm-prefix b4sm-sermon-meta-prefix"
							value={ attributes.prefix }
							allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
							onChange={ ( newPrefix ) => setAttributes( { prefix : newPrefix } ) }
							placeholder={ __( "Prefix...", 'blocks-for-sermon-manager') }
							help={ __( 'Text preceding the topic list', 'blocks-for-sermon-manager' ) }
							/>
						<SermonTopicsDisplay postId={ context.postId } />
						<RichText
							tagName="span"
							className="b4am-suffix b4sm-sermon-meta-suffix"
							value={ attributes.suffix }
							allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
							onChange={ ( newSuffix ) => setAttributes( { suffix : newSuffix } ) }
							placeholder={ __( "...Suffix", 'blocks-for-sermon-manager') }
							help={ __( 'Text following the topic list', 'blocks-for-sermon-manager' ) }
							/>
					</span>
				</div>
			</div>

		</>
	);
}
