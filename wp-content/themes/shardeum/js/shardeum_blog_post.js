jQuery(document).ready(function ($) {
    jQuery(window).on('load', function () {
        jQuery(window).resize();
        loaded = true;
    
        gsap.to('#loader', {
            delay: 0.05, duration: .4, yPercent: 100, ease: 'expo.out',
            onComplete: function () {
                jQuery('#loader').hide();
            },
        });

    });
});