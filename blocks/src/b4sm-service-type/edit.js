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

	function ServiceTypeDisplay( { postId } ) {

		/* Find all the taxonomy string values, which we need to index into */
		const taxonomy = useSelect(
			select => {
			  return {
				serviceTypeArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_service_type' ),
				hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_service_type' ] )
			  }
			},
			[]
		);
		/* Find the sermon record, from which we can access the index array that identifies the taxonomy terms we need to output */
		const { record, isResolving } = useEntityRecord( 'postType', 'wpfc_sermon', postId );
		
		if ( ( ! taxonomy.hasResolved ) || isResolving ) {
			return "loading ...";
		}
		
		/* Retain only those service types from the taxonomy which are in the array of indexes held with the sermon */				
		const serviceTypesToDisplay = taxonomy.serviceTypeArray.filter( serviceType =>
		 	record.wpfc_service_type.includes( serviceType.id ) );

		/* Iterate over the service types which remain to display each one */
		return (
			<span className="b4sm-sermon-meta-text">
			{ serviceTypesToDisplay.map( ( serviceType ) =>
				<span key={ serviceType.id } className="b4sm-sermon-meta-service-type">
					<a href={ serviceType.link }>{ serviceType.name }</a>
				</span>
				) }
			</span>
		);

	}
	

	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Service Type block configuration", "b4sm" ) }
					initialOpen={true}
				>
				
					<PanelRow>
						<ToggleControl
							label={ __( "Show even if no service types to display?", "b4sm" ) }
							checked={ attributes.show_empty }
							onChange={ ( new_show_empty ) => setAttributes( { show_empty : new_show_empty } ) }
							value={ attributes.show_empty }
							help={ attributes.show_empty ? __( "Display even if no service types", "b4sm" ) : __( "Don't display if no service types", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<span id="b4sm-service-types-field">
					<span className="b4sm-sermon-meta-item b4sm-sermon-meta-service">
						<RichText
							tagName="span"
							className="b4sm-prefix b4sm-sermon-meta-prefix"
							value={ attributes.prefix }
							allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
							onChange={ ( newPrefix ) => setAttributes( { prefix : newPrefix } ) }
							placeholder={ __( "Prefix...", 'blocks-for-sermon-manager') }
							help={ __( 'Text prior to the service type(s)', 'blocks-for-sermon-manager' ) }
							/>
						<ServiceTypeDisplay postId={ context.postId } />
						<RichText
							tagName="span"
							className="b4sm-suffix b4sm-sermon-meta-suffix"
							value={ attributes.suffix }
							allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
							onChange={ ( newSuffix ) => setAttributes( { suffix : newSuffix } ) }
							placeholder={ __( "...Suffix", 'blocks-for-sermon-manager') }
							help={ __( 'Text following the service type(s)', 'blocks-for-sermon-manager' ) }
							/>
					</span>
				</span>
			</div>

		</>
	);
}
