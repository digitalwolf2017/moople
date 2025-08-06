document.addEventListener('DOMContentLoaded', function () {
    new Splide('#banner', {
      type: 'loop',
      perPage: 1,
      perMove: 1,
      gap: "0px",
      pagination: true,
      paginationDirection: 'ttb',
      classes: {
          arrows: 'splide__arrows hidden',
          pagination: 'splide__pagination lg:left-16 right-auto border-l-[1px] border-[#ADAAAA]',
          page : 'splide__pagination__page lg:w-[30px] w-[20px] lg:h-[30px] h-[20px] ms-[4px] my-[15px] rounded-none text-[#FFF] bg-[transparent]',
      },
      breakpoints: {
        1024: {
        perPage: 1,
        },
        767: {
        perPage: 1,
        paginationDirection: 'ltr',
        },
        640: {
        perPage: 1,
        pagination: false,
        paginationDirection: 'ltr',
        },
    },
      autoplay: true,
      rewind: true,
      speed: 2000,
      rewindSpeed: 2000,
      interval: 4000,
    }).mount();
  });
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#testimonials', {
        type:'loop',
      perPage: 3,
      perMove: 1,
      pagination: false,
      classes: {
        arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
        prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
        next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
      },
      breakpoints: {
          1024: {
          perPage: 3,
          },
          767: {
          perPage: 2,
          },
          640: {
          perPage: 1,
          },
      },
    }).mount();
  });
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#brands', {
      type: 'loop',
      perPage: 8,
      perMove: 1,
      focus    : 'center',
      gap:"5px",
      padding: '2rem',
      autoWidth: false,
      pagination: false,
      classes: {
        arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
        prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
        next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
      },
      breakpoints: {
          1024: {
          perPage: 4,
          },
          767: {
          perPage: 3,
          },
          640: {
          perPage: 2,
          },
      },
      autoplay: true,
    }).mount();
  });
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#moople-info', {
      
      perPage: 4,
      perMove: 2,
      classes: {
        arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
        prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
        next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
      },
      breakpoints: {
          1440: {
            perPage: 5,
            perMove:1,
            padding:'6rem',
          },
          767: {
            perPage: 2,
            perMove: 1,
            gap: "10px",
            padding:'1rem',
          },
          640: {
            perPage: 1,
            perMove: 1,
            gap: "10px",
            padding:'1rem',
          },
      },
      gap: "50px",
      focus : 'center',
      padding:'12rem',
      pagination: false,
      
    }).mount();
  });

  document.addEventListener('DOMContentLoaded', function () {
    new Splide('#future-leaders', {
        perPage: 4,
        perMove: 1,
        classes: {
          arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
          prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
        next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
        },
        breakpoints: {
            1279: {
                perPage: 3,
            },
            1023: {
                perPage: 2,
            },
            640: {
                perPage: 1,
            },
        },
        gap: "30px",
        pagination: false,

    }).mount();
});
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#placement', {
        type: 'loop',
        perPage: 4,
        perMove: 1,
        classes: {
            arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
            prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
            next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
          },
        breakpoints: {
            1024: {
                perPage: 3,
            },
            767: {
                perPage: 2,
            },
            640: {
                perPage: 1,
            },
        },
        gap: "30px",
        pagination: false,

    }).mount();
});
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#internship', {
        type: 'loop',
        perPage: 4,
        perMove: 1,
        breakpoints: {
            1024: {
                perPage: 3,
            },
            767: {
                perPage: 2,
            },
            640: {
                perPage: 1,
            },
        },
        gap: "30px",
        pagination: false,

    }).mount();
});
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#faculties-slide', {
        type: 'loop',
        perPage: 4,
        perMove: 1,
        classes: {
            arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
            prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
            next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
          },
        breakpoints: {
            1024: {
                perPage: 3,
            },
            767: {
                perPage: 2,
            },
            640: {
                perPage: 1,
            },
        },
        gap: "30px",
        autoplay:true,
        pagination: false,

    }).mount();
});
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#banner-btn', {
        perPage: 6,
        perMove: 1,
        autoWidth: true,
        classes: {
          arrows: 'hidden',
        },
        breakpoints: {
            1699: {
                perPage: 4,
            },
            1499: {
                perPage: 4,
                padding:'10rem',
            },
            1000: {
                perPage: 3,
                padding:'5rem',
            },
            767: {
                perPage: 2,
                padding:'1rem',
            },
            500: {
                perPage: 1,
                padding:'1.5rem',
            },
        },
        gap:'50px',
        pagination: false,

    }).mount();
});
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#career', {
        type: 'loop',
        perPage: 5,
        perMove: 1,
        classes: {
          arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
          prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
        next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
        },
        breakpoints: {
            1299: {
                perPage: 4,
            },
            767: {
                perPage: 3,
            },
            640: {
                perPage: 1,
            },
        },
        gap: "30px",
        padding:'5rem',
        pagination: false,

    }).mount();
});
document.addEventListener('DOMContentLoaded', function () {
    new Splide('#infrastructure', {
        type: 'loop',
        perPage: 5,
        perMove: 1,
        classes: {
          arrows: 'splide__arrows absolute right-0 -top-6 lg:right-20 lg:-top-8 w-[110px]',
          prev  : 'splide__arrow--prev your-class-prev bg-[#B5341D]',
        next  : 'splide__arrow--next your-class-next bg-[#B5341D]',
        },
        breakpoints: {
            1024: {
                perPage: 3,
            },
            767: {
                perPage: 3,
            },
            640: {
                perPage: 1,
            },
        },
        gap: "30px",
        padding:'5rem',
        pagination: false,

    }).mount();
});