$(function() {
    //swiper 679以下で起動
    var swiper; 
    $(window).on('load resize', function(){
        var w = $(window).width();
        if (w <= 679) {
            if (swiper) {
                return;
            } else {
                swiper = new Swiper('.sp_swiper', {
                    slidesPerView: 1,
	                spaceBetween: 10,
                    centeredSlides: true,
                    initialSlide: 1,
                    loop: true,
                    autoplay: {
                    delay: 4000,
                    },
                    pagination: {
                        el: ".sp_swiper .swiper-pagination",
                        clickable: true,
                      },
                    navigation: {
                        nextEl: '.sp_swiper .swiper-button-next',
                        prevEl: '.sp_swiper .swiper-button-prev',
                    },
                });
            }
        } else {
            if (swiper) {
                swiper.destroy();
                swiper = undefined;
            } 
        } 
    });
}); 