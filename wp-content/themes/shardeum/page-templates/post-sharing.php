<section id="sharing-module" class="start-pin dsk-only has-form">
	<div class="sharing-wrap">
        <div class="max-wrap">

            <div class="newsletter-callout side-content bdr">
                <div class="img retina"><img src="<?=$GLOBALS['path']?>/img/global/callout-shard@2x.png" alt="The Shard"></div>
                <div class="max-wrap">
                    <p class="commonh3"><?php echo esc_html('Sign up for The Shard community newsletter'); ?></p>
                    <p><?php echo esc_html('Stay updated on major developments about Shardeum.'); ?></p>
                </div>
                <?php sh_get_newsletter_form($nl_which_place); ?>
            </div>

            <div class="post-sharing side-content mt-50">
                <ul>	
                    <li class="title">
                        <p class="commonh3">
                            <?php esc_html_e('Share') ?>
                        </p>
                    </li>
                    <?php include('post-share-content.php'); ?>
                </ul>
            </div>

        </div>
	</div>
</section>