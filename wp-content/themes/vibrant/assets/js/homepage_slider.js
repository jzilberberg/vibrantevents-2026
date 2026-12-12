document.addEventListener("DOMContentLoaded", function() {
    var splideHomepageSlider = new Splide("#homepage-slider", {
        type: "loop",
        speed: 1000,
        interval: 6000,
        autoplay: true,
        pauseOnHover: true,
        pauseOnFocus: true,
        arrows: true,
        pagination: false,
        "adaptiveHeight": { "whileSliding": true, "speed": "0.4s" }
    });

    setSplideSettingsBasedOnSlideCount(splideHomepageSlider);

    splideHomepageSlider.mount({ splideAdaptiveHeight });
});