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

	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Filter Configuration", "b4sm" ) }
					initialOpen={true}
				>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide topics filter", "blocks-for-sermon-manager" ) }
							checked={ attributes.hide_topics }
							onChange={ ( new_hide_topics ) => setAttributes( { hide_topics : new_hide_topics } ) }
							value={ attributes.hide_topics }
							help={ attributes.hide_topics ? __( "Hide topics filter", "blocks-for-sermon-manager" ) : __( "Show topics filter", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Hide series filter", "blocks-for-sermon-manager" ) }
							checked={ attributes.hide_series }
							onChange={ ( new_hide_series ) => setAttributes( { hide_series : new_hide_series } ) }
							value={ attributes.hide_series }
							help={ attributes.hide_series ? __( "Hide series filter", "blocks-for-sermon-manager" ) : __( "Show series filter", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Hide preachers filter", "blocks-for-sermon-manager" ) }
							checked={ attributes.hide_preachers }
							onChange={ ( new_hide_preachers ) => setAttributes( { hide_preachers : new_hide_preachers } ) }
							value={ attributes.hide_preachers }
							help={ attributes.hide_preachers ? __( "Hide preachers filter", "blocks-for-sermon-manager" ) : __( "Show preachers filter", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Hide books filter", "blocks-for-sermon-manager" ) }
							checked={ attributes.hide_books }
							onChange={ ( new_hide_books ) => setAttributes( { hide_books : new_hide_books } ) }
							value={ attributes.hide_books }
							help={ attributes.hide_books ? __( "Hide books filter", "blocks-for-sermon-manager" ) : __( "Show books filter", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Hide service types filter", "blocks-for-sermon-manager" ) }
							checked={ attributes.hide_service_types }
							onChange={ ( new_hide_service_types ) => setAttributes( { hide_service_types : new_hide_service_types } ) }
							value={ attributes.hide_service_types }
							help={ attributes.hide_service_types ? __( "Hide service type filter", "blocks-for-sermon-manager" ) : __( "Show service type filter", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Hide month filter", "blocks-for-sermon-manager" ) }
							checked={ attributes.hide_dates }
							onChange={ ( new_hide_dates ) => setAttributes( { hide_dates : new_hide_dates } ) }
							value={ attributes.hide_dates }
							help={ attributes.hide_dates ? __( "Hide month filter", "blocks-for-sermon-manager" ) : __( "Show month filter", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<ServerSideRender
					block="b4sm/b4sm-sermon-filters"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
