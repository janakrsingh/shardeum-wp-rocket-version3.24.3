<?php

/**
 * @package WordPress
 * @subpackage shardeum
 */
define("RECAPTCHA_SITE_KEY", "6LdX33QpAAAAAHmVS7_t1KhSX3YPGdPSs0aw5pJ-");
define("RECAPTCHA_SECRET_KEY", "6LdX33QpAAAAAKHogQHZ3e9J31zefPaUM_m6fKw5");

/**
 * Audit the proposed Content Security Policy without blocking site resources.
 * Switch to Content-Security-Policy after reviewing browser console reports.
 */
function shardeum_add_csp_header()
{
	header("Content-Security-Policy-Report-Only: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://ajax.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:;");
}
add_action('send_headers', 'shardeum_add_csp_header');

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function init_theme()
{
	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	// This theme styles the visual editor to resemble the theme style.
	add_editor_style(array('css/editor-style.css', init_font_url()));

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	register_nav_menus(
		array(
			'primary-menu' => __('Primary Menu'),
			'secondary-menu' => __('Secondary Menu')
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support('html5', array(
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	));

	/*
	 * Enable support for Post Formats.
	 *
	 * See: https://codex.wordpress.org/Post_Formats
	 */
	add_theme_support('post-formats', array(
		'aside',
		'image',
		'video',
		'quote',
		'link',
		'gallery',
		'audio',
	));
}
add_action('after_setup_theme', 'init_theme');

function init_font_url()
{
	$font_url = '';
	/*
	 * Translators: If there are characters in your language that are not supported
	 * by Lato, translate this to 'off'. Do not translate into your own language.
	 */

	$font_url = add_query_arg('family', urlencode('Lato:300,400,700,900,300italic,400italic,700italic'), "//fonts.googleapis.com/css");
	return $font_url;
}
function init_wp_title($title, $sep)
{
	global $paged, $page;

	if (is_feed()) {
		return $title;
	}

	// Add the site name.
	$title .= get_bloginfo('name', 'display');

	// Add the site description for the home/front page.
	$site_description = get_bloginfo('description', 'display');
	if ($site_description && (is_home() || is_front_page())) {
		$title = "$title $sep $site_description";
	}

	// Add a page number if necessary.
	if ($paged >= 2 || $page >= 2) {
		$title = "$title $sep " . sprintf(__('Page %s', 'twentyfourteen'), max($paged, $page));
	}

	return $title;
}
add_filter('wp_title', 'init_wp_title', 10, 2);


if (!function_exists('theme_the_password_form')) {
	function theme_the_password_form($form)
	{
		if (isset($_COOKIE['wp-postpass_' . COOKIEHASH]) && get_permalink() == wp_get_referer()) {
			$form = '<p class="error">Invalid Password. Please try again.</p>' . $form;
		}
		return $form;
	}
}
add_filter('the_password_form', 'theme_the_password_form');
add_filter('show_admin_bar', '__return_false');

// clean up wp header 

add_filter('meta_content', 'wptexturize');
add_filter('meta_content', 'convert_smilies');
add_filter('meta_content', 'convert_chars');
add_filter('meta_content', 'wpautop');
add_filter('meta_content', 'shortcode_unautop');
add_filter('meta_content', 'prepend_attachment');

// REMOVE WP EMOJI
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');

// Move Yoast to bottom

function yoasttobottom()
{
	return 'low';
}
add_filter('wpseo_metabox_prio', 'yoasttobottom');

// force shorter wysiwyg editor

add_action('admin_head', 'admin_styles');
function admin_styles()
{
?>
	<style>
		.acf-field-wysiwyg iframe {
			width: 100% !important;
			min-height: 100px;
		}

		.acf-field-wysiwyg.short iframe {
			height: 100px !important;
			min-height: 100px !important;
		}

		.acf-field-wysiwyg.tall iframe {
			min-height: 300px;
		}

		[data-preview_size="small_icon"] .image-wrap img[src$=".svg"] {
			min-width: 0px !important;
			min-height: 0px !important;
		}

		.acf-image-uploader .image-wrap img[src$=".svg"] {
			min-width: 0px !important;
			min-height: 0px !important;
			width: 100% !important;
		}
	</style>
<?php
}

// add extra editor options

add_filter('mce_buttons_2', 'my_mce_buttons_2');

function my_mce_buttons_2($buttons)
{
	$buttons[] = 'superscript';
	$buttons[] = 'subscript';
	array_unshift($buttons, 'styleselect');
	return $buttons;
}

add_filter('ACFFA_always_enqueue_fa', '__return_true');

function my_acf_input_admin_footer()
{ ?>
	<script type="text/javascript">
		(function($) {
			acf.add_action('wysiwyg_tinymce_init', function(ed, id, mceInit, $field) {
				$(".acf-field .acf-editor-wrap iframe").removeAttr("style");
			});
		})(jQuery);
	</script>
	<?php }
add_action('acf/input/admin_footer', 'my_acf_input_admin_footer');

remove_action('shutdown', 'wp_ob_end_flush_all', 1);

// special non-page global content areas
if (function_exists('acf_add_options_page')) {

	acf_add_options_page(array('page_title' => 'Global Parts', 'position' => 24.2,  'icon_url' => 'dashicons-admin-site-alt3'));
}

// adjust wysiwyg editor
function my_format_TinyMCE($in)
{
	$in['block_formats'] = "Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4";
	return $in;
}
add_filter('tiny_mce_before_init', 'my_format_TinyMCE');

// remove unnecessary menu items
function remove_menus()
{
	remove_menu_page('edit-comments.php'); //Comments
	remove_menu_page('wp-mail-smtp'); // wp mail plugin
	remove_menu_page('wpforms-overview'); // wp forms plugin
}
add_action('admin_menu', 'remove_menus', 999);

// hide custom fields

add_image_size('small_icon', 60, 60, true);
add_image_size('svg_icon', 80, 80, true);
add_image_size('menu_image', 640);
add_image_size('small_image', 150, false);

// add size requirement for post featured image
function featured_image_dimensions($content, $post_id, $thumbnail_id)
{
	$help_text = '<p>' . __('Sized to 1560px X 1044px') . '</p>';
	return $help_text . $content;
}
add_filter('admin_post_thumbnail_html', 'featured_image_dimensions', 10, 3);

// custom admin css adjustments
add_action('admin_head', 'my_sharebox');

function my_sharebox()
{
	echo '<style>#sharethis_share_buttons.postbox{display: none !important;}</style>';
}

// REUSABLE COMPONENTS

// load special choice set for cms

//cta buttons
function acf_load_globalcta_field_choices($field)
{

	// Reset choices
	$field['choices'] = array();
	$field['choices'][0] = '';

	// Get the Text Area values from the options page without any formatting
	$choices = get_field('global_cta', 'option');
	foreach ($choices as $key => $row) {
		$field['choices'][$row['cta_btn']['title']] = $row['cta_btn']['title'];
	}

	// return the field
	return $field;
}

add_filter('acf/load_field/name=global_button', 'acf_load_globalcta_field_choices');

// callouts
function acf_load_globalcallout_field_choices($field)
{

	// Reset choices
	$field['choices'] = array();
	$field['choices'][0] = '';

	// Get the Text Area values from the options page without any formatting
	$choices = get_field('global_callouts', 'option');
	foreach ($choices as $key => $row) {
		$field['choices'][$row['name']] = $row['name'];
	}

	// return the field
	return $field;
}

add_filter('acf/load_field/name=global_callout', 'acf_load_globalcallout_field_choices');

// event types
function acf_load_eventtypes_field_choices($field)
{

	// Reset choices
	$field['choices'] = array();
	$field['choices'][0] = '';

	// Get the Text Area values from the options page without any formatting
	$post = get_post('14862');
	setup_postdata($post);
	$choices = get_field('event_types');
	foreach ($choices as $key => $row) {
		$field['choices'][$row['name']] = $row['name'];
	}
	wp_reset_postdata();

	// return the field
	return $field;
}

add_filter('acf/load_field/name=event_type', 'acf_load_eventtypes_field_choices');

// redirect parent pages to first child

// pull data for ajax use
function get_eco()
{
		wp_send_json(fetch_projects_from_airtable());
}
add_action('wp_ajax_get_eco', 'get_eco');
add_action('wp_ajax_nopriv_get_eco', 'get_eco');

function get_events()
{
	$events = get_field('events', 16091);

	// sort by date
	foreach ($events as $i => $row) {
		$dateTime = new DateTime($row['date']);
		$post_date = $dateTime->format('U');
		$order[$i] = $post_date;
	}
	array_multisort($order, SORT_DESC, $events);

	print json_encode($events);
	die();
}
add_action('wp_ajax_get_events', 'get_events');
add_action('wp_ajax_nopriv_get_events', 'get_events');

// allow for large image uploads

add_filter('big_image_size_threshold', '__return_false');

function custom_image_size()
{
	// Set default values for the upload media box
	update_option('image_default_size', 'full');
}
add_action('after_setup_theme', 'custom_image_size');

function download_and_save_image($image_url, $project_id, $type)
{
	if (empty($image_url)) return false;

	// Get the WordPress upload directory.
	$upload_dir = wp_upload_dir();
	$base_dir = trailingslashit($upload_dir['basedir']) . 'ecosystem/' . $project_id;
	if (!file_exists($base_dir)) {
		wp_mkdir_p($base_dir);
	}

	// Generate a unique filename based on the image URL to avoid conflicts.
	$filename = basename($image_url);
	$path = $base_dir . '/' . $type . '_' . md5($filename) . '.' . pathinfo($filename, PATHINFO_EXTENSION);

	// Check if the file already exists to avoid re-downloading.
	if (!file_exists($path)) {
		// Download the image
		$image_data = file_get_contents($image_url);
		if ($image_data !== false) {
			file_put_contents($path, $image_data);
		} else {
			// If download failed, return false.
			return false;
		}
	}

	// Return the URL to access the image.
	return trailingslashit($upload_dir['baseurl']) . 'ecosystem/' . $project_id . '/' . $type . '_' . md5($filename) . '.' . pathinfo($filename, PATHINFO_EXTENSION);
}
function fetch_projects_from_airtable($for_ajax = false)
{
	$cache_key = 'cached_projects_data_v5';
	$cached_projects = get_transient($cache_key);
	if (is_array($cached_projects) && isset($cached_projects['projects'], $cached_projects['categories'])) {
		return $cached_projects;
	}
	$stale_projects = get_transient('cached_projects_data_v4');
	if (!is_array($stale_projects) || !isset($stale_projects['projects'], $stale_projects['categories'])) {
		$stale_projects = null;
	}

	// Do not make visitors wait on Airtable when the cache is cold. Only a
	// background refresh should perform network requests.
	if (!wp_doing_cron()) {
		return $stale_projects ?: ['projects' => [], 'categories' => ['All' => 0]];
	}

	$api_key = getenv('AIRTABLE_API_KEY');
	if (!$api_key) {
		return $stale_projects ?: ['projects' => [], 'categories' => ['All' => 0]];
	}

	$base_id = 'appYSqEEnRwWor3V9';
	$url = "https://api.airtable.com/v0/{$base_id}/projects";
	$headers = ['Authorization' => 'Bearer ' . $api_key];
	$all_records = [];
	$offset = null;
	$page_count = 0;
	do {
		$api_url = $url;
		if ($offset) {
			$api_url = add_query_arg('offset', $offset, $api_url);
		}

		$response = wp_remote_get($api_url, [
			'headers' => $headers,
			'timeout' => 8,
			'redirection' => 2,
		]);

		if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
			return $stale_projects ?: ['projects' => [], 'categories' => ['All' => 0]];
		}

		$data = json_decode(wp_remote_retrieve_body($response), true);
		if (!is_array($data) || !isset($data['records']) || !is_array($data['records'])) {
			return $stale_projects ?: ['projects' => [], 'categories' => ['All' => 0]];
		}

		$all_records = array_merge($all_records, $data['records']);
		$offset = $data['offset'] ?? null;
		$page_count++;
	} while ($offset && $page_count < 20);

	if ($offset) {
		return $stale_projects ?: ['projects' => [], 'categories' => ['All' => 0]];
	}
		$formatted_projects = [];
		$categoryCount = ['All' => 0]; // Initialize the counter
		foreach ($all_records as $record) {
			$fields = $record['fields'];
			$status = $fields['Status'] ?? 'pending';
			$projectCategory = $fields['Product Category'] ?? 'Others';
			$projectStatus = $fields['Live on Shardeum'] ?? '';
			$shardeumNetwork = $fields['Shardeum Network'] ?? '';
			$projectLogoPath = $fields['Organization Logo'][0]['url'] ?? '';
			$projectLogo = $projectLogoPath ?: '/Shardeum.png';

			$projectScreenshots = array_map(function ($screenshot) {
				$screenshotPath = $screenshot['url'];
				return ['url' => $screenshotPath];
			}, $fields['Product Screenshots'] ?? []);

			$formatted_projects[] = [
				'id' => $record['id'],
				'name' => $fields['Organization'] ?? '',
				'description' => $fields['About Organization'] ?? '',
				'category' => $fields['Product Category'] ?? 'Others',
				'shardeumNetwork' => $fields['Shardeum Network'] ?? '',
				'projectStatus' => $fields['Live on Shardeum'] ?? '',
				'logo' => $projectLogo,
				'screenShots' => $projectScreenshots,
				'website' => $fields['Product Website URL'] ?? '',
				'dateCreated' => $fields['Created'] ?? '',
				'numUpvotes' => count($fields['Upvote Users'] ?? []),
				'twitterUrl' => $fields['Product Twitter URL'] ?? '',
				'githubUrl' => '', // Since it's not provided in the data
				'status' => $fields['Status'] ?? 'pending',
			];
			if (empty($projectCategory)) {
				$projectCategory = 'Other'; // Default category for missing or undefined categories
			}
			if ($status === 'accepted') {
				$categoryCount[$projectCategory] = isset($categoryCount[$projectCategory]) ? $categoryCount[$projectCategory] + 1 : 1;
				$categoryCount[$projectStatus] = isset($categoryCount[$projectStatus]) ? $categoryCount[$projectStatus] + 1 : 1;
				$categoryCount['All'] += 1;
			}
		}
		$cache_data = ['projects' => $formatted_projects, 'categories' => $categoryCount];
	set_transient($cache_key, $cache_data, 2 * HOUR_IN_SECONDS);
	return $cache_data;
}

// custom query var
function add_custom_query_var($vars)
{
	$vars[] = "qyear";
	return $vars;
}
add_filter('query_vars', 'add_custom_query_var');

function custom_rewrite_basic()
{
	add_rewrite_rule('^news/year/(.+)/?', 'index.php?pagename=news&qyear=$matches[1]', 'top');
}
add_action('init', 'custom_rewrite_basic');

function mRova_custom_script_in_head()
{
	global $post;
	// Check if we're on the specific page by slug
	if (is_page('blockchain-grandmaster-quiz')) {
		//echo '<script type="module" src="https://sdk.bandit.network/quest/index.js"></script>';
		echo '<script src="https://cdn.bandit.network/sdk/bandit.js"></script>';
	}
	if ($post) {
		// Get the parent page object using the slug of the parent page
		$parent_page = get_page_by_path('blockchain-grandmaster-quiz');

		// Check if the current page is a child of the parent page
		if ($parent_page && $post->post_parent === $parent_page->ID) {
			// Your script inclusion here
			echo '<script src="https://www.google.com/recaptcha/api.js?render=' . RECAPTCHA_SITE_KEY . '"></script>';
		}
	}
}
add_action('wp_head', 'mRova_custom_script_in_head', 0);

function add_root_div()
{
	// Again, check if we're on the specific page
	if (is_page('blockchain-grandmaster-quiz')) {
		echo '<div id="root"></div>';
	?>
		<script>
		/*	jQuery(document).ready(function($) {
				// $('#claimNFT').click(function() {
				// 	//var banditQuest = new BanditQuestSdk("55d91a8c797948aa842bf6d1bfe1fc70");
				// 	//banditQuest.showQuestModal(159025);
				// 	let COLLECTION_ID =2020;
				// 	const bandit = new window.Bandit.init({apiKey: "c1ce392b1b4749a9ada15a72365b1837", cluster: "devnet" });
				// 	bandit.mountCampaign({campaignId: COLLECTION_ID}, 'root');
				// });

				 // Ensure the Bandit.js library has loaded
					if (window.Bandit) {
						$('#claimNFT').click(function() {
						let COLLECTION_ID = 2020;

						// Initialize the Bandit object
						const bandit = new window.Bandit.init({
							apiKey: "c1ce392b1b4749a9ada15a72365b1837", 
							cluster: "devnet"
						});

						// Mount the campaign and open it as a modal
						bandit.mountCampaign({
							campaignId: COLLECTION_ID,
							displayMode: 'modal',
							isOpen: true,
							onClose: function() {
								console.log('Campaign modal closed.');
								$('#root').html('');
							}
						}, 'root');

							// Increase z-index of the modal manually if needed
							$('#root').css('z-index', 9999);
					});
				} else {
						console.error('Bandit library failed to load.');
				}
			});*/

			// jQuery(document).ready(function($) {
  			// 	// Ensure the Bandit.js library has loaded
			// 		if (window.Bandit) {
			// 			$('#claimNFT').on('click', function() {
			// 			let COLLECTION_ID = 2020;

			// 			// Initialize the Bandit object
			// 			const bandit = new window.Bandit.init({
			// 				apiKey: "c1ce392b1b4749a9ada15a72365b1837", 
			// 				cluster: "devnet"
			// 			});

			// 			// Ensure the root is visible and ready
			// 			$('#root').removeAttr('aria-hidden').css({
			// 				'position': 'relative',
			// 				'z-index': 99999
			// 			});

			// 			// Mount the campaign and open it as a modal
			// 			bandit.mountCampaign({
			// 				campaignId: COLLECTION_ID,
			// 				displayMode: 'modal',
			// 				isOpen: true,
			// 				onClose: function() {
			// 				console.log('Campaign modal hide.');
			// 				$('#root').html(''); // Clear the modal content when closed
			// 				$('#root').hide(); // Optionally hide the root element
			// 				}
			// 			}, 'root');

			// 			// Adjust modal styling
			// 			$('.bandit-modal').css({
			// 				'z-index': 99999,
			// 				'position': 'fixed',
			// 				'top': '50%',
			// 				'left': '50%',
			// 				'transform': 'translate(-50%, -50%)'
			// 			});

						
			// 			});
			// 		} else {
			// 			console.error('Bandit library failed to load.');
			// 		}

			// 		// Debugging close function
			// 		$(document).on('click', '.bandit-modal .close-button', function() {
			// 					console.log('Close button clicked...manually');
			// 					$('#root').html('').hide(); // Manually clear and hide modal
			// 				});
			// });

			jQuery(document).ready(function($) {
  				// Ensure the Bandit.js library has loaded
					if (window.Bandit) {
						console.log('bandit library load');
						$('#claimNFT').on('click', function() {
							let COLLECTION_ID = 774;

							// Initialize the Bandit object
							const bandit = new window.Bandit.init({
								apiKey: "78bb571f58854850ba4d42c2a553b0fe", 
								cluster: "devnet"
							});

							// Mount the campaign and open it as a modal
							bandit.mountCampaign({
								campaignId: COLLECTION_ID,
								displayMode: 'modal',
								isOpen: true,
								onClose: function() {
									$('body').removeClass('quiz-modal-open');
									$('.rt-BaseDialogOverlay').attr('data-state', 'closed').hide();
									$('#root').hide();

									// Remove the 'data-scroll-locked' attribute
									$('body').removeAttr('data-scroll-locked');

									// Re-enable page scrolling
									$('body').css('overflow', '');
									$('#root').html(''); // Clear the modal content when closed
									$('#root').hide(); // Optionally hide the root element
									console.log('Campaign modal hide and close.');
									location.reload();
								}
							}, 'root');
							$('body').addClass('quiz-modal-open');

							// Apply custom styles to the modal elements
						// 	$('.radix-themes').css({
						// 		'z-index': 9999, // Increase z-index to ensure modal is on top
						// 		'position': 'fixed', // Ensure the modal stays fixed on the screen
						// 		'top': '50%', // Vertically center the modal
						// 		'left': '50%', // Horizontally center the modal
						// 		'transform': 'translate(-50%, -50%)' // Center alignment fix
						// 	});

						// // Optionally, add other custom styles to the overlay or modal
						// $('.rt-BaseDialogOverlay').css({
						// 	'background-color': 'rgba(0, 0, 0, 0.75)', // Darken the overlay background
						// 	'z-index': 9998 // Set z-index just below the modal
						// });
						});
					} else {
						console.error('Bandit library failed to load.');
					}
			});

		</script>
		<?php
	}
}
add_action('wp_body_open', 'add_root_div');

function acf_load_select_popular_searches_template_field_choices($field)
{

	// Reset choices
	$field['choices'] = array();
	$field['choices']["none"] = "Select Search Template";
	// Check to see if Repeater has rows of data to loop over
	if (have_rows('popular_searches_template', 'option')) {

		// Execute repeatedly as long as the below statement is true
		while (have_rows('popular_searches_template', 'option')) {

			// Return an array with all values after the loop is complete
			the_row();

			// Variables
			$value = get_sub_field('template_name');

			// Append to choices
			$field['choices'][$value] = $value;
		}
	}


	// Return the field
	return $field;
}

add_filter('acf/load_field/name=select_popular_searches_template', 'acf_load_select_popular_searches_template_field_choices');

function show_popular_search_template_single_post($post_id)
{
	$template_name = get_field('select_popular_searches_template', $post_id);
	if ($template_name === 'none') {
		return;
	}
	if (have_rows('popular_searches_template', 'option')) {

		// Execute repeatedly as long as the below statement is true
		while (have_rows('popular_searches_template', 'option')) {

			// Return an array with all values after the loop is complete
			the_row();

			// Variables
			$value = get_sub_field('template_name');

			if ($value == $template_name) {
				$links = get_sub_field('popular_search_links');
				if (have_rows('popular_search_links')) {

					echo "<div class='popular-search'>";
					echo "<div class='inner'>";
					echo "<h2>Popular Searches</h2><p>";
					$total_links = count($links);
					while (have_rows('popular_search_links')) {
						the_row();
						$link = get_sub_field('popular_search_link');
						if ($link) {
							$link_url = $link['url'];
							$link_title = $link['title'];
							$link_target = $link['target'] ? $link['target'] : '_self'; ?>
							<a class="button" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
							
						<?php 
							if (get_row_index() < $total_links) {
                                echo ' | ';
                            }
						}
					}
					echo '</p></div></div>';
				}
				break;
			}
		}
	}
}

function sh_roadmap_shortcode()
{
	// Get the ID of the home page
	$GLOBALS['path'] = esc_url($GLOBALS['path']);
	$home_page_id = get_option('page_on_front');

	// Fetch roadmap data using ACF get_field function
	$rm_data = get_field('roadmap_data', $home_page_id);
	$tot = count($rm_data);

	// Start output buffering to capture the HTML output
	ob_start();
	?>
	<section id="home-roadmap" class="aquabglt rounded nopad pb-120 has-roadmap" data-cur="0" data-total="<?php echo $tot; ?>">

		<div class="max-wrap pad-wrap max-14 mt-70">
			<div class="rm-module module bdr">
				<div class="background dsk-only">
					<div class="base" data-num="1"><img data-src="<?= $GLOBALS['path'] ?>img/global/roadmap-shapes@2x.png" class="lazy-load" alt=""></div>
					<div class="base" data-num="2"><img data-src="<?= $GLOBALS['path'] ?>img/global/roadmap-shapes@2x.png" class="lazy-load" alt=""></div>
				</div>

				<div class="mod-slide">
					<div class="header-year">
						<div class="slide-wrap">

							<?php foreach ($rm_data as $key => $row) :
								$key         = esc_attr($key);
								$row['year'] = esc_html($row['year']);
							?>
								<div class="rm-year<?php if ($key == 0) {
														print ' on';
													} ?>" data-num="<?= $key ?>">
									<h2><?= $row['year'] ?></h2>
								</div>
							<?php endforeach; ?>

						</div>

						<div class="background mob">
							<div class="base" data-num="1"><img data-src="<?= $GLOBALS['path'] ?>img/global/roadmap-shapes@2x.png" class="lazy-load" alt=""></div>
							<div class="base" data-num="2"><img data-src="<?= $GLOBALS['path'] ?>img/global/roadmap-shapes@2x.png" class="lazy-load" alt=""></div>
						</div>
					</div>
					<div class="module-contents">
						<div class="slide-wrap rm has-swipe" data-cur="0" data-total="<?= $tot ?>" data-modw="0" data-gap="12" data-swipe-max="1024">

							<?php foreach ($rm_data as $key => $row) :
								$key = esc_attr($key);
							?>
								<div class="rm-slide inner module<?php if ($key == 0) {
																		print ' on';
																	} ?>" data-num="<?= $key ?>">
									<div class="rm-contents has-check p-sm">
										<?= $row['bullets'] ?>
									</div>
								</div>
							<?php endforeach; ?>

						</div>

						<div class="slide-arrows">
							<div>
								<a href="#" class="back slide-arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow back"></a>
								<a href="#" class="next slide-arrow"><img src="<?= $GLOBALS['path'] ?>img/global/arrow.svg" alt="arrow next" class="arrow-bump"></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php
	$output = ob_get_clean();
	return $output;
}

// Register the shortcode with WordPress
add_shortcode('sh_roadmap', 'sh_roadmap_shortcode');

// search url

function wpb_change_search_url()
{
	if (is_search() && !empty($_GET['s'])) {
		wp_redirect(home_url("/search/") . urlencode(get_query_var('s')));
		exit();
	}
}
add_action('template_redirect', 'wpb_change_search_url');

function add_custom_message_to_quiz_pages($content)
{
	// First, get the ID of the parent page by slug
	$parent_page = get_page_by_path('blockchain-grandmaster-quiz');
	if ($parent_page) {
		$parent_id = $parent_page->ID;

		// Check if the current page is a child of the parent page
		global $post;
		if ($post->post_parent == $parent_id) {
			// Append custom message to the content

			$custom_message = '<p style="text-align:center"><strong>' . esc_html('Unable to take quiz?') . '</strong> <a href="' . esc_url('https://shm.gg/QuizSupport') . '">' . esc_html('Submit Quiz Page Bug Report') . '</a></p>';

			$content .= $custom_message;
		}
	}

	return $content;
}

add_filter('the_content', 'add_custom_message_to_quiz_pages');


function sh_get_newsletter_form($which)
{

	$places = array(
		'footer' => 10636,
		'single' => 17528,
		'betanet' => 17530,
		'community' => 17531,
		'events' => 17533,
		'developers' => 17535,
		'home-middle' => 17590
	);
	$shortcode = '[cp_popup display="inline" style_id="' . $places[$which] . '" step_id = "1"][/cp_popup]';

	echo do_shortcode($shortcode);
}

function get_first_post_id_by_author($author_id)
{
	$args = array(
		'author'         => $author_id,
		'posts_per_page' => 1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	$author_posts = get_posts($args);
	if ($author_posts) {
		$first_post_id = $author_posts[0]->ID;
		return $first_post_id;
	} else {
		return false;
	}
}

add_action('pre_get_posts', 'shahdev_wp_search_filter');
function shahdev_wp_search_filter($query)
{
	if ($query->is_main_query() && $query->is_search()) {
		if (!is_admin()) {
			if (is_author()) {
				$author_id = get_queried_object_id();
				$query->set('post_type', 'post');
				$query->set('author', $author_id);
			} else {
				$query->set('post_type', 'post');
			}
		}
	}
}

add_filter('wpseo_breadcrumb_links', 'shahdev_wp_change_breadcrumb');
function shahdev_wp_change_breadcrumb($links)
{

	global $post;
	if (is_singular('post')) {
		$breadcrumb[] = array(
			'url'  => get_permalink(16083),
			'text' => get_the_title(16083),
		);
		array_splice($links, 1, -2, $breadcrumb);
	}
	return $links;
}

add_action('init', 'shahdev_wp_admin_bar');
function shahdev_wp_admin_bar()
{
	if (is_user_logged_in()) {
		add_filter('show_admin_bar', '__return_true', 1000);
	}
}

add_filter('cron_schedules', 'shahdev_wp_cron_intervals');
function shahdev_wp_cron_intervals($schedules)
{
	$schedules['every_thirty_minutes'] = array(
		'interval' => 1800,
		'display'  => __('Every 30 minute')
	);
	return $schedules;
}

add_action('wp', 'shahdev_wp_schedule_api_data_cron_job');
function shahdev_wp_schedule_api_data_cron_job()
{
	if (!wp_next_scheduled('shahdev_wp_cron_event')) {
		wp_schedule_event(time(), 'every_thirty_minutes', 'shahdev_wp_cron_event');
	}
}

add_action('shahdev_wp_cron_event', 'shahdev_wp_cron_function');
function shahdev_wp_cron_function()
{
	fetch_projects_from_airtable();
}


add_action('admin_enqueue_scripts', 'category_posts_multi_select');
function category_posts_multi_select($args)
{
	if($args == 'term.php')
	{
		wp_enqueue_script('category-admin-js', get_template_directory_uri() . '/js/admin.js', ['jquery','select2-js'], '', true);
	}
}

function shardeum_remove_scripts(){

	if( is_page( '16083' ) ){  // Blog page dequeue
		$scripts = array(
	        'the_content-hook-script-js',
			'ez-toc-js-js',
			'jquery.sticky-kit.min.js',
			'smooth_scroll.min.js',
			'asl-wrapper',
			'wd-asl-ajaxsearchlite-wrapper',
			'InertiaPlugin.min.js',
			'wd-asl-ajaxsearchlite-load',
	    );
	    $styles = array(
	        'uael-frontend',
			'elementor-frontend-css',
			'elementor-post-23-css',
			'fonts.css-css',
			'pld-frontend-css',
			'hfe-widgets-style-css',
	    );


	    foreach ($scripts as $script) {
	        wp_dequeue_script($script);
	        wp_deregister_script($script);
	    }

	    foreach ($styles as $style) {
	        wp_dequeue_style($style);
	        wp_deregister_style($style);
	    }
	}
	if(is_singular('post')){ // Singular post js dequeue
		$scripts = array(
			'asl-wrapper',
			'wd-asl-ajaxsearchlite-wrapper',
			'InertiaPlugin.min.js',
			'wd-asl-ajaxsearchlite-load',
	    );

	    $styles = array(
			'hfe-widgets-style-css', 
	    );

	    foreach ($scripts as $script) {
	        wp_dequeue_script($script);
	        wp_deregister_script($script);
	    }

	    foreach ($styles as $style) {
	        wp_dequeue_style($style);
	        wp_deregister_style($style);
	    }
	}


	if(is_front_page()) { // Home page dequeue
		$scripts = array(
			'asl-wrapper',
			'wd-asl-ajaxsearchlite-wrapper',
			'InertiaPlugin.min.js',
			'wd-asl-ajaxsearchlite-load',
			'pld-frontend.js',
			'asl-results-vertical.js',
			'cp-popup.min.js',
			'asl-core.js',
		
	    );

	    foreach ($scripts as $script) {
	        wp_dequeue_script($script);
	        wp_deregister_script($script);
	    }

	    foreach ($styles as $style) {
	        wp_dequeue_style($style);
	        wp_deregister_style($style);
	    }
	}
	

}
add_theme_support( 'editor-styles' );
 
add_action('wp_print_scripts', 'shardeum_remove_scripts');

add_action('wp_enqueue_scripts', 'shahdev_enqueue_scripts');
function shahdev_enqueue_scripts()
{
	global $post;
	if (is_page('blockchain-grandmaster-quiz')) {
		wp_enqueue_style('quest-style.css', get_template_directory_uri() . '/css/quest-style.css', array(), null);
	}

	wp_enqueue_style('normalize.min.css', get_template_directory_uri() . '/css/normalize.min.css', array(), null);

	wp_enqueue_style('fonts.css', get_template_directory_uri() . '/css/fonts/fonts.css', array(), null);
	wp_enqueue_style('icons.css', get_template_directory_uri() . '/css/icons.css', array(), null);
	wp_enqueue_style('style.css', get_template_directory_uri() . '/style.css', array(), null);
	wp_enqueue_style('mq.css', get_template_directory_uri() . '/css/mq.css', null);

	if (is_front_page() || is_page_template('page-templates/home.php')) {
		wp_enqueue_style('rwa-redesign.css', get_template_directory_uri() . '/css/rwa-redesign.css', array('style.css'), null);
	}

	// footer 

	wp_enqueue_script('gsap.min.js', get_template_directory_uri() . '/js/gsap.min.js', [], '', true);
	wp_enqueue_script('ScrollTrigger.min.js', get_template_directory_uri() . '/js/ScrollTrigger.min.js', [], '', true);

	if (!(get_the_ID() === 16083 || $post->post_name == 'blog' || is_singular('post'))) : 
		wp_enqueue_script('ScrollToPlugin.min.js', get_template_directory_uri() . '/js/ScrollToPlugin.min.js', [], '', true);
	endif;

	wp_enqueue_script('DrawSVGPlugin.min.js', get_template_directory_uri() . '/js/DrawSVGPlugin.min.js', [], '', true);

	// draggable for mobile swipe
	wp_enqueue_script('Draggable.min.js', get_template_directory_uri() . '/js/Draggable.min.js', [], '', true);
	wp_enqueue_script('InertiaPlugin.min.js', get_template_directory_uri() . '/js/InertiaPlugin.min.js', [], '', true);

	// helpers
	wp_enqueue_script('jquery.scrollstop.min.js', get_template_directory_uri() . '/js/jquery.scrollstop.min.js', [], '', true);
	wp_enqueue_script('splitting.min.js', get_template_directory_uri() . '/js/splitting.min.js', [], '', true);

	// main
	wp_enqueue_script('shardeum.js', get_template_directory_uri() . '/js/shardeum.js', [], false, true);
	wp_localize_script('shardeum.js', 'wp_Ajax', array(		
		 'ajaxurl' => admin_url('admin-ajax.php') ,		 
	));

	$shardeum_vars = "
		var path = '" . get_template_directory_uri() . "/';
		var baseurl = '" . get_home_url() . "/';
		var fullurl = '" . get_permalink() . "';
		var paged = '" . get_query_var('paged') . "';
	";
	wp_add_inline_script('shardeum.js', $shardeum_vars);
	// wp_enqueue_script( $handle:string, $src:string, $deps:array, $ver:string|boolean|null, $in_footer:boolean )
	
	if (!(get_the_ID() === 16083 || $post->post_name == 'blog' || is_singular('post'))) : 
		wp_enqueue_script('slick-js', get_template_directory_uri() . '/js/slick.js', [], '', true);
		wp_enqueue_script('shardeum_slider-js', get_template_directory_uri() . '/js/shardeum_slider.js', [], '', true);

	endif;
	wp_register_script('shahdev-ajax-script', get_template_directory_uri() . '/js/shardeum_autofill.js', array('jquery'), null, true);

	wp_enqueue_script('shahdev-ajax-script');


	wp_localize_script('shahdev-ajax-script', 'wp_Ajax', array('ajaxurl' => admin_url('admin-ajax.php', (is_ssl() ? 'https' : 'htp'))));

}

add_action('wp_ajax_shahdev_auto_fill_ajax_call', 'shahdev_auto_fill_ajax_call');
add_action('wp_ajax_nopriv_shahdev_auto_fill_ajax_call', 'shahdev_auto_fill_ajax_call');

function shahdev_auto_fill_ajax_call()
{
	if ($_POST['action'] == 'shahdev_auto_fill_ajax_call') {
		$serach = isset($_POST['searchtext']) ? sanitize_text_field($_POST['searchtext']) : '';

		if (!empty($_POST['shahdev_page']) && $_POST['shahdev_page'] == 'author-page') {

			$author_id = isset($_POST['author_id']) ? sanitize_text_field($_POST['author_id']) : '';
			$args = array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'author'         => $author_id,
			);

			$posts = get_posts($args);

			$titles = array();

			foreach ($posts as $post) {
				if (stripos($post->post_title, $serach) !== false) {
					$title = $post->post_title;
					
					$permalink = esc_url(get_permalink($post->ID));
					$titles[] = array(
						'name' => $title,
						'id'   => $permalink
					);
				}
			}

			if (!empty($titles)) {
				wp_send_json(array(
					'result' => true,
					'data' => $titles
				));
			} else {
				wp_send_json(array(
					'result' => false,
				));
			}
			die();
		}

		if (!empty($_POST['shahdev_page']) && $_POST['shahdev_page'] == 'page-category') {

			$category = isset($_POST['shahdev_category']) ? sanitize_text_field($_POST['shahdev_category']) : '';

			$args = array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'category_name'  => $category,
			);

			$posts = get_posts($args);

			$titles = array();

			foreach ($posts as $post) {
				if (stripos($post->post_title, $serach) !== false) {
					$title = $post->post_title;
					
					$permalink = esc_url(get_permalink($post->ID));
					$titles[] = array(
						'name' => $title,
						'id'   => $permalink
					);
				}
			}

			if (!empty($titles)) {
				wp_send_json(array(
					'result' => true,
					'data' => $titles
				));
			} else {
				wp_send_json(array(
					'result' => false,
				));
			}
			die();
		}


		if (!empty($_POST['shahdev_page']) && $_POST['shahdev_page'] == 'blog_page') {

			$args = array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
			);

			$posts = get_posts($args);

			$titles = array();

			foreach ($posts as $post) {
				if (stripos($post->post_title, $serach) !== false) {
					$title = $post->post_title;
					$permalink = esc_url(get_permalink($post->ID));
					$titles[] = array(
						'name' => $title,
						'id'   => $permalink
					);
				}
			}

			if (!empty($titles)) {
				wp_send_json(array(
					'result' => true,
					'data' => $titles
				));
			} else {
				wp_send_json(array(
					'result' => false,
				));
			}
			die();
		}
	
		if (!empty($_POST['shahdev_page']) && $_POST['shahdev_page'] == 'page-ecosystem') {
			$obj = fetch_projects_from_airtable();

			$search_results = array();
			foreach ($obj['projects'] as $key => $project) {
				if (stripos($project['name'], $serach) !== false) {
					if ($project['status'] !== 'pending') {
						$search_results[] = array(
							'name' => $project['name'],
							'id' => $project['id']
						);
					}
				}
			}
			if (!empty($search_results)) {
				wp_send_json(array(
					'result' => true,
					'data' => $search_results
				));
			} else {
				wp_send_json(array(
					'result' => false,
				));
			}
		}
	}
	die;
}

add_action('wp_ajax_shahdev_event_ajax_call', 'shahdev_event_ajax_call');
add_action('wp_ajax_nopriv_shahdev_event_ajax_call', 'shahdev_event_ajax_call');

function shahdev_event_ajax_call()
{

	global $event_query, $wp_rewrite;
	$term_id = isset($_POST['searchcategory']) ? $_POST['searchcategory'] : '';

	$category_slug = get_term($term_id)->slug;
	if (get_query_var('paged')) {
		$paged = get_query_var('paged');
	} elseif (get_query_var('page')) {
		$paged = get_query_var('page');
	} else {
		$paged = 1;
	}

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

	if ($term_id != 'all') {
		$args['tax_query'] =  array(
			array(
				'taxonomy' => 'event_listing_category',
				'field'    => 'term_id',
				'terms'    => $term_id,
			),
		);
	}

	$posts_query = new WP_Query($args);

	$post_data = array();

	if ($posts_query->have_posts()) {
		$html = '';
		while ($posts_query->have_posts()) {
			$posts_query->the_post();

			$post_id = get_the_ID();
			$country = esc_html(get_post_meta($post_id, 'country')[0]);
			$location_event = esc_html(get_post_meta($post_id, 'location')[0]);
			$outside_event = esc_url(get_post_meta($post_id, 'outside_event')[0]);

			$sahdev_is_set_date_event = '';
			$event_xml = esc_html(get_post_meta($post_id, 'event_meta', TRUE));
			if (!empty($event_xml)) {
				$sahdev_is_set_date_event = sep_get_the_event_start_date();
			}

			$tags = get_the_terms($post_id, 'event_listing_category')[0]->name;

			$link = get_permalink($post_id);
			if (!empty($outside_event) && isset($outside_event)) {
				$link = $outside_event;
			}

			$theme_directory = get_template_directory_uri();

			$country_flag_image = esc_url($theme_directory . '/img/community/flags/' . esc_attr(ucfirst(strtolower(trim($country)))) . '.svg');
			$html .= '<div class="module event-mod bdr">
        <div class="botlines">
            <img src="' . $theme_directory . '/img/community/botlines@2x.png">
        </div>
        <div class="mod-flag">
            <img src="' . $country_flag_image . '" alt="' . esc_attr($country) . '">
        </div>
        <div class="tag">' .  $tags . '</div>

        <p>' . $sahdev_is_set_date_event . '</p>
        <h3>' . get_the_title() . '</h3>
        <div class="loc">
            <div class="col left">
                <p class="xsm">Location</p>
                <p>' . $location_event . '</p>
            </div>
            <div class="col right">
                <p class="xsm">Country</p>
                <p>' .  $country . '</p>
            </div>
        </div>
        	<a href="' . $link . '" target="_blank" class="full"></a>
    	</div>';
		}
		$pagintaion_html = '';
		$pagintaion_html .= '<div class="news-pagination">';

		$posts_query->query_vars['paged'] > 1 ?  $current = $posts_query->query_vars['paged'] : $current = 1;

		$pagination_args = array(
			'format' => 'events/page/%#%/?cat=' . $category_slug,
			'base' => home_url('/%_%'),
			'total' => $posts_query->max_num_pages,
			'current' => 1,
			'show_all' => FALSE,
			'next_text' => 'Next',
			'prev_text' => 'Previous',
			'type' => 'array',
		);

		if (!(isset($_GET['search_keyword']))) {
			if ($wp_rewrite->using_permalinks())
				$pagination['base'] = user_trailingslashit(trailingslashit(remove_query_arg('page', get_pagenum_link(1))) . '?page=%#%/', 'paged');
			if (!empty($event_query->query_vars['s']))
				$pagination['add_args'] = array('s' => get_query_var('s'));
		}

		$pagination_base = get_permalink();

		$pagination = apply_filters('sep_pagination_links_default_args', $pagination_args);

		$pages = paginate_links($pagination);

		if (is_array($pages)) {
			$paged = (get_query_var('paged') == 0) ? 1 : get_query_var('paged');
			$pagintaion_html .= "<nav aria-label=Page navigation>";
			$pagintaion_html .= "<ul class=pagination>";

			foreach ($pages as $page) {
				$pagintaion_html .= '<li>' . $page . '</li>';
			}
			$pagintaion_html .= "</ul>";
			$pagintaion_html .= '<div class="clearfix"></div>';
			$pagintaion_html .= "</nav>";
		}
		wp_reset_postdata();
	}
	if (!empty($html)) {
		wp_send_json(array('response' => true, 'data' => $html, 'pagination' => $pagintaion_html));
	} else {
		wp_send_json(array('response' => false));
	}
	die;
}


// Add categories to pages
// $html  = apply_filters('ez_toc_add_custom_links',$html);
require 'temp_faqs.php';
add_filter( 'eztoc_autoinsert_final_toc_html' , 'add_for_preticullar_post' );
function add_for_preticullar_post($html){
	global $post;

	$parent_id = wp_get_post_parent_id( get_the_ID($post->ID) );
	$is_parent_page_faqs = get_the_title( $parent_id );			
	$post_type = get_post_type($post->ID);

	if($post_type === 'page')
	{
		if (!($parent_id == 16090 || $is_parent_page_faqs === 'FAQs')) {
			$html = '';
		}
		if((get_the_ID($post->ID) == 16090 || get_the_title( $post->ID ) === 'FAQs'))
		{
			$html = '';
		}
	}
	
	
	return $html;
}
// Function to create the FAQ custom post type
function create_faq_post_type() {
    $labels = array(
        'name'               => _x('FAQs', 'post type general name'),
        'singular_name'      => _x('FAQ', 'post type singular name'),
        'menu_name'          => _x('FAQs', 'admin menu'),
        'name_admin_bar'     => _x('FAQ', 'add new on admin bar'),
        'add_new'            => _x('Add New', 'FAQ'),
        'add_new_item'       => __('Add New FAQ'),
        'new_item'           => __('New FAQ'),
        'edit_item'          => __('Edit FAQ'),
        'view_item'          => __('View FAQ'),
        'all_items'          => __('All FAQs'),
        'search_items'       => __('Search FAQs'),
        'parent_item_colon'  => __('Parent FAQs:'),
        'not_found'          => __('No FAQs found.'),
        'not_found_in_trash' => __('No FAQs found in Trash.')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'             => array( 'slug' => 'shardeum-faq', 'with_front' => false ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments')
    );

    register_post_type('faq', $args);
}
add_action('init', 'create_faq_post_type');

// Function to create the FAQ Category custom taxonomy
function create_faq_taxonomy() {
    $labels = array(
        'name'              => _x('FAQ Categories', 'taxonomy general name'),
        'singular_name'     => _x('FAQ Category', 'taxonomy singular name'),
        'search_items'      => __('Search FAQ Categories'),
        'all_items'         => __('All FAQ Categories'),
        'parent_item'       => __('Parent FAQ Category'),
        'parent_item_colon' => __('Parent FAQ Category:'),
        'edit_item'         => __('Edit FAQ Category'),
        'update_item'       => __('Update FAQ Category'),
        'add_new_item'      => __('Add New FAQ Category'),
        'new_item_name'     => __('New FAQ Category Name'),
        'menu_name'         => __('FAQ Categories'),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'faq', 'with_front' => false ),
    );

    register_taxonomy('faq_category', array('faq'), $args);


}
add_action('init', 'create_faq_taxonomy');

// Function to modify the faq_category taxonomy slug
function modify_faq_category_taxonomy() {
    // Check if the taxonomy exists
    if (taxonomy_exists('faq_category')) {
        // Modify the rewrite rules for the taxonomy
        register_taxonomy(
            'faq_category', // Taxonomy name
            'faq', // Post type
            array(
                'label' => __('FAQ Categories'),
                'rewrite'           => array( 'slug' => 'faq', 'with_front' => false ),
                'hierarchical' => true,
            )
        );
		flush_rewrite_rules();
    }
}
add_action('init', 'modify_faq_category_taxonomy', 11);

require 'inc/schema-events.php';


/*******schema tag add on header  ************/

add_action('wp_head', 'add_seo_custom_schema_markup');

function add_seo_custom_schema_markup() {
    if (is_single()) {
        // Get custom field value
        $custom_field_value = get_post_meta(get_the_ID(), 'schema_field', true);

        // Decode the custom field value
   		 $custom_schema = json_decode($custom_field_value, true);

		// Check if the custom schema is an array
		if (is_array($custom_schema)) {
			// Encode the array back to a JSON string
			$custom_schema_json = json_encode($custom_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			?>
			<script type="application/ld+json">
				<?php echo $custom_schema_json; ?>
			</script>
		<?php	
		}
}
}

/*
function update_canonical_tag_on_404() {
    if (is_404()) {
        // Get the preferred canonical URL
        $preferred_url = get_site_url();

        // Output the canonical link tag
        echo '<link rel="canonical" href="' . esc_url($preferred_url) . '" />';
    }
}
add_action('wp_head', 'update_canonical_tag_on_404');

*/

/************ecosystem direct url trigger with project name so without 404 page redirect on 
function custom_ecosystem_rewrite_rule() {
    add_rewrite_rule(
        '^ecosystem/([^/]*)/?',    // Pattern to match URLs
        'index.php?pagename=ecosystem&project_name=$matches[1]',  // Target URL and query vars
        'top'   // Position in the rule list
    );
}
add_action('init', 'custom_ecosystem_rewrite_rule');

ecosyetem page***********/


function custom_ecosystem_query_vars($vars) {
    $vars[] = 'project_name';
    return $vars;
}
add_filter('query_vars', 'custom_ecosystem_query_vars');

// Block access to /wp-json/wp/v2/users endpoint
add_filter('rest_endpoints', function ($endpoints) {
    if (isset($endpoints['/wp/v2/users'])) {
        unset($endpoints['/wp/v2/users']);
    }
    return $endpoints;
});


/***********csp header  ********************/
function add_csp_header() {
    header("Content-Security-Policy: 
        default-src 'self'; 
        script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.bandit.network https://www.google.com; 
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; 
        img-src 'self' data: https://shardeum.nyc3.cdn.digitaloceanspaces.com; 
        connect-src 'self' https://api.airtable.com; 
        font-src 'self' https://fonts.gstatic.com; 
        frame-ancestors 'none'; 
        base-uri 'self';");
}
add_action('send_headers', 'add_csp_header');


function get_cpu_load() {
    if (stristr(PHP_OS, 'WIN')) {
        $cpu_load = null;
        @exec('wmic cpu get loadpercentage', $output);
        if ($output && is_array($output)) {
            foreach ($output as $line) {
                if (is_numeric(trim($line))) {
                    $cpu_load = trim($line);
                    break;
                }
            }
        }
        if ($cpu_load === null) {
            return 'N/A'; 
        }    
        return $cpu_load . ' %';
    } else {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return $load[0]; 
        }
    }
    return 'N/A'; 
}

/*****Ip Log file generate ******/

function log_page_visits() {
 
	 $ip = get_user_ip(); 
	// $ip ="12.0.0.1";
   	$page_title = get_the_title();

    $current_time = current_time('H:i:s');

    // SECURITY: do NOT write into ABSPATH (the web root) - anything there is publicly
    // downloadable at https://<site>/page_visit_log.txt and leaked visitor IPs.
    // Use the system temp dir instead (not web-accessible). Read it via the app console.
    $log_file = sys_get_temp_dir() . '/page_visit_log.txt';

    $log_entry = sprintf("IP: %s | Page: %s | Time: %s\n", $ip, $page_title, $current_time);

    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}
add_action('wp_head', 'log_page_visits'); 

function get_user_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {

        $ip = $_SERVER['HTTP_CLIENT_IP'];

    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {

        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]; 

    } else {

        $ip = $_SERVER['REMOTE_ADDR'];

    }

    return trim($ip);
}

function enqueue_custom_template_script()
{
	// Check if it's the faq page template
	if (is_page_template('page-templates/faqs.php')) {

		wp_enqueue_script(
			'custom-template-js',
			get_template_directory_uri() . '/js/faq.js',
			array('jquery'),
			null,
			true
		);
	}
}
add_action('wp_enqueue_scripts', 'enqueue_custom_template_script');

add_action('wpforms_process_complete', 'send_wpform_data_to_brevo_no_mapping', 10, 4);

function send_wpform_data_to_brevo_no_mapping($fields, $entry, $form_data, $entry_id) {
    // Specify the form ID to integrate with Brevo
    $target_form_id = 19628; // Replace with your specific form's ID

    // Check if the current form is the target form
    if ($form_data['id'] != $target_form_id) {
        return; // Exit if it's not the target form
    }

    // Brevo API Endpoint
    $brevo_endpoint = 'https://api.brevo.com/v3/contacts';

    // Fetch the API key from wp-config.php
    $api_key = defined('BREVO_API_KEY') ? BREVO_API_KEY : '';

    if (empty($api_key)) {
        error_log('Brevo API Key is not set.');
        return;
    }

    // Initialize data array
    $data = [
        'email' => '',
        'attributes' => [],
        'listIds' => [360], // Replace with your Brevo list ID
        'updateEnabled' => true,
    ];

    $wallet_field_id = 17; // Set the wallet field ID

    // Extract Email, First Name, and Last Name
    foreach ($fields as $field_id => $field) {
        $field_name = strtoupper(str_replace(' ', '_', $field['name']));
        $data['attributes'][$field_name] = sanitize_text_field($field['value']);

        // Set email field
        if (filter_var($field['value'], FILTER_VALIDATE_EMAIL)) {
            $data['email'] = sanitize_email($field['value']);
        }
    }

    // Map FIRSTNAME and LASTNAME to Brevo
    if (isset($fields[21]['first'])) {
        $data['attributes']['FIRSTNAME'] = sanitize_text_field($fields[21]['first']);
    }

    if (isset($fields[21]['last'])) {
        $data['attributes']['LASTNAME'] = sanitize_text_field($fields[21]['last']);
    }

    // Ensure email is provided
    if (empty($data['email'])) {
        error_log('Brevo Integration Error: Email field is missing.');
        return;
    }

    // Add wallet address if available
    if (isset($fields[$wallet_field_id]['value'])) {
        $data['attributes']['EVMWALLETADDRESS'] = sanitize_text_field($fields[$wallet_field_id]['value']);
    } else {
        error_log('Error: EVM Wallet Address is missing.');
    }

    // Send data to Brevo
    $response = wp_remote_post($brevo_endpoint, [
        'method'  => 'POST',
        'body'    => json_encode($data),
        'headers' => [
            'Content-Type' => 'application/json',
            'api-key'      => $api_key,
        ],
    ]);

    // Log the response
    if (is_wp_error($response)) {
        error_log('Brevo API Error: ' . $response->get_error_message());
    } else {
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        if ($response_code >= 200 && $response_code < 300) {
            error_log('Brevo API Success: ' . $response_body);
        } else {
            error_log('Brevo API Error (' . $response_code . '): ' . $response_body);
        }
    }
}

function display_download_button_wpforms() {
    // Check if the user is coming from a specific WPForms form ID with successful submission
    if ( isset( $_GET['wpforms_return'] ) && $_GET['wpforms_return'] == 'success' && isset( $_GET['wpforms_form_id'] ) ) {
        $allowed_form_id = 19492; 
        
        if ( intval( $_GET['wpforms_form_id'] ) === $allowed_form_id ) {
            echo '<a href="https://yourwebsite.com/your-download-file.pdf" class="download-btn" target="_blank">Download Now</a>';
        }
    } else {
        echo '<p>Thank you for visiting. This download is only available after form submission.</p>';
    }
}
add_shortcode( 'download_button', 'display_download_button_wpforms' );


function prevent_negative_like_count($check, $post_id, $meta_key, $meta_value) {
    if ($meta_key === 'pld_like_count' && $meta_value < 0) {
        return 0; // Ensure the like count never goes below 0
    }
    return $meta_value;
}
add_filter('pre_update_post_meta', 'prevent_negative_like_count', 10, 4);


function custom_body_class_for_ambassador( $classes ) {
    if ( is_page( 20760 ) ) {
        $classes[] = 'ambassador';
    }
    return $classes;
}
add_filter( 'body_class', 'custom_body_class_for_ambassador' );


// Temporary REST API patch for Gutenberg JSON errors
add_action('rest_api_init', function() {
    // Turn off unexpected output for REST requests
    if (defined('REST_REQUEST') && REST_REQUEST) {
        // Disable PHP notices/warnings from breaking JSON
        @ini_set('display_errors', 0);
        error_reporting(E_ERROR | E_PARSE);

        // Clean any accidental whitespace before REST API
        ob_start();
        ob_end_clean();
    }
}, 0);

// Force correct headers for REST API
add_action('rest_api_init', function() {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        header('Content-Type: application/json; charset=' . get_option('blog_charset'));
    }
}, 1);


/**
 * Disable all update notifications in WordPress
 */

// Disable core update notifications
// add_filter('pre_site_transient_update_core', '__return_null');

// Disable plugin update notifications
 // add_filter('pre_site_transient_update_plugins', '__return_null');

// Disable theme update notifications
 //add_filter('pre_site_transient_update_themes', '__return_null');

// Remove update count bubble from admin menu
 add_action('admin_menu', function() {
     remove_submenu_page('index.php', 'update-core.php');
 }, 999);

// Hide update nags from admin bar
 // add_action('admin_bar_menu', function($wp_admin_bar) {
 //     $wp_admin_bar->remove_node('updates');
 // }, 999);


//  function custom_wp_version_footer() {
//      echo 'Version 6.9.4';
//  }
// add_filter('update_footer', 'custom_wp_version_footer', 9999);

//  Optional: Disable automatic updates (for safety)
 add_filter('automatic_updater_disabled', '__return_true');
 add_filter('auto_update_core', '__return_false');
 add_filter('auto_update_plugin', '__return_false');
 add_filter('auto_update_theme', '__return_false');

/**
 * Fetch related posts for a single post directly through YARPP's PHP API,
 * avoiding internal HTTP requests to the YARPP REST endpoint that caused
 * 404/504 errors and PHP-FPM worker congestion.
 *
 * @param int $post_id The ID of the current post.
 * @return array List of related post IDs (empty array on failure/none).
 */
function shardeum_get_related_posts($post_id)
{
	if (empty($post_id)) {
		return array();
	}

	$cache_key = 'shardeum_related_posts_' . intval($post_id);
	$cached = get_transient($cache_key);
	if ($cached !== false) {
		return $cached;
	}

	$related_ids = array();

	// Direct YARPP PHP API: yarpp_related() returns related post objects/IDs.
	if (function_exists('yarpp_related')) {
		$related = yarpp_related(array(
			'post_type' => 'post',
			'limit'     => 8,
			'weight'    => array('body' => 1, 'title' => 2, 'tax' => 1),
			'template'  => 'list',
		), false); // false = return data, do not echo

		if (!empty($related) && is_array($related)) {
			foreach ($related as $item) {
				$id = is_object($item) ? ($item->ID ?? 0) : (is_array($item) ? ($item['ID'] ?? 0) : 0);
				if ($id && $id != $post_id) {
					$related_ids[] = intval($id);
				}
			}
		}
	}

	// Fallback: same-category posts if YARPP is unavailable or returns nothing.
	if (empty($related_ids)) {
		$category = get_the_category($post_id);
		if (!empty($category)) {
			$cat_id = intval($category[0]->term_id);
			$args = array(
				'posts_per_page' => 8,
				'category__in'   => array($cat_id),
				'post__not_in'   => array($post_id),
				'orderby'        => 'date',
			);
			$fallback = get_posts($args);
			foreach ($fallback as $p) {
				$related_ids[] = intval($p->ID);
			}
		}
	}

	set_transient($cache_key, $related_ids, HOUR_IN_SECONDS);
	return $related_ids;
}
