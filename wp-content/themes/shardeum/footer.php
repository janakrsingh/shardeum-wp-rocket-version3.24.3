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
			<div class="logo-main"><img src="<?php echo esc_url($shardeum_footer_logo) ?>" alt="Shardeum"></div>
			<p class="big"><?php echo wp_kses_post(get_field('footer_headline', 'option')); ?></p>
			<p class="sub-heading"><?php echo wp_kses_post(get_field('footer_subheader', 'option')); ?></p>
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
  const $slides = roadmap.find('.rm-slide');
  const $years = roadmap.find('.rm-year');
  const $backArrow = $('.slide-arrow.back');
  const $nextArrow = $('.slide-arrow.next');
  const $background = roadmap.find('.background');
  const $slideWrap = roadmap.find('.slide-wrap');

  const now = new Date();
  const currentQuarter = Math.floor(now.getMonth() / 3) + 1;
  const currentLabel = `${now.getFullYear()} Q${currentQuarter}`;

  let curIndex = 0;

  const rmSp = 0.6;
  const rmEaseIn = "power2.in";
  const rmEaseOut = "power2.out";
  const baseInOut = "power1.inOut";

  const rmShapeStops = [0, -300, -600, -900, -1200];
  let rmShapeNum = 0;

  $years.each(function (i) {
    const text = $(this).text().trim().toLowerCase();
    if (text.includes(currentLabel.toLowerCase())) {
      curIndex = i;
      return false;
    }
  });

  function getLabel(index) {
    return $years.eq(index).text().trim();
  }

  function parseLabel(label) {
    const match = label.match(/(\d{4})\s*Q(\d)/i);
    if (!match) return null;
    return { year: parseInt(match[1], 10), quarter: parseInt(match[2], 10) };
  }

  function compareEntries(a, b) {
    const pa = parseLabel(a);
    const pb = parseLabel(b);
    if (!pa || !pb) return 0;
    if (pa.year !== pb.year) return pa.year - pb.year;
    return pa.quarter - pb.quarter;
  }

  function showSlide(index) {
    roadmap.attr('data-cur', index);
    $slides.removeClass('on');
    $years.removeClass('on');

    $slides.filter(`[data-num="${index}"]`).addClass('on');
    $years.filter(`[data-num="${index}"]`).addClass('on');

    const current = getLabel(index);

    let hasPrev = false;
    let hasNext = false;

    $years.each(function (i) {
      const label = $(this).text().trim();
      const cmp = compareEntries(label, current);
      if (cmp < 0) hasPrev = true;
      if (cmp > 0) hasNext = true;
    });

    $backArrow.toggleClass('off', !hasPrev);
    $nextArrow.toggleClass('off', !hasNext);
  }

  showSlide(curIndex);

  $('.slide-arrow').on('click', function (e) {
    e.preventDefault();
    const isNext = $(this).hasClass('next');
    const current = getLabel(curIndex);
    let nextIndex = null;

    $years.each(function (i) {
      const label = $(this).text().trim();
      const cmp = compareEntries(label, current);
      if (isNext) {
        if (cmp > 0 && (nextIndex === null || compareEntries(label, getLabel(nextIndex)) < 0)) {
          nextIndex = i;
        }
      } else {
        if (cmp < 0 && (nextIndex === null || compareEntries(label, getLabel(nextIndex)) > 0)) {
          nextIndex = i;
        }
      }
    });

    if (nextIndex !== null) {
      const winW = window.innerWidth;
      const el = roadmap;
      const curMod = curIndex;
      const targetMod = nextIndex;
      const dir = targetMod > curMod ? 1 : -1;

      const lastEls = el.find(`.rm-year[data-num="${curMod}"], .rm-slide[data-num="${curMod}"]`);
      const nextEls = el.find(`.rm-year[data-num="${targetMod}"], .rm-slide[data-num="${targetMod}"]`);

      if (winW > 1024) {
        // 🚨 Reverse animation direction
        gsap.to(lastEls, {
          duration: rmSp,
          xPercent: dir === 1 ? 100 : -100, // Next exits RIGHT, Prev exits LEFT
          ease: rmEaseIn,
          onComplete: function () {
            lastEls.hide().removeClass('on');

            nextEls.css('display', 'flex').addClass('on');
            gsap.fromTo(
              nextEls,
              { xPercent: dir === 1 ? -100 : 100 }, // Next enters from LEFT, Prev from RIGHT
              {
                duration: rmSp,
                delay: rmSp / 2,
                xPercent: 0,
                ease: rmEaseOut
              }
            );

            curIndex = targetMod;
            showSlide(curIndex);
          }
        });
      } else {
        // Mobile scroll adjustment
        const gap = 12;
        const modW = winW - 50;
        const posX = -((modW * targetMod) + (gap * targetMod));
        gsap.to($slideWrap, { duration: 1, x: posX, ease: baseInOut });

        curIndex = targetMod;
        showSlide(curIndex);
      }

      // Background shift logic remains the same
      rmShapeNum += dir;
      if (rmShapeNum < 0) {
        rmShapeNum = rmShapeStops.length - 2;
        gsap.set($background, { x: '-50%' });
      } else if (rmShapeNum > rmShapeStops.length - 1) {
        rmShapeNum = 1;
        gsap.set($background, { x: 0 });
      }

      let rmBgPos = rmShapeStops[rmShapeNum] || 0;
      let rmBgSp = winW <= 1024 ? 1 : 1.4;
      if (winW <= 1024) rmBgPos /= 2;

      gsap.killTweensOf($background);
      gsap.to($background, { duration: rmBgSp, x: rmBgPos, ease: baseInOut });
    }
  });
});


</script>




</body>
</html>
