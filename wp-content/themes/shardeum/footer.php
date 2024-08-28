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
			<button onclick="onClickClaim()">Claim</button>
			<div id="root"></div>
		</div>

		<div class="text-center">
			<?php $shardeum_footer_logo = $GLOBALS['path'] . 'img/global/logo.svg'; ?>
			<div class="logo-main"><img src="<?php echo esc_url($shardeum_footer_logo) ?>" alt="Shardeum"></div>
			<p class="big"><?php echo wp_kses_post(get_field('footer_headline', 'option')); ?></p>
			<p><?php echo wp_kses_post(get_field('footer_subheader', 'option')); ?></p>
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

					$cta_group = get_field('footer_cta', 'option');
					$wrapped = true;
					$tot = @count($cta_group);
					if ($tot >= 1)
					{
						include('inc/cta-group.php');
					}

					// add empty columns if needed to keep spacing					
					$r = 3 - $tot;
					for ($i = 0; $i < $r; $i++) {
						echo '<div></div>';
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<!---Quize script------>
<script>
    function onClickClaim() {
		let COLLECTION_ID ='2020';
        var banditQuest = new BanditQuestSdk(
          "c1ce392b1b4749a9ada15a72365b1837",
        );
        banditQuest.showQuestModal(COLLECTION_ID);
    }
</script>

<?php wp_footer(); ?>

</body>

</html>