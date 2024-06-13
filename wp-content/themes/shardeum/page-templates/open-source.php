<?php  /* Template Name: Open Source */  ?>
<?php get_header(); ?>

<?php

if (have_rows('content_blocks')) :
    // echo '<section id="tier-hero" class="events nopad pb-20 has-open" class="common-banner">';
    // If so, loop through the rows of data
    while (have_rows('content_blocks')) : the_row();

        $btn_arrow = get_stylesheet_directory_uri().'/img/global/chevron-blue.svg';
        if (get_row_layout() == 'open_source_basic_header') { ?>
            <section id="tier-hero" class="events nopad pb-20 has-open common-banner pb-100">
                <div class="max-wrap max-16 pad-wrap ">
                    <header>
                        <h3 class="h-open blk fast"><?php echo esc_html(get_sub_field('hero_title'));  ?></h3>
                        <h1 data-splitting="words" class="h-open bcfb-main-header">
                            <?php echo esc_html(get_sub_field('hero_headline'));  ?>
                        </h1>
                        <p>
                            <?php echo esc_html(get_sub_field('hero_intro'));  ?>
                        </p>
                        <a href="<?= $GLOBALS['url'] ?>/" class="cta-btn split has-arr" data-text="Join GitHub"></a>
                    </header>
                </div>
            </section>
        <?php
        }
        if (get_row_layout() == '2_column_section') {

            $section_class = esc_html(get_sub_field('section_class'));
            $section_class = isset($section_class) && !empty($section_class) ? $section_class : '';
        ?>
        
            <section class="<?php echo $section_class; ?>">
                <div class="project-management-section max-wrap max-14 ">
                    <div class="content-row big-rt pt-20">
                        <div class="col left pad-wrap">
                            <div class="inner mt-20">
                                <?php
                                $oscp_description = get_sub_field('ospm_title');
                                if ($oscp_description) {
                                    echo wp_kses_post($oscp_description);
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col right">

                            <?php
                            if (have_rows('ospm_core_principles')) :

                                while (have_rows('ospm_core_principles')) : the_row();

                                    $oscp_description = get_sub_field('ospm_description');
                            ?>
                                    <div class="col-right-container">
                                        <div class="crc-img">
                                            <?php
                                            $oscp_image = get_sub_field('ospm_image');
                                            if ($oscp_image) :
                                                echo '<img src="' . $oscp_image . '" class="evm-img" alt="" width="110px">';
                                            endif;
                                            ?>
                                        </div>
                                        <div class="crc-desc">
                                            <?php
                                            if ($oscp_description) {
                                                echo wp_kses_post($oscp_description);
                                            }

                                            ?>
                                        </div>
                                    </div>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php
        }

        if (get_row_layout() == 'contribute_section') {

        ?>
            <section class="contribute-section">
                <div class="occ max-wrap max-14 pad-wrap pt-20 pb-80 has-open ctablock">
                    <header>

                        <?php $text = get_sub_field('os_headline');
                        if ($text != '') : ?><h2><?= $text ?></h2><?php endif; ?>
                        <?php $text = get_sub_field('os_intro');
                        if ($text != '') : ?><p><?= $text ?></p><?php endif; ?>
                    </header>
                    <!-- <div class="col right occ-buckets os-buckets cn"> -->
                    <!-- <div class="connect-line" style="background-image: url(<?= $GLOBALS['path'] ?>img/developers/sphinx/testnet-line.svg);"></div> -->
                    <div class="row spaced mt-80">
                        <?php

                        $occ_cols = array('#1EFFFA', '#A4FF00', '#FF4C0F', '#FBFF1E', '#FF0098');
                        $occ_buckets = get_sub_field('os_buckets');

                        foreach ($occ_buckets as $key => $row) : ?>

                            <div class="bucket bg bdr anim" style="background-color:<?= $occ_cols[$key] ?>;">
                                <div class="top bgtexture">
                                    <h2><?php echo esc_html($row['index']); ?></h2>
                                </div>
                                <div class="bot bdr valign-l">
                                    <div class="bucket-img svg-sized"><img src="<?= esc_url($row['image']); ?>"></div>
                                    <h3><?= esc_html($row['title']); ?></h3>
                                </div>
                                <div class="bot bdr description  lt">
                                    <div class="project-repos-list">
                                        <?php echo wp_kses_post($row['desc']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php
        }
        if (get_row_layout() == 'ticker_section_block') {

        ?>
            <?php
            $ticker_color = get_sub_field('ticker_color');
            //  die;
            if (trim(get_sub_field('ticker_color')) == 'dark') {
                $darkticker = true;
            } else {
                $darkticker = false;
            }

            $hasImg = true;
            $ticker = 'flags';
            // include('open-source-tier-hero.php');
            ?>
            <div id="ticker<?php echo uniqid(); ?>" class="has-ticker plax-grp" data-plax-mov="500" data-plax-st="top top" data-ticker="0" data-tickerw="4519">
                <?php
                $ticker_data = get_sub_field('open_source_ticker_stats');

                if (!empty($ticker_data)) {
                    include('ticker.php');
                }
                ?>
            
            </div>
        <?php
        }

        if (get_row_layout() == 'project_section_block') {
        ?>
            <div class="projects-responsibilities">
                <section>
                    <div class="  pb-80 has-open played max-wrap max-14">
                        <header>
                            <?php $header_data = get_sub_field('Projects_header');

                            if (!empty($header_data)) { ?>
                                <h2 class="h-open has-br">
                                    <?php echo wp_kses_post($header_data['headline']); ?>
                                </h2>
                            <?php
                            }
                            ?>
                        <?php $section_button =  $header_data['global_cta']; ?>
                        <div class="section-btn-container">
                            <?php  foreach($section_button as $buttons) : 
                                $co_cta = $buttons['cta_btn'];
                                if(isset($buttons['cta_btn']) && !empty($buttons['cta_btn']))
                                {

                            ?>
                            <a href="<?php echo $co_cta['url']; ?>" target="<?php echo esc_attr($co_cta['target']); ?>" class="cta-btn split has-arr" data-text="<?php echo esc_attr($co_cta['title']); ?>"></a>
                                    <?php } ?>
                            <?php endforeach; ?>
                            </div>
                        </header>
                        <?php

                        $cols = array('yellow', 'orange', 'pink');
                        $buckets = get_sub_field('Projects_buckets');

                        foreach ($buckets as $key => $row) : ?>
                            <div class="callout-module-grid mt-<?php if ($key == 0) {
                                                                    echo esc_html('70');
                                                                } else {
                                                                    echo esc_html('30');
                                                                } ?> has-open ctablock">
                                <div class="col lt <?= esc_attr($cols[$key]); ?>bg bgtexture bdr anim">
                                    <div class="mod-img bucket-img svg-sized"><img src="<?= esc_url($row['image']); ?>"></div>
                                    <h3 class="bot"><?= esc_html($row['title']); ?></h3>
                                    <?php if ($row['cta'] != '') : $btn_data = $row['cta']; ?>
                                        <a href="<?= esc_attr($btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']); ?>" class="cta-btn split has-arr" data-text="<?= esc_attr($btn_data['title']); ?>"></a>
                                    <?php endif; ?>
                                </div>
                                <div class="col rt bdr">
                                    <?php foreach ($row['features'] as $key2 => $row2) : ?>
                                        <div class="text-box">
                                            <div class="inner">
                                                <p><?= wp_kses_post($row2['text']); ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <?php
                                    // add empty slot to fill row if odd amount
                                    if (count($row['features']) % 2 != 0) {
                                        echo '<div class="text-box empty"><div class="inner"></div></div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>


            <?php
        }

        if (get_row_layout() == 'roles_responsibilities_block') {
            ?>
                <section id="home-buckets" class="pb-100 has-open">
                    <div class="max-wrap max-14">
                        <div class="text-center">
                            <?php
                            $header_data = get_sub_field('buckets_header');
                            if (!empty($header_data)) {
                                include('section-header.php');
                            }
                            ?>
                        </div>

                        <div id="home-solve" class="buckets spaced mt-50 has-open" data-start="70%">
                            <?php
                            $cols = array('pink', 'green', 'aqua');
                            $buckets = get_sub_field('intro_buckets');

                            foreach ($buckets as $key => $row) : ?>
                                <div class="bucket" data-num="<?php echo esc_attr($key + 1); ?>">
                                    <div class="card-wrap">
                                        <div class="bucket-img"><img data-src="<?= esc_url($row['image']) ?>" class="lazy-load"></div>
                                        <h3><?= esc_html($row['title']); ?></h3>
                                        <p><?= esc_html($row['desc']); ?></p>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        </div>

                        <?php if (get_sub_field('section_cta') != '') : ?>
                            <div class="cta-group cn mt-50">
                                <?php
                                $cta = get_sub_field('section_cta');
                                if (!empty($cta)) {
                                    include('section-cta.php');
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        <?php

        }

        if (get_row_layout() == 'get_started_block') {
            echo '<section class="get-started-section"><div class=" ">';
            $hasImg = true;
            $ticker = 'flags';
            include('open-source-tier-hero.php');
            echo '</section></div>';
        }

        if (get_row_layout() == 'callout_section_block') {

      

        ?>
            <section class="callout-section callout-main-wrap">
                <div class="max-wrap">
                    <div class="callout-description">
                        <?php
                        $description =  get_sub_field('description');

            

                        if (!empty($description)) {
                            echo wp_kses_post($description);
                        }
                        ?>
                    </div>
                    <?php
                    $callout_section =  get_sub_field('callout_section');
                    ?>
                    <div class="callout-column-wrap">
                        <?php
                        foreach ($callout_section  as $section) :  ?>
                            <div class="callout-module bdr half valign">
                                <div class="inner">
                                    <div class="callout-img">
                                            <?php
                                            if (isset($section['image']) && !empty($section['image'])) {
                                            ?>
                                                <img src="<?= $section['image'] ?>">
                                            <?php
                                            }
                                            ?>
                                    </div>

                                    <div class="callout-text">
                                        <?php
                                        if (isset($section['heading']) && !empty($section['heading'])) {
                                        ?>
                                            <h3><?= $section['heading'] ?></h3>
                                        <?php
                                        }
                                        ?>

                                    </div>
                                    <div class="cta">
                                        <?php
                                        if (isset($section['global_cta']) && !empty($section['global_cta'])) {

                                            foreach ($section['global_cta'] as $buttons) {

                                                $co_cta  =  $buttons['cta_btn'];
                                        ?>
                                                <a href="<?php echo $co_cta['url']; ?>" target="<?php echo esc_attr($co_cta['target']); ?>" class="cta-btn split has-arr" data-text="<?php echo esc_attr($co_cta['title']); ?>"></a>
                                            <?php
                                            }
                                            ?>

                                        <?php
                                        }
                                        ?>

                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                   <?php $section_button =  get_sub_field('global_cta'); ?>

                    <div class="section-btn-container">
                    <?php  foreach($section_button as $buttons) : 
                        $co_cta = $buttons['cta_btn'];
                        if(isset($buttons['cta_btn']) && !empty($buttons['cta_btn']))
                        {

                    ?>
                    <a href="<?php echo $co_cta['url']; ?>" target="<?php echo esc_attr($co_cta['target']); ?>" class="cta-btn split has-arr" data-text="<?php echo esc_attr($co_cta['title']); ?>"></a>
                            <?php } ?>
                    <?php endforeach; ?>
                    </div>
                                
                </div>
            </section>
<?php
        }




    endwhile;

endif;

?>

<?php get_footer(); ?>