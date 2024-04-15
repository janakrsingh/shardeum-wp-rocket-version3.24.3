<?php

include('setup-categories.php');
$GLOBALS['path'] = esc_url($GLOBALS['path']);
$author_id = get_queried_object_id();
?>

<!-- WRAPPER: GRADIENT  -->

<div class="wrapper gradbg3">

	<!-- SECTION: HERO -->

	<section id="tier-hero" class="blog">
		<div class="max-wrap pad-wrap">
			<div class="text-center">
				<img src="<?php echo esc_url($GLOBALS['path']); ?>img/blog/blog-header@2x.png" alt="The Blog" class="headline">
			</div>
		</div>
	</section>

	<!-- END HERO -->

	<!-- SECTION: THUMBS GRID -->
	<section id="blog-landing-author" class="author-page">
		<div class="max-wrap max-16">

			<!-- begin header -->

			<?php include('news-header.php'); ?>

			<?php

			// include featured article on page 1
			if (get_query_var('paged') == 0) {
				$post = get_field('featured_article');
				setup_postdata($post);
				$first_post_id = get_first_post_id_by_author($author_id);
				$post = get_post($first_post_id);
				if (!$post) {
					echo '<div class="article-feature news-item news-post-not-found" data-type=""><h4>' . esc_html('Post not found') . '</h4></div>';
				} else {
					include('news-featured.php');
				}
				wp_reset_postdata();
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
				'author'            => $author_id,
				'posts_per_page'	=> $q_perpage,
				'offset'			=> $offset,
				'orderby'			=> 'date',
			);
			$posts = get_posts($args);
			if (count($posts) >= 1) : ?>

				<div class="news-grid mod-grid mt-50 max-wrap max-14">
					<?php include('news-grid.php'); ?>
				</div>

				<!-- end grid -->

				<!-- begin pagination -->

			<?php
				$args = array(
					'author'            =>  $author_id,
					'posts_per_page'	=> -1,
					'orderby'			=> 'date',

				);
				$posts = get_posts($args);
				$post_count = count($posts);

				$tot = $post_count - 1;

				$baseURL = esc_url('/blog/author/anuska/');

				include('pagination.php');
			endif;
			?>

			<!-- end pagination -->

		</div>
	</section>

	<!-- END THUMBS GRID -->

</div>

<!-- END GRADIENT WRAPPER -->