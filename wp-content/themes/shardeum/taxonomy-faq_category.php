<?php get_header(); ?>
<section id="tier-hero" class="basic">
	<div class="max-wrap">
		<header>
			<h1><?= single_term_title('', false)  ?></h1>
            <p id="breadcrumbs">
                <span><span>
                    <a href="<?php echo site_url('');?>" data-wpel-link="internal">Home</a></span>
                     » <span><a href="<?php echo site_url('/faq/');?>" data-wpel-link="internal">FAQs</a></span> » 
                     <span class="breadcrumb_last" aria-current="page"><?= single_term_title('', false)  ?></span></span>
                </p>

                <header class="filter-wrap max-wrap max-14">
		<div class="filter-set lt">
		<div class="filter-choice">
		</div>
		<div class="filter-options" style="display: none; translate: none; rotate: none; scale: none; opacity: 0; transform: translate(0px, -10px); z-index: 999;">
			<ul class="bdr">
				
				<li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/blockchain-basics" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">Blockchain Basics</span></a></li><li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/shardeum-announcements" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">Announcements</span></a></li><li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/shardeum-news" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">Shardeum News</span></a></li><li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/shardeum-ecosystem" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">Ecosystem</span></a></li><li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/shardeum-features" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">Shardeum Innovations</span></a></li><li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/shardeum-tutorials" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">Tutorials</span></a></li><li><a href="https://projects.theglobalwebdev.com/shardeum/blog/category/shardeum-occ" data-wpel-link="internal"><span class="arr" style="translate: none; rotate: none; scale: none; transform: translate(-20px, 0px); opacity: 0;"><img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg"></span><span class="txt" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); color: rgb(0, 0, 0);">OCC</span></a></li>
			</ul>
		</div>
	</div>
	
	
</header>

		</header>
        <div class="search-wrap bdr faq-search-container">
			<form id="faq-search-form" name="search-form"  method="post">
				<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" placeholder="Search" autocomplete="off" />
				<input type="hidden" name="s_page" value="1">
				<input type="hidden" name="post_type" value="post">
				<input type="hidden" name="faq_page_id" id="faq_page_id" value="<?php echo $page_id;?>" />
				<button type="submit"><img src="<?= esc_url($GLOBALS['path']); ?>img/blog/search-icon.svg"></button>
			</form>
		</div>
		<div id="faq-search_auto_fill">
				<ul style="list-style: none;"></ul>
		</div>
		
	</div>
</section>

<section id="side-module" class="start-pin dsk-only" style="translate: none; rotate: none; scale: none; transform: translate3d(0px, 0px, 0px); inset: 0px auto auto 0px; margin: 0px; width: 1585px; height: 0px; padding: 0px 50px;">
   <div class=" ">
      <div class="max-wrap max-14">
         <div class="side-subnav subnav">
          
            <?php
                $taxonomy = 'faq_category'; // Replace with your custom taxonomy
                $terms = get_terms(array(
                    'taxonomy' => $taxonomy,
                    'hide_empty' => false, // Change to true to hide empty terms
                    'orderby' => 'date',
                    'order' => 'ASC'
                ));
               if( !empty($terms)){     
                ?>
                    <ul>
                        <?php 
                            foreach( $terms as $key_terms => $val_terms){
                        ?>
                        <li class="">
                            <a href="<?php echo site_url('/blog/faq-category/'.$val_terms->slug.'/')?>" data-wpel-link="internal">
                            <span class="arr">
                                <img src="https://projects.theglobalwebdev.com/shardeum/wp-content/themes/shardeum/img/global/arrow-blue.svg">
                            </span>
                            <span class="txt"><?php echo $val_terms->name;?></span>
                          </a>
                       </li>
                        <?php } ?>
                    </ul>
            <?php } ?>
         </div>
      </div>
   </div>
</section>
<section id="generic-body" class="has-sidenav pb-100">
   <div class="max-wrap max-14">
      <div class="bodycopy content-block">
         <div class="inner-wrap">
            <div id="ez-toc-container" style="display:none;" class="ez-toc-v2_0_66_1 ez-toc-wrap-left counter-hierarchy ez-toc-counter ez-toc-white ez-toc-container-direction">
               <div class="ez-toc-title-container">
                  <p class="ez-toc-title ">Table of Contents</p>
                  <span class="ez-toc-title-toggle">
                     <a href="#" class="ez-toc-pull-right ez-toc-btn ez-toc-btn-xs ez-toc-btn-default ez-toc-toggle ez-toc-loaded" aria-label="Toggle Table of Content">
                        <span class="ez-toc-js-icon-con">
                           <span class="">
                              <span class="eztoc-hide" style="display:none;">Toggle</span>
                              <span class="ez-toc-icon-toggle-span">
                                 <svg style="fill: #999;color:#999" xmlns="http://www.w3.org/2000/svg" class="list-377408" width="20px" height="20px" viewBox="0 0 24 24" fill="none">
                                    <path d="M6 6H4v2h2V6zm14 0H8v2h12V6zM4 11h2v2H4v-2zm16 0H8v2h12v-2zM4 16h2v2H4v-2zm16 0H8v2h12v-2z" fill="currentColor"></path>
                                 </svg>
                                 <svg style="fill: #999;color:#999" class="arrow-unsorted-368013" xmlns="http://www.w3.org/2000/svg" width="10px" height="10px" viewBox="0 0 24 24" version="1.2" baseProfile="tiny">
                                    <path d="M18.2 9.3l-6.2-6.3-6.2 6.3c-.2.2-.3.4-.3.7s.1.5.3.7c.2.2.4.3.7.3h11c.3 0 .5-.1.7-.3.2-.2.3-.5.3-.7s-.1-.5-.3-.7zM5.8 14.7l6.2 6.3 6.2-6.3c.2-.2.3-.5.3-.7s-.1-.5-.3-.7c-.2-.2-.4-.3-.7-.3h-11c-.3 0-.5.1-.7.3-.2.2-.3.5-.3.7s.1.5.3.7z"></path>
                                 </svg>
                              </span>
                           </span>
                        </span>
                     </a>
                  </span>
               </div>
               <nav>
                  <ul class="ez-toc-list ez-toc-list-level-1 ">
                     <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-1" href="#How_can_I_contribute_to_Shardeum_especially_if_I_am_not_from_a_technical_background" title="How can I contribute to Shardeum especially if I am not from a technical background?">How can I contribute to Shardeum especially if I am not from a technical background?</a></li>
                     <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-2" href="#I_am_a_full-stack_developer_How_can_I_help_in_development_activities_at_Shardeum" title="I am a full-stack developer. How can I help in development activities at Shardeum?">I am a full-stack developer. How can I help in development activities at Shardeum?</a></li>
                     <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-3" href="#Will_I_get_an_opportunity_to_be_a_committer_in_the_future_by_consistently_contributing_to_the_project" title="Will I get an opportunity to be a committer in the future by consistently contributing to the project?">Will I get an opportunity to be a committer in the future by consistently contributing to the project?</a></li>
                     <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-4" href="#What_is_the_Shardeum_Bug_Bounty_Program_and_how_can_I_participate_in_it" title="What is the Shardeum Bug Bounty Program, and how can I participate in it?">What is the Shardeum Bug Bounty Program, and how can I participate in it?</a></li>
                     <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-5" href="#How_does_Shardeum_plan_to_utilize_the_5_allocated_for_ecosystem_airdrops_and_how_can_I_participate_in_airdrops" title="How does Shardeum plan to utilize the 5% allocated for ecosystem &amp; airdrops, and how can I participate in airdrops?">How does Shardeum plan to utilize the 5% allocated for ecosystem &amp; airdrops, and how can I participate in airdrops?</a></li>
                     <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-6" href="#Having_recently_joined_the_Shardeum_community_have_I_missed_the_airdrop_opportunity" title="Having recently joined the Shardeum community, have I missed the airdrop opportunity?">Having recently joined the Shardeum community, have I missed the airdrop opportunity?</a></li>
                  </ul>
               </nav>
            </div>
            <?php
                 $term = get_queried_object();
                 $term_id = $term->term_id;
                  // Arguments for WP_Query
                $args = array(
                    'post_type' => 'faq', // Replace 'faq' with your custom post type
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'faq_category', // Replace 'faq_category' with your custom taxonomy
                            'field'    => 'term_id',
                            'terms'    => $term_id,
                        ),
                    ),
                );

                // Query posts
                $the_query = new WP_Query($args);

                // Loop through posts
                if ($the_query->have_posts()) :
                    while ($the_query->have_posts()) : $the_query->the_post();
                    $post_id = get_the_ID(); // Get the current post ID

                        ?>
                        <div class="post" id="post-id-<?php echo $post_id;?>">
                            <h2 id="0-toc-title" style="margin-top:45px" class="wp-block-heading"><?php the_title(); ?></h2>
                            <?php the_content(); ?>
                        </div>
                        <?php
                    endwhile;
                else :
                    echo '<p>No posts found11</p>';
                endif;
            ?>
         </div>
      </div>
   </div>
</section>

<?php get_footer(); ?>




