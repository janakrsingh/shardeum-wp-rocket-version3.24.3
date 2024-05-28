<div class="category-item module" data-type="<?= $post_type ?>">
    <?php

    $category_id = get_queried_object_id();
    $custom_field_value = get_field('select_posts', 'category_' . $category_id);
    $subcategories = get_categories(array(
        'child_of' => $category_id,
        'hide_empty' => false
    ));
    if (!empty($subcategories)) :
    ?>
        <div class="sub-cate-container">
            <ul class="accordion">
                <?php foreach ($subcategories as $subcategory) { ?>
                    <?php
                    $subcategory_id = $subcategory->term_id;
                    $subcategory_custom_field_value = get_field('select_posts', 'category_' . $subcategory_id);
                    $post_ids_to_exclude = array();
                    if (!empty($subcategory_custom_field_value)) { ?>
                        <div class="sub-category-single-wrapper">
                            <h2 class="scsw-title">
                                <?php echo $subcategory->name; ?>
                            </h2>
                            <ul class="post-accordion">
                                <?php

                                for ($i = 0; $i < count($subcategory_custom_field_value); $i++) {
                                    $post_url = get_permalink($subcategory_custom_field_value[$i]->ID);
                                    if ($i < 3) :
                                        $post_ids_to_exclude[] = $subcategory_custom_field_value[$i]->ID; ?>
                                        <li class="pa-wrapper">
                                            <a href="<?php echo esc_url($post_url); ?>">
                                                <?php echo esc_html($subcategory_custom_field_value[$i]->post_title); ?>
                                            </a>
                                        <li>
                                        <?php
                                    endif;
                                }
                                    if (!empty($post_ids_to_exclude)) {
                                        // echo "in hte if";
                                        $args = array(
                                            'cat' => $subcategory_id,
                                            'posts_per_page' => -1,
                                            'post__not_in' => $post_ids_to_exclude,
                                            'post_status' => 'publish',
                                        );
                                        $query = new WP_Query($args);

                                        if ($query->have_posts()) {
                                            $index = 1;
                                            while ($query->have_posts()) {
                                                $query->the_post();
                                                $post_title = get_the_title();
                                                $post_url = get_permalink();
                                                $category = get_the_category();
                                                $category_name = !empty($category) ? $category[0]->name : '';
                                            ?>

                                            <li class="accordion-post-hide pa-wrapper">
                                                <a href="<?php echo esc_url($post_url); ?>">
                                                    <?php echo esc_html($post_title); ?>
                                                </a>
                                            </li>

                                            <?php $index++;
                                            } ?>
                                            <?php if (3 < count($subcategory_custom_field_value)) : ?>
                                                <div class="toggle-wrapper">
                                                    <span class="category-toggle"> </span>
                                                </div>
                                            <?php endif; ?>
                            </ul>

                                    <?php
                                    wp_reset_postdata();
                                    } else { ?>
                                        <?php if (3 < count($subcategory_custom_field_value)) : ?>
                                            <div class="toggle-wrapper">
                                                <span class="category-toggle"> </span>
                                            </div>
                                        <?php endif; ?>
                             </ul>

                             <?php
                                    }
                            } ?>
                        </div>
                        <?php
                        } else {
                        ?>

                            <?php 
                            $args = array(
                            'cat' => $subcategory_id,
                            'posts_per_page' => -1,
                            'orderby' => 'date',
                            'order' => 'DESC',
                            'post_status' => 'publish',
                            );

                            $query_check = new WP_Query($args);

                            if ($query_check->have_posts()) : ?> 
                                
                            <div class="sub-category-single-wrapper">
                                <?php $subcategory_name = get_cat_name($subcategory_id); ?>
                                
                                <h2 class="scsw-title">
                                    <?php echo $subcategory_name; ?>
                                </h2>
                                <ul class="post-accordion">
                                    <?php
                                            $args = array(
                                                'cat' => $subcategory_id,
                                                'posts_per_page' => -1,
                                                'orderby' => 'date',
                                                'order' => 'DESC',
                                                'post_status' => 'publish',
                                            );

                                            $query = new WP_Query($args);

                                            if ($query->have_posts()) {
                                                $index = 0;
                                                while ($query->have_posts()) {
                                                    $query->the_post();
                                                    $post_title = get_the_title();
                                                    $post_url = get_permalink();
                                                    $category = get_the_category();
                                                    $category_name = !empty($category) ? $category[0]->name : '';

                                                    // Output the post title, URL, and category name
                                                    if ($index < 3) : ?>

                                                        <li class="pa-wrapper">
                                                            <a href="<?php echo esc_url($post_url); ?>">
                                                                <?php echo esc_html($post_title); ?>
                                                            </a>
                                                        </li>
                                                    <?php else : ?>

                                                    <li class="accordion-post-hide pa-wrapper">

                                                        <a href="<?php echo esc_url($post_url); ?>">
                                                            <?php echo esc_html($post_title); ?>
                                                        </a>
                                                    </li>

                                                    <?php endif;
                                                    $index++;
                                                }
                                                wp_reset_postdata();
                                            }
                                    ?>
                                    <?php if ($index > 3) { ?>
                                        <div class="toggle-wrapper">
                                            <span class="category-toggle"> </span>
                                        </div>
                                    <?php } ?>
                                </ul>

                            </div>
                            <?php endif; ?>
                        <?php } ?>
                    <?php } ?>

            </ul>
        </div>

    <?php else :  ?>
        <p>
            <?php echo esc_html('There are no matches for your search.'); ?>
        </p>
    <?php endif; ?>

</div>