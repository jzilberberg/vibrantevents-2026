var url = document.location.href;
var pageName;
var pageWidth;

$(document).ready(function () {

    pageWidthHeight = getViewportDimensions();
    //console.log(pageWidthHeight);

    pageWidth = pageWidthHeight["width"];
    pageHeight = pageWidthHeight["height"];
    //console.log(pageWidth);

    // GET PAGE NAME
    var url = document.location.href;
    var pageName = getPageName(url);
    // console.log(url, pageName)

    // UPON PAGE LOAD FADE IN MAIN AND HERO ELEMENTS
    // $("#main").addClass("loaded");

    // Responsive Menu - handles the mobile menu functionality and display
    jQuery('.enumenu_ul').responsiveMenu({
        'menuIcon_text': '',
        menuslide_overlap: false,
        menuslide_direction: 'right',
        onMenuopen: function() {}
    });

});

$(window).resize(function () {

});

function getViewportDimensions() {
    var e = window,
        a = "inner";
    if (!("innerWidth" in window)) {
        a = "client";
        e = document.documentElement || document.body;
    }
    return {
        width: e[a + "Width"],
        height: e[a + "Height"],
    };
}

function getPageName(url) {
    var pos = url.lastIndexOf("/");
    url = url.substring(0, pos) + url.substring(pos + 1);

    var filename = url.split("/").pop();

    // if (filename == template_dir_name) {
    //     filename = "";
    // }
    // console.log(filename);
    return filename;
}

function scrollToSection(section, offsetVal) {
    //console.log(section);
    //console.log(offsetVal);

    if (typeof offsetVal === "undefined") {
        offsetVal = 0;
    }

    //console.log(offsetVal);

    $("html, body").animate({
            scrollTop: $("#" + section).offset().top - offsetVal,
        }, 1000
    );
}

function scrollToSectionClass(section, offsetVal) {
    if (typeof offsetVal === "undefined") {
        offsetVal = 0;
    }

    //console.log(offsetVal);
    //console.log(section);

    $("html, body").animate(
        {
            scrollTop: $("." + section).offset().top - offsetVal,
        },
        1000
    );
}

// EQUALIZE HEIGHTS FUNCTION
function equalizeHeights(selector, breakpoint) {
    if(pageWidth >= breakpoint) {
        var tallest = 0; // Initialize tallest height to 0

        // Iterate through each element matching the selector
        $(selector).each(function () {
            $(this).css('height', 'auto'); // Reset height to auto before measuring
            var elementHeight = $(this).outerHeight(); // Get the height of the current element
            if (elementHeight > tallest) {
                tallest = elementHeight; // Update tallest if the current element is taller
            }
        });

        // Apply the tallest height to all matching elements
        $(selector).each(function () {
            $(this).css('height', tallest + 'px');
        });
    } else {
        // Reset heights to auto for smaller screens
        $(selector).each(function () {
            $(this).css('height', 'auto');
        });
    }
}