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
import {
	useBlockProps,
	InspectorControls,
	PanelColorSettings } from '@wordpress/block-editor';

import ServerSideRender from '@wordpress/server-side-render';

import {
	TextControl,
	ToggleControl,
	SelectControl,
	PanelBody,
	PanelRow,
	Button,
	Popover,
	DatePicker,
} from '@wordpress/components';

import { __experimentalNumberControl as NumberControl } from '@wordpress/components';

import { useSelect } from '@wordpress/data';
import { useState } from 'react';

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

	/*
	 *  Find all the taxonomy string values, which we need to index into
	 * Has to be done outside a nested fn due to the 'Rules of Hooks'
	 */
	const preacherTaxonomy = useSelect(
		select => {
		  return {
			itemArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_preacher' ),
			hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_preacher' ] )
		  }
		},
		[]
	);

	const thisYear = (new Date()).getFullYear();
	const years = Array.from( new Array(30), ( val, index ) => thisYear - index );
	let yearOptions = [];
	yearOptions.push( { value: '', label: '--' } )
	years.forEach( ( year ) => {
		yearOptions.push( { label: year, value: year } )
	})

	const [openBeforePopup, setOpenBeforePopup] = useState( false );
	const [openAfterPopup, setOpenAfterPopup] = useState( false );

	function labelArray( taxonomy ) {
		let options = [];
		if ( taxonomy.hasResolved ) {
			/* Iterate over the supplied taxonomy values to return an array of labels  */
			taxonomy.itemArray.forEach( ( item ) => {
				options.push( { label: item.name, value: item.id } )
			});
		}
		return options;
	}		

	//console.log( preacherArray() );

	return (
		<>
			<InspectorControls group="styles">
				<PanelColorSettings
					__experimentalIsRenderedInSidebar
					title={__("Profile Panel Colors", "blocks-for-sermon-manager")}
					colorSettings={ [
						{
							label: __( "Profile background colour", "blocks-for-sermon-manager" ),
							value: attributes.profile_background_color,
							onChange: ( new_profile_background_color ) => setAttributes( { profile_background_color : new_profile_background_color } )
						},
						{
							label: __( "Profile text colour", "blocks-for-sermon-manager" ),
							value: attributes.profile_text_color,
							onChange: ( new_profile_text_color ) => setAttributes( { profile_text_color : new_profile_text_color } )
						},
					] }
					enableAlpha
				/>
				<PanelColorSettings
					__experimentalIsRenderedInSidebar
					title={__("Sermon Count Colors", "blocks-for-sermon-manager")}
					colorSettings={ [
						{
							label: __( "Count background colour", "blocks-for-sermon-manager" ),
							value: attributes.count_background_color,
							onChange: ( new_count_background_color ) => setAttributes( { count_background_color : new_count_background_color } )
						},
						{
							label: __( "Count text colour", "blocks-for-sermon-manager" ),
							value: attributes.count_text_color,
							onChange: ( new_count_text_color ) => setAttributes( { count_text_color : new_count_text_color } )
						},
					] }
					enableAlpha
				/>
			</InspectorControls>
			
			<InspectorControls>

				<PanelBody
					title={ __( "Preachers Grid Block Configuration", "blocks-for-sermon-manager" ) }
					initialOpen={true}
				>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Photo?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_photo }
							onChange={ ( new_display_photo ) => setAttributes( { display_photo : new_display_photo } ) }
							value={ attributes.display_photo }
							help={ attributes.display_photo ? __( "Display Preacher photo", "blocks-for-sermon-manager" ) : __( "Don't display preacher photo", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					{!! ( attributes.display_photo ) &&
					<div>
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
					</div>
					}

					<PanelRow>
						<ToggleControl
							label={ __( "Display Name?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_name }
							onChange={ ( new_display_name ) => setAttributes( { display_name : new_display_name } ) }
							value={ attributes.display_name }
							help={ attributes.display_name ? __( "Display preacher name", "blocks-for-sermon-manager" ) : __( "Don't display preacher name", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Display Description?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_description }
							onChange={ ( new_display_description ) => setAttributes( { display_description : new_display_description } ) }
							value={ attributes.display_description }
							help={ attributes.display_description ? __( "Display description (if any)", "blocks-for-sermon-manager" ) : __( "Don't display description", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Display Count?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_count }
							onChange={ ( new_display_count ) => setAttributes( { display_count : new_display_count } ) }
							value={ attributes.display_count }
							help={ attributes.display_name ? __( "Display preacher sermon count", "blocks-for-sermon-manager" ) : __( "Don't display preacher sermon count", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<ToggleControl
							label={ __( "Display Pagination?", "blocks-for-sermon-manager" ) }
							checked={ ! attributes.disable_pagination }
							onChange={ ( new_disable_pagination ) => setAttributes( { disable_pagination : ! new_disable_pagination } ) }
							value={ ! attributes.disable_pagination }
							help={ attributes.disable_pagination ? __( "Don't display sermon pagination", "blocks-for-sermon-manager" ) : __( "Display sermon pagination", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
				</PanelBody>

				<PanelBody
					title={ __( "Preacher Query Settings", "blocks-for-sermon-manager" ) }
					initialOpen={true}
				>

					<PanelRow>
						<SelectControl
							label={ __( "Order By", "blocks-for-sermon-manager" ) }
							options={ [
										{ label:  __( "ID", "blocks-for-sermon-manager" ), value: "term_id" },
										{ label:  __( "Name", "blocks-for-sermon-manager" ), value: "name" },
										{ label:  __( "Sermon Count", "blocks-for-sermon-manager" ), value: "count" },
										{ label:  __( "None", "blocks-for-sermon-manager" ), value: "none" },
									  ] }
							onChange={ ( new_order_by ) => setAttributes( { order_by : new_order_by } ) }
							value={ attributes.order_by }
							help={ __( "Choose what to use to order the preacher profiles", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<SelectControl
							label={ __( "Order Direction", "blocks-for-sermon-manager" ) }
							options={ [
										{ label:  __( "Ascending", "blocks-for-sermon-manager" ), value: "ASC" },
										{ label:  __( "Descending", "blocks-for-sermon-manager" ), value: "DESC" }
									  ] }
							onChange={ ( new_order_direction ) => setAttributes( { order_direction : new_order_direction } ) }
							value={ attributes.order_direction }
							help={ __( "Choose the order direction of preacher profiles", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<NumberControl
							label={ __( "Max Preachers", "blocks-for-sermon-manager" ) }
							min={ 0 }
							max={ 500 }
							onChange={ ( new_number ) => setAttributes( { number : isNaN( parseInt( new_number ) ) ? 0 : ( parseInt( new_number ) > 0 ? parseInt( new_number ) : 0 ) } ) }
							value={ attributes.number }
							help={ __( "Preacher profiles to display (0 - all)", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<TextControl
							label={ __( "Include", "b4sm" ) }
							onChange={ ( new_include ) => setAttributes( { include : new_include } ) }
							value={ attributes.include }
							help={ __( "Comma separated preacher Id(s)", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<SelectControl
							multiple
							label={ __( "Choose preachers to include", "blocks-for-sermon-manager" ) }
							options={ labelArray( preacherTaxonomy ) }
							value={ (attributes.include).split( "," ) }
							onChange={ ( new_ids ) => setAttributes( { include : new_ids.toString() } ) }
							help={ __( "Use 'ctrl' key to select multiple preachers", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					<PanelRow>
						<TextControl
							label={ __( "Exclude", "b4sm" ) }
							onChange={ ( new_exclude ) => setAttributes( { exclude : new_exclude } ) }
							value={ attributes.exclude }
							help={ __( "Comma separated preacher Id(s)", "b4sm" ) }
						/>
					</PanelRow>
					<PanelRow>
						<SelectControl
							multiple
							label={ __( "Choose preachers to exclude", "blocks-for-sermon-manager" ) }
							options={ labelArray( preacherTaxonomy ) }
							value={ (attributes.exclude).split( "," ) }
							onChange={ ( new_ids ) => setAttributes( { exclude : new_ids.toString() } ) }
							help={ __( "Use 'ctrl' key to select multiple preachers", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					
				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<ServerSideRender
					block="b4sm/b4sm-sermon-preachers-grid"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
