<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Add Color to Life' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Get simple, quick tips now and then.' ),
			dd_f( 'text', 'text', 'Text', 'Please enter a valid email address.' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Thanks! You’re signed up for simple, quick tips.' ),
		) ),
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Bringing You Helpful Resources' ),
		) ),
		'recipes' => array( 'label' => 'Recipes', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Tasty Recipes' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'View the Apple Nachos recipe' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'link', 'link', 'Link', 'Apple Nachos' ),
				dd_f( 'attr', 'data_like', 'Data Like', 'apple-nachos' ),
				dd_f( 'attr', 'aria_label_2', 'Aria Label 2', 'Like Apple Nachos' ),
				dd_f( 'text', 'link_url_2', 'Link Url 2' ),
				dd_f( 'attr', 'aria_label_3', 'Aria Label 3', 'View Apple Nachos' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Smoothie for the Family' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'modal_apple_nachos' => array( 'label' => 'Modal Apple Nachos', 'fields' => array(
			dd_f( 'attr', 'element_id', 'Element Id', 'modal-apple-nachos' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Nutrition Facts' ),
			dd_f( 'repeater', 'rows', 'Rows', array(
				dd_f( 'text', 'column', 'Column', 'Servings per container' ),
				dd_f( 'text', 'cell', 'Cell', '2' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Apple Nachos' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'text', 'Text', 'Prep time: TBD' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Ingredients' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'item', 'Item', '2 cup slices raw apples with skin' ),
			) ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Instructions' ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'textarea', 'item', 'Item', 'Wash and slice apples however you prefer.' ),
			) ),
		) ),
		'modal_sausage_veggies' => array( 'label' => 'Modal Sausage Veggies', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'One Pan Sausage & Veggies' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'text', 'Text', 'Prep time: 10 minutes' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Ingredients' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'item', 'Item', '2 mild Italian sausages' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Instructions' ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'textarea', 'item', 'Item', 'Cut sausage, sweet potato, onion, pepper, and app…' ),
			) ),
		) ),
		'savings_hacks_click_a_topic_to_o' => array( 'label' => 'Savings Hacks Click A Topic To O', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Savings Hacks' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Best Days To Shop' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'storage' => array( 'label' => 'Storage', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Food Storage Tips' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'View the Prepping Berries for Storage recipe' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'link', 'link', 'Link', 'Prepping Berries for Storage' ),
				dd_f( 'attr', 'data_like', 'Data Like', 'berries' ),
				dd_f( 'attr', 'aria_label_2', 'Aria Label 2', 'Like Prepping Berries for Storage' ),
				dd_f( 'text', 'link_url_2', 'Link Url 2' ),
				dd_f( 'attr', 'aria_label_3', 'Aria Label 3', 'View Prepping Berries for Storage' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Storage Tips' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		) ),
		'modal_berries' => array( 'label' => 'Modal Berries', 'fields' => array(
			dd_f( 'attr', 'element_id', 'Element Id', 'modal-berries' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Prepping Berries for Storage' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'item', 'Item', 'Sort berries as soon as you get home and remove a…' ),
			) ),
		) ),
		'modal_storage' => array( 'label' => 'Modal Storage', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Storage Tips' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Keep your refrigerator at 40°F or below.' ),
			) ),
		) ),
		'email_sign_up' => array( 'label' => 'Email Sign Up', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Get simple, quick tips now and then.' ),
			dd_f( 'text', 'text', 'Text', 'Recipes, money-saving ideas and food tips — strai…' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Please enter a valid email address.' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Thanks! You’re signed up for simple, quick tips.' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Recipes' ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'Recipes' ),
		) ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'text', 'text', 'Text', 'Grow · Shop · Cook · Eat' ),
		dd_f( 'text', 'heading', 'Heading', 'On This Page' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Recipes' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'heading', 'Heading', 'UF/IFAS Extension' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Find Your Local Office' ),
			) ),
		) ),
		dd_f( 'text', 'text_2', 'Text 2', '2026' ),
		dd_f( 'text', 'text_3', 'Text 3', 'University of Florida. UF/IFAS Extension is an Eq…' ),
		dd_f( 'text', 'text_4', 'Text 4', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
	);
}
