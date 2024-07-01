<?php

// get image style
$img_type = esc_html('default');
$GLOBALS['path'] = esc_url($GLOBALS['path']);
$upload_dir = wp_upload_dir();
$upload_url = $upload_dir['baseurl'];
$upload_url = 'https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum';

// partners
if (get_field('post_image') == 'partner') {
	$img_type = esc_html('partner');
	$post_img_file = get_field('post_img_file');
}

// logo or illustration centered
if (get_field('post_image') == 'logo' || get_field('post_image') == 'illus') {
	$img_type = esc_html('float');
	$post_img_file = get_field('post_img_file');

	// default illustration for updates
	if ($post_type == 'updates') {
		if (isset($isFeature)) {
			$post_img_file = $GLOBALS['path'] . 'img/blog/illus-devs-big@2x.png';
		} else {
			$post_img_file = $upload_url . '/2024/07/illus-devs@2x.png';
		}
	}
}

// centered title box on pattern
if (get_field('post_image') == 'textonbg') {
	$img_type = esc_html('text');
	$bgpattern = get_field('post_bgpattern')['pattern'];
}

// set image size (thumb or feature)
if (isset($isFeature)) {
	$minW = 780;
} else {
	$minW = 410;
}
?>

<?php if ($img_type == 'default') : ?>
	<div class="news-img has-follow" style="background-image: url(<?php echo get_the_post_thumbnail_url($post->ID, 'large'); ?>);">
		<img src="<?php echo $upload_url; ?>/2024/07/news-thumb-spacer.png" width="407" height="268">
	<?php endif; ?>

	<?php if ($img_type == 'partner') : 
		?>
		<div class="news-img has-follow has-scale" data-width="<?= $minW ?>" data-min="0" data-limit="2600">
			<img src="<?php echo $upload_url; ?>/2024/07/news-thumb-spacer.png" class="sizer">
			<div class="news-img-float retina scale-container mult
				<?php if (get_field('post_image') == 'logo' && !$isFeature) {
					print esc_attr(' half');
				} ?>">
				<img src="<?= $post_img_file ?>" width="407" height="268"></div>
		<?php endif; ?>

		<?php if ($img_type == 'float') : ?>
			<div class="news-img has-follow has-scale" data-width="<?= $minW ?>" data-min="0" data-limit="2600">
				<img src="<?php echo $upload_url; ?>/2024/07/news-thumb-spacer.png" width="407" height="268" class="sizer">
				<div class="news-img-float retina scale-container mult<?php 
						if (get_field('post_image') == 'logo' && !$isFeature) {
							print esc_attr(' half');
						} ?>"><img src="<?= $post_img_file ?>"></div>
			<?php endif; ?>

			<?php if ($img_type == 'text') : ?>
				<div class="news-img has-follow has-scale" data-width="<?= $minW ?>" data-min="0" data-limit="2600" data-type="<?= $bgpattern ?>">
					<img src="<?php echo $upload_url; ?>/2024/07/news-thumb-spacer.png" class="sizer">
					<div class="news-img-float scale-container">
						<div class="img-title"><?php echo esc_html(get_field('post_bgpattern')['text']); ?></div>
					</div>
				<?php endif; ?>
				<?php include('post-badge.php'); ?>

				<div class="hover-follow"></div>
				<a href="<?php the_permalink(); ?>" class="full"></a>
				</div>

				<?php $isFeature = false; ?>