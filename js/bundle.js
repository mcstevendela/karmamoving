(function ($) {
  $(document).ready(function() {
  

    // $('.gallery_pages').easyPaginate({
    //   paginateElement: 'img',
    //   elementsPerPage: 3,
    //   effect: 'climb'
    // });
  
  const logos = new Swiper('.logos', {
    speed: 800,
    duration: 2000,
    spaceBetween: 40,
    centeredSlides: false,
    centerInsufficientSlides: true,
    slidesPerView: 2,
    slidesPerGroup: 2, 
    mode: 'horizontal',
    grabCursor: true,
    autoplay: true,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    breakpoints: {
      // when window width is >= 320px
    320: {
        slidesPerView: 2,
        slidesPerGroup: 2,
      },
    },
  });
  

  const slider = new Swiper('.slider-gallery', {
    speed: 800,
    duration: 2000,
    centeredSlides: false,
    centerInsufficientSlides: true,
    slidesPerView: 2,
    mode: 'horizontal',
    grabCursor: true,
    loop: true,
    autoplay: true,
    pagination: {
      el: '.swiper-pagination-gallery',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      // when window width is >= 320px
      320: {
        slidesPerView: 1,
      },
      // when window width is >= 480px
      720: {
        slidesPerView: 2,
      },
      // when window width is >= 640px
      840: {
        slidesPerView: 3,
      }
    },
  });
  
// Mobile menu enable
  // Multilevel menu functionality
  $('.mobile-icon-wrapper').click(function(){
    $('.menu-wrap').toggleClass('open');
    $('.mobile-icon').toggleClass('active');
    $('.mobile-menu-wrap').toggleClass('show');
    $('body').toggleClass('mobile-menu-opened');
    $('html').toggleClass('mobile-menu-opened');

    $('.icon-dropdown').click(function () {
      $(this).next('ul').toggleClass('slide');
      $('.nav').toggleClass('slide-back')
    })
    $('.submenu-wrapper').click(function () {
      $('.nav').toggleClass('slide-back')
      $('.drop-menu').removeClass('slide');
    })
  });

  $('.counter').each(function () {
    var $this = $(this),
        countTo = $this.attr('data-count');
    $({
      countNum: $this.text()
    }).animate({
      countNum: countTo
    }, {
      duration: 4000,
      easing: 'linear',
      step: function step() {
        $this.text(Math.floor(this.countNum));
      },
      complete: function complete() {
        $this.text(this.countNum); //alert('finished');
      }
    });
  });


    // FAQ animated
    var sliderOpen = $('.openSlide');
    var icons = $('.icons');
    sliderOpen.hide();
    sliderOpen.eq(0).show();
    icons.eq(0).addClass("rotate-90");
    $('.questions').on('click', function (e) {

      $('.questions').each(function(){
      $(this).removeClass('active');
      });

      $(this).find('.questions').addClass('active');
    
      sliderOpen.hide();
      let dataNo = $(this).attr('data-no');
      let xy = $(this);
      icons.each(function(){
           $(this).removeClass("rotate-90");  
           console.log($(this))
      })
      $(this).find('.icons').addClass('rotate-90')
      
      
      $('.content').each(function() {
        let eachdatano = $(this).attr('data-no'); 
        if (dataNo == eachdatano) {
          xy.next().slideToggle();
          xy.addClass('active');
      
          return false;
        }
      })
    })
  });

  const convertImages = (query, callback) => {
    const images = document.querySelectorAll(query);
  
    images.forEach(image => {
      fetch(image.src)
      .then(res => res.text())
      .then(data => {
        const parser = new DOMParser();
        const svg = parser.parseFromString(data, 'image/svg+xml').querySelector('svg');
  
        if (image.id) svg.id = image.id;
        if (image.className) svg.classList = image.classList;
  
        image.parentNode.replaceChild(svg, image);
      })
      .then(callback)
      .catch(error => console.error(error))
    });
  }
  
  convertImages('img.injectable');

  // AEO 
  AOS.init({
    // Global settings:
    disable: 'phone', // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
    once: true, // whether animation should happen only once - while scrolling down
  
  
  });

})(jQuery);

