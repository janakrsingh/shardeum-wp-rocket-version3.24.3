<?php
/* Template Name: Blog */

get_header();

// get categories
include('setup-categories.php');
?>

<!-- WRAPPER: GRADIENT  -->

<div class="wrapper gradbg3">

	<!-- SECTION: HERO -->

	<section id="bcfb-tier-hero" class="events nopad pb-20 has-open played">

    <div class="max-wrap max-16 pad-wrap">
        <header>
            <h1  class="h-open bcfb-main-header">
				<span ><?php  the_title();?></span></h1>
            <p>
        </header>
    </div>

</section>

	<!-- END HERO -->

	<!-- SECTION: THUMBS GRID -->

	<section id="blog-landing">
		<div class="max-wrap max-16">

			<!-- begin header -->

			<?php include('news-header.php'); ?>

			<?php

			// include featured article on page 1
			if (get_query_var('paged') == 0) {
				$post = get_field('featured_article');
				if (!empty($post)) {
					setup_postdata($post);
					include('news-featured.php');
					wp_reset_postdata();
				}
			}
			?>

			<!-- end header -->

			<!-- begin grid -->

			<?php

			// setup for pagination
			$paged = get_query_var('paged');
			$perpage = 12;
			$q_perpage = $perpage;
			$offset = ($perpage * ($paged - 1));
			if ($paged == 0) {
				$paged = 1;
				$offset = 0;
			}

			// query posts
			$args = array(
				'posts_per_page'	=> $q_perpage,
				'offset'			=> $offset,
				'orderby'			=> 'date',
			);
			$posts = get_posts($args);
			if (!empty($posts)) :
			?>

				<div class="news-grid mod-grid mt-50 max-wrap max-14">
					<?php include('news-grid.php'); ?>
				</div>

				<!-- end grid -->

				<!-- begin pagination -->

			<?php

				$tot = wp_count_posts()->publish - 1;
				$baseURL = esc_url('/blog/');

				include('pagination.php');
			endif;
			?>

			<!-- end pagination -->

		</div>
	</section>

	<!-- END THUMBS GRID -->

</div>

<!-- END GRADIENT WRAPPER -->


<!-- SECTION: DISCOVER -->

<section id="blog-discover" class="gradbg3 nopad pb-120 vis has-ticker">

	<div class="of-wrap">
		<?php $ticker_data = get_field('ticker_blog');
		if (!empty($ticker_data)):
			$darkticker = true;
			include('ticker.php');
		endif;
		?>
	</div>

	<div class="shard-contents pad-wrap">
		<div class="text-center">
			<?php  $featured_headline = get_field('featured_headline'); 
				if(!empty($featured_headline)):
				printf('<h2>'. $featured_headline .'</h2>');
				endif;
			?>
		</div>

		<div class="news-grid mt-50 max-wrap max-14 modules mod-grid has-swipe" data-cur="0" data-total="3" data-modw="0" data-gaps="40,15,7" data-gap="0" data-max="768" data-swipe-max="768">

			<?php

			$featured = get_field('discover_posts');

			$args = array(
				'posts_per_page'	=> 3,
				'post__in'			=> $featured,
				'orderby'			=> 'date',
			);
			$posts = get_posts($args);
			if(count($posts) !== 0){
				include('news-grid.php');
			}

			?>

			<?php
$args = array(
    'post_type' => 'post', // or your custom post type
    'posts_per_page' => 4,
);
$posts = get_posts($args);
?>

<div class="swiper-container" style="display: none;">
  <div class="swiper-wrapper">

    <?php
    foreach ($posts as $post) :
        setup_postdata($post);

        // shorten titles
        $maxchar = 60;
        $titleraw = get_the_title();
        $title = (strlen($titleraw) > $maxchar)
            ? preg_replace('/\s+?(\S+)?$/', '', substr($titleraw, 0, $maxchar)) . ' [...]'
            : $titleraw;

        $post_type = get_post_type();
    ?>

    <div class="swiper-slide">
      <div class="news-item module" data-type="<?= $post_type ?>">
        <?php include('post-img.php'); ?>
        <div class="news-text">
          <time><?php echo get_the_date('F j, Y'); ?></time>
          <?php echo setupCategories(); ?>
          <h3><a href="<?php the_permalink(); ?>" class="title"><?= $title ?></a></h3>
        </div>
        <div class="news-byline">
          <p class="h5"><?php echo esc_html('Written By'); ?></p>
          <p class="mt0">
            <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
              <?php the_author(); ?>
            </a>
          </p>
        </div>
      </div>
    </div>

    <?php endforeach; wp_reset_postdata(); ?>

  </div>

  <!-- Swiper Controls -->
  <div class="swiper-button-next"></div>
  <div class="swiper-button-prev"></div>
  <div class="swiper-pagination"></div>
</div>
		</div>
	</div>

</section>

<!-- END DISCOVER -->

<?php get_footer(); ?>