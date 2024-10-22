// Faq's accordian js
jQuery(document).ready(function($) {

    function openAccordionByHash(hash) {
        if (hash) {
            $('.accordion-content').slideUp();
            $('.accordion-header').removeClass('active');
            var $targetContent = $(hash);
            if ($targetContent.length) {
                var $targetHeader = $targetContent.prev('.accordion-header');
                $targetHeader.addClass('active');
                $targetContent.slideDown();
            }
        }
    }
    // Check if there is a hash in the URL on page load
    var hash = window.location.hash;
    openAccordionByHash(hash);
    // Optional: Handle hash changes dynamically when navigating with anchor links
    $(window).on('hashchange', function() {
        openAccordionByHash(window.location.hash);
    });
});
