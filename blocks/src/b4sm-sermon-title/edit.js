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

	
	function TitleDisplay( { postId } ) {
		const { record, isResolving } = useEntityRecord( 'postType', 'wpfc_sermon', postId );

		if ( isResolving ) {
			return 'Loading...';
		}

		return record.title.rendered;
	}
	

	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Title block configuration", "b4sm" ) }
					initialOpen={true}
				>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<div id="b4sm-title-field">
					<div className="b4sm-sermon-header">
						<div className="b4sm-sermon-header-main">
							<RichText
								tagName="div"
								className="b4sm-prefix"
								value={ attributes.prefix }
								allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
								onChange={ ( newPrefix ) => setAttributes( { prefix : newPrefix } ) }
								placeholder={ __( "Prefix...", 'blocks-for-sermon-manager') }
								help={ __( 'Text before the sermon title', 'blocks-for-sermon-manager' ) }
								/>
							<h3 className="b4sm-sermon-title"><TitleDisplay postId={ context.postId } /></h3>
							<RichText
								tagName="div"
								className="b4sm-suffix"
								value={ attributes.suffix }
								allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
								onChange={ ( newSuffix ) => setAttributes( { suffix : newSuffix } ) }
								placeholder={ __( "...Suffix", 'blocks-for-sermon-manager') }
								help={ __( 'Text following the sermon title', 'blocks-for-sermon-manager' ) }
								/>
						</div>
					</div>
				</div>
			</div>

		</>
	);
}
