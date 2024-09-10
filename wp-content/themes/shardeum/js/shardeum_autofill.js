'use strict';
jQuery(document).ready(function ($) {

	let shahdev_page = '';
	$(document).on('mouseover', function(e) {
		if (!$(e.target).closest('.filter-set.rt.search').length || $('#search_auto_fill ul').children().length === 0 || $('#search-form input').val().length <= 1) {
			$('#search_auto_fill').hide();
		} else {
			// $('#search_auto_fill').show();
		}
	});
	$('#search_auto_fill').hide();
	$('#search-form input').keyup(function () {
		var searchText = $(this).val().trim();
		
		// $('#search_auto_fill').show();
		var flag = false; 
		var shahdev_category  = '';
		var author_id = '';
		if (searchText.length <= 1) {
			$('#search_auto_fill').hide();
			$('.shardeum_search_loader').hide();
			return;
		}
		$('.shardeum_search_loader').show();
		if ($('body').attr('id') === 'page-blog') {
			shahdev_page = 'blog_page';
		}
		if ($('body').attr('id') === 'page-developers-ecosystem') {
			shahdev_page = 'page-ecosystem';
		}
		if ($('body').find('.sdm-category-title').length) {
			flag = true;
			shahdev_page = 'page-category';
			shahdev_category = $('body').find('.sdm-category-title').data('slug');
		}
		if ($('body').find('.author-page').length) {
			flag = true;
			shahdev_page = 'author-page';
			author_id = $('#shardeum-author-id').val();
		}
		
		
		// sdm-category-title
		var data = {
			action: 'shahdev_auto_fill_ajax_call',
			searchtext: searchText,
			shahdev_page : shahdev_page,
			shahdev_category : shahdev_category, 
			author_id : author_id
		};
		$.post(wp_Ajax.ajaxurl, data, function (response) {
			$('#search_auto_fill').show();
			$('.shardeum_search_loader').hide();
			if (response.result) {
				let htmlContent = '';
				var htmlAnchor = '';
				if ($('body').attr('id') === 'page-blog' || flag) {
					for (var i = 0; i < response.data.length; i++) {
						htmlAnchor = response.data[i];

						htmlAnchor = '<a href="'+response.data[i].id+'" class="sh_post-listing-search">' + response.data[i].name + '</a>';
						htmlContent += '<li>' + htmlAnchor + '</li>';
					}
				}
				else
				{
					for (var i = 0; i < response.data.length; i++) {
						htmlAnchor = '<a href="javascript:void(0)" class="project-btn" data-id="' + response.data[i].id + '">' + response.data[i].name + '</a>';
						htmlContent += '<li>' + htmlAnchor + '</li>';
					}
				}
				$('#search_auto_fill ul').html(htmlContent);
			}
			else {
				$('#search_auto_fill ul').html('<li> There are no matches for your search. </li>');
			}
		});
	});
});


jQuery(document).ready(function ($) {
	
	$(document).on('click', '.shahdev_listing_wrapper' , function () {

		let searchCategory = $(this).attr('data-id');
		let  data = {
			action: 'shahdev_event_ajax_call',
			searchcategory: searchCategory
		};
		$.post(wp_Ajax.ajaxurl, data, function (response) {
			if (response) {
				if(response.response){
					$('.mod-grid.has-br').html(response.data);
					$('.mod-grid.has-br').after(response.pagination);
				}
				else
				{
					$('.mod-grid.has-br').html('There are no matches for your search.');
				}
			}	
			else {
			}
		});

	});
});



jQuery(document).ready(function($) {
    // Initially hide all elements with the class 'accordion-post-hide'
    $('.accordion-post-hide').hide();

    $('.category-toggle').click(function(e) {
        e.preventDefault();	
        var $this = $(this);
        var $accordionPost = $this.closest('.sub-category-single-wrapper').find('.accordion-post-hide');

        if ($accordionPost.hasClass('show')) {
            $accordionPost.removeClass('show').slideUp();
            $this.removeClass('active');
        } else {
            $('.accordion-post-hide.show').removeClass('show').slideUp(); // Hide all others
            $accordionPost.addClass('show').slideDown();
            $this.addClass('active');
        }
    });
});

 

jQuery(document).ready(function($) {
    $('.post-accordion  li:not([class])').each(function() {
            $(this).remove();
    });
});

jQuery(document).ready(function($) {
	$('#faq-search-form input').keyup(function () {
		
		var searchText = $(this).val().trim();
		$("#search_auto_fill").hide();
		if( searchText.length < 3 ){
			return false;
		}
		$('.shardeum_search_loader').show();
		if( searchText.length >= 3 ){
			
			var searchPageId  = $("#faq_page_id").val();
			var data = {
				action: 'shardeum_faqs_question',
				searchtext: searchText,
				searchPageId: searchPageId,
			};
			$.post(wp_Ajax.ajaxurl, data, function (response) {
				$("#search_auto_fill").show();
				$('.shardeum_search_loader').hide();
				if (response.result) {
					let htmlContent = '';
					var htmlAnchor = '';
						for (var i = 0; i < response.data.length; i++) {
							htmlAnchor = response.data[i];
							htmlAnchor = '<a href="'+response.data[i].id+'" class="sh_post-listing-search ez-toc-link">' + response.data[i].name + '</a>';
							htmlContent += '<li>' + htmlAnchor + '</li>';
						}
					
					$('#search_auto_fill ul').html(htmlContent);
				}
				else {
					$('#search_auto_fill ul').html('<li class="red"> There are no matches for your search. </li>');
				}
			});
	  }else{
		$("#search_auto_fill").hide();
		$('#fsearch_auto_fill ul').html('');
	  }
	});
});


jQuery(document).ready(function($) {
    // Initially hide all elements with the class 'accordion-post-hide'
    $('.bcbf-hidden').hide();

    $('.toggle-sub-headings').click(function(e) {
        e.preventDefault();	
        var $this = $(this);
        var $accordionPost = $this.closest('.bcbf-sub-headings-container').find('.bcbf-hidden');

        if ($accordionPost.hasClass('show')) {
            $accordionPost.removeClass('show').slideUp();
            $this.removeClass('active');
        } else {
            $('.bcbf-hidden.show').removeClass('show').slideUp(); // Hide all others
            $accordionPost.addClass('show').slideDown();
            $this.addClass('active');
        }
    });

	$('.li-table-contents').click(function() {
		var target = $(this).data('href');	
		// $('.li-table-contents-container').hide();
		
		$('.li-table-contents').removeClass('selected');
		$(this).addClass('selected');
		// alert('target' + target)
		if (target) { 
			$('html, body').scrollTop($(target).offset().top);
        }
	});
	
	$(".dropdown-open").click(function(){
	  $(".bcbf-table-contents ul").slideToggle();
	  $(this).toggleClass("main");
	});

});


jQuery( document ).ready( function( $ ) {
    console.log( "document ready!" );
	function handleContainerVisibility() {
	if ($(window).width() <= 992) {

		$('.li-table-contents').click(function() {
			$('.li-table-contents-container').hide();
		});

			var $sticky = $( '.bcbf-table-contents.bcbf-sidebar' );
			var $stickyrStopper = $( '#globalFooter' );
			if ( !!$sticky.offset() ) { // make sure ".sticky" element exists
				
				var generalSidebarHeight = $sticky.innerHeight();
				var stickyTop = $sticky.offset().top;
				var stickOffset = 0;
				var stickyStopperPosition = $stickyrStopper.offset().top;
				var stopPoint = stickyStopperPosition - generalSidebarHeight - stickOffset;
				var diff = stopPoint + stickOffset;

				$( window ).scroll( function() { // scroll event
					var windowTop = $( window ).scrollTop(); // returns number

					if ( stopPoint < windowTop ) {
						$sticky.css( { position: 'absolute', top: diff } );
					} else if ( stickyTop < windowTop + stickOffset ) {
						$sticky.css( { position: 'fixed', top: stickOffset } );
					} else {
						$sticky.css( { position: 'absolute', top: 'initial' } );
					}
				} );

			}
		}
		else
		{
			// $('.li-table-contents-container').show();
			// var $sticky = $( '.bcbf-table-contents.bcbf-sidebar' );
			// var $stickyrStopper = $( '#globalFooter' );
			// if ( !!$sticky.offset() ) { // make sure ".sticky" element exists
				
			// 	var generalSidebarHeight = $sticky.innerHeight();
			// 	var stickyTop = $sticky.offset().top;
			// 	var stickOffset = 0;
			// 	var stickyStopperPosition = $stickyrStopper.offset().top;
			// 	var stopPoint = stickyStopperPosition - generalSidebarHeight - stickOffset;
			// 	var diff = stopPoint + stickOffset;

			// 	$( window ).scroll( function() { // scroll event
			// 		var windowTop = $( window ).scrollTop(); // returns number

			// 		if ( stopPoint < windowTop ) {
			// 			$sticky.css( { position: 'unset', top: diff } );
			// 		} else if ( stickyTop < windowTop + stickOffset ) {
			// 			$sticky.css( { position: 'unset', top: stickOffset } );
			// 		} else {
			// 			$sticky.css( { position: 'unset', top: 'initial' } );
			// 		}
			// 	} );
			// }

		}
	}

	handleContainerVisibility();

    // Adjust container visibility and sticky behavior on window resize
    $(window).resize(function() {
		console.log('window resizxed');
        handleContainerVisibility();
	});
	
	$('.shardeum-faqs-tabb .wp-block-group__inner-container h2.wp-block-heading').each(function() {
		if ($(this).text().toLowerCase().includes('faq')) {	
			$(this).nextAll('h3').next('p').hide();
			$(this).nextAll('h3').on('click', function() {
				$(this).toggleClass('shardeum-faqs-active');
				$(this).nextUntil('h3').filter('p').toggle();
				$(this).next(selector)
			});
		}
	});

} );

/*
jQuery(document).ready(function($){

	let storedName = sessionStorage.getItem('proName');

	if(storedName){
		ecosytemTrigger();
	}else{
		ecosystemModelOpen();
	}


	function ecosystemModelOpen(){
		var currentURL = window.location.pathname;
	
		// Check if the URL contains '/ecosystem/' followed by a string
		var regex = /\/ecosystem\/([a-zA-Z0-9-]+)/; // Matches '/ecosystem/some-string'
		var match = currentURL.match(regex);
	
		if (match && match[1]) {
			var extractedValue = match[1];  // Extract the string after '/ecosystem/'
			var cleanProjName = $.trim(extractedValue).replace(/-/g,' ').toLowerCase();
			console.log("Extracted Value..:", cleanProjName);  // Check the extracted value
			
			sessionStorage.setItem('proName', cleanProjName);
			window.location.href = '/ecosystem/';
		} else {
			console.log("No project name found in the URL.");
		}
	}


	function ecosytemTrigger(){
		// Get the current URL path
		var currentURL = window.location.pathname;

		// Check if the current URL contains '/ecosystem'
		if (currentURL.includes('/ecosystem')) {
			// Check if there is stored content in sessionStorage
			let storedContent = sessionStorage.getItem('proName');

			if(storedContent){
				console.log('value get',storedContent);
				// sdm-category-title
				var data = {
					action: 'shahdev_auto_fill_ajax_call',
					searchtext: storedContent,
					shahdev_page :'page-ecosystem',
					shahdev_category : '', 
					author_id : ''
				};
				$.post(wp_Ajax.ajaxurl, data, function (response) {
					$('#search_auto_fill').show();
					$('.shardeum_search_loader').hide();
					if (response.result) {
						let htmlContent = '';
						var htmlAnchor = '';
						
							for (var i = 0; i < response.data.length; i++) {
								htmlAnchor = '<a href="javascript:void(0)" class="project-btn" data-id="' + response.data[i].id + '">' + response.data[i].name + '</a>';
								htmlContent += '<li>' + htmlAnchor + '</li>';
							}
							$('#search_auto_fill ul').html(htmlContent);
							 // Clear the stored content from sessionStorage
							 sessionStorage.removeItem('proName');
							$('#search_auto_fill .project-btn').first().trigger('click');
							console.log('trigger  done');
						}
					else {
						$('#search_auto_fill ul').html('<li> There are no matches for your search. </li>');
					}
				});

			}
	
			// if (storedContent) {
			// 	// Populate the #search_auto_fill ul with the stored content
			// 	$('#search_auto_fill ul').html(storedContent);
	
			// 	// Clear the stored content from sessionStorage
			// 	sessionStorage.removeItem('htmlContent');
				
			// 	// Check if there's a project to auto-trigger
			// 	let triggerProject = sessionStorage.getItem('triggerProject');
	
			// 	if (triggerProject) {
			// 		// Automatically trigger the project-btn click event for the stored project
			// 		$('.project-btn[data-id="' + triggerProject + '"]').trigger('click');
					
			// 		// Remove the triggerProject from sessionStorage after triggering
			// 		sessionStorage.removeItem('triggerProject');
			// 	}
			// }
		}
	}
});

*/

jQuery(document).ready(function($){

    let storedName = sessionStorage.getItem('proName');

    if(storedName){
        ecosytemTrigger(storedName);
    } else {
        ecosystemModelOpen();
    }

    function ecosystemModelOpen(){
        var currentURL = window.location.pathname;
        var regex = /\/ecosystem\/([a-zA-Z0-9-]+)/; 
        var match = currentURL.match(regex);

        if (match && match[1]) {
            var extractedValue = match[1];  
            var cleanProjName = $.trim(extractedValue).replace(/-/g, ' ').toLowerCase();
              
            sessionStorage.setItem('proName', cleanProjName);
            window.location.href = '/ecosystem/';
        } else {
            console.log("No project name found in the URL.");
        }
    }

    function ecosytemTrigger(storedContent){
        if (window.location.pathname.includes('/ecosystem')) {
            
            var data = {
                action: 'shahdev_auto_fill_ajax_call',
                searchtext: storedContent,
                shahdev_page :'page-ecosystem',
                shahdev_category : '', 
                author_id : ''
            };
			$('#loading_eco').show();
            $.post(wp_Ajax.ajaxurl, data).done(function (response) {
                $('#search_auto_fill').show();
                $('.shardeum_search_loader').hide();

                if (response.result) {
                    let htmlContent = '';
                    var htmlAnchor = '';

                    for (var i = 0; i < response.data.length; i++) {
                        htmlAnchor = '<a href="javascript:void(0)" class="project-btn" data-id="' + response.data[i].id + '">' + response.data[i].name + '</a>';
                        htmlContent += '<li>' + htmlAnchor + '</li>';
                    }
                    $('#search_auto_fill ul').html(htmlContent);

                    // Clear the stored content from sessionStorage
                    sessionStorage.removeItem('proName');

                    // Automatically trigger the first project-btn click event
					setTimeout(function() {
						$('#search_auto_fill .project-btn').first().trigger('click');
						$('#loading_eco').hide();
					}, 2000);
                    //$('#search_auto_fill .project-btn').first().trigger('click');
                } else {
                    $('#search_auto_fill ul').html('<li> There are no matches for your search. </li>');
                }
            }).fail(function() {
                console.error('Failed to fetch data.');
            });
        }
    }
});




