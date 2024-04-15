<?php for($i=0; $i<2; $i++): ?>

	<div class="project-overlay-module<?php if($i==0){echo esc_attr(' active');} else {echo esc_attr(' next');} ?>">
		<div class="max-wrap">
			<div class="overlay-modal tanbg">
				<div class="close-btn"><span class="icon-close-x"></span></div>		
				<div class="overlay-nav">
					<div class="nav-tab back"><a href="#" class="circ-btn"><?php echo esc_html('Prev');  ?></a></div>
					<div class="nav-tab next"><a href="#" class="circ-btn">
					<?php echo esc_html('Next') ?></a></div>
				</div>
				<div class="overlay-contents">
											
					<div class="overlay-screen project-detail">
						<div class="mod-logo mult"><img src="" alt="" class="proj-logo"></div>
						<p class="xsm list-date mt-50"><?php echo esc_html('LISTED ON'); ?><span class="proj-date"></span></p>
						<p><span class="proj-desc"></span></p>
                        <div class="tags mt-20"></div>

						<div class="project-screens screen-slider mt-50" data-cur="0" data-total="">
							<div class="screens-nav">
								<p><?php echo esc_html('Product Screenshots'); ?></p>
								<div class="slide-arrows"><div>
									<a href="#" class="back slide-arrow off"><img src="<?=$GLOBALS['path']?>img/global/arrow.svg" alt="arrow back"></a>
									<a href="#" class="next slide-arrow"><img src="<?=$GLOBALS['path']?>img/global/arrow.svg" alt="arrow next"></a>
								</div></div>
							</div>
							<div class="modules app mt-20 project-mods">
                                <div class="app-slider has-swipe proj-screens" data-cur="0" data-total="" data-modw="0" data-gap="30" data-max="650" data-swipe-max="650">    
							    </div>
                            </div>
						</div>

					</div>
				</div>
				<div class="share-footer bluebg">
					<nav class="social-links">
						<ul>  
							<li class="proj-twit">
								<div class="icon icon-x"></div>
								<h3> <?php echo esc_html('Twitter'); ?></h3>
								<a href="" target="_blank"></a>
							</li>
							<li class="proj-web">
								<div class="icon icon-globe"></div>
								<h3><?php echo esc_html('Website'); ?></h3>
								<a href="" target="_blank"></a>
							</li>                            
						</ul>
					</nav>
				</div>
			</div>
		</div>
	</div>
<?php endfor; ?>