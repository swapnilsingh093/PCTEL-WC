// console.log('%cΔRCHER', 'background: #14548A; color: #ffffff; border-left: 5px solid #14548A; border-right: 5px solid #14548A; font-size: 15px;', 'http://archerinteractive.com');

/*
* >>========================================>
* Get Viewport Width
* >>========================================>
*/

var viewportWidth;

$(window).on('load resize', function(){
    viewportWidth = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;
}).trigger('resize');

/*
* >>========================================>
* Detect IE
* >>========================================>
*/

if (/MSIE 9/i.test(navigator.userAgent) || /rv:11.0/i.test(navigator.userAgent) || /MSIE 10/i.test(navigator.userAgent) || /Edge\/\d./i.test(navigator.userAgent)) {
    $('body').addClass('is-msft');
}

if(navigator.userAgent.indexOf('MSIE')!==-1 || navigator.appVersion.indexOf('Trident/') > -1){
    $('body').addClass('is-old-ie');
}

/*
* >>========================================>
* On Window Load
* >>========================================>
*/


if ($('body').hasClass('antenna_products-template-default')) {
    $('body').addClass('page-loaded');
} else {
    $(window).on('load', function () {
        $('body').addClass('page-loaded');
    });
}

/*
* >>========================================>
* Primary Menu
* >>========================================>
*/

$('#primary-navigation li.menu-item-has-children > a').append('<button class="arrow"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 253.25 442.84" overflow="visible"><path d="M23.33 3.53l-19.8 19.8c-4.7 4.7-4.7 12.3 0 17l180.7 181.1L3.52 402.52c-4.7 4.7-4.7 12.3 0 17l19.8 19.8c4.7 4.7 12.3 4.7 17 0l209.4-209.4c4.7-4.7 4.7-12.3 0-17L40.33 3.52c-4.69-4.69-12.29-4.69-17 .01z" /></svg></button>');

var lastScrollTop = 0,
    stickyHeaderRange = false,
    stickyHeaderActive = false,
    scrollUp = false;

function stickyHeaderControl(){

    // Detect scroll direction

    var st = $(this).scrollTop();
    
    if (st > lastScrollTop){
        if(scrollUp == true){
            scrollUp = false;
        }
    }else{
        if(scrollUp == false){
            scrollUp = true;
        }
    }

    lastScrollTop = st;

    // Detect Scroll Postition Properties

    if($(window).scrollTop() > $('#main-header').outerHeight()){
        if(stickyHeaderActive == false){
            stickyHeaderActive = true;
        }
        
        if($(window).scrollTop() > $(window).height()){
            if(stickyHeaderRange == false){
                stickyHeaderRange = true;
            }
        }else if($(window).scrollTop() > 350){
            if(stickyHeaderRange == true){
                stickyHeaderRange = true;
            }
        }else{
            if(stickyHeaderRange == true){
                stickyHeaderRange = false;
            }
        }
    }else{
        if(stickyHeaderActive == true){
            stickyHeaderActive = false;
        }
    }

    // Change Sticky Header State

    if(stickyHeaderRange == true) {
        $('body').addClass('sticky-header-range');
    }else{
        $('body').removeClass('sticky-header-range');
    }

    if(scrollUp == true && $(window).scrollTop() > $('#main-header').outerHeight()){
        $('body').addClass('sticky-header-active');
    }else{
        $('body').removeClass('sticky-header-active');
    }

    if(stickyHeaderActive == true){
        $('body').addClass('has-sticky-header');
    }else{
        $('body').removeClass('has-sticky-header');
    }
}

$(window).on('scroll load', stickyHeaderControl);

/*
* >>========================================>
* Primary Menu Desktop Dropdowns
* >>========================================>
*/

function dropDownActive(){
    $('body').addClass('drop-down-active');

    var $dropDown = $(this).find('.drop-down');

    if(viewportWidth > 1023){
        var $dropContent = $dropDown.find('.container'),
            $subMenuList = $dropContent.find('.sub-menu > ul'),
            array1 = [];
    
        $subMenuList.each(function(){
            array1.push($(this).outerHeight())
        })
    
        var dropHeight = Math.max.apply(this, array1);
    
        $subMenuList.parent().add($dropContent).height(dropHeight);

        $dropDown.find('> .container > .sub-menu > ul > li:first-child.menu-item-has-children').first().addClass('menu-enabled');
    }
}

$('#primary-navigation > ul > li.menu-item-has-children').on('mouseenter', dropDownActive);

function dropDownDeactivate(){
    $('body').removeClass('drop-down-active');
    $(this).find('.menu-enabled').removeClass('menu-enabled');
}

$('#primary-navigation > ul > li.menu-item-has-children').on('mouseleave', dropDownDeactivate);

/*
* >>========================================>
* Primary Menu Desktop Sub Menus
* >>========================================>
*/

var timeOut = 300;

function detectMousePresence(){
    var $trigger = $(this),
        menuTimer,
        mouseOutside = true,
        mouseInside = false;

    $(document).on('mousemove', mouseDetection);

    function mouseDetection(){
        
        // console.log('TEST')

        if($trigger.is(":hover")){
            if(!mouseInside){
                mouseInside = true;
                mouseOutside = false;
                
                clearTimeout(menuTimer);

                menuTimer = setTimeout(function(){
                    if(!$trigger.hasClass('menu-enabled')){
                        showMenu($trigger);
                    }
                }, timeOut);
            }
        }else{
            if(!mouseOutside){
                
                mouseOutside = true;
                mouseInside = false;

                clearTimeout(menuTimer);

                menuTimer = setTimeout(function(){
                    $(document).off('mousemove', mouseDetection);
                }, timeOut);
            }
        }
    };
}

function showMenu($parent){
    $parent.closest('ul').find('.menu-enabled').removeClass('menu-enabled');
    $parent.addClass('menu-enabled');
}

$('#primary-navigation .drop-down li').on('mouseenter', detectMousePresence);

/*
* >>========================================>
* Mobile Menu
* >>========================================>
*/

var mobileMenuActive = false;

$('#mobile-menu-trigger').on('click', function(){
    $('body').removeClass('search-toolbar-active').toggleClass('mobile-menu-active');
    if(!mobileMenuActive){
        mobileMenuActive = true;
    }else{
        mobileMenuActive = false;
    }

    if(searchExpanded){
        closeSearchToolbar();
    }

    resetMobileMenu()
});

$('#main-menu').on('click', 'li.menu-item-has-children', function(){
    if(viewportWidth < 1024){
        event.preventDefault();
        var $link = $(this).find('>a').clone().wrap('<div class="menu-title" />');

        $link.find('button').remove();

        console.log($link.html());

        $(this).closest('li.menu-item-has-children').find('.sub-menu:first').each(function(){
            var $subMenu = $(this);
            var $subMenuClone = $subMenu.clone();
            $subMenuClone.appendTo('#main-menu').wrap('<div class="main-menu-content clone" />').wrap('<nav />').prepend($link).prepend('<button class="back"><div class="icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 664 436.7"><path d="M257.55 407.45l-22.2 22.2c-9.4 9.4-24.6 9.4-33.9 0L7.05 235.35c-9.4-9.4-9.4-24.6 0-33.9l194.4-194.4c9.4-9.4 24.6-9.4 33.9 0l22.2 22.2c9.5 9.5 9.3 25-.4 34.3l-120.5 114.8H640c13.3 0 24 10.7 24 24v32c0 13.3-10.7 24-24 24H136.65l120.5 114.8c9.8 9.3 10 24.8.4 34.3z"/></svg></div><div class="label backen">Back</div><div class="label backes">atrás</div><div class="label backch">背部</div></button>')
        })

        TweenMax.to("#main-menu", .3, {x:"-=100%", ease:Power1.easeInOut});
    }
})

$('#main-menu').on('click', '.back', function(){
    var $button = $(this);
    TweenMax.to("#main-menu", .3, {x:"+=100%", ease:Power1.easeInOut, onComplete: function(){
        $button.closest('.main-menu-content.clone').remove();
    }});
})

function resetMobileMenu(){
    if(!mobileMenuActive){
        $('.main-menu-content.clone').remove();
        TweenMax.set("#main-menu", {x:"0%"});
    }
}

/*
* >>========================================>
* Search Toolbar
* >>========================================>
*/

var searchExpanded = false;

$('#header-search-trigger').on('click', function(){
    $('body').removeClass('mobile-menu-active');

    if(!searchExpanded){
        expandSearchToolbar();
    }else{
        closeSearchToolbar();
    }
});

$('#close-search-toolbar').on('click', closeSearchToolbar);

function expandSearchToolbar(){
    var toolbarHeight = $('#search-toolbar .container').outerHeight();
    $('body').addClass('search-toolbar-active');
    searchExpanded = true;

    TweenMax.to("#search-toolbar", .5, {height: toolbarHeight, ease:Power3.easeInOut, onComplete: function(){
        $('#search-toolbar').addClass('expanded');
        $('#search-toolbar input[type="search"').focus();
    }});
}

function closeSearchToolbar(){
    $('#search-toolbar').removeClass('expanded');
    $('body').removeClass('search-toolbar-active');
    closeSearchToolbar
    searchExpanded = false;

    var toolbarHeight = $('#search-toolbar').outerHeight();

    TweenMax.fromTo("#search-toolbar", .5, {height: toolbarHeight}, {height: 0, ease:Power3.easeInOut});
}

/*
* >>========================================>
* Hover Grid
* >>========================================>
*/

$('.hover-grid').each(function(){
    var count = $(this).find('.items a').length;

    if(count % 2 != 0) {
        $(this).find('.items').addClass('odd')
    }else{
        $(this).find('.items').addClass('even')
    }
})

/*
* >>========================================>
* Expandable Video
* >>========================================>
*/

$('.expandable-video .play button').on('click', function(){
    var $parent = $(this).closest('.expandable-video'),
        $main_video = $parent.find('.video video').get(0),
        $overlay_video = $parent.find('.overlay video').get(0);
    
    $parent.addClass('active');
    $main_video.play(0);

     if($parent.hasClass('active')){
        $overlay_video.pause(0);
     }

});

$('.expandable-video .close').on('click', function(){
    var $parent = $(this).closest('.expandable-video'),
        $main_video = $parent.find('.video video').get(0),
        $overlay_video = $parent.find('.overlay video').get(0);

    $parent.removeClass('active');
    $main_video.pause();
    $overlay_video.play(0);

    setTimeout(function(){
        $main_video.pause(0);
        $main_video.currentTime = 0;
    }, 500)
});

$(window).on('load', function(){
    $('.no-touchevents .expandable-video .play .label').each(function(){
        var labelWidth = Math.round($(this).outerWidth()),
            $label = $(this),
            $video = $label.closest('.expandable-video');
    
        $(this).width(0);
        
        $video.on('mouseenter', function(){
            $label.width(labelWidth);
        });
    
        $video.on('mouseleave', function(){
            $label.width(0);
        });
    })
})

function loadSlider($el){
    var $carousel = $el;

    $carousel.flickity({
        pageDots: false,
        prevNextButtons: false,
        cellAlign: 'left',
        watchCSS: true
    });

    $carousel.next().find('.previous').click(function(){
        $carousel.flickity('previous');
    });
    
    $carousel.next().find('.next').click(function(){
        $carousel.flickity('next');
    });

    $(window).on('load resize', function(){
        var margin = (viewportWidth - $('main section .container').width()) / 2,
            sliderWidth = 0;

        $carousel.find('.flickity-slider').css('margin-left', margin + 'px');

        $carousel.find('.flickity-slider > *').each(function(){
            sliderWidth += $(this).outerWidth() + 32;
            console.log(sliderWidth);
        })

        var containerWidth = $carousel.parent().find('.container').outerWidth();
        var sideMargin = (viewportWidth - containerWidth) / 2;

        if(sliderWidth > (viewportWidth - sideMargin - 20)){
            $carousel.addClass('has-slider-controls');
        }else{
            $carousel.removeClass('has-slider-controls');
        }
    }).trigger('resize')

    $carousel.on( 'change.flickity', function( event, index ) {
        $(this).addClass('slider-changed')
    });
}

/*
* >>========================================>
* Full Width Comparison Slider
* >>========================================>
*/

$('.comparison-item input').on('click', comparison);

$(window).on('load', function(){
    $('.comparison-item input[type=checkbox]').prop("checked", false);
})


function comparison(){
    var $item = $(this).closest('.comparison-item'),
        $slider = $item.closest('.full-width-comparison-slider').parent(),
        $compareBtn = $slider.find('.compare-menu');
        title = $item.find('h3').html(),
        $input = $item.find('input'),
        id = $input.attr('id');
    
    if($('.full-width-comparison-slider input:checked').length >= 1) {
        $('body').addClass('compare-menu-active');
    }else{
        $('body').removeClass('compare-menu-active');
    }

    if($('.full-width-comparison-slider input:checked').length >= 2) {
        $('body').addClass('compare-menu-button-active');
    }else{
        $('body').removeClass('compare-menu-button-active');
    }

    if($input.is(':checked')){
        $('.compare-menu .products').append('<div>' + title + '<button data-id="' + id +'"><svg xmlns="http://www.w3.org/2000/svg" overflow="visible" viewBox="0 0 10.8 10.8"><path d="M4 5.4l-4-4L1.4 0l4 4 4-4 1.4 1.4-4 4 4 4-1.4 1.4-4-4-4 4L0 9.4l4-4z"/></svg></button></div>')
    }else{
        $('button[data-id="' + id + '"]').parent().remove();
    }
}

$('.compare-menu .products').on('click', 'button', function(){
    var $button = $(this),
        $input = $('#' + $button.data('id')),
        index = $input.closest('.compair-link').index();

    $input.prop('checked', false);
    $button.parent().remove();

    if($('.full-width-comparison-slider input:checked').length == 0) {
        $('body').removeClass('compare-menu-active');
    }

    console.log(index);

    $(".pc-" + index).hide();
});

$('.compare-menu .clear').on('click', function(){
    $('.compare-menu .products button').trigger('click');
});

/*
* >>========================================>
* Hover Grid
* >>========================================>
*/


$('main section, #prefooter').each(function(){
    var $element = $(this),
        // math = $(window).height() + ($element.outerHeight() * .25),
        math = $(window).height() - 200;

    $(window).on('scroll resize', function(){
        if($(window).scrollTop() > ($element.offset().top - math)){
            $element.addClass('animate-in')
        }else{
            $element.removeClass('animate-in')
        }
    });

    $(window).on('load', function(){
        if($(window).scrollTop() > ($element.offset().top - $(window).height())){
            $element.addClass('animate-in')
        }
    });
})

/*
* >>========================================>
* Add YouTube Wrapper
* >>========================================>
*/

$('iframe[src*="youtube"]').wrap('<div class="embed-container" />');

/*
* >>========================================>
* Elegant Card Hover
* >>========================================>
*/

$('.full-width-card-slider').each(function(){
    $(this).addClass('animation-complete');
}, 3000)

var cardHeightReset;

$('.cta-card .hidden-content').each(function(){
    
    var $card = $(this).closest('.cta-card');

    $card.on('mouseenter mouseleave', function(){

        var previousHeight = $card.outerHeight(),
            newHeight = 2;
        
        clearTimeout(cardHeightReset)
        
        $card.toggleClass('active');
        
        $card.find('> *').each(function(){
            newHeight += $(this).outerHeight();
        })

        if($card.hasClass('active')){
            $card.find('.hidden-content').css('opacity', 1);
        }else{
            $card.find('.hidden-content').css('opacity', 0);   
        }

        TweenMax.fromTo($card, .2, {height: previousHeight}, {height: newHeight, ease:Power3.easeInOut, onComplete:function(){
            cardHeightReset = setTimeout(function(){
                $card.css('height', '');
            }, 300)
        }});
    });
});

/*
* >>========================================>
* Add Animated Underline to Links
* >>========================================>
*/

$('main p a:not([class]), main ul:not(.post-listing) li a:not([class])').addClass('is-animated').wrapInner('<span class="animated-underline">');

/*
* >>========================================>
* Global Modal Functionality
* >>========================================>
*/

function openModal(e){
    e.preventDefault();
    var $modal = $('#' + $(this).data('modal'));
    $('body').addClass('modal-active');
    $modal.addClass('active');
    $(window).on('resize', modalOverflowCheck).trigger('resize');
}

function closeModal(){
    var $modal = $('.modal.active');
    $modal.removeClass('active');
    $('body').removeClass('modal-active');
    $(window).off('resize', modalOverflowCheck);
}

function modalOverflowCheck(){
    if($('.modal.active .window').outerHeight() + 40 > $(window).height()){
        $('body').addClass('modal-overflow');
    }else{
        $('body').removeClass('modal-overflow');
    }
}


$('.close-modal').on('click', closeModal);

$('*[data-modal]').on('click', openModal)

/*
* >>========================================>
* Table Jawn
* >>========================================>
*/

$.fn.tableJawn = function(){
    var $table = $(this);
    
    function tableWrap(){
        if($table.width() > $table.parent().width()){
            if(!$table.hasClass('has-scrollbar')){
                $table.addClass('has-scrollbar');
                $table.wrap('<div class="mobile-table" />');
                $table.parent().after('<div class="table-instructions">Scroll to view entire table</div>');
                $table.parent().before('<div class="table-instructions first">Scroll to view entire table</div>');
            }
        }else{
            if($table.hasClass('has-scrollbar')){
                $table.removeClass('has-scrollbar');
                $table.parent().next().remove();
                if($table.parent().is('.mobile-table')){
                    $table.unwrap();
                }
            }
        }
    }

    $(window).on('resize load', tableWrap);

};

$('table').each(function(){
    $(this).tableJawn();
});

/*
* >>========================================>
* Hash Jump
* >>========================================>
*/

//$("a[href*='#']").on('click', function(event){
//    if(window.location.hash != ''){
//        var hash = url.substring(url.indexOf('#'));
//        var $element = $(hash);
//        
//        if (/#/.test(this.href) && $element.length) {  
//            var url = $(this).attr('href');
//            
//            if(history.pushState) {
//                history.pushState(null, null, hash);
//            }
//            
//            event.preventDefault();
//            hashJump($element);
//            $('body').removeClass('menu-active');
//        }
//    }
//});

$(window).on('load', function(){
    if(window.location.hash) {
        if($(window.location.hash).length) {
            window.scrollTo(0, 0);
            
            setTimeout(function(){
                hashJump($(window.location.hash));
            }, 150)
        }
    }
})

function hashJump($target){
    TweenMax.to('html,body', .6, {scrollTop: $target.offset().top, ease:Power3.easeInOut}); 
}

/*
* >>========================================>
* Resource Item Hover
* >>========================================>
*/

if($('.resource-item').length){
    var resourceIndex = 0;
}

$('.resource-item').on('mouseenter', function(){
    resourceIndex++;
    $(this).css('z-index', resourceIndex);
})

/*
* >>========================================>
* Expandable Item
* >>========================================>
*/

$('.expandable-item .expandable-trigger').on('click', expandableItem);

function expandableItem($element){
    if(event != undefined && event.type == 'click') {
        $('.expandable-item').not($(this).closest('.expandable-item')).removeClass('active');
	$('.expandable-content').not($(this).closest('.expandable-item')).removeClass('expanded');
        $item = $(this).closest('.expandable-item');
    }else{
        $item = $element;
    }
    
    $content = $item.find('.expandable-content'),
    content_height = $content.find('> div').outerHeight();

    $item.toggleClass('active');

    if($item.hasClass('active')){
        TweenMax.fromTo($content, .3, {height:0}, {height: content_height, ease:Power1.easeInOut, onComplete:function(){
            $content.attr('style', '').addClass('expanded');
        }});
    }else{
        $content.removeClass('expanded');
        TweenMax.fromTo($content, .3, {height: content_height}, {height: 0, ease:Power3.easeInOut});
    }
}

/*
* >>========================================>
* Toggle
* >>========================================>
*/

$('*[data-toggle]').on('click', function(){
    var $section = $('#' + $(this).data('toggle'));
    $(this).add($section).toggleClass('active');
})

/*
* >>========================================>
* Scroll Arrow
* >>========================================>
*/

$('.scroll-arrow').on('click', scrollToNext);

function scrollToNext(){
    var $target = $(this).closest('section').next(),
        offset;

    if(viewportWidth < 1024) {
        offset = $('#main-header').height();
    }else{
        offset = 0;
    }

    TweenMax.to('html,body', .6, {scrollTop: $target.offset().top - offset, ease:Power3.easeInOut});    
}

/*
* >>========================================>
* Tabbings
* >>========================================>
*/
if( $(".tabbing-wrap").length) {
        $(document).on('click','.tab-nav a',function(e){
            e.preventDefault();
            $(this).parents(".tabbing-wrap").find(".tab-nav li").removeClass("active");
            $(this).parent().addClass("active");            
            $(this).parent().siblings().removeClass("active");
            var tab = $(this).attr("href");
            $(this).parents(".tabbing-wrap").find(".tabContainer").find(".tabContent").not(tab).css("display", "none");
            $(tab).fadeIn();            
        });
    if (!$(".tab-nav li.active").length){ 
        $(".tab-nav").each(function(){
        $(this).children("li:first-child").find("a").trigger("click");  
        });
    }  
}
if( $(".sub-tabbing-wrap").length) {
        $(document).on('click','.sub-nav a',function(e){
            e.preventDefault();
            $(this).parents(".sub-tabbing-wrap").find(".tab-nav li").removeClass("active");
            $(this).parent().addClass("active");            
            $(this).parent().siblings().removeClass("active");
            var tab = $(this).attr("href");
            $(this).parents(".sub-tabbing-wrap").find(".tabContainer").find(".subtabContent").not(tab).css("display", "none");
            $(tab).fadeIn();            
        });
    if (!$(".sub-nav li.active").length){     
        $(".sub-nav").each(function(){
        $(this).children("li:first-child").find("a").trigger("click");  
        });
    }     
}


var btn = $('#scroll-top-button');

$(window).scroll(function() {
  if ($(window).scrollTop() > 300) {
    btn.addClass('show');
  } else {
    btn.removeClass('show');
  }
});

btn.on('click', function(e) {
  e.preventDefault();
  $('html, body').animate({scrollTop:0}, '300');
});

if(viewportWidth < 1024) {
    if($('#antennafilter').length) {
        $('#antennafilter').click();
    }    
}

/*-------------------------------------
    Home Loader
    -------------------------------------*/

    if($('div.loading').length){
        setTimeout(function(){
            //$('header.page.w-image').addClass('loaded')
            TweenMax.fromTo($('.loading'), .75, {height:$(window).height()}, {height: 0, ease:Power3.easeInOut});
        }, 2500);
    };

function read_more() {
var readmore = $('.read_more');
var comment = $('.review_comment .review_comment_inner').text();

//goes through each index of the array of 'review_comment p'
$('.review_comment .review_comment_inner').each(function(i){
  //calculates height of comment variable
  var commentheight = $(this).height();
  //calculates scroll height of comment on each div
  var scrollcommentheight =  $('.review_comment .review_comment_inner')[i].scrollHeight;
  console.log("This is the comment height" + ' - ' + commentheight);
  console.log("This is the scroll height" + ' - ' + scrollcommentheight);
//if comment height is same as scroll height then hide read more button
  if (commentheight == scrollcommentheight){
    $(this).siblings(readmore).hide();
  }
//otherwise read more button shows
  else {
    $(this).siblings(readmore).text("Read More");
  }
});


  readmore.on('click', function() {
    var $this = $(this);
    event.preventDefault();
    
    $this.siblings('.review_comment .review_comment_inner').toggleClass('active');

    if ($this.siblings('.review_comment .review_comment_inner').text().length < 230) {
      $this.text("Read More");
    }
    if ($('.review_comment .review_comment_inner').hasClass('active')) {
      $this.text("Read Less");
      // $(".review_comment a").hide();
    } else {
      $this.text("Read More");
    }
  });
};

$(function() {
  //Calling function after Page Load
  read_more();
});



// Tabbing JS

$(document).ready(function(){
    
    $('ul.tabs li').click(function(){
        var tab_id = $(this).attr('data-tab');

        $('ul.tabs li').removeClass('current');
        $('.tab-content').removeClass('current');

        $(this).addClass('current');
        $("#"+tab_id).addClass('current');
    })

})

/*
* >>========================================>
* Attach Listeners to Videos
* >>========================================>
*/

$('*:not(#video-banner video):not(.expandable-video .overlay video)').each(function(){
    var $currentVideo = $(this),
        videoDuration = 0,
        currentTime = 0,
        percentage = 0,
        //videoInfo = $currentVideo.get(0).currentSrc + ',' + window.location.href;
		videoInfo = 'Video: ' + $currentVideo.get(0).currentSrc + ', Page: ' + window.location.href;

    $currentVideo.on('loadedmetadata', function(){
        videoDuration = $currentVideo.get(0).duration.toFixed(2);
        currentTime = $currentVideo.get(0).currentTime.toFixed(2);
        percentage = Math.floor((100 / videoDuration) * currentTime);

        $currentVideo.on('timeupdate', function(){
            currentTime = $currentVideo.get(0).currentTime.toFixed(2);
            percentage = Math.floor((100 / videoDuration) * currentTime);
        });

        $currentVideo.on('play', analyticsPlay);
        $currentVideo.on('timeupdate', analytics25);
        $currentVideo.on('timeupdate', analytics50);
        $currentVideo.on('timeupdate', analytics75);
        $currentVideo.on('timeupdate', analytics100);

        function analyticsPlay(){
            $currentVideo.off('timeupdate', analyticsPlay);
            sendAnalytics(false, 'video', 'Video Started', videoInfo);
        }
        
        function analytics25(){
            if(percentage >= 25){
                $currentVideo.off('timeupdate', analytics25);
                sendAnalytics(false, 'video', 'Watched 25 Percent', videoInfo);
            }
        }
        
        function analytics50(){  
            if(percentage >= 50){
                $currentVideo.off('timeupdate', analytics50);
                sendAnalytics(false, 'video', 'Watched 50 Percent', videoInfo);
            }
        }
        
        function analytics75(){
            if(percentage >= 75){
                $currentVideo.off('timeupdate', analytics75);
                sendAnalytics(false, 'video', 'Watched 75 Percent', videoInfo);
            }
        }
        
        function analytics100(){    
            if(percentage >= 99){
                $currentVideo.off('timeupdate', analytics100);
                sendAnalytics(false, 'video', 'Watched 100 Percent', videoInfo);
            }
        } 
    });
})

function sendAnalytics(e, c, a, l){
    var category = c,
        action = a,
        label = l;

    _gaq.push(['_trackEvent', category, action, label]);

}

document.querySelectorAll('.sub-menu li').forEach(item => {
  item.addEventListener('mouseover', () => {
    item.classList.add('menu-enabled');
  });
  
  item.addEventListener('mouseout', () => {
    item.classList.remove('menu-enabled');
  });
});