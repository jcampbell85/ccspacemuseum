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

  $('#year-selector .dropdown-item').on('click', function(event){
    event.preventDefault();
    var $spinner = $('#select-year .spinner-border');
    $spinner.toggleClass('d-none');

    var missileerYear = $(this).data('missileer_year');

    var data = {
      'action': 'missileer_get_issues',
      'missileer_year': missileerYear,
      'ajax_nonce': afspacemuseum_settings.ajax_nonce
    }

    $.post(afspacemuseum_settings.afspacemuseum_ajaxurl, data, function(response){
      //console.log(response);
      if(response != 0){
        $('#missileer-issues .card-deck').fadeOut(function(){
          $('#missileer-issues').html(response).fadeIn(function(){
            $spinner.toggleClass('d-none');
          });
        });
      }
      else{
        $('#missileer-issues .card-deck').fadeOut(function(){
          $('#missileer-issues').html(afspacemuseum_settings.error).fadeIn();
          $spinner.toggleClass('d-none');
        });
      }
    });
  });
});