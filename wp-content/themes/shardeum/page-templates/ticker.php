<div class="ticker-wrap auto-sc tc<?php if($darkticker){echo esc_attr(' dark');} ?>">
	<div class="ticker-rot">

        <?php for($i=0;$i<2;$i++): ?>

            <div class="ticker-bar">
                <div class="masker">
                    <?php if($i == 1){echo '<div class="bdr-lt"></div>';} ?>
                    <div class="scroll-mover">

                    <?php for($n=0;$n<2;$n++): ?>
                        <div class="scroll-group" data-num="<?php echo esc_attr($n+1); ?>">
                            <?php foreach($ticker_data as $key=>$row): ?>
                                <div class="ticker-text"><p><?= esc_html($row['text'])?></p></div>
                                <?php if($key>0): ?>
                                    <div class="ticker-sep"><img src="<?=$GLOBALS['path']?>img/global/icon-shardeum<?php if($darkticker){echo esc_html('-wh');} ?>.svg"></div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <div class="end-spacer"></div>
                        </div>
                    <?php endfor; ?>

                    </div>
                </div>
            </div>

        <?php endfor; ?>

		<div class="ticker-top">
			<div class="shadow"><img src="<?=$GLOBALS['path']?>img/global/ticker-shadow.svg"></div>
			<div class="notch"><img src="<?=$GLOBALS['path']?>img/global/ticker-notch.svg"></div>
		</div>
	</div>
</div>