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
<li class="likes cn">
    <img src="<?= esc_url($GLOBALS['path']); ?>/img/blog/likes-heart.svg" alt="" class="heart">
     <?php 
        $shardeum_pld_count  = get_post_meta( $post->ID , 'pld_like_count' );
        if(is_array($shardeum_pld_count))
        {
            if($shardeum_pld_count[0] == 0 ||  empty($shardeum_pld_count[0]) ){ ?>
                <div class="pld-like-dislike-wrap pld-template-1">
                <div class="pld-like-wrap  pld-common-wrap">
                    <a href="javascript:void(0)" class="pld-like-trigger pld-like-dislike-trigger  " title="" data-post-id="<?php echo $post->ID; ?>" data-trigger-type="like" data-restriction="cookie" data-already-liked="0">
                        <i class="fas fa-thumbs-up"></i>
                    </a>
                    <span class="pld-like-count-wrap pld-count-wrap"> 0 </span>
                </div>
            </div> <?php 
            }
            else{
                echo do_shortcode('[posts_like_dislike id="' . $post->ID . '"]');
            }
        }
     ?>
</li>