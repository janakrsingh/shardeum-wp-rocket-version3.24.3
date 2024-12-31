<?php

/*
Template Name: Node Sale
*/
get_header();
$node_sale_heading = get_field('node_sale_heading');
$node_sale_sbheading = get_field('node_sale_sbheading');
$node_sale_desc = get_field('node_sale_desc');
$node_sale_link = get_field('node_sale_link');



?>

<section class="header-banner">
    <div class="header-section section">
        <div class="container">
            <h3><?php echo $node_sale_heading; ?></h3>
            <h1><?php echo $node_sale_sbheading; ?></h1>
            <p> <?php echo $node_sale_desc; ?></p>
            <div class="cta-header dsk-only">

                <!-- cta-btn -->
                <a href="<?php 
                    echo $node_sale_link['url'];?>" target="_blank" class="cta-btn split has-arr  sa"
                    data-text="Buy Now" style="display: inline-flex; opacity: 1;"><span class="cta-txt"><?php 
                    echo $node_sale_link['title'];?></span><span class="cta-arr"><span class="arr">
                            <div class="arr-img"><img
                                    src="https://stg.shardeum.org/wp-content/themes/shardeum/img/global/chevron-blue.svg">
                            </div>
                        </span></span></a>


            </div>
        </div>
    </div>
</section>

<section class="table-data">
    <div class="status-section section">
        <div class="container">
            <h2><?php the_field('current_status_heading'); ?></h2>
            <p><?php the_field('current_status_description'); ?></p>
            <div class="table-data-content">
                <table>
                    <thead>
                        <tr>
                            <?php if (have_rows('table_headers')): ?>
                                <?php while (have_rows('table_headers')): the_row(); ?>
                                    <th><?php the_sub_field('header_title'); ?></th>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (have_rows('tiers')): ?>
                            <?php while (have_rows('tiers')): the_row(); ?>
                                <tr>
                                    <td><?php the_sub_field('tier_number'); ?></td>
                                    <td><?php the_sub_field('total_nodes'); ?></td>
                                    <td><?php the_sub_field('nodes_remaining'); ?></td>
                                    <td><?php the_sub_field('start_date'); ?></td>
                                    <td><?php the_sub_field('end_date'); ?></td>
                                    <td>
                                        <a href="<?php the_sub_field('buy_now_url'); ?>" target="_blank" class="cta-btn split has-arr sa" data-text="Buy Now">
                                            <span class="cta-txt">Buy Now</span>
                                            <span class="cta-arr">
                                                <span class="arr">
                                                    <div class="arr-img">
                                                        <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" alt="Arrow Icon">
                                                    </div>
                                                </span>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>


<section class="buy-now">
    <div class="container">
        <h2><?php the_field('buy_now_heading'); ?></h2>
        <div class="grid">
            <?php if (have_rows('benefits')): ?>
                <?php while (have_rows('benefits')): the_row(); ?>
                    <div class="card">
                        <div class="cardtop">
                            <div class="card-header"><?php the_sub_field('number'); ?></div>
                            <span class="user-icon">
                                <?php 
                                $icon = get_sub_field('icon');
                                if ($icon): ?>
                                    <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                                <?php else: ?>
                                    <img src="/path-to-default-icon.png" alt="Default Icon">
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="cardboxcontent">
                            <h3><?php the_sub_field('title'); ?></h3>
                            <p><?php the_sub_field('description'); ?></p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No benefits available at this time.</p>
            <?php endif; ?>
        </div>
    </div>
</section>



<section id="home-callout" class="pt-100">
    <div class="max-wrap">

        <div class="callout-module bdr partner full">
            <div class="callout-img">
                <div><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/01/callout-shape.svg"
                        alt="Partner with us"></div>
            </div>
            <div class="callout-text">
                <h3><?php the_field('official_blog_text');?></h3>

            </div>
            <div class="cta">
		    <?php $btn_link = get_field('official_blog_link'); ?>
                <a href="<?php echo $btn_link['url']; ?>"
                    target="" class="cta-btn split has-arr" data-text="<?php echo $btn_link['title']; ?>"
                    data-wpel-link="external"><span class="cta-txt"<?php echo $btn_link['title']; ?></span><span
                        class="cta-arr"><span class="arr">
                            <div class="arr-img"><img
                                    src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg">
                            </div>
                        </span></span></a>
            </div>
        </div>
    </div>
</section>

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




<?php
// Fetch the roadmap data
$rm_data = get_field('roadmap_data');
$tot = count($rm_data);

// Check if there is any roadmap data to display
if ($tot >= 1) : ?>
    <section id="home-roadmap" class="aquabglt rounded nopad pb-120 has-roadmap" data-cur="0" data-total="<?= esc_attr($tot); ?>">

        <div class="pad-wrap text-center">
            <h2><?php echo esc_html(get_field('rm_headline')); ?></h2>
        </div>
        <div class="max-wrap pad-wrap max-14 mt-70">
            <div class="rm-module module bdr">
                <div class="background dsk-only">
                    <div class="base" data-num="1">
                        <img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes">
                    </div>
                    <div class="base" data-num="2">
                        <img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes">
                    </div>
                </div>
                <div class="mod-slide">
                    <div class="header-year">
                        <div class="slide-wrap">
                            <?php foreach ($rm_data as $key => $row) : ?>
                                <div class="rm-year<?php if ($key == 0) {
                                    echo esc_attr(' on');
                                } ?>" data-num="<?= esc_attr($key); ?>">
                                    <p class="commonh2"><?= esc_html($row['year']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="background mob">
                            <div class="base" data-num="1">
                                <img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes">
                            </div>
                            <div class="base" data-num="2">
                                <img data-src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/roadmap-shapes-2x.webp" class="lazy-load" alt="roadmap-shapes">
                            </div>
                        </div>
                    </div>
                    <div class="module-contents">
                        <div class="slide-wrap rm has-swipe" data-cur="0" data-total="<?= esc_attr($tot); ?>" data-modw="0" data-gap="12" data-swipe-max="1024">
                            <?php foreach ($rm_data as $key => $row) : ?>
                                <div class="rm-slide inner module<?php if ($key == 0) {
                                    echo esc_attr(' on');
                                } ?>" data-num="<?= esc_attr($key); ?>">
                                    <div class="rm-contents has-check p-sm">
                                        <?= wp_kses_post($row['bullets']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="slide-arrows">
                            <div>
                                <a href="#" class="back slide-arrow">
                                    <img src="<?= esc_url($GLOBALS['path'] . 'img/global/arrow.svg'); ?>" alt="arrow back">
                                </a>
                                <a href="#" class="next slide-arrow">
                                    <img src="<?= esc_url($GLOBALS['path'] . 'img/global/arrow.svg'); ?>" alt="arrow next" class="arrow-bump">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>


<?php

	$news_items = get_field('news_articles', 15640);
	$totNews = count($news_items);
	$maxNews = 8;
	if ($totNews > $maxNews) {
		$totNews = $maxNews;
	}

	?>

	<section id="node-news" class="nopad vis  on pb-120">
	
		<div class="news-contents pad-wrap">
			<div class="max-wrap max-14">
				<div class="text-center" style="margin-top:300px;">
					<img data-src="<?= $GLOBALS['path'] ?>img/home/news-header@2x.png" alt="Shardeum in the News" class="headline lazy-load">
				</div>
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
</div>




    <section id="dev-faq" class="sidepad-sm pt-80 pd-80 pb-100">
	<header>
		<h2><?php echo esc_html(get_field('faq_headline')); ?></h2>
	</header>

	<div class="faq-wrap mt-80 faqcontainer">

		<?php

		$faqs = get_field('faq_items');
		foreach ($faqs as $key => $row) : ?>

			<div class="faq-question <?php echo $incentivized_ta; ?>">
				<div class="inner-wrap">
					<div class="question">
						<div class="arr"><span class="icon-arrow"></span></div>
						<p><?= esc_html($row['question']); ?></p>
					</div>
					<div class="answer">
						<div>
							<div>
								<?= wp_kses_post($row['answer']); ?>
								<div class="answer-a"><img src="<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/faq-a.svg" alt="A"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

		<?php endforeach; ?>

        </section>
 

        <section id="home-community" class="community-mod pt-120 has-open plax-grp vis" data-plax-mov="250" data-plax-st="top bottom">
		<div class="max-wrap max-14">
			<div class="row spaced top">
				<div class="col left">
					<?php
					$header_data = get_field('community_header');
					if (!empty($header_data)) {
						include('section-header.php');
					}
					?>
					<?php if (get_field('community_cta') != '') : ?>
						<div class="cta-group mt-20 nobr h-open blk">
							<?php $cta = get_field('community_cta');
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


    <section id="home-news" class="nopad vis has-ticker on pb-120">
		<div class="of-wrap">
			<?php
			$ticker_data = get_field('ticker_news');
			if (!empty($ticker_data)) {
				include('ticker.php');
			}
			?>
            </div>
            </section>

<?php

get_footer();
?>
