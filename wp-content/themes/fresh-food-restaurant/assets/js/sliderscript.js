var menu = [];
jQuery('.fresh_food_restaurantswiper-slide').each( function(index){
    menu.push( jQuery(this).find('.fresh_food_restaurantslide-inner').attr("data-text") );
});
var interleaveOffset = 0.5;
var swiperOptions = {
    loop: true,
    speed: 1000,
    parallax: true,
    autoplay: {
        delay: 6500,
        disableOnInteraction: false,
    },
    watchSlidesProgress: true,
    pagination: {
        el: '.fresh_food_restaurantswiper-pagination',
        clickable: true,
    },
    navigation: {
        nextEl: '.fresh_food_restaurantswiper-button-next',
        prevEl: '.fresh_food_restaurantswiper-button-prev',
    },
    on: {
        progress: function() {
            var swiper = this;
            for (var i = 0; i < swiper.slides.length; i++) {
                var slideProgress = swiper.slides[i].progress;
                var innerOffset = swiper.width * interleaveOffset;
                var innerTranslate = slideProgress * innerOffset;
                swiper.slides[i].querySelector(".fresh_food_restaurantslide-inner").style.transform =
                "translate3d(" + innerTranslate + "px, 0, 0)";
            }      
        },

        touchStart: function() {
          var swiper = this;
          for (var i = 0; i < swiper.slides.length; i++) {
            swiper.slides[i].style.transition = "";
          }
        },

        setTransition: function(speed) {
            var swiper = this;
            for (var i = 0; i < swiper.slides.length; i++) {
                swiper.slides[i].style.transition = speed + "ms";
                swiper.slides[i].querySelector(".fresh_food_restaurantslide-inner").style.transition =
                speed + "ms";
            }
        }
    }
};
var swiper = new Swiper(".fresh_food_restaurantswiper-container", swiperOptions);

