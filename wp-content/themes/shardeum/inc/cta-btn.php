<?php 

// use global cta
if($btn['global_button'] != ''){
	foreach($GLOBALS['cta'] as $key => $row){

		if(isset($row['cta_btn']['title'])){	
			if($row['cta_btn']['title'] == $btn['global_button']){
				$btn_data = $row['cta_btn'];
			}
		}
	}
}

// use custom cta
else {
	$btn_data = $btn['btn_data'];
}

?>

<!-- cta-btn -->
<?php if(isset($wrapped)){echo '<div>';} ?>
<?php if(isset($btn_data['title'])): ?>
	<a href="<?= esc_url($btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']);?>" class="cta-btn split has-arr <?php if( isset($word) && $word == true){echo esc_attr(' word');} if( isset($sa) && $sa == true){echo esc_attr(' sa');} ?>" data-text="<?= esc_attr($btn_data['title'])?>">

		<span class="cta-txt">
			<?php echo esc_attr($btn_data['title']); ?>
		</span>
		<span class="cta-arr">
			<span class="arr">
				<div class="arr-img">
					<img src="<?php echo get_template_directory_uri(); ?>/img/global/chevron-blue.svg">
				</div>
			</span>
		</span>
	</a>


<?php endif; ?>
<?php if(isset($wrapped)){echo '</div>';} ?>