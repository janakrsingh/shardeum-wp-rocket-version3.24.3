<?php  /* Template Name: Ambassador Detail */  ?>

<?php get_header(); ?>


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
    <h2><?php the_field('ambassadors_heading'); ?></h2>

    <div class="ambassador-grid">
      <?php if( have_rows('ambassadors_list') ): ?>
        <?php while( have_rows('ambassadors_list') ): the_row(); 
          $name    = get_sub_field('name');
          $country = get_sub_field('country');
          $flag    = get_sub_field('flag');
          $photo   = get_sub_field('photo');
        ?>
          <div class="ambassador-card">
            <?php if($photo): ?>
              <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($name); ?>">
            <?php endif; ?>

            <div class="ambassador-info">
              <?php if($country): ?>
                <span class="flag">
                  <?php if($flag): ?>
                    <span><img src="<?php echo esc_url($flag['url']); ?>" alt="<?php echo esc_attr($country); ?>"></span>
                  <?php endif; ?>
                  <?php echo esc_html($country); ?>
                </span>
              <?php endif; ?>

              <h3><?php echo esc_html($name); ?></h3>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>

    <?php $ambassadors_button = get_field('ambassadors_button'); ?>
    <a href="<?php echo esc_url($ambassadors_button['url']); ?>" target="_blank" class="cta-btn split has-arr" data-text="Apply Now">
      <span class="cta-txt"><?php echo esc_html($ambassadors_button['title']); ?></span>
      <span class="cta-arr">
        <span class="arr">
          <div class="arr-img"><img src="<?php echo get_template_directory_uri(); ?>/img/global/chevron-blue.svg"></div>
        </span>
      </span>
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