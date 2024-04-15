<?php 

// use global cta
if($btn['global_button'] != ''){
	foreach($GLOBALS['cta'] as $key => $row){
		if($row['cta_btn']['title'] == $btn['global_button']){
			$btn_data = $row['cta_btn'];
		}
	}
}

// use custom cta
else {
	$btn_data = $btn['btn_data'];
}

?>

<?php if($wrapped){echo '<div>';} ?>
<?php if(isset($btn_data['title'])): ?>
	<a href="<?= esc_url($btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']);?>" class="cta-btn split has-arr <?php if($word == true){echo esc_attr(' word');} if($sa == true){echo esc_attr(' sa');} ?>" data-text="<?= esc_attr($btn_data['title'])?>"></a>
<?php endif; ?>
<?php if($wrapped){echo '</div>';} ?>