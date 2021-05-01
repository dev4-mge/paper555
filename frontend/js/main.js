$(document).ready(function () {
    //Responsive Menu
    $('#menu').slicknav();


   //owl client logo slider js
        $('.viewport-content').owlCarousel({
            loop: true,
            autoplay: true,
            dots: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }
        });

$(document).ready(function(){
  $(".owl-carousel").owlCarousel();
});


        


}