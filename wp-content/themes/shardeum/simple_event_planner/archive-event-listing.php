<?php

/**
 * The template is for displaying event listing archive.
 *
 * Override this template by copying it to yourtheme/simple_event_planner/archive-event-listing.php
 * 
 * @version     2.0.1
 * @since       1.1.0 
 * @since       1.3.0   Revised structure & added filter
 * @since       1.4.0   Added wrapper classes
 * @author      PressTigers
 * @package     Simple_Event_Planner
 * @subpackage  Simple_Event_Planner/public/partials
 */
get_header();

global $post, $event_query, $wp_rewrite;

/**
 * Hook -> sep_before_main_content
 * 
 * @hooked sep_event_listing_wrapper_start - 10 
 * - Output Opening div of Main Container.
 * - Output Opening div of Content Area.
 * 
 * @since  1.1.0
 */
do_action('sep_before_main_content');
?>

<section id="tier-hero" class="events orangebglt nopad pb-20 has-open">
	<div class="max-wrap max-16 pad-wrap">
		<header>
			<h3 class="h-open blk fast">
				<?php echo esc_html('Events') ?>
			</h3>
			<h1 data-splitting="words" class="h-open"><?php echo esc_html('What’s Happening') ?> <br />
				<?php echo esc_html('@ Shardeum') ?>
			</h1>
		</header>
	</div>

</section>
<?php
// Get paged variable.
if (get_query_var('paged')) {
	$paged = get_query_var('paged');
} elseif (get_query_var('page')) {
	$paged = get_query_var('page');
} else {
	$paged = 1;
}

// Event Query Default Arguments
$args = array(
	'posts_per_page' => 15,
	'post_type' => 'event_listing',
	'post_status' => 'publish',
	'paged' => $paged,
	'meta_query'     => array(
		array(
			'key'     => 'event_meta',
			'compare' => 'EXISTS',
		),
	),
	'meta_key' => 'event_start_date_time',
	'orderby' => 'meta_value',
	'order' => 'DESC',
);

if (isset($_GET['cat']) && !empty($_GET['cat'])) {
	$args['tax_query'] = array(
		array(
			'taxonomy' => 'event_listing_category',
			'field'    => 'slug',
			'terms'    => $_GET['cat'],
		),
	);
}

// Extending Argument Array for Event Keyword Search
$args['s'] = (!empty($_GET['search_keyword'])) ? sanitize_text_field($_GET['search_keyword']) : '';

// Event Query
$event_query = new WP_Query($args);

// Layout Settings
$sep_event_options = get_option('sep_event_options');
$list_layout = esc_html($sep_event_options['sep_event_layout']);

// Changing Class
$view_class = ('grid-view' == $list_layout) ? 'grid' : 'listing';
?>
<div class="sep-page">
	<div class="<?php echo esc_attr($view_class); ?>">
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

		<div class="<?php echo esc_attr($layout_class); ?>">

			<?php
			if ($event_query->have_posts()) :

				$taxonomy = "event_listing_category";
				$terms = get_terms([
					'taxonomy' => $taxonomy,
					'hide_empty' => true,
				]);

			?>
				<?php
				$data = [];
				$events = [];
				while ($event_query->have_posts()) : $event_query->the_post();
					$event_meta = get_post_meta(get_the_ID(), 'event_meta', true);
					if (!empty($event_meta)) {

						$event_start_date_time = get_post_meta(get_the_ID(), 'event_start_date_time', TRUE);

						echo 'datecheck'.$event_start_date_time;
						$date_settings = isset($sep_event_options['sep_date_format']) ? $sep_event_options['sep_date_format'] : 'F j, Y';

						//$sahdev_is_set_date_event = sep_get_the_event_start_date();
						//$sahdev_is_set_date_event = date_i18n($date_settings, strtotime($event_start_date_time));
						// Convert the timestamp to the desired date format using date_i18n
						$sahdev_is_set_date_event = date_i18n($date_settings, $event_start_date_time);
					}
					$get_terms = get_the_terms(get_the_ID(), $taxonomy);
					echo  get_post_meta(get_the_ID(), 'shahdev_event_start_date', true);
					$event_data = [
						"ID" => get_the_ID(),
						"permalink" => get_permalink(),
						"name" => get_the_title(),
						"type" => [],
						"date" => $sahdev_is_set_date_event,
						"location" => get_field('location'),
						"country" => get_field('country'),
						"outside_event" => get_field('outside_event'),
					];
					foreach ($get_terms as $term) {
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
				?>
				<section id="comm-events" class="orangebglt" style="min-height: 520px;">
					<div class="max-wrap max-14">

						<!-- begin filter  -->

						<!-- end filter -->
						<?php require(get_stylesheet_directory() . '/page-templates/event-header.php'); ?>

						<!-- begin grid -->
						<div class="mod-grid has-br">
							<?php
							foreach ($events as $event) : ?>

								<?php
								$link = $event['permalink'];
								if ($event['outside_event']) {
									$link = $event['outside_event'];
								}
								// Use WordPress function to get theme directory URI
								$theme_directory = get_template_directory_uri();

								// Dynamically create the country flag image path
								$country_flag_image = $theme_directory . '/img/community/flags/' . esc_attr(ucfirst(strtolower(trim($event['country'])))) . '.svg';
								?>

								<div class="module event-mod bdr">
									<div class="botlines">
										<!-- Use the $theme_directory variable for image src -->
										<img src="<?php echo $theme_directory; ?>/img/community/botlines@2x.png">
									</div>
									<div class="mod-flag">
										<!-- Use the dynamically created $country_flag_image for the country flag -->
										<img src="<?php echo $country_flag_image; ?>" alt="<?php echo esc_attr(trim($event['country'])); ?>">
									</div>
									<div class="tag"><?php echo implode(", ", $event['type']); ?></div>

									<p>date<?php echo esc_html($event['date']); ?></p>
									<h3><?php echo esc_html($event['name']); ?></h3>
									<div class="loc">
										<div class="col left">
											<p class="xsm"> <?php echo esc_html('Location'); ?> </p>
											<p><?php echo esc_html($event['location']); ?></p>
										</div>
										<div class="col right">
											<p class="xsm"><?php echo esc_html('Country'); ?></p>
											<p><?php echo esc_html($event['country']); ?></p>
										</div>
									</div>

									<a href="<?php echo esc_url($link); ?>" target="_blank" class="full"></a>
								</div>

							<?php endforeach; ?>

						</div>
						<!-- end grid -->

						<!-- begin pagination -->
						<div class="news-pagination">
						<?php

						/**
						 * Template -> Event Pagination:
						 * 
						 * - Add Pagination to Resulted Events.
						 */
						get_simple_event_planner_template('event-listing/event-pagination.php');
					else :

						/**
						 * Template -> Event Not Found:
						 * 
						 * - Will Triger When Event Will Not Found.
						 */
						get_simple_event_planner_template('event-listing/content-no-events-found.php');
					endif;

					wp_reset_postdata();
						?>
						</div>
						<!-- end pagination -->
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
do_action('sep_after_main_content');

/**
 * Modify the Events Archive Page Template. 
 *                                       
 * @since   1.3.0
 * 
 * @param   html    $sep_events_archive  Events Archive Page HTML.                   
 */
echo apply_filters('sep_event_archive_template', $sep_events_archive);

get_footer();
