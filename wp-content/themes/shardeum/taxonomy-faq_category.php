<?php get_header(); ?>
<section id="tier-hero" class="basic custom-taxonomy-pg">
	<div class="max-wrap">
    <p id="breadcrumbs">
                <span>
                   <span>
                    <a href="<?php echo site_url('');?>" data-wpel-link="internal">Home</a></span>
                     » <span><a href="<?php echo site_url('/faq/');?>" data-wpel-link="internal">FAQs</a></span> »
                     <span class="breadcrumb_last" aria-current="page"><?= single_term_title('', false)  ?></span>
                </span>
            </p>
		<header>
        <h1><?= single_term_title('', false)  ?></h1>
            
            <div class="filter-wrap max-wrap max-14">
               <div class="filter-set lt">
               </div>
               <div class="filter-set rt search">
                  <div class="search-wrap bdr">
                     <form id="faq-search-form" name="search-form"  method="post">
                        <input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" placeholder="Search" autocomplete="off" />

                        <div class="loader_button_wrapper shardeum_search_loader">
						         <?php echo '<img src="' . esc_url(get_template_directory_uri()) . '/img/global/wp-ajax-loader.gif" id="wp_ajax_loader"/>'; ?>
					         </div>


                        <input type="hidden" name="s_page" value="1">
                        <input type="hidden" name="post_type" value="post">
                        <input type="hidden" name="faq_page_id" id="faq_page_id" value="<?php echo $page_id;?>" />
                        <button type="submit"><img src="<?= esc_url($GLOBALS['path']); ?>img/blog/search-icon.svg"></button>
                     </form>
                  </div>
                  <div id="search_auto_fill">
                        <ul style="list-style: none;"></ul>
                  </div>
                  <div class="search-btn mob">
                        <div class="open-btn"><img src="<?php echo site_url('/wp-content/themes/shardeum/img/blog/search-icon.svg') ?>"></div>
                        <div class="close-btn"><span class="icon-close-x"></span></div>
                     </div>
                  </div>
               </div>
    </header>
      
      <section id="side-module" class="start-pin dsk-only" style="translate: none; rotate: none; scale: none; transform: translate3d(0px, 0px, 0px); inset: 0px auto auto 0px; margin: 0px; width: 1585px; height: 0px; padding: 0px 50px;">
          <div class=" ">
             <div class=" max-14">
                <div class="side-subnav subnav">
                  <?php
                  $taxonomy = 'faq_category'; // Replace with your custom taxonomy
                  $terms = get_terms(array(
                     'taxonomy' => $taxonomy,
                     'hide_empty' => false, // Change to true to hide empty terms
                     'orderby' => 'date',
                     'order' => 'ASC'
                  ));
                    
                    if( !empty($terms)){   ?>
                    <ul>
                        <?php  foreach( $terms as $key_terms => $val_terms){ 
                          $term_link = get_term_link( $val_terms );
                          ?>
                        <li class="">
                            <a href="<?php echo $term_link ?>" data-wpel-link="internal">
                            <span class="arr">
                                <img src="<?php echo site_url('wp-content/themes/shardeum/img/global/arrow-blue.svg');?>">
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

   <section id="generic-body" class="has-sidenav custom-sidenav pb-100">
      <div class="max-14">
        <header class="filter-wrap mob">
          <div class="filter-set lt">
              <div class="filter-choice">
                 <div class="menu-arrow"><img src="<?php echo site_url('wp-content/themes/shardeum/img/global/chevron-down-blk.svg')?>"></div>
              </div>

              <div class="filter-options wide">
                 <?php
                    if( !empty($terms)){ ?>
                       <ul>
                          <?php  foreach( $terms as $key_terms => $val_terms){ ?>
                             <li class="">
                                <a href="<?php echo site_url('/blog/faq/'.$val_terms->slug.'/')?>" data-wpel-link="internal">
                                <span class="arr">
                                   <img src="<?php echo site_url('wp-content/themes/shardeum/img/global/arrow-blue.svg');?>">
                                </span>
                                <span class="txt"><?php echo $val_terms->name;?></span>
                             </a>
                          </li>
                        <?php } ?>
                       </ul>
                    <?php } ?>
                </div>
            </div>
        </header>

            <div class="bodycopy content-block custom-content-block">
               <div class="inner-wrap">
                  <!-- START : TABLE OF CONTENT CUSTOM -->
                  <div id="ez-toc-container"  class="custom-table-content ez-toc-v2_0_66_1 ez-toc-wrap-left counter-hierarchy ez-toc-counter ez-toc-white ez-toc-container-direction">
                     <div class="ez-toc-title-container custom-tt-container">
                        <p class="ez-toc-title ">Table of Contents</p>
                        <span class="ez-toc-title-toggle">
                        </span>
                     </div>

                     <nav>
                     <?php
                     $term = get_queried_object();
                     $term_id = $term->term_id;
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
                     ?>
                        <ul class="ez-toc-list custom-ez-toc-list ez-toc-list-level-1 ">
                        <?php
                        if ($the_query->have_posts()) :
                        while ($the_query->have_posts()) : $the_query->the_post();
                        $post_id = get_the_ID(); // Get the current post ID

                              ?>
                           <li class="ez-toc-page-1 ez-toc-heading-level-2"><a class="ez-toc-link ez-toc-heading-1" href="#post-id-<?php echo $post_id;?>" title="<?php the_title(); ?>"><?php the_title(); ?></a></li>
                     <?php
                           endwhile;
                     else :
                        echo '<p>No posts found</p>';
                     endif; ?>
                           </ul>
                     </nav>
                  </div>
                  <!--   -->
                  <?php
                     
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
                        echo '<p>No posts found</p>';
                     endif;
                  ?>
               </div>
            </div>
      </div>
   </section>
  </div>
</section>



<?php get_footer(); ?>




