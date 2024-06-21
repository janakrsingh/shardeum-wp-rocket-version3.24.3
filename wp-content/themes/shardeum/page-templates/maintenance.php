<?php  
    /* Template Name: Maintenance Page  */  
    
?>
<?php get_header(); ?>

        <section id="tier-hero" class="events nopad pb-20 has-open sd-maintenance common-banner pb-100 gradbg5">
            <div class="max-wrap max-16 pad-wrap ">
                <header>
                    <h1 data-splitting="words" class="h-open bcfb-main-header">
                        <?php 
                            $hero_headline = get_field('hero_headline'); 
                            if($hero_headline){
                                echo $hero_headline;
                            }
                        ?>
                    </h1>
                    <h3 class="h-open blk fast os-heading"><?php echo esc_html(get_field('hero_title'));  ?></h3>
                    <p class="shardeum-maintenance">
                        <?php 
                            $hero_intro = get_field('hero_intro');
                            if ($hero_intro) {
                                echo ($hero_intro);
                            }
                        ?>
                    </p>
                </header>
            </div>
        </section>

<?php get_footer(); ?>