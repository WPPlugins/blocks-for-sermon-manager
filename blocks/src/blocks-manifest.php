<?php
// This file is generated. Do not modify it manually.
return array(
	'b4sm-sermon-bible-books' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-bible-books',
		'version' => '0.1.0',
		'title' => 'Sermon Bible Books field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Bible Books: ',
				'suffix' => ''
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
	'b4sm-sermon-date' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-date',
		'version' => '0.1.0',
		'title' => 'Date sermon preached field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Date Preached: ',
				'suffix' => ''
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
	'b4sm-sermon-description' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-description',
		'version' => '0.1.0',
		'title' => 'Sermon description field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Description: ',
				'suffix' => ''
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
	'b4sm-sermon-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-grid',
		'version' => '0.1.0',
		'title' => 'Sermon Grid for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			'taxonomy' => array(
				'type' => 'string',
				'default' => 'series'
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
			'display_details' => array(
				'type' => 'boolean',
				'default' => true
			)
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
	'b4sm-sermon-passage' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-passage',
		'version' => '0.1.0',
		'title' => 'Passage field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Bible Passage: ',
				'suffix' => ''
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
	'b4sm-sermon-preacher' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-preacher',
		'version' => '0.1.0',
		'title' => 'Preacher field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Preacher: ',
				'suffix' => ''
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
	'b4sm-sermon-series' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-series',
		'version' => '0.1.0',
		'title' => 'Series title for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Series: ',
				'suffix' => ''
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
	'b4sm-sermon-title' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-sermon-title',
		'version' => '0.1.0',
		'title' => 'Sermon title field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
		'textdomain' => 'b4sm',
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
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Topics: ',
				'suffix' => ''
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
	'b4sm-service-type' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-service-type',
		'version' => '0.1.0',
		'title' => 'Service Type field for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			)
		),
		'example' => array(
			'attributes' => array(
				'prefix' => 'Service Type: ',
				'suffix' => ''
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
	'b4sm-single-sermon' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'b4sm/b4sm-single-sermon',
		'version' => '0.1.0',
		'title' => 'Single Sermon for Sermon Manager',
		'category' => 'blocks-for-sermon-manager',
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
			'display_details' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'textdomain' => 'b4sm',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'script' => array(
			
		),
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
