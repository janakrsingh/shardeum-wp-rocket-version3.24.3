<?php
/**
 * @package WordPress
 * @subpackage shardeum
 */

get_header(); 

// get active category

include('page-templates/setup-categories.php');

$GLOBALS['path'] = esc_url($GLOBALS['path']);
$curCat = get_queried_object();
if(!empty($curCat)) :

$curCatName = $curCat->name;
$curCatID = $curCat->term_id;
$curCatSlug = $curCat->slug;

endif;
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
	<div class="sdm-category-title" data-slug="<?php echo esc_html($curCatSlug); ?>">
			<h1> <?php echo esc_html( $curCatName ); ?> </h1>
	</div>
</section>



<!-- END HERO -->

<!-- SECTION: THUMBS GRID -->

<section id="blog-landing" class="category">
	<div class="max-wrap max-16">
		
		<!-- begin header -->

		<?php include('page-templates/news-header.php'); ?>

		<!-- end header -->

        <!-- begin grid -->

		<?php	
		
		// query posts
		if(isset($curCatID) && !empty($curCatID)) :
		$args = array(
			'posts_per_page'	=> -1,
			'category'			=> $curCatID,
			'orderby'			=> 'date',
		);
		
		$posts = get_posts($args);

		?>

        <div class="news-grid mt-50 max-wrap max-14">
			<?php include('page-templates/news-grid.php'); ?>
        </div>
		<?php endif; ?>
        <!-- end grid -->

	</div>
</section>

<!-- END THUMBS GRID -->

</div>

<!-- END GRADIENT WRAPPER -->

<?php get_footer(); ?>