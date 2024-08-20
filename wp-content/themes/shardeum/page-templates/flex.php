<?php
/*
Template Name: Flex
*/

get_header();
$GLOBALS['path'] = esc_url($GLOBALS['path']);

?>
<!-- SECTION: HERO -->

<section id="tier-hero" class="pb-20 has-open">
	<?php $hasImg = false;
	include('tier-hero.php'); ?>
</section>

<!-- END HERO -->

<?php

// output flex blocks
if (have_rows('flex_content_blocks')) : $i = 0;
	while (have_rows('flex_content_blocks')) : the_row();
		$i++; ?>

		<!-- section: green buckets (3 column)  -->

		<?php if (get_row_layout() == 'green_buckets') : ?>

			<section id="dev-highlights" class="has-open dropmod<?php if ($i > 0) {
																	echo esc_attr(' pt-100');
																} ?>">
				<div class="max-wrap max-14">
					<header>
						<?php
						$header_data = get_sub_field('header');
						if (!empty($header_data)) {
							include('section-header.php');
						}
						?>
					</header>

					<div class="buckets mod-grid">

						<?php

						$buckets = get_sub_field('buckets');
						foreach ($buckets as $key => $row) : ?>
							<div class="bucket rounded-sm-bdr bdr anim" data-num="<?php echo esc_attr($key + 1); ?>">
								<h4><?= esc_html($row['desc']) ?></h4>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- section: color buckets (2 column)  -->

		<?php if (get_row_layout() == 'number_buckets') : ?>

			<section id="dev-building" class="pb-20 has-open ctablock<?php if ($i > 0) {
																			echo esc_attr(' pt-100');
																		} ?>">
				<div class="max-wrap">
					<header>
						<?php
						$header_data = get_sub_field('header');
						if (!empty($header_data)) {
							include('section-header.php');
						}
						?>
					</header>
					<div class="bucket-ctas mt-80">
						<?php
						$cols = array('aqua', 'green', 'orange', 'pink');
						$buckets = get_sub_field('buckets');
						$c = -1;
						foreach ($buckets as $key => $row) : $c++;
							if ($c > 3) {
								$c = 0;
							} ?>
							<div class="bucket <?= esc_attr($cols[$c]); ?>bg bdr has-arr-xmov has-follow anim">
								<div class="top">
									<h2 class="head-anim">0<?php echo esc_html($key + 1); ?></h2>
									<div class="bucket-img svg-sized auto-sc"><img src="<?= $GLOBALS['path'] ?>img/developers/build-item<?php echo ($key + 1); ?>.svg"></div>
								</div>
								<div class="bot bdr">
									<h3><?= esc_html($row['title']); ?></h3>
									<p><?= esc_html($row['desc']); ?></p>
									<div class="arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow"></div>
								</div>
								<div class="hover-follow"></div>
								<a href="<?= esc_url($row['link']); ?>" class="full"></a>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

		<?php endif; ?>

		<!-- section: orange buckets (2 column)  -->

		<?php if (get_row_layout() == 'orange_buckets') : ?>

			<section id="home-bucket-ctas" class="nopad has-open ctablock<?php if ($i > 0) {
																				echo esc_attr(' pt-100');
																			} ?>">
				<div class="bucket-ctas is-flex nogap has-sizer" data-min="768">

					<?php

					$buckets = get_sub_field('buckets');
					foreach ($buckets as $key => $row) : ?>

						<div class="bucket-cta anim">
							<div class="inner orangebg bdr size-box has-arr-xmov">
								<div class="top">
									<h2 class="head-anim"><?= esc_html($row['title']); ?></h2>
									<div class="bucket-img svg-sized">
										<img src="<?= esc_url($row['image']); ?>">
									</div>
								</div>
								<div class="bot bdr">
									<p class="big"><?= esc_html($row['desc']); ?></p>
									<div class="arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow"></div>
								</div>
								<?php
									if (isset($row['link']['url']) && !empty($row['link']['url'])) { ?>
										<a href="<?= esc_url($row['link']['url']); ?>" target="<?= esc_attr($row['link']['target']); ?>" class="full"></a>
									<?php } else { ?>
										<a href="javascript:void(0)" class="full"></a>
								<?php } ?>
							</div>
						</div>

					<?php endforeach; ?>

				</div>
			</section>

		<?php endif; ?>





		<?php /* section: callout block */ ?>

		<?php if (get_row_layout() == 'callout_block') : ?>

			<section id="dev-callout" class="<?php if ($i > 0) {
													echo esc_attr(' pt-100');
												} ?>">
				<div class="max-wrap">
					<?php $callout_data = get_sub_field('page_callout_block');
					if (!empty($callout_data)) {
						$size = 'full';
						include('callout-module.php');
					}
					?>
				</div>
			</section>

		<?php endif; ?>

		<!-- section: list items with icon  -->

		<?php if (get_row_layout() == 'list_items_icon') : ?>

			<section id="dev-features" class="is-flex has-open ctablock<?php if ($i > 0) {
																			echo esc_attr(' pt-100');
																		} ?>">
				<div class="max-wrap max-14">
					<div class="row spaced">
						<div class="col left">
							<?php $header_data = get_sub_field('header');
							if (!empty($header_data)) {
								include('section-header.php');
							}
							?>
						</div>

						<div class="col right items-list">
							<?php $features_data = get_sub_field('buckets');
							foreach ($features_data as $key => $row) : ?>
								<div class="feature-item bdr anim">
									<div class="inner">
										<div class="bucket-img svg-sized"><img src="<?= esc_url($row['image']) ?>"></div>
										<h3 class="head-anim"><?= esc_html($row['title']); ?></h3>
										<!--<div class="bot"><?php /*esc_html($row['desc']); */ ?></div>-->
										<div class="bot"><?= wp_kses_post($row['desc']); ?></div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- section: highlight with grid text items  -->

		<?php if (get_row_layout() == 'highlights_grid_text') : ?>

			<section id="dev-opp" class="has-open pb-20<?php if ($i > 0) {
															echo esc_attr(' pt-100');
														} ?>">
				<div class="max-wrap max-14">

					<header>
						<?php
						$header_data = get_sub_field('header');
						if (!empty($header_data)) {
							include('section-header.php');
						}
						?>
					</header>

					<?php

					$cols = array('yellow', 'orange', 'pink', 'green');
					$buckets = get_sub_field('buckets');
					$c = -1;

					foreach ($buckets as $key => $row) : $c++;
						if ($c > 3) {
							$c = 0;
						} ?>

						<div class="callout-module-grid mt-<?php if ($key == 0) {
																echo esc_attr('70');
															} else {
																echo esc_attr('30');
															} ?> has-open ctablock">
							<div class="col lt <?= $cols[$c] ?>bg bgtexture bdr anim">
								<?php if (!empty($row['image'])) : ?><div class="mod-img bucket-img svg-sized"><img src="<?= esc_url($row['image']); ?>"></div><?php endif; ?>
								<h2 class="bot"><?= $row['title'] ?></h2>
								<?php if ($row['cta'] != '') : $btn_data = $row['cta']; ?>
									<a href="<?= esc_url( $btn_data['url'] );  ?>" target="<?= esc_attr($btn_data['target']); ?>" class="cta-btn split has-arr" data-text="<?= esc_attr($btn_data['title']); ?>"></a>
								<?php endif; ?>
							</div>
							<div class="col rt text-grid bdr">
								<?php foreach ($row['features'] as $key2 => $row2) : ?>
									<div class="text-box">
										<div class="inner">
											<p><?= esc_html($row2['text']); ?></p>
										</div>
									</div>
								<?php endforeach; ?>

								<?php
								// add empty slot to fill row if odd amount
								if (count($row['features']) % 2 != 0) {
									echo '<div class="text-box empty"><div class="inner"></div></div>';
								}
								?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		if (get_row_layout() == 'image_text_columns' && false) :
		?>
			<section class="flex-row-basic gradbg2 pb-80 rounded has-open<?php if ($i > 0) {
																				echo esc_attr(' pt-100');
																			} ?>">
				<div class="max-wrap max-14">
					<div class="row spaced top">
						<div class="col text <?php echo esc_attr(get_sub_field('align_text')); ?>">
							<?php $header_data = get_sub_field('header'); ?>
							<h2 data-splitting="words" class="h-open has-br">
								<?php echo wp_kses_post($header_data['headline']); ?></h2>

							<?php if ($header_data['body_text'] != '') : ?>
								<div class="p-wrap h-open blk">
									<?php echo wp_kses_post($header_data['body_text']); ?></div>
							<?php endif; ?>

							<?php if ($header_data['cta'] != '') : $btn_data = $header_data['cta']; ?>
								<a href="<?= esc_url($btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']); ?>" class="cta-btn split has-arr h-open blk fast" data-text="<?= esc_attr($btn_data['title']); ?>"></a>
							<?php endif; ?>
						</div>
						<div class="col image <?php if (get_sub_field('align_text') == 'left') {
													echo esc_attr('right');
												} else {
													echo esc_attr('left');
												} ?>">
							<img src="<?php echo esc_url(get_sub_field('image')); ?>">
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
<?php endif; ?> 

<div class="mt-100"></div>
<div class="flex-row-basic pb-80">
	<div class="max-wrap max-14">
		<div class="row top">
			<?php
			echo apply_filters('the_content', $post->post_content);
			?>
		</div>
	</div>
</div>
<div class="pt-100"></div>

<?php get_footer(); ?>