<?php

/*
Template Name: Events
*/

get_header(); 
ob_start();
global $post, $event_query, $wp_rewrite;
$GLOBALS['path'] = esc_url($GLOBALS['path']);
/**
 * Hook -> sep_before_main_content
 * 
 * @hooked sep_event_listing_wrapper_start - 10 
 * - Output Opening div of Main Container.
 * - Output Opening div of Content Area.
 * 
 * @since  1.1.0
 */
do_action( 'sep_before_main_content' );
?>

<section id="tier-hero" class="events orangebglt nopad pb-20 has-open">
	<div class="max-wrap max-16 pad-wrap">
	<header>
        <h3 class="h-open blk fast"><?php echo esc_html('Events');  ?></h3>
		<h1 data-splitting="words" class="h-open">
			<?php echo esc_html("What’s Happening"); ?><br />
			<?php echo esc_html("@ Shardeum"); ?>
		</h1>        
	</header>  
</div>

</section>
<?php
// Get paged variable.
if ( get_query_var( 'paged' ) ) {
	$paged = get_query_var( 'paged' );
} elseif ( get_query_var( 'page' ) ) {
	$paged = get_query_var( 'page' );
} else {
	$paged = 1;
}

// Event Query Default Arguments
$args = array(
	'posts_per_page' => 15,
	'post_type' => 'event_listing',
	'post_status' => 'publish',
	'paged' => $paged,
);

// Extending Argument Array for Event Keyword Search
$args['s'] = (!empty( $_GET['search_keyword'] )) ? sanitize_text_field( $_GET['search_keyword'] ) : '';

// Event Query
$event_query = new WP_Query( $args );

// Layout Settings
$sep_event_options = get_option( 'sep_event_options' );
$list_layout = $sep_event_options['sep_event_layout'];

// Changing Class
$view_class = ('grid-view' == $list_layout) ? 'grid' : 'listing';
?>
<div class="sep-page">
    <div class="<?php echo esc_attr( $view_class ); ?>">
		<?php
		/**
		 * Template -> Event Search:
		 * 
		 * - Search Event by Title
		 */
		// get_simple_event_planner_template( 'search/event-search.php' );

		// Changing Class
		$layout_class = ('grid-view' == $list_layout) ? 'grid-view row' : 'list-view';
		?>

        <div class="<?php echo esc_attr( $layout_class ); ?>">
			<?php
			if ( $event_query->have_posts() ) :

				$taxonomy = "event_listing_category";
				$terms = get_terms([
					'taxonomy' => $taxonomy,
					'hide_empty' => true,
				]);
				?>
				<?php
				$data = [];
				$events = [];
				while ( $event_query->have_posts() ): $event_query->the_post();

				$get_terms = get_the_terms(get_the_ID(), $taxonomy);

				$event_start_date_time = get_post_meta(get_the_ID(), 'event_start_date_time', TRUE);

				echo 'datecheck'.$event_start_date_time;

				$sep_event_options = get_option('sep_event_options');

				$date_settings = isset($sep_event_options['sep_date_format']) ? $sep_event_options['sep_date_format'] : 'F j, Y';

				$start_date = date_i18n($date_settings, strtotime($event_start_date_time));

				$event_data = [
					"ID" => get_the_ID( ),
					"permalink" => get_permalink( ),
					"name" => get_the_title( ),
					"type" => [],
					//"date" => sep_get_the_event_start_date(),
					"date" => $start_date,
					"location" => get_field('location'),
					"country" => get_field('country'),
					"outside_event" => get_field('outside_event'),
				];
				foreach($get_terms as $term){
					$event_data['type'][] = $term->name;
					$data[$term->slug][] = $event_data;
					
				}
				$events[] = $event_data;
				
					/**
					 * Hook -> sep_event_listing_archive_views
					 * 
					 * @hooked sep_event_listing_archive_views - 10  
					 *              
					 * Displays user defined event layout:
					 * 
					 * - Either list view or grid.
					 * 
					 * @since   1.3.0
					 */
				?>
					
				<?php
					// do_action( 'sep_event_listing_archive_views' );
				endwhile;
				// wx_debug($events);
				?>
					<section id="comm-events" class="orangebglt" style="min-height: 520px;">
    <div class="max-wrap max-14">


		<!-- begin filter  -->

        <header class="filter-wrap">
			<div class="filter-set lt"></div>
		</header>

        <!-- end filter -->



		<!-- begin grid -->
		<div class="mod-grid has-br">

		<?php foreach($events as $event): ?>
    <?php 
        $link = $event['permalink'];
        if($event['outside_event']){
            $link = esc_url($event['outside_event']);
        }
        // Use WordPress function to get theme directory URI
        $theme_directory = get_template_directory_uri();
        // Dynamically create the country flag image path
        $country_flag_image = $theme_directory . '/img/community/flags/' . esc_attr(ucfirst(strtolower($event['country']))) . '.svg';
    ?>
    <div class="module event-mod bdr">
        <div class="botlines">
            <!-- Use the $theme_directory variable for image src -->
            <img src="<?php echo $theme_directory; ?>/img/community/botlines@2x.png">
        </div>
        <div class="mod-flag">
            <!-- Use the dynamically created $country_flag_image for the country flag -->
            <img src="<?php echo esc_url($country_flag_image); ?>" alt="<?php echo esc_attr($event['country']); ?>">
        </div>
        <div class="tag"><?php echo implode(", ", $event['type']); ?></div>
        <p><?php echo esc_html($event['date']); ?></p>
        <h3><?php echo esc_html($event['name']); ?></h3>
        <div class="loc">
            <div class="col left">
                <p class="xsm"><?php echo esc_html('Location'); ?></p>
                <p><?php echo esc_html($event['location']); ?></p>
            </div>
            <div class="col right">
                <p class="xsm"><?php echo esc_html('Country'); ?></p>
                <p><?php echo esc_html($event['country']); ?></p>
            </div>
        </div>
        <a href="<?php echo $link; ?>" target="_blank" class="full"></a>
    </div>

<?php endforeach;?>

</div>
		<!-- end grid -->
		<!-- begin pagination -->
		
        <div class="events-pagination">
		<?php
/**
 * Template -> Event Pagination:
 * 
 * - Add Pagination to Resulted Events.
 */
get_simple_event_planner_template( 'event-listing/event-pagination.php' );
else :

/**
 * Template -> Event Not Found:
 * 
 * - Will Triger When Event Will Not Found.
 */
get_simple_event_planner_template( 'event-listing/content-no-events-found.php' );
endif;

wp_reset_postdata();
?>
        </div>
				</div>
</section>		
        </div>
    </div>
</div>

<?php
/**
 * Hook -> sep_after_main_content
 * 
 * @hooked sep_event_listing_wrapper_end - 10 
 * - Output Closing div of Main Container.
 * - Output Closing div of Content Area.
 * 
 * @since  1.1.0
 */
do_action( 'sep_after_main_content' );

$sep_events_archive = ob_get_clean();

/**
 * Modify the Events Archive Page Template. 
 *                                       
 * @since   1.3.0
 * 
 * @param   html    $sep_events_archive  Events Archive Page HTML.                   
 */
echo apply_filters( 'sep_event_archive_template', $sep_events_archive );
?>

<!-- SECTION: CALLOUT -->

<section id="dev-callout" class="tanbg rounded round-ontop pt-120 pb-80">
	<div class="max-wrap">

		<?php 
		$callout_data = get_field('page_callout_block'); 
		if( !empty($callout_data) ){
			$size = 'full'; 
			$nl_which_place = 'events';
			include('callout-module.php'); 
		}
		?>
	</div>
</section>

<!-- END CALLOUT -->

<!-- SECTION: WORK WITH -->

<section id="comm-workwith" class="tanbg has-open ctablock">
    <div class="max-wrap">
        <header>
			<?php 
			$header_data = get_field('buckets_header'); 
			if(!empty($header_data))
			{
				include('section-header.php'); 
			}
			?>
        </header>

        <div class="bucket-ctas mt-80">
			<?php 
			$cols = array('aqua','green','orange','yellow','pink');
			$buckets = get_field('work_buckets');
			foreach($buckets as $key=>$row): ?>
				<div class="bucket <?= esc_attr($cols[$key]); ?>bg bdr has-arr-xmov has-follow anim">
					<div class="top">
						<h3 class="head-anim"><?= esc_html($row['title']);?></h3>
					</div>
					<div class="bot bdr">
						<p><?= esc_html($row['desc']); ?></p>
						<div class="arrow"><img src="<?=$GLOBALS['path']?>img/global/arrow.svg" alt="arrow"></div>
					</div>
					<div class="hover-follow"></div>
					<a href="<?= esc_url($row['link']); ?>" target="_blank" class="full"></a>
				</div>
			<?php endforeach; ?>
        </div>
    </div>
</section>

<!-- END WORK WITH -->

<?php  get_footer();  ?>