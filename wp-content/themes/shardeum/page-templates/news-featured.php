<?php 

// get post type
include('post-format.php');

$GLOBALS['templateName'] = esc_html($GLOBALS['templateName']);
?>

<div class="article-feature news-item <?php if($GLOBALS['templateName'] == 'article'){echo esc_attr(' header');} ?>" data-type="<?= esc_attr($post_type); ?>">

    <?php if (is_single()): ?>
        <h1><?php the_title(); ?></h1>
    <?php endif; ?>

    <div class="col left thumb-photo">
        <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" style="border-radius: 20px;">
    </div>

    <div class="col right">
        <div class="news-text">
            <time><?php echo get_the_date('F j, Y'); ?></time>
            <?php echo setupCategories(); ?>
            
            <?php if (!is_single()): ?>
                <?php if($GLOBALS['templateName'] == 'article'): ?>
                    <h1><?php the_title(); ?></h1>
                <?php else: ?>
                    <h2><a href="<?php the_permalink(); ?>" class="title"><?php the_title(); ?></a></h2>
                <?php endif; ?>
            <?php endif; ?>

            <p><?= esc_html($excerpt); ?></p>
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
</div>
