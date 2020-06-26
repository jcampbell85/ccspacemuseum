/*!
 * theme custom scripts
*/

jQuery(document).ready(function($){
  AOS.init({
    easing: 'ease-out'
  });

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

  $('.image-title-learn-more').hover(
    function(){
      $(this).find('.add-border').addClass('left-border');
    },
    function(){
      $(this).find('.add-border').removeClass('left-border');
    }
  );

  $('#btn-search').on('click', function(){
    $('#search-bar').toggleClass('show-search-bar');
  });

  var swiperSettings = { 
    loop: true, 
    autoHeight: true, 
    pagination: { 
      el: '.swiper-pagination', 
      clickable: true, 
      renderBullet: function (index, className) { 
        return '<span class="' + className + '"><span></span></span>'; 
      } 
    } 
  };

  $('.gallery').each(function(index){
    var galleryName = $(this).attr('id');
    var gallery = new Swiper('#' + galleryName + ' .swiper-container', swiperSettings);
  });
});