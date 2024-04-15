<?php
/**
 * Shardeum Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Shardeum
 * @since 1.0.0
 */
//From GIT created a new child theme, test 1
/**
 * Define Constants
 */
define( 'CHILD_THEME_SHARDEUM_VERSION', '1.0.0' );

/**
 * Enqueue styles
 */
function child_enqueue_styles() {

	wp_enqueue_style( 'shardeum-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_SHARDEUM_VERSION, 'all' );

}

add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );
//Remove redirect loop from the homepage
remove_filter('template_redirect','redirect_canonical');
add_filter( 'login_redirect', function( $url, $query, $user ) {
    return admin_url( 'index.php' );
}, 10, 3 );

add_action( 'wp_head', 'cor_rel_next_prev_pagination' );
function cor_rel_next_prev_pagination() {
  $paged = (get_query_var('page')) ? get_query_var('page') : 1;

	if(is_paged()){
 
?>
  <link rel="prev" href="<?php echo get_pagenum_link( $paged - 1 ); ?>">
<?php
 
?>
  <link rel="next" href="<?php echo get_pagenum_link( $paged + 1 ); ?>">
<?php
	}
}
function prefix_filter_canonical_example($canonical){
	
		if(is_paged() && is_front_page()){
			  $paged = (get_query_var('page')) ? get_query_var('page') : 1;
			return get_pagenum_link( $paged );
		}
	
	return $canonical;
}

add_filter( 'wpseo_canonical', 'prefix_filter_canonical_example' );


function post_to_discord($new_status, $old_status, $post) { 
    if(get_option('discord_webhook_url') == null) 
        return;
 
    if ( $new_status != 'publish' || $old_status == 'publish' || $post->post_type != 'post')
        return;
 
    $webhookURL = get_option('discord_webhook_url');
    $id = $post->ID;
 
    $author = $post->post_author;
    $authorName = get_the_author_meta('display_name', $author);
    $postTitle = $post->post_title;
    $permalink = get_permalink($id);
    $message = $authorName . " just posted \"**" . $postTitle . "**\" for your reading pleasure: " . $permalink;
 
    $postData = array('content' => $message);
 
    $curl = curl_init($webhookURL);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");  
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
 
    $response = curl_exec($curl);
    $errors = curl_error($curl);        
 
    log_message($errors);
}
 
function log_message($log) {
      if (true === WP_DEBUG) {
            if (is_array($log) || is_object($log)) {
                error_log(print_r($log, true));
            } else {
                error_log($log);
            }
        }
}
 
//add_action('transition_post_status', 'post_to_discord', 10, 3);
 
function post_to_discord_section_callback() {
  echo "<p>A valid Discord Webhook URL to the announcements channel is required.";
}
 
function post_to_discord_input_callback() {
 
  echo '<input name="discord_webhook_url" id="discord_webhook_url" type="text" value="' . get_option('discord_webhook_url') . '">';
}
 
function post_to_discord_settings_init() {
 add_settings_section(
   'discord_webhook_url',
   'Post to Discord',
   'post_to_discord_section_callback',
   'general'
 );
 
 add_settings_field(
   'discord_webhook_url',
   'Discord Webhook URL',
   'post_to_discord_input_callback',
   'general',
   'discord_webhook_url'
 );
 
 register_setting( 'general', 'discord_webhook_url' );
}
 
// add_action( 'admin_init', 'post_to_discord_settings_init' );

//Don`t force noopener and noreferre by Infidigit

add_filter( 'the_content', static function($content) { 
  $replace = array(" noreferrer" => "" ,"noreferrer " => "");
  $new_content = strtr($content, $replace);
  return $new_content;
 }, 99 );

add_filter( 'wp_schema_pro_role', 'function_name');
function function_name( $roles ){
$new_roles = array('editor');
$roles = array_merge($roles,$new_roles);
return $roles;
}

function custom_admin_bar_links() {
    global $wp_admin_bar;

    // Remove the existing dashboard link
    $wp_admin_bar->remove_node('dashboard');
	$wp_admin_bar->remove_node('themes');
	$wp_admin_bar->remove_node('widgets');
	$wp_admin_bar->remove_node('menus');
    // Add a new dashboard link with a custom URL
    $wp_admin_bar->add_node(array(
        'id'    => 'custom-dashboard',
        'title' => 'Dashboard',
        'href'  => 'https://shardeum.org/blog/wp-admin/index.php',
		'parent' => 'site-name',
		'position' => 0
    ));
}
add_action('wp_before_admin_bar_render', 'custom_admin_bar_links');

function mrova_astra_single_post_navigation($args) {
  // Get the previous and next post objects
  $previous_post = get_previous_post();
  $next_post = get_next_post();
  
  // Add the thumbnail and labels to the navigation links
  if ($previous_post) {
      $args['prev_text'] .= '<div class="navigation-title">' . get_the_title($previous_post->ID) . '</div>';
      $args['prev_text'] .= '<div class="navigation-thumbnail">' . get_the_post_thumbnail($previous_post->ID) . '</div>';
      
  }
  if ($next_post) {
      $args['next_text'] .= '<div class="navigation-title">' . get_the_title($next_post->ID) . '</div>';
      $args['next_text'] .= '<div class="navigation-thumbnail">' . get_the_post_thumbnail($next_post->ID) . '</div>';
      
  }
  
  return $args;
}
add_filter('astra_single_post_navigation', 'mrova_astra_single_post_navigation');


// function assign_categories_to_posts($data) {
//   foreach ($data as $datum) {
//       $category_name = $datum['category'];
//       $urls = $datum['urls'];

//       if (!term_exists($category_name, 'category')) {
//           $result = wp_insert_term($category_name, 'category');
//           if (is_wp_error($result)) {
//               echo $result->get_error_message();
//               continue;
//           }

//           $category_id = $result['term_id'];
//       } else {
//           $category_id = get_term_by('name', $category_name, 'category')->term_id;
//       }

//       foreach ($urls as $url) {
//           $post_id = url_to_postid($url);
//           if ($post_id === 0) {
//               echo "The post with the URL {$url} was not found.";
//               continue;
//           }

//           wp_set_post_categories($post_id, array($category_id), true);
//       }
//   }
// }


// function run_mrova_create_subcategories() {
//     if (isset($_GET['run']) && $_GET['run'] === 'assign_categories_to_posts') {
//       $data = json_decode('[
//         {
//             "category": "NFT & Metaverse",
//             "urls": [
//                 "https://shardeum.org/blog/top-10-nft-use-cases-in-2022/",
//                 "https://shardeum.org/blog/what-is-soulbound-tokens-sbt-nft/",
//                 "https://shardeum.org/blog/ordinals-nfts/",
//                 "https://shardeum.org/blog/nft-vs-metaverse/",
//                 "https://shardeum.org/blog/poap/",
//                 "https://shardeum.org/blog/what-are-cryptopunks/",
//                 "https://shardeum.org/blog/what-is-the-sandbox/",
//                 "https://shardeum.org/blog/nft-risks-and-challenges/",
//                 "https://shardeum.org/blog/how-to-mint-nfts/",
//                 "https://shardeum.org/blog/how-to-make-and-sell-an-nft-for-free/",
//                 "https://shardeum.org/blog/metaverse-a-virtual-way-of-living/",
//                 "https://shardeum.org/blog/how-metaverse-can-enable-ethical-practices-in-web3/",
//                 "https://shardeum.org/blog/what-is-metaverse-crypto/",
//                 "https://shardeum.org/blog/how-to-buy-land-in-metaverse/"
//             ]
//         },
//         {
//             "category": "Popular Blockchain Dapps",
//             "urls": [
//                 "https://shardeum.org/blog/blockchain-node-providers/",
//                 "https://shardeum.org/blog/top-layer-1-crypto-projects/",
//                 "https://shardeum.org/blog/best-dapp-browsers/",
//                 "https://shardeum.org/blog/top-ethereum-bridges/",
//                 "https://shardeum.org/blog/best-blockchain-explorers/",
//                 "https://shardeum.org/blog/best-decentralized-storage-networks/",
//                 "https://shardeum.org/blog/what-is-a-blockchain-platform/",
//                 "https://shardeum.org/blog/best-asic-miners/",
//                 "https://shardeum.org/blog/best-cross-chain-bridges/",
//                 "https://shardeum.org/blog/top-nft-marketplaces/",
//                 "https://shardeum.org/blog/crypto-mining-platforms/",
//                 "https://shardeum.org/blog/best-p2p-crypto-exchanges/",
//                 "https://shardeum.org/blog/best-crypto-exchanges/",
//                 "https://shardeum.org/blog/best-crypto-games/",
//                 "https://shardeum.org/blog/best-crypto-faucet/",
//                 "https://shardeum.org/blog/top-stablecoins-2022/",
//                 "https://shardeum.org/blog/best-decentralized-exchanges/",
//                 "https://shardeum.org/blog/crypto-dao-projects/",
//                 "https://shardeum.org/blog/defi-hacks/",
//                 "https://shardeum.org/blog/best-defi-wallets/",
//                 "https://shardeum.org/blog/best-metaverse-wallets/",
//                 "https://shardeum.org/blog/best-metaverse-platform/",
//                 "https://shardeum.org/blog/nft-tracking-tools/",
//                 "https://shardeum.org/blog/best-nft-land-projects/",
//                 "https://shardeum.org/blog/best-nft-artists/",
//                 "https://shardeum.org/blog/best-nft-discord-servers/",
//                 "https://shardeum.org/blog/crypto-hacks/",
//                 "https://shardeum.org/blog/decentralized-social-media/"
//             ]
//         },
//         {
//             "category": "Blockchain Discourse",
//             "urls": [
//                 "https://shardeum.org/blog/physical-layer-in-osi-model/",
//                 "https://shardeum.org/blog/how-can-web-3-make-sure-the-world-stays-connected-to-the-internet/",
//                 "https://shardeum.org/blog/cryptocurrency-and-sanctions/",
//                 "https://shardeum.org/blog/web-3-0-in-simple-terms-prepare-and-make-a-move-to-the-evolving-industry/",
//                 "https://shardeum.org/blog/web3-events/",
//                 "https://shardeum.org/blog/what-are-the-features-of-web-3-0/",
//                 "https://shardeum.org/blog/what-is-mev-in-blockchain-and-how-will-shardeum-eliminate-it/",
//                 "https://shardeum.org/blog/stack-mobile/",
//                 "https://shardeum.org/blog/enterprise-grade-blockchain/",
//                 "https://shardeum.org/blog/shardeum-swap-logo-concept-behind-it/"
//             ]
//         }
//     ]         
//     ', true);
//       assign_categories_to_posts($data);
//     }
// }

// add_action('init', 'run_mrova_create_subcategories');