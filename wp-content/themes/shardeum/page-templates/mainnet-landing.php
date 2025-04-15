<?php

/*
Template Name: Mainnet Landing Page*/
get_header();
$GLOBALS['path'] = esc_url($GLOBALS['path']);
$GLOBALS['url']  = esc_url($GLOBALS['url']);
$backers_heading  = get_field('backers_heading');
$investor_heading  = get_field('investor_heading');
$financial_future_heading  = get_field('financial_future_heading');
$banner_heading  = get_field('banner_heading');
$banner_sub_heading_  = get_field('banner_sub_heading_');
$banner_text  = get_field('banner_text');
$banner_link  = get_field('banner_link');
$banner_link_2  = get_field('banner_link_2');
?>
<section id="home-community" class="community-mod pt-120 has-open plax-grp banner-mainnet" data-plax-mov="250" data-plax-st="top bottom" style="background: linear-gradient(0deg, #CAFFEF 13.46%, #FFFACE 78.64%, #FFDFCD 132.65%);
">
		<div class="max-wrap max-14">
        <div class="text-center">
            <h3>Some text</h3>
						<h2 data-splitting="words" class="h-open has-br words splitting" style="--word-total: 2;"><span class="word" data-word="What" style="--word-index: 0; translate: none; rotate: none; scale: none; transform: translate(0px, -20px); opacity: 0;"><?php echo $banner_heading; ?></span><span class="whitespace"> </span><span class="word" data-word="is" style="--word-index: 1; translate: none; rotate: none; scale: none; transform: translate(0px, -20px); opacity: 0;"></span></br><?php echo $banner_sub_heading_; ?></span> </h2>

<p class="h-open blk" style="opacity: 0;"></p>

		</div>
            
			<div class="row spaced top">
				<div class="col left">

<p class="h-open blk" style="opacity: 1;"><?php echo $banner_text;?></p>

											<div class="cta-group mt-20 nobr h-open blk" style="opacity: 1;">
							<a href="<?php echo $banner_link['url'];?>" target="" class="cta-btn split has-arr" data-text="Get SHM" data-wpel-link="internal"><span class="cta-txt"><?php echo $banner_link['title'];?></span><span class="cta-arr"><span class="arr"><div class="arr-img"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div></span></span></a><a href="https://discord.com/invite/shardeum" target="_blank" class="ul-btn" data-wpel-link="external">Run a Node</a>						</div>
									</div>
				<div class="col right">
					<div class="background auto-sc tl right_globe">
						<div class="base has-plax" data-depth="1.1" style="translate: none; rotate: none; scale: none; transform: translate3d(0px, 54.6904px, 0px);">
							<img width="1122" height="751" data-src="" srcset="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/04/Frame-1991429069.png" sizes="(max-width: 1024px) 1024px" class="" alt="community-img-2x-1" src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2024/07/community-img-2x-1.webp">
						</div>
					</div>
				</div>

			</div>
	</div></section>




<section id="tier-hero" class="low-fees  tribe nopad -sm played" style="background: #FCFAEF">
    <div class="max-wrap max-16 pad-wrap">
        
        <!-- OCC Details -->
        <div class="occ max-wrap max-14 pad-wrap has-open ctablock" id="anim0">
            <div class="row spaced">
                
                <!-- Left Column -->
                <div class="logfeesimg">

                <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/04/Frame-1991424806.png" 
                alt="Shardeum Logo">
                   
                </div>

                <!-- Right Column -->
                <div class="low-feesright">
                
                <h2>Low Fees. </br> No MEV. Validator- </br> Aligned Economics. </br></h2>
                    <p>
                    At mainnet launch, Shardeum will offer low and stable transaction fees, first-come-first-serve (FCFS) transaction ordering to eliminate MEV, and a unique tokenomics model. Designed for long-term scarcity, SHM aims to power a truly decentralized future.                   
                    
                </div>

            </div>
        </div>

    </div>
</section>


<section id="tier-hero" class="validator tribe nopad -sm played" style="background: #CAFFEF;">
    <div class="max-wrap max-16 pad-wrap">
        
        <!-- OCC Details -->
        <div class="occ max-wrap max-14 pad-wrap has-open ctablock" id="anim0">
            <div class="row spaced">
                
                <!-- Left Column -->
                <div class="validator_conetnt">
                    <h2>Support the Network. Earn SHM as a Validator.</h2>
                    <p>
                    With low hardware requirements, anyone—from students to seasoned developers—be a validator, validate transactions, and help decentralize the network. Your participation secures Shardeum while earning you SHM rewards.                    </p>
                    <a href="https://shardeum.org/occ/" target="_blank" class="cta-btn split has-arr" 
                       data-text="Anyone Can Run A Node" data-wpel-link="external">
                        <span class="cta-txt">Anyone Can Run A Node</span>
                        <span class="cta-arr">
                            <span class="arr">
                                <div class="arr-img">
                                    <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" 
                                         alt="Arrow Icon">
                                </div>
                            </span>
                        </span>
                    </a>
                </div>

                <!-- Right Column -->
                <div class="validator_img">
                  
                        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/04/img.png" 
                              alt="Shardeum Logo">
                    
                </div>

            </div>
        </div>

    </div>
</section>


<section class="control section financial_future">
    <div class="max-wrap pad-wrap header">
        <div class="text-center">
            <h2><?php echo $financial_future_heading;?></h2>
        </div>
    </div>

    <div class="cards-container">
        
                                <?php if (have_rows('financial_data')):
				while (have_rows('financial_data')):
					the_row();
					$financial_heading_ = get_sub_field('financial_heading_');
                    $financial_icon = get_sub_field('financial_icon');
				
?>
    
        <div class="card">
            <img src="<?php echo $financial_icon['url'];?>" alt="<?php echo $financial_icon['url'];?>">
            <a target =
            "<?php echo $financial_heading_['target'];?>" href="<?php echo $financial_heading_['url'];?>"> <?php echo $financial_heading_['title'];?></a>
        </div>
        <?php endwhile; endif; ?>
       
      
   
      
    </div>


</section>

<section id="our-partners-section" class="pt-100 pb-100 has-open played our-partners-section backer-sec">
		<div class="max-wrap max-14">
			<div class="text-center">
				<h2 class="h-open has-br words splitting main -head"><?php echo $backers_heading;?></h2>
			</div>





			<div class="partners-logos">
				<div class="marquee__group">
					<a class="comm-btn"><?php echo $investor_heading;?></a>
					<div class="animate-slide-to-left hover:pause">
					

						    <ul>
                            <?php if (have_rows('investors')):
				while (have_rows('investors')):
					the_row();
					$investor_image_ = get_sub_field('investor_image_');
				
?>
                        <li>
                    <img src="<?php echo $investor_image_['url']; ?>" alt="<?php echo $investor_image_['alt']; ?>">
                </li>
                <?php endwhile; endif; ?>
                                    
                        </ul>

									
						
					</div>
				</div>


				

			</div>

		</div>
	</section>

    <section id="tier-hero" class="tribe nopad -sm played build-sec" style="background: #CAFFEF;">
    <div class="max-wrap max-16 pad-wrap">
        
        <!-- OCC Details -->
        <div class="occ max-wrap max-14 pad-wrap pb-120 has-open ctablock" id="anim0">
            <div class="row spaced">
                
                <!-- Left Column -->
                <div class="build-content">
                    <h2>Build. Deploy. Innovate on Shardeum</h2>
                    <p>
                    Shardeum makes it easy for developers to build, deploy, and optimize decentralized applications (dApps) with EVM compatibility and seamless on-chain transactions.
                    </p>
                    <a href="https://shardeum.org/occ/" target="_blank" class="cta-btn split has-arr" 
                       data-text="Start Building" data-wpel-link="external">
                        <span class="cta-txt">Start Building</span>
                        <span class="cta-arr">
                            <span class="arr">
                                <div class="arr-img">
                                    <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" 
                                         alt="Arrow Icon">
                                </div>
                            </span>
                        </span>
                    </a>
                </div>

                <!-- Right Column -->
                <div class="build-img">
                  
                        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/04/Frame-1991429079.png" 
                              alt="Shardeum Logo">
                    
                </div>

            </div>
        </div>

    </div>
</section>

<?php

	$news_items = get_field('news_articles', 15640);
	$totNews = count($news_items);
	$maxNews = 8;
	if ($totNews > $maxNews) {
		$totNews = $maxNews;
	}

	?>

<section id="home-news" class="nopad vis has-ticker  on pb-120 news-sec" style="margin-top:300px; 
background: linear-gradient(180deg, #CAFFEF -1.41%, #FFFACE 72.02%); ">
<div class="of-wrap">
			<?php
			$ticker_data = get_field('ticker_news');
			if (!empty($ticker_data)) {
				include('ticker.php');
			}
			?>
		</div>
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
	<!-- END NEWS -->
</div>

<!-- END GRADIENT WRAPPER -->

<!-- SECTION: BLOG -->

<style>
       .cards-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background-color: white;
            padding: 20px;
            width: 200px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .card img {
            width: 60px;
            margin-bottom: 10px;
        }
        .card:hover {
            transform: scale(1.05);
        }
        </style>
<?php

get_footer();
?>