$(document).ready(function () {
    equalizeHeights(".blog article .entry-content-wrapper", 768);
});

$(window).resize(function () {
    equalizeHeights(".blog article .entry-content-wrapper", 768);
});