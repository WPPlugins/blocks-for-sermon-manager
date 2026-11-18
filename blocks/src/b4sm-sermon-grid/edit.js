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
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Grid Block Configuration", "b4sm" ) }
					initialOpen={true}
				>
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

				<PanelBody
					title={ __( "Sermon Grid Query Settings", "b4sm" ) }
					initialOpen={true}
				>
					<PanelRow>
						<SelectControl
							label={ __( "Query Type", "b4sm" ) }
							options={ [
										{ label:  __( "Default", "b4sm" ), value: "default" },
										{ label:  __( "Custom", "b4sm" ), value: "custom" }
									  ] }
							onChange={ ( new_query_type ) => setAttributes( { query_type : new_query_type } ) }
							value={ attributes.query_type }
							help={ attributes.query_type === "default" ? __( "Use the default page/post query", "b4sm" ) : __( "Use a custom sermon query", "b4sm" ) }
						/>
					</PanelRow>

					{!! ( attributes.query_type === "custom" ) &&
					<div>
						<PanelRow>
							<SelectControl
								label={ __( "Order By", "b4sm" ) }
								options={ [
											{ label:  __( "Date Preached", "b4sm" ), value: "date_preached" },
											{ label:  __( "Date Published", "b4sm" ), value: "date_published" },
											{ label:  __( "ID", "b4sm" ), value: "id" },
											{ label:  __( "Random", "b4sm" ), value: "random" },
											{ label:  __( "Sermon title", "b4sm" ), value: "title" }
										  ] }
								onChange={ ( new_order_by ) => setAttributes( { order_by : new_order_by } ) }
								value={ attributes.order_by }
								help={ __( "Choose what to use to order the sermons", "b4sm" ) }
							/>
						</PanelRow>
						<PanelRow>
							<SelectControl
								label={ __( "Order Direction", "b4sm" ) }
								options={ [
											{ label:  __( "Ascending", "b4sm" ), value: "ASC" },
											{ label:  __( "Descending", "b4sm" ), value: "DESC" }
										  ] }
								onChange={ ( new_order_direction ) => setAttributes( { order_direction : new_order_direction } ) }
								value={ attributes.order_direction }
								help={ __( "Choose the direction of the order of the sermons", "b4sm" ) }
							/>
						</PanelRow>
						<PanelRow>
							<NumberControl
								label={ __( "Sermons per page", "b4sm" ) }
								min={ 0 }
								max={ 120 }
								onChange={ ( new_sermons_per_page ) => setAttributes( { sermons_per_page : isNaN( parseInt( new_sermons_per_page ) ) ? 0 : ( parseInt( new_sermons_per_page ) > 0 ? parseInt( new_sermons_per_page ) : 0 ) } ) }
								value={ attributes.sermons_per_page }
								help={ __( "Sermons to display per page (0 - use the global per page setting)", "b4sm" ) }
							/>
						</PanelRow>

						<PanelRow>
							<SelectControl
								label={ __( "Series Filter", "b4sm" ) }
								options={ labelArray( seriesTaxonomy ) }
								onChange={ ( new_series_filter ) => setAttributes( { series_filter : new_series_filter } ) }
								value={ attributes.series_filter }
								help={ __( "Limit sermon list to sermons in this series", "b4sm" ) }
							/>
						</PanelRow>
					
						<PanelRow>
							<SelectControl
								label={ __( "Preacher Filter", "b4sm" ) }
								options={ labelArray( preacherTaxonomy ) }
								onChange={ ( new_preacher_filter ) => setAttributes( { preacher_filter : new_preacher_filter } ) }
								value={ attributes.preacher_filter }
								help={ __( "Limit sermon list to sermons by this preacher", "b4sm" ) }
							/>
						</PanelRow>
						
						<PanelRow>
							<SelectControl
								label={ __( "Topic Filter", "b4sm" ) }
								options={ labelArray( topicTaxonomy ) }
								onChange={ ( new_topic_filter ) => setAttributes( { topic_filter : new_topic_filter } ) }
								value={ attributes.topic_filter }
								help={ __( "Limit sermon list to sermons by this sermon topic", "b4sm" ) }
							/>
						</PanelRow>

						<PanelRow>
							<SelectControl
								label={ __( "Bible Book Filter", "b4sm" ) }
								options={ labelArray( bibleBookTaxonomy ) }
								onChange={ ( new_bible_book_filter ) => setAttributes( { bible_book_filter : new_bible_book_filter } ) }
								value={ attributes.bible_book_filter }
								help={ __( "Limit sermon list to sermons by this Bible book", "b4sm" ) }
							/>
						</PanelRow>
						
						<PanelRow>
							<SelectControl
								label={ __( "Service Type Filter", "b4sm" ) }
								options={ labelArray( serviceTypeTaxonomy ) }
								onChange={ ( new_service_type_filter ) => setAttributes( { service_type_filter : new_service_type_filter } ) }
								value={ attributes.service_type_filter }
								help={ __( "Limit sermon list to sermons by this service type", "b4sm" ) }
							/>
						</PanelRow>

						<PanelRow>
							<SelectControl
								label={ __( "Year", "b4sm" ) }
								options={ yearOptions }
								onChange={ ( new_year ) => setAttributes( { year : new_year } ) }
								value={ attributes.year }
								help={ __( "Limit sermon list to sermons in this year", "b4sm" ) }
							/>
						</PanelRow>
						
						<PanelRow>
							<SelectControl
								label={ __( "Month", "b4sm" ) }
								options={ [
											{ label:  __( "--", "b4sm" ), value: "" },
											{ label:  __( "January", "b4sm" ), value: "1" },
											{ label:  __( "February", "b4sm" ), value: "2" },
											{ label:  __( "March", "b4sm" ), value: "3" },
											{ label:  __( "April", "b4sm" ), value: "4" },
											{ label:  __( "May", "b4sm" ), value: "5" },
											{ label:  __( "June", "b4sm" ), value: "6" },
											{ label:  __( "July", "b4sm" ), value: "7" },
											{ label:  __( "August", "b4sm" ), value: "8" },
											{ label:  __( "September", "b4sm" ), value: "9" },
											{ label:  __( "October", "b4sm" ), value: "10" },
											{ label:  __( "November", "b4sm" ), value: "11" },
											{ label:  __( "December", "b4sm" ), value: "12" }
										] }
								onChange={ ( new_month ) => setAttributes( { month : new_month } ) }
								value={ attributes.month }
								help={ __( "Limit sermon list to sermons in this month", "b4sm" ) }
							/>
						</PanelRow>

						<fieldset>
							<h2 className="blocks-base-control__label">{ __( "DATE AFTER", "b4sm" ) }</h2>
							<PanelRow>
								<Button
									isLink={true}
									onClick={ () => setOpenAfterPopup( ! openAfterPopup ) }
									variant="primary">
									{ __( "Set date", "b4sm" ) }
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
											help={ __( "Limit sermon list to sermons after this date", "b4sm" ) }
										/> 
									</PanelRow>
									<PanelRow>
										<Button
											isLink={true}
											onClick={ () => setOpenAfterPopup( ! openAfterPopup ) }
											variant="primary">
											{ __( "Close", "b4sm" ) }
										</Button>

										<Button
											isLink={true}
											onClick={ () => setAttributes( { after : '' } ) }
											variant="primary">
											{ __( "Clear After date", "b4sm" ) }
										</Button>
									</PanelRow>
								</Popover>
							) }
						</fieldset>

						<fieldset>
							<h2 className="blocks-base-control__label">{ __( "DATE BEFORE", "b4sm" ) }</h2>
							<PanelRow>
								<Button
									isLink={true}
									onClick={ () => setOpenBeforePopup( ! openBeforePopup ) }
									variant="primary" >
									{ __( "Set date", "b4sm" ) }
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
											help={ __( "Limit sermon list to sermons before this date", "b4sm" ) }
										/> 
									</PanelRow>
									<PanelRow>
										<Button
											isLink={true}
											onClick={ () => setOpenBeforePopup( ! openBeforePopup ) }
											variant="primary">
											{ __( "Close", "b4sm" ) }
										</Button>

										<Button
											isLink={true}
											onClick={ () => setAttributes( { before : '' } ) }
											variant="primary">
											{ __( "Clear Before date", "b4sm" ) }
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
