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
					title={ __( "Display Sermons block configuration", "b4sm" ) }
					initialOpen={true}
				>

					<PanelRow>
						<SelectControl
							label={ __( "Layout", "b4sm" ) }
							options={ [
										{ label:  __( "Default", "b4sm" ), value: "" },
										{ label:  __( "Classic", "b4sm" ), value: "classic" },
										{ label:  __( "Compact", "b4sm" ), value: "compact" },
										{ label:  __( "Grid", "b4sm" ), value: "grid" }
									] }
							onChange={ ( new_layout ) => setAttributes( { layout : new_layout } ) }
							value={ attributes.layout }
							help={ __( "What layout to use for the sermons display?", "b4sm" ) }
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
										{ label:  __( "Date", "b4sm" ), value: "date" },
										{ label:  __( "None", "b4sm" ), value: "none" },
										{ label:  __( "ID", "b4sm" ), value: "ID" },
										{ label:  __( "Title", "b4sm" ), value: "title" },
										{ label:  __( "Name", "b4sm" ), value: "name" },
										{ label:  __( "Random", "b4sm" ), value: "rand" },
										{ label:  __( "Comment count", "b4sm" ), value: "comment_count" }
									] }
							onChange={ ( new_orderby ) => setAttributes( { orderby : new_orderby } ) }
							value={ attributes.orderby }
							help={ __( "What are we using to sort sermons?", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Group by month?", "b4sm" ) }
							checked={ attributes.group_by_month }
							onChange={ ( new_group_by_month ) => setAttributes( { group_by_month : new_group_by_month } ) }
							value={ attributes.group_by_month }
							help={ attributes.group_by_month ? __( "Grouping by month", "b4sm" ) : __( "No grouping", "b4sm" ) }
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
							onChange={ ( new_image_size ) => setAttributes( { image_size : new_image_size } ) }
							value={ attributes.image_size }
							help={ __( "Image size to use, from the default sizes registered", "b4sm" ) }
						/>
					</PanelRow>

 					<PanelRow>
						<NumberControl
							label={ __( "Sermons Per Page", "b4sm" ) }
							min={ 1 }
							max={ 10000 }
							onChange={ ( new_per_page ) => setAttributes( { per_page : isNaN( parseInt( new_per_page ) ) ? 1 : ( parseInt( new_per_page ) >= 1 ? parseInt( new_per_page ) : 1 ) } ) }
							value={ attributes.per_page }
							help={ __( "The number of sermons to show per page", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

				<PanelBody
					title={ __("Filter Bar Configuration", "b4sm" ) }
					initialOpen={false}
				>
				
				<PanelRow>
						<ToggleControl
							label={ __( "Hide Filter Bar?", "b4sm" ) }
							checked={ attributes.hide_filters }
							onChange={ ( new_hide_filters ) => setAttributes( { hide_filters : new_hide_filters } ) }
							value={ attributes.hide_filters }
							help={ attributes.hide_filters ? __( "Filter bar hidden", "b4sm" ) : __( "Filter bar shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Topic Filter?", "b4sm" ) }
							checked={ attributes.hide_topics }
							onChange={ ( new_hide_topics ) => setAttributes( { hide_topics : new_hide_topics } ) }
							value={ attributes.hide_topics }
							help={ attributes.hide_topics ? __( "Topics hidden", "b4sm" ) : __( "Topics shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Series Filter?", "b4sm" ) }
							checked={ attributes.hide_series }
							onChange={ ( new_hide_series ) => setAttributes( { hide_series : new_hide_series } ) }
							value={ attributes.hide_series }
							help={ attributes.hide_series ? __( "Series hidden", "b4sm" ) : __( "Series shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Preacher Filter?", "b4sm" ) }
							checked={ attributes.hide_preachers }
							onChange={ ( new_hide_preachers ) => setAttributes( { hide_preachers : new_hide_preachers } ) }
							value={ attributes.hide_preachers }
							help={ attributes.hide_preachers ? __( "Preachers hidden", "b4sm" ) : __( "Preachers shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Book Filter?", "b4sm" ) }
							checked={ attributes.hide_books }
							onChange={ ( new_hide_books ) => setAttributes( { hide_books : new_hide_books } ) }
							value={ attributes.hide_books }
							help={ attributes.hide_books ? __( "Bible books hidden", "b4sm" ) : __( "Bible books shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Date Filter?", "b4sm" ) }
							checked={ attributes.hide_dates }
							onChange={ ( new_hide_dates ) => setAttributes( { hide_dates : new_hide_dates } ) }
							value={ attributes.hide_dates }
							help={ attributes.hide_dates ? __( "Dates hidden", "b4sm" ) : __( "Dates shown", "b4sm" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Hide Service Types Filter?", "b4sm" ) }
							checked={ attributes.hide_service_types }
							onChange={ ( new_hide_service_types ) => setAttributes( { hide_service_types : new_hide_service_types } ) }
							value={ attributes.hide_service_types }
							help={ attributes.hide_service_types ? __( "Service Types hidden", "b4sm" ) : __( "Service Types shown", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

				<PanelBody
					title={ __("Additional settings", "b4sm" ) }
					initialOpen={false}
				>				

					<PanelRow>
						<ToggleControl
							label={ __( "Disable Pagination?", "b4sm" ) }
							checked={ attributes.disable_pagination }
							onChange={ ( new_disable_pagination ) => setAttributes( { disable_pagination : new_disable_pagination } ) }
							value={ attributes.disable_pagination }
							help={ attributes.disable_pagination ? __( "No pagination shown", "b4sm" ) : __( "Pagination shown", "b4sm" ) }
						/>
					</PanelRow>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<ServerSideRender
					block="b4sm/b4sm-sermons"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
