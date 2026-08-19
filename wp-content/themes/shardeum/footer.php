<?php
/**
 * @package WordPress
 * @subpackage shardeum
 */
?>

<!-- GLOBAL: FOOTER -->

<footer id="globalFooter" class="global bluebg nopad pt-120 has-form">
	<div class="max-wrap pad-wrap max-14">

		<div class="text-center">
			<?php $shardeum_footer_logo = $GLOBALS['path'] . 'img/global/logo.svg'; ?>
			<div class="logo-main"	style="display: none;"><img src="<?php echo esc_url($shardeum_footer_logo) ?>" alt="Shardeum"></div>
						<?php /* <span class="min"><?php echo get_field('hero_text', 'option'); ?></span>

			<p class="big"><?php echo wp_kses_post(get_field('footer_headline', 'option')); ?></p>
			<p class="sub-heading"><?php echo wp_kses_post(get_field('footer_subheader', 'option')); ?></p>*/ ?>
		</div>

		<div class="row spaced">
			<div class="col left">

				<?php $nl_which_place = 'footer';
				include('page-templates/newsletter-callout.php');
				?>

				<div class="legal">
					<ul>
						<li><?php echo esc_html('Copyright © Shardeum');  echo date('Y'); ?></li>
						<?php


						$menu_items = wp_get_nav_menu_items('Legal Pages');
						$menu_data = '';

						if (count($menu_items) > 0) {
							foreach ($menu_items as $key => $menu_item) {
								$menu_data .= '<li class="sp-5">|</li>';
								$menu_data .= '<li><a href="' . $menu_item->url . '" target="' . $menu_item->target . '">' . $menu_item->title . '</a></li>';
							}
						}
						echo $menu_data;

						?>
					</ul>
				</div>
			</div>

			<div class="col right footer-content">
				<nav class="footer-links">
					<?php
					// footer menu

					$menu_items = wp_get_nav_menu_items('Footer');
					$parent_id = '';
					$menu_data = '';

					if (count($menu_items) > 0) {
						foreach ($menu_items as $key => $menu_item) {

							// parent
							if ($menu_item->menu_item_parent == 0) {
								$parent_id = $menu_item->ID;

								// close last menu
								if ($key > 0) {
									$menu_data .= '</ul>';
								}

								// open new menu
								$menu_data .= '<ul>';
								$menu_data .= '<li class="title">' . $menu_item->title . '</li>';
							}

							// add subpages
							if ($parent_id == $menu_item->menu_item_parent) {
								$menu_data .= '<li><a href="' . $menu_item->url . '" target="' . $menu_item->target . '">' . $menu_item->title . '</a></li>';
							}
						}
					}
					echo $menu_data;
					?>

				</nav>

				<div class="cta-btns mt-70">
			      



				<?php
// Fetch the footer button repeater data
$footer_cta = get_field('footer_new_cta', 'option'); // Assuming this is the repeater field
$global_cta = get_field('global_cta', 'option'); // Global CTA data

if ($footer_cta) {
    foreach ($footer_cta as $btn) {
        $btn_data = null;

        // Check if the global_button field is set and not empty
        if (!empty($btn['global_button'])) {
            foreach ($global_cta as $cta) {
                // Match the global button title
                if (isset($cta['cta_btn']['title']) && $cta['cta_btn']['title'] === $btn['global_button']) {
                    $btn_data = $cta['cta_btn'];
                    break;
                }
            }
        }
        // Otherwise, use the custom link field (btn_data)
        elseif (!empty($btn['btn_data'])) {
            $btn_data = $btn['btn_data'];
        }

       

        // Render the button if $btn_data is available
        if ($btn_data && isset($btn_data['url'], $btn_data['title'], $btn_data['target'])) {
            ?>
           <div class="cta-header dsk-only">
		   <a href="<?= esc_url(url: $btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']);?>" class="cta-btn split has-arr <?php if( isset($word) && $word == true){echo esc_attr(' word');} if( isset($sa) && $sa == true){echo esc_attr(' sa');} ?>" data-text="<?= esc_attr($btn_data['title'])?>"></a>

        <!-- Displaying Title -->
        <!--<span class="cta-arr">
            <span class="arr">
                <div class="arr-img">
                    <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" alt="Chevron">
                </div>
            </span>
        </span>-->
    </a>
</div>

            <?php
        } else {
            echo '<p>No valid button data found for this entry.</p>';
        }
    }
} else {
    echo '<p>No footer CTA buttons defined.</p>';
}
?>



				</div>
			</div>
		</div>
	</div>

	<nav class="social-links">
		<ul>
			<?php
			$sm = get_field('social_media', 'option');
			foreach ($sm as $key => $row) : ?>
				<li>
					<div class="icon icon-<?= esc_attr($row['icon']); ?>"></div>
					<p class="commonh3"><?= esc_html($row['name']);  ?></p>
					<a href="<?= esc_url($row['url']);  ?>" target="_blank" rel="nofollow"></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</footer>

<!-- END FOOTER -->



<!-- Include jQuery with a fallback -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script>
    if (typeof jQuery === 'undefined') {
        document.write('<script src="<?php echo esc_url(get_template_directory_uri() . '/js/jquery.min.js'); ?>"><\/script>');
    }
</script>


<?php wp_footer(); ?>

<script>
jQuery(document).ready(function ($) {
  const roadmap = $('#home-roadmap');
  const $years = roadmap.find('.rm-year');

  const now = new Date();
  const currentQuarter = Math.floor(now.getMonth() / 3) + 1;
  const currentLabel = `${now.getFullYear()} Q${currentQuarter}`;

  // Set default
  let curIndex = 0;

  const rmSp = 0.9;
  const rmEaseIn = "power2.in";
  const rmEaseOut = "power2.out";
  const baseInOut = "power1.inOut";

  const rmShapeStops = [0, -300, -600, -900, -1200];

  // Make globals accessible for all functions
  window.rmSp = rmSp;
  window.rmEaseIn = rmEaseIn;
  window.rmEaseOut = rmEaseOut;
  window.baseInOut = baseInOut;
  window.rmShapeStops = rmShapeStops;
  window.rmShapeNum = 0;
  window.winW = window.innerWidth;

  // Determine initial slide index based on current quarter
  $years.each(function (i) {
    if ($(this).text().trim().toLowerCase().includes(currentLabel.toLowerCase())) {
      curIndex = i;
      return false;
    }
  });

  roadmap.data('cur', curIndex);
  roadmap.data('animating', false); // Ensure animating flag is initialized
  updateSlideNav(roadmap);

  // Initialize roadmap arrows (if not already called)
  initRoadmap(roadmap); // make sure this is called only once

  // Optional: update roadmap sizing on load
  updateRoadmap(roadmap);

  // Optional: Add resize handling to keep it responsive
  $(window).on('resize', function () {
    window.winW = window.innerWidth;
    updateRoadmap(roadmap);
  });
});

if (window.innerWidth <= 767) {
  document.querySelector('.social-links').style.display = 'none';
}

</script>




</body>
</html>
