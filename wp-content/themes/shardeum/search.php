<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package WordPress
 * @subpackage shardeum
 */

get_header(); 

// esc data 
$GLOBALS['path'] = esc_url($GLOBALS['path']);

?>

<!-- WRAPPER: GRADIENT  -->

<div class="wrapper gradbg3">

<!-- SECTION: HERO -->

<section id="tier-hero" class="blog">
	<div class="max-wrap pad-wrap">
		<header>
            <img src="<?=$GLOBALS['path']?>img/blog/blog-header@2x.png" alt="The Blog" class="headline">
		</header>  
	</div>
</section>

<!-- END HERO -->

<!-- SECTION: THUMBS GRID -->

<section id="blog-landing" class="search">
	<div class="max-wrap max-16">
		
		<!-- begin header -->

		<?php include('page-templates/news-header.php'); ?>

		<!-- end header -->

        <!-- begin grid -->

        <div class="news-grid mt-50 max-wrap max-14">

		<?php	
		
		global $wp_query;
		if($wp_query->have_posts()):							
			$posts = $wp_query->get_posts();
			if(count($posts) >= 1 )
			{
				include('page-templates/setup-categories.php');
				include('page-templates/news-grid.php');
			}
			?>

			<!-- no matches -->
				
			<?php else: ?>
				<p><?php echo esc_html('There are no matches for your search.'); ?></p>
			<?php endif; ?>

        </div>

        <!-- end grid -->

	</div>
</section>

<!-- END THUMBS GRID -->

</div>

<!-- END GRADIENT WRAPPER -->

<?php get_footer(); ?>
