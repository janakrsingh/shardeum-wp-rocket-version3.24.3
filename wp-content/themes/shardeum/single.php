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
include('page-templates/post-sharing.php'); ?>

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
                <?php include('post-share-content.php'); ?>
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
    <div class="shard-contents">

        <div class="text-center">
            <h2><?php echo esc_html('Related Posts'); ?></h2>
        </div>
        <?php
            $args = array(
                'posts_per_page'    => 3,
                'orderby'           => 'date',
                'post__in'          => $rel_posts
            );
            $posts = get_posts($args);
        ?>
        <div class="news-grid mt-60 max-wrap max-14 modules mod-grid has-swipe" data-cur="0" data-total="3" data-modw="0" data-gaps="40,15,7" data-gap="0" data-max="768" data-swipe-max="768">
            <?php include('page-templates/news-grid.php'); ?>
        </div>
        <div class="slide-arrows cn mob sm">
            <div>
                <a href="#" class="back slide-arrow off"><img src="<?= $GLOBALS['path'] ?>/img/global/arrow.svg" alt="arrow back"></a>
                <a href="#" class="next slide-arrow"><img src="<?= $GLOBALS['path'] ?>/img/global/arrow.svg" alt="arrow next"></a>
            </div>
        </div>
    </div>
</section>

<!-- END RELATED -->

<?php  get_footer(); ?> 