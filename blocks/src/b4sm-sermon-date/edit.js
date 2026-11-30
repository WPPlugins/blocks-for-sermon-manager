/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * Allow locale specific date output
 */
import dayjs from 'dayjs';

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

	
	function DateDisplay( { id } ) {
		const { record, isResolving } = useEntityRecord( 'postType', 'wpfc_sermon', id );

		if ( isResolving ) {
			return 'Loading...';
		}

		return new dayjs.unix( record.sermon_date ).format( 'DD MMMM YYYY' );
	}
	

	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Date block configuration", "b4sm" ) }
					initialOpen={ true }
				>
				
					<PanelRow>
						<ToggleControl
							label={ __( "Show even if no date to display?", "b4sm" ) }
							checked={ attributes.show_empty }
							onChange={ ( new_show_empty ) => setAttributes( { show_empty : new_show_empty } ) }
							value={ attributes.show_empty }
							help={ attributes.show_empty ? __( "Display even if no date", "b4sm" ) : __( "Don't display if no date", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<span id="b4sm-date-field">
					<span className="b4sm-sermon-meta-item b4sm-sermon-meta-date">
						<RichText
							tagName="span"
							className="b4sm-prefix b4sm-sermon-meta-prefix"
							value={ attributes.prefix }
							allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
							onChange={ ( newPrefix ) => setAttributes( { prefix : newPrefix } ) }
							placeholder={ __( "Prefix...", 'blocks-for-sermon-manager') }
							help={ __( 'Text prior to the date', 'blocks-for-sermon-manager' ) }
							/>
						<span className="b4sm-sermon-meta-text"><DateDisplay id={ context.postId } /></span>
						<RichText
							tagName="span"
							className="b4sm-suffix b4sm-sermon-meta-suffix"
							value={ attributes.suffix }
							allowedFormats={ [ 'core/italic', 'core/bold', 'core/underline', 'core/text-color' ] }
							onChange={ ( newSuffix ) => setAttributes( { suffix : newSuffix } ) }
							placeholder={ __( "...Suffix", 'blocks-for-sermon-manager') }
							help={ __( 'Text following the date', 'blocks-for-sermon-manager' ) }
							/>
					</span>
				</span>
			</div>

		</>
	);
}
