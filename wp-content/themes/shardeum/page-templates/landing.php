<?php

/*
Template Name: Landing
*/
get_header();
$GLOBALS['path'] = esc_url($GLOBALS['path']);
$GLOBALS['url'] = esc_url($GLOBALS['url']);
$banner_heading = get_field('banner_heading');
$event_heading = get_field('event_heading');
$event_data = get_field('event_data');
$join_section_heading = get_field('join_section_heading');
$join_section_subheading = get_field('join_section_subheading');
$proof_of_community_heading = get_field('proof_of_community_heading');

?>

<section id="home-buckets" class="pt-100 pb-100 has-open played">
	<div class="max-wrap max-14">
		<div class="text-center">
			<?php if ($banner_heading) { ?>
				<h3 class="h-open has-br words splitting main -head"
					style="font-size:38px !important ;margin: 0 0 30px!important;"></h3>
				<?php echo $banner_heading; ?></h3>
			<?php } ?>
			<?php
			$header_data = get_field('buckets_header');
			if (!empty($header_data)) {
				include('section-header.php');
			}
			?>
		</div>
		<div id="home-solve" class="buckets spaced mt-50 has-open" data-start="70%">
			<?php
			$cols = array('pink', 'green', 'aqua');
			$buckets = get_field('intro_buckets');

			foreach ($buckets as $key => $row): ?>
				<div class="bucket" data-num="<?php echo esc_attr($key + 1); ?>">
					<div class="card-wrap">
						<div style="display:none;" class="num <?= esc_attr($cols[$key]); ?>bg bdr">
							0<?php echo esc_html($key + 1); ?></div>
						<div class="bucket-img">
							<img data-src="<?= esc_url($row['image']) ?>" class="lazy-load"
								alt="<?php echo esc_html($row['title']); ?>">
						</div>
						<h3><?= esc_html($row['title']); ?></h3>
						<p><?= esc_html($row['desc']); ?></p>
					</div>
				</div>

			<?php endforeach; ?>
		</div>

		<?php if (get_field('section_cta') != ''): ?>
			<div class="cta-group cn mt-50">
				<?php
				$cta = get_field('section_cta');
				if (!empty($cta)) {
					include('section-cta.php');
				}
				?>
			</div>
		<?php endif; ?>


	</div>
</section>


<section id="team-buckets" class="pt-100 pb-100 has-open played">
	<div class="max-wrap max-14">
		<!-- Events Section -->
		<?php if ($event_heading) { ?>
			<div class="text-center">
				<h2 class="h-open"><?php echo $event_heading; ?></h2>
			</div>
		<?php } ?>

		<div id="home-solve" class="buckets spaced mt-50 has-open played" data-start="70%">
			<?php if (have_rows('event_data')):
				while (have_rows('event_data')):
					the_row();
					$event_icon = get_sub_field('event_icon');
					$event_section_heading = get_sub_field('event_section_heading');
					$event_subheading = get_sub_field('event_subheading');
					$event_content = get_sub_field('event_content');

					// Get the row index to assign classes dynamically
					$row_index = get_row_index();
					$left_class = '';

					// Assign classes based on row index
					if ($row_index == 1) {
						$left_class = ''; // No additional class for "Meetups"
					} elseif ($row_index == 2) {
						$left_class = 'workshops';
					} elseif ($row_index == 3) {
						$left_class = 'cmpus';
					}
					?>

					<!-- Dynamic Event Section -->
					<div class="bucket row align-items-center mb-4" data-num="<?php echo esc_attr($row_index); ?>">
						<div class="event-left <?php echo esc_attr($left_class); ?>">
							<div class="icon-wrap">
								<img src="<?php echo esc_url($event_icon['url']); ?>"
									alt="<?php echo esc_attr($event_icon['alt']); ?>" class="event-icon">
							</div>
							<h3><?php echo esc_html($event_section_heading); ?></h3>
						</div>
						<div class="event-right">
							<h4><?php echo esc_html($event_subheading); ?></h4>
							<p><?php echo esc_html($event_content); ?></p>
						</div>
					</div>

				<?php endwhile; endif; ?>
		</div>
	</div>


	<div id="student-pathways" class="pt-100 pb-100">
		<div class="max-wrap max-14">
			<!-- Section Header -->
			<div class="text-center">
				<?php if ($join_section_heading) { ?>
					<h2 class="h-open"><?php echo $join_section_heading; ?></h2>
				<?php } ?>
				<p class="section-description"><?php echo $join_section_subheading; ?></p>
			</div>

			<!-- Pathways Section -->
			<div class="pathways mt-50 row align-items-center">

				<?php if (have_rows('join_data')):
					while (have_rows('join_data')):
						the_row();
						$join_data_heading = get_sub_field('join_data_heading');
						$join_data_subheading = get_sub_field('join_data_subheading');
						$join_link = get_sub_field('join_link'); ?>
						<!-- Student Pathway -->
						<div class="col-md-6 text-center mb-4 student-ent">
							<div class="pathway-card">
								<h3 class="join-head"><?php echo $join_data_heading; ?></h3>
								<p><?php echo $join_data_subheading; ?></p>
								<div class="cta-group cn mt-50">
									<a href="<?php echo $join_link['url']; ?>" target="_blank" class="cta-btn split has-arr"
										data-text="<?php echo $join_link['title']; ?>" data-wpel-link="external"><span
											class="cta-txt"><?php echo $join_link['title']; ?></span><span class="cta-arr"><span
												class="arr">
												<div class="arr-img"><img
														src="https://shardeum.org/wp-content/themes/shardeum/img/global/chevron-blue.svg">
												</div>
											</span></span></a>
								</div>
							</div>
						</div>

					<?php endwhile; endif; ?>
				<!-- Professional Pathway -->

			</div>
		</div>
	</div>


</section>

<section id="community" class="pt-100 pb-100">


	<?php if ($proof_of_community_heading) { ?>
		<div class="text-center mt-50">
			<h2 class="h-open"><?php echo $proof_of_community_heading; ?></h2>
		</div>
	<?php } ?>
	<div class="buckets spaced stats-grid mt-50">

	<div class="main-row row">

		<?php if (have_rows('proof_stats')): ?>
			<?php
			$counter = 1; // Counter to track items in each row
			$item_count = 0; // Total item counter
			$total_items = count(get_field('proof_stats')); // Total items in the repeater field
		
			while (have_rows('proof_stats')):
				the_row();
				$stats = get_sub_field('stats');
				$state_headings = get_sub_field('state_headings');
				$item_count++;

				// Define column class based on the row structure
				$col_class = 'col-md-4';
				if ($item_count > 6) {
					$col_class = 'col-md-6';
				}

				// Add specific classes for each position in the row
				$position_class = '';
				if ($counter === 1) {
					$position_class = 'first';
				} elseif ($counter === 2) {
					$position_class = 'second';
				} elseif ($counter === 3) {
					$position_class = 'third';
				}

				// Start a new row for the first item, fourth item, and last row (two items)
				if ($counter === 1) {
				}
				?>

					<div class="bucket stat-box <?php echo $position_class; ?>">
						<div class="stat"><?php echo esc_html($stats); ?></div>
						<div class="stat-label"><?php echo esc_html($state_headings); ?></div>
					</div>

				<?php
				// Close the row after three items or after the last two items in the final row
				if (($item_count <= 6 && $counter === 3) || $item_count > 6 && $counter === 2) {
					//echo '</div>'; // End .row
				}

				// Reset counter after three items, or continue with two items for the last row
				$counter++;
				if ($counter > 3 || ($item_count > 6 && $counter > 2)) {
					$counter = 1;
				}
			endwhile;
			?>
		<?php endif; ?>

	</div>
	</div>

</section>

<section id="home-hero" class="bluebg has-ticker plax-grp" data-plax-mov="500" data-plax-st="top top">
	
	<div class="max-wrap pad-wrap header">
		<div class="text-center">
			<div class="logo-text h-open drop dsk-only">
				<img src="<?= $GLOBALS['path'] ?>img/global/logo-textonly.svg" width="43" height="8" alt="Shardeum" class="word" alt="logo-textonly">
			</div>
			<!-- data-splitting="words" -->
			<h1 class="big h-open"><?php echo get_field('hero_headline'); ?></h1>
			<p class="h-open blk"><?php echo get_field('hero_subheader'); ?></p>
			<div class="cta-group h-open drop">

				<?php
				$cta_group = get_field('hero_cta');
				if (!empty($cta_group)) {
					$word = true;
					include get_template_directory() . '/inc/cta-group.php';
				}
				?>

			</div>
		</div>
	</div>

	<?php
	$ticker_data = get_field('ticker_stats');
	$ticker_text_link = get_field('ticker_text_link');
	if(!empty($ticker_text_link) && !empty($ticker_data)){
		?>
			<a href="<?php echo $ticker_text_link; ?>">
				<?php include('ticker.php'); ?>
			</a>
		<?php 
	}
	elseif(!empty($ticker_data)) {
		include('ticker.php');
	}
	?>

</section>


	<section id="partners-section" class="pt-100 pb-100 has-open played">
		<div class="max-wrap max-14">
			<div class="text-center">
				<h3 class="h-open has-br words splitting main -head"><?php echo get_field('meetup_heading'); ?></h3>
			</div>

			<div id="partner-logos" class="buckets spaced mt-50 has-open played partner-logos" data-start="70%">

				<?php if (have_rows('meetup_data')): ?>
					<div class="card-wrap">

						<div class="marquee__group">
							<div class="animate-slide-to-left hover:pause">
								<ul>
									<?php
									// Loop through the ACF repeater field 'partners'
									while (have_rows('meetup_data')):
										the_row();
										$meetup_image = get_sub_field('meetup_image');
										$meetup_location = get_sub_field('meetup_location');
										$partner_flag = get_sub_field('meetup_flag');
										?>
										<li>
											<img src="<?php echo esc_url($meetup_image['url']); ?>"
												alt="<?php echo esc_attr($meetup_image['alt']); ?>">
											<span class="india-cityflag">
												<?php echo esc_html($meetup_location); ?>
												<?php if ($partner_flag): ?>
													<img src="<?php echo esc_url($partner_flag['url']); ?>" alt="<?php echo $partner_flag['alt'];?>">
												<?php endif; ?>
											</span>
										</li>
									<?php endwhile; ?>
								</ul>
							</div>

							<div class="animate-slide-to-right hover:pause">
								<ul>
									<?php
									// Loop through the ACF repeater field 'partners' again for the second scroll group
									while (have_rows('meetup_data')):
										the_row();
										$meetup_image = get_sub_field('meetup_image');
										$meetup_location = get_sub_field('meetup_location');
										$partner_flag = get_sub_field('meetup_flag');
										?>
										<li>
											<img src="<?php echo esc_url($meetup_image['url']); ?>"
												alt="<?php echo esc_attr($meetup_image['alt']); ?>">
											<span class="india-cityflag">
												<?php echo esc_html($meetup_location); ?>
												<?php if ($partner_flag): ?>
													<img src="<?php echo esc_url($partner_flag['url']); ?>" alt="<?php echo $partner_flag['alt'];?>">
												<?php endif; ?>
											</span>
										</li>
									<?php endwhile; ?>
								</ul>
							</div>
						</div>
					</div>
				<?php endif; ?>

			</div>
		</div>
	</section>



	<!-- ==================== WORKSHOP SECTION ==================== -->
<section id="partners-section" class="pt-100 pb-100 has-open played workshop-section">
    <div class="max-wrap max-14">
        <div class="text-center">
            <h3 class="h-open has-br words splitting main -head">
                <?php echo esc_html(get_field('workshop_heading_')); ?>
            </h3>
        </div>

        <div id="partner-logos" class="buckets spaced mt-50 has-open played partner-logos" data-start="70%">
            <div class="bucket" data-num="1">
                <div class="card-wrap">
                    <?php if (have_rows('workshop__data_')): ?>
                        <div class="marquee__group">
                            <!-- Left Scroll -->
                            <div class="animate-slide-to-left hover:pause">
                                <ul>
                                    <?php while (have_rows('workshop__data_')): the_row(); 
                                        $workshop_image = get_sub_field('workshop_image');
                                        $workshop_location = get_sub_field('workshop_location');
                                        $workshop_flag = get_sub_field('workshop_flag');
                                    ?>
                                        <li>
                                            <img src="<?php echo esc_url($workshop_image['url']); ?>" 
                                                 alt="<?php echo esc_attr($workshop_image['alt']); ?>">
                                            <span class="india-cityflag">
                                                <?php echo esc_html($workshop_location); ?>
                                                <?php if ($workshop_flag): ?>
                                                    <img src="<?php echo esc_url($workshop_flag['url']); ?>" alt="<?php echo esc_attr($workshop_flag['alt']); ?>">
                                                <?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>

                            <!-- Right Scroll -->
                            <div class="animate-slide-to-right hover:pause">
                                <ul>
                                    <?php while (have_rows('workshop__data_')): the_row(); 
                                        $workshop_image = get_sub_field('workshop_image');
                                        $workshop_location = get_sub_field('workshop_location');
                                        $workshop_flag = get_sub_field('workshop_flag');
                                    ?>
                                        <li>
                                            <img src="<?php echo esc_url($workshop_image['url']); ?>" 
                                                 alt="<?php echo esc_attr($workshop_image['alt']); ?>">
                                            <span class="india-cityflag">
                                                <?php echo esc_html($workshop_location); ?>
                                                <?php if ($workshop_flag): ?>
                                                    <img src="<?php echo esc_url($workshop_flag['url']); ?>" alt="<?php echo esc_attr($workshop_flag['alt']); ?>">
                                                <?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ==================== CAMPUS SECTION ==================== -->
<section id="partners-section" class="pt-100 pb-100 has-open played campus-section technology-sec">
    <div class="max-wrap max-14">
        <div class="text-center">
            <h3 class="h-open has-br words splitting main -head">
                <?php echo esc_html(get_field('campus__heading_')); ?>
            </h3>
        </div>

        <div id="partner-logos" class="buckets spaced mt-50 has-open played partner-logos" data-start="70%">
            <div class="bucket" data-num="1">
                <div class="card-wrap">
                    <?php if (have_rows('campus__data_')): ?>
                        <div class="marquee__group">
                            <!-- Left Scroll -->
                            <div class="animate-slide-to-left hover:pause">
                                <ul>
                                    <?php while (have_rows('campus__data_')): the_row(); 
                                        $campus_image = get_sub_field('campus_mage');
                                        $campus_location = get_sub_field('campus_location');
                                        $campus_flag = get_sub_field('campus_flag');
                                    ?>
                                        <li>
                                            <img src="<?php echo esc_url($campus_image['url']); ?>" 
                                                 alt="<?php echo esc_attr($campus_image['alt']); ?>">
                                            <span class="india-cityflag">
                                                <?php echo esc_html($campus_location); ?>
                                                <?php if ($campus_flag): ?>
                                                    <img src="<?php echo esc_url($campus_flag['url']); ?>" alt="<?php echo esc_attr($campus_flag['alt']); ?>">
                                                <?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>

                            <!-- Right Scroll -->
                            <div class="animate-slide-to-right hover:pause">
                                <ul>
                                    <?php while (have_rows('campus__data_')): the_row(); 
                                        $campus_image = get_sub_field('campus_mage');
                                        $campus_location = get_sub_field('campus_location');
                                        $campus_flag = get_sub_field('campus_flag');
                                    ?>
                                        <li>
                                            <img src="<?php echo esc_url($campus_image['url']); ?>" 
                                                 alt="<?php echo esc_attr($campus_image['alt']); ?>">
                                            <span class="india-cityflag">
                                                <?php echo esc_html($campus_location); ?>
                                                <?php if ($campus_flag): ?>
                                                    <img src="<?php echo esc_url($campus_flag['url']); ?>" alt="<?php echo esc_attr($campus_flag['alt']); ?>">
                                                <?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<section>
			<div class="event-section">

				<div class="event-icon"><?php $event_icon = get_field('event_icon');
				$event_link = get_field('event_link');
				?>
					<img src="<?php echo $event_icon['url'];?>"
						alt="<?php echo $event_icon['alt'];?>">

					<div class="event-text"><?php echo get_field('event_content');?>
					</div>
				</div>

				<div class="btn">
					<a href="<?php echo $event_link['url'];?>"
						target="_blank" class="cta-btn split has-arr" data-text="Check Out All The Pictures And Videos"
						data-wpel-link="external"><span class="cta-txt"><?php echo $event_link['title'];?></span><span class="cta-arr"><span class="arr">
								<div class="arr-img"><img alt="blue-svg" src="https://shardeum.org/wp-content/themes/shardeum/img/global/chevron-blue.svg">
								</div>
							</span></span></a>

				</div>
			</div>

		

	</section>
	

<?php $community_partners_link = get_field('community_partners_link');
$university_link = get_field('university_link');

?>

	<section id="our-partners-section" class="pt-100 pb-100 has-open played our-partners-section">
		<div class="max-wrap max-14">
			<div class="text-center">
				<h3 class="h-open has-br words splitting main -head"><?php echo get_field('our_partners_heading')?></h3>
			</div>





			<div class="partners-logos">
				<div class="marquee__group">
					<a class="comm-btn" href="<?php echo $community_partners_link['url'];?>"><?php echo $community_partners_link['title'];?></a>
					<div class="animate-slide-to-left hover:pause">
					

						<?php if (have_rows('partners_image')): ?>
    <ul>
        <?php while (have_rows('partners_image')): the_row(); 
            $partner_logos = get_sub_field('partner_logos'); 
            if ($partner_logos): ?>
                <li>
                    <img src="<?php echo esc_url($partner_logos['url']); ?>" 
                         alt="<?php echo esc_attr($partner_logos['alt']); ?>">
                </li>
            <?php endif; ?>
        <?php endwhile; ?>
    </ul>
<?php endif; ?>

									
						
					</div>
				</div>


				<div class="marquee__group">
				<a class="comm-btn" href="<?php echo $university_link['url'];?>"><?php echo $university_link['title'];?></a>
				<div class="animate-slide-to-right hover:pause">
						<ul>
						<?php if (have_rows('university__image_')): ?>
    <ul>
        <?php while (have_rows('university__image_')): the_row(); 
            $university__logos = get_sub_field('university__logos'); 
            if ($university__logos): ?>
                <li>
                    <img src="<?php echo esc_url($university__logos['url']); ?>" 
                         alt="<?php echo esc_attr($university__logos['alt']); ?>">
                </li>
            <?php endif; ?>
        <?php endwhile; ?>
    </ul>
<?php endif; ?>
					</div>
				</div>

			</div>

		</div>
	</section>








	



	<section id="organisers-section" class="pt-100 pb-100 has-open played organisers-section">
		<div class="text-center">
			<h3 class="h-open has-br words splitting main -head"><?php echo get_field('_copy') ?></h3>
		</div>

		<div id="organisers" class="buckets spaced mt-50 has-open played" data-start="70%">
		<?php if( have_rows('organizer_data') ): ?>
    <?php while( have_rows('organizer_data') ): the_row(); 
        // Get subfields
        $organiser_image = get_sub_field('oragnizer_image'); 
        $organiser_name = get_sub_field('org_name'); 
        $organiser_location = get_sub_field('org_location'); 
        $linkedin_url = get_sub_field('org_linked'); 
        $location_flag = get_sub_field('oragnizer_flag'); // Assuming flag image is also a subfield.
    ?>
        <div class="bucket" data-num="<?php echo get_row_index(); ?>">
            <div class="card-wrap">
                <div class="bucket-img">
                    <?php if( $organiser_image ): ?>
                        <img src="<?php echo esc_url($organiser_image['url']); ?>" 
                             alt="<?php echo esc_attr($organiser_image['alt']); ?>" 
                             title="<?php echo esc_attr($organiser_name); ?>">
                    <?php endif; ?>
                </div>
                <div class="organisers-content">
                    <h4><?php echo esc_html($organiser_name); ?></h4>
                    <span class="meetflag">
                        <?php echo esc_html($organiser_location); ?>
                        <?php if( $location_flag ): ?>
                            <img src="<?php echo esc_url($location_flag['url']); ?>" alt="<?php echo esc_attr($location_flag['alt']); ?>">
                        <?php endif; ?>
                    </span>
                    <?php if( $linkedin_url ): ?>
                        <a href="<?php echo esc_url($linkedin_url); ?>" target="_blank" class="linkedin-icon">
                            <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" alt="LinkedIn" title="LinkedIn" style="width: 16px; height: 16px;">
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No organizers found.</p>
<?php endif; ?>

		
			
		
		</div>

	</section>

	<section class="pt-100 pb-100 has-open played timeline-section">
		<div class="milestone-sec">

			<div class="text-center">
				<h3 class="h-open has-br words splitting main -head"><?php echo get_field('milestone_heading');?></h3>
			</div>

			<div class="milestone-sec-inner">
    <?php if( have_rows('milestone_data') ): ?>
        <?php 
        $counter = 0; // Initialize the counter outside the while loop
        while( have_rows('milestone_data') ): the_row(); 
            // Get subfields for each milestone
            $milestone_heading = get_sub_field('milestone_heading'); 
            $milestone_content = get_sub_field('milestone_content'); 
            $milestone_class = get_sub_field('class'); // Class based on ACF field (e.g. "green", "yellow")

            // Assign classes based on the counter (alternating colors)
            if ($counter % 3 == 0) {
                $milestone_class = 'milestone-green'; // 1st, 4th, 7th, etc.
            } elseif ($counter % 3 == 1) {
                $milestone_class = 'milestone-yellow'; // 2nd, 5th, 8th, etc.
            } else {
                $milestone_class = 'milestone-blue'; // 3rd, 6th, 9th, etc.
            }
            $counter++; // Increment counter after each milestone
            
        ?>
            <div class="milestone-box <?php echo esc_attr($milestone_class); ?>">
                <h2><?php echo esc_html($milestone_heading); ?></h2>
                <p><?php echo esc_html($milestone_content); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No milestones found.</p>
    <?php endif; ?>
</div>


		</div>
	</section>


	<section id="testimonial" class="pb-100 has-open played testimonial helllo">
		<div class="content">
			<div class="text-center">
				<h3 class="h-open has-br words splitting main -head"><?php echo get_field('testimonial_heading');?></h3>
			</div>

			<div class="text-center mb-4 student-ent">
				<div class="pathway-card">
					<p><?php echo get_field('testimonial_content');?></p>
					<?php $testimonial_link = get_field('testimonial_link');?>
					<div class="cta-group cn mt-50">
						<a href="<?php echo $testimonial_link['url'];?>"><?php echo $testimonial_link['title'];?></a>

					</div>
				</div>
			
        
	<div class="swiper-container">
    <div class="swiper-wrapper">
        
        <?php if (have_rows('testimonial')): ?>
            <?php while (have_rows('testimonial')): the_row(); 
                $image = get_sub_field('handle_image');
                
            				$twitter_url = get_sub_field('twitter_url');
              


            ?>
          <div class="swiper-slide masonry-item">
    <?php echo $points; ?>

    <!-- Image Grid (Two Rows) -->
    <?php if (!empty($twitter_url['url']) && !empty($image)) : ?>
        <div class="image-grid">
            <?php 
            // If $image is a single image, wrap it inside an array
            $image_list = is_array($image) && isset($image[0]) ? $image : [$image];

            // Split images into two rows
            $image_rows = array_chunk($image_list, 2);
            ?>

            <?php foreach ($image_rows as $row) : ?>
                <div class="image-row">
                    <?php foreach ($row as $img) : ?>
                        <a href="<?php echo esc_url($twitter_url['url']); ?>" target="_blank">
                            <div class="img-box">
                                <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['url']); ?>">
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

            
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination and Navigation -->
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
</div>
</div>
	</section>

<section id="tier-hero" class="events orangebglt nopad pb-20 has-open played">
	<div class="content">
		<div class="text-center">
			<h3 class="upcoming_event_heading" >
				<?php echo get_field('upcoming_event_heading');?>			</h3>
	</div>
	</div>

</section>
<div class="sep-page">
	<div class="listing">
		
		<div class="list-view">

	<section id="comm-events" class="orangebglt" style="min-height: 520px;">
    <div class="max-wrap max-14">

        <!-- begin filter  -->
		


        <!-- end filter -->


        <!-- begin grid -->
        <div class="mod-grid has-br">

            <?php
            // Get paged variable for pagination
            $paged = max(1, get_query_var('paged', 1));

            // Event Query Arguments
            $args = array(
                'posts_per_page' => 6,
                'post_type' => 'event_listing', // Ensure this is the correct post type for events
                'post_status' => 'publish',
                'paged' => $paged,
            );

            // Event Query
            $event_query = new WP_Query($args);

            if ($event_query->have_posts()) :

                while ($event_query->have_posts()) : $event_query->the_post();

                    $event_data = [
                        "ID" => get_the_ID(),
                        "permalink" => get_permalink(),
                        "name" => get_the_title(),
                        "date" => sep_get_the_event_start_date(), // Ensure you have a custom function for event date
                        "location" => get_field('location'), // Assuming Advanced Custom Fields (ACF) for location
                        "country" => get_field('country'), // Assuming ACF for country
                        "outside_event" => get_field('outside_event'), // Assuming ACF for external event URL
                    ];

                    // Dynamically fetch the country flag
                    $theme_directory = get_template_directory_uri();
                    $country_flag_image = $theme_directory . '/img/community/flags/' . esc_attr(ucfirst(strtolower($event_data['country']))) . '.svg';

                    // Link for external events
                    $link = $event_data['outside_event'] ? esc_url($event_data['outside_event']) : $event_data['permalink'];
            ?>

                    <div class="module event-mod bdr">
                        <div class="botlines">
                            <!-- Bot lines image -->
                            <img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/community/botlines@2x.png">
                        </div>
                        <div class="mod-flag">
                            <!-- Country flag image -->
                            <img src="<?php echo esc_url($country_flag_image); ?>" alt="<?php echo esc_attr($event_data['country']); ?>">
                        </div>
                        <div class="tag">
                            <!-- Event Category (add dynamically if needed) -->
                            <?php echo esc_html(implode(', ', wp_get_post_terms(get_the_ID(), 'event_listing_category', array('fields' => 'names')))); ?>
                        </div>

                        <p><?php echo esc_html($event_data['date']); ?></p>
                        <h3 style="font-size:24px;"><?php echo esc_html($event_data['name']); ?></h3>
                        <div class="loc">
                            <div class="col left">
                                <p class="xsm"><?php echo esc_html('Location'); ?></p>
                                <p><?php echo esc_html($event_data['location']); ?></p>
                            </div>
                            <div class="col right">
                                <p class="xsm"><?php echo esc_html('Country'); ?></p>
                                <p><?php echo esc_html($event_data['country']); ?></p>
                            </div>
                        </div>
                        <a href="<?php echo $link; ?>" target="_blank" class="full"></a>
                    </div>

            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No events found.</p>';
            endif;
            ?>

        </div>
        <!-- end grid -->

        <!-- begin pagination -->
       
    </div>
</section>
</div>
</div>
</div>

	</section>

	<style>
/* Grid container to align images in two rows */
.image-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* Two columns */
    grid-auto-rows: auto;
    gap: 10px; /* Space between images */
    justify-content: center;
    align-items: center;
    max-width: 100%;
}

/* Image row container */
.image-row {
    display: flex;
    justify-content: center;
    gap: 10px; /* Space between images */
}

/* Image styling */
.img-box {
    width: 100%;
    max-width: 200px; /* Adjust for responsiveness */
    text-align: center;
}

.img-box img {
    width: 100%;
    border-radius: 8px;
    transition: transform 0.3s ease-in-out;
}

/* Hover effect */
.img-box a:hover img {
    transform: scale(1.05);
}

		#team-buckets .icon-wrap {
			width: 80px;
			height: 80px;
			margin: 0 auto;
		}

		#team-buckets .event-icon {
			width: 100%;
			height: auto;
		}

		#team-buckets .bucket h3 {
			font-size: 1.5rem;
			margin-top: 10px;
		}

		#team-buckets .bucket h4 {
			font-size: 1.2rem;
			font-weight: bold;
		}

		#student-pathways .pathway-card {
			background-color: #f9f9f9;
			padding: 20px;
			border-radius: 10px;
		}

		#student-pathways .icon-wrap {
			width: 80px;
			height: 80px;
			margin: 0 auto 15px;
		}

		#student-pathways .pathway-icon {
			width: 100%;
			height: auto;
		}

		#student-pathways h3 {
			font-size: 1.5rem;
			margin-top: 10px;
		}

		#student-pathways p {
			font-size: 1rem;
			color: #555;
		}
		

		

	</style>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
const mySwiper = new Swiper('.swiper-container', {
    slidesPerView: 4, // Default: 4 slides per row (Desktop)
    grid: {
        rows: 2, // Two rows
        fill: "row",
    },
    spaceBetween: 30,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        1024: { // Desktop
            slidesPerView: 4, 
            grid: { rows: 2 },
        },
        768: { // Tablet
            slidesPerView: 3, 
            grid: { rows: 2 },
        },
        320: { // Mobile - Disable Grid Mode for Single Row
            slidesPerView: 1, 
            grid: { rows: 1 }, // Ensure only one row
        }
    },
    on: {
        resize: function () {
            if (window.innerWidth <= 480) {
                this.params.grid.rows = 1; // Force one row on mobile
                this.update();
            }
        }
    }
});
</script>

	<?php get_footer(); ?>
