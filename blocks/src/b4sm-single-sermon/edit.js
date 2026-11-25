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

	/* Calculate the year values for the year drop-down - so we don't hardcode them */
    const thisYear = (new Date()).getFullYear();
	const years = Array.from( new Array(30), ( val, index ) => thisYear - index );
	let yearOptions = [];
	yearOptions.push( { value: '', label: '--' } )
	years.forEach( ( year ) => {
		yearOptions.push( { label: year, value: year } )
	})

	/* Provide states for the pop ups used for the date selecters */
	const [openBeforePopup, setOpenBeforePopup] = useState( false );
	const [openAfterPopup, setOpenAfterPopup] = useState( false );

	/* A helper function that generates labels for an array of taxonomy values and their ids */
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
					title={ __( "Sermon Block Configuration", "b4sm" ) }
					initialOpen={true}
				>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Title?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_title }
							onChange={ ( new_display_title ) => setAttributes( { display_title : new_display_title } ) }
							value={ attributes.display_title }
							help={ attributes.display_title ? __( "Display sermon title", "blocks-for-sermon-manager" ) : __( "Don't display sermon title", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Passage?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_passage }
							onChange={ ( new_display_passage ) => setAttributes( { display_passage : new_display_passage } ) }
							value={ attributes.display_passage }
							help={ attributes.display_passage ? __( "Display sermon passage", "blocks-for-sermon-manager" ) : __( "Don't display passage", "blocks-for-sermon-manager" ) }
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
					<PanelRow>
						<ToggleControl
							label={ __( "Display Series?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_series }
							onChange={ ( new_display_series ) => setAttributes( { display_series : new_display_series } ) }
							value={ attributes.display_series }
							help={ attributes.display_series ? __( "Display series title", "blocks-for-sermon-manager" ) : __( "Don't display series title", "blocks-for-sermon-manager" ) }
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
							label={ __( "Display Sermon Date?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_date }
							onChange={ ( new_display_date ) => setAttributes( { display_date : new_display_date } ) }
							value={ attributes.display_date }
							help={ attributes.display_date ? __( "Display sermon date", "blocks-for-sermon-manager" ) : __( "Don't display sermon date", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Topics?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_topics }
							onChange={ ( new_display_topics ) => setAttributes( { display_topics : new_display_topics } ) }
							value={ attributes.display_topics }
							help={ attributes.display_topics ? __( "Display sermon topics", "blocks-for-sermon-manager" ) : __( "Don't display sermon topics", "blocks-for-sermon-manager" ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( "Display Service Type?", "blocks-for-sermon-manager" ) }
							checked={ attributes.display_service_type }
							onChange={ ( new_display_service_type ) => setAttributes( { display_service_type : new_display_service_type } ) }
							value={ attributes.display_service_type }
							help={ attributes.display_service_type ? __( "Display service type", "blocks-for-sermon-manager" ) : __( "Don't display service type", "blocks-for-sermon-manager" ) }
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
							<NumberControl
								label={ __( "Sermon ID", "blocks-for-sermon-manager" ) }
								min={ 0 }
								onChange={ ( new_include ) => setAttributes( { include : isNaN( parseInt( new_include ) ) ? 0 : ( parseInt( new_include ) > 0 ? parseInt( new_include ) : 0 ) } ) }
								value={ attributes.include }
								help={ attributes.include > 0 ? __( "Display sermon with this ID", "blocks-for-sermon-manager" ) : __( "Display first sermon from the query", "blocks-for-sermon-manager" ) }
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
					block="b4sm/b4sm-single-sermon"
					attributes={ attributes }
				/>
			</div>

		</>
	);
}
