<?php

/*
Template Name: Ebook and Glossary
*/

get_header();

$banner_heading = get_field('ebook_heading');
?>
<?php if($banner_heading){?>

<section class="ebook book-page">

    <div class="max-wrap pad-wrap header">
        <div class="text-center">
            <h1 class="big"><?php echo $banner_heading; ?></h1>
        </div>
    </div>
</section>
<?php }?> 

<section class="ebook-data">

   <div class="section">
    <div class="row justify-content-center">
        <?php if( have_rows('ebook_data') ):  ?>
            <?php 
            $counter = 0; // Initialize a counter for the loop
            while( have_rows('ebook_data') ): the_row(); 
                $image = get_sub_field('ebook_logo');
                $title = get_sub_field('ebook__heading');
                $description = get_sub_field('ebook_description');
                $alignment = get_sub_field('alignment');
                $ebook_link = get_sub_field('ebook_link');
                
                // Check if a target option is available
                $target = !empty($ebook_link['target']) ? $ebook_link['target'] : '_self';

                $counter++; // Increment the counter for each iteration
            ?>
            <div class="<?php echo esc_attr($alignment); ?>">
                <a href="<?php echo esc_url($ebook_link['url']); ?>" target="<?php echo esc_attr($target); ?>" class="ebook-card e-<?php echo esc_attr($alignment); ?> col-md-4 e-bookss">
                <?php if ($image): ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($title); ?>">
                <?php endif; ?>
                    <div class="e-book-cont">
                        <div class="ebook-title"><?php echo esc_html($title); ?></div>
                        <div class="ebook-description"><p><?php echo esc_html($description); ?></p></div>
                        <?php if ($counter === 1): // Show static image only for the first item ?>
                            <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/12/ebooklow.png" alt="Static Image">
                        <?php endif; ?>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No ebooks found. Please add content in the admin panel.</p>
        <?php endif; ?>
    </div>
</div>

</section>

<?php 
get_footer();
?>
