/* SETUP */
$ = 'Jquery';

jQuery(document).ready(function ($) {

let mobile = false;
let mobileBreak = 768;
let hoverBreak = 1024;

updatePaginationLinks();

// - COMPONENT: ROADMAP

let rmSp = 1.25;
let rmEaseIn = 'power3.inOut';
let rmEaseOut = 'elastic.out(1,2)';
let rmShapeStops = [0, -700, -1400, -2000];
let rmShapeNum = 0;
let rmType = 'dsk';


if (jQuery(window).width() <= mobileBreak) {
    mobile = true;
}

let isHome = false;
let isPost = false;
if (jQuery('body').attr('id') == 'page-home') { isHome = true; }
if (jQuery('body').attr('id') == 'page-article') { isPost = true; }



// disable interval while tab is open
let pageInactive = false;
jQuery(window).focus(function () {
    pageInactive = false;
});

jQuery(window).blur(function () {
    pageInactive = true;
});

// Greensock config
gsap.config({
    nullTargetWarn: false,
});

// eases
let baseInOut = 'power3.inOut';
let baseOut = 'power3.out';
let fastOut = 'expo.out';
let bounceOut = 'elastic.out(2,2)';
let bounceOutLt = 'elastic.out(1.4,2)';
let bounceInOutLt = 'elastic.inOut(1.4,2)';
let bounceInOut = 'elastic.inOut(2,2)';

// - GLOBAL: RESIZE

let winW = jQuery(window).width();
let winH = window.innerHeight;
jQuery(window).resize(function () {

    winW = jQuery(window).width();
    winH = window.innerHeight;

    if (winW <= mobileBreak && !mobile) {
        mobile = true;
        
        if (stickyOpen) {
            jQuery('#globalHeader').removeClass('sticky');
            stickyOpen = false;
        }
    }
    if (winW > mobileBreak && mobile) {
        mobile = false;
        
        // if already scrolled, set sticky
        if (sT > 0 && !stickyOpen) {
            setSticky();
        }
    }

    // layout updates
    updateLayout();

    if (winW > 1024) {
        ScrollTrigger.refresh();
    }
});


jQuery(window).resize(function () {
    winW = jQuery(window).width();
    winH = window.innerHeight;

    if (winW <= mobileBreak && !mobile) {
        mobile = true;
        
        if (stickyOpen) {
            jQuery('#globalHeader').removeClass('sticky');
            stickyOpen = false;
        }
    }
    if (winW > mobileBreak && mobile) {
        mobile = false;
        
        // if already scrolled, set sticky
        if (sT > 0 && !stickyOpen) {
            setSticky();
        }
    }

    // layout updates
    updateLayout();

    if (winW > 1024) {
        ScrollTrigger.refresh();
    }
});

// - GLOBAL: HELPERS

function updateLayout() {
    // update side menu
    if (menuOpen) {
        updateSideMenu();
    }
    // global scale updates
    if (jQuery('.has-scale').length > 0) {
        updateScales();
    }

    // update sizers
    if (jQuery('.has-sizer').length > 0) {
        updateSizers();
    }

    // update module sliders
    if (jQuery('.modules').length > 0) {
        jQuery('.modules:not(.app').each(function () {
            updateModSliders(jQuery(this));
        })
    }

    // update roadmaps
    if (jQuery('.has-roadmap').length > 0) {
        updateRoadmap(jQuery('.has-roadmap'));
    }

    // update article share pin
    if (jQuery('#sharing-module').length > 0) {
        //updateSharePin();
    }

    // update module swipers
    if (jQuery('.has-swipe').length > 0) {
        jQuery('.has-swipe').each(function () {
            updateSwipe(jQuery(this));
        })
    }
}

function updateScales() {
    jQuery('.has-scale').each(function () {
        if (
            winW < Number(jQuery(this).attr('data-limit')) &&
            winW > Number(jQuery(this).attr('data-min'))
        ) {
            fullW = Number(jQuery(this).attr('data-width'));
            trgW = jQuery(this).find('.sizer').width();
            scDif = Number(trgW / fullW);
            if (scDif > 1) {
                scDif = 1;
            }
            if (scDif > 0) {
                gsap.set(jQuery(this).find('.scale-container'), {
                    scaleX: scDif,
                    scaleY: scDif,
                });
            }
        } else {
            jQuery(this).find('.scale-container').attr({ style: '' });
        }
    });
}

function sizeRetina() {
    jQuery('.retina, .svg-sized').each(function () {
        tmpW = Math.round(jQuery(this).find('img').get(0).naturalWidth);
        if (tmpW > 0) {
            if (jQuery(this).hasClass('retina')) {
                let div = 2;
                if (jQuery(this).hasClass('half')) { div = 4; }
                jQuery(this).find('img').css({ width: '100%', height: 'auto', 'max-width': (tmpW / div) + 'px' });
            } else {
                jQuery(this).find('img').css({ width: '100%', height: 'auto', 'max-width': tmpW + 'px' });
            }
            jQuery(this).removeClass('retina svg-sized');
        }
    });
}

// give ID to section if none
c = 0;
jQuery('.has-anim').each(function () {
    if (jQuery(this).attr('id') == undefined) {
        jQuery(this).attr('id', 'anim' + c);
        c++;
    }
});

// global custom sizers (to maintain height across rows)
function updateSizers() {
    jQuery('.has-sizer').each(function () {
        sizeMin = Number(jQuery(this).attr('data-min'));

        if (winW > sizeMin) {
            jQuery(this).find('.size-box').css({ 'min-height': '' });

            pH = 0;
            jQuery(this)
                .find('.size-box')
                .each(function () {
                    if (jQuery(this).outerHeight() > pH) {
                        pH = jQuery(this).outerHeight();
                    }
                });
            jQuery(this)
                .find('.size-box')
                .css({ 'min-height': pH + 'px' });
        } else {
            jQuery(this).find('.size-box').css({ 'min-height': '' });
        }
    });
}

function freezePage() {
    jQuery('body').css({ width: '100%', height: '100%', overflow: 'hidden' });
}
function unfreezePage() {
    jQuery('body').css({ width: '', height: '', overflow: '' });
}

function animScroll(sec, speed, offset) {
    activeOffset = jQuery(sec).offset().top + offset;
    gsap.to(window, {
        duration: speed,
        scrollTo: { y: activeOffset },
        ease: 'expo.inOut',
    });
}
function initScrollTo() {
    jQuery('.scroll-to').click(function () {
        let sec = '#' + jQuery(this).data('sec');
        let offset = jQuery(this).data('os');
        if (offset == undefined) { offset = 0; }
        activeOffset = jQuery(sec).offset().top + offset;
        gsap.to(window, { duration: 1, scrollTo: { y: activeOffset }, ease: baseInOut });
        return false;
    })
}

function followMouse(trg) {
    jQuery(trg).bind('mousemove', function (e) {
        const el = jQuery(this).find('.hover-follow');
        const hoverW = el.outerWidth();
        const hoverH = el.outerHeight();

        let osX = e.offsetX - (hoverW / 2)
        let osY = e.offsetY - (hoverH / 2)

        gsap.to(el, { delay: 0, duration: .25, ease: baseOut, x: osX, y: osY });
    })
}

// force external links if http
function initExtLinks() {
    jQuery('a').each(function () {
        let url = jQuery(this).attr('href').substr(0, 4);
        if (url == 'http') {
            jQuery(this).attr('target', '_blank');
        }
    })
}

// calculate sticky side nav position
function getSidenavTop() {
    if (winW > 1800) {
        if (jQuery('#top-menu').length > 0) {
            return 100;
        } else {
            return 0;
        }
    }
    else if (winW <= 1800 && winW > 1400) { return 100; }
    else { return 60; }
}
function getTopnavTop() {
    if (winW > 1400) { return 52; }
    else if (winW > 1200 && winW <= 1400) { return 18; }
    else if (winW > 1024 && winW <= 1200) { return 24; }
    else { return 16; }
}

// get random color
const bgcolors = ['#A4FF00', '#FF0098', '#1EFFFA', '#FF4C0F'];
const bgblue = '#3042FB';
let lastRand = -1;
let rand = '';

function chooseRandNew() {
    rand = Math.floor(Math.random() * bgcolors.length);
    if (rand != lastRand) {
        lastRand = rand;
    } else {
        chooseRandNew();
    }
}

// - GLOBAL: COMPONENTS

function initComponents() {

    // cta button
    jQuery('.cta-btn.split').each(function () {
        let ctaData = '<span class="cta-txt">';

        // add icon if any
        if (jQuery(this).data('icon')) {
            ctaData += '<img src="' + path + 'img/' + jQuery(this).data('icon') + '" class="cta-icon">';
        }

        // swap out arrow for other icon if any

        let arrow = '<img src="' + path + 'img/global/chevron-blue.svg">';
        if (jQuery(this).data('arrow')) {
            arrow = '<div class="icon icon-' + jQuery(this).data('arrow') + '"></div>';
        }
        ctaData += jQuery(this).data('text');
        ctaData += '</span>';
        
        console.log(arrow);
        ctaData += '<span class="cta-arr"><span class="arr"><div class="arr-img">' + arrow + '</div></span></span>';
        jQuery(this).html(ctaData);
    })

    // read more hover

    jQuery('.hover-follow').each(function () {
        let cmpData = '<span class="ph">Read More</span><div class="hover-box cta-btn"><div class="hover-ticker">Read More</div><div class="hover-ticker">Read More</div></div>';
        jQuery(this).html(cmpData);
    })

}

// project thumb component

function createProjectThumb(id, pname, logo, excerpt, tags) {
    let pdata = '';

    pdata += '<div class="module project-mod has-arr-xmov" data-tags="' + tags + '">';
    pdata += '<div class="inner">';
    pdata += '<div class="txt">';
    pdata += '<div class="mod-logo"><img src="' + logo + '" alt="' + pname + '"></div>';
    pdata += '<p><strong>' + pname + '</strong></p>';
    pdata += '<p>' + excerpt + '</p>';
    pdata += '</div>';
    pdata += '<a href="#" class="overlay-btn full" data-id="' + id + '"></a>';
    pdata += '<div class="tags">';
    let ptags = tags.split(',');
    jQuery(ptags).each(function (i, val) {
        if (val != '') {
            pdata += '<a href="#" class="tag">' + val + '</a>';
        }
    })
    pdata += '</div>';
    pdata += '</div>';
    pdata += '<div class="arrow"><img src="' + path + 'img/global/arrow.svg" alt="arrow"></div>';
    pdata += '</div>';
    
    return pdata;
}

// event item component

function createEventItem(title, type, date, city, country, link) {
    let edata = '';

    edata += '<div class="module event-mod bdr" data-type="' + type + '">';
    edata += '<div class="botlines"><img src="' + path + 'img/community/botlines@2x.png"></div>';
    edata += '<div class="mod-flag"><img src="' + path + 'img/community/flags/' + country + '.svg" alt="' + country + '"></div>';
    edata += '<div class="tag">' + type + '</div>';
    edata += '<p>' + date + '</p>';
    edata += '<h3>' + title + '</h3>';

    edata += '<div class="loc">';
    edata += '<div class="col left">';
    edata += '<p class="xsm">Location</p>';
    edata += '<p>' + city + '</p>';
    edata += '</div>';
    edata += '<div class="col right">';
    edata += '<p class="xsm">Country</p>';
    edata += '<p>' + country + '</p>';
    edata += '</div>';
    edata += '</div>';

    edata += '<a href="' + link + '" target="_blank" class="full"></a>';
    edata += '</div>';

    return edata;
}

// - GLOBAL: LOADER
let loaded = false;
freezePage();



function initPage() {

    // add binders after load
    addBinders();

    // lazy load all images
    lazyLoad();

    // tickers
    if (jQuery('.has-ticker, .has-ticker-sm').length > 0) {
        initTickers();
    }

    // mark active page
    markActive();

    // grab custom data
    if (jQuery('.projects-grid').length > 0) {
        getEcoData();
    }

    // grab custom data
    if (jQuery('.events-grid').length > 0) {
        getEventsData();
    }
}

function addBinders() {
    initSideMenu();
    initDropMenu();
    initFilters();
    initHovers();
    initComponents(); 
    // initExtLinks();
    initScrollTo();
}

function markActive() {
    // desktop nav
    let parent = jQuery('body').data('parent');
    jQuery('#globalHeader').find('.parent').each(function (i) {
        if (jQuery(this).data('parent') == parent) {
            jQuery(this).addClass('active');
            let el = jQuery(this);
            setTimeout(function () { dropMenuDot(el); }, 500);
        }
    })
    // mobile menu
    let page = jQuery('body').data('page');
    if (jQuery('body').hasClass('article')) { page = 'blog'; }
    let el = jQuery('#globalMenu').find('li.has-sub[data-parent="' + parent + '"]');
    let subnav = el.children('.subnav');
    subnav.height('auto');
    el.addClass('sub-open');
    subnav.find('li[data-id="' + page + '"]').addClass('selected');
    menuExp = true;
}

// lazy load images
function lazyLoad() {
    let preloadedImages = [];
    jQuery('.lazy-load').each(function (i) {
        let img = new Image();
        let dataSrc = $(this).attr('data-src');

        if( img && dataSrc !== undefined  ) {
            img.src = jQuery(this).attr('data-src');
            img.tname = jQuery(this).attr('data-src');
            img.obj = jQuery(this);
            preloadedImages.push(img);
            img.onload = function () {
                currentElem = img.obj;
                tmpsrc = jQuery(currentElem).attr('data-src');
                if (jQuery(currentElem).hasClass('bg')) {
                    jQuery(currentElem).css('background-image', 'url(' + tmpsrc + ')');
                } else {
                    jQuery(currentElem).attr('src', tmpsrc).attr('data-src', '');
                }
                jQuery(currentElem).removeClass('lazy-load');
                jQuery(window).resize();
                ScrollTrigger.refresh();
            }
        }
    })
}

// - GLOBAL: DROP MENU

const menuEaseIn = 'back.out(2)';
const menuEaseOut = 'back.inOut(2)';

// mouse events

function initDropMenu() {

    jQuery('#globalHeader').find('li.has-sub:not(.sub)').each(function () {
        jQuery(this).mouseenter(function () {
            if (winW > 1024) {
                openSubmenu(jQuery(this));
            }
        })
            .mouseleave(function () {
                if (winW > 1024) {
                    closeSubmenu(jQuery(this));
                }
            });
    });

    jQuery('#globalHeader').find('li.has-sub.sub').each(function () {
        jQuery(this).mouseenter(function () {
            openSubsubmenu(jQuery(this));
        })
            .mouseleave(function () {
                closeSubsubmenu(jQuery(this));
            });
    });

    // subnav/filter hovers
    jQuery('.subnav, .subnav-inner, .subsubnav, .filter-options').children('ul').children('li').mouseenter(function () {
        if (winW > hoverBreak) {
            gsap.killTweensOf(jQuery(this).find('.txt, .arr'));
            gsap.fromTo(jQuery(this).children('a').find('.txt'), { x: 0 }, { duration: .5, x: 20, color: '#3042FB', ease: fastOut })
            gsap.fromTo(jQuery(this).children('a').find('.arr'), { opacity: 0, x: -20 }, { duration: .5, opacity: 1, x: 0, ease: fastOut })
        }
    })
    jQuery('.subnav, .filter-options').find('li').mouseleave(function () {
        gsap.killTweensOf(jQuery(this).find('.txt, .arr'));
        gsap.to(jQuery(this).find('.txt'), { duration: .6, x: 0, color: '#000', ease: baseInOut })
        gsap.to(jQuery(this).find('.arr'), { duration: .5, opacity: 0, x: -20, ease: baseInOut })
    })

}

// open/close animation
function openSubmenu(trg) {

    if (jQuery(trg).find('.subnav').hasClass('closing')) {
        jQuery(trg).removeClass('open');
        jQuery(trg).find('.subnav').hide();
        jQuery(trg).find('.subnav').removeClass('closing');
    }
    jQuery(trg).addClass('open on');
    jQuery(trg).find('.subnav').show();
    gsap.killTweensOf(jQuery(trg).find('.subnav'));
    gsap.fromTo(jQuery(trg).find('.subnav'), { y: -15, opacity: 0 }, { duration: 1, delay: .25, opacity: 1, y: 0, ease: bounceOut });
    if (!jQuery(trg).hasClass('active')) {
        dropMenuDot(trg);
    }
}
function closeSubmenu(trg) {
    trg.find('.subnav').addClass('closing');
    jQuery(trg).removeClass('on');
    gsap.killTweensOf(trg.find('.subnav'));
    gsap.to(trg.find('.subnav'), {
        duration: .5, opacity: 0, y: -10, ease: menuEaseOut, onCompleteParams: [trg.find('.subnav')],
        onComplete: function (t) {
            t.parents('.has-sub').removeClass('open');
            t.hide();
            t.removeClass('closing');
        },
    });
    if (!jQuery(trg).hasClass('active')) {
        removeMenuDot(trg);
    }
}

function openSubsubmenu(trg) {
    jQuery(trg).find('.subsubnav').show();
    gsap.killTweensOf(jQuery(trg).find('.subsubnav'));
    gsap.fromTo(jQuery(trg).find('.subsubnav'), { y: -15, opacity: 0 }, { duration: 1, delay: .25, opacity: 1, y: 0, ease: bounceOut });
}
function closeSubsubmenu(trg) {
    gsap.killTweensOf(trg.find('.subsubnav'));
    gsap.to(trg.find('.subsubnav'), {
        duration: .5, opacity: 0, y: -10, ease: menuEaseOut, onCompleteParams: [trg.find('.subsubnav')],
        onComplete: function (t) {
            t.hide();
        },
    });
}

// drop dot for active menu
function dropMenuDot(el) {
    gsap.fromTo(jQuery(el).find('.active-dot'), { y: -40, opacity: 1 }, { duration: 1, opacity: 1, y: 0, ease: bounceOut })

    gsap.to(jQuery(el).find('a.top'), { delay: .1, duration: .5, y: 15, ease: 'power3.out' })
    gsap.to(jQuery(el).find('a.top'), { delay: .18, duration: .5, y: 0, ease: baseOut })
}
function removeMenuDot(el) {
    gsap.killTweensOf(jQuery(el).find('.active-dot'));
    gsap.to(jQuery(el).find('.active-dot'), { duration: .25, opacity: 0, ease: baseOut })
}

// - GLOBAL: SIDE MENU

const menuBreak = 1024;
const menuStartDskW = 68;
const menuStartDskH = 70;
const menuStartMobW = 50;
const menuStartMobH = 52;
const dskMar = 100;
const mobMar = 44;

let menuOpen = false;
let menuExp = false;
let menuEndDskW = 308;
let menuEndMobW = 238;
let menuEndDskH = 0;
let menuH = 0;
let mDif = dskMar;
if (winW < 1400) { mDif = mobMar; }
let menuMax = winH - mDif;

function openSideMenu() {
    // set for menu view
    menuOpen = true;
    jQuery('#globalMenu').addClass('open');
    jQuery('.side-menu').find('.menu-inner').show();
    gsap.set(jQuery('.side-menu').find('.anim'), { x: 20, opacity: 0 })

    // get size / check if menu will fit 
    checkMenuMax();

    // prep menu
    let stW = menuStartDskW;
    let stH = menuStartDskH;
    let endW = menuEndDskW;
    let endH = menuEndDskH;

    // mobile
    if (winW <= menuBreak) {
        stW = menuStartMobW;
        stH = menuStartMobH;
        endW = menuEndMobW;
    }

    // over max
    if (jQuery('.side-menu').hasClass('max')) {
        endH = menuMax + 4;
    }

    gsap.set('.side-menu', { width: stW + 'px', height: stH + 'px' })
    gsap.set(jQuery('.side-menu').find('.menu-inner'), { opacity: 1, y: 0 });

    // animate open
    gsap.to('.side-menu', {
        duration: 0.75, width: endW + 'px', height: endH + 'px', ease: 'elastic.out(1.2,2)', onComplete: function () {

            // set height to auto once open if fits
            jQuery('.side-menu').addClass('open');
            if (!jQuery('.side-menu').hasClass('max')) {
                jQuery('.side-menu').height('');
            }
        }
    });

    gsap.to(jQuery('.side-menu').find('.anim'), { delay: .25, duration: .5, stagger: { amount: .4 }, opacity: 1, x: 0, ease: baseOut })
}

function checkMenuMax() {
    jQuery('.side-menu').removeClass('max');

    menuEndDskH = jQuery('.side-menu').find('.menu-inner>div').outerHeight() + 4;
    menuH = jQuery('.side-menu').find('.menu-inner').height();
    mDif = dskMar;
    if (winW < 1400) { mDif = mobMar; }

    // too tall to fit window
    if (menuH > (winH - mDif)) {
        menuMax = winH - mDif;
        jQuery('.side-menu').addClass('max');

        // will fit entire menu
    } else {
        menuMax = menuEndDskH;
    }
}

function updateSideMenu() {
    // check if fits
    checkMenuMax();

    // does not fit, add max
    if (jQuery('.side-menu').hasClass('max')) {
        jQuery('.side-menu').height(menuMax);

        // does fit, let height be
    } else {
        jQuery('.side-menu').height('');
    }

    // update width if switch mobile/desk
    if (menuOpen) {
        if (winW > menuBreak) {
            jQuery('.side-menu').css('width', menuEndDskW + 'px');
        } else {
            jQuery('.side-menu').css('width', menuEndMobW + 'px');
        }
    }
}

function closeSideMenu() {
    // remove menu view
    jQuery('#globalMenu').removeClass('open');

    // remove menu
    gsap.to(jQuery('.side-menu').find('.menu-inner'), { duration: 0.35, y: 10, opacity: 0, ease: baseOut });

    // prep close
    let stW = menuStartDskW;
    let stH = menuStartDskH;

    // mobile
    if (winW <= menuBreak) {
        stW = menuStartMobW;
        stH = menuStartMobH;
    }

    // over max
    if (jQuery('.side-menu').hasClass('max')) {
        menuEndDskH = menuMax + 4;
    }

    gsap.to('.side-menu', {
        duration: 0.5, delay: .1, startAt: { height: menuEndDskH + 'px' }, width: stW + 'px', height: stH + 'px', ease: 'elastic.inOut(1,2)', onComplete: function () {
            jQuery('.side-menu').find('.menu-inner').hide();
            jQuery('.side-menu').removeClass('open').attr('style', '');
            //jQuery('.side-menu').find('.subnav').attr('style','');
        }
    });

}

function initSideMenu() {

    // menu button
    jQuery('.menu-btn').click(function () {
        if (!menuOpen) {
            openSideMenu();
            menuOpen = true;
        } else {
            closeSideMenu();
            menuOpen = false;
        }
        return false;
    });

    // side submenu
    jQuery('#globalMenu').find('li.has-sub>a').click(function () {
        let el = jQuery(this).parent('.has-sub');
        let subnav = el.children('.subnav');
        let parent = jQuery(this).parents('.side-menu');
        let top = jQuery(this).parent('.has-sub').parent('ul').hasClass('top');

        // close current
        if (el.hasClass('sub-open')) {
            gsap.to(subnav, {
                duration: .5, height: 0, ease: 'power3.inOut',
                onComplete: function () {
                    updateSideMenu();
                }
            })
            el.removeClass('sub-open');
            parent.removeClass('exp');

            menuExp = false;
            return false;

            // open current
        } else {

            // close others if open
            if (top) {
                jQuery('#globalMenu').find('li.has-sub').each(function () {
                    if (jQuery(this).hasClass('sub-open')) {
                        gsap.to(jQuery(this).find('.subnav'), { duration: .5, height: 0, ease: 'power3.inOut' })
                        jQuery(this).removeClass('sub-open');
                    }
                })
            }

            subH = subnav.children('.subnav-inner').outerHeight();
            gsap.to(subnav, {
                duration: .5, height: subH, ease: 'power3.inOut',
                onCompleteParams: [subnav],
                onComplete: function (t) {
                    updateSideMenu();
                    t.height('auto');
                }
            })
            el.addClass('sub-open');
            parent.addClass('exp');

            menuExp = true;
            return false;
        }
    })

    // side menu hover
    jQuery('.side-menu .menu-btn').mouseenter(function () {
        if (winW > hoverBreak && !jQuery(this).parents('.side-menu').hasClass('open1')) {
            gsap.fromTo(jQuery(this).find('.inner'), { 'borderRadius': '10px', scaleX: 1.2, scaleY: 1.2 }, { duration: 1, 'borderRadius': '25px', scaleX: 1, scaleY: 1, ease: 'elastic.out(4,1)' })
            gsap.to(jQuery(this).find('.inner>div'), { duration: .25, x: 35, ease: 'quad.in' })
            gsap.to(jQuery(this).find('.inner>div'), { delay: .2, duration: .35, startAt: { x: -35 }, x: 0, ease: baseOut })
        }
    })
    jQuery('.side-menu .menu-btn').mouseleave(function () {
        if (winW > hoverBreak && !jQuery(this).parents('.side-menu').hasClass('open')) {
            gsap.fromTo(jQuery(this).find('.inner'), { 'borderRadius': '25px', scaleX: .75, scaleY: .75 }, {
                duration: 1, 'borderRadius': '10px', scaleX: 1, scaleY: 1, ease: 'elastic.out(4,2)',
                onComplete: function () {
                    jQuery('.side-menu .menu-btn').find('.inner').attr('style', '');
                }
            })
        }
    })
}

// - GLOBAL: TOC MENU

if (jQuery('#side-module.has-toc').length > 0) {

    // get all headers from bodycopy
    let toc = [];
    jQuery('.bodycopy').find('.toc-wrap').find('h2').each(function (i) {
        jQuery(this).attr('id', 'toc' + i);
        toc.push(jQuery(this).text());
    })

    // populate side menu
    let list = '';
    let os = -50;
    if (jQuery('#top-menu').length > 0) {
        os = -150;
        if (winW <= 1400) { os = -120 }
    }
    jQuery(toc).each(function (i) {
        list += '<li><a href="#" class="scroll-to" data-sec="toc' + i + '" data-os="' + os + '"><span class="arr"><img src="' + path + 'img/global/arrow-blue.svg"></span><span class="txt">' + toc[i] + '</span></a></li>';
    })

    // add menu to page
    jQuery('#side-module.has-toc').find('.side-subnav>ul').html(list);
}

// - GLOBAL: FILTERS

function openFilter(el) {
    jQuery(el).parents('.filter-set').addClass('open');
    jQuery(el).siblings('.filter-options').show();
    gsap.killTweensOf(jQuery(el).siblings('.filter-options'));

    gsap.to(jQuery(el).siblings('.filter-options'), { duration: 1, startAt: { 'display': 'block', 'z-index': '999', y: -15, opacity: 0 }, y: 0, opacity: 1, ease: bounceOut })
}

function closeFilter(el) {
    if (el.hasClass('filter-choice')) {
        el = el.parents('.filter-set');
    }
    jQuery(el).removeClass('open');
    gsap.killTweensOf(jQuery(el).find('.filter-options'));

    gsap.to(jQuery(el).find('.filter-options'), {
        duration: .5, opacity: 0, y: -10, ease: menuEaseOut, onCompleteParams: [jQuery(el).find('.filter-options')], onComplete: function (t) {
            t.hide();
        }
    })
}

function initFilters() {
    jQuery('.filter-choice').mouseenter(function () {
        if (winW > 1024) {
            if (!jQuery(this).parents('.filter-set').hasClass('open')) {
                openFilter(jQuery(this));
            }
        }
    })

    jQuery('.filter-set').mouseleave(function () {
        if (winW > 1024) {
            if (jQuery(this).hasClass('open')) {
                closeFilter(jQuery(this));
            }
        }
    })

    jQuery(document).on('click', '.filter-choice', function () {
        if (!jQuery(this).parents('.filter-set').hasClass('open')) {
            openFilter(jQuery(this));
            console.log("Testing");
        } else {
            closeFilter(jQuery(this));
        }
    });

    jQuery(document).on('click', '.filter-set.open', function () {
        console.log("TestingElseS");
        closeFilter(jQuery(this));
    });

}
// - GLOBAL: HOVERS

function initHovers() {

    // cta buttons
    jQuery('button.has-arr').mouseenter(function () {
        if (winW > hoverBreak) {
            gsap.fromTo(jQuery(this).find('.arr'), { 'borderRadius': '10px', scaleX: 1.2, scaleY: 1.2 }, { duration: 1, 'borderRadius': '25px', scaleX: 1, scaleY: 1, ease: 'elastic.out(4,1)' })
            gsap.to(jQuery(this).find('.arr-img'), { duration: .25, x: 35, ease: 'quad.in' })
            gsap.to(jQuery(this).find('.arr-img'), { delay: .2, duration: .35, startAt: { x: -35 }, x: 0, ease: baseOut })
        }
    })
    jQuery('button.has-arr').mouseleave(function () {
        if (winW > hoverBreak) {
            gsap.fromTo(jQuery(this).find('.arr'), { 'borderRadius': '25px', scaleX: .75, scaleY: .75 }, { duration: 1, 'borderRadius': '10px', scaleX: 1, scaleY: 1, ease: 'elastic.out(4,2)' })
        }
    })

    // social links
    jQuery('.social-links').find('a').mouseenter(function () {
        if (winW > hoverBreak) {
            chooseRandNew();
            gsap.set(jQuery(this).parents('li'), { 'color': '#000', 'backgroundColor': bgcolors[rand] })
        }
    })
    jQuery('.social-links').find('a').mouseleave(function () {
        gsap.set(jQuery(this).parents('li'), { 'color': '#FFF', 'backgroundColor': bgblue })
    })

    // news thumbs
    jQuery('.news-item:not(.header) .news-img, .has-follow').mouseenter(function () {
        if (winW > hoverBreak) {

            // setup mouse follow
            jQuery('.has-follow').addClass('on');
            followMouse(jQuery(this));

            // animate in
            gsap.killTweensOf(jQuery(this).find('.hover-box'))
            gsap.fromTo(jQuery(this).find('.hover-box'), { scaleX: .5, scaleY: .5, opacity: 0 }, { delay: .05, duration: .5, scaleX: 1, scaleY: 1, opacity: 1, ease: bounceOut })

        }
    })
    jQuery('.news-item:not(.header) .news-img, .has-follow').mouseleave(function () {
        // animate out
        gsap.killTweensOf(jQuery(this).find('.hover-box'));
        gsap.to(jQuery(this).find('.hover-box'), {
            duration: .35, scaleX: .8, scaleY: .8, opacity: 0, ease: 'power3.out',
            onCompleteParams: [jQuery(this)],
            onComplete: function (el) {

                // remove mouse follow
                el.removeClass('on');
                el.unbind('mousemove');
            }
        })
    })

    // global arrow animation
    jQuery('.has-arr-xmov').mouseenter(function () {
        if (winW > hoverBreak) {
            gsap.to(jQuery(this).find('.arrow img'), { duration: .25, x: 35, ease: 'quad.in' })
            gsap.to(jQuery(this).find('.arrow img'), { delay: .2, duration: .35, startAt: { x: -35 }, x: 0, ease: baseOut })
        }
    })

    // news pagination
    jQuery('.news-pagination').find('a').mouseenter(function () {
        let marker = jQuery(this).parents('.news-pagination').find('.marker');
        let xpos = jQuery(this).parents('li').position().left;
        gsap.to(marker, { duration: .5, x: xpos, ease: baseOut })
    })
    jQuery('.news-pagination').find('a').mouseleave(function () {
        let marker = jQuery(this).parents('.news-pagination').find('.marker');
        let active = jQuery(this).parents('.news-pagination').find('.active');
        let xpos = active.position().left;
        gsap.to(marker, { duration: .5, x: xpos, ease: baseOut })
    })
}

// - GLOBAL: PAGINATION

let pagMax = 4;
let pagMark = '<li class="marker"></li>';
let gap = '<li class="sep">...</li>';

function initPag(el) {
    jQuery(el).find('a').click(function () {
        let page = Number(jQuery(this).data('page'));
        let trg = jQuery(el).siblings('.mod-grid');
        changePage(trg, page);
        return false;
    })
    jQuery(el).find('a').mouseenter(function () {
        let marker = jQuery(this).parents('.js-pag').find('.marker');
        let xpos = jQuery(this).parents('li').position().left;
        gsap.to(marker, { duration: .5, x: xpos, ease: baseOut })
    })
    jQuery(el).find('a').mouseleave(function () {
        let marker = jQuery(this).parents('.js-pag').find('.marker');
        let active = jQuery(this).parents('.js-pag').find('.active');
        let xpos = active.position().left;
        gsap.to(marker, { duration: .5, x: xpos, ease: baseOut })
    })

    // move marker into place
    setPag();
}

function updatePag(el, p, tot, pp) {
    let pagEl = el.siblings('.js-pag');
    let totPages = Math.ceil(tot / pp);
    let pgEnd = (totPages - pagMax);
    let pData = pagMark;
    let pgPos = 'start';

    // determine if near start or end
    if ((p + 1) > pgEnd) {
        pgPos = 'end';
    }

    // show 4 pages + last page
    if (pgPos == 'start') {
        // build out pagination
        let pagMin = p - 1; // start 1 before current
        if (p == 0) { pagMin = 0; } // first page
        pData += buildPag(p, pagMin);

        // add gap + last page
        pData += gap;
        pData += '<li><a href="#" data-page="' + totPages + '">' + totPages + '</a></li>';
    }

    // at end: show first page + last 4 pages
    else {
        // add first page + gap
        pData += '<li><a href="#" data-page="1">1</a></li>';
        pData += gap;

        // build out pagination
        let pagMin = pgEnd;
        pData += buildPag(p, pagMin);
    }

    // place new pagination on page
    jQuery(pagEl).find('ul').html(pData);

    // bind events to pagination
    initPag(pagEl);
}

function buildPag(p, min) {
    let pag = '';
    for (i = min; i < (min + pagMax); i++) {
        pag += '<li';
        if (i == p) { pag += ' class="active"'; } // mark active page
        pag += '><a href="#" data-page="' + (i + 1) + '">' + (i + 1) + '</a></li>';
    }
    return pag;
}

// - COMPONENT: TICKERS

let tickerGap = 75;
let tickers = {}
let t = 0;
let spRat = 100;

function initTicker(el) {
    let totTickerW = 0;
    let trg = jQuery(el); //jQuery(this).find('.ticker-bar')

    // get width of all text parts
    trg.find('.scroll-group[data-num="1"]').find('.ticker-text').each(function (i) {
        totTickerW += Math.round(jQuery(this).outerWidth());
    })

    // add gap
    gapW = (trg.find('.scroll-group[data-num="1"]').find('div').length - 1) * tickerGap;
    totTickerW += gapW;

    // position each group
    gsap.set(trg.find('.scroll-group'), { width: totTickerW });
    gsap.set(trg.find('.scroll-group[data-num="2"]'), { 'left': totTickerW });

    // set full width of slider wrap
    gsap.set(trg.find('.scroll-mover'), { width: totTickerW * 2 });

    // create timeline
    let tickerSp = totTickerW / spRat;
    tickers['el' + t] = gsap.timeline({ repeat: -1 })
        .to(jQuery(trg).find('.scroll-mover'), { duration: tickerSp, xPercent: -50, ease: 'none' })
        .pause();

    // update object for reference
    trg.parents('.has-ticker').attr({ 'data-ticker': (t - 1), 'data-tickerw': totTickerW });
    t++;

    updateTicker(el);
}

function initTickerSm(el) {
    let totTickerW = 0;
    let trg = jQuery(el);
    let gapW = 50;
    if (el.hasClass('flags')) { gapW = 2; } // less spacing for flag ticker

    // get width of all text parts
    trg.find('.scroll-group[data-num="1"]').find('.ticker-text').each(function (i) {
        totTickerW += Math.round(jQuery(this).outerWidth()) + gapW;
    })

    // position each group
    gsap.set(trg.find('.scroll-group'), { width: totTickerW });
    gsap.set(trg.find('.scroll-group[data-num="2"]'), { 'left': totTickerW });

    // set full width of slider wrap
    gsap.set(trg.find('.scroll-mover'), { width: totTickerW * 2 });

    // create timeline
    let tickerSp = totTickerW / 50;
    hero_ticker = gsap.timeline({ repeat: -1 })
        .to(jQuery(trg).find('.scroll-mover'), { duration: tickerSp, xPercent: -50, ease: 'none' })
    //.pause();
}

function updateTicker(el) {
    let totTickerW = jQuery(el).parents('.has-ticker').attr('data-tickerw');
    let newW = totTickerW;

    let trg = jQuery(el);
    gsap.set(trg.find('.scroll-group[data-num="2"]'), { 'left': newW });
    gsap.set(trg.find('.scroll-mover'), { width: newW * 2 });
}

function startTicker(el) {
    let cur = Number(jQuery(el).attr('data-ticker'));
    tickers['el' + cur].seek(0).play();
    tickers['el' + (cur + 1)].seek(0).play();
}

function stopTicker(el) {
    let cur = jQuery(el).attr('data-ticker')
    tickers['el' + cur].pause();
}

function initTickers() {
    jQuery('.has-ticker').each(function () {
        jQuery(this).find('.ticker-bar').each(function () {
            initTicker(jQuery(this));
        })
    })
    jQuery('.has-ticker-sm').each(function () {
        jQuery(this).find('.img-scrolltxt').each(function () {
            initTickerSm(jQuery(this));
        })
    })
}

// - COMPONENT: MODULE SLIDERS

function initMods(trg) {

    // reset to first
    trg.data('cur', 0);
    trg.siblings('.slide-arrows').find('.slide-arrow.back').addClass('off');
    trg.siblings('.slide-arrows').find('.slide-arrow.next').removeClass('off');

    // add mouse events
    trg.siblings('.slide-arrows').find('.slide-arrow').bind('click', function () {
        let dir = 1;
        let el = jQuery(this).parents('.slide-arrows').siblings('.modules');

        if (jQuery(this).hasClass('back')) {
            dir = -1;
        }

        slideMods(el, dir);
        return false;
    })
}

// update module size with window resize
function updateModSize(el) {
    let modW = el.find('.module').outerWidth();
    let totMods = el.find('.module').length;
    let gap = updateGap(el);
    el.data('modw', modW);

    // set module wrapper width
    let totW = (modW * totMods) + (gap * (totMods - 1));
    el.width(totW);
}

// slide mover
function slideMods(el, dir) {

    // get current module data
    let curMod = Number(el.data('cur'));
    curMod += dir;

    // update data set
    el.data('cur', curMod);

    // update controls
    updateSlideNav(el);

    // slide animation
    let modW = Number(el.data('modw'))
    let gap = Number(el.data('gap'))
    let posX = -((modW * curMod) + (gap * curMod));
    gsap.to(jQuery(el), { duration: 1.25, x: posX, ease: 'elastic.out(1.4,2)' })
}

function updateSlideNav(el) {
    let nav;
    if (el.hasClass('has-roadmap') || el.hasClass('screen-slider')) {
        nav = el.find('.slide-arrows');
    } else {
        nav = el.parents('section').find('.slide-arrows');
        if (el.hasClass('app-slider')) {
            nav = el.parents('.screen-slider').find('.slide-arrows');
        }
    }

    let totMods = el.data('total');
    let curMod = Number(el.data('cur'));
    nav.find('.slide-arrow').removeClass('off');
    nav.find('.next').find('img').removeClass('arrow-bump');

    // at start
    if (curMod == 0) {
        nav.find('.back').addClass('off');
        if (el.hasClass('has-roadmap')) {
            nav.find('.next').find('img').addClass('arrow-bump');
        }
    }

    // at end
    if (curMod == totMods - 1) { nav.find('.next').addClass('off'); }
}

function updateModSliders(el) {
    jQuery(el).each(function () {
        let maxW = Number(jQuery(this).data('max'));

        // slider active
        if (winW <= maxW && !jQuery(this).hasClass('has-scroll')) {
            jQuery(this).addClass('has-scroll');
            initMods(jQuery(this));
        }
        if (winW <= maxW) {
            updateModSize(jQuery(this));
        }

        // no slider
        if (winW > maxW && jQuery(this).hasClass('has-scroll')) {
            jQuery(this).removeClass('has-scroll');
            jQuery(this).attr('style', '');
            jQuery(this).siblings('.slide-arrows').find('.slide-arrow').unbind('click');
        }
    })
}

// adjust gap for screen size
function updateGap(el) {
    let gapData = el.data('gaps').split(',');
    let gap = 0;

    if (winW > 1024) { gap = gapData[0]; }
    else if (winW <= 1024 && winW > 650) { gap = gapData[1]; }
    else if (winW <= 650) { gap = gapData[2]; }

    el.data('gap', gap);
    return gap;
}

// - COMPONENT: MODULE SWIPE

// let swW;
// let swCur;
// let totSwSlides;
// let draggableOn = false;
// let draggable;

// construct swipe component
function buildSwiper(el) {
    let id = el.attr('id');
    let swBoundX = (Number(el.data('total')) * Number(el.data('modw'))) - Number(el.data('modw'));

    Draggable.create("#" + id, {
        type: "x",
        inertia: true,
        zIndexBoost: false,
        edgeResistance: 0.65,
        allowNativeTouchScrolling: true,
        bounds: { minX: -swBoundX, maxX: 0, minY: 0, maxY: 0 },
        snap: {
            x: function (endValue) {
                let swGridW = Number(jQuery(this.target).data('modw')) + Number(jQuery(this.target).data('gap'));
                return Math.round(endValue / swGridW) * swGridW;
            },
        },
        onThrowComplete: function () {
            updateSwActive(el, this.x);
        },
        onDrag: function () {
            if (jQuery(this.target).hasClass('slide-wrap')) {
                let dualEl = jQuery(this.target).parents('.mod-slide').find('.header-year').find('.slide-wrap')
                gsap.set(dualEl, { x: this.x })
            }
        },
        onThrowUpdate: function () {
            if (jQuery(this.target).hasClass('slide-wrap')) {
                let dualEl = jQuery(this.target).parents('.mod-slide').find('.header-year').find('.slide-wrap')
                gsap.set(dualEl, { x: this.x })
            }
        }
    });

    // add class for draggable
    jQuery("#" + id).addClass('init-drag drag-on');
}

// update swipe component with window resize
function updateSwipe(el) {
    let modW = Number(el.find('.module').outerWidth());
    el.data('modw', modW);
    let gap = Number(el.data('gap'));
    let totMods = el.find('.module').length;
    let totalModW = (modW * totMods) + (gap * (totMods - 1));

    // update bounds with window resize
    let id = el.attr('id');
    let dragMax = el.data('swipe-max');

    // only check after draggable initiated
    if (el.hasClass('init-drag')) {
        let draggable = Draggable.get("#" + id);
        let swBoundX = totalModW - modW;
        draggable.applyBounds({ minX: -swBoundX, maxX: 0, minY: 0, maxY: 0 });

        // disable if beyond max
        if (winW > dragMax) {
            draggable.disable();
            el.removeClass('drag-on');
            el.css('transform', '');
            el.data('cur', 0);
        }
        if (winW <= dragMax && !el.hasClass('drag-on')) {
            draggable.enable();
            el.addClass('drag-on');
        }
    }
}

// update current slider once swipe complete
function updateSwActive(el, endX) {
    let modW = Number(el.find('.module').outerWidth());
    let gap = Number(el.data('gap'));

    let swActive = Math.round(-endX / (modW + gap));
    el.data('cur', swActive);
    updateSlideNav(el);

    // if roadmap, update current slide
    if (el.hasClass('rm')) {
        let parent = el.parents('.has-roadmap');
        parent.data('cur', swActive);
    }
    if (el.hasClass('app-slider')) {
        let parent = el.parents('.screen-slider');
        parent.data('cur', swActive);
    }
}

// init swipe modules
jQuery('.has-swipe').each(function (i) {
    jQuery(this).attr('id', 'swipe' + i);
    updateSwipe(jQuery(this));
    buildSwiper(jQuery(this));
})

// - COMPONENT: APP SCREEN SLIDERS

function initAppScreens(trg) {

    // reset to first
    trg.data('cur', 0);
    trg.find('.slide-arrow.back').addClass('off');
    trg.find('.slide-arrow.next').removeClass('off');

    // add mouse events
    trg.find('.slide-arrow').bind('click', function () {
        let dir = 1;
        let el = jQuery(this).parents('.screen-slider');

        if (jQuery(this).hasClass('back')) {
            dir = -1;
        }

        slideAppScreens(el, dir);
        return false;
    })
}
if (jQuery('.screen-slider').length > 0) {
    initAppScreens(jQuery('.screen-slider'));
}

// slide mover
function slideAppScreens(el, dir) {

    // get current module data
    let curMod = Number(el.data('cur'));
    if (curMod == 0) {
        gsap.set(jQuery(el).find('.app-slider'), { x: 0 })
    }
    curMod += dir;

    // update data set
    el.data('cur', curMod);

    // update controls
    updateSlideNav(el);

    // slide animation
    let modW = 465;
    let gap = 30;
    let posX = -((modW * curMod) + (gap * curMod));
    gsap.to(jQuery(el).find('.app-slider'), { duration: .75, x: posX, ease: baseOut })
}



function initRoadmap(el) {

    // reset to first
    el.data('cur', 0);
    el.find('.slide-arrows').find('.slide-arrow.back').addClass('off');
    el.find('.slide-arrows').find('.slide-arrow.next').removeClass('off');

    // add mouse events: arrows
    el.find('.slide-arrows').find('.slide-arrow').bind('click', function () {
        let dir = 1;
        let el = jQuery(this).parents('.has-roadmap');

        if (jQuery(this).hasClass('back')) {
            dir = -1;
        }

        changeRoadmap(el, dir, 'arr');
        return false;
    })
}

function changeRoadmap(el, num, type) {

    // get current module data
    let curMod = Number(el.data('cur'));
    //let curYear = Number(el.data('yearnum'))
    let lastMod = curMod;
    //let lastYear = curYear;
    let dir = num;

    // update data set
    curMod += dir;
    el.data('cur', curMod);
    //el.data('yearnum',curYear);

    // update arrows at start/end
    //updateRMArrows(el);
    updateSlideNav(el);

    // desktop ***

    if (winW > 1024) {
        // slide off old
        let lastMods = jQuery(el).find('.mod-slide').find('.rm-year[data-num="' + lastMod + '"], .rm-slide[data-num="' + lastMod + '"]');
        gsap.to(lastMods, {
            duration: rmSp, xPercent: -100 * dir, ease: rmEaseIn,
            onComplete: function () {
                lastMods.hide();
            }
        })

        // slide on new
        let nextMods = jQuery(el).find('.mod-slide').find('.rm-year[data-num="' + curMod + '"], .rm-slide[data-num="' + curMod + '"]');
        gsap.fromTo(nextMods, { xPercent: 100 * dir, 'display': 'flex' }, { duration: rmSp, delay: rmSp / 2, xPercent: 0, ease: rmEaseOut })
    }

    // mobile ***

    if (winW <= 1024) {
        let gap = 12;
        let modW = winW - 50
        let posX = -((modW * curMod) + (gap * curMod));
        gsap.to(jQuery(el).find('.slide-wrap'), { duration: 1, x: posX, ease: baseInOut })
    }

    // adjust background position
    rmShapeNum += dir;
    // at start
    if (rmShapeNum < 0) {
        rmShapeNum = rmShapeStops.length - 2;
        gsap.set(jQuery(el).find('.background'), { x: '-50%' })
    }
    // at end
    if (rmShapeNum > rmShapeStops.length - 1) {
        rmShapeNum = 1;
        gsap.set(jQuery(el).find('.background'), { x: 0 })
    }

    // move background shapes
    let rmBgPos = rmShapeStops[rmShapeNum];
    let rmBgSp = 1.4;
    if (winW <= 1024) {
        rmBgPos = rmBgPos / 2;
        rmBgSp = 1;
    }
    gsap.killTweensOf(jQuery(el).find('.background'));
    gsap.to(jQuery(el).find('.background'), { duration: rmBgSp, x: rmBgPos, ease: baseInOut })

}

function updateRoadmap(el) {
    // change from mobile to desktop
    if (winW > 1024 && rmType == 'mob') {
        rmType = 'dsk';
        resetRoadmap(el);
    }

    // change from desktop to mobile
    if (winW <= 1024) {
        if (rmType == 'dsk') {
            rmType = 'mob';
        }

        let rmT = el.find('.rm-slide').length;
        let gap = 12;
        let rmModW = winW - 50
        let rmW = (rmT * rmModW) + ((rmT - 1) * gap);

        // size each slide to fit width
        gsap.set(el.find('.rm-slide, .rm-year'), { width: rmModW })

        // setup for full width container
        gsap.set(el.find('.slide-wrap'), { width: rmW, x: 0 })

        // update for start
        let curMod = 0;
        el.data('cur', curMod);
        //updateRMArrows(el);
        updateSlideNav(el);
    }
}

function resetRoadmap(el) {
    el.find('.slide-wrap, .rm-slide, .rm-year, .background').attr('style', '');
    rmShapeNum = 0;
    gsap.set(jQuery(el).find('.background'), { x: 0 })
}

jQuery('.has-roadmap').each(function () {
    initRoadmap(jQuery(this));
})

// - GLOBAL: FORM SUBMIT

var formSent = false;
var formURL = jQuery('#contactForm').attr('action');

jQuery('.global-form').submit(function () {
    if (validateForm(jQuery(this))) {
        sendForm(jQuery(this));
    }
    return false;
});

function sendForm(formObj) {
    // animation actions
    let formURL = formObj.attr('action');
    var formData = formObj.serialize();

    jQuery.ajax({
        url: formURL,
        type: 'POST',
        data: formData,

        success: function (result) {
            formSent = true;
            gsap.to(jQuery(formObj).parents('.has-form').find('.thank-you'), { duration: .5, autoAlpha: 1 })

            // reset form
            jQuery(formObj).addClass('sent');
            jQuery(formObj).trigger('reset');
            jQuery(formObj).removeClass('sending');

        },
        error: function (result) {
            formSent = true;
            gsap.to(jQuery(formObj).parents('.has-form').find('.thank-you'), { duration: .5, autoAlpha: 1 })

            // reset form
            jQuery(formObj).addClass('sent');
            jQuery(formObj).trigger('reset');
            jQuery(formObj).removeClass('sending');
        }
    });
}

function validateForm(formObj) {
    var vNum = 0;
    jQuery(formObj)
        .find('[data-type="req"]')
        .each(function () {
            if (jQuery(this).val() == '') {
                vNum++;
                jQuery(this).parents('.field-wrap').addClass('error');
            }
        });
    if (vNum == 0) {
        return true;
    } else {
        return false;
    }
}

// reset error on click

jQuery('[data-type="req"]').on('focus click', function () {
    if (jQuery(this).parents('.field-wrap').hasClass('error')) {
        jQuery(this).parents('.field-wrap').removeClass('error');
    }
});

// remove thank you on focus

jQuery('.global-form input').on('focus click', function () {
    gsap.to(jQuery(this).parents('.has-form').find('.thank-you'), { duration: .25, autoAlpha: 0 })
    jQuery(this).parents('.global-form').removeClass('sent');
})

// - GLOBAL: OVERLAYS

var overlayOpen = false;

function setupOverlays() {
    jQuery('.overlay-btn').click(function () {
        gsap.to(jQuery('.overlay'), { duration: .5, opacity: 1, display: 'block' });
        freezePage();
        overlayOpen = true;
        return false;
    });

    jQuery('.close-btn, .overlay-wrap').click(function () {
        var currentURL = window.location.pathname;
        gsap.to('.overlay', {
            duration: .5, opacity: 0, 'display': 'none', onComplete: function () {
                overlayOpen = false;
                unfreezePage();
            }
        })

        // pause video if any
        if (ytLoaded) {
            player.pauseVideo();
        }
        browseUrlReplace(currentURL);
        return false;
    })

    jQuery('.overlay-modal').click(function (e) {
        e.stopPropagation();
    });
}
if (jQuery('.overlay').length > 0) {
    setupOverlays();
}

function browseUrlReplace(currentURL){
    // Check if the current URL contains '/ecosystem'
    if (currentURL.includes('/ecosystem')) {
        var newURL = getBaseURL(currentURL);
        window.history.replaceState({}, '', newURL);
     }
}

// Function to get the base URL by removing the last segment
function getBaseURL(url) {
    var parts = url.split('/'); // Split the URL by '/'
    parts.pop(); // Remove the last segment
    return parts.join('/'); // Join the remaining segments
}

// // GLOBAL: YOUTUBE OVERLAY

/**********Youtube api **************************/
var overlayOpen = false;
var ytLoaded = false;
var ytID = '';
var player;
var myPlayerState;

// Handle overlay button click
$('.overlay-btn.yt').click(function () {
    ytID = $(this).attr('data-id');
    ytLoaded = false;
    if (player) {
        loadYTVideo(ytID);
    } else {
        loadYouTubeAPI();
    }
});

 // Check if YouTube API needs to be loaded
 if ($('.has-yt').length > 0) {
    loadYouTubeAPI();
}

// Load YouTube API script
function loadYouTubeAPI() {
    if (typeof YT === 'undefined' || typeof YT.Player === 'undefined') {
        console.log('loadYapi if');
        var tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    } else {
        console.log('loadYapi else');
        onYouTubeIframeAPIReady();
    }
}

 // Function to load a YouTube video by ID
 function loadYTVideo(videoID) {
    if (player) {
        console.log('loadYTvideo if');
        player.loadVideoById(videoID);
        ytLoaded = true;
    } else {
        console.log('loadYTvideo else');
        console.error("YouTube player is not initialized.");
    }
}

// Event handler for YouTube player state change
function onPlayerStateChange(event) {
    console.log('onPlayerState');
    myPlayerState = event.data;
}

// This function must be globally accessible
function onYouTubeIframeAPIReady() {
    console.log('YTIframeReady');
    player = new YT.Player('player', {
        height: '',
        width: '',
        videoId: '',
        events: {
            'onStateChange': onPlayerStateChange
        }
    });
}

/***************Youtube api end *****************/

// - SCROLLING: STICKY ELEMENTS

let sT;
let stickyOpen = false;

jQuery(window).on('scrollstart', function () {

    scroll_interval = setInterval(function () {
        sT = jQuery(this).scrollTop();
        // set sticky bar   
        setSticky();
    }, 10);
});

jQuery(window).on('scrollstop', function () {
    if (scroll_interval) {
        clearInterval(scroll_interval);
    }
});

function setSticky() {
    // drop sticky bar on scroll up
    // 5102

    if (sT > 0) {

        if (!stickyOpen) {
            jQuery('#globalMenu').addClass('sticky');
            addSticky();
            stickyOpen = true;
        }
    } else {
        if (stickyOpen) {
            jQuery('#globalMenu').removeClass('sticky');
            removeSticky();
            stickyOpen = false;
        }
    }

    lastSt = sT;
}

function addSticky() {

    let cta = jQuery('#globalHeader').find('.cta-header').find('.cta-btn');
    let tot = jQuery('#globalHeader').find('.main-menu ul.top').children('li').length;
    jQuery('#globalHeader').addClass('off');

    // remove top links
    //toplinks_tl.play();
    jQuery('#globalHeader').find('.main-menu ul.top').children('li').each(function (i) {
        gsap.killTweensOf(jQuery(this));
        gsap.to(jQuery(this), { delay: (tot - i) * .05, duration: .5, opacity: 0, y: -100, ease: baseInOut })
    })
    //gsap.to(jQuery('#globalHeader').find('.main-menu ul.top').children('li'), {duration: .5, stagger: {amount:.1, from:'end'}, opacity:0, y:-100, ease:baseInOut})

    // morph cta button
    //let tmpW = cta.outerWidth();
    //let tmpH = cta.outerHeight();
    //ctaStartDskW = tmpW;
    //gsap.set(cta, {width: ctaStartDskW, height: tmpH})
    //cta.addClass('disabled');

    // animate morph
    gsap.to(jQuery(cta), { duration: .2, opacity: 0, 'display': 'none', ease: 'none' })

    // blog back to top sticky
    if (jQuery('.backtotop').length > 0) {
        jQuery('.backtotop').addClass('sticky');
    }
}

function removeSticky() {

    let cta = jQuery('#globalHeader').find('.cta-header').find('.cta-btn');
    let tot = jQuery('#globalHeader').find('.main-menu ul.top').children('li').length;
    jQuery('#globalHeader').removeClass('off');

    // bring back top links
    jQuery('#globalHeader').find('.main-menu ul.top').children('li').each(function (i) {
        gsap.killTweensOf(jQuery(this));
        gsap.to(jQuery(this), { delay: (i * .1), duration: .75, opacity: 1, y: 0, ease: bounceOutLt })
    })
    //gsap.to(jQuery('#globalHeader').find('.main-menu ul.top').children('li'), {duration: .5, stagger: {amount:.2}, opacity:1, y:0, ease:baseOut})

    // animate morph
    gsap.to(jQuery(cta), { delay: .2, startAt: { 'display': 'inline-flex' }, duration: .2, opacity: 1, ease: 'none' })

    // close menu if open
    if (menuOpen) {
        closeSideMenu();
        menuOpen = false;
    }

    // blog back to top sticky
    if (jQuery('.backtotop').length > 0) {
        jQuery('.backtotop').removeClass('sticky');
    }
}

// - SCROLLING: SCROLL EVENTS

function initScrollEvents() {
    // global: sections with animations
    jQuery('.has-anim').each(function () {
        var currentElem = '#' + jQuery(this).attr('id');
        var added = 0;
        var elemOffset = 0;
        var triggerStart = 'top bottom';
        var triggerEnd = 'bottom top';

        if (jQuery(this).attr('data-added')) {
            added = jQuery(this).attr('data-added');
            var triggerEnd = 'bottom+=' + added + 'px top';
        }
        if (jQuery(this).attr('data-offset')) {
            elemOffset = -jQuery(this).attr('data-offset');
            var triggerStart = 'top+=' + elemOffset + 'px bottom';
        }
        if (jQuery(this).attr('data-trigger')) {
            triggerStart = jQuery(this).attr('data-trigger');
        }

        ScrollTrigger.create({
            trigger: currentElem,
            start: triggerStart,
            end: 'bottom top',
            onEnter: function () {
                jQuery(currentElem).addClass('on');
                activateAnim(currentElem);
            },
            onEnterBack: function () {
                jQuery(currentElem).addClass('on');
                activateAnim(currentElem);
            },
            onLeave: function () {
                jQuery(currentElem).removeClass('on');
                resetAnim(currentElem);
            },
            onLeaveBack: function () {
                jQuery(currentElem).removeClass('on');
                resetAnim(currentElem);
            },
        });
    });

    // global: tickers
    jQuery('.has-ticker').each(function () {
        let currentElem = '#' + jQuery(this).attr('id');
        let triggerStart = 'top bottom+=150';

        ScrollTrigger.create({
            trigger: currentElem,
            start: triggerStart,
            end: 'bottom top',
            onEnter: function () {
                startTicker(currentElem);
            },
            onEnterBack: function () {
                jQuery(currentElem).addClass('on');
                startTicker(currentElem);
            },
            onLeave: function () {
                jQuery(currentElem).removeClass('on');
                stopTicker(currentElem);
            },
            onLeaveBack: function () {
                jQuery(currentElem).removeClass('on');
                stopTicker(currentElem);
            },
        });
    });

    // global: section open animation
    var aNum = 0;
    jQuery('.has-open').each(function () {
        // give ID if none
        if (jQuery(this).attr('id') == undefined) { jQuery(this).attr('id', 'anim' + aNum); aNum++; }

        let currentElem = '#' + jQuery(this).attr('id');
        let st = jQuery(this).data('start');
        if (st == undefined) { st = '50%' }
        let triggerStart = 'top ' + st;

        ScrollTrigger.create({
            trigger: currentElem,
            start: triggerStart,
            end: 'bottom top',
            onEnter: function () {
                if (!jQuery(currentElem).hasClass('played')) {
                    openHeader(currentElem);
                    openAnim(currentElem);
                    jQuery(currentElem).addClass('played');
                }
            },
            onEnterBack: function () {
                if (!jQuery(currentElem).hasClass('played')) {
                    openHeader(currentElem);
                    openAnim(currentElem);
                    jQuery(currentElem).addClass('played');
                }
            }
        });
    });

    // blog: article share
    if (jQuery('#sharing-module').length > 0) {
        let scrollPin = false;
        ScrollTrigger.create({
            trigger: '.start-pin',
            endTrigger: '.end-pin',
            start: 'top top',
            end: 'bottom bottom',
            pin: '#sharing-module',
            pinSpacing: false,
            onEnterBack: function () {
                scrollPin = true;
            },
            onLeave: function () {
                scrollPin = false;
            }
        });

    }

    // global: side subnav
    if (jQuery('#side-module').length > 0) {
        let scrollPin = false;
        ScrollTrigger.create({
            trigger: '#side-module',
            endTrigger: '.end-pin',
            start: () => 'top top+=' + getSidenavTop() + 'px',
            end: 'bottom bottom',
            pin: '#side-module',
            pinSpacing: false,
            onEnterBack: function () {
                scrollPin = true;
            },
            onLeave: function () {
                scrollPin = false;
            }
        });
    }

    // global: top sub menu
    if (jQuery('#top-menu').length > 0) {
        let scrollPinT = false;
        ScrollTrigger.create({
            trigger: '#top-menu',
            endTrigger: '.end-pin',
            start: () => 'top top+=' + getTopnavTop() + 'px',
            end: 'bottom bottom',
            pin: '#top-menu',
            pinSpacing: false,
            onEnterBack: function () {
                scrollPinT = true;
            },
            onLeave: function () {
                scrollPinT = false;
            }
        });
    }
}

// - PAGE: HOME

// prep for intro

let home_intro = gsap.timeline().pause();
if (isHome && false ) {
// if (isHome ) {
    // setup lines
    gsap.set(jQuery('#home-hero').find('.path-draw'), { drawSVG: '0% 0%' })

    // setup shapes
    gsap.set(jQuery('#home-hero').find('.background.top').find('.bgshape'), { scaleX: .5, scaleY: .5 })
    gsap.set(jQuery('#home-hero').find('.background.top').find('.bgshape>img'), { opacity: 0 })

    // shape groups
    gsap.set(jQuery('#home-hero').find('.shape-group[data-num="1"]').find('.shape-move'), { x: -250, y: 500 })
    gsap.set(jQuery('#home-hero').find('.shape-group[data-num="2"]').find('.shape-move'), { x: -600 })
    gsap.set(jQuery('#home-hero').find('.shape-group[data-num="3"]').find('.shape-move'), { y: -350 })
    gsap.set(jQuery('#home-hero').find('.shape-group[data-num="4"]').find('.shape-move'), { x: 600 })

    // individual shapes
    gsap.set(jQuery('#home-hero').find('.bgshape[data-num="2"]'), { y: 230 })
    gsap.set(jQuery('#home-hero').find('.bgshape[data-num="3"]'), { x: -760, y: 60 })
    gsap.set(jQuery('#home-hero').find('.bgshape[data-num="4"]'), { y: -380 })
    gsap.set(jQuery('#home-hero').find('.bgshape[data-num="6"]'), { y: -240 })
    gsap.set(jQuery('#home-hero').find('.bgshape[data-num="7"]'), { y: 200 })

    // create timeline for animation
    let shapeGrpSp = 2;
    let shapeSp = 1;
    let lineSp = 1.5;
    let shapeDel = .1;

    let shapeOrd = [1, 4, 2, 3];

    let shapeEase = 'elastic.out(1.15,2)';
    let grpEase = 'elastic.out(2,2)';
    let lineEase = 'quad.inOut';

    jQuery(shapeOrd).each(function (i) {
        // move shape groups
        home_intro.to(jQuery('#home-hero').find('.shape-group[data-num="' + shapeOrd[i] + '"]').find('.shape-move'), { duration: shapeGrpSp, x: 0, y: 0, ease: grpEase }, (i * shapeDel))

        // top right
        if (i == 0) {
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="1"]>img'), { duration: .5, opacity: 1, ease: 'none' }, (i * shapeDel))
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="1"]'), { duration: shapeSp, opacity: 1, x: 0, y: 0, scaleX: 1, scaleY: 1, ease: shapeEase }, (i * shapeDel))

            // line
            home_intro.to(jQuery('#home-hero').find('.bgline[data-num="1"]').find('.path-draw'), { duration: lineSp, drawSVG: '0% 100%', ease: lineEase }, (i * shapeDel))
        }

        // left
        if (i == 1) {
            // shape
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="6"]>img, .bgshape[data-num="7"]>img'), { duration: .5, opacity: 1, ease: 'none' }, (i * shapeDel))
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="6"], .bgshape[data-num="7"]'), { duration: shapeSp, opacity: 1, x: 0, y: 0, scaleX: 1, scaleY: 1, ease: shapeEase }, (i * shapeDel))

            // line
            home_intro.to(jQuery('#home-hero').find('.bgline[data-num="5"]').find('.path-draw'), { duration: lineSp, startAt: { drawSVG: '100% 100%' }, drawSVG: '100% 0%', ease: lineEase }, (i * shapeDel))
        }

        // right
        if (i == 2) {
            // shape
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="2"]>img, .bgshape[data-num="4"]>img'), { duration: .5, opacity: 1, ease: 'none' }, (i * shapeDel))
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="2"], .bgshape[data-num="4"]'), { duration: shapeSp, opacity: 1, x: 0, y: 0, scaleX: 1, scaleY: 1, ease: shapeEase }, (i * shapeDel))

            // extra
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="3"]>img'), { duration: .5, opacity: 1, ease: 'none' }, .2 + (i * shapeDel))
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="3"]'), { duration: shapeSp, opacity: 1, x: 0, y: 0, scaleX: 1, scaleY: 1, ease: shapeEase }, .2 + (i * shapeDel))

            // line
            home_intro.to(jQuery('#home-hero').find('.bgline[data-num="2"]').find('.path-draw'), { duration: lineSp + .2, startAt: { drawSVG: '100% 100%' }, drawSVG: '100% 0%', ease: lineEase }, .2 + (i * shapeDel))
        }

        // bottom center
        if (i == 3) {
            // shape
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="5"]>img'), { duration: .5, opacity: 1, ease: 'none' }, (i * shapeDel))
            home_intro.to(jQuery('#home-hero').find('.bgshape[data-num="5"]'), { duration: shapeSp, opacity: 1, x: 0, y: 0, scaleX: 1, scaleY: 1, ease: shapeEase }, (i * shapeDel))
                
            // line
            home_intro.to(jQuery('#home-hero').find('.bgline[data-num="3"]').find('.path-draw'), { duration: lineSp - .3, startAt: { drawSVG: '100% 100%' }, drawSVG: '100% 0%', ease: lineEase }, .2 + (i * shapeDel))
            home_intro.to(jQuery('#home-hero').find('.bgline[data-num="4"]').find('.path-draw'), { duration: lineSp, drawSVG: '0% 100%', ease: 'quad.inOut' }, .1 + (i * shapeDel))
        }
    })

}

function homeIntro() {
    // bring on shapes
    setTimeout(function () {
        home_intro.play();
    }, 400)

    // bring on text
    setTimeout(function () {
        openHeader(jQuery('#home-hero'));
    }, 800)
}

// - PAGE: SPHINX

// faq accordion

jQuery('.faq-question').find('.answer').height(0);
jQuery('.faq-question').find('.question').click(function () {
    if (!jQuery(this).parents('.faq-question').hasClass('open')) {
        resetfaqs(jQuery(this).parents('.faq-question'));
        jQuery(this).parents('.faq-question').addClass('open');
        tmpH = jQuery(this).parents('.faq-question').find('.answer>div').outerHeight();
        gsap.to(jQuery(this).parents('.faq-question').find('.answer'), {
            duration: .5, startAt: { height: 0 }, height: tmpH, ease: 'power3.inOut', onCompleteParams: [jQuery(this).parents('.faq-question').find('.answer')], onComplete: function (t) {
                t.css('height', '');
            }
        })
    } else {
        jQuery(this).parents('.faq-question').removeClass('open')
        jQuery(this).parents('.faq-question').find('.answer').css({ 'height': jQuery(this).parents('.faq-question').find('.answer>div').outerHeight() })
        gsap.to(jQuery(this).parents('.faq-question').find('.answer'), { duration: .5, height: 0, ease: 'power3.inOut' })
    }
})

function resetfaqs(obj) {
    jQuery('.faq-question').each(function () {
        if (jQuery(this).hasClass('open') && jQuery(this) != obj) {
            jQuery(this).removeClass('open');
            jQuery(this).find('.answer').css({ 'height': jQuery(this).find('.answer>div').outerHeight() })
            gsap.to(jQuery(this).find('.answer'), { duration: .5, height: 0, ease: 'power3.inOut' })
        }
    })
}

// - PAGE: ECOSYSTEM
// pull in data

function getEcoData() {
    jQuery.ajax({
        url: baseurl + 'wp-admin/admin-ajax.php',
        type: 'GET',
        dataType: 'json',
        data: {
            'action': 'get_eco'
        },
        success: function (response) {
            setupEcosystem(response);
        }
    });
}

function setupEcosystem(obj) {

    // build category filter
    setupEcoFilter(obj.categories);

    // organize projects
    setupEcoProjects(obj.projects);
}

// organize project data for build

const proj_id = [];
const proj_name = [];
const proj_desc = [];
const proj_excerpt = [];
const proj_logo = [];
const proj_tags = [];
const proj_date = [];
const proj_screens = [];
const proj_website = [];
const proj_twitter = [];
let projAll = jQuery('.projects-grid').html();

function setupEcoProjects(obj) {
    obj.reverse(); // newest first
    let i = 0;

    jQuery(obj).each(function (n, val) {

        // only include accepted projects
        if (val.status == 'accepted') {
            proj_id[i] = val.id;
            proj_name[i] = val.name;
            proj_desc[i] = val.description;

            // format excerpt
            let txt = val.description;
            let trimmedString = txt;
            if (txt.length > 150) {
                trimmedString = txt.substr(0, 150);
                trimmedString = trimmedString.substr(0, Math.min(trimmedString.length, trimmedString.lastIndexOf(" "))) + '...';
            }
            proj_excerpt[i] = trimmedString;

            proj_logo[i] = val.logo;
            proj_tags[i] = val.category + ',' + val.shardeumNetwork + ',' + val.projectStatus;

            // format date
            let date = new Date(val.dateCreated);
            proj_date[i] = date.toLocaleString('default', { month: 'long' }) + ' ' + date.getDate() + ', ' + date.getFullYear();

            proj_screens[i] = val.screenShots;
            proj_website[i] = val.website;
            // Check if the website starts with 'http://' or 'https://'
            if (!/^https?:\/\//i.test(proj_website[i])) {
                // Prepend 'https://' to the URL if it does not start with 'http://' or 'https://'
                proj_website[i] = 'https://' + proj_website[i];
            }
            proj_twitter[i] = val.twitterUrl;

            i++;
        }
    })
}

function buildEcoThumb(i) {
    let thumb = createProjectThumb(proj_id[i], proj_name[i], proj_logo[i], proj_excerpt[i], proj_tags[i]);
    jQuery('.projects-grid').append(thumb);
}


// filter by category

function setupEcoFilter(obj) {

    // format data
    let rawcats = JSON.stringify(obj);
    let fval = rawcats.replace(/"|{|}/g, '');
    let cats = fval.split(',');
    cats.sort();

    // build filters
    let filters = '';
    jQuery(cats).each(function (i, val) {
        let id = val.split(':')[0];
        let label = val.replace(/:/g, ' ');
        if (id != 'undefined' && id != 'No') {
            filters += '<li';
            if (i == 0) { filters += ' class="selected"'; }
            filters += '><a href="#" data-id="' + id + '"><span class="arr"><img src="' + path + 'img/global/arrow-blue.svg"></span><span class="txt">' + label + '</span></a></li>';
        }
    })

    // add to page
    jQuery('.filter-options').children('ul').html(filters);
    initCatFilter();
}

function initCatFilter() {
    jQuery('.filter-wrap.projects').find('.filter-options').children('ul').children('li').mouseenter(function () {
        if (winW > hoverBreak) {
            gsap.killTweensOf(jQuery(this).find('.txt, .arr'));
            gsap.fromTo(jQuery(this).children('a').find('.txt'), { x: 0 }, { duration: .5, x: 20, color: '#3042FB', ease: fastOut })
            gsap.fromTo(jQuery(this).children('a').find('.arr'), { opacity: 0, x: -20 }, { duration: .5, opacity: 1, x: 0, ease: fastOut })
        }
    })
    jQuery('.filter-wrap.projects').find('.filter-options').find('li').mouseleave(function () {
        gsap.killTweensOf(jQuery(this).find('.txt, .arr'));
        gsap.to(jQuery(this).find('.txt'), { duration: .6, x: 0, color: '#000', ease: baseInOut })
        gsap.to(jQuery(this).find('.arr'), { duration: .5, opacity: 0, x: -20, ease: baseInOut })
    })
    jQuery('.filter-wrap.projects').find('.filter-options').find('a').click(function () {
        let id = jQuery(this).data('id');
        changeProjCat(id);
        return false;
    })
}

function changeProjCat(id) {
    let type = id;

    // fade out current grid
    jQuery('.projects-grid').addClass('changing');
    gsap.to(jQuery('.projects-grid, .news-pagination'), {
        duration: .25, opacity: 0, ease: 'linear',
        onComplete: function () {

            // hide pagination
            jQuery('.news-pagination').hide();

            // close filter
            jQuery('.filter-wrap.projects').find('.filter-options').find('li').removeClass('selected');
            closeFilter(jQuery('.filter-wrap.projects').find('.filter-set'));

            // remove current modules
            jQuery('.projects-grid').html('');

            // build modules for category
            queryEcoCat(type);

            // update select menu
            jQuery('.filter-wrap.projects').find('.show-cat').text(type);
            jQuery('.filter-wrap.projects').find('.filter-options').find('a[data-id="' + type + '"]').parents('li').addClass('selected');
        }
    })
}

function queryEcoCat(cat) {

    // return to all
    if (cat == 'All') {
        jQuery('.projects-grid').html(projAll);
        jQuery('.news-pagination').css({ 'opacity': 1, 'display': 'block' })

        // category
    } else {
        jQuery(proj_id).each(function (i, val) {
            let tags = proj_tags[i].split(',');
            let flag = false;
            jQuery(tags).each(function (n, tag) {
                if (tag == cat) {
                    flag = true;
                }
            })
            // add found project
            if (flag) {
                buildEcoThumb(i);
            }
        })
    }

    // update mouse events for new modules
    setupOverlays();
    setupProjectsNav();
    initHovers();

    // fade on new grid
    gsap.to(jQuery('.projects-grid'), { duration: .5, opacity: 1, ease: 'none' })
    jQuery('.projects-grid').removeClass('changing');
}


// overlay slides

function setupProjectsNav() {

    // open project detail
    jQuery('.project-mod').find('.overlay-btn').click(function (e) {

        // get id
        e.preventDefault();
        let id = jQuery(this).data('id');
        openEcoDetail(id, 'open');
    })
}
jQuery( document ).ready(function(){
     jQuery(document).on('click', '#search_auto_fill .project-btn', function(e){
        gsap.to(jQuery('.overlay'), { duration: .5, opacity: 1, display: 'block' });
        freezePage();
        overlayOpen = true;

        // get id
        let id = jQuery(this).data('id');
        console.log("id", id);
         openEcoDetail(id, 'open');
    })

    
})



function setupProjOverlayNav() {
    jQuery('.project-overlay-module').find('.nav-tab a').click(function () {
        let dir = '';
        if (jQuery(this).parents('.nav-tab').hasClass('back')) { dir = -1; }
        if (jQuery(this).parents('.nav-tab').hasClass('next')) { dir = 1; }

        // get next slide id
        let curid = '';
        curid = jQuery('#project-overlay').data('id');
        jQuery(proj_id).each(function (i, val) {
            if (val == curid) { flag = i; }
        })
        jQuery(proj_id).each(function (i, val) {
            if (i == (flag + dir)) {
                id = val;
            }
        })

        changeProjectOverlay(id, dir);
        return false;
    })
}

/*
function openEcoDetail(id, type) {
    let cur = 0;
    let el = '';
    let  prod_id;

    console.log('modal open..',id);
    console.log('modal open..',proj_desc);

    if (typeof id !== 'string') {
        console.error('ID is not a string. Converting to string...');
        id = String(id);  // Convert to string if it's not
    }

    // open new overlay
    if (type == 'open') {
        el = jQuery('.ecosystem-details').find('.project-overlay-module.active');
        jQuery('#project-overlay').data('id', id);
        console.log('log open',id);

        // change overlay while open
    } else {
        el = jQuery('.ecosystem-details').find('.project-overlay-module.next');
        console.log('log else');
    }
    console.log('modal open 2',proj_id);
    // Check if prod_id is already an array
    if (Array.isArray(proj_id)) {
        prod_id = proj_id; // No conversion needed
        console.log('No conversion needed');
    } else {
        // If prod_id is not an array, convert it to an array
        prod_id = Object.values(proj_id);
        console.log('conversion needed');
    }
    // query project by id
    // jQuery(prod_id).each(function (i, val) {
    //     if (val == id) { cur = i; }
    // });

    let interval = setInterval(function() {
        jQuery.each(prod_id, function(i, val) {
            console.log('value loop');
            if (val == id) {
                cur = i;
                console.log('mil go', cur);
                clearInterval(interval);  // Stop further intervals after match is found
            }
        });
    }, 1000);  // Repeat every 1000 milliseconds (1 second)
    

    console.log('cur',cur);

    // populate data
    el.find('.proj-desc').html(proj_desc[cur]);
    el.find('.proj-date').html(proj_date[cur]);
    el.find('.proj-logo').attr('src', proj_logo[cur]);

    console.log('modal open 3');

    //browseUrlUpdate(proj_name[cur]);

    // tags
    let ptags = proj_tags[cur].split(',');
    let tags = '';

    jQuery(ptags).each(function (i, val) {
        if (val != '') {
            tags += '<a href="#" class="tag">' + val + '</a>';
        }
    })
    el.find('.tags').html(tags);

    console.log('modal open 4');

    // screens
    let pscreens = proj_screens[cur];
    let screens = '';
    let tot = pscreens.length;
    let screens_el = el.find('.project-screens');
    let projname ='';

    jQuery(pscreens).each(function (i, val) {
        screens += '<div class="module"><img src="' + val.url + '"></div>';
    })

    screens_el.data('total', tot).data('cur', 0);
    screens_el.find('.app-slider').html(screens).attr('style', '');
    screens_el.find('.app-slider').data('total', tot).data('cur', 0);
    updateSlideNav(screens_el);
    updateSwipe(screens_el.find('.app-slider'));
    if (tot < 2) { screens_el.find('.slide-arrows').hide(); } else { screens_el.find('.slide-arrows').show(); }

    console.log('modal open 5');

    // social
    el.find('.proj-twit').find('a').attr('href', proj_twitter[cur]);
    el.find('.proj-web').find('a').attr('href', proj_website[cur]);
    
    console.log('modal open 6');
    //ecosystem Browser url update 
    browseUrlUpdate(proj_name[cur]);
   
}*/

function openEcoDetail(id, type) {
    let cur = 0;
    let el = '';
    let prod_id;

    console.log('modal open..', id);
    console.log('modal open..', proj_desc);

    if (typeof id !== 'string') {
        console.error('ID is not a string. Converting to string...');
        id = String(id);  // Convert to string if it's not
    }

    // open new overlay
    if (type === 'open') {
        el = jQuery('.ecosystem-details').find('.project-overlay-module.active');
        jQuery('#project-overlay').data('id', id);
        console.log('log open', id);
    } else {
        el = jQuery('.ecosystem-details').find('.project-overlay-module.next');
        console.log('log else');
    }

    console.log('modal open 2', proj_id);

    // Check if prod_id is already an array
    if (Array.isArray(proj_id)) {
        prod_id = proj_id; // No conversion needed
        console.log('No conversion needed');
    } else {
        // If prod_id is not an array, convert it to an array
        prod_id = Object.values(proj_id);
        console.log('conversion needed');
    }

    // Use a timeout to ensure that `prod_id` is properly populated
    setTimeout(function() {
        jQuery.each(prod_id, function(i, val) {
            console.log('value loop');
            if (val === id) {
                cur = i;
                console.log('mil go', cur);
            }
        });

        console.log('cur', cur);

        // populate data
        if (cur >= 0) {
            el.find('.proj-desc').html(proj_desc[cur]);
            el.find('.proj-date').html(proj_date[cur]);
            el.find('.proj-logo').attr('src', proj_logo[cur]);

            console.log('modal open 3');

            //browseUrlUpdate(proj_name[cur]);

            // tags
            let ptags = proj_tags[cur].split(',');
            let tags = '';

            jQuery(ptags).each(function(i, val) {
                if (val !== '') {
                    tags += '<a href="#" class="tag">' + val + '</a>';
                }
            });
            el.find('.tags').html(tags);

            console.log('modal open 4');

            // screens
            let pscreens = proj_screens[cur];
            let screens = '';
            let tot = pscreens.length;
            let screens_el = el.find('.project-screens');

            jQuery(pscreens).each(function(i, val) {
                screens += '<div class="module"><img src="' + val.url + '"></div>';
            });

            screens_el.data('total', tot).data('cur', 0);
            screens_el.find('.app-slider').html(screens).attr('style', '');
            screens_el.find('.app-slider').data('total', tot).data('cur', 0);
            updateSlideNav(screens_el);
            updateSwipe(screens_el.find('.app-slider'));
            if (tot < 2) {
                screens_el.find('.slide-arrows').hide();
            } else {
                screens_el.find('.slide-arrows').show();
            }

            console.log('modal open 5');

            // social
            el.find('.proj-twit').find('a').attr('href', proj_twitter[cur]);
            el.find('.proj-web').find('a').attr('href', proj_website[cur]);

            console.log('modal open 6');
            //ecosystem Browser url update 
            browseUrlUpdate(proj_name[cur]);
        } else {
            console.error('No matching project found.');
        }
    }, 500); // Delay to ensure data is loaded

}


function browseUrlUpdate(proNmae){
    console.log('test url click');
    var cleanProjName = $.trim(proNmae).replace(/\s+/g, '-').toLowerCase();
    window.history.pushState({}, '', '/ecosystem/' + cleanProjName);
}

function changeProjectOverlay(id, dir) {
    let parent = jQuery('#project-overlay');
    jQuery('#project-overlay').data('id', id);

    // setup data for next slide
    openEcoDetail(id, 'change');

    // move off current screen
    let cur = jQuery('.project-overlay-module.active');
    gsap.fromTo(cur, { xPercent: 0 }, {
        duration: 1, xPercent: (-100 * dir), ease: baseInOut,
        onComplete: function () {
            cur.removeClass('active');
        }
    })

    // move on new screen
    let nxt = jQuery('.project-overlay-module.next');
    nxt.removeClass('next').addClass('active');
    gsap.fromTo(nxt, { xPercent: (100 * dir) }, {
        duration: 1, xPercent: 0, ease: baseInOut,
        onComplete: function () {
            // reset classes
            cur.removeClass('active').addClass('next');
        }
    })
}

if (jQuery('#project-overlay').length > 0) {
    setupProjectsNav();
    setupProjOverlayNav();
}

// - PAGE: EVENTS

// event data

let evPerPage = 15;
let evOffset = 0;

const event_title = [];
const event_type = [];
const event_date = [];
const event_city = [];
const event_country = [];
const event_link = [];

function getEventsData() {
    jQuery.ajax({
        url: baseurl + 'wp-admin/admin-ajax.php',

        type: 'GET',
        dataType: 'json',
        data: {
            'action': 'get_events'
        },
        success: function (response) {
            setupEvents(response);
        }
    });
}

function setupEvents(obj) {
    jQuery(obj).each(function (i, val) {
        event_title[i] = val.title;
        event_type[i] = val.event_type;
        event_date[i] = val.date;
        event_city[i] = val.city;
        event_country[i] = val.country;
        event_link[i] = val.link;
    })

    // build out first page
    buildEventGrid(evOffset, evPerPage);
    updatePag(jQuery('.events-grid'), 0, event_title.length, evPerPage);
}

function buildEventItem(i) {
    let item = createEventItem(event_title[i], event_type[i], event_date[i], event_city[i], event_country[i], event_link[i]);
    jQuery('.events-grid').append(item);
}

function buildEventGrid(offset, limit) {
    for (i = offset; i < (offset + limit); i++) {
        buildEventItem(i);
    }
}

function changePage(el, p) {
    let page = (p - 1);

    // return to top
    gsap.to(window, { duration: .75, scrollTo: { y: 0 }, ease: baseInOut });

    // fade out current grid
    gsap.to(el, {
        duration: .25, opacity: 0, ease: baseOut,
        onComplete: function () {

            // clear out grid
            el.html('');

            // build out new grid
            let os = page * evPerPage;
            buildEventGrid(os, evPerPage);

            // update pagination
            updatePag(el, page, event_title.length, evPerPage);

            // fade on new grid
            gsap.to(el, { duration: .5, opacity: 1, ease: 'none' })
        }
    })
}


// category select

jQuery('.filter-wrap.events').find('.filter-options').find('a').click(function () {

    let id = jQuery(this).data('id');
    changeEventsCat(id);

    updateEventsFilter(jQuery('.filter-wrap.events'), id);
    return true;
})

function changeEventsCat(id) {
    let type = id;
    // close filter
    jQuery('.filter-wrap.events').find('.filter-options').find('li').removeClass('selected');
    closeFilter(jQuery('.filter-wrap.events').find('.filter-set'));

    // hide pagination
    jQuery('.news-pagination').hide();

    // fade out current grid
    gsap.to(jQuery('.events-grid'), {
        duration: .25, opacity: 0, ease: baseOut,
        onComplete: function () {

            // clear out grid
            jQuery('.events-grid').html('');

            // reset to full grid
            if (id == 'All') {
                buildEventGrid(evOffset, evPerPage);
                updatePag(jQuery('.events-grid'), 0, event_title.length, evPerPage);

                // show pagination
                jQuery('.news-pagination').show();
            }

            // build out new grid for category
            else {
                jQuery(event_type).each(function (i, val) {
                    if (val == id) {
                        buildEventItem(i);
                    }
                })
            }

            // fade on new grid
            gsap.to(jQuery('.events-grid'), { duration: .5, opacity: 1, ease: 'none' })
        }
    })
}

function updateEventsFilter(el, id) {
    el.find('.show-cat').text(id);
    el.find('.filter-options').find('li').each(function () {
        jQuery(this).removeClass('selected');

        // mark active
        if (jQuery(this).find('a').data('id') == id) {
            jQuery(this).addClass('selected');
        }
    })
}

// - PAGE: BLOG

// search box

jQuery('#searchinput').focus(function () {
    jQuery(this).parents('.search-wrap').addClass('focus');
})
jQuery('#searchinput').blur(function () {
    jQuery(this).parents('.search-wrap').removeClass('focus');
})

jQuery('.search-btn.mob').click(function () {
    if (!jQuery(this).hasClass('open')) {
        jQuery(this).addClass('open');
        jQuery('#blog-landing').addClass('search-open');
        gsap.fromTo(jQuery('.search-wrap'), { 'display': 'block', opacity: 0 }, { duration: .5, opacity: 1, ease: 'none' })
    } else {
        jQuery(this).removeClass('open');
        jQuery('#blog-landing').removeClass('search-open');
        gsap.to(jQuery('.search-wrap'), { duration: .3, opacity: 0, 'display': 'none' })
    }
    return false;
})

// format popular searches

if (isPost) {
    let psData = '<div class="popular-search"><div class="inner"><h2>Popular Searches</h2>';
    jQuery('#article-body').find('strong').each(function () {
        if (jQuery(this).text() == 'Popular Searches') {
            let ref = jQuery(this).parents('h3');
            let searches = jQuery(ref).next('p');
            jQuery(ref).after(psData + '<p>' + searches.html() + '</p></div></div>');
            jQuery(ref).remove();
            jQuery(searches).remove();
        }
    })
}

// set pagination on page load

function setPag() {
    let el = jQuery('.news-pagination');
    let marker = jQuery(el).find('.marker');
    let active = jQuery(el).find('.active');
    if (active.length > 0) {
        let xpos = active.position().left;
        gsap.to(marker, { duration: .5, x: xpos, ease: baseOut })
    }
}
if (jQuery('.news-pagination').length > 0) {
    setPag();
}
// - ANIMATION: ACTIVATION

function openAnim(el) {
    // home buckets
    if(!isHome){
        if (jQuery(el).attr('id') == 'home-solve') { openHomeBuckets(el); }
        if (jQuery(el).hasClass('ctablock')) { openCtaBlocks(el); }
    }


    // drop mods
    if (jQuery(el).hasClass('dropmod')) { openDropMods(el); }

    // big headline
    if (jQuery(el).hasClass('big-hl')) { openBigHeader(el); }
}

// - ANIMATION: GLOBAL

// split headline words
Splitting();

// reuse
if(!isHome){
gsap.set(jQuery('.h-open').find('.word'), { opacity: 0, y: -20 })
gsap.set(jQuery('.h-open.blk'), { opacity: 0 })
gsap.set(jQuery('.has-open.has-shape').find('.img-shape'), { opacity: 0, x: 50 })
}

function openHeader(el) {
    let sDel = .5;
    let hDel = .25;
    let lastDel = 0;

    if(!isHome){
        jQuery(el).find('.h-open').each(function (i) {

            if (jQuery(this).data('splitting')) {
                gsap.to(jQuery(this).find('.word'), { duration: 1, delay: (i * hDel), opacity: 1, y: 0, rotation: 0, stagger: { amount: .5 }, ease: baseOut })
            }
            if (jQuery(this).hasClass('drop')) {
                gsap.to(jQuery(this).find('.word'), { duration: 1, delay: .4 + (i * hDel), opacity: 1, y: 0, rotation: 0, stagger: { amount: .3 }, ease: baseOut })
            }
            if (jQuery(this).hasClass('blk')) {
                if (jQuery(this).hasClass('fast')) { sDel = 0; }
                gsap.to(jQuery(this), { duration: .3, delay: sDel + (i * hDel), opacity: 1, ease: 'none' })
            }
            lastDel = (i * hDel);
        })
    }

    // hero image slide in
    if (jQuery(el).hasClass('has-shape')) {
        gsap.to(jQuery(el).find('.img-shape'), { duration: .75, delay: lastDel, x: 0, opacity: 1, ease: baseOut })
    }
}


// bucket CTA blocks

// prep for open
jQuery('.has-open.ctablock').each(function () {

    if(!isHome){

        let el = jQuery(this).find('.anim');
        gsap.set(el.find('.bucket-img'), { y: -200, opacity: 0 })
        gsap.set(el.find('.head-anim, .bot'), { opacity: 0 })

        // special animation for testnet
        if (jQuery(this).attr('id') == 'dev-testnet') {
            gsap.set(jQuery(this).find('.connect-line'), { clipPath: 'inset(0% 100% 0% 0%)' })
        }

    }
})

function openCtaBlocks(el) {

    let stag = .5;
    jQuery(el).find('.anim').each(function (i) {
        gsap.fromTo(jQuery(this).find('.head-anim'), { y: -200 }, { delay: (i * stag), duration: 1, opacity: 1, y: 0, ease: bounceOutLt })
        gsap.to(jQuery(this).find('.bucket-img'), {
            delay: (i * stag) + .2, duration: 1, y: 0, opacity: 1, ease: bounceOut, onCompleteParams: [jQuery(this).find('.bucket-img')], onComplete: function (t) {
                t.css('transform', '');
            }
        })
        gsap.fromTo(jQuery(this).find('.bot'), { y: 20, opacity: 0 }, { delay: (i * stag) + .3, duration: .75, opacity: 1, y: 0, ease: baseOut })
    })

    // special animation for final testnet
    if (jQuery(el).attr('id') == 'dev-testnet') {
        gsap.to(jQuery(el).find('.bucket[data-num="1"]').find('.connect-line'), { delay: stag - .25, duration: .75, clipPath: 'inset(0% 0% 0% 0%)', ease: 'quad.inOut' })
        gsap.to(jQuery(el).find('.bucket[data-num="2"]').find('.connect-line'), { delay: stag * 2 - .25, duration: .75, clipPath: 'inset(0% 0% 0% 0%)', ease: 'quad.inOut' })
    }
}

// bucket drop module

// prep for open
jQuery('.has-open.dropmod').each(function () {
    let el = jQuery(this).find('.bucket');
    gsap.set(el, { y: -100, opacity: 0 })
})

function openDropMods(el) {
    let stag = .2;
    jQuery(el).find('.anim').each(function (i) {
        gsap.fromTo(jQuery(this), { y: -100 }, { delay: (i * stag), duration: 1, opacity: 1, y: 0, ease: bounceOutLt })
    })
}


// big headline 

// prep for open
jQuery('.big-hl-wrap').each(function () {
    let el = jQuery(this).parents('header');
    gsap.set(el.find('g:not(.illus):not(.outer)'), { opacity: 0, x: 50, y: -50 })
    gsap.set(el.find('g.top'), { x: 0, y: -100 })
    gsap.set(el.find('.bot'), { x: 0, y: 10, opacity: 0 })
    gsap.set(el.find('.illus'), { y: 50, opacity: 0 })
})

function openBigHeader(el) {
    let trg = jQuery(el).find('.big-hl-wrap');
    gsap.to(jQuery(trg).find('g:not(.illus):not(.outer)'), { duration: 1.25, stagger: { amount: 2 }, opacity: 1, y: 0, x: 0, ease: bounceOut })

    // special for liberty
    if (jQuery(el).attr('id') == 'dev-liberty') {
        gsap.to(jQuery(el).find('.illus'), { delay: 1, duration: .5, y: 0, opacity: 1, ease: baseOut })
        gsap.to(jQuery(el).find('.bot'), { delay: 2, duration: .5, y: 0, opacity: 1, ease: baseOut })
    }
}
// - ANIMATION: PARALLAX

const plax_els = {}

jQuery('.plax-grp').each(function (i) {

    // build timeline for each section
    let startPos = jQuery(this).data('plax-st')
    plax_els['el' + i] = gsap.timeline({

        scrollTrigger: {
            trigger: jQuery(this),
            start: startPos,
            end: "bottom top",
            scrub: true
        }
    })

    // assign each moving element
    jQuery(this).find('.has-plax').each(function () {
        let depth = jQuery(this).data('depth');
        let amt = Number(jQuery(this).parents('.plax-grp').data('plax-mov'));
        plax_els['el' + i].to(jQuery(this), { y: amt * depth, ease: "none" }, 0)
    })
})

// - ANIMATION: PAGE CUSTOM
let curEl;

// HOME: intro buckets

// prep for open
if (winW > 768 ) {
    jQuery('#home-buckets').find('.bucket').each(function (i) {
        let totW = jQuery(this).parents('.buckets').outerWidth()
        let bW = Number(jQuery(this).outerWidth() * jQuery(this).parents('.buckets').find('.bucket').length)
        let mar = Number((totW - bW) / 2);
        let stX = 0;

        // left card
        if (i == 0) {
            stX = jQuery(this).outerWidth() + mar;
        }

        // right card
        if (i == 2) {
            stX = -(jQuery(this).outerWidth() + mar);
        }

        // set order and position
        jQuery(this).css('z-index', (3 - i));
        gsap.set(jQuery(this), { x: stX, opacity: 0 })
    })

    let bDel = .1;
    let sprDel = .4;
    let bRots = [-4, 0, 4];
    let bXpos = [-150, 0, 150];
    let bYpos = [20, 0, 20];

    var bucket_tl = gsap.timeline().pause();
        jQuery('#home-buckets').find('.bucket').each(function (i) {

            // fan into place
            bucket_tl.to(jQuery(this), { duration: 1, startAt: { y: 100 }, opacity: 1, x: '+=' + bXpos[i], y: bYpos[i], rotation: bRots[i], ease: bounceOut }, (i) * bDel)
    
            // spread out
            bucket_tl.to(jQuery(this), { duration: 1.25, x: 0, y: 0, rotation: 0, ease: 'elastic.inOut(1.5,2)' }, sprDel)
    
            // remove card bg
            bucket_tl.to(jQuery(this).find('.card-wrap'), { duration: .75, 'backgroundColor': 'transparent', ease: 'none' }, sprDel + 1)
    
        })
}

function openHomeBuckets(el) {
    if (winW > 768) {

        setTimeout(function () {
            gsap.to(bucket_tl, { duration: 2, progress: 1, ease: 'none' })
        }, 200)
    }
}

jQuery(window).on('load', function () {
    jQuery(window).resize();
    loaded = true;

    // size retina images
    if (jQuery('.retina, .svg-sized').length > 0) {
        sizeRetina();
    }

    // init after load events
    initPage();

    // // start scroll events
    initScrollEvents();

    // ready for page open
    gsap.to('#loader', {
        delay: 0.05, duration: .4, yPercent: 100, ease: 'expo.out',
        onComplete: function () {
            unfreezePage();
            jQuery('#loader').hide();
        },
    });

    // open animation if home
    if (isHome) {
        homeIntro();
    }
});


function shardeum_delay_function(){
    jQuery(window).resize(); 
    loaded = true;

    // size retina images
    if (jQuery('.retina, .svg-sized').length > 0) {
        sizeRetina();
    }

    // init after load events
    initPage();

    initScrollEvents( );

    // ready for page open
    gsap.to('#loader', {
        delay: 0.05, duration: .4, yPercent: 100, ease: 'expo.out',
        onComplete: function () {
            unfreezePage();
            jQuery('#loader').hide();
        },
    });

    // open animation if home
    if (isHome) {
        homeIntro();
    }
}

    if(isHome){
        // shardeum_delay_function();
    }
});

// jQuery(document).ready(function(){
//     updatePaginationLinks();
// });

// Function to update the <link> tags
function updatePaginationLinks() {

    var activeLink = jQuery('.news-pagination .active');

    if (activeLink.length) { // Check if activeLink exists
        var prevLink = activeLink.prev('li').find('a').attr('href') || '';
        var nextLink = activeLink.next('li').find('a').attr('href') || '';

        // If prevLink is not found but nextLink exists, set prevLink to currentLink
        if (!prevLink && nextLink) {
            prevLink = siteUrl + '/blog/page/1/';
        }
        
        jQuery('link[rel="prev"]').attr('href', prevLink);
        jQuery('link[rel="next"]').attr('href', nextLink);
    } else {
   
        // If activeLink doesn't exist, set default values using dynamic site URL
        var defaultPrevLink = siteUrl + '/blog/page/1/';
        var defaultNextLink = siteUrl + '/blog/page/2/';
        
        jQuery('link[rel="prev"]').attr('href', defaultPrevLink);
        jQuery('link[rel="next"]').attr('href', defaultNextLink);
    }
}
