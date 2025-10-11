<?php
// This file is generated. Do not modify it manually.
return array(
	'coastalynk-business-directory' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/coastalynk-business-directory',
		'version' => '0.1.0',
		'title' => 'Coastalynk Business Directory',
		'category' => 'coastalynk-category',
		'icon' => 'smiley',
		'description' => 'Coastalynk Business Directory.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'coastalynk-business-directory',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'coastalynk-directory-single-post' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/coastalynk-directory-single-post',
		'version' => '0.1.0',
		'title' => 'Coastalynk Directory Single Post Page',
		'category' => 'coastalynk-category',
		'icon' => 'smiley',
		'description' => 'Coastalynk Directory Single Post Page.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'coastalynk-directory-single-post',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'coastalynk-latest-post' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/coastalynk-latest-post',
		'version' => '0.1.0',
		'title' => 'Coastalynk Latest Post',
		'category' => 'coastalynk-category',
		'icon' => 'smiley',
		'description' => 'Coastalynk Latest Post',
		'attributes' => array(
			'listing_type' => array(
				'type' => 'string',
				'default' => ''
			),
			'post_type' => array(
				'type' => 'string',
				'default' => ''
			),
			'category' => array(
				'type' => 'string',
				'default' => ''
			),
			'limit' => array(
				'type' => 'string',
				'default' => '10'
			),
			'featured_posts' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'coastalynk-latest-post',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
