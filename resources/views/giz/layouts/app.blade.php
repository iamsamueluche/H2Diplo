<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>SUMMIT</title>
    <!-- ===================== META ===================== -->
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="format-detection" content="telephone=no" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link
      rel="shortcut icon"
      href="{{ asset('landing/assets/img/favicon.png') }}"
    />
    <!-- ===================== STYLE ===================== -->
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/slick.min.css') }}"
    />
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/bootstrap-grid.css') }}"
    />
    <link
      rel="stylesheet"
      href="https://use.fontawesome.com/releases/v5.8.2/css/all.css"
      integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css"
    />
    <!-- <script
      async
      defer
      src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"
    ></script> -->
    <link rel="stylesheet" href="{{ asset('landing/assets/css/style.css') }}" />
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/speaker.css') }}"
    />
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/agenda.css') }}"
    />
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/attend.css') }}"
    />
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/partner.css') }}"
    />
    <link rel="stylesheet" href="{{ asset('landing/assets/css/cta.css') }}" />
    <link
      rel="stylesheet"
      href="{{ asset('landing/assets/css/footer.css') }}"
    />
    @yield('css')
  </head>

  <body id="home" class="version-2" style="background-color: #fff">
    @include('giz.layouts.header')

    <!-- Main Content Starts Here -->
    <main>@yield('content')</main>
    <!-- Main Content Ends here -->

    @include('giz.layouts.footer')

    <!--===================== TO TOP =====================-->
    <a class="to-top" href="#home">
      <i class="fa fa-chevron-up" aria-hidden="true"></i>
    </a>
    <!--=================== TO TOP END ===================-->

    <!--===================== SCRIPT	=====================-->
    <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
    <script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
    <script src="{{ asset('landing/assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('landing/assets/js/rx-lazy.js') }}"></script>
    <script src="{{ asset('landing/assets/js/scripts.js') }}"></script>
    <script src="{{ asset('landing/assets/js/agenda.js') }}"></script>
    <script src="{{ asset('landing/assets/js/speaker.js') }}"></script>
    <script src="{{ asset('landing/assets/js/attend.js') }}"></script>
    <script src="{{ asset('landing/assets/js/partner.js') }}"></script>
    <!-- <script>
      document.addEventListener("DOMContentLoaded", function () {
        const carousel = document.getElementById("speakersCarousel");
        const prevBtn = document.getElementById("prevBtn");
        const nextBtn = document.getElementById("nextBtn");
        const dotsContainer = document.getElementById("carouselDots");

        const items = carousel.querySelectorAll(".speaker-carousel-item");
        let itemsPerView = 1;
        let currentIndex = 0;
        let totalSlides = Math.ceil(items.length / itemsPerView);

        // Create dots
        function createDots() {
          dotsContainer.innerHTML = "";
          for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement("div");
            dot.classList.add("carousel-dot");
            if (i === 0) dot.classList.add("active");
            dot.addEventListener("click", () => goToSlide(i));
            dotsContainer.appendChild(dot);
          }
        }

        createDots();
        const dots = dotsContainer.querySelectorAll(".carousel-dot");

        // Update carousel position
        function updateCarousel() {
          const itemWidth = items[0].offsetWidth + 30; // width + gap
          const translateX = -currentIndex * itemWidth * itemsPerView;
          carousel.style.transform = `translateX(${translateX}px)`;

          // Update active dot
          dots.forEach((dot, index) => {
            dot.classList.toggle("active", index === currentIndex);
          });
        }

        // Go to specific slide
        function goToSlide(index) {
          currentIndex = index;
          if (currentIndex < 0) currentIndex = totalSlides - 1;
          if (currentIndex >= totalSlides) currentIndex = 0;
          updateCarousel();
        }

        // Next slide
        function nextSlide() {
          currentIndex++;
          if (currentIndex >= totalSlides) currentIndex = 0;
          updateCarousel();
        }

        // Previous slide
        function prevSlide() {
          currentIndex--;
          if (currentIndex < 0) currentIndex = totalSlides - 1;
          updateCarousel();
        }

        // Event listeners
        prevBtn.addEventListener("click", prevSlide);
        nextBtn.addEventListener("click", nextSlide);

        // Handle window resize
        function handleResize() {
          const screenWidth = window.innerWidth;
          let newItemsPerView = 4;

          if (screenWidth < 1200) newItemsPerView = 3;
          if (screenWidth < 992) newItemsPerView = 2;
          if (screenWidth < 768) newItemsPerView = 1;

          if (newItemsPerView !== itemsPerView) {
            itemsPerView = newItemsPerView;
            totalSlides = Math.ceil(items.length / itemsPerView);

            createDots();
            currentIndex = 0;
            updateCarousel();
          }
        }

        window.addEventListener("resize", handleResize);

        // Initialize carousel
        updateCarousel();

        // Lazy loading for images
        const lazyImages = document.querySelectorAll(".rx-lazy");

        const imageObserver = new IntersectionObserver((entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const img = entry.target;
              img.src = img.dataset.src;
              img.classList.remove("rx-lazy");
              observer.unobserve(img);
            }
          });
        });

        lazyImages.forEach((img) => imageObserver.observe(img));
      });
    </script> -->
    
    @yield('js')
  </body>
</html>
