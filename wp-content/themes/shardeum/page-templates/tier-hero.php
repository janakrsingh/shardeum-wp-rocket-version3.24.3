<div class="max-wrap max-16 pad-wrap">
    <?php
    if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<p id="breadcrumbs">', '</p>');
    } ?>
    <header>

        <?php $text = get_field('hero_title');
        if ($text != '') : ?><h3 class="h-open blk fast"><?= esc_html($text); ?></h3>
        <?php endif; ?>
        <?php $text = get_field('hero_headline');
        
        if ($text != '') : ?><h1 data-splitting="words" class="h-open"><?= wp_kses_post($text); ?></h1><?php endif; ?>
    </header>
</div>

<?php if ($hasImg) : ?>
    <div class="content-row big-rt pt-100">
        <div class="col left pad-wrap">
            <div class="inner mt-20">
                <?php 
                $text = get_field('hero_intro');
                if ($text != '') : ?><p class="h-open blk"><?= esc_html($text); ?></p><?php endif; ?>

                <?php
                $cta = get_field('hero_cta');
                $block_btns = array();
                $basic_btns = array();

                foreach ($cta as $key => $row) {
                    if ($row['type'] == 'cta') {
                        $block_btns[] = '<a href="' . esc_url($row['link']['url']) . '" target="' .  esc_attr($row['link']['target']) . '" class="cta-btn split has-arr h-open blk" data-text="' . esc_attr($row['link']['title']) . '"></a>';
                    } else {
                        $basic_btns[] = '<a href="' . esc_url($row['link']['url']) . '" target="' . esc_attr($row['link']['target']) . '" class="ul-btn">' . wp_kses_post($row['link']['title']) . '</a>';
                    }
                }

                // output block buttons

                if(!empty($block_btns))
                {
                    foreach ($block_btns as $key => $row) {
                        echo $row;
                    }
                }

                // output plain text buttons
                if (count($basic_btns) > 0) {
                    echo '<div class="link-group mt-30 h-open blk">';
                    foreach ($basic_btns as $key => $row) {
                        echo $row;
                    }
                    echo '</div>';
                }

                ?>

            </div>
        </div>
        <div class="col right">
            <div class="img-shape rounded <?php if ($GLOBALS['parentName'] == 'Community') {
                                                echo esc_attr('bluebg');
                                            } else {
                                                echo esc_attr('tanbg');
                                            } ?>">
                <div class="img-scrolltxt<?php if ($GLOBALS['parentName'] == 'Community') {
                                                echo esc_attr(' flags');
                                            } ?>">
                    <div class="scroll-mover">
                        <?php include('hero-ticker.php'); ?>
                    </div>
                </div>
                <div class="img-wrap" style="background-image: url(<?php echo esc_url(get_field('hero_image')); ?>);"></div>
            </div>
        </div>
    </div>
<?php endif; ?>