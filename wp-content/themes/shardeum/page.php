<?php

/*
Template Name: Generic
*/

get_header(); 

// escape data 
$GLOBALS['path'] = esc_url($GLOBALS['path']);

// format title
$page_title = get_the_title();
$parent = $post->post_parent;

if($post->post_parent == 14860){
	$page_title = get_the_title($parent);
}
if($parent){
	$hasSubs = true;
}
?>

<!-- SECTION: HERO -->

<section id="tier-hero" class="basic">
	<div class="max-wrap">
        <header>
            <h1><?=$page_title?></h1>
		</header> 
	</div>
</section>

<!-- END HERO -->

<?php if($hasSubs): ?>

<!--! COMPONENT: STICKY SIDE SUBMENU -->

<?php 

$children = get_posts(array(
	'post_type' => 'page',
	'post_parent' => $parent,
	'orderby' => 'menu_order',
	'order' => 'ASC',
	'posts_per_page' => -1,
));
?>

<section id="side-module" class="start-pin dsk-only">
	<div class=" ">
        <div class="max-wrap max-14">
            <div class="side-subnav subnav">
                <ul>
					<?php foreach($children as $post): setup_postdata($post); ?>
                    <li class="<?php if(get_the_title() == $curPage){echo esc_html('selected');} ?>"><a href="<?php the_permalink(); ?>"><span class="arr"><img src="<?=$GLOBALS['path']?>img/global/arrow-blue.svg"></span><span class="txt"><?php the_title(); ?></span></a></li>				
					<?php endforeach; wp_reset_postdata(); ?>
                </ul>
            </div>
        </div>
	</div>
</section>

<!-- END SIDE SUBMENU -->

<?php endif; ?>

<!--! - SECTION: BODY -->

<section id="generic-body" class="<?php if($hasSubs){ echo esc_attr('has-sidenav '); } ?>pb-100">		
    <div class="max-wrap max-14">

		<?php if($hasSubs): ?>

		<!-- begin filter (mobile only)  -->
        <header class="filter-wrap mob">
			<div class="filter-set lt">
				<div class="filter-choice">
					<div class="menu-arrow"><img src="<?=$GLOBALS['path']?>img/global/chevron-down-blk.svg"></div>	
				</div>
				<div class="filter-options wide">
					<ul class="bdr">
						<?php foreach($children as $post): setup_postdata($post); ?>
                    	<li class="<?php if(get_the_title() == $curPage){echo esc_html('selected');} ?>"><a href="<?php the_permalink(); ?>"><span class="arr"><img src="<?=$GLOBALS['path']?>img/global/arrow-blue.svg"></span><span class="txt"><?php the_title(); ?></span></a></li>				
						<?php endforeach; wp_reset_postdata(); ?> 
					</ul>
				</div>
			</div>
		</header>

        <!-- end filter (mobile only) -->

		<?php endif; ?>

        <div class="bodycopy content-block<?php if(!$hasSubs){echo esc_html(' single');} ?>">
			<?php if($hasSubs): ?><div class="inner-wrap"><?php endif; ?>
				<?php echo apply_filters('the_content',$post->post_content); ?>
			<?php if($hasSubs): ?></div><?php endif; ?>
        </div>
    </div>
</section>
<div class="end-pin"></div>

<!-- END BODY -->

<?php  get_footer(); ?>
