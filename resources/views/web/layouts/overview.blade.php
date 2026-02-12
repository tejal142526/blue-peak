@extends('web.master')
@section('title', 'Overview')

@section('content')

<section class="main-wrapper page-banner"  style="background-image: url('{{asset('assets/images/page-bg.png')}}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="page-title">BluePeak</h2>
            </div>
        </div>
    </div>
</section>

<div>
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('home')}}"> <img src="{{asset('assets/images/icons/home.svg')}}" alt="home"> Home</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">BluePeak</a></li>
            <li class="breadcrumb-item active" aria-current="page">Overview</li>
        </ol>
    </div>
</div>

<section class="overview_sect">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-12">
                <h3 class="title-3">BluePeak Private Capital is an asset management firm focused on delivering long-term value by providing flexible financing solutions across diverse markets.</h3>
            </div>
        </div>
    </div>
    
    <div class="revenue-slider pt-5">
        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/assets.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <p>Inception</p>
                    <h5>2019</h5>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/total-revenue.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <h5>4 Offices</h5>
                    <p>London, Luxembourg, Tunis, Nairobi</p>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/office.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <p>Team Members</p>
                    <h5>13</h5>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/country-operation.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <p>Capital Raised</p>
                    <h5>$240m+</h5>
                </div>
            </div>
        </div>

        <div>
            <div class="revenue-card">
                <div class="revenue-img">
                    <span><img src="{{asset('assets/images/icons/employee.svg')}}" alt="logo"></span>
                </div>
                <div class="revenue-content">
                    <p>Funds</p>
                    <h5>2</h5>
                </div>
            </div>
        </div>
    </div>
   
</section>

<section>
    <div class="title-wrapper">
        <div class="">
            <div class="row">
                <div class="col-12">
                    <h1 class="mx-auto">
                        <img src="{{asset('assets/images/icons/about-icon.svg')}}" alt="">
                        About Us
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="timeline-wrapper">
            <div class="swiper mySwiper2 timeline-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="timeline-item">
                            <div class="timeline-img">
                                <img src="{{asset('assets/images/timeline/2019.png')}}" alt="">
                            </div>
                            <div class="timeline-content">
                                <h4>2019</h4>
                                <p>Launch of BluePeak</p>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide twenty-one-slide">
                        <div class="wrapper-timeline">
                        <div class="timeline-item">
                            <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2021.png')}}" alt="">
                            </div>
                            <div class="timeline-content">
                                <h4>2021</h4>
                                <p>Established BluePeak Private Capital Fund I</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2021-2.png')}}" alt="">
                                </div>
                                <div class="timeline-content">
                                    <h4>2021</h4>
                                    <p>Opening of the Nairobi Office</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2021-3.png')}}" alt="">
                                </div>
                                <div class="timeline-content">
                                    <h4>2021</h4>
                                    <p>First investment US$ 15 million committed to Grit Real Estate Income Group, a Pan African leading real estate company.</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="swiper-slide">
                        <div class="wrapper-timeline">
                        <div class="timeline-item">
                            <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2022.png')}}" alt="">
                            </div>
                            <div class="timeline-content">
                                <h4>2022</h4>
                                    <p>BluePeak became a
                                    signatory of: </p>
                                    <div class="timeline-logo">
                                        <img src="{{asset('assets/images/timeline/timeline-logo-1.png')}}" alt="">
                                        <img src="{{asset('assets/images/timeline/timeline-logo-2.png')}}" alt="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="wrapper-timeline">
                        <div class="timeline-item">
                            <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2023.png')}}" alt="">
                                </div>
                                <div class="timeline-content">
                                    <h4>2023</h4>
                                    <p>External audit of ESG & Impact frameworks</p>
                                    <span>Full alignment with the 9 Operating Principles for Impact Management.</span>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2023-1.png')}}" alt="">
                            </div>
                            <div class="timeline-content">
                                <h4>2023</h4>
                                    <p>First ESG-linked loan</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2023-2.png')}}" alt="">
                                </div>
                                <div class="timeline-content">
                                    <h4>2023</h4>
                                    <p>Final closing of BluePeak Private Capital Fund I</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="wrapper-timeline">
                        <div class="timeline-item">
                            <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2024.png')}}" alt="">
                                </div>
                                <div class="timeline-content">
                                    <h4>2024</h4>
                                    <p>Continued growth with a focus on transformative sectors</p>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2024-1.png')}}" alt="">
                            </div>
                            <div class="timeline-content">
                                <h4>2024</h4>
                                    <p>First Sustainability Linked Loan</p>
                                    <span>Won Best Sustainable Fund Manager of the year at Super Return</span>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2024-2.png')}}" alt="">
                                </div>
                                <div class="timeline-content">
                                    <h4>2024</h4>
                                    <p>First exit</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="swiper-slide">
                        <div class="wrapper-timeline">
                        <div class="timeline-item">
                            <div class="timeline-img">
                                    <img src="{{asset('assets/images/timeline/2022.png')}}" alt="">
                            </div>
                            <div class="timeline-content">
                                <h4>2025</h4>
                                    <p>Launch of BluePeak Private Capital Fund II</p>
                                </div>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>
            <div thumbsSlider="" class="swiper mySwiper timeline-year-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide thumb-active">
                        <div class="timeline-year">
                            2019
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="timeline-year">
                            2021
                        </div>
                    </div>


                    <div class="swiper-slide">
                        <div class="timeline-year">
                            2022
                        </div>
                    </div>


                    <div class="swiper-slide">
                        <div class="timeline-year">
                            2023
                        </div>
                    </div>


                    <div class="swiper-slide">
                        <div class="timeline-year">
                            2024
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="timeline-year">
                            2025
                        </div>
                    </div>
                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>
</section>

{{-- <section class="expertise-section">
    <div class="container">
        <div class="row gutter-x-expertise card-sticy-animation align-items-center">
            <div class="col-12 card-3 col-md-12 col-lg-6">
                <img src="{{asset('assets/images/expertise.png')}}" alt="">
            </div>
            <div class="col-12 card-3 col-md-12 mt-4  lg-mt-0 col-lg-6 bg-white">
                <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/expertise.svg')}}" alt="">
                        Expertise
                    </h1>
                    <p class="sub-text-2 mt-4">BluePeak combines deep sector expertise with a strategic, long-term approach to structuring investments. With over 15 years of experience in both developed and emerging markets, we provide comprehensive capital spanning across diverse private capital instruments. Our flexible and bespoke investment strategies are designed to meet the unique needs of each business, fostering both growth and building resilience.</p>
                </div>
            </div>
        </div>

        <div class="row gutter-x-expertise card-sticy-animation align-items-start">
            <div class="col-12 card-3 col-md-12 col-lg-6">
                <img src="{{asset('assets/images/approach-bg.png')}}" alt="">
            </div>
            <div class="col-12 card-3 col-md-12 mt-4 lg-mt-0 col-lg-6 bg-white">
                <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/approach.svg')}}" alt="">
                        Approach
                    </h1>
                    <h3 class="approach-text">Building Long-Term Partnerships</h3>
                    <p class="sub-text-2">Our commitment to long-term value creation is reflected in our approach to partnerships. BluePeak works closely with management teams to offer strategic, operational, and financial support, helping businesses navigate challenges and capitalize on growth opportunities. By aligning our interests with those of our partners, we drive sustainable success over the long term.</p>
                    <h3 class="approach-text">Commitment to Sustainability</h3>
                    <p class="sub-text-2">BluePeak integrates environmental, social, and governance (ESG) principles into every aspect of its investment strategy. By prioritizing sustainability, gender equality, and responsible environmental practices, we ensure that our investments not only generate financial returns but also align with the broader goal of creating a positive, lasting impact on society and the planet.</p>
                </div>
            </div>
        </div>

        <div class="row gutter-x-expertise card-sticy-animation align-items-center">
            <div class="col-12 card-3 col-md-12 col-lg-6">
                <img src="{{asset('assets/images/presence-bg.png')}}" alt="">
            </div>
            <div class="col-12 card-3 col-md-12 mt-4 lg-mt-0 col-lg-6 bg-white">
                <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/globe.svg')}}" alt="">
                        Presence
                    </h1>
                    <p class="sub-text-2 mt-4">With key offices in Tunis, London, and Nairobi, BluePeak is strategically positioned to capitalize on high-growth markets. This geographic footprint ensures our active engagement in the continent’s most dynamic sectors, leveraging a global perspective while maintaining strong local connections.</p>
                </div>
            </div>
        </div>

    </div>
    <img src="{{asset('assets/images//icons/drop-gif.gif')}}" alt="" class="drop-icon">
</section> --}}

<section class="expertise-section">
  <div class="container position-relative">
    <div class="scroll-reveal-wrapper">

      <div class="image-sticky-area">
        <div class="image-stack">
          <img src="{{asset('assets/images/expertise.png')}}" class="slide-image" />
          <img src="{{asset('assets/images/approach-bg.png')}}" class="slide-image" />
          <img src="{{asset('assets/images/presence-bg.png')}}" class="slide-image" />
        </div>
      </div>

      <div class="content-scroll-area">
        <div class="text-slide">
            <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/expertise.svg')}}" alt="">
                        Expertise
                    </h1>
                    <p class="sub-text-2 mt-4">BluePeak combines deep sector expertise with a strategic, long-term approach to structuring investments. With over 15 years of experience in both developed and emerging markets, we provide comprehensive capital spanning across diverse private capital instruments. Our flexible and bespoke investment strategies are designed to meet the unique needs of each business, fostering both growth and building resilience.</p>
            </div>
        </div>
        <div class="text-slide">
            <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/approach.svg')}}" alt="">
                        Approach
                    </h1>
                    <h3 class="approach-text">Building Long-Term Partnerships</h3>
                    <p class="sub-text-2">Our commitment to long-term value creation is reflected in our approach to partnerships. BluePeak works closely with management teams to offer strategic, operational, and financial support, helping businesses navigate challenges and capitalize on growth opportunities. By aligning our interests with those of our partners, we drive sustainable success over the long term.</p>
                    <h3 class="approach-text">Commitment to Sustainability</h3>
                    <p class="sub-text-2">BluePeak integrates environmental, social, and governance (ESG) principles into every aspect of its investment strategy. By prioritizing sustainability, gender equality, and responsible environmental practices, we ensure that our investments not only generate financial returns but also align with the broader goal of creating a positive, lasting impact on society and the planet.</p>
            </div>
        </div>
        <div class="text-slide">
            <div class="title-wrapper bg-transparent pt-0">
                    <h1>
                        <img src="{{asset('assets/images/icons/globe.svg')}}" alt="">
                        Presence
                    </h1>
                    <p class="sub-text-2 mt-4">With key offices in Tunis, London, and Nairobi, BluePeak is strategically positioned to capitalize on high-growth markets. This geographic footprint ensures our active engagement in the continent’s most dynamic sectors, leveraging a global perspective while maintaining strong local connections.</p>
            </div>
        </div>
      </div>

    </div>

    <a href="javascript:void(0)" class="drop-icon">
        <img src="{{asset('assets/images//icons/drop-gif.gif')}}" alt="">
    </a>

  </div>
</section>


    <!-- <div class="map-container">
        <div class="mapcontainer">
            <div class="map">
            </div>
        </div>
    </div> -->

@endsection

@section('pagejsinner')
<script>
  

    $(".revenue-card").matchHeight();
    $(".portfolio-card").matchHeight();
    $(".card-about").matchHeight();
    // $(".card-3").matchHeight();
   
    
</script>

<script>


    $('.revenue-slider').slick({
        autoplay: true,
        autoplaySpeed: 3000, // 3 seconds
        arrows: false,       // optional: hide arrows
        dots: true ,
        slidesToShow: 3,
        loop: true,
        responsive: [
            {
            breakpoint: 1024,
                settings: {
                    slidesToShow: 2
                }
            },
            {
            breakpoint: 600,
                settings: {
                    slidesToShow: 1
                }
            }
        ]         
    });

    </script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize thumbs swiper
    var thumbsSwiper = new Swiper(".mySwiper", {
        loop: false,
        spaceBetween: 10,
        slidesPerView: 'auto',
        freeMode: true,
        watchSlidesProgress: true,
        centerInsufficientSlides: true,
        breakpoints: {
            1024: { slidesPerView: 6 },
            600: { slidesPerView: 3 },
            0: { slidesPerView: 2 }
        }
    });

    // Initialize main swiper
    var mainSwiper = new Swiper(".mySwiper2", {
        loop: false,
        slidesPerView: 1.1,
        spaceBetween: 0,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        thumbs: { swiper: thumbsSwiper },
        on: {
            init: function() { updateActiveThumb(this.activeIndex); centerActiveThumb(this.activeIndex); },
            slideChange: function() { updateActiveThumb(this.activeIndex); centerActiveThumb(this.activeIndex); },
            slideChangeTransitionEnd: function() { centerActiveThumb(this.activeIndex); }
        }
    });

    // Track if a click is already being processed
    let isProcessing = false;

    // Make thumbnails clickable (with double-click prevention)
    document.querySelectorAll('.mySwiper .swiper-slide').forEach((thumb, index) => {
        thumb.addEventListener('click', function() {
            if (isProcessing) return; // Prevent double-click
            
            isProcessing = true; // Lock further clicks
            
            // Get the 2021 slide
            const twentyOneSlide = document.querySelector('.twenty-one-slide');
            
            // If this is the 2021 thumb (index 1)
            if (index === 1) {
                // Toggle the expanded class
                if (twentyOneSlide) {
                    twentyOneSlide.classList.toggle('expanded');
                }
            } else {
                // If clicking another thumb, remove expanded class
                if (twentyOneSlide) {
                    twentyOneSlide.classList.remove('expanded');
                }
            }
            
            // Navigate to the slide
            mainSwiper.slideTo(index);
            
            // Reset the lock after a short delay
            setTimeout(() => { isProcessing = false; }, 300);
        });
    });

    // Update active thumb style
    function updateActiveThumb(activeIndex) {
        document.querySelectorAll('.mySwiper .swiper-slide').forEach((slide, index) => {
            slide.classList.toggle('thumb-active', index === activeIndex);
        });
    }

    // Center the active thumb in the navigation
    function centerActiveThumb(activeIndex) {
        const thumbs = document.querySelectorAll('.mySwiper .swiper-slide');
        if (thumbs.length > 0 && activeIndex >= 0 && activeIndex < thumbs.length) {
            const thumb = thumbs[activeIndex];
            const container = thumb.parentElement;
            const scrollTo = thumb.offsetLeft - (container.offsetWidth / 2) + (thumb.offsetWidth / 2);
            container.scrollTo({ left: scrollTo, behavior: 'smooth' });
        }
    }

    // Handle window resize
    window.addEventListener('resize', () => centerActiveThumb(mainSwiper.activeIndex));
});
  </script>

    <script>
//       gsap.registerPlugin(ScrollTrigger);

// gsap.utils.toArray(".card-sticy-animation").forEach((panel, i) => {
//   gsap.from(panel, {
//     y: -100,
//     opacity: 0,
//     duration: 1,
//     ease: "power2.out",
//     scrollTrigger: {
//       trigger: panel,
//       start: "top 100%", // when panel's top hits 80% of viewport
//       toggleActions: "play none none reverse",
//     }
//   });
// });


</script>

<script>
    
document.addEventListener('DOMContentLoaded', function () {
  const cards = document.querySelectorAll('.card-sticy-animation');

  // Disable logic if screen is <= 767px
  const isMobile = window.matchMedia('(max-width: 767px)').matches;
  if (isMobile) return;

  const observer = new IntersectionObserver((entries) => {
    const visibleEntries = entries
      .filter(entry => entry.isIntersecting)
      .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

    if (visibleEntries.length > 0) {
      cards.forEach(card => card.classList.remove('active'));
      visibleEntries[0].target.classList.add('active');
    }
  }, {
    threshold: [0, 0.25, 0.5, 0.75, 1]
  });

  cards.forEach(card => observer.observe(card));
});

</script>


<script>
  gsap.registerPlugin(ScrollTrigger);

  const slides = document.querySelectorAll(".text-slide");
  const images = document.querySelectorAll(".slide-image");

  slides.forEach((slide, index) => {
    // Text animation
    gsap.fromTo(slide,
      { opacity: 0, y: 50 },
      {
        opacity: 1,
        y: 0,
        duration: 1,
        scrollTrigger: {
          trigger: slide,
          start: "top center",
          end: "bottom center",
          toggleActions: "play none none reverse"
        }
      });

    // Image fade effect
    ScrollTrigger.create({
      trigger: slide,
      start: "top center",
      end: "bottom center",
      onEnter: () => showImage(index),
      onEnterBack: () => showImage(index)
    });
  });

  function showImage(index) {
    images.forEach((img, i) => {
      img.style.opacity = i === index ? 1 : 0;
    });
  }

  // Show first image on load
  showImage(0);
</script>


<script>
  const dropIcon = document.querySelector(".drop-icon");

  dropIcon.addEventListener("click", () => {
    const slides = document.querySelectorAll(".text-slide");
    const scrollY = window.scrollY;
    let currentIndex = 0;

    // Find the currently visible slide
    slides.forEach((slide, i) => {
      const rect = slide.getBoundingClientRect();
      if (rect.top < window.innerHeight / 2 && rect.bottom > window.innerHeight / 2) {
        currentIndex = i;
      }
    });

    const nextIndex = currentIndex + 1;

    if (nextIndex < slides.length) {
      slides[nextIndex].scrollIntoView({ behavior: "smooth", block: "start" });
    }
  });
</script>



@endsection