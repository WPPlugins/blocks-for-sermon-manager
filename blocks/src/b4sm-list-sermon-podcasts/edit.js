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
	Button,
	PanelBody,
	PanelRow
} from '@wordpress/components';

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
					title={ __( "List Podcasts block configuration", "b4sm" ) }
					initialOpen={true}
				>

					<PanelRow>
						<TextControl
							label={ __( "Include", "b4sm" ) }
							value={ attributes.include }
							help={ __( "Comma separated list of podcast sources to include", "b4sm" ) }
							onChange={ ( new_include ) => setAttributes( { include : new_include } ) }
						/>
					</PanelRow>
					<PanelRow>
						<Button
							isLink={true}
							onClick={ () => setAttributes( { include : 'itunes, android, overcast' } ) }
							variant="primary">
							{ __( "Reset to defaults", "b4sm" ) }
						</Button>
					</PanelRow>

					<PanelRow>
						<TextControl
							label={ __( "Exclude", "b4sm" ) }
							value={ attributes.exclude }
							help={ __( "Comma separated list of podcast sources to exclude", "b4sm" ) }
							onChange={ ( new_exclude ) => setAttributes( { exclude : new_exclude } ) }
						/>
					</PanelRow>
					<PanelRow>
						<Button
							isLink={true}
							onClick={ () => setAttributes( { exclude : '' } ) }
							variant="primary">
							{ __( "Clear excludes", "b4sm" ) }
						</Button>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<ServerSideRender
					block="b4sm/b4sm-list-sermon-podcasts"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
