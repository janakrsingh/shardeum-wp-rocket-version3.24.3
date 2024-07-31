<header class="filter-wrap max-wrap max-14">
	<?php

	$cat_names = array();
	$cat_slugs = array();
	$cat_ids = array();

	$categories = get_categories(array(
		'type' => 'post',
		'hide_empty' => 1,
		'exclude' => 1,
	));

	$shahdev_new_post_category = array();
	$shahdev_manually_category = [
		'blockchain-basics', 'shardeum-announcements',
		'shardeum-news', 'shardeum-ecosystem', 'shardeum-features',
		'shardeum-tutorials', 'shardeum-occ'
	];

	if ( get_the_ID() == 16083 || get_the_title() == 'Blog' || is_category() ||
		is_author() || !empty($categories) ) {
		foreach ($categories as $category) {
			if (in_array($category->slug, $shahdev_manually_category)) {
				$shahdev_new_post_category[] = $category;
			}
		}
		if (!empty($shahdev_new_post_category)) {
			usort($shahdev_new_post_category, function ($a, $b) use ($shahdev_manually_category) {
				$pos_a = array_search($a->slug, $shahdev_manually_category);
				$pos_b = array_search($b->slug, $shahdev_manually_category);
				return $pos_a - $pos_b;
			});
			$categories = $shahdev_new_post_category;
		}
	}

	foreach ($categories as $category) {
		$cat_names[] = $category->name;
		$cat_slugs[] = $category->slug;
		$cat_ids[] = $category->term_id;
	}
	?>
	<div class="filter-set lt">
		<div class="filter-choice">
			<p><span class="choice-text">
					<?php echo esc_html('Categories: ');
					if (isset($curCatName)) {
						echo esc_html($curCatName);
					} else {
						echo esc_html('All');
					} ?>
				</span></p>
			<div class="menu-arrow"><img src="<?= esc_url($GLOBALS['path']); ?>img/global/chevron-down-blk.svg"></div>
		</div>
		<div class="filter-options">
			<ul class="bdr">
				<?php
				// all categories
				if (!empty($curCat)) : ?>
					<li><a href="<?= esc_url($GLOBALS['url']) ?>blog/">
							<span class="arr">
								<img src="<?= esc_url($GLOBALS['path']); ?>img/global/arrow-blue.svg">
							</span>
							<span class="txt"><?php echo esc_html('All Categories'); ?></span>
						</a>
					</li>
				<?php endif; ?>

				<?php
				// generate list
				foreach ($cat_names as $key => $row) {
					print '<li';
					if (isset($curCatSlug)) {
						if ($cat_slugs[$key] == $curCatSlug) {
							print ' class="selected"';
						}
					}
					print '>';
					print '<a href="' . esc_url($GLOBALS['url']) . 'blog/category/' . $cat_slugs[$key] . '">';
					print '<span class="arr"><img src="' . esc_url($GLOBALS['path']) . 'img/global/arrow-blue.svg"></span>';
					print '<span class="txt">' .esc_html($row) . '</span>';
					print '</a></li>';
				}

				?>

			</ul>
		</div>
	</div>
	<div class="filter-set rt search">
		<div class="search-wrap bdr">
			<form id="search-form" name="search-form" action="<?php echo home_url('/'); ?>" method="post">
				<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" placeholder="Search" autocomplete="off" />
				<div class="loader_button_wrapper shardeum_search_loader">
					<?php echo '<img src="' . esc_url(get_template_directory_uri()) . '/img/global/wp-ajax-loader.gif" id="wp_ajax_loader"/>'; ?>
				</div>
				
				<input type="hidden" name="s_page" value="1">
				<?php if (is_author()) : ?>
					<input type="hidden" name="author" value="<?php echo get_query_var('author'); ?>">
				<?php endif; ?>
				<?php if (!is_author()) : ?>
					<input type="hidden" name="post_type" value="post">
				<?php endif; ?>
				<button type="submit"><img src="<?= esc_url($GLOBALS['path']); ?>img/blog/search-icon.svg"></button>
			</form>
		</div>

		<div id="search_auto_fill">
			<ul style="list-style: none;"></ul>
		</div>
		<div class="search-btn mob">
			<div class="open-btn"><img src="<?= esc_url($GLOBALS['path']) ?>img/blog/search-icon.svg"></div>
			<div class="close-btn"><span class="icon-close-x"></span></div>
		</div>
	</div>

</header>