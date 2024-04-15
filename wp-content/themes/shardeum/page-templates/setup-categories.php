<?php

// post types

$GLOBALS['post_types'] = array('shardeum-partners','shardeum-news','ecosystem','shardeum-dapps','shardeum-tutorials','shardeum-features');

// get categories

function setupCategories(){
	$post_cat = get_the_category();
	$cats = array();
	foreach($post_cat as $key=>$row){		
		if($post_cat[$key]->cat_name != 'Uncategorized'){
			$cats[] = $post_cat[$key]->cat_name;
			$cat_slugs[] = $post_cat[$key]->slug;
		}
	}	
	// format for output	
	$cat_formatted = '<div class="tags">';
	foreach($cats as $key=>$row){
		$cat_formatted .= '<a href="' . esc_url($GLOBALS['url'] . 'blog/category/' . $cat_slugs[$key]) . '" class="tag" >' . esc_html($row) . '</a>';
	}
	
	$cat_formatted .= '</div>';
	return $cat_formatted;
}

function getPostType(){
	$post_cat = get_the_category();
	
	foreach($post_cat as $key=>$row){
		$slug = $post_cat[$key]->slug;		
		if(in_array($slug, $GLOBALS['post_types'])){
			return $slug;
		}
	}
}

?>