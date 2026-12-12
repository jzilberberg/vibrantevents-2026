// $('.grid').masonry({
//     // options
//     itemSelector: '.grid-item',
//     columnWidth: 300,
// });s
$("#animated-portfolio-gallery")
    .justifiedGallery({
        captions: false,
        lastRow: "hide",
        rowHeight: 350,
        margins: 10
    })
    .on("jg.complete", function () {
        lightGallery(document.getElementById("animated-portfolio-gallery"), {
            autoplayFirstVideo: false,
            pager: false,
            galleryId: "nature",
            flipHorizontal: false,
            flipVertical: false,
            rotateLeft: false,
            download: false,
            plugins: [
                lgZoom,
                lgThumbnail,
                // lgShare,
                // lgRotate,
                lgFullscreen,
                lgAutoplay
            ],
            mobileSettings: {
                controls: false,
                showCloseIcon: false,
                download: false,
                rotate: false
            }
        });
    });