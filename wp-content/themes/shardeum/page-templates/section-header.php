<h2 data-splitting="words" class="h-open has-br"><?php echo wp_kses_post($header_data['headline']); ?></h2>

<?php if($header_data['subheader'] != ''): ?>
<p class="h-open blk"><?php echo wp_kses_post($header_data['subheader']); ?></p>
<?php endif; ?>

<?php if(isset($header_data['cta']) && $header_data['cta'] != ''): 
    $btn_data = $header_data['cta']; 
?>
<a href="<?= esc_url($btn_data['url'])?>" target="<?= esc_attr($btn_data['target']);?>" class="cta-btn split has-arr h-open blk fast" data-text="<?= esc_attr($btn_data['title'])?>">

<span class="cta-txt"><?php echo esc_attr($btn_data['title']); ?></span>
<span class="cta-arr">
    <span class="arr">
        <div class="arr-img">
            <img src="<?php echo get_template_directory_uri(); ?>/img/global/chevron-blue.svg">
        </div>
    </span>
</span>
</a>

<?php endif; ?>