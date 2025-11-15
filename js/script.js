let header = document.querySelector('header');

window.addEventListener('scroll', () =>{
  header.classList.toggle('shadow', window.scrollY > 0);
});

var swiper = new Swiper(".home", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
      delay: 2500,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    
  });

  // Swiper
  var swiper = new Swiper(".coming-container", {
    spaceBetween: 30,
    loop: true,
    autoplay: {
      delay: 55000,
      disableOnInteraction: false,
    },
    centeredSlides: true,
    breakpoints: {
      0: {
        slidesPreview: 2,
      },
      568: {
        slidesPreview: 2,
      },
      568: {
        slidesPreview: 3,
      },
      768: {
        slidesPreview: 4,
      },
      968: {
        slidesPreview: 5,
      },
    },
  });