/*!
 * theme custom scripts
*/

jQuery(document).ready(function($){
  AOS.init({
    easing: 'ease-out'
  });

  var heroSlider = new Swiper('#hero .swiper-container', {
    autoplay: true,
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

  var $wall = $('.wall').isotope({
    itemSelector: '.brick',
    layoutMode: 'masonry',
    masonry: {
      //columnWidth: 400,
      gutter: 10,
      fitWidth: true,
      horizontalOrder: true
    },
    getSortData: {
      name: '[data-name]',
      nameDesc: '[data-name]',
      date: '[data-date] parseInt',
      dateDesc: '[data-date] parseInt'
    }
  });

  $('.alpha-filters').on('change', function(){
    var alphaFilter = this.value;
    $wall.isotope({ filter: alphaFilter });
  });

  $('.branch-filters').on('change', function(){
    var branchFilter = this.value;
    $wall.isotope({ filter: branchFilter });
  });

  $('.sort-by').on('change', function(){
    var sortByValue = this.value;
    var sortByAsc = true;
    if(sortByValue == 'nameDesc' || sortByValue == 'dateDesc'){
      sortByAsc = false;
    }

    $wall.isotope({ sortBy: sortByValue, sortAscending: sortByAsc });
  });

  $('#wall-modal').on('show.bs.modal', function(event){
    var brick = $(event.relatedTarget);
    var modal = $(this);

    var bioPhoto = brick.data('bio_photo');
    var bioLogo = brick.data('bio_logo');
    var bioMemoriam = brick.data('bio_memoriam');
    var bioName = brick.data('bio_name');
    var bioCompany = brick.data('bio_company');
    var bio = brick.data('bio');

    modal.find('#bio-photo').attr('src', bioPhoto);

    if(bioLogo !== ''){
      modal.find('#bio-logo').html('<img src="' + bioLogo + '" />');
    }
    else{
      modal.find('#bio-logo').html('');
    }

    modal.find('#bio-memoriam').text(bioMemoriam);
    modal.find('#bio-name').text(bioName);
    modal.find('#bio-company').text(bioCompany);
    modal.find('#bio').html(bio);
  });
});