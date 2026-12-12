pageWidth = window.innerWidth;

jQuery(window).on('load', function () {
    // Initialize WOW.js for scroll animations
    new WOW().init();    
});

(function ($) {
    $(document).ready(function() {
        // stickTheHeader on page load
        // stickTheHeader();

        // stickTheHeader on scroll
        jQuery(window).scroll(function() {
            // stickTheHeader();
        });

        // Handle search box toggle
        $('.search-icon').on('click', function (e) {
            e.stopPropagation();
            var searchValue = $('.ds-input').val().trim();
            if ($('#search').hasClass('active')) {
                if (searchValue === '') {
                    $('#search').removeClass('active');
                } else {
                    $('#searchform').submit();
                }
            } else {
                $('#search').addClass('active');
            }
        });

        // Close search box when page is scrolled
        $(window).on('scroll', function() {
            if ($('#search').hasClass('active')) {
                $('#search').removeClass('active');
            }
        });

        // Close search box when clicking outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('header').length && !$(e.target).hasClass('search-icon')) {
                $('#search').removeClass('active');
            }
        });

        // Back to top
        var amountScrolled = 200;

        // Show or hide the back-to-top button based on scroll position
        $(window).scroll(function() {
            if ( $(window).scrollTop() > amountScrolled ) {
                $('button.back-to-top').addClass('show');
            } else {
                $('button.back-to-top').removeClass('show');
            }
        });

        // Scroll smoothly to the top when the back-to-top button is clicked
        $('button.back-to-top').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 800);
            return false;
        });

        // HANDLE DEEP LINKING
        // Get URL Parameters
        $.extend({
            getUrlVars: function () {
                var vars = [],
                    hash;
                var hashes = window.location.href.slice(window.location.href.indexOf("?") + 1).split("&");
                for (var i = 0; i < hashes.length; i++) {
                    hash = hashes[i].split("=");
                    vars.push(hash[0]);
                    vars[hash[0]] = hash[1];
                }
                return vars;
            },
            getUrlVar: function (name) {
                return $.getUrlVars()[name];
            },
        });

        // HANDLE JUMP TO SECTION BASED ON URL PARAMETER
        // This is an example of how to do it for a specific URL parameter
        // var sampleParam = $.getUrlVar("url-parameter-value");
        // if (typeof sampleParam != "undefined") {
        //     scrollToSectionClass(sampleParam, 80);
        // }
        //

        var aboutEngieParam = $.getUrlVar('about_engie');

        if(aboutEngieParam) {
            scrollToSection('tabbed-content', 80);
        }

        // HANDLE JUMP TO SECTION BASED ON HASH TAG VALUE
        var hash = location.hash;
        // This is an example of how to do it for a specific div id
        // if (hash && hash.includes("#sample-div-id")) {
        //     // Simulate user interaction to load delayed files
        //     var events = ['mousemove', 'keydown', 'wheel', 'scroll'];
        //     events.forEach(function(eventType) {
        //         var event = new Event(eventType, {
        //             bubbles: true,
        //             cancelable: true
        //         });
        //         window.dispatchEvent(event);
        //     });
        //
        //     setTimeout(function () {
        //         scrollToSection("sample-div-id", 120);
        //     }, 1500);
        // }

        // Initialize Magnific Popup for YouTube videos
        $('.popup-youtube').magnificPopup({
            disableOn: 480,  // Allow popup on devices larger than 480px
            type: 'iframe',   // Embed content as iframe
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });

        // Initialize Magnific Popup for text and image content
        $('.popup-text-and-images').magnificPopup({
            disableOn: 480,  // Allow popup on devices larger than 480px
            type: 'iframe',   // Embed content as iframe
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });

        // Handle dynamically added YouTube videos
        $(document).on('click', '.popup-youtube', function(e) {
            e.preventDefault();  // Prevent the default action (redirect)

            var href = $(this).attr('href');  // Get the href attribute of the clicked link

            // Check if the URL contains 'youtube' and prepare to open it in an iframe
            if (href.indexOf('youtube.com') !== -1 || href.indexOf('youtu.be') !== -1) {
                // Open Magnific Popup with the full YouTube URL in iframe
                $.magnificPopup.open({
                    items: {
                        src: href,  // Directly use the full YouTube URL
                        type: 'iframe'  // Open as iframe inside the popup
                    }
                });
            } else {
                console.error('Invalid YouTube URL: ' + href);  // Log error if video URL is invalid
            }
        });

        // Handle dynamically added text and image content
        $(document).on('click', '.popup-text-and-images', function(e) {
            e.preventDefault();  // Prevent the default action (redirect)

            var idVal = $(this).attr('id');  // Get the data-id attribute of the clicked link
            var id = idVal.replace('btn-wrap_', '');

            // Open the popup
            $.magnificPopup.open({
                items: {
                    src: '#popup-text-and-images-content_' + id,
                    type: 'inline'
                },
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false
            });
        });

        // FAQ Accordion Toggle
        $(document).on('click', '.faq-toggle', function () {
            const button = $(this);
            const expanded = button.attr('aria-expanded') === 'true';
            const answerId = button.attr('aria-controls');
            const answer = $('#' + answerId);

            button.attr('aria-expanded', !expanded);

            if (expanded) {
                answer.slideUp(200, () => answer.attr('hidden', true));
            } else {
                answer.hide().attr('hidden', false).slideDown(200);
            }

            button.find('.caret i').toggleClass('fa-angle-down fa-angle-up');
        });

        // Tabbed Content Switcher
        $(document).on('click', '.tab-link', function(e) {
            var id = $(this).attr('id');
            var idNum = id.replace('tab-link-', '');
            $('.tab-link').removeClass('active');
            $(this).addClass('active');
            $('.tab-content-block').removeClass('active');
            $('#tab-content-block-' + idNum).addClass('active');
        });

        // Expand/Collapse Detail Content
        $(document).on('click', '.expand-copy-link', function(e) {
            var id = $(this).attr('id');
            var idNum = id.replace('expand-copy-link-', '');
            $('#detail-content-' + idNum).slideToggle();
            $('#expand-copy-link-' + idNum + ' i').toggleClass('fa-chevron-down fa-chevron-up');
        });

        // Expand/Collapse Detail Content
        $(document).on('click', '.element', function(e) {
            var id = $(this).attr('id');

            $('#'+ id + ' .descr').toggleClass('active');
            $('#'+ id + ' .heading i').toggleClass('fa-chevron-down fa-chevron-up');
        });

        // Add role="tablist" to all elements with class .cmplz-buttons if not already present - for accessibility of cookie banner preferences buttons
        document.querySelectorAll('.cmplz-buttons').forEach(el => {
            if (!el.hasAttribute('role')) {
                el.setAttribute('role', 'tablist');
            }
        });

        // Add role="tab" to all elements with class .cmplz-btn if not already present - for accessibility of cookie banner preferences buttons
        document.querySelectorAll('.cmplz-btn').forEach(el => {
            if (!el.hasAttribute('role')) {
                el.setAttribute('role', 'tab');
            }
        });

        //
        equalizeHeightColumnsInit();
    });
})(jQuery);

// Sticky header function
function stickTheHeader() {
    if (jQuery(window).scrollTop() > jQuery("#page header").outerHeight()) {
        jQuery("#page").addClass("fixed");
    } else {
        jQuery("#page").removeClass("fixed");
    }
}

// MAKE COMPLIANZ COOKIE BANNER SHOW ALL PREFERENCES DESCRIPTION EXPANDED BY DEFAULT
var cookieBannerDetailsElements = document.querySelectorAll(".cmplz-cookiebanner .cmplz-category");
for (var i = 0; i < cookieBannerDetailsElements.length; i++) {
    cookieBannerDetailsElements[i].setAttribute("open", "");
}

function equalizeHeights(selector) {
    var tallest = 0; // Initialize tallest height to 0

    // Iterate through each element matching the selector
    $(selector).each(function() {
        $(this).css('height', 'auto'); // Reset height to auto before measuring
        var elementHeight = $(this).outerHeight(); // Get the height of the current element
        if (elementHeight > tallest) {
            tallest = elementHeight; // Update tallest if the current element is taller
        }
    });

    // Apply the tallest height to all matching elements
    $(selector).each(function() {
        $(this).css('height', tallest + 'px');
    });
}

function equalizeHeightColumnsInit() {
    var url = document.location.href;
    var pageName = getPageName(url);
    var pathname = window.location.pathname;
    // console.log("pathname: " + pathname);
}