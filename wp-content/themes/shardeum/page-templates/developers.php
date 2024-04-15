<?php

/*
Template Name: Developers
*/

get_header(); 

?>

<!-- SECTION: HERO -->

<section id="tier-hero" class="aquabglt dev nopad has-open has-shape has-ticker-sm">
	<?php $hasImg = true; include('tier-hero.php'); ?>
</section>

<!-- END HERO -->

<!-- SECTION: BUILDING -->

<section id="dev-building" class="aquabglt pt-120 pb-20 has-open ctablock">
    <div class="max-wrap">
        <header>
			<?php $header_data = get_field('buckets_header'); include('section-header.php'); ?>
        </header>

        <div class="bucket-ctas mt-80">

			<?php 

			$cols = array('aqua','green','orange','pink');
			$buckets = get_field('dev_buckets');

			foreach($buckets as $key=>$row): ?>

				<div class="bucket <?=$cols[$key]?>bg bdr has-arr-xmov has-follow anim">
					<div class="top">
						<h2 class="head-anim">0<?php echo ($key+1); ?></h2>
						<div class="bucket-img svg-sized auto-sc"><img src="<?=$GLOBALS['path']?>img/developers/build-item<?php echo ($key+1); ?>.svg"></div>
					</div>
					<div class="bot bdr">
						<h3><?=$row['title']?></h3>
						<p><?=$row['desc']?></p>
						<div class="arrow"><img src="<?=$GLOBALS['path']?>img/global/arrow.svg" alt="arrow"></div>
					</div>
					<div class="hover-follow"></div>
					<a href="<?=$row['link']['url']?>" target="<?=$row['link']['target']?>" class="full"></a>
				</div>
			
			<?php endforeach; ?>
 
        </div>

    </div>
</section>

<!-- END BUILDING -->





<!-- SECTION: CALLOUT -->

<section id="dev-callout" class="cols aquabglt pt-120 pb-20">
	<div class="max-wrap">

        <div class="row spaced">

            <?php $nl_which_place = 'developers'; include('dev-newsletter-callout.php'); ?>
			<?php $callout_data['global_callout'] = 'Partner'; $size = 'half'; include('dev-callout-module.php'); ?>

        </div>
        
	</div>
</section>

<!-- END CALLOUT -->





<!-- SECTION: FEATURES -->

<section id="dev-features" class="aquabglt pt-80 has-open ctablock">
    <div class="max-wrap max-14">
        
        <div class="row spaced">
            <div class="col left">
				<?php $header_data = get_field('features_header'); include('section-header.php'); ?>
            </div>

            <div class="col right items-list">

				<?php $features_data = get_field('features_buckets'); foreach($features_data as $key=>$row): ?>
					<div class="feature-item bdr anim"><div class="inner">
						<div class="bucket-img svg-sized"><img src="<?=$row['image']?>"></div>
						<h3 class="head-anim"><?=$row['title']?></h3>
						<div class="bot"><?=$row['desc']?></div>
					</div></div>		
				<?php endforeach; ?>
 
            </div>
        </div>

    </div>
</section>

<!-- END FEATURES -->





<!-- SECTION: RESOURCES -->

<section id="dev-resources" class="tanbg rounded-top pt-100 has-open has-yt">
    <div class="max-wrap max-14">

        <header>
			<?php $header_data = get_field('resources_header'); include('section-header.php'); ?>
        </header>

        <div class="mod-grid vid-grid mt-80">

			<?php $vids = get_field('resources_buckets'); foreach($vids as $key=>$row): ?>
				
            <div class="vid-item">
                <div class="vid-img-wrap">
                    <div class="vid-img lazy-load bg" data-src="<?=$row['image']?>">
                        <img src="<?=$GLOBALS['path']?>img/global/news-thumb-spacer.png">
                        <div class="vid-cover"></div>
                        <div class="play-circ"><div class="inner"><p>play</p></div></div>                        
                    </div>
                </div>
                <div class="vid-text">                
                    <h3><a href="#" class="title"><?=$row['title']?></a></h3>
                    <p class="sm"><?=$row['desc']?></p>
                </div>
                <a href="#" class="full overlay-btn yt" data-id="<?=$row['youtube_id']?>"></a>
            </div>

			<?php endforeach; ?>
			
        </div>

		<?php $btn = get_field('youtube_channel_btn'); if($btn != ''): ?>
			<div class="cta cn mt-50">
				<a href="<?=$btn['url']?>" target="<?=$btn['target']?>" class="cta-btn split has-arr has-icon" data-text="<?=$btn['title']?>" data-icon="developers/icon-youtube.svg"></a>
			</div>
		<?php endif; ?>

    </div>
</section>

<!-- END RESOURCES -->





<!-- SECTION: COMMUNITY -->

<section id="dev-community" class="community-mod gradbg2 rounded-top mt-50 pt-120 has-open plax-grp" data-plax-mov="250" data-plax-st="top bottom">
	<div class="max-wrap max-14">

		<div class="row spaced top">
			<div class="col left">
				<?php $header_data = get_field('community_header','option'); include('section-header.php'); ?>
				<?php if(get_field('community_cta','option') != ''): ?>
				<div class="cta-group mt-20 nobr h-open blk">
					<?php $cta = get_field('community_cta','option'); include('section-cta.php'); ?>
				</div>
				<?php endif; ?>
			</div>
			<div class="col right">
				<div class="background auto-sc tl">
					<div class="base has-plax" data-depth="1.1"><img data-src="<?=$GLOBALS['path']?>img/global/community-img@2x.png" class="lazy-load" alt=""></img>
				</div>
			</div>
		</div>

	</div>
</section>

<!-- END COMMUNITY -->





<!-- GLOBAL: OVERLAY -->

<?php include('video-overlay.php'); ?>

<!-- END OVERLAY -->





<?php 
	
get_footer(); 

?>