<?php

/*
Template Name: Thank You
*/

get_header();
$thank_you_heading = get_field('thank_you_heading');
$thank_you_button_link = get_field('thank_you_button_link');

?>

<section class="thank-yoou">
    <div class="row d-flex align-items-center">
        <?php if ($thank_you_heading):?>
            <div class="col-md-12 content-data">
                <?php if ($thank_you_heading):  ?>
                    <h1 class="page-head"><?php echo esc_html($thank_you_heading); ?></h1>
                <?php endif; ?>
              <?php  wp_reset_query();
if (!empty($thank_you_button_link)): ?>
    <a href="<?php echo esc_url($thank_you_button_link['url']); ?>" 
       target="<?php echo !empty($thank_you_button_link['target']) ? esc_attr($thank_you_button_link['target']) : '_self'; ?>" 
       class="cta-btn split has-arr" 
       data-text=<?php echo esc_html($thank_you_button_link['title']); ?>
       data-wpel-link="external">
        <span class="cta-txt"><?php echo esc_html($thank_you_button_link['title']); ?></span>
        <span class="cta-arr">
            <span class="arr">
                <div class="arr-img">
                    <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" alt="Arrow">
                </div>
            </span>
        </span>
    </a>
<?php endif; ?>

        <?php endif; ?>

       
    </div>
</section>

<?php
get_footer();
?>
