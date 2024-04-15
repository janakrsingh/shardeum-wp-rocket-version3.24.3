<?php
/*
Template Name: News
*/

get_header(); 

// get query var
$qyear = get_query_var('qyear');

$GLOBALS['path'] =  esc_url($GLOBALS['path']);
$GLOBALS['url']  =  esc_url($GLOBALS['url']);

// grab years for filter
$news_items = get_field('news_articles');
$years = array();
foreach($news_items as $key=>$row){

	$year = explode(', ', $row['date']);

	if (!in_array($year[1], $years)){
    	$years[] = $year[1]; 
	}
}
rsort($years);

// sort posts by date
$order = array();
foreach($news_items as $i => $row) {
	$dateTime = new DateTime($row['date']); 
	$post_date = $dateTime->format('U'); 
	$order[$i] = $post_date;
}
array_multisort($order , SORT_DESC, $news_items);

?>

<!-- WRAPPER: GRADIENT  -->

<div class="wrapper gradbg3">

<!-- SECTION: HERO -->

<section id="tier-hero" class="news">
	<div class="max-wrap pad-wrap">
		<div class="text-center">
            <img src="<?=$GLOBALS['path']?>img/home/news-header@2x.png" alt="Shardeum in the News" class="headline">
		</div>  
	</div>
</section>

<!-- END HERO -->

<!-- SECTION: THUMBS GRID -->

<section id="blog-landing">
	<div class="max-wrap max-16">
		
		<!-- begin header -->

		<div class="filter-wrap max-wrap max-14 text-center">
			<div class="filter-set lt">
				<div class="filter-choice">
					<p><span class="choice-text"><?php echo esc_html('Year:'); if(!empty($qyear)){echo $qyear;} else {echo esc_html('All');} ?></span></p>
					<div class="menu-arrow"><img src="<?=$GLOBALS['path']?>img/global/chevron-down-blk.svg"></div>	
				</div>
				<div class="filter-options">
					<ul class="bdr">
						<?php 
							
						// all categories
						if(!empty($qyear)): ?>
						<li><a href="<?=$GLOBALS['url']?>news/"><span class="arr"><img src="<?=$GLOBALS['path']?>img/global/arrow-blue.svg"></span><span class="txt"><?php echo esc_html('All') ?></span></a></li>
						<?php endif; ?>

						<?php

						// generate list
						foreach($years as $key=>$row){
							print '<li';
							if(!empty($qyear)){
								if($years[$key] == $qyear){
									print ' class="selected"';
								}
							}
							print '>';
							print '<a href="' . $GLOBALS['url'] . 'news/year/' . esc_attr($years[$key]) . '/">';
							print '<span class="arr"><img src="' . $GLOBALS['path'] . 'img/global/arrow-blue.svg"></span>';
							print '<span class="txt">' . esc_html($row) . '</span>';
							print '</a></li>';
						}
						
						?>
			
					</ul>
				</div>
			</div>
		</div>

		<!-- end header -->

        <!-- begin grid -->

        <div class="news-grid mod-grid mt-50 max-wrap max-14">
			<?php include('news-items.php'); ?>
        </div>

        <!-- end grid -->

	</div>
</section>

<!-- END THUMBS GRID -->

<!-- SECTION: CALLOUT -->

<section id="dev-callout" class="pb-100">
	<div class="max-wrap">
		<?php $callout_data['global_callout'] = 'Newsletter'; $size = 'full'; include('callout-module.php'); ?>
	</div>
</section>

<!-- END CALLOUT -->

</div>

<!-- END GRADIENT WRAPPER -->

<?php get_footer(); ?>