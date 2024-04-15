<li>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo get_permalink(); ?>" target="_blank">
        <span class="icon fa icon-facebook"></span>
    </a>
</li>
<li>
    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" target="_blank"><span class="icon fa icon-x"></span>
    </a>
</li>
<li class="likes cn"><img src="<?=  esc_url($GLOBALS['path']); ?>/img/blog/likes-heart.svg" alt="" class="heart">
    <?php echo do_shortcode('[posts_like_dislike id="' . $post->ID . '"]'); ?>
</li>