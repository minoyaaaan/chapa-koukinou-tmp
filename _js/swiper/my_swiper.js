$(function() {
	var mySwiper = new Swiper('.swiper', {
		slidesPerView: 3,
		spaceBetween: 20,
		centeredSlides: true,
		initialSlide: 1,
		autoplay: {
			delay: 4000,
		},
		loop: true,

		navigation: {
			nextEl: '.swiper .swiper-button-next',
			prevEl: '.swiper .swiper-button-prev',
		},

		pagination: {
			el: '.swiper .swiper-pagination',
			clickable: true,
		},

		breakpoints: {
			680: {
				slidesPerView: 4.6,
				autoplay: {
					delay: 4000,
				},
			},
		},
	});
});