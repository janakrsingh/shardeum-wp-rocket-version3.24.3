<?php  /* Template Name: Ambassador */  ?>

<?php get_header(); ?>


<style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      line-height: 1.5;
      background: #fff;
      color: #333;
    }

    /* Hero Section */
    .hero {
      background: #2b3dff;
      color: #fff;
      text-align: center;
      padding: 60px 20px;
      margin: 50px ;
    }

    .hero h1 {
      font-size: 2.5rem;
      margin: 20px 0;
    }

    .hero .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 12px 24px;
      background: #fff;
      color: #2b3dff;
      border-radius: 25px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }

    .hero .btn:hover {
      background: #f1f1f1;
    }

    /* Auto-scroll Image Section */
    .carousel {
      display: flex;
      overflow: hidden;
      position: relative;
      width: 100%;
    }

    .carousel-track {
      display: flex;
      animation: scroll 20s linear infinite;
    }

    .carousel img {
      width: 100%;
      max-width: 400px;
      margin: 5px;
      border-radius: 10px;
    }

    @keyframes scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* Ambassador Types */
    .section {
      padding: 60px 20px;
      text-align: center;
    }

    .section h2 {
      margin-bottom: 30px;
      font-size: 2rem;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 30px;
      max-width: 1000px;
      margin: auto;
    }

    .card {
      background: #f9f9f9;
      padding: 20px;
      border-radius: 12px;
      text-align: left;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .card h3 {
      margin-bottom: 10px;
      font-size: 1.2rem;
      color: #2b3dff;
    }

    /* Contribution Section */
    .contribute {
      background: #2b3dff;
      color: #fff;
      padding: 60px 20px;
    }

    .contribute h2 {
      margin-bottom: 30px;
      font-size: 2rem;
    }

    .contribute .cards {
      background: transparent;
    }

    .contribute .card {
      background: #fff;
      color: #333;
    }

       .feature-cards {
      margin: 30px 0;
    }
    .feature-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      margin: 10px;
      height: 100%;
    }
    .feature-card img {
      width: 80px;
      margin-bottom: 15px;
    }
    .feature-card h3 {
      font-size: 20px;
      margin: 10px 0;
    }
    .feature-card p {
      font-size: 14px;
      line-height: 1.5;
      color: #555;
    }
    .slick-prev, .slick-next {
      background: #000;
      border-radius: 50%;
      width: 35px;
      height: 35px;
      z-index: 2;
    }
    .slick-prev:before, .slick-next:before {
      color: #fff;
      font-size: 18px;
    }

    /* Ambassadors Grid */
    
  </style>


  <section class="ambassador-banner community-mod pt-120 has-open plax-grp banner-mainnet played">
    <div class="max-wrap pad-wrap header">
        <div class="text-center">
          <span class="spread">LET'S SPREAD DECENTRALIZATION </span>
            <h1>Become a Shardeum Ambassador</h1>
        </div>
    </div>
  <a href="https://shardeum.org/occ/?_gl=1*yars3d*_gcl_au*MzUyNDI4MTM3LjE3NTczMDcyNDc.*_ga*MTI5ODQ2NDM4My4xNzU3MzA3MjQ4*_ga_2VJLR99VYW*czE3NTczMDcyNDgkbzEkZzEkdDE3NTczMDc5MTgkajE2JGwwJGgw" target="_blank" class="cta-btn split has-arr" data-text="Apply Now" data-wpel-link="external"><span class="cta-txt">Apply Now</span><span class="cta-arr"><span class="arr"><div class="arr-img"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div></span></span></a>
  </section>


 <section class="ambassador_marquee">
					<div class="animate-slide-to-left">
					

						    <ul>
                                                    <li>
                    <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/f86955bc18af23b6fe446e5eac62f558ff5f246f.jpg" alt="image">
                </li>
                                        <li>
                    <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/30fbd5bde485d12bdbf5a5907ffecf5354687aed.jpg" alt="image">
                </li>
                                        <li>
                    <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/03b9c2dba48a3379f987436d910c42290093a295.jpg" alt="image">
                </li>
                                        <li>
                    <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/cbebc70af82fa0e2fed8fa17bd8a8276f5cc6a77.jpg" alt="image">
                </li>
                
                                       
                                                    
                        </ul>
			</div>
	</section>



  <section class=" ambassador-type">
  <div class="max-wrap">
    <h2>Shardeum Ambassador Types</h2>
    <p>
      Ambassadors are community builders who champion and simplify Shardeum's mission –
      driving awareness, growth, engagement, events, and insights, under each of the
      following four strategic pillars.
    </p>
  </div>

  <div class="cards">
    <div class="card feature-banner" role="group" aria-label="Signalers feature">
      <div class="feature-icon" aria-hidden="true">
        <img src="https://via.placeholder.com/48/FFF/000?text=👤" alt="">
      </div>
      <div class="feature-content">
        <h3 class="feature-title">Signalers</h3>
        <p class="feature-desc">
          Signalers transform market data and trends into actionable insights that build conviction in the Shardeum ecosystem.
        </p>
      </div>
    </div>

    <div class="card feature-banner" role="group" aria-label="Narrators feature">
      <div class="feature-icon" aria-hidden="true">
        <img src="https://via.placeholder.com/48/FFF/000?text=📣" alt="">
      </div>
      <div class="feature-content">
        <h3 class="feature-title">Narrators</h3>
        <p class="feature-desc">
          Narrators simplify Shardeum’s story and spread awareness through clear messaging, storytelling, and community updates.
        </p>
      </div>
    </div>

    <div class="card feature-banner" role="group" aria-label="Creators feature">
      <div class="feature-icon" aria-hidden="true">
        <img src="https://via.placeholder.com/48/FFF/000?text=🎨" alt="">
      </div>
      <div class="feature-content">
        <h3 class="feature-title">Creators</h3>
        <p class="feature-desc">
          Creators use humor, visuals, and education to craft viral moments and drive cultural engagement.
        </p>
      </div>
    </div>

    <div class="card feature-banner" role="group" aria-label="Catalysts feature">
      <div class="feature-icon" aria-hidden="true">
        <img src="https://via.placeholder.com/48/FFF/000?text=⚡" alt="">
      </div>
      <div class="feature-content">
        <h3 class="feature-title">Catalysts</h3>
        <p class="feature-desc">
          Catalysts energize the community through leadership, moderation, gamified programs, and event hosting.
        </p>
      </div>
    </div>
  </div>
</section>


  <section class="contribute">
    <div class="text-center">
				<h2 class="h-open has-br words splitting main -head">See How Ambassadors Contribute</h2>
        <p>Shardeum Ambassadors are trusted community voices who represent us across the world. We’re looking for individuals passionate about any of the following.</p>
			  <a href="https://shardeum.org/occ/?_gl=1*yars3d*_gcl_au*MzUyNDI4MTM3LjE3NTczMDcyNDc.*_ga*MTI5ODQ2NDM4My4xNzU3MzA3MjQ4*_ga_2VJLR99VYW*czE3NTczMDcyNDgkbzEkZzEkdDE3NTczMDc5MTgkajE2JGwwJGgw" target="_blank" class="cta-btn split has-arr" data-text="Apply Now" data-wpel-link="external"><span class="cta-txt">Apply Now</span><span class="cta-arr"><span class="arr"><div class="arr-img"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div></span></span></a> 
      </div>
    <div class="cards">
      <div class="card main-drop">
        <h3 class="drop-text">Alpha Droppers</h3>
        <p>Regular charting activity, trader-led content gaining viral reach, and influencer engagement.</p>
      </div>
      <div class="card">
        <h3 class="drop-text">Storytellers</h3>
        <p>A consistent cadence of high-quality threads, multilingual representation, and ecosystem storytelling by the community</p>
      </div>
      <div class="card">
        <h3 class="drop-text">Culture Builders</h3>
        <p>From community-led leagues to creative content creators of memes, and videos with high reuse and share rate across platforms</p>
      </div>
      <div class="card">
        <h3 class="drop-text">Community Activators</h3>
        <p>Build international collaborations and partnerships.</p>
      </div>
    </div>
  </section>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

<section class="ambassador-benefits pad-wrap">
  <div class="max-wrap max-14">
    <div class="text-center">
      <h2>Why Become a Shardeum Ambassador?</h2>
    </div>

    <div class="owl-carousel ambassador-slider">
      <!-- Item 1 -->
      <div class="news-item module">
      
        <div class="news-text">
          <h3>Exclusive Access</h3>
          <p>Get Early Access and Invitations to Shardeum Beta Events, Updates, and Special Opportunities.</p>
        </div>

          <div class="news-img" style="background-image: url('https://via.placeholder.com/600x400?text=Exclusive+Access');">
          <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/locakmap.png" alt="">
        </div>
      </div>

      <!-- Item 2 -->
      <div class="news-item module">
       
        <div class="news-text">
          <h3>Career Growth & Mentorship</h3>
          <p>Receive Support and Mentorship From Experienced Community Leaders and Team Members.</p>
        </div>
         <div class="news-img" style="background-image: url('https://via.placeholder.com/600x400?text=Career+Growth');">
          <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/locakmap.png" alt="">
        </div>
      </div>

      <!-- Item 3 -->
      <div class="news-item module">
       
        <div class="news-text">
          <h3>Rewards & Grants</h3>
          <p>Earn $SHM Rewards, Special Perks, and Grants Based on Your Contributions.</p>
        </div>
         <div class="news-img" style="background-image: url('https://via.placeholder.com/600x400?text=Career+Growth');">
          <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/locakmap.png" alt="">
        </div>
      </div>

      <!-- Item 4 -->
      <div class="news-item module">
        
        <div class="news-text">
          <h3>Recognition & Badges</h3>
          <p>Unlock Ambassador and Community Badges. Be Recognized for Your Contributions and Mentorship.</p>
        </div>

         <div class="news-img" style="background-image: url('https://via.placeholder.com/600x400?text=Career+Growth');">
          <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/locakmap.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Include jQuery + Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
jQuery(document).ready(function($){
  $(".ambassador-slider").owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    dots: true,
    autoplay: true,
    autoplayTimeout: 4000,
    responsive: {
      0: {
        items: 1,
        stagePadding: 30  
      },
      768: {
        items: 2,
        stagePadding: 0
      },
      1024: {
        items: 3,
        stagePadding: 0
      },
      1400: {
        items: 4,
        stagePadding: 0
      }
    }
  });
});

</script>

</section><!-- Include Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

<section class="section ambassadors">
  <div class="max-wrap">
    <h2>Shardeum Ambassadors</h2>

    <!-- Carousel/Grid wrapper -->
    <div class="ambassador-grid">
      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/a7bc128c4b143f080e7fa5dce19e6f987007dc2b.jpg" alt="Jack Phillips">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/austria.png" alt=""></span>🇮🇳 India</span>
          <h3>Jack Phillips</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/4d3768e08f7873c232e4c818c3ff327ad847a3d8.jpg" alt="Emily Dawson">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/belgium.png" alt=""></span>🇧🇪 Belgium</span>
          <h3>Emily Dawson</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/a7bc128c4b143f080e7fa5dce19e6f987007dc2b.jpg" alt="Mia Chen">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/belgium.png" alt=""></span>🇮🇳 India</span>
          <h3>Mia Chen</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/4d3768e08f7873c232e4c818c3ff327ad847a3d8.jpg" alt="Liam Johnson">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/austria.png" alt=""></span>🇮🇳 India</span>
          <h3>Liam Johnson</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/a7bc128c4b143f080e7fa5dce19e6f987007dc2b.jpg" alt="Sophie Martinez">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/brazil.png" alt=""></span>🇦🇺 Australia</span>
          <h3>Sophie Martinez</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/4d3768e08f7873c232e4c818c3ff327ad847a3d8.jpg" alt="Noah Smith">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/brazil.png" alt=""></span>🇧🇷 Brazil</span>
          <h3>Noah Smith</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/a7bc128c4b143f080e7fa5dce19e6f987007dc2b.jpg" alt="Ava Brown">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/austria.png" alt=""></span>🇺🇸 USA</span>
          <h3>Ava Brown</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/4d3768e08f7873c232e4c818c3ff327ad847a3d8.jpg" alt="Ethan Wilson">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/austria.png" alt=""></span>🇮🇳 India</span>
          <h3>Ethan Wilson</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/a7bc128c4b143f080e7fa5dce19e6f987007dc2b.jpg" alt="Olivia Taylor">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/austria.png" alt=""></span>🇮🇳 India</span>
          <h3>Olivia Taylor</h3>
        </div>
      </div>

      <div class="ambassador-card">
        <img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/4d3768e08f7873c232e4c818c3ff327ad847a3d8.jpg" alt="Lucas Anderson">
        <div class="ambassador-info">
          <span class="flag"><span><img src="https://shardeum.nyc3.cdn.digitaloceanspaces.com/shardeum/2025/09/austria.png" alt=""></span>🇦🇺 Australia</span>
          <h3>Lucas Anderson</h3>
        </div>
      </div>
    </div>

    <a href="https://shardeum.org/occ/" target="_blank" class="cta-btn split has-arr" data-text="Apply Now">
      <span class="cta-txt">Apply Now</span>
      <span class="cta-arr"><span class="arr"><div class="arr-img"><img src="https://shardeum.24livehost.com/wp-content/themes/shardeum/img/global/chevron-blue.svg"></div></span></span>
    </a>
  </div>
</section>

<!-- jQuery + Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>




<script>
jQuery(document).ready(function($){
  function initAmbassadorCarousel() {
    if ($(window).width() < 768) {
      if (!$(".ambassador-grid").hasClass("owl-loaded")) {
        $(".ambassador-grid").addClass("owl-carousel").owlCarousel({
        loop: true,
    margin: 20,
    nav: true,
    dots: true,
    autoplay: true,
    autoplayTimeout: 4000,
    responsive: {
      0: {
        items: 1,
        stagePadding: 60 
      },
      768: {
        items: 2,
        stagePadding: 0
      },
      1024: {
        items: 3,
        stagePadding: 0
      },
      1400: {
        items: 4,
        stagePadding: 0
      }
    }
       });
      }
    } else {
      if ($(".ambassador-grid").hasClass("owl-loaded")) {
        $(".ambassador-grid").trigger("destroy.owl.carousel");
        $(".ambassador-grid").removeClass("owl-carousel owl-loaded");
        $(".ambassador-grid").find(".owl-stage-outer").children().unwrap();
      }
    }
  }

  initAmbassadorCarousel();
  $(window).on("resize", function(){ initAmbassadorCarousel(); });
});
</script>

<?php get_footer(); ?>