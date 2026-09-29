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
					title={ __( "Display Images block configuration", "b4sm" ) }
					initialOpen={true}
				>

					<PanelRow>
						<SelectControl
							label={ __( "Taxonomy", "b4sm" ) }
							options={ [
										{ label:  __( "Preachers", "b4sm" ), value: "preachers" },
										{ label:  __( "Series", "b4sm" ), value: "series" }
									] }
							onChange={ ( new_display ) => setAttributes( { display : new_display } ) }
							value={ attributes.display }
							help={ __( "Which taxonomy are we searching for sermons from?", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<SelectControl
							label={ __( "Order", "b4sm" ) }
							options={ [
										{ label:  __( "Ascending", "b4sm" ), value: "ASC" },
										{ label:  __( "Descending", "b4sm" ), value: "DESC" }
									] }
							onChange={ ( new_order ) => setAttributes( { order : new_order } ) }
							value={ attributes.order }
							help={ __( "Ascending or Descending sort order?", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<SelectControl
							label={ __( "Order using", "b4sm" ) }
							options={ [
										{ label:  __( "ID", "b4sm" ), value: "id" },
										{ label:  __( "Access count", "b4sm" ), value: "count" },
										{ label:  __( "Name", "b4sm" ), value: "name" },
										{ label:  __( "Slug", "b4sm" ), value: "slug" },
										{ label:  __( "Term Group", "b4sm" ), value: "term_group" },
										{ label:  __( "Unordered", "b4sm" ), value: "none" }
									] }
							onChange={ ( new_orderby ) => setAttributes( { orderby : new_orderby } ) }
							value={ attributes.orderby }
							help={ __( "What are we using to sort over?", "b4sm" ) }
						/>
					</PanelRow>
					
					<PanelRow>
						<SelectControl
							label={ __( "Image size to use", "b4sm" ) }
							options={ [
										{ label:  __( "thumbnail", "b4sm" ), value: "thumbnail" },
										{ label:  __( "small", "b4sm" ), value: "sermon_small" },
										{ label:  __( "medium", "b4sm" ), value: "sermon_medium" },
										{ label:  __( "wide", "b4sm" ), value: "sermon_wide" },
										{ label:  __( "large", "b4sm" ), value: "large" },
										{ label:  __( "full", "b4sm" ), value: "full" }
									] }
							onChange={ ( new_size ) => setAttributes( { size : new_size } ) }
							value={ attributes.size }
							help={ __( "Image size to use, from the default sizes registered", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Title?", "b4sm" ) }
							checked={ attributes.hide_title }
							onChange={ ( new_hide_title ) => setAttributes( { hide_title : new_hide_title } ) }
							value={ attributes.hide_title }
							help={ attributes.hide_title ? __( "Title hidden", "b4sm" ) : __( "Title shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Show Description?", "b4sm" ) }
							checked={ attributes.show_description }
							onChange={ ( new_show_description ) => setAttributes( { show_description : new_show_description } ) }
							value={ attributes.show_description }
							help={ attributes.show_description ? __( "Show the description (if any)", "b4sm" ) : __( "Don't show the description", "b4sm" ) }
						/>
					</PanelRow>
					
					<PanelRow>
						<ToggleControl
							label={ __( "Show Series with no sermons?", "b4sm" ) }
							checked={ attributes.show_empty }
							onChange={ ( new_show_empty ) => setAttributes( { show_empty : new_show_empty } ) }
							value={ attributes.show_empty }
							help={ attributes.show_empty ? __( "Show series even if it has no sermons", "b4sm" ) : __( "Hide series with no sermons", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<ServerSideRender
					block="b4sm/b4sm-display-images"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
