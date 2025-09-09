<?php
	/**
	 * @package WordPress
	 * @subpackage shardeum
	 */
	include('inc/header-setup.php');  ?>
	
	<!DOCTYPE HTML>
	<html lang="en">
	<head>

		<title><?php wp_title('|', true, 'right'); ?></title>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
		<link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/img/favicons/apple-touch-icon.png" />
		<link rel="icon" type="image/png" sizes="32x32" href="<?php echo get_template_directory_uri(); ?>/img/favicons/favicon-32x32.png" />
		<link rel="icon" type="image/png" sizes="16x16" href="<?php echo get_template_directory_uri(); ?> /img/favicons/favicon-16x16.png" />
		<link rel="manifest" href="<?php echo get_template_directory_uri(); ?> /img/favicons/site.webmanifest" />
		<link rel="mask-icon" href="<?php echo get_template_directory_uri(); ?> /img/favicons/safari-pinned-tab.svg" color="#000000" />
		
		<!-- Cookie consent v2 for Google --> 
		<!-- <script>
			window.dataLayer = window.dataLayer || [];
			function gtag() {
				dataLayer.push(arguments);
			}
			gtag("consent", "default", {
				ad_storage: "denied",
				ad_user_data: "denied", 
				ad_personalization: "denied",
				analytics_storage: "granted",
				functionality_storage: "denied",
				personalization_storage: "denied",
				security_storage: "granted",
				wait_for_update: 2000,
			});
			gtag("set", "ads_data_redaction", true);
			gtag("set", "url_passthrough", true);
		</script> -->

		<!-- Google Tag Manager -->
		<script>
			(function(w, d, s, l, i) {
				w[l] = w[l] || [];
				w[l].push({
					'gtm.start': new Date().getTime(),
					event: 'gtm.js'
				});
				var f = d.getElementsByTagName(s)[0],
					j = d.createElement(s),
					dl = l != 'dataLayer' ? '&l=' + l : '';
				j.async = true;
				j.src =
					'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
				f.parentNode.insertBefore(j, f);
			})(window, document, 'script', 'dataLayer', 'GTM-N6NTB5C');
		</script>
		  <!-- Initial links (will be updated by JS) -->
		  <link rel="prev" href="">
    	  <link rel="next" href="">
		  <script>
   			 var siteUrl = '<?php echo get_site_url(); ?>';
		  </script>

<?php if (strpos($_SERVER['REQUEST_URI'], '/mica') !== false) : ?>
	<!-- HTML Meta Tags -->
	<title>Shardeum Secures MiCA Approval Pre-TGE</title>
	<meta name="description" content="Shardeum, the autoscaling Layer 1 blockchain, secures MiCA approval and publishes its compliant whitepaper ahead of TGE—clearing the path for SHM listings across all 27 EU nations.">
	<!-- Facebook Meta Tags -->
	<meta property="og:url" content="https://shardeum.org/mica">
	<meta property="og:type" content="website">
	<meta property="og:title" content="Shardeum Secures MiCA Approval Pre-TGE">
	<meta property="og:description" content="Shardeum, the autoscaling Layer 1 blockchain, secures MiCA approval and publishes its compliant whitepaper ahead of TGE—clearing the path for SHM listings across all 27 EU nations.">
	<meta property="og:image" content="https://opengraph.b-cdn.net/production/images/1474f943-f536-4165-85f4-b782fe9bfbfb.jpg?token=aH-gruRlDaVFdDoFq9EC56KcJTVkM5f5zg7_cT4ME0s&height=630&width=1200&expires=33281506543">
	<!-- Twitter Meta Tags -->
	<meta name="twitter:card" content="summary_large_image">
	<meta property="twitter:domain" content="shardeum.org">
	<meta property="twitter:url" content="https://shardeum.org/mica">
	<meta name="twitter:title" content="Shardeum Secures MiCA Approval Pre-TGE">
	<meta name="twitter:description" content="Shardeum, the autoscaling Layer 1 blockchain, secures MiCA approval and publishes its compliant whitepaper ahead of TGE—clearing the path for SHM listings across all 27 EU nations.">
	<meta name="twitter:image" content="https://opengraph.b-cdn.net/production/images/1474f943-f536-4165-85f4-b782fe9bfbfb.jpg?token=aH-gruRlDaVFdDoFq9EC56KcJTVkM5f5zg7_cT4ME0s&height=630&width=1200&expires=33281506543">
<?php endif; ?>


		<!---Quize style and script-->
		<!--<link rel="stylesheet" href="https://sdk.bandit.network/quest/style.css"/>-->
		<!--<script type="module" src="https://sdk.bandit.network/quest/index.js"></script>-->
		<!--<script type="module" src="https://sdk.bandit.network/quest/index.js" ></script>-->

		<?php wp_head(); ?>
		<!-- End Google Tag Manager -->

	</head>
	<?php 
		$shardeum_class_event_posts = '';
		if (is_singular('event_listing')){
			$shardeum_class_event_posts = esc_attr(' shardeum-event-posts');
		}
	?>

<body id="page-<?php echo esc_attr($GLOBALS['templateName']); ?>" 
      class="<?php echo esc_attr($GLOBALS['formattedName']); ?><?php if ($GLOBALS['isHome']) {echo ' dark';} ?> 
             <?php echo esc_attr(strtolower($GLOBALS['parentName'])); echo $shardeum_class_event_posts; ?> 
             <?php echo esc_attr(join(' ', get_body_class())); ?>" 
      data-parent="<?php echo esc_attr(strtolower($GLOBALS['parentName'])); ?>" 
      data-page="<?php echo esc_attr(strtolower(get_the_title())); ?>">

		<?php do_action('wp_body_open') ?>

		<!-- Google Tag Manager (noscript) -->

		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N6NTB5C" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

		<!-- End Google Tag Manager (noscript) -->

		<!-- GLOBAL: LOADER -->

		<?php

		$bgcolors = ['#A4FF00', '#FF0098', '#1EFFFA', '#FF4C0F', '#FBFF1E'];
		$rand = rand(0, count($bgcolors) - 1);
		?>
		<div id="loader" <?php if (!$GLOBALS['isHome']) { echo ' style="background-color:' . $bgcolors[$rand] . '"'; } ?>></div>

		<!-- GLOBAL: HEADER -->

		<header id="globalHeader" class="global">

			<div class="main-menu dsk-only">
				<nav>
					<ul class="top">

						<?php

						$isTopMenu = true;
						include('inc/menu.php');

						?>

					</ul>
				</nav>
			</div>

			<div class="cta-header dsk-only">
				<?php $btn = get_field('header_btn', 'option');
				$sa = true;
				include('inc/cta-btn.php'); ?>
			</div>

		</header>

		<!-- END HEADER -->


		<!-- GLOBAL: MENU -->

		<div id="globalMenu" class="global">

			<div class="logo-main">
				<div class="cp">
				<?php
// Detect if it's the Ambassador page
$ambassador_page = get_page_by_path('ambassador');
$current_id      = get_queried_object_id();
$is_ambassador   = ( $ambassador_page && $current_id === $ambassador_page->ID );
?>

<?php if ( $is_ambassador ) : ?>
    <!-- White Logo for Ambassador Page -->
    <svg class="site-logo site-logo-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 218 47" width="218" height="47">
        <g>
            <path d="M11.7,35.6L5.8,46h39.8l-5.8-10.4H11.7z" fill="#fff"></path>
            <path d="M19.9,0L0,35.6h11.7l14.1-25.1L19.9,0z" fill="#fff"></path>
            <path d="M31.6,0l-5.8,10.4l14.1,25.1h11.7L31.6,0z" fill="#fff"></path>
            <path d="M25.7,20.7c3.5,0,6.3,2.9,6.3,6.5s-2.8,6.5-6.3,6.5c-3.5,0-6.3-2.9-6.3-6.5S22.3,20.7,25.7,20.7z" fill="#fff"></path>
        </g>

        <path d="M70.8,7.1c5.2,0,8.5,3,8.8,7.8h-3.7c-0.2-2.8-2.1-4.4-5.1-4.4c-3.4,0-5.6,1.8-5.6,4.5c0,2.2,1.2,3.6,3.8,4.2
        l4.5,1.1c4.4,1,6.7,3.5,6.7,7.5c0,5-3.8,8.2-9.5,8.2c-5.5,0-9.2-3-9.4-7.8h3.7c0.1,2.7,2.2,4.4,5.7,4.4c3.6,0,5.9-1.7,5.9-4.5
        c0-2.2-1.2-3.6-3.7-4.2l-4.5-1c-4.4-1-6.7-3.7-6.7-7.7C61.5,10.3,65.2,7.1,70.8,7.1z" fill="#fff"></path>

        <path d="M82.2,35.5V7.1h3.5v12.5c1.2-2.1,3.4-3.4,6.2-3.4c4.7,0,6.9,3.1,6.9,7.9v11.6h-3.5V24.8c0-3.8-1.8-5.4-4.4-5.4
        c-3.4,0-5.2,2.6-5.2,5.8v10.3H82.2z" fill="#fff"></path>

        <path d="M113.6,27.4v-1l-4.7,0.4c-3.1,0.3-4.4,1.5-4.4,3.4c0,2,1.4,3,3.7,3C111.6,33.2,113.6,31,113.6,27.4z M101,30.3
        c0-3.5,2.5-5.7,6.8-6l5.8-0.5v-0.5c0-3.2-1.8-4.3-4.3-4.3c-3,0-4.6,1.4-4.6,3.6h-3.1c0-3.9,3.1-6.5,7.9-6.5c4.5,0,7.6,2.5,7.6,7.6
        v11.9h-3l-0.4-3.1c-0.9,2.2-3.4,3.5-6.4,3.5C103.3,36,101,33.7,101,30.3z" fill="#fff"></path>

        <path d="M130.5,19.8h-1.6c-3.3,0-5.4,2.1-5.4,5.7v10H120V16.7h3.3l0.2,2.9c0.7-2,2.6-3.3,5.1-3.3c0.6,0,1.2,0.1,1.9,0.2
        V19.8z" fill="#fff"></path>

        <path d="M145.1,26c0-3.9-2.2-6.7-5.8-6.7s-5.7,2.8-5.7,6.7c0,3.9,2.1,6.7,5.7,6.7S145.1,30,145.1,26z M130,26.2
        c0-5.8,3.3-10.1,8.7-10.1c2.8,0,5.2,1.3,6.4,3.6V7.1h3.5v28.5h-3.1l-0.3-3.4c-1.2,2.6-3.7,3.9-6.6,3.9C133.2,36,130,31.9,130,26.2z" fill="#fff"></path>

        <path d="M154.1,24.4h10.6c0-3.1-2-5.2-5.1-5.2C156.5,19.1,154.5,21,154.1,24.4z M150.6,26.1c0-5.9,3.6-10,8.9-10
        c5.2,0,8.6,3.7,8.6,9.3v1.4l-14.2,0c0.3,4,2.3,6.2,5.8,6.2c2.7,0,4.5-1.2,5.1-3.3h3.3c-0.9,4.1-4,6.3-8.5,6.3
        C154.3,36,150.6,32,150.6,26.1z" fill="#fff"></path>

        <path d="M186.4,16.6v18.9h-3.1l-0.4-2.9c-1,2-3.5,3.3-6.2,3.3c-4.3,0-6.7-3-6.7-7.6V16.6h3.5v10.6
        c0,4.1,1.7,5.6,4.4,5.6c3.2,0,5-2.1,5-6.2v-10H186.4z" fill="#fff"></path>

        <path d="M189.6,35.6V16.6h3.1l0.3,2.5c0.9-1.8,2.9-3,5.5-3c2.8,0,4.9,1.5,5.8,3.8c0.9-2.4,3.1-3.8,5.9-3.8
        c4.2,0,6.7,2.7,6.7,7.1v12.4h-3.4V24.1c0-3-1.6-4.7-4.1-4.7c-2.7,0-4.4,1.9-4.4,5v11.2h-3.5V24c0-3-1.6-4.6-4-4.6
        c-2.7,0-4.4,1.9-4.4,4.9v11.2H189.6z" fill="#fff"></path>
    </svg>

<?php else : ?>
    <!-- Black Logo for Normal Pages -->
    <svg class="site-logo site-logo-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 218 47" width="218" height="47">
        <g>
            <path d="M11.7,35.6L5.8,46h39.8l-5.8-10.4H11.7z" fill="#000"></path>
            <path d="M19.9,0L0,35.6h11.7l14.1-25.1L19.9,0z" fill="#000"></path>
            <path d="M31.6,0l-5.8,10.4l14.1,25.1h11.7L31.6,0z" fill="#000"></path>
            <path d="M25.7,20.7c3.5,0,6.3,2.9,6.3,6.5s-2.8,6.5-6.3,6.5c-3.5,0-6.3-2.9-6.3-6.5S22.3,20.7,25.7,20.7z" fill="#000"></path>
        </g>

        <path d="M70.8,7.1c5.2,0,8.5,3,8.8,7.8h-3.7c-0.2-2.8-2.1-4.4-5.1-4.4c-3.4,0-5.6,1.8-5.6,4.5c0,2.2,1.2,3.6,3.8,4.2
        l4.5,1.1c4.4,1,6.7,3.5,6.7,7.5c0,5-3.8,8.2-9.5,8.2c-5.5,0-9.2-3-9.4-7.8h3.7c0.1,2.7,2.2,4.4,5.7,4.4c3.6,0,5.9-1.7,5.9-4.5
        c0-2.2-1.2-3.6-3.7-4.2l-4.5-1c-4.4-1-6.7-3.7-6.7-7.7C61.5,10.3,65.2,7.1,70.8,7.1z" fill="#000"></path>

        <path d="M82.2,35.5V7.1h3.5v12.5c1.2-2.1,3.4-3.4,6.2-3.4c4.7,0,6.9,3.1,6.9,7.9v11.6h-3.5V24.8c0-3.8-1.8-5.4-4.4-5.4
        c-3.4,0-5.2,2.6-5.2,5.8v10.3H82.2z" fill="#000"></path>

        <path d="M113.6,27.4v-1l-4.7,0.4c-3.1,0.3-4.4,1.5-4.4,3.4c0,2,1.4,3,3.7,3C111.6,33.2,113.6,31,113.6,27.4z M101,30.3
        c0-3.5,2.5-5.7,6.8-6l5.8-0.5v-0.5c0-3.2-1.8-4.3-4.3-4.3c-3,0-4.6,1.4-4.6,3.6h-3.1c0-3.9,3.1-6.5,7.9-6.5c4.5,0,7.6,2.5,7.6,7.6
        v11.9h-3l-0.4-3.1c-0.9,2.2-3.4,3.5-6.4,3.5C103.3,36,101,33.7,101,30.3z" fill="#000"></path>

        <path d="M130.5,19.8h-1.6c-3.3,0-5.4,2.1-5.4,5.7v10H120V16.7h3.3l0.2,2.9c0.7-2,2.6-3.3,5.1-3.3c0.6,0,1.2,0.1,1.9,0.2
        V19.8z" fill="#000"></path>

        <path d="M145.1,26c0-3.9-2.2-6.7-5.8-6.7s-5.7,2.8-5.7,6.7c0,3.9,2.1,6.7,5.7,6.7S145.1,30,145.1,26z M130,26.2
        c0-5.8,3.3-10.1,8.7-10.1c2.8,0,5.2,1.3,6.4,3.6V7.1h3.5v28.5h-3.1l-0.3-3.4c-1.2,2.6-3.7,3.9-6.6,3.9C133.2,36,130,31.9,130,26.2z" fill="#000"></path>

        <path d="M154.1,24.4h10.6c0-3.1-2-5.2-5.1-5.2C156.5,19.1,154.5,21,154.1,24.4z M150.6,26.1c0-5.9,3.6-10,8.9-10
        c5.2,0,8.6,3.7,8.6,9.3v1.4l-14.2,0c0.3,4,2.3,6.2,5.8,6.2c2.7,0,4.5-1.2,5.1-3.3h3.3c-0.9,4.1-4,6.3-8.5,6.3
        C154.3,36,150.6,32,150.6,26.1z" fill="#000"></path>

        <path d="M186.4,16.6v18.9h-3.1l-0.4-2.9c-1,2-3.5,3.3-6.2,3.3c-4.3,0-6.7-3-6.7-7.6V16.6h3.5v10.6
        c0,4.1,1.7,5.6,4.4,5.6c3.2,0,5-2.1,5-6.2v-10H186.4z" fill="#000"></path>

        <path d="M189.6,35.6V16.6h3.1l0.3,2.5c0.9-1.8,2.9-3,5.5-3c2.8,0,4.9,1.5,5.8,3.8c0.9-2.4,3.1-3.8,5.9-3.8
        c4.2,0,6.7,2.7,6.7,7.1v12.4h-3.4V24.1c0-3-1.6-4.7-4.1-4.7c-2.7,0-4.4,1.9-4.4,5v11.2h-3.5V24c0-3-1.6-4.6-4-4.6
        c-2.7,0-4.4,1.9-4.4,4.9v11.2H189.6z" fill="#000"></path>
    </svg>
<?php endif; ?>


<a href="<?= esc_attr( $GLOBALS['url'] ); ?>" class="full"></a>




				</div>
			</div>

			<div class="menu-wrap">
				<div class="side-menu">
					<div class="menu-btn">
						<div class="inner">
							<div>
								<div class="menu-line top"></div>
								<div class="menu-line mid"></div>
								<div class="menu-line bot"></div>
							</div>
						</div>
					</div>

					<div class="menu-inner">
						<div>
							<nav class="main-menu">
								<ul class="top">

									<?php

									$isTopMenu = false;
									include('inc/menu.php');

									?>

								</ul>
							</nav>

							<div class="cta-group stack anim">

								<?php

								$cta_group = get_field('sidemenu_cta', 'option');
								if(!empty($cta_group))
								{	
									include('inc/cta-group.php');
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- END MENU -->
		<?php 		
			$btn = get_field('news_callout', 2)['link'];
			if ($btn != '') :
		?>
		<div class="news-callout dsk-only">
			<div class="inner">
				<p>
					<?php 
						echo get_field('news_callout', 2)['text'];
						echo ' <a href="' . esc_url($btn['url']) . '" target="' . esc_attr($btn['target']) . '" class="ul-btn">' . esc_html($btn['title']) . '</a>';
					?>
				</p>
			</div>
		</div>
		<?php endif; ?>

<?php //log_server_ip_page_template_and_cpu_usage(); ?>	
