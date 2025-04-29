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

				<div class="cta-btns mt-70" style="display:no">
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
						<span class="cta-arr">
							<span class="arr">
								<div class="arr-img">
									<img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" alt="Chevron">
								</div>
							</span>
						</span>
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

	<nav class="social-links test-git">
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
<script>
	jQuery(document).ready(function($) {
    // Iterate over each .wp-block-code block
    $('.wp-block-code').each(function() {
        var $block = $(this);
        var $code = $block.find('code');  // Find the <code> inside the block

        // Create the "Copy Code" button
        var $button = $('<button class="copy-btn">Copy Code</button>');

        // Button click event to copy code
        $button.on('click', function() {
            // Copy the code content using Clipboard API
            navigator.clipboard.writeText($code.text()).then(function() {
                $button.text('Copied!');
                $button.css('background-color', '#333');
                setTimeout(function() {
                    $button.text('Copy Code');
                    $button.css('background-color', '#1d8ab3');
                }, 3000);
            }).catch(function(err) {
                console.error('Failed to copy text: ', err);
            });
        });

        // Position the button inside the <pre> block
        $block.css('position', 'relative');  // Ensure the <pre> is relative
        $block.prepend($button);  // Insert the button at the top of the code block
    });
});

</script>

<!-- END FOOTER -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<!---Quize script------>

<?php wp_footer(); ?>

</body>

</html>