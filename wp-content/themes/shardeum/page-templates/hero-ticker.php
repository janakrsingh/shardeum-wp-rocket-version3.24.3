<?php for($i=0;$i<2;$i++): ?>

    <div class="scroll-group" data-num="<?php echo ($i+1); ?>">
        <?php   

        // setup ticker
        $ticker_data = get_field('hero_ticker');

        // add duplicates if less than 3 items
        $dup = 1;
        if(count($ticker_data) == 1){$dup = 3;}
        if(count($ticker_data) == 2){$dup = 2;}
        
        ?>

        <?php for($n=0;$n<$dup;$n++): ?>
            <?php foreach($ticker_data as $key=>$row): ?>
                <?php if($ticker != 'flags'): // text only ticker ?>
                    <p class="ticker-text">
                        <?= esc_html($row['text']); ?>
                    </p>
                <?php else: // text and flag ticker ?>
                    <div class="country-gr ticker-text">
						<img src="<?= esc_url($row['flag']); ?>">
						<p>
                            <?= esc_html($row['text']); ?>
                        </p>
					</div>
                <?php endif; ?>
                
            <?php endforeach; ?>
        <?php endfor; ?>          
        <span class="ticker-text end-spacer"></span>
    </div>
<?php endfor; ?>