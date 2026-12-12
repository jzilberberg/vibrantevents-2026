function splideAdaptiveHeight(Splide, Components, options) {
	const root = Components.Elements.root;
	const track = Components.Elements.track;
	const list = Components.Elements.list;

	const defaults = { whileSliding: true, speed: "0.4s" };
	const settings = { ...defaults, ...options.adaptiveHeight };

	function mount() {
		// Attach the first slide height adjustment AFTER Splide has fully mounted
		Splide.on("mounted", () => {
			const firstSlide = root.querySelector(".splide__slide.is-active");
			if (firstSlide) {
				const slideHeight = firstSlide.offsetHeight;
				track.style.height = `${slideHeight}px`;
				track.style.transition = `height ${settings.speed} ease-in-out`;
				// console.log("Initial slide height set:", slideHeight);
			}
		});

		const eventType = settings.whileSliding ? "move active resize" : "active resized";
		Splide.on(eventType, adjustHeight);
	}

	function adjustHeight() {
		const element = settings.whileSliding ? track : list;
		const slideHeight = Components.Slides.getAt(Splide.index).slide.offsetHeight;

		element.style.transition = `height ${settings.speed} ease-in-out`;
		element.style.height = `${slideHeight}px`;

		list.style.alignItems = "flex-start";

		// console.log('slideHeight', slideHeight)
	}

	return { mount };
}

function setSplideSettingsBasedOnSlideCount(splideInstance) {
	splideInstance.on("mounted", function () {
		var slideCount = splideInstance.length;

		if (slideCount == 1) {
			splideInstance.options = {
				autoplay: false,
				arrows: false,
				drag: false
			};

			document.querySelector(".splide__controls").style.display = "none";
		}

		splideInstance.refresh(); // Apply new settings
	});
}