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

	function MediaDisplay( { postId } ) {
		
		const youtubeUrlToEmbed = ( urlString ) => {
			const template = ( v ) => `https://www.youtube.com/embed/${v}`;
			if (urlString && URL.canParse(urlString)) {
				const url = new URL(urlString);
				// short URL
				if (url.hostname === 'www.youtu.be' || url.hostname === 'youtu.be') {
					return template(url.pathname.startsWith('/') ? url.pathname.substring(1) : url.pathname);
				}
				// regular URL
				const v = url.searchParams.get('v');
				if ((url.hostname === 'www.youtube.com' || url.hostname === 'youtube.com') && v) {
					return template(v);
				}
			}
			return urlString;
		};

		const { record, isResolving } = useEntityRecord( 'postType', 'wpfc_sermon', postId );
		
		if ( isResolving ) {
			return 'Loading...';
		}

		if ( ( typeof record.sermon_video_url === "string" ) && ( record.sermon_video_url.length > 0 ) ) {
			if ( record.sermon_video_url.includes( 'youtube.com' ) || record.sermon_video_url.includes( 'youtu.be' ) ) {
				let embedUrl = youtubeUrlToEmbed( record.sermon_video_url );
				return <div className="wpfc-sermon-video"><iframe width="100%" height="auto" src={ youtubeUrlToEmbed( record.sermon_video_url ) }  title="YouTube video player" frameBorder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerPolicy="strict-origin-when-cross-origin" allowFullScreen></iframe></div>;
			} else {
				return <div className="wpfc-sermon-video"><video className="wpfc-sermon-video-player" width="inherit" height="auto" controls><source src={ record.sermon_video_url } />Video unsupported here</video></div>;
			}
		} else if ( ( typeof record.sermon_video_embed === "string" ) && ( record.sermon_video_embed.length > 0 ) ) {
				/* Add check for embed source (YouTube/Vimeo/...) - could use the embed blocks rather than iframes */
				return <div className="wpfc-sermon-video"><iframe width="100%" height="auto" src={ record.sermon_video_embed } ></iframe></div>;
		} else if ( ( typeof record.sermon_audio === "string" ) && ( record.sermon_audio.length > 0 ) ) {
					/* Add check for audio type (mp3=mpeg/ogg/wav), to add source tags as appropriate */
					return <div className="wpfc-sermon-audio"><audio width="inherit" height="auto" className="wpfc-sermon-player" controls><source src={ record.sermon_audio } type="audio/mpeg"/>Audio unsupported here</audio></div>;
		} else {
			return 'No audio or video available';
		}
	}
		
	return (
		<>
			<InspectorControls>

				<PanelBody
					title={ __( "Sermon Media Configuration", "blocks-for-sermon-manager" ) }
					initialOpen={true}
				>

				</PanelBody>

			</InspectorControls>


			<div { ...useBlockProps() }>
				<div className="b4sm wpfc-sermon-media">
					<MediaDisplay postId={ context.postId } />
				</div>
			</div>

		</>
	);
}
