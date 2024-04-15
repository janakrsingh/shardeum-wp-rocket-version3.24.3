
<header class="filter-wrap events max-wrap max-14">

    <?php		
	$cat_names = array();
	$cat_slugs = array();
	$cat_ids   = array();

	$GLOBALS['path'] = esc_url($GLOBALS['path']);

	$categories = get_terms( array(
		'taxonomy'   => 'event_listing_category',
		'object_ids' => null,
		'type'       => 'event_listing',
		'hide_empty' => true,
		'exclude'    => 1,
	) );

	foreach($categories as $category) {
		$cat_names[] = $category->name;
		$cat_slugs[] = $category->slug;
		$cat_ids[] = $category->term_id;
	}
	
	$curCatName = ( isset( $_GET['cat'] ) ) ? ucwords(str_replace('-', ' ', $_GET['cat'])) :'';
	$curCatNameSelected = ( isset( $_GET['cat'] ) ) ? $_GET['cat'] :'';
	?>
	<div class="filter-set lt">
		<div class="filter-choice">
		<p>
		<span class="choice-text">
		<?php echo esc_html( 'Categories:' ); ?>
			<span class="show-cat">
				<?php if(isset($curCatName)){echo esc_html($curCatName);} else {echo esc_html('All');} ?>
			</span>
		</span>
		</p>
			<div class="menu-arrow"><img src="<?=$GLOBALS['path']?>img/global/chevron-down-blk.svg"></div>	
		</div>
		<div class="filter-options">
			<ul class="bdr">
				<?php 
				// all categories
				if(!empty($curCat)): ?>
				<li><a href="<?=$GLOBALS['url']?>blog/"><span class="arr"><img src="<?=$GLOBALS['path']?>img/global/arrow-blue.svg"></span><span class="txt">
				<?php echo esc_html('All Categories');  ?></span></a></li>
				<?php endif; ?>

				<?php
				// generate list
				print '<li class="shahdev_listing_wrapper" data-id="all"> 
				<a class="shahdev_event_listing" data-id="All Events" data-slug="0">
					<span class="arr"> <img src="' . $GLOBALS['path'] . 'img/global/arrow-blue.svg"></span>
					<span class="txt">'. esc_html('All Events')  .'</span>
				</a> </li>';
				foreach($cat_names as $key=>$row){
					if(isset($curCatName)){
						if($cat_slugs[$key] == $curCatNameSelected){
							$class =  'selected';
						}else{
							$class = '';
						}
					}
					print '<li class="shahdev_listing_wrapper '. esc_attr($class) .'" data-id="'.esc_attr($cat_ids[$key]).'"';
					
					print '>';
					print '<a class="shahdev_event_listing" data-id="'.esc_attr($cat_names[$key]).'" data-slug="'. esc_attr($cat_slugs[$key]) .'">';
					print '<span class="arr"><img src="' . $GLOBALS['path'] . 'img/global/arrow-blue.svg"></span>';
					print '<span class="txt">' . esc_html($row) . '</span>';
					print '</a></li>';
				}
				?>
			</ul>
		</div>
	</div>    
</header>
