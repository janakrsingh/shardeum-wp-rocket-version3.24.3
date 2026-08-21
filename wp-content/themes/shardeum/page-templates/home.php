<?php

/*
Template Name: Home
*/
get_header();
$GLOBALS['path'] = esc_url($GLOBALS['path']);
$GLOBALS['url']  = esc_url($GLOBALS['url']);
?>

<!-- SECTION: HERO (RWA redesign) -->
<section id="home-hero" class="rwa-hero">
	<div class="rwa-hero-topline">

		<?php
		$heading    = get_post_meta(get_the_ID(), 'heading', true);
		$subheading = get_post_meta(get_the_ID(), 'sub_heading', true);
        $start_building_text= get_post_meta(get_the_ID(), 'start_building_text', true);
        $tokenize_your_assets_text = get_post_meta(get_the_ID(), 'tokenize_your_assets_text', true);
		?>

		<?php if (!empty($heading)) : ?>
			<h1>
				<?php echo wp_kses_post($heading); ?>
			</h1>
		<?php endif; ?>

		<?php if (!empty($subheading)) : ?>
			<p>
				<?php echo esc_html($subheading); ?>
			</p>
		<?php endif; ?>
	</div>

	<div class="rwa-hero-diagram">
		<img class="rwa-diagram-img" src="<?php echo esc_url( get_template_directory_uri() . '/img/rwa/hero-tokenization-layer.svg' ); ?>" alt="Diagram: Shardeum tokenization layer connecting commodities, entertainment, stocks, treasures and receivables on one side to EVM smart contracts, near-instant settlement, modular architecture and low fees on the other">

		<div class="rwa-center-wrap">
			<div class="rwa-center-card">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/img/rwa/hero-center-card.png' ); ?>" alt="Shardeum Tokenization Layer">
			</div>
		</div>
	</div>

	<div class="rwa-hero-ctas">
		<a href="/developers/" class="cta-btn split has-arr" 
   data-text="<?php echo esc_attr($start_building_text); ?>">
	<span class="cta-txt">
		<?php echo esc_html($start_building_text); ?>
	</span>
	<span class="cta-arr">
		<span class="arr">
			<div class="arr-img">
				<img 
					src="<?php echo esc_url(get_template_directory_uri() . '/img/global/chevron-blue.svg'); ?>" 
					alt="arrow"
				>
			</div>
		</span>
	</span>
</a>

<a href="/tokenize/" 
   class="cta-btn split has-arr rwa-cta-outline" 
   data-text="<?php echo esc_attr($tokenize_your_assets_text); ?>">
	<span class="cta-txt">
		<?php echo esc_html($tokenize_your_assets_text); ?>
	</span>
	<span class="cta-arr">
		<span class="arr">
			<div class="arr-img">
				<img 
					src="<?php echo esc_url(get_template_directory_uri() . '/img/global/chevron-blue.svg'); ?>" 
					alt="arrow"
				>
			</div>
		</span>
	</span>
</a>
	</div>
	<?php
$global_cta = get_field('global_cta', 'option');

$cta_9  = $global_cta[8]['cta_btn'] ?? null;
$cta_10 = $global_cta[9]['cta_btn'] ?? null;
?>

<div class="rwa-hero-ctas">

    <?php if ($cta_9): ?>
        <a href="<?php echo esc_url($cta_9['url']); ?>"
           class="cta-btn split has-arr"
           target="<?php echo esc_attr($cta_9['target'] ?: '_self'); ?>"
           data-text="<?php echo esc_attr($cta_9['title']); ?>">

            <span class="cta-txt"><?php echo esc_html($cta_9['title']); ?></span>

            <span class="cta-arr">
                <span class="arr">
                    <div class="arr-img">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/global/chevron-blue.svg'); ?>" alt="arrow">
                    </div>
                </span>
            </span>
        </a>
    <?php endif; ?>

    <?php if ($cta_10): ?>
        <a href="<?php echo esc_url($cta_10['url']); ?>"
           class="cta-btn split has-arr rwa-cta-outline"
           target="<?php echo esc_attr($cta_10['target'] ?: '_self'); ?>"
           data-text="<?php echo esc_attr($cta_10['title']); ?>">

            <span class="cta-txt"><?php echo esc_html($cta_10['title']); ?></span>

            <span class="cta-arr">
                <span class="arr">
                    <div class="arr-img">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/global/chevron-blue.svg'); ?>" alt="arrow">
                    </div>
                </span>
            </span>
        </a>
    <?php endif; ?>

</div>
</section>
<!-- END HERO -->

<!-- Mobile-only: sits BELOW the hero, not inside its blue background.
     Same diagram + center card as desktop, re-shown here on a
     yellowish/cream background instead of the hero's blue. Uses a
     recolored copy of the SVG (hero-tokenization-layer-mobile.svg) -
     the dashed connector lines are white in the original (built for the
     blue hero) and invisible on this lighter background, so that one copy
     has them recolored to brand blue; everything else in the SVG is
     unchanged. -->
<div class="rwa-hero-diagram-mobile-wrap">
	<div class="rwa-diagram-mobile-inner">
		<img class="rwa-diagram-img-mobile" src="<?php echo esc_url( get_template_directory_uri() . '/img/rwa/hero-tokenization-layer-mobile.svg' ); ?>" alt="Diagram: Shardeum tokenization layer connecting commodities, entertainment, stocks, treasures and receivables on one side to EVM smart contracts, near-instant settlement, modular architecture and low fees on the other">
		<div class="rwa-center-wrap-mobile">
			<img class="rwa-center-card-img-mobile" src="<?php echo esc_url( get_template_directory_uri() . '/img/rwa/hero-center-card.png' ); ?>" alt="Shardeum Tokenization Layer">
		</div>
	</div>
</div>



<!-- SECTION: HOW RWA BECOMES PROGRAMMABLE START -->
<?php
$page_id = get_the_ID();

$programmable_title = get_post_meta(
	$page_id,
	'becomes_programmable_title',
	true
);

$programmable_copy = get_post_meta(
	$page_id,
	'becomes_programmable_title_copy',
	true
);

// Meta Box stores the repeater field as the number of rows.
$programmable_count = (int) get_post_meta(
	$page_id,
	'becomes_programmable_section',
	true
);
?>

<!-- SECTION: HOW RWA BECOMES PROGRAMMABLE -->
<section class="rwa-steps">
	<div class="rwa-steps-inner">
		<div class="rwa-steps-head">
			<?php if (!empty($programmable_title)) : ?>
				<h2>
					<?php echo esc_html($programmable_title); ?>
				</h2>
			<?php endif; ?>
			<?php if (!empty($programmable_copy)) : ?>
				<p>
					<?php echo wp_kses_post($programmable_copy); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ($programmable_count > 0) : ?>
			<div class="rwa-steps-grid">
				<?php for ($i = 0; $i < $programmable_count; $i++) : ?>
					<?php
					$step_title = get_post_meta(
						$page_id,
						"becomes_programmable_section_{$i}_title",
						true
					);

					$step_text = get_post_meta(
						$page_id,
						"becomes_programmable_section_{$i}_text",
						true
					);
					?>

					<div class="rwa-step-card">
						<div class="rwa-step-num">
							<?php echo esc_html($i + 1); ?>
						</div>
						<?php if (!empty($step_title)) : ?>
							<h3>
								<?php echo esc_html($step_title); ?>
							</h3>
						<?php endif; ?>
						<?php if (!empty($step_text)) : ?>
							<p>
								<?php echo wp_kses_post($step_text); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<!-- SECTION: HOW RWA BECOMES PROGRAMMABLE ENDS -->




<!-- SECTION: BUILT FOR EVERY PARTICIPANT START -->
<?php
$page_id = get_the_ID();

/*
 * Section heading
 */
$rwa_ecosystem_heading = get_post_meta(
	$page_id,
	'rwa_ecosystem_heading',
	true
);

/*
 * Meta Box repeater returns the number of rows.
 */
$rwa_ecosystem_count = (int) get_post_meta(
	$page_id,
	'rwa_ecosystem_cards',
	true
);

/*
 * Card colors/classes.
 * Keeps the existing design.
 */
$rwa_card_classes = array(
	'orange',
	'green',
	'cyan',
);
?>

<!-- SECTION: RWA ECOSYSTEM PARTICIPANTS -->
<section class="rwa-participants">
	<div class="rwa-participants-inner">
		<?php if (!empty($rwa_ecosystem_heading)) : ?>
			<h2 class="rwa-participants-h2">
				<?php echo esc_html($rwa_ecosystem_heading); ?>
			</h2>
		<?php endif; ?>
		<?php if ($rwa_ecosystem_count > 0) : ?>
			<div class="rwa-p-cards">
				<?php for ($i = 0; $i < $rwa_ecosystem_count; $i++) : ?>
					<?php
					/*
					 * Get repeater row fields.
					 */
					$card_heading = get_post_meta(
						$page_id,
						"rwa_ecosystem_cards_{$i}_rwa_heading",
						true
					);
					$card_icon = get_post_meta(
						$page_id,
						"rwa_ecosystem_cards_{$i}_rwa_heading_icon",
						true
					);
					$card_description = get_post_meta(
						$page_id,
						"rwa_ecosystem_cards_{$i}_rwa_description",
						true
					);
					$card_button_name = get_post_meta(
						$page_id,
						"rwa_ecosystem_cards_{$i}_rwa_btn_name",
						true
					);
					$card_button_url = get_post_meta(
						$page_id,
						"rwa_ecosystem_cards_{$i}_rwa_btn_url",
						true
					);

					/*
					 * Preserve existing card colors.
					 */
					$card_class = $rwa_card_classes[$i]
						?? 'orange';
					?>
					<article class="rwa-p-card <?php echo esc_attr($card_class); ?>">
						<div class="rwa-p-head">
							<?php if (!empty($card_heading)) : ?>
								<h3>
									<?php echo esc_html($card_heading); ?>
								</h3>
							<?php endif; ?>

							<?php if (!empty($card_icon)) : ?>
								<div class="rwa-p-icon">
									<?php
									/*
									 * Icon field contains SVG/HTML,
									 * so don't use esc_html().
									 */
									echo wp_kses(
										$card_icon,
										array(
											'svg' => array(
												'viewBox' => true,
												'width' => true,
												'height' => true,
												'fill' => true,
												'xmlns' => true,
												'class' => true,
											),
											'path' => array(
												'd' => true,
												'stroke' => true,
												'stroke-width' => true,
												'stroke-linejoin' => true,
												'fill' => true,
												'class' => true,
											),
											'circle' => array(
												'cx' => true,
												'cy' => true,
												'r' => true,
												'fill' => true,
												'stroke' => true,
												'stroke-width' => true,
											),
											'img' => array(
												'src' => true,
												'alt' => true,
												'class' => true,
												'width' => true,
												'height' => true,
											),
										)
									);
									?>

								</div>
							<?php endif; ?>
						</div>
						<?php if (!empty($card_description)) : ?>
							<p>
								<?php echo wp_kses_post($card_description); ?>
							</p>
						<?php endif; ?>
						<?php if (!empty($card_button_name) && !empty($card_button_url)) : ?>

							<a
								href="<?php echo esc_url($card_button_url); ?>"
								class="rwa-p-link">
								<?php echo esc_html($card_button_name); ?>
								<span class="arr">&rarr;</span>
							</a>
						<?php endif; ?>

					</article>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- SECTION: BUILT FOR EVERY PARTICIPANT ENDS -->


<!-- FAIR -->
<section class="mailnet" style="display: none;">
        <div class="max-wrap max-14" bis_skin_checked="1">
        <div class="mainnet-container" bis_skin_checked="1">

		<div class="mainnet-text">
			<?php $affordable = get_field('affordable_');?>
			<?php if ($affordable): ?>
                <img src="<?php echo esc_url($affordable['url']); ?>" alt="<?php echo esc_attr($affordable['alt']); ?>">
				<?php endif; ?>

		</div> 



		<?php if( have_rows('affordable_content') ): ?>
    <div class="mainnet-content">
        <?php while( have_rows('affordable_content') ): the_row(); 
            $icon = get_sub_field('affordable_icon');
            $subheading = get_sub_field('affordable_subheading');
            $text = get_sub_field('affordable_textarea');
        ?>
            <div class="mainnet-item">
                <div class="mainnet-icon">
                    <img src="<?php echo esc_url($icon['url']); ?>" alt="">
                </div>
                <div class="mainnet_content">
                    <h3 class="mainnet-title"><?php echo esc_html($subheading); ?></h3>
                    <p><?php echo esc_html($text); ?></p>
                </div>
            </div>
            <hr>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

        </div>

    </div>
    </section>



<section id="home-buckets" class="pt-100 pb-100 has-open rounded aquabglt" style="display:none;">
	<div class="max-wrap max-14">
		<div class="text-center">
			<?php
			$header_data = get_field('buckets_header');
			if (!empty($header_data)) {
				include('section-header.php');
			}
			?>
		</div>

		<div id="home-solve" class="buckets spaced mt-50 has-open" data-start="70%" style="display:none;">
			<?php
			$cols = array('pink', 'green', 'aqua');
			$buckets = get_field('intro_buckets');

			foreach ($buckets as $key => $row) : ?>
				<div class="bucket" data-num="<?php echo esc_attr($key + 1); ?>">
					<div class="card-wrap">
						<div class="num <?= esc_attr($cols[$key]); ?>bg bdr">0<?php echo esc_html($key + 1); ?></div>
						<div class="bucket-img">
							<img data-src="<?= esc_url($row['image']) ?>" class="lazy-load" alt="<?php echo esc_html($row['title']); ?>">
						</div>
						<h3><?= esc_html($row['title']); ?></h3>
						<p><?= esc_html($row['desc']); ?></p>
					</div>
				</div>

			<?php endforeach; ?>
		</div>

		<?php if (get_field('section_cta') != '') : ?>
			<div class="cta-group cn mt-50">
				<?php
				$cta = get_field('section_cta');
				if (!empty($cta)) {
					include('section-cta.php');
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>


<!-- END BUCKETS -->


<!-- Validate SHM. -->
<?php
$image = get_field('validate_image');
$heading = get_field('validate_heading');
$text = get_field('validate_textarea');
$link = get_field('validate_link');
?>

<section class="validate-shm">
    <div class="max-wrap max-14 validate-shm_container">
        <div class="col-leftimg">
            <?php if ($image): ?>
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
            <?php endif; ?>
        </div>
        <div class="col-leftright">
            <?php if ($heading): ?>
                <h2><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            
            <?php if ($text): ?>
                <p><?php echo esc_html($text); ?></p>
            <?php endif; ?>
            
            <?php if ($link): ?>
                <div class="cta-group mt-20 nobr h-open blk" style="opacity: 1;">
                    <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>" class="cta-btn split has-arr" data-text="<?php echo esc_html($link['title']); ?>">
                        <span class="cta-txt"><?php echo esc_html($link['title']); ?></span>
                        <span class="cta-arr"><span class="arr">
                            <div class="arr-img">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/global/chevron-blue.svg" alt="arrow">
                            </div>
                        </span></span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Validate SHM END -->



<!-- SECTION: PROJECTS -->







<?php $home = true;
include('ecosystem-setup.php'); ?>

<section id="home-projects" class="aquabglt rounded pt-80 pb-100 has-open big-hl">
<div class="max-wrap max-16">

<div class="text-center pdlr100">
	<!-- <div class="project-count dsk-only">
		<p class="commonh2"><?= esc_html($totProjects); ?></p>
		<p class="sm"><?php echo esc_html('Projects & Counting!') ?></p>
	</div> -->

 <?php
$project_heading = get_post_meta( get_the_ID(), 'project_heading', true );
?>
	
	<div class="projects-header big-hl-wrap">
		<h2><?php echo esc_html( $project_heading ); ?></h2>
	</div>

	<a href="<?= $GLOBALS['url'] ?>ecosystem/" class="cta-btn split has-arr" data-text="Explore the Ecosystem"></a>
		<a href="<?= $GLOBALS['url'] ?>" class="cta-btn split has-arr" data-text=""></a>

	<div class="globe dsk-only"><img src="<?= $GLOBALS['path'] ?>img/global/icon-globe.svg" alt="globe"></div>
</div>

<div class="modules mod-grid-sm project-mods projects-grid p-sm mt-50 has-swipe" data-cur="0" data-total="4" data-modw="0" data-gaps="40,15,7" data-gap="0" data-max="1400" data-swipe-max="1400">
	<?php $offset = 0;
	$limit = 4;
	include('ecosystem-grid.php'); ?>
</div>
<div class="slide-arrows cn">
	<div>
		<a href="#" class="back slide-arrow off">
			<img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow back"></a>
		
		<a href="#" class="next slide-arrow">
			<img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow next"></a>
	</div>
</div>
</div>
</section>



<!-- SECTION: BUCKET CTAS -->

<section id="home-bucket-ctas" class="nopad has-open ctablock">
	<div class="bucket-ctas nogap has-sizer" data-min="768">

		<?php
		$buckets = get_field('dev_buckets');
		foreach ($buckets as $key => $row) : ?>

			<div class="bucket-cta">
				<div class="inner orangebg bdr size-box has-arr-xmov">
					<div class="top">
						<h2 class="head"><?= wp_kses_post($row['title']); ?></h2>
						<div class="bucket-img svg-sized">
							<img src="<?= esc_url($row['image']); ?>" alt="<?php echo esc_html($row['desc']) ?>">
						</div>
					</div>
					<div class="bot bdr">
						<p class="big">
							<?= esc_html($row['desc']); ?>
						</p>
						<div class="arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow"></div>
					</div>
					<a href="<?= esc_url($row['link']['url']) ?>" target="<?= esc_attr($row['link']['target']) ?>" class="full"></a>
				</div>
			</div>

		<?php endforeach ?>
	</div>
</section>



<!-- GLOBAL: OVERLAY -->

<?php

$rm_data = get_field('roadmap_data');
$tot = count($rm_data);
if ($tot >= 1) : ?>
	<section id="home-roadmap" class="aquabglt rounded nopad pb-120 has-roadmap" data-cur="0" data-total="<?= esc_attr($tot); ?>" style="display:none;">

<div class="pad-wrap text-center">
	<h2><?php echo esc_html(get_field('rm_headline')); ?></h2>
</div>
<div class="max-wrap pad-wrap max-14 mt-70">
	<div class="rm-module module bdr">
		<div class="background dsk-only">
			<div class="base" data-num="1"><img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes-2x"></div>
			<div class="base" data-num="2"><img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes-2x"></div>
		</div>
		<div class="mod-slide">
			<div class="header-year" >
				<div class="slide-wrap">

					<?php foreach ($rm_data as $key => $row) : ?>
						<div class="rm-year<?php if ($key == 0) {
												print esc_attr(' on');
											} ?>" data-num="<?= esc_attr($key); ?>">
							<p class="commonh2"><?= esc_html($row['year']); ?></p>
						</div>
					<?php endforeach; ?>

				</div>

				<div class="background mob">
					<div class="base" data-num="1"><img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes-2x"></div>
					<div class="base" data-num="2"><img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes-2x"></div>
				</div>
			</div>
			<div class="module-contents">
				<div class="slide-wrap rm has-swipe" data-cur="0" data-total="<?= $tot ?>" data-modw="0" data-gap="12" data-swipe-max="1024">

					<?php foreach ($rm_data as $key => $row) : ?>
						<div class="rm-slide inner module<?php if ($key == 0) {
																print esc_attr(' on');
															} ?>" data-num="<?= esc_attr($key); ?>">
							<div class="rm-contents has-check p-sm">
								<?= wp_kses_post($row['bullets']) ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="slide-arrows">
					<div>
						<a href="#" class="back slide-arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow back"></a>
						<a href="#" class="next slide-arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow next" class="arrow-bump"></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</section>
<?php endif;?>



<!-- SECTION: COMMUNITY -->

<section id="home-community" class="community-mod pt-120 has-open plax-grp vis" data-plax-mov="250" data-plax-st="top bottom">
<div class="max-wrap max-14">
	<div class="row spaced top">
		<div class="col left">
			<?php
			$header_data = get_field('community_header', 'option');
			if (!empty($header_data)) {
				include('section-header.php');
			}
			?>
			<?php if (get_field('community_cta', 'option') != '') : ?>
				<div class="cta-group mt-20 nobr h-open blk">
					<?php $cta = get_field('community_cta', 'option');
					if (!empty($cta)) {
						include('section-cta.php');
					}
					?>
				</div>
			<?php endif; ?>
		</div>
		<div class="col right">
			<div class="background auto-sc tl">
				<div class="base has-plax" data-depth="1.1">
					<img width="1122" height="751" data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/community-img-2x-1.webp" srcset="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/community-img-2x-1-1024x685.webp 1024w " sizes="(max-width: 1024px) 1024px"class="lazy-load" alt="community-img-2x-1" ></img>
				</div>
			</div>
		</div>

	</div>
</section>




<!-- SECTION: NEWS -->

<?php

$news_items = get_field('news_articles', 15640);
$totNews = count($news_items);
$maxNews = 8;
if ($totNews > $maxNews) {
$totNews = $maxNews;
}

?>

<section id="home-news" class="nopad vis has-ticker on pb-120">
<div class="of-wrap" style="display:none;">
	<?php
	$ticker_data = get_field('ticker_news');
	if (!empty($ticker_data)) {
		include('ticker.php');
	}
	?>
</div>
<div class="news-contents pad-wrap">
	<div class="max-wrap max-14">
		<!-- <div class="text-center">
			<img data-src="<?= $GLOBALS['path'] ?>img/home/news-header@2x.png" alt="Shardeum in the News" class="headline lazy-load">
		</div> -->
		<?php
$news_heading    = get_post_meta( get_the_ID(), 'news_heading', true );
?>
        <h2>  <?php echo esc_html( $news_heading ); ?></h2>
		
		<div class="news-grid mod-grid modules has-swipe" data-cur="0" data-total="<?= $totNews ?>" data-modw="0" data-gaps="40,15,15" data-gap="0" data-max="2600" data-swipe-max="1024">
			<?php $limit = $maxNews;
			include('news-items.php'); ?>
		</div>
		<div class="slide-arrows cn">
			<div>
				<a href="#" class="back slide-arrow off">
					<img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow back"></a>
				<a href="<?= $GLOBALS['url'] ?>news/" class="cta-btn split has-arr" data-text="More News"></a>
				<a href="#" class="next slide-arrow">
					<img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow next"></a>
			</div>
		</div>
	</div>
</div>
</section>
<!-- END NEWS -->

	


<!-- SECTION: FUTURE -->

<section id="home-future" class="sidepad-sm pt-100 has-open">

<div class="text-center">
<?php
$header_data = get_field('stats_header');
if (!empty($header_data)) {
	include('section-header.php');
}
?>
</div>

<div class="stats-grid three-col mt-30 bdr">
<?php
$stats_data = get_field('stats_grid');
if (!empty($stats_data)) {
	$cols = 3;
	include('section-stats.php');
}
?>
</div>
</section>

<!-- END FUTURE -->


<!-- SECTION: SHM -->

<section id="home-shm" class="pt-100 pb-100 has-open has-form" style="display:none;">
<div class="max-wrap max-14">
<div class="text-center">
	<?php $header_data = get_field('tokenomics_header');
	include('section-header.php'); ?>
</div>
<div id="shm-graph" class="row spaced top">
	<div class="col left graph has-scale" data-width="768" data-limit="1500" data-min="550">
		<div class="graph-wrap">
			<img src="<?= $GLOBALS['path'] ?>img/home/shm-graph.svg" alt="shm-graph" width="768" height="491" class="scaler sizer">

			<div class="scale-container">
				<div class="shm-shad">
					<img src="<?= $GLOBALS['path'] ?>img/home/shm-shad.svg" alt="shm-shad">
				</div>
				<div class="shm-graph-cols" width="734" height="17">

					<?php $graph = get_field('tokenomics_graph');
					foreach ($graph as $key => $row) : ?>

						<div class="shm-graph-col" data-num="<?php echo esc_attr($key + 1); ?>">
							<div class="shm-pct"><?= esc_html($row['amount']); ?></div>
							<div class="shm-bar">
								<div class="bg <?= esc_attr($row['color']); ?>">
									<?php if ($row['color'] != 'bluebg') : ?>
										<div class="bar-fill">
											<img src="<?= esc_url($GLOBALS['path']); ?>img/home/shm-bar-<?= $row['color'] ?>.svg" width="66" height="150" alt="<?php echo $row['color']; ?>">
										</div>
									<?php endif; ?>
								</div>
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 66 322" preserveAspectRatio="none">
									<rect x="26" y="1" width="39" height="320" />
									<path d="m26,1L1,15.5v289l25,16.5V1Z" />
								</svg>
							</div>
							<div class="shm-key">
								<div class="shm-pct mob"><?= $row['amount'] ?></div>
								<?= wp_kses_post($row['desc']); ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
	<div class="col right">
		<?php $nl_which_place = 'home-middle';
		include('newsletter-callout.php'); ?>
	</div>
</div>
</div>
</section>

<!-- svg mask -->
<svg class="svg-hide">
<defs>
<clipPath id="shmbar-mask" clipPathUnits="objectBoundingBox" transform="scale(0.0151515 0.0031055)">
	<path d="m25,0h39v320H25L0,303.5V14.50001L25,0Z" />
</clipPath>
</defs>
</svg>
<!-- end svg mask -->
<!-- END SHM -->



<div id="project-overlay" class="overlay global">
<div class="blanket"></div>
<div class="overlay-wrap ecosystem-details">
<?php include('ecosystem-detail.php'); ?>
</div>
</div>

<!-- SECTION: CALLOUT -->
<!--
<section id="home-callout" class="pt-100 pb-100">
<div class="max-wrap">
<?php
$callout_data = get_field('page_callout_block');
if (!empty($callout_data)) {
	$size = 'full';
	include('callout-module.php');
}
?>
</div>
</section>
-->

<!-- END CALLOUT -->









<!-- WRAPPER: GRADIENT  -->

<div class="wrapper gradbg2 mt-50 rounded news">



<!-- END COMMUNITY -->

</div>

<!-- END GRADIENT WRAPPER -->

<!-- SECTION: BLOG -->

<section id="home-shard" class="bluebg nopad">
<div class="shard-contents pad-wrap">
<div class="max-wrap max-14">
	<div class="text-center">
		<!-- <img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/blog-header-2x.webp" srcset="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/blog-header-2x-300x173.webp 300w https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/blog-header-2x-1536x884.webp 1536w" sizes="(max-width: 300px) 300px , (max-width: 1536px) 1536px" alt="The Blog" class="headline lazy-load" width="1400" height="874"> -->
		 <?php
$blog_heading    = get_post_meta( get_the_ID(), 'blog_heading', true );
?>       <h2><?php echo esc_html( $blog_heading ); ?></h2>
		<div class="cta-wrap">
			<a href="<?= $GLOBALS['url'] ?>blog" class="cta-btn split has-arr" data-text="Visit Our Blog"></a>
		</div>
	</div>

	<div class="news-grid mod-grid mt-50 modules has-swipe" data-cur="0" data-total="<?= $totNews ?>" data-modw="0" data-gaps="40,15,15" data-gap="0" data-max="2600" data-swipe-max="1024">

		<?php
		// query posts
		$args = array(
			'posts_per_page'	=> 3,
			'orderby'			=> 'date',
		);
		$posts = get_posts($args);

		include('setup-categories.php');
		include('news-grid.php');
		?>
	</div>
	<div class="slide-arrows cn">
		<div>
			<a href="#" class="back slide-arrow off">
				<img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow back"></a>
			<!--<a href="<?= $GLOBALS['url'] ?>blog/" class="cta-btn split has-arr" data-text="More News"></a>-->
			<a href="#" class="next slide-arrow">
				<img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow next"></a>
		</div>
	</div>
</div>
</div>
</section>



<?php get_footer(); ?>


<style>
	.rm-module .header-year .rm-year,
.rm-module .rm-slide {
  display: none;
}

.rm-module .header-year .rm-year.on,
.rm-module .rm-slide.on {
  display: flex;
}





</style>
