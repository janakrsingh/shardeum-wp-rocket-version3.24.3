<?php if ($hasImg) : ?>


    <div class="content-row big-rt pt-100">
        <div class="col left pad-wrap">
            <div class="inner mt-20">
                <?php 
                $osgs_hero_title = get_sub_field('osgs_hero_title');
                if(!empty($osgs_hero_title)){
                    echo "<h2>". $osgs_hero_title ."</h2>" ; 
                    }
                    $text = get_sub_field('osgs_description');
                    if ($text != '') : ?><p class="h-open blk"><?= wp_kses_post($text); ?></p><?php endif; ?>
                <?php
                $cta = get_sub_field('osgs_hero_cta');
                $block_btns = array();
                $basic_btns = array();

                foreach ($cta as $key => $row) {
                    if ($row['type'] == 'cta') {
                        $block_btns[] = '<a href="' . esc_url($row['link']['url']) . '" target="' .  esc_attr($row['link']['target']) . '" class="cta-btn split has-arr" data-text="' . esc_attr($row['link']['title']) . '"></a>';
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
            <div class="img-shape rounded">
                <img src="<?php echo esc_url(get_sub_field('osgs_hero_image')); ?>" class="img-wrap" alt="">
            </div>
        </div>
    </div>
<?php endif; ?>