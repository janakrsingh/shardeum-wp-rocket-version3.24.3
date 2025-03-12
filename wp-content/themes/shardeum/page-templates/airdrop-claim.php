
<?php

/*
Template Name: Airdrop Claim*/

get_header();

?>

<section class="airdrop-main-ban-sec pt-100 pb-100 has-open played">
    <div class="max-wrap max-14 airdrop-topsec">
        <div class="airdrop-topheading">
            <h1>Shardeum Airdrop Registration</h1>
            <p>Participants from our two airdrop phases can register below to check their eligibility and allocation.</p>
        </div>


        <div class="airdrop-container">
        <div class="airdrop-box">
            <div class="airdrop-heading">
                <h3>Airdrop Phase 1:</h3>
                <span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/03/airdrop-phase1.png" alt=""></span>
            </div>
            <div class="airdrop-datesec">
                <h3>February 22, 2022 – June 22, 2024</h3>
                <p>(Covers Liberty Alphanet and Sphinx Betanet periods)</p>
        </div>

        </div>
        <div class="airdrop-box">
            <div class="airdrop-heading">
                <h3>Airdrop Phase 2:</h3>
                <span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/03/airdrop-phase2.png" alt=""></span>
            </div>
            <div class="airdrop-datesec">
                <h3>February 22, 2022 – June 22, 2024</h3>
                <p>(Covers Liberty Alphanet and Sphinx Betanet periods)</p>
        </div>
        </div>
    </div>

    </div>


    <div class="cta-group cn mt-50" bis_skin_checked="1">
        <a href="http://airdrop.shardeum.org/" target="" class="cta-btn split has-arr" data-text="Airdrop Registration" data-wpel-link="external">
            <span class="cta-txt">Airdrop Registration </span><span class="cta-arr">
                <span class="arr">
                    <div class="arr-img" bis_skin_checked="1"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div>
                </span>
            </span>
        </a>			
    </div>



    <div class="register-periods">

        <div class="text-center">
            <h3 class="register-heading">Registration Periods & Airdrop Distribution</h3 >
        </div>
  
        <div class="timeline">
                <div class="timeline-box timeline-1">
                <span class="tag">1</span>
                    <h3>March 12 – 19, 2025:</h3>
                    <p>Users who register during this period will receive their airdrop at TGE</p>
                </div>
                <div class="timeline-box timeline-2">
                <span class="tag">2</span>
                <h3>March 20 – April 11, 2025:</h3>
                    <p>Users registering after March 19 but before April 11 will receive their airdrop by June 11, 2025
                    </p>
                </div>
        </div>
    </div>

</section>


<section>

<div class="airdrop_resourses">
    <h2>Resources</h2>

    <div class="airdrop_resourses_column">
<a href="/blog/shardeum-shm-airdrop-phase-1/">
<div class="airdrop_resourses_box">
    <div class="airdrop_resourses_img"><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/03/resourse-img1.png" alt=""/></div>
    <div class="airdrop_resourses_content">
        <h3>Phase1 announcement Blog</h3>
        <p>Host Yash meets Aadarsh to learn about how it facilitates "Buy Now Pay Later", margin trading for NFTs & its integration with Sphinx Dapp. </p>
    </div>
</div>
</a>


<a href="#">
<div class="airdrop_resourses_box">
    <div class="airdrop_resourses_img"><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/03/resourse-img2.png" alt=""/></div>
    <div class="airdrop_resourses_content">
        <h3>Atomium/ITN announcement blog </h3>
        <p>At EthCC Week 2023, Jeremy Holiman, VP of Shardeum, moderates a panel discussion on scalability, joined by James Friel from Axelar </p>
    </div>
</div>
</a>

<div class="cta-group cn mt-50" bis_skin_checked="1">
        <a href="http://abc.com/" target="" class="cta-btn split has-arr" data-text="Tweet Now" data-wpel-link="external">
            <span class="cta-txt">Tweet Now </span><span class="cta-arr">
                <span class="arr">
                    <div class="arr-img" bis_skin_checked="1"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div>
                    <p>Apporva Kohli</p>
                </span>
            </span>
        </a>			
    </div>
    </div>
</div>


<div class="max-wrap max-14 airdrop-topsec-twit">
<p>Eligible Participants: Show Your Excitement! 🚀
Eligible participants can share the news and celebrate theiryour Shardeum Airdrop! Click below to tweet your excitement with #ShardeumAirdrop and let the community know you're part of it!
</p>
</div>

<div class="cta-group cn mt-50" bis_skin_checked="1">
        <a href="http://abc.com/" target="" class="cta-btn split has-arr" data-text="Tweet Now" data-wpel-link="external">
            <span class="cta-txt">Tweet Now </span><span class="cta-arr">
                <span class="arr">
                    <div class="arr-img" bis_skin_checked="1"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div>
                    <p>Apporva Kohli</p>
                </span>
            </span>
        </a>			
</div>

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
					<?php if (get_field('community_cta', 'option') != '') : ?>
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

    <section class="mailnet">
    
        <div class="max-wrap max-14">
        <div class="mainnet-container">
        <h2 class="mainnet-text">Shardeum Mainnet is coming</h2>
 


        <div class="mainnet-content">
            <div class="mainnet-item">
                <div class="mainnet-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2025/03/mainnet_book.svg" alt=""></div>
                <div class="mainnet_content">
                    <a href="/blog/shardeum-everything-you-need-to-know/"><h3 class="mainnet-title">Shardeum: Everything You Need to Know</h3></a>
                    <p> Shardeum’s mainnet launch is just around the corner, bringing enhanced security, and decentralization. As we gear up for this milestone, explore how Shardeum’s technology and low fees will redefine blockchain accessibility</p>
                    <a href="/blog/shardeum-everything-you-need-to-know/">Read More</a>
                </div>
            </div>
            <hr>
            <div class="mainnet-item">
                <div class="mainnet-icon"><img src="https://shardeum.24livehost.com/wp-content/uploads/2025/03/shardeum_heart.svg" alt=""></div>
                <div class="mainnet_content">
                  <a class="mainnet-title" href="/how-to-become-shardeum-validator/"><h3 class="mainnet-title"> How to Become a Shardeum Validator</h3></a>
                    <p>Our approach is rooted in the belief that collective efforts lead to the most innovative solutions and advancements. By eliminating the concept of competition, we aim to foster an ecosystem where every participant, whether an individual developer, a start-up, or even a competing blockchain platform, is viewed as a potential collaborator.</p>
                    <a href="/blog/how-to-become-shardeum-validator/">Read More</a>
                </div>
            </div>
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



<div class="stats-grid four-col mt-30 bdr">
    <?php
    $stats_data = get_field('stats_grid');
    if (!empty($stats_data)) {
        $cols = 4;
        include('section-stats.php');
    }
    ?>
</div>

<!-- Adding Community Numbers Heading -->
<div class="text-center mt-50">
</div>

<div class="stats-grid four-col mt-30 bdr">
    <?php
    $community_stats_data = get_field('community_stats_grid');
    if (!empty($community_stats_data)) {
        $cols = 4;
        foreach($stats_data as $key => $row): ?>
            <div class="stat-item bdr">
                <p class="commonh2 colorblue"><?= esc_html($row['amount'])?></p>
                <p><?= esc_html($row['desc'])?></p>
        
                <?php
                if(isset($hasBtn)){
                    echo '<a href="' . esc_url( $row['link'] ) . '" target="_blank" class="cta-btn split has-arr" data-text="' . esc_attr( $row['name'] ) . '" data-arrow="' . esc_attr(strtolower($row['name'])) . '"></a>';
                }
                ?>
            </div>
        
          
        <?php endforeach; ?>
        
        <?php 
        // extras to fill out the row
        $tot = count($stats_data);
        if($tot % $cols != 0){
            $dif = $cols - ($tot % $cols);
            for($i = 0; $i < $dif; $i++){
                echo '<div class="stat-item bdr"></div>';
            }
        }
    }
        ?>
        
    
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

<section id="home-news" class="nopad vis on pb-120" style="margin-top: 382px;">
    
    <div class="news-contents pad-wrap">
        <div class="max-wrap max-14">
            <div class="text-center">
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

    <style>
          .airdrop-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px;
        }
        .airdrop-box {
            width: 400px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
            font-size: 18px;
            font-weight: bold;
        }
        .airdrop-phase-1 {
            background-color: #1EFFFA;
        }
        .airdrop-phase-2 {
            background-color: #A4FF00;
        }
        .register-button {
            display: inline-block;
            margin: 20px;
            padding: 10px 20px;
            background-color: #4a4aff;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
        }
        .register-periods {
            margin-top: 30px;
        }
        .timeline {
            display: flex;
            justify-content: center;
            gap: 40px;
        }
        .timeline-box {
            padding: 10px;
            border-radius: 5px;
            width: 200px;
        }
        .timeline-1 {
            background-color: #b3e0ff;
        }
        .timeline-2 {
            background-color: #ff9966;
        }
    </style>
<?php
get_footer();
?>
