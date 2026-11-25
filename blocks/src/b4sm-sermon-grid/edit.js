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
	const seriesTaxonomy = useSelect(
		select => {
		  return {
			itemArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_sermon_series' ),
			hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_sermon_series' ] )
		  }
		},
		[]
	);

	const preacherTaxonomy = useSelect(
		select => {
		  return {
			itemArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_preacher' ),
			hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_preacher' ] )
		  }
		},
		[]
	);

	const topicTaxonomy = useSelect(
		select => {
		  return {
			itemArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_sermon_topics' ),
			hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_sermon_topics' ] )
		  }
		},
		[]
	);

	const bibleBookTaxonomy = useSelect(
		select => {
		  return {
			itemArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_bible_book' ),
			hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_bible_book' ] )
		  }
		},
		[]
	);

	const serviceTypeTaxonomy = useSelect(
		select => {
		  return {
			itemArray: select( 'core' ).getEntityRecords( 'taxonomy', 'wpfc_service_type' ),
			hasResolved: select( 'core' ).hasFinishedResolution( 'getEntityRecords', [ 'taxonomy', 'wpfc_service_type' ] )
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
		options.push( { label: '--', value: '' } );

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
					title={__("Sermon Panel Colors", "blocks-for-sermon-manager")}
					colorSettings={ [
						{
							label: __( "Sermon background colour", "blocks-for-sermon-manager" ),
							value: attributes.sermon_background_color,
							onChange: ( new_sermon_background_color ) => setAttributes( { sermon_background_color : new_sermon_background_color } )
						},
						{
							label: __( "Sermon text colour", "blocks-for-sermon-manager" ),
							value: attributes.sermon_text_color,
							onChange: ( new_sermon_text_color ) => setAttributes( { sermon_text_color : new_sermon_text_color } )
						},
						{
							label: __( "Meta background colour", "blocks-for-sermon-manager" ),
							value: attributes.meta_background_color,
							onChange: ( new_meta_background_color ) => setAttributes( { meta_background_color : new_meta_background_color } )
						},
						{
							label: __( "Meta text colour", "blocks-for-sermon-manager" ),
							value: attributes.meta_text_color,
							onChange: ( new_meta_text_color ) => setAttributes( { meta_text_color : new_meta_text_color } )
						}
					] }
					enableAlpha
				/>
			</InspectorControls>
			
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Grid Block Configuration", "blocks-for-sermon-manager" ) }
					initialOpen={true}
				>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Preacher?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_preacher }
							onChange={ ( new_display_preacher ) => setAttributes( { display_preacher : new_display_preacher } ) }
							value={ attributes.display_preacher }
							help={ attributes.display_preacher ? __( "Display preacher and series", "blocks-for-sermon-manager" ) : __( "Don't display preacher or series", "blocks-for-sermon-manager" ) }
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
							label={ __( "Display Files?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_files }
							onChange={ ( new_display_files ) => setAttributes( { display_files : new_display_files } ) }
							value={ attributes.display_files }
							help={ attributes.display_files ? __( "Display attached files (if any)", "blocks-for-sermon-manager" ) : __( "Don't display attached files", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Media?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_media }
							onChange={ ( new_display_media ) => setAttributes( { display_media : new_display_media } ) }
							value={ attributes.display_media }
							help={ attributes.display_media ? __( "Display Video or Audio player", "blocks-for-sermon-manager" ) : __( "Don't display media player", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Meta?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_meta }
							onChange={ ( new_display_meta ) => setAttributes( { display_meta : new_display_meta } ) }
							value={ attributes.display_meta }
							help={ attributes.display_meta ? __( "Display sermon meta data (date, service type, passage) ", "blocks-for-sermon-manager" ) : __( "Don't sermon meta data", "blocks-for-sermon-manager" ) }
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
					title={ __( "Sermon Grid Query Settings", "blocks-for-sermon-manager" ) }
					initialOpen={true}
				>
					<PanelRow>
						<SelectControl
							label={ __( "Query Type", "blocks-for-sermon-manager" ) }
							options={ [
										{ label:  __( "Default", "blocks-for-sermon-manager" ), value: "default" },
										{ label:  __( "Custom", "blocks-for-sermon-manager" ), value: "custom" }
									  ] }
							onChange={ ( new_query_type ) => setAttributes( { query_type : new_query_type } ) }
							value={ attributes.query_type }
							help={ attributes.query_type === "default" ? __( "Use the default page/post query", "blocks-for-sermon-manager" ) : __( "Use a custom sermon query", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>

					{!! ( attributes.query_type === "custom" ) &&
					<div>
						<PanelRow>
							<SelectControl
								label={ __( "Order By", "blocks-for-sermon-manager" ) }
								options={ [
											{ label:  __( "Date Preached", "blocks-for-sermon-manager" ), value: "date_preached" },
											{ label:  __( "Date Published", "blocks-for-sermon-manager" ), value: "date_published" },
											{ label:  __( "ID", "blocks-for-sermon-manager" ), value: "id" },
											{ label:  __( "Random", "blocks-for-sermon-manager" ), value: "random" },
											{ label:  __( "Sermon title", "blocks-for-sermon-manager" ), value: "title" }
										  ] }
								onChange={ ( new_order_by ) => setAttributes( { order_by : new_order_by } ) }
								value={ attributes.order_by }
								help={ __( "Choose what to use to order the sermons", "blocks-for-sermon-manager" ) }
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
								help={ __( "Choose the direction of the order of the sermons", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>
						<PanelRow>
							<NumberControl
								label={ __( "Sermons per page", "blocks-for-sermon-manager" ) }
								min={ 0 }
								max={ 120 }
								onChange={ ( new_sermons_per_page ) => setAttributes( { sermons_per_page : isNaN( parseInt( new_sermons_per_page ) ) ? 0 : ( parseInt( new_sermons_per_page ) > 0 ? parseInt( new_sermons_per_page ) : 0 ) } ) }
								value={ attributes.sermons_per_page }
								help={ __( "Sermons to display per page (0 - use the global per page setting)", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>

						<PanelRow>
							<SelectControl
								label={ __( "Series Filter", "blocks-for-sermon-manager" ) }
								options={ labelArray( seriesTaxonomy ) }
								onChange={ ( new_series_filter ) => setAttributes( { series_filter : new_series_filter } ) }
								value={ attributes.series_filter }
								help={ __( "Limit sermon list to sermons in this series", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>
					
						<PanelRow>
							<SelectControl
								label={ __( "Preacher Filter", "blocks-for-sermon-manager" ) }
								options={ labelArray( preacherTaxonomy ) }
								onChange={ ( new_preacher_filter ) => setAttributes( { preacher_filter : new_preacher_filter } ) }
								value={ attributes.preacher_filter }
								help={ __( "Limit sermon list to sermons by this preacher", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>
						
						<PanelRow>
							<SelectControl
								label={ __( "Topic Filter", "blocks-for-sermon-manager" ) }
								options={ labelArray( topicTaxonomy ) }
								onChange={ ( new_topic_filter ) => setAttributes( { topic_filter : new_topic_filter } ) }
								value={ attributes.topic_filter }
								help={ __( "Limit sermon list to sermons by this sermon topic", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>

						<PanelRow>
							<SelectControl
								label={ __( "Bible Book Filter", "blocks-for-sermon-manager" ) }
								options={ labelArray( bibleBookTaxonomy ) }
								onChange={ ( new_bible_book_filter ) => setAttributes( { bible_book_filter : new_bible_book_filter } ) }
								value={ attributes.bible_book_filter }
								help={ __( "Limit sermon list to sermons by this Bible book", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>
						
						<PanelRow>
							<SelectControl
								label={ __( "Service Type Filter", "blocks-for-sermon-manager" ) }
								options={ labelArray( serviceTypeTaxonomy ) }
								onChange={ ( new_service_type_filter ) => setAttributes( { service_type_filter : new_service_type_filter } ) }
								value={ attributes.service_type_filter }
								help={ __( "Limit sermon list to sermons by this service type", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>

						<PanelRow>
							<SelectControl
								label={ __( "Year", "blocks-for-sermon-manager" ) }
								options={ yearOptions }
								onChange={ ( new_year ) => setAttributes( { year : new_year } ) }
								value={ attributes.year }
								help={ __( "Limit sermon list to sermons in this year", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>
						
						<PanelRow>
							<SelectControl
								label={ __( "Month", "blocks-for-sermon-manager" ) }
								options={ [
											{ label:  __( "--", "blocks-for-sermon-manager" ), value: "" },
											{ label:  __( "January", "blocks-for-sermon-manager" ), value: "1" },
											{ label:  __( "February", "blocks-for-sermon-manager" ), value: "2" },
											{ label:  __( "March", "blocks-for-sermon-manager" ), value: "3" },
											{ label:  __( "April", "blocks-for-sermon-manager" ), value: "4" },
											{ label:  __( "May", "blocks-for-sermon-manager" ), value: "5" },
											{ label:  __( "June", "blocks-for-sermon-manager" ), value: "6" },
											{ label:  __( "July", "blocks-for-sermon-manager" ), value: "7" },
											{ label:  __( "August", "blocks-for-sermon-manager" ), value: "8" },
											{ label:  __( "September", "blocks-for-sermon-manager" ), value: "9" },
											{ label:  __( "October", "blocks-for-sermon-manager" ), value: "10" },
											{ label:  __( "November", "blocks-for-sermon-manager" ), value: "11" },
											{ label:  __( "December", "blocks-for-sermon-manager" ), value: "12" }
										] }
								onChange={ ( new_month ) => setAttributes( { month : new_month } ) }
								value={ attributes.month }
								help={ __( "Limit sermon list to sermons in this month", "blocks-for-sermon-manager" ) }
							/>
						</PanelRow>

						<fieldset>
							<h2 className="blocks-base-control__label">{ __( "DATE AFTER", "blocks-for-sermon-manager" ) }</h2>
							<PanelRow>
								<Button
									isLink={true}
									onClick={ () => setOpenAfterPopup( ! openAfterPopup ) }
									variant="primary">
									{ __( "Set date", "blocks-for-sermon-manager" ) }
								</Button>
								&nbsp;
								<TextControl
									value={ attributes.after }
								/>
							</PanelRow>
							{ openAfterPopup && (
								<Popover onClose={ setOpenAfterPopup.bind( null, false )}>
									<PanelRow>
										<DatePicker
											currentDate={ attributes.after }
											onChange={ ( new_after ) => setAttributes( { after : moment( new_after ).format( 'YYYY-MM-DD' ) } ) }
											is12Hour={ true }
											help={ __( "Limit sermon list to sermons after this date", "blocks-for-sermon-manager" ) }
										/> 
									</PanelRow>
									<PanelRow>
										<Button
											isLink={true}
											onClick={ () => setOpenAfterPopup( ! openAfterPopup ) }
											variant="primary">
											{ __( "Close", "blocks-for-sermon-manager" ) }
										</Button>

										<Button
											isLink={true}
											onClick={ () => setAttributes( { after : '' } ) }
											variant="primary">
											{ __( "Clear After date", "blocks-for-sermon-manager" ) }
										</Button>
									</PanelRow>
								</Popover>
							) }
						</fieldset>

						<fieldset>
							<h2 className="blocks-base-control__label">{ __( "DATE BEFORE", "blocks-for-sermon-manager" ) }</h2>
							<PanelRow>
								<Button
									isLink={true}
									onClick={ () => setOpenBeforePopup( ! openBeforePopup ) }
									variant="primary" >
									{ __( "Set date", "blocks-for-sermon-manager" ) }
								</Button>
								&nbsp;
								<TextControl
									value={ attributes.before }
								/>
							</PanelRow>
							{ openBeforePopup && (
								<Popover onClose={ setOpenBeforePopup.bind( null, false )}>
									<PanelRow>
										<DatePicker
											currentDate={ attributes.before }
											onChange={ ( new_before ) => setAttributes( { before : moment( new_before ).format( 'YYYY-MM-DD' ) } ) }
											is12Hour={ true }
											help={ __( "Limit sermon list to sermons before this date", "blocks-for-sermon-manager" ) }
										/> 
									</PanelRow>
									<PanelRow>
										<Button
											isLink={true}
											onClick={ () => setOpenBeforePopup( ! openBeforePopup ) }
											variant="primary">
											{ __( "Close", "blocks-for-sermon-manager" ) }
										</Button>

										<Button
											isLink={true}
											onClick={ () => setAttributes( { before : '' } ) }
											variant="primary">
											{ __( "Clear Before date", "blocks-for-sermon-manager" ) }
										</Button>
									</PanelRow>
								</Popover>
							) }
						</fieldset>
					
					</div>
				}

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
