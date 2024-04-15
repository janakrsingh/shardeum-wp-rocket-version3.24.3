<?php foreach($news_items as $key=>$row): 

// filter by date if applicable
$included = true;
if(!empty($qyear)){
	$year = explode(', ', $row['date']);
	if($year[1] != $qyear){
		$included = false;
	}
}

// filter by limit if applicable
if(isset($limit)){
	if($key<$limit){
		$included = true;
	}
}

if($included):

// shorten titles
$maxchar = 60;
$titleraw = wp_kses_post($row['title']);

if(strlen($titleraw)>$maxchar){
	$title = preg_replace('/\s+?(\S+)?$/', '', substr($titleraw, 0, $maxchar)) . ' [...]';
} else {
	$title = $titleraw;
}

// format excerpt
$excerpt = $row['desc'];
$excerpt = substr($excerpt, 0, 200);
$excerpt = substr($excerpt, 0, strrpos($excerpt, ' ')) . "...";
$excerpt = wp_kses_post($excerpt);

$row['link'] = esc_url($row['link']);
$row['image'] = esc_url($row['image']);
$row['date'] = esc_html($row['date']);
$row['pub'] = esc_html($row['pub']);
?>

<div class="news-item module">
	<div class="news-img has-follow" style="background-image: url(<?=$row['image']?>);">
		<img src="<?=$GLOBALS['path']?>img/global/news-thumb-spacer.png">	
		<div class="brand-circ"><img src="<?=$GLOBALS['path']?>img/global/logo-mark.svg"></div>
		<div class="hover-follow"></div>
		<a href="<?=$row['link']?>" target="_blank" class="full"></a>
	</div>
	<div class="news-text">
		<time><?= $row['date'];?></time>
		<p class="pub sm"><strong><?=$row['pub']?></strong></p>
		<h3><a href="<?=$row['link']?>" target="_blank" class="title"><?= esc_html($title); ?></a></h3>
		<p class="sm"><?=$excerpt?></p>
	</div>
	<?php if($row['author'] != ''): ?>
	<div class="news-byline">
		<h5><?php esc_html('Written By'); ?></h5>
		<p><?= esc_html($row['author']); ?></p>
	</div>
	<?php endif; ?>
</div>
			
<?php endif; endforeach; ?>