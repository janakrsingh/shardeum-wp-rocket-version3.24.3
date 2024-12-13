<?php

/*
Template Name: Glossary
*/

get_header();
$banner_heading = get_field('glossary_heading');
$glossary_description = get_field('glossary_desciption');
$contact_form_shortcode = get_field('contact_form_shortcode');

?>

<section class="ebook-glossy">
    <div class="row d-flex align-items-center" style="display: flex; flex-wrap: wrap;">
        <?php if ($banner_heading || $glossary_description): ?>
            <div class="col-md-6 content-data" style="flex: 1; max-width: 50%; padding: 20px;">
                <?php if ($banner_heading):  ?>
                    <h1 class="page-head"><?php echo esc_html($banner_heading); ?></h1>
                <?php endif; ?>
                
                <?php if ($glossary_description): ?>
                  <?php echo $glossary_description; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($contact_form_shortcode):  ?>
            <div class="col-md-6 form-data" style="flex: 1; max-width: 50%; padding: 20px;">
                <?php echo do_shortcode($contact_form_shortcode); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
?>
