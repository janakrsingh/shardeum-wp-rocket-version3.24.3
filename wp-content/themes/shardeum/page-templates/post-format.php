<?php

// format excerpt
$excerpt = get_the_excerpt();
$excerpt = substr($excerpt, 0, 200);
$excerpt = substr($excerpt, 0, strrpos($excerpt, ' ')) . "...";

// check if type is manually set
$ptype = get_field('post_type');
if ($ptype != '' && $ptype != 'news') {
	$post_type = $ptype;
}

// otherwise check for category match
else {
	$post_type = getPostType();

	// conform category slug to basic types

	// shardeum 101
	if (in_array($post_type, array('shardeum-features'))) {
		$post_type = esc_html('shardeum101');
	}

	// tutorials
	else if (in_array($post_type, array('shardeum-tutorials'))) {
		$post_type = esc_html('tutorials');
	}

	// dapps/ecosystem
	else if (in_array($post_type, array('shardeum-ecosystem'))) {
		$post_type = esc_html('ecosystem');
	}
}
