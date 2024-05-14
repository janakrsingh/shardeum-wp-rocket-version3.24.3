<?php
 if($shahdev_search_result_empty): ?>
    <p> <?php esc_html('There are no matches for your search.');  ?></p>
<?php else: 
    for($i=$offset; $i<$limit; $i++):        
?>

<div class="module project-mod has-arr-xmov" data-tags="<?=esc_attr($proj_tags[$i])?>">
    <div class="inner">
        
        <div class="txt">
            <div class="mod-logo"><img src="<?=esc_url($proj_logo[$i])?>" alt="<?=esc_attr($proj_name[$i])?>" class="lazy-load"></div>
            <p><strong><?= esc_html($proj_name[$i]);?></strong></p>
            <p><?= esc_html($proj_excerpt[$i]);?></p>
        </div>
        <a href="#" class="overlay-btn full" data-id="<?= esc_attr($proj_id[$i]);?>"></a>
        
        <?php 
        
        // format tags
        $tags = explode(',', $proj_tags[$i]);
        if(count($tags)> 0): ?>
            <div class="tags">
                <?php foreach($tags as $key2=>$row2): if($row2 != ''): ?>
                <a href="#" class="tag"><?= esc_html($row2);?></a>
                <?php endif; endforeach; ?>
            </div>
        <?php endif; ?>
                
    </div>
    <div class="arrow overlay-btn" data-id="<?= esc_attr($proj_id[$i]);?>"><img src="<?php echo esc_url('/wp-content/themes/shardeum/img/global/arrow.svg'); ?>" alt="arrow"></div>
</div>

<?php endfor; 
      endif; 
?>