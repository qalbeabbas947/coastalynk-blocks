<?php
// This file is generated. Do not modify it manually.
return array(
	'blog-posts-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/blog-posts-list',
		'version' => '0.1.0',
		'title' => 'Blog Posts List',
		'category' => 'coastalynk-category',
		'icon' => 'smiley',
		'description' => 'Example block scaffolded with Create Block tool.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'blog-posts-list',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'coastalynk-blocks' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/coastalynk-blocks',
		'version' => '0.1.0',
		'title' => 'Coastalynk Blocks',
		'category' => 'coastalynk-category',
		'icon' => 'smiley',
		'description' => 'Example block scaffolded with Create Block tool.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'coastalynk-blocks',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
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
		'description' => 'Example block scaffolded with Create Block tool.',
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
