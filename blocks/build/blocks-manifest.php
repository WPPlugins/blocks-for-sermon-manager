<?php
// This file is generated. Do not modify it manually.
return array(
	'b4sm-display-images' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-display-images',
		'version' => '0.1.0',
		'title' => 'Image grid of Sermon Series or Preachers',
		'category' => 'sermon-manager-shortcodes',
		'icon' => 'megaphone',
		'description' => 'Display an Image grid of Sermon Series or Preachers',
		'supports' => array(
			'html' => false,
			'multiple' => true,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'display' => array(
				'type' => 'string',
				'default' => 'series'
			),
			'order' => array(
				'type' => 'string',
				'default' => 'ASC'
			),
			'orderby' => array(
				'type' => 'string',
				'default' => 'name'
			),
			'size' => array(
				'type' => 'string',
				'default' => 'medium'
			),
			'hide_title' => array(
				'type' => 'boolean',
				'default' => false
			),
			'show_description' => array(
				'type' => 'boolean',
				'default' => true
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'example' => array(
			'attributes' => array(
				'display' => 'series',
				'order' => 'ASC',
				'orderby' => 'name',
				'size' => 'medium',
				'hide_title' => 'false',
				'show_description' => 'true',
				'show_empty' => 'false'
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'b4sm',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-list-sermon-podcasts' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-list-sermon-podcasts',
		'version' => '1.0.0',
		'title' => 'List Sermon Podcast sources',
		'category' => 'sermon-manager-shortcodes',
		'icon' => 'megaphone',
		'description' => 'Display a list of Podcast sources',
		'supports' => array(
			'html' => false,
			'multiple' => true,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'include' => array(
				'type' => 'string',
				'default' => 'itunes, android, overcast'
			),
			'exclude' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'example' => array(
			'attributes' => array(
				'include' => 'itunes, android, overcast',
				'exclude' => ''
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-bible-books' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-bible-books',
		'version' => '0.1.0',
		'title' => 'Sermon Bible Books field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The sermon Bible Book(s) related to a sermon',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Bible Books: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Bible Books: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-date' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-date',
		'version' => '0.1.0',
		'title' => 'Date sermon preached field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The date the sermon was preached',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Date Preached: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Date Preached: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-description' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-description',
		'version' => '0.1.0',
		'title' => 'Sermon description field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The description for the sermon',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Description: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Description: ',
				'suffix' => '',
				'show_empty' => false
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-filters' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-filters',
		'version' => '0.1.0',
		'title' => 'Sermon Filter Block for Sermon Manager',
		'category' => 'sermon-manager-shortcodes',
		'icon' => 'megaphone',
		'description' => 'Sermon Filter Block',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'hide_preachers' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_series' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_topics' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_books' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_service_types' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_dates' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-grid',
		'version' => '0.1.0',
		'title' => 'Sermon Grid for Sermon Manager',
		'category' => 'sermon-manager-new-blocks',
		'icon' => 'megaphone',
		'description' => 'Display a grid of Sermons, each in Card form',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'center',
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'sermon_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'sermon_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'meta_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'meta_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'display_preacher' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_description' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_files' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_media' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_meta' => array(
				'type' => 'boolean',
				'default' => true
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => false
			),
			'query_type' => array(
				'type' => 'string',
				'default' => 'default'
			),
			'order_by' => array(
				'type' => 'string',
				'default' => 'date_preached'
			),
			'order_direction' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'no_paging' => array(
				'type' => 'boolean',
				'default' => false
			),
			'sermons_per_page' => array(
				'type' => 'integer',
				'default' => '15'
			),
			'series_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'preacher_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'topic_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'bible_book_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'service_type_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'year' => array(
				'type' => 'string',
				'default' => ''
			),
			'month' => array(
				'type' => 'string',
				'default' => ''
			),
			'after' => array(
				'type' => 'string',
				'default' => ''
			),
			'before' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-image' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-image',
		'version' => '0.1.0',
		'title' => 'Image Block for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'Sermon Image Block',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-list',
		'version' => '0.1.0',
		'title' => 'List Sermon terms from Series, Preachers, Topics or Books',
		'category' => 'sermon-manager-shortcodes',
		'icon' => 'megaphone',
		'description' => 'Display an unordered list of terms from Series, Preachers, Topics or Books.',
		'supports' => array(
			'html' => false,
			'multiple' => true,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'display' => array(
				'type' => 'string',
				'default' => 'series'
			),
			'order' => array(
				'type' => 'string',
				'default' => 'ASC'
			),
			'orderby' => array(
				'type' => 'string',
				'default' => 'name'
			)
		),
		'example' => array(
			'attributes' => array(
				'display' => 'series',
				'order' => 'ASC',
				'orderby' => 'name'
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-media' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-media',
		'version' => '0.1.0',
		'title' => 'Media Block for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'Sermon Media Block',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-passage' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-passage',
		'version' => '0.1.0',
		'title' => 'Passage field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The bible passage(s) of a sermon',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Bible Passage: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Bible Passage: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-preacher' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-preacher',
		'version' => '0.1.0',
		'title' => 'Preacher field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The name(s) of the preacher(s) of a sermon',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Preacher: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Preacher: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-preachers-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-preachers-grid',
		'version' => '0.1.0',
		'title' => 'Sermon Preachers Grid for Sermon Manager',
		'category' => 'sermon-manager-new-blocks',
		'icon' => 'megaphone',
		'description' => 'Display a grid of preacher profiles, each in Card form',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'center',
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'profile_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'profile_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'count_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'count_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'display_photo' => array(
				'type' => 'boolean',
				'default' => true
			),
			'image_size' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'display_name' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_description' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_count' => array(
				'type' => 'boolean',
				'default' => true
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => false
			),
			'taxonomy' => array(
				'type' => 'string',
				'default' => 'wpfc_preacher'
			),
			'order_by' => array(
				'type' => 'string',
				'default' => 'date'
			),
			'order_direction' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'no_paging' => array(
				'type' => 'boolean',
				'default' => false
			),
			'number' => array(
				'type' => 'integer',
				'default' => '0'
			),
			'include' => array(
				'type' => 'string',
				'default' => ''
			),
			'exclude' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-rows' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-rows',
		'version' => '0.1.0',
		'title' => 'Sermons Rows for Sermon Manager',
		'category' => 'sermon-manager-new-blocks',
		'icon' => 'megaphone',
		'description' => 'Display a single column of Sermons, each in landscape form',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'center',
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'display_preacher' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_description' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_files' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_media' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_meta' => array(
				'type' => 'boolean',
				'default' => true
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => false
			),
			'query_type' => array(
				'type' => 'string',
				'default' => 'default'
			),
			'order_by' => array(
				'type' => 'string',
				'default' => 'date'
			),
			'order_direction' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'sermons_per_page' => array(
				'type' => 'integer',
				'default' => '15'
			),
			'series_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'preacher_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'topic_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'bible_book_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'service_type_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'year' => array(
				'type' => 'string',
				'default' => ''
			),
			'month' => array(
				'type' => 'string',
				'default' => ''
			),
			'after' => array(
				'type' => 'string',
				'default' => ''
			),
			'before' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-series' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-series',
		'version' => '0.1.0',
		'title' => 'Series title field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The title of the series that a sermon belongs to',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Series: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Series: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-series-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-series-grid',
		'version' => '0.1.0',
		'title' => 'Sermon Series Grid for Sermon Manager',
		'category' => 'sermon-manager-new-blocks',
		'icon' => 'megaphone',
		'description' => 'Display a grid of sermon series details, each in Card form',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'center',
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'series_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'series_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'count_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'count_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'display_photo' => array(
				'type' => 'boolean',
				'default' => true
			),
			'image_size' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'display_name' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_description' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_count' => array(
				'type' => 'boolean',
				'default' => true
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => false
			),
			'taxonomy' => array(
				'type' => 'string',
				'default' => 'wpfc_sermon_series'
			),
			'order_by' => array(
				'type' => 'string',
				'default' => 'date'
			),
			'order_direction' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'no_paging' => array(
				'type' => 'boolean',
				'default' => false
			),
			'number' => array(
				'type' => 'integer',
				'default' => '0'
			),
			'include' => array(
				'type' => 'string',
				'default' => ''
			),
			'exclude' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-table' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-table',
		'version' => '1.0.5',
		'title' => 'Sermon Table for Sermon Manager',
		'category' => 'sermon-manager-new-blocks',
		'icon' => 'megaphone',
		'description' => 'Display Sermons in a text table, each on a row',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'center',
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'alt_row_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'header_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'header_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'display_table_header' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_title' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_passage' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_series' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_preacher' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_date' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_topics' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_service_type' => array(
				'type' => 'boolean',
				'default' => true
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => false
			),
			'query_type' => array(
				'type' => 'string',
				'default' => 'default'
			),
			'order_by' => array(
				'type' => 'string',
				'default' => 'date_preached'
			),
			'order_direction' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'sermons_per_page' => array(
				'type' => 'integer',
				'default' => '15'
			),
			'series_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'preacher_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'topic_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'bible_book_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'service_type_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'year' => array(
				'type' => 'string',
				'default' => ''
			),
			'month' => array(
				'type' => 'string',
				'default' => ''
			),
			'after' => array(
				'type' => 'string',
				'default' => ''
			),
			'before' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-title' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-title',
		'version' => '0.1.0',
		'title' => 'Sermon title field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The title of the sermon',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'heading' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Title: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Title: ',
				'suffix' => ''
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermon-topics' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-topics',
		'version' => '0.1.0',
		'title' => 'Sermon Topics field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The sermon topics related to a sermon',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Topics: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Topics: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-sermons' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermons',
		'version' => '0.0.4',
		'title' => 'Display Sermons',
		'category' => 'sermon-manager-shortcodes',
		'icon' => 'megaphone',
		'description' => 'Display Sermons in a list or grid',
		'supports' => array(
			'html' => false,
			'multiple' => true,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'layout' => array(
				'type' => 'string',
				'default' => ''
			),
			'order' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'orderby' => array(
				'type' => 'string',
				'default' => 'date'
			),
			'group_by_month' => array(
				'type' => 'boolean',
				'default' => false
			),
			'image_size' => array(
				'type' => 'string',
				'default' => 'thumbnail'
			),
			'per_page' => array(
				'type' => 'integer',
				'default' => 10
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_filters' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_topics' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_series' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_preachers' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_books' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_dates' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hide_service_types' => array(
				'type' => 'boolean',
				'default' => false
			),
			'include' => array(
				'type' => 'string',
				'default' => ''
			),
			'exclude' => array(
				'type' => 'string',
				'default' => ''
			),
			'year' => array(
				'type' => 'string',
				'default' => ''
			),
			'month' => array(
				'type' => 'string',
				'default' => ''
			),
			'after' => array(
				'type' => 'string',
				'default' => ''
			),
			'before' => array(
				'type' => 'string',
				'default' => ''
			),
			'filter_by' => array(
				'type' => 'string',
				'default' => ''
			),
			'filter_value' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'example' => array(
			'attributes' => array(
				'layout' => '',
				'order' => 'DESC',
				'orderby' => 'date',
				'group_by_month' => false,
				'image_size' => 'thumbnail',
				'per_page' => 10,
				'hide_filters' => true,
				'hide_topics' => false,
				'hide_series' => false,
				'hide_preachers' => false,
				'hide_books' => false,
				'hide_dates' => false,
				'hide_service_types' => false,
				'disable_pagination' => false,
				'include' => '',
				'exclude' => '',
				'year' => '',
				'month' => '',
				'after' => '',
				'before' => '',
				'filter_by' => '',
				'filter_value' => ''
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-service-type' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-service-type',
		'version' => '0.1.0',
		'title' => 'Service Type field for Sermon Manager',
		'category' => 'sermon-manager-template-parts',
		'icon' => 'megaphone',
		'description' => 'The service types in which a sermon was preached',
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'default' => 'Service Type: '
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'show_empty' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Service Types: ',
				'suffix' => '',
				'show_empty' => true
			)
		),
		'usesContext' => array(
			'postType',
			'postId'
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'b4sm-single-sermon' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-single-sermon',
		'version' => '1.0.5',
		'title' => 'Single Sermon for Sermon Manager',
		'category' => 'sermon-manager-new-blocks',
		'icon' => 'megaphone',
		'description' => 'Display a single sermon',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'center',
				'wide',
				'full'
			),
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'sermon_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'sermon_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'meta_background_color' => array(
				'type' => 'string',
				'default' => 'transparent'
			),
			'meta_text_color' => array(
				'type' => 'string',
				'default' => '#303030'
			),
			'display_title' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_passage' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_description' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_media' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_files' => array(
				'type' => 'boolean',
				'default' => false
			),
			'display_details' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_series' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_preacher' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_date' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_topics' => array(
				'type' => 'boolean',
				'default' => true
			),
			'display_service_type' => array(
				'type' => 'boolean',
				'default' => true
			),
			'disable_pagination' => array(
				'type' => 'boolean',
				'default' => true
			),
			'query_type' => array(
				'type' => 'string',
				'default' => 'default'
			),
			'order_by' => array(
				'type' => 'string',
				'default' => 'date_preached'
			),
			'order_direction' => array(
				'type' => 'string',
				'default' => 'DESC'
			),
			'no_paging' => array(
				'type' => 'boolean',
				'default' => false
			),
			'sermons_per_page' => array(
				'type' => 'integer',
				'default' => '1'
			),
			'include' => array(
				'type' => 'integer',
				'default' => 0
			),
			'series_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'preacher_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'topic_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'bible_book_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'service_type_filter' => array(
				'type' => 'string',
				'default' => ''
			),
			'year' => array(
				'type' => 'string',
				'default' => ''
			),
			'month' => array(
				'type' => 'string',
				'default' => ''
			),
			'after' => array(
				'type' => 'string',
				'default' => ''
			),
			'before' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'blocks-for-sermon-manager',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
