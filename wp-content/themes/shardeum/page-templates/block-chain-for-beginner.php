<?php  /* Template Name: Block chain for beginner */  ?>
<?php get_header(); ?>

<section id="bcfb-tier-hero" class="events nopad pb-20 has-open">

    <div class="max-wrap max-16 pad-wrap">
        <header>
            <h1 data-splitting="words" class="h-open bcfb-main-header">
                <?php echo esc_html(get_field('hero_title'));  ?>
            </h1>
            <p>
                <?php echo esc_html(get_field('hero_intro'));  ?>
            </p>
        </header>
    </div>

</section>

<div class="bcbf-main-section">
    <div class="bcbf-main-container">
        <div class="bcbf-main-wrap">
            <div class="bcbf-module-wrapper">
                <?php
                if (have_rows('module')) {
                    $total_headings  = [];
                    $module_index = 1;
                    // If so, loop through the rows of data
                    while (have_rows('module')) : the_row();
                        $total_sub_headings  = [];
                        $bcbf_module_label = esc_html(get_sub_field('module_label'));
                        $bcbf_heading = esc_html(get_sub_field('heading'));
                        $bcbf_topics_lable = esc_html(get_sub_field('topics_lable'));
                        $bcbf_topic_hours = esc_html(get_sub_field('topic_hours'));
                        if (!empty($bcbf_heading)) {
                            echo '<div class="bcbf-module-container">';

                            $total_headings[] =  $bcbf_heading;

                            $bcbf_subheading_count = get_field('repeater_field_name');

                            if (have_rows('sub_headings')) {
                                while (have_rows('sub_headings')) {
                                    the_row();
                                    $bcbf_sub_headings = (get_sub_field('sub_headings'));
                                    $bcbf_sub_title = isset($bcbf_sub_headings['title']) ? $bcbf_sub_headings['title'] : '';


                                    if (!empty($bcbf_sub_title)) {
                                        $total_sub_headings[] =  $bcbf_sub_title;
                                    }
                                }
                            }
                            $bcbf_subheading_count = count($total_sub_headings);
                            if(!empty($bcbf_module_label)){
                                echo '<div class="module_label"> ' . $bcbf_module_label . ' ' . $module_index . ' </div>';
                            }
                            echo '<h2 id="' . sanitize_title($bcbf_heading) . '"> ' . $bcbf_heading . ' </h2>';
                            if(!empty($bcbf_subheading_count) && !empty($bcbf_topic_hours)){
                                echo '<ul class="bcbf-hour_topic">
                                        <li class="bcbf-topic bcbf-list-none bcbf-listing"> ' . $bcbf_subheading_count .' ' .$bcbf_topics_lable . '</li>
                                        <li class="bcbf-hour bcbf-listing"> ' . $bcbf_topic_hours . ' </li>
                                    </ul>';
                            }

                            if (have_rows('sub_headings')) {
                                echo '<div class="bcbf-sub-headings-container"><ul>';
                                $index = 1;
                                $hyperlink_arrow = get_template_directory_uri() . "/img/hyperlink-arrow.svg";
                                while (have_rows('sub_headings')) : the_row();

                                    $bcbf_sub_headings = get_sub_field('sub_headings');
                                    if (!empty($bcbf_sub_headings)) :
                                        $li_class = $index > 3 ? 'bcbf-hidden' : 'bcbf-visible';
                                        $link_url = $bcbf_sub_headings['url'];
                                        $link_title = $bcbf_sub_headings['title'];
                                        if (!empty($link_title)) {
                                            echo '<li class="' . $li_class . ' li-wrapper">
                                                    <a href="' . esc_url($link_url) . '" class="bcbf-sub-headings-wrapper">
                                                    <div class="bcbf-span-achort-conaitner">
                                                        <span> ' . $index . ' </span>
                                                        <p> ' . esc_html($link_title) . ' </p>
                                                    </div>
                                                    <img src="' . $hyperlink_arrow . '" class="bcbf-img"
                                                    alt="">
                                                    </a>
                                                   </li>';
                                            $index++;
                                        }
                                    endif;
                                endwhile;
                                echo '</ul>';
                                if (($index - 1)  > 3) {
                                    echo '<div class="toggle-sub-headings"> SHOW ALL TOPICS 
                                            <span class="show-all-topics"></span>
                                         </div>';
                                }
                            }
                            echo '</div></div>';
                        }
                        $module_index++;
                    endwhile;
                } else {
                    echo "outside the if";
                }

                ?>
            </div>
            <div class="bcbf-table-contents bcbf-sidebar ">
                <?php
                if (!empty($total_headings)) { ?>
                    <div class="dropdown-open">
                        <h4>Table of content <span></span></h4>
                    </div>
                    <?php 
                    echo '<ul>';
                    $hyperlink_arrow = get_template_directory_uri() . "/img/global/arrow-blue.svg";
                    foreach ($total_headings as $key => $headings) {

                        echo '<li class="li-table-contents" data-href="#'.sanitize_title($headings).'">
                                <img src="'.$hyperlink_arrow.'" class="arrow-img">
                                <a  data-href="#'.sanitize_title($headings).'"> ' . $headings  . ' </a>
                             </li>';
                    }
                    echo '</ul>';
                }
                ?>
            </div>
        </div>
        <!-- href="#' . sanitize_title($headings) . '" -->
    </div>
</div>
<style>
 
</style>


<?php get_footer(); ?>