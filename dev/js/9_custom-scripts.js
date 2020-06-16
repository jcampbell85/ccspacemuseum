/*!
 * theme custom scripts
*/

jQuery(document).ready(function($){
  AOS.init();

  var heroSlider = new Swiper('#hero .swiper-container', {
    //autoplay: true,
    loop: true,
    autoHeight: true,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      renderBullet: function(index, className){
        return '<span class="' + className + '"><span></span></span>';
      }
    }
  });
});