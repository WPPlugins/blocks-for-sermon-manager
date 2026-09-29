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
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';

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
export default function Edit( { attributes, setAttributes } ) {
	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Single Sermon Block Configuration", "b4sm" ) }
					initialOpen={true}
				>
					<PanelRow>
						<SelectControl
							label={ __( "Taxonomy", "b4sm" ) }
							options={ [
										{ label:  __( "All Sermons", "b4sm" ), value: "sermons" },
										{ label:  __( "Book", "b4sm" ), value: "books" },
										{ label:  __( "Preacher", "b4sm" ), value: "preachers" },
										{ label:  __( "Series", "b4sm" ), value: "series" },
										{ label:  __( "Service Type", "b4sm" ), value: "service_type" },
										{ label:  __( "Topics", "b4sm" ), value: "topics" }
									] }
							onChange={ ( new_taxonomy ) => setAttributes( { taxonomy : new_taxonomy } ) }
							value={ attributes.taxonomy }
							help={ __( "Which taxonomy is this page providing sermons from?", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Preacher?", "b4sm" ) }
							checked={ attributes.display_preacher }
							onChange={ ( new_display_preacher ) => setAttributes( { display_preacher : new_display_preacher } ) }
							value={ attributes.display_preacher }
							help={ attributes.display_preacher ? __( "Display preacher and series", "b4sm" ) : __( "Don't display preacher or series", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Description?", "b4sm" ) }
							checked={ attributes.display_description }
							onChange={ ( new_display_description ) => setAttributes( { display_description : new_display_description } ) }
							value={ attributes.display_description }
							help={ attributes.display_description ? __( "Display description (if any)", "b4sm" ) : __( "Don't display description", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Files?", "b4sm" ) }
							checked={ attributes.display_files }
							onChange={ ( new_display_files ) => setAttributes( { display_files : new_display_files } ) }
							value={ attributes.display_files }
							help={ attributes.display_files ? __( "Display attached files (if any)", "b4sm" ) : __( "Don't display attached files", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Media?", "b4sm" ) }
							checked={ attributes.display_media }
							onChange={ ( new_display_media ) => setAttributes( { display_media : new_display_media } ) }
							value={ attributes.display_media }
							help={ attributes.display_media ? __( "Display Video or Audio player", "b4sm" ) : __( "Don't display media player", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Details?", "b4sm" ) }
							checked={ attributes.display_details }
							onChange={ ( new_display_details ) => setAttributes( { display_details : new_display_details } ) }
							value={ attributes.display_details }
							help={ attributes.display_details ? __( "Display sermon meta data (date, service type, passage) ", "b4sm" ) : __( "Don't sermon meta data", "b4sm" ) }
						/>
					</PanelRow>
				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<ServerSideRender
					block="b4sm/b4sm-sermon-grid"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
