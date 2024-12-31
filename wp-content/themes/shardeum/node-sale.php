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
            <h2>Current Status</h2>
            <p>We’re in Tier 1 of 3, with this exclusive opportunity open to the first 1000 users who satisfy the
                criteria.</p>
                <div class="table-data-content">
            <table>
                <thead>
                    <tr>
                        <th>Tier</th>
                        <th>Total Nodes</th>
                        <th>Nodes Remaining</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Buy Now</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>1000</td>
                        <td>500</td>
                        <td>January 14, 2025</td>
                        <td>January 21, 2025</td>
                        <td>
                            <a href="#" target="_blank" class="cta-btn split has-arr  sa" data-text="Buy Now">
                                    <span class="cta-txt">Buy Now</span>
                                        <span class="cta-arr"><span class="arr"><div class="arr-img">
                                           <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div>
                                       </span>
                                   </span>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>1000</td>
                        <td>1000</td>
                        <td>January 14, 2025</td>
                        <td>January 28, 2025</td>
                        <td>
                            <a href="#" target="_blank" class="cta-btn split has-arr  sa" data-text="Buy Now">
                                    <span class="cta-txt">Buy Now</span>
                                        <span class="cta-arr"><span class="arr"><div class="arr-img">
                                           <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div>
                                       </span>
                                   </span>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>3000</td>
                        <td>3000</td>
                        <td>January 29, 2025</td>
                        <td>February 04, 2025</td>
                        <td>
                            <a href="#" target="_blank" class="cta-btn split has-arr  sa" data-text="Buy Now">
                                    <span class="cta-txt">Buy Now</span>
                                        <span class="cta-arr"><span class="arr"><div class="arr-img">
                                           <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div>
                                       </span>
                                   </span>
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</section>


<section class="buy-now">
    <div class="container">
        <h2>Why Buy Now?</h2>
        <div class="grid">
            <div class="card">
            <div class="cardtop">
                <div class="card-header">01</div>
                <span class="user-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2024/12/user.svg"></span>
                </div>
                <div class="cardboxcontent">
                <h3>Exclusive Access for Early Supporters</h3>

                <p>Secure one of only 5,000 Genesis Nodes available exclusively to Shardeum’s early community
                    contributors from January 14 to February 04, 2025. Each buyer is eligible to purchase a maximum of
                    10 nodes.</p>
                </div>
            </div>
            <div class="card">
            <div class="cardtop">
                <div class="card-header">02</div>
                <span class="user-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2024/12/green-user.svg"></span>
            </div>
            <div class="cardboxcontent">
                <h3>VC-Level Pricing for Early Buyers</h3>
            
                <p>Claim your Shardeum Nodes at the same pricing as our early investors! Each node is priced at $2,000,
                    providing you with 1,600 SHM at just $1.25 per SHM.</p>
            </div>
        </div>
            <div class="card">
            <div class="cardtop">
                <div class="card-header">03</div>
                <span class="user-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2024/12/orange-user.svg"></span>
            </div>
            <div class="cardboxcontent">
                <h3>Bonus 800 SHM Airdrop</h3>
            
                <p>Receive an 800 SHM bonus airdrop, locked for one year post TGE. This bonus, along with your purchased
                    tokens, fulfills Shardeum’s 2400 SHM staking requirement.</p>
            </div>
        </div>
            <div class="card">
            <div class="cardtop">
                <div class="card-header">04</div>
                <span class="user-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2024/12/pinkuser.svg"></span>
            </div>
            <div class="cardboxcontent">
                <h3>Weekly Reward Bonus of 25 SHM</h3>
                <p>Start earning rewards immediately! Enjoy a weekly bonus of 25 SHM, with rewards accruing from the day
                    of purchase.</p>
            </div>
        </div>
            <div class="card">
            <div class="cardtop">
                <div class="card-header">05</div>
                <span class="user-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2024/12/yellow-user.svg"></span>
            </div>
            <div class="cardboxcontent">
                <h3>Earn a Gross APY of 50%</h3>
            
                <p>Earn a gross APY of 50% by staking and operating your node from the first day of purchase until the
                    mainnet launch, regardless of the mainnet launch date.</p>
            </div>
        </div>
            <div class="card">
            <div class="cardtop">
                <div class="card-header">06</div>
                <span class="user-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2024/12/lightgreen-user.svg"></span>
            </div>
            <div class="cardboxcontent">
                <h3>Automatic Opportunity in Mainnet</h3>
                <p>You will secure an automatic opportunity to operate your node on the mainnet, enhancing your chances
                    of actively participating in the consensus process and accumulating more SHM.</p>
            </div>
    </div>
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
