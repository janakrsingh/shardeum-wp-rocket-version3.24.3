<?php

/*
Template Name: faq's
*/

get_header();

// escape data
$GLOBALS['path'] = esc_url($GLOBALS['path']);

// format title
$page_title = get_the_title();
$parent = $post->post_parent;

if ($post->post_parent == 14860) {
    $page_title = get_the_title($parent);
}
if ($parent) {
    $hasSubs = true;
}
?>

<!-- SECTION: HERO -->
<section id="tier-hero" class="basic">
    <div class="max-wrap">
        <header>
            <h1><?= $page_title ?></h1>
            <div class="elementor-widget-container" style="margin-top: 30px;">
                <p><span><span><a href="/" data-wpel-link="internal">Home</a></span> » <span><a href="/faq/general/" data-wpel-link="internal">Faq</a></span> » <span class="breadcrumb_last" aria-current="page"><?= $page_title ?></span></span></p>
            </div>
        </header>
    </div>
</section>
<!-- END HERO -->
<?php if ($hasSubs): ?>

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
                        <?php foreach ($children as $post): setup_postdata($post); ?>
                            <li class="<?php if (get_the_title() == $curPage) {
                                            echo esc_html('selected');
                                        } ?>"><a href="<?php the_permalink(); ?>"><span class="arr"><img src="<?= $GLOBALS['path'] ?>img/global/arrow-blue.svg"></span><span class="txt"><?php the_title(); ?></span></a></li>
                        <?php endforeach;
                        wp_reset_postdata(); ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- END SIDE SUBMENU -->

<?php endif; ?>

<!--! - SECTION: BODY -->
<section id="generic-body" class="<?php if ($hasSubs) {
                                        echo esc_attr('has-sidenav ');
                                    } ?>pb-100">
    <div class="max-wrap max-14">
        <?php if ($hasSubs): ?>
            <!-- begin filter (mobile only)  -->
            <header class="filter-wrap mob">
                <div class="filter-set lt">
                    <div class="filter-choice">
                        <div class="menu-arrow"><img src="<?= $GLOBALS['path'] ?>img/global/chevron-down-blk.svg"></div>
                    </div>
                    <div class="filter-options wide">
                        <ul class="bdr">
                            <?php foreach ($children as $post): setup_postdata($post); ?>
                                <li class="<?php if (get_the_title() == $curPage) {
                                                echo esc_html('selected');
                                            } ?>"><a href="<?php the_permalink(); ?>"><span class="arr"><img src="<?= $GLOBALS['path'] ?>img/global/arrow-blue.svg"></span><span class="txt"><?php the_title(); ?></span></a></li>
                            <?php endforeach;
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
            </header>
            <!-- end filter (mobile only) -->
        <?php endif; ?>
        <div class="bodycopy <?php if ($parent == '16090') {
                                    echo 'acc';
                                } ?> content-block<?php if (!$hasSubs) {
                                                        echo esc_html(' single');
                                                    } ?>">
            <?php if ($hasSubs): ?><div class="inner-wrap"><?php endif; ?>
                <?php //echo apply_filters('the_content',$post->post_content);
                ?>
                <?php if (have_rows('faq_items')): ?>
                    <div class="faq_items">
                        <?php
                        $first = true; // Flag to check if it's the first item
                        while (have_rows('faq_items')): the_row();
                            $question = get_sub_field('question');
                            $answer = get_sub_field('answer');

                            // Generate ID by replacing spaces and special characters with underscores
                            $question_id = strtolower(str_replace(' ', '_', preg_replace('/[^A-Za-z0-9 ]/', '', $question)));
                        ?>
                            <?php if ($question): ?>
                                <!-- Add 'active' class to the first accordion header and the generated id -->
                                <h2 class="accordion-header <?php echo $first ? 'active' : ''; ?>">
                                    <a href="#<?php echo $question_id; ?>">
                                        <?php echo $question; ?>
                                        <span class="accordion-arrow"><?php //echo $first ? '&#9660;' : '&#9658;';
                                                                        ?>
                                        </span>
                                    </a>
                                </h2>
                            <?php endif; ?>

                            <?php if ($answer): ?>
                                <!-- Display the first content by default -->
                                <div id="<?php echo $question_id; ?>" class="accordion-content" style="margin-top: 30px; <?php echo $first ? 'display: block;' : 'display: none;'; ?>">
                                    <?php echo $answer; ?>
                                </div>
                            <?php endif; ?>

                        <?php
                            $first = false; // Set flag to false after the first iteration
                        endwhile; ?>
                    </div>
                <?php endif; ?>
                <?php if ($hasSubs): ?>
                </div><?php endif; ?>
        </div>
    </div>
</section>
<div class="end-pin"></div>
<?php get_footer(); ?>