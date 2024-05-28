<?php

/**
 * @package WordPress
 * @subpackage shardeum
 */

get_header(); ?>



<?php

include('page-templates/setup-categories.php');

$GLOBALS['path'] = esc_url($GLOBALS['path']);
$category_title = single_cat_title('', false);


$curCat = get_queried_object();
if (!empty($curCat)) :

	$curCatName = $curCat->name;
	$curCatID = $curCat->term_id;
	$curCatSlug = $curCat->slug;

endif;
?>

<div class="wrapper gradbg3">
	<section id="tier-hero" class="blog blog-category-header">
		<div class="max-wrap pad-wrap">
			<header>
				<?php if (!empty($category_title)) : ?>
					<h1><?php echo $category_title ?></h1>
				<?php endif; ?>
			</header>
		</div>
	</section>
	
	<section id="blog-landing" class="category blog-landling-listing">
		<div class="max-wrap max-16">

			<!-- begin header -->

			<?php include('page-templates/news-header.php'); ?>

			<!-- end header -->

			<!-- begin grid -->

			<?php

			// query posts
			if (isset($curCatID) && !empty($curCatID)) :
				$args = array(
					'posts_per_page'	=> -1,
					'category'			=> $curCatID,
					'orderby'			=> 'date',
				);

				$posts = get_posts($args);

			?>

				<div class="mt-50 max-wrap max-14 category-accordion">
					<?php include('page-templates/accordtion.php'); ?>
				</div>
			<?php endif; ?>
			<!-- end grid -->

		</div>
	</section>

	<!-- END THUMBS GRID -->

</div>

<!-- END GRADIENT WRAPPER -->

<?php get_footer(); ?>