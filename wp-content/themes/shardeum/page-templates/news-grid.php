<?php

foreach($posts as $key=>$post):
setup_postdata($post);
// get post type
include('post-format.php');

// shorten titles
$maxchar = 60;
$titleraw = get_the_title();
if(strlen($titleraw)>$maxchar){
$title = preg_replace('/\s+?(\S+)?$/', '', substr($titleraw, 0, $maxchar)) . ' [...]';
} else {
$title = $titleraw;
}
?>
<div class="news-item module" data-type="<?=$post_type?>">
<?php include('post-img.php'); ?>
<div class="news-text">
<time><?php echo get_the_date('F j, Y'); ?></time>
<?php echo setupCategories(); ?>
<h3><a href="<?php the_permalink(); ?>" class="title"><?=$title?></a></h3>
<!--<p class="sm"><?=esc_html($excerpt)?></p>-->
</div>
<div class="news-byline">
<p class="h5"><?php echo esc_html('Written By'); ?></p>

<p class="mt0">
    <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
        <?php the_author(); ?>
    </a>
</p>


</div>
</div>

<?php

wp_reset_postdata();
endforeach;

?>