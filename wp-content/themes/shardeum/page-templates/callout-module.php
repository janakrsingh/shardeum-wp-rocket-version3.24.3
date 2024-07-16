<?php 
if($callout_data != ''){
	foreach($GLOBALS['callouts'] as $key => $row){
		if($row['name'] == $callout_data['global_callout']){
			$co_title = esc_attr(strtolower($row['name']));
			$co_img = esc_url($row['image']);
            $co_headline = esc_html($row['headline']);
            $co_body = esc_html($row['body']);
            $co_cta = $row['cta_btn'];
		}
	}
}
?>

<div class="callout-module bdr <?php echo $co_title; if($size == 'full'){echo esc_attr(' full');} else {echo esc_attr(' half valign');} ?>">
	<?php if($size == 'half'): ?><div class="inner"><?php endif; ?>
		<div class="callout-img"><div><img src="<?=$co_img?>" alt="<?php echo $co_headline; ?>"></div></div>
		<div class="callout-text">
			<h3><?=$co_headline?></h3>
			<p><?=$co_body?></p>
		</div>
		<div class="cta">
			<?php /* button */ if($co_cta != ''): ?>
				<a href="<?php echo $co_cta['url']; ?>" target="<?php echo esc_attr($co_cta['target']); ?>" class="cta-btn split has-arr" data-text="<?php echo esc_attr($co_cta['title']); ?>">
					<span class="cta-txt"><?php echo esc_attr($co_cta['title']); ?></span>
					<span class="cta-arr">
						<span class="arr">
							<div class="arr-img">
							  <img src="<?php echo get_template_directory_uri(); ?>/img/global/chevron-blue.svg">
							</div>
						</span>
					</span>
				</a>
			<?php else: ?>
				<?php /* form */ if($co_title == 'newsletter'){sh_get_newsletter_form($nl_which_place); } ?>
			<?php endif; ?>
		</div>
	<?php if($size == 'half'): ?></div><?php endif; ?>
</div>