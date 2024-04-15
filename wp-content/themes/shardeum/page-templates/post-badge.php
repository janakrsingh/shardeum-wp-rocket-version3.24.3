<?php 
			
// add badge/overlay

$GLOBALS['path'] = esc_url($GLOBALS['path']);
// tutorials
if($post_type == 'tutorials'){
	print '<div class="type-tag tuts bgtexture sm"><img src="' . $GLOBALS['path'] . 'img/blog/news-type-tuts@2x.png" alt="tutorials"></div>';
}

// shardeum 101
if($post_type == 'shardeum101'){
	print '<div class="type-tag s101 bgtexture sm"><img src="' . $GLOBALS['path'] . 'img/blog/news-type-101@2x.png" alt="101"></div>';
}

// dapps/ecosystem
if($post_type == 'dapps'){print '<div class="type-tag dapps bgtexture sm"><img src="' . $GLOBALS['path'] . 'img/blog/news-type-dapps@2x.png" alt="dapps"></div>';}

// updates
if($post_type == 'updates'){print '<div class="type-tag updates bgtexture sm"><img src="' . $GLOBALS['path'] . 'img/blog/news-type-updates@2x.png" alt="updates"></div>';}

?>