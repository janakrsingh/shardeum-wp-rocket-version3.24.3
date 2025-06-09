<?php

/**
 * Single Post file
 *
 * @package WordPress
 * @subpackage shardeum
 */


get_header();

// get categories
include('page-templates/setup-categories.php');

// escaped data 
$GLOBALS['path'] = esc_url($GLOBALS['path']);
$GLOBALS['url']  = esc_url($GLOBALS['url']);
?>

<!-- SECTION: HERO -->

<section id="tier-hero" class="post">
	<div class="max-wrap max-16">
		<?php include('page-templates/news-featured.php'); ?>
	</div>
</section>

<div class="max-wrap pad-wrap back"><?php
									if (function_exists('yoast_breadcrumb')) {
										yoast_breadcrumb('<p id="breadcrumbs">', '</p>');
									} ?></div>
<div class="backtotop"><a href="#" class="cta-btn scroll-to" data-sec="tier-hero"> <?php echo esc_html('Back to top') ?> </a></div>


<!-- END HERO -->

<!--! - COMPONENT: SHARING -->

<?php $nl_which_place = esc_html("single");
include('page-templates/post-sharing.php');
?>

<!-- END SHARING -->

<!--! - SECTION: BODY -->

<section id="article-body" class="pb-120 has-form">
	<div class="max-wrap">

		<div class="post-sharing mob cn">
			<ul>
				<?php include('page-templates/post-share-content.php'); ?>
			</ul>
		</div>

		<div class="bodycopy content-block">
			<div class="inner-wrap">

				<?php echo apply_filters('the_content', $post->post_content); ?>
				<div>
					<?php show_popular_search_template_single_post($post->ID) ?>
				</div>
			</div>
		</div>
	</div>

	<div class="newsletter-callout bdr mob">
		<div class="img retina"><img src="<?= $GLOBALS['path'] ?>/img/global/callout-shard@2x.png" alt="The Shard"></div>
		<div class="max-wrap">
			<p class="commonh3"><?php echo  esc_html('Sign up for The Shard community newsletter'); ?></p>
			<p><?php echo esc_html('Stay updated on major developments about Shardeum.'); ?></p>
		</div>
		<div class="post-sharing side-content mt-50">
			<ul>
				<li class="title">
					<p class="commonh3">
						<?php echo esc_html('Share'); ?>
					</p>
				</li>
				<?php include('page-templates/post-share-content.php'); ?>
			</ul>
		</div>
	</div>
	<div class="end-pin"></div>
</section>

<!-- END BODY -->

<!-- SECTION: RELATED POSTS -->

<?php

// get related posts through API
$response = file_get_contents($GLOBALS['url'] . 'wp-json/yarpp/v1/related/' . $post->ID);
$response = json_decode($response);

foreach ($response as $key => $row) {
	$rel_posts[] = $row->id;
}
?>
<section id="blog-related" class="gradbg3 rounded pt-65 pb-120">
<div class="of-wrap">
		<?php
		$args = array(
			'posts_per_page'    => 3,
			'orderby'           => 'date',
			'post__in'          => $rel_posts
		);
		$posts = get_posts($args);

		$totNews = count($posts);
		$maxNews = 8; 
		if ($totNews > $maxNews) {
			$totNews = $maxNews;
		}
	
		?>
		</div>

	<div class="news-contents pad-wrap shard-contents">
		<div class="max-wrap max-14">
			<div class="text-center">
				<h2><?php echo esc_html('Related Posts'); ?></h2>
			</div>
			<div class="news-grid mt-60 mod-grid modules has-swipe" data-cur="0" data-total="<?= $totNews ?>" data-modw="0" data-gaps="40,15,15" data-gap="0" data-max="2600" data-swipe-max="1024">
				<?php
					$limit = $maxNews;
				include('page-templates/news-grid.php'); ?>
			</div>
			<div class="slide-arrows cn mob sm">
				<div>
					<a class="back slide-arrow off"><img src="<?= $GLOBALS['path'] ?>/img/global/arrow.svg" alt="arrow back"></a>
					<a class="next slide-arrow"><img src="<?= $GLOBALS['path'] ?>/img/global/arrow.svg" alt="arrow next"></a>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
	jQuery(document).ready(function ($) {
    $('#breadcrumbs > span').contents().each(function (i, el) {
        if (el.nodeType === 3) { // text node
            var trimmed = $(el).text().trim();
            if (trimmed === '»') {
                // Check if the next sibling is the breadcrumb_last span
                if ($(el).next('.breadcrumb_last').length > 0) {
                    $(el).remove();
                }
            }
        }
    });
});
</script>
<!-- END RELATED -->

<?php get_footer(); ?>