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
$banner_link  = get_field('banner_link_1');
$banner_link_2  = get_field('banner_link_2');
?>
<section id="home-community" class="community-mod pt-120 has-open plax-grp banner-mainnet" style="background: linear-gradient(0deg, #CAFFEF 13.46%, #FFFACE 78.64%, #FFDFCD 132.65%);">
    <div class="max-wrap max-14">
        <div class="text-center">
            <?php if ($banner_heading || $banner_sub_heading_): ?>
                <h2 class="h-open has-br words splitting">
                    <?php echo esc_html($banner_heading); ?><br>
                    <?php echo esc_html($banner_sub_heading_); ?>
                </h2>
            <?php endif; ?>
        </div>

        <div class="row spaced top">
            <div class="col left">
                <?php 
                print_r($banner_link);
                ?>
                <?php if ($banner_text): ?>
                    <p class="h-open blk"><?php echo esc_html($banner_text); ?></p>
                <?php endif; ?>
                <div class="cta-group mt-20 nobr h-open blk">
                    <?php if (!empty($banner_link['url']) && !empty($banner_link['title'])): ?>
                        <a href="<?php echo esc_url($banner_link['url']); ?>" class="cta-btn split has-arr">
                            <span class="cta-txt"><?php echo $banner_link['title']; ?></span>
                            <span class="cta-arr">
                                <span class="arr">
                                    <div class="arr-img">
                                        <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" alt="Arrow Icon">
                                    </div>
                                </span>
                            </span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo $banner_link_2['url'];?>" target="<?php echo $banner_link_2['target'];?>" class="ul-btn"><?php echo $banner_link_2['title'];?></a>
                </div>
            </div>

            <div class="col right">
                <div class="background auto-sc tl right_globe">
                    <div class="base has-plax" data-depth="1.1">
                        <img width="1122" height="751" src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/04/Frame-1991429069.png" alt="Community Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<section  id="tier-hero" class="low-fees tribe nopad -sm played" style="background: #FCFAEF;">
    <div class="max-wrap max-16 pad-wrap">
        <div class="occ max-wrap max-14 pad-wrap has-open ctablock">
            <div class="row spaced">
                <?php $low_fee_image = get_field('low_fee_image'); ?>
                <div class="logfeesimg">
                    <?php if (!empty($low_fee_image['url'])): ?>
                        <img src="<?php echo esc_url($low_fee_image['url']); ?>" alt="<?php echo esc_attr($low_fee_image['alt']); ?>">
                    <?php endif; ?>
                </div>

                <div class="low-feesright">
                    <?php if ($heading = get_field('low_fee_heading')): ?>
                        <h2><?php echo esc_html($heading); ?></h2>
                    <?php endif; ?>
                    <p><?php echo esc_html(get_field('low_fee_text')); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="tier-hero"  class="validator tribe nopad -sm played" style="background: #CAFFEF;">
    <div class="max-wrap max-16 pad-wrap">
        <div class="occ max-wrap max-14 pad-wrap has-open ctablock">
            <div class="row spaced">
                <div class="validator_conetnt">
                    <?php if ($support_heading = get_field('support_heading')): ?>
                        <h2><?php echo esc_html($support_heading); ?></h2>
                    <?php endif; ?>
                    <p><?php echo esc_html(get_field('support_text')); ?></p>

                    <?php $support_link = get_field('support_url'); ?>
                    <?php if (!empty($support_link['url']) && !empty($support_link['title'])): ?>
                        <a href="<?php echo esc_url($support_link['url']); ?>" target="<?php echo esc_attr($support_link['target'] ?? '_self'); ?>" class="cta-btn split has-arr">
                            <span class="cta-txt"><?php echo $support_link['title']; ?></span>
                            <span class="cta-arr">
                                <span class="arr">
                                    <div class="arr-img">
                                        <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg" alt="Arrow Icon">
                                    </div>
                                </span>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="validator_img">
                    <?php $validator_image = get_field('support_image'); ?>
                    <?php if (!empty($validator_image['url'])): ?>
                        <img src="<?php echo esc_url($validator_image['url']); ?>" alt="<?php echo esc_attr($validator_image['alt']); ?>">
                    <?php endif; ?>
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
                    <h2><?php echo get_field('deploy_heading');?></h2>
                    <p>
                    <?php echo get_field('deploy_text_');?>                    </p>
                    <?php $support__link = get_field('deploy_link');?>
                    <a href="<?php $support__link['url'];?>" target="<?php $support__link['target'];?>" class="cta-btn split has-arr" 
                       data-text="<?php echo $support__link['title'];?>" data-wpel-link="external">
                        <span class="cta-txt"><?php echo  $support__link['title'];?></span>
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
                <?php $deploy_image = get_field('deploy_image');?>

                <div class="build-img">
                  
                        <img src="<?php echo $deploy_image['url'];?>" 
                              alt="<?php echo $deploy_image['alt'];?>">
                    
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