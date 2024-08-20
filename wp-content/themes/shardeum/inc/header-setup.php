<?php 

// INIT PAGE VARS

$GLOBALS['url'] = get_home_url() . '/';
$GLOBALS['path'] = get_template_directory_uri() . '/';
$GLOBALS['pageName'] = strtolower(get_the_title());
$GLOBALS['pageName'] = str_replace('&#038;', '', $GLOBALS['pageName']);
$GLOBALS['pageName'] = str_replace('&#8217;', '', $GLOBALS['pageName']);
$GLOBALS['pageName'] = str_replace('  ', ' ', $GLOBALS['pageName']);
$GLOBALS['pageName'] = str_replace(',', '', $GLOBALS['pageName']);
$GLOBALS['pageName'] = str_replace("'", '', $GLOBALS['pageName']);
$GLOBALS['formattedName'] = str_replace(' ', '-', $GLOBALS['pageName']);
if(!is_search()){
	$parent = get_post_field( 'post_name', $post->post_parent );
	$GLOBALS['parentName'] = $parent;
}

// get template name
if($post){
	if(get_page_template_slug($post->ID) != '' && get_page_template_slug($post->ID) != 'page.php'){
		$parent = $post->post_parent;
		$GLOBALS['parentName'] = get_the_title($parent);
		$tmpTemplate = explode('page-templates/',get_page_template_slug($post->ID));
		$tmpTemplate2 = explode('.php',$tmpTemplate[1]);
		$GLOBALS['templateName'] = $tmpTemplate2[0];
	} else {
		$GLOBALS['templateName'] = 'generic';
	}
}


echo '<pre>';
print_r($GLOBALS);
echo '</pre>';

wp-die();

// custom page id adjustments
if(is_front_page()){$GLOBALS['isHome'] = true;}
if(is_search()){$GLOBALS['templateName'] = 'resources';}
if(is_single() || $GLOBALS['templateName'] == 'article' || is_category() || is_search()){
	$GLOBALS['parentName'] = 'resources'; $GLOBALS['templateName'] = 'article'; $GLOBALS['formattedName'] = 'article';
}
if(is_404()){$GLOBALS['templateName'] = 'generic'; $GLOBALS['formattedName'] = '404';}
if(is_page_template('page.php')){$GLOBALS['templateName'] = 'generic';}
if(in_array(strtolower($GLOBALS['parentName']), array('faqs','blog','news'))){$GLOBALS['parentName'] = 'resources';}

// ORGANIZE MENU

$globalPages = array();
$globalPageURLs = array();
$globalPageTrgs = array();

$subPages = array();
$subPageURLs = array();
$subPageTrgs = array();

$subSubPages = array();
$subSubPageURLs = array();
$subSubPageTrgs = array();

$subparent_id = '';
$pNum = -1;
$sNum = -1;
$ssNum = -1;

$menu_items = wp_get_nav_menu_items('Main');

if(count($menu_items)>0){
	foreach($menu_items as $menu_item){

		// Parent
		if (!$menu_item->menu_item_parent) {
			$pNum++;
			$parent_id = $menu_item->ID;
			$globalPages[$pNum] = $menu_item->title;
			$globalPageURLs[$pNum] = $menu_item->url;
			$globalPageTrgs[$pNum] = $menu_item->target;

			// set up for subnav
			$subPages[$pNum] = array();
			$sNum = -1;
		}

		// Subpage
		if ($parent_id == $menu_item->menu_item_parent){
			$sNum++;
			$subparent_id = $menu_item->ID;
			$subPages[$pNum][$sNum] = $menu_item->title;
			$subPageURLs[$pNum][$sNum] = $menu_item->url;
			$subPageTrgs[$pNum][$sNum] = $menu_item->target;
		}		

		// Sub Subpage
		if ($subparent_id == $menu_item->menu_item_parent){
			$ssNum++;
			$subSubPages[$pNum][$sNum][$ssNum] = $menu_item->title;
			$subSubPageURLs[$pNum][$sNum][$ssNum] = $menu_item->url;
			$subSubPageTrgs[$pNum][$sNum][$ssNum] = $menu_item->target;
		}
	}
}

wp_reset_postdata();

// GET GLOBAL VARS

$GLOBALS['cta'] = get_field('global_cta','option');
$GLOBALS['callouts'] = get_field('global_callouts','option');

// SET SHARING META

// default screen shot
if(!is_single()){
	$share_img = $GLOBALS['path'] . 'images/shardeum-share.jpg';

// if blog, use blog photo
} else {
	$share_img = get_the_post_thumbnail_url($post->ID, 'full');
}

if(isset($GLOBALS['isHome'])){
	$share_title = get_bloginfo('name');
} else {
	$share_title = get_the_title();
}

// description for sharing
$share_desc = '';

// use article blurb
if(is_single()){	
	$share_desc = get_the_excerpt();
} 
?> 