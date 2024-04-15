<?php 
$GLOBALS['path'] = esc_url($GLOBALS['path']);
foreach($globalPages as $key=>$row): ?>

    <!-- determine if has subnav -->
	<?php if(sizeof($subPages[$key]) > 0){$hasSub = true;} else {$hasSub = false;} ?>
	
    <!-- open item -->
    <li class="<?php if($hasSub){echo esc_attr('has-sub parent ');} if(!$isTopMenu){echo esc_attr('anim');} ?>" data-parent="<?php echo strtolower($row); ?>">
		
        <!-- add dot if top menu -->
        <?php if($isTopMenu): ?><div class="active-dot"></div><?php endif; ?>

        <!-- output link -->
		<a href="<?=$globalPageURLs[$key]?>" class="top"><?=$row?><span class="menu-arrow"><span class="icon-chevron"></span></span></a>
		
        <!-- add subnav if any -->
		<?php if($hasSub): ?>
			<nav class="subnav<?php if(!$isTopMenu){echo esc_attr(' side');} ?>">
                <?php if(!$isTopMenu){echo '<div class="subnav-inner">';} ?>

                    <ul>
                        <?php foreach($subPages[$key] as $key2=>$row2): ?>

                            <!-- determine if has subsubnav -->
	                        <?php $hasSubSub = false; if(isset($subSubPages[$key][$key2])): if(sizeof($subSubPages[$key][$key2]) > 0){$hasSubSub = true;} else {$hasSubSub = false;} endif; ?>

                            <!-- open sub item -->
                            <li data-id="<?php echo strtolower($row2); ?>"<?php if($hasSubSub){echo ' class="has-sub sub"';} ?>>
                                <?php if($hasSubSub && $isTopMenu): ?><div class="bridge"></div><?php endif; ?>

                                <!-- output link -->
                                <a href="<?=$subPageURLs[$key][$key2]?>" target="<?=$subPageTrgs[$key][$key2]?>" <?php if($hasSubSub){echo 'class="top"';} ?>>
                                    
                                    <!-- hover arrow for sublinks -->
                                    <?php if(!$hasSubSub): ?>
                                        <span class="arr"><img src="<?=$GLOBALS['path']?>img/global/arrow-blue.svg"></span><span class="txt"><?=$row2?></span>
                                    
                                    <!-- menu arrow for sub sub menu -->
                                    <?php else: ?>
                                        <?=$row2?><span class="menu-arrow"><span class="icon-chevron"></span></span>
                                    <?php endif; ?>
                                </a>
                            
                                <!-- add sub sub menu if any -->
		                        <?php if($hasSubSub): ?>

                                    <nav class="<?php if(!$isTopMenu){echo esc_attr('subnav side');} ?> subsubnav">
                                        <?php if(!$isTopMenu): ?><div class="subnav-inner"><?php endif; ?>
											<ul>
                                                <?php if(isset($subSubPages[$key][$key2])): foreach($subSubPages[$key][$key2] as $key3=>$row3): ?>
                                                    <li><a href="<?=$subSubPageURLs[$key][$key2][$key3]?>" target="<?=$subSubPageTrgs[$key][$key2][$key3]?>"><span class="arr"><img src="<?=$GLOBALS['path']?>img/global/arrow-blue.svg"></span><span class="txt"><?=$row3?></span></a></li>
                                                <?php endforeach; endif; ?>	
											</ul>
                                        <?php if(!$isTopMenu): ?></div><?php endif; ?>
									</nav>
                                
                                <!-- close sub sub menu -->
                                <?php endif; ?>
                            
                            <!-- close sub item -->
                            </li>

                        <?php endforeach; ?>
                    </ul>
                    
                <?php if(!$isTopMenu){echo '</div>';} ?>
			</nav>	
		<?php endif; ?>

	</li>
<?php endforeach; ?>