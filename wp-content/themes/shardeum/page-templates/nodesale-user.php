<?php

/*
Template Name: Node Sale User 
*/
get_header();
$user_detail_heading =get_field('user_detail_heading');
$user_detail_description =get_field('user_detail_description');
$contact_form_shortcode =get_field('contact_form_shortcode');
?>

<section class="ebook-glossy">
    <div class="ebook-form">
        <?php if ($user_detail_heading || $glossary_description): ?>
            <div class="content-data">
                <?php if ($user_detail_heading):  ?>
                    <h1 class="page-head"><?php echo esc_html($user_detail_heading); ?></h1>
                <?php endif; ?>
                
                <?php if ($user_detail_description): ?>
                  <?php echo $user_detail_description; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($contact_form_shortcode):  ?>
            <div class="form-data">
                <?php echo do_shortcode($contact_form_shortcode); ?>
            </div>
        <?php endif; ?>
    </div>
    </div>
</section>


<?php
get_footer();
?>
