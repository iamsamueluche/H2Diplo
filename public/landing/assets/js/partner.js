// Partners Carousel Functionality
document.addEventListener("DOMContentLoaded", function () {
  const carousel = document.querySelector(".partners-carousel");
  const slides = document.querySelectorAll(".partner-slide");
  const prevBtn = document.querySelector(".carousel-prev");
  const nextBtn = document.querySelector(".carousel-next");
  const indicatorsContainer = document.querySelector(".carousel-indicators");

  let currentIndex = 0;
  let slidesPerView = 3;
  let totalSlides = slides.length;

  // Create indicators
  slides.forEach((_, index) => {
    const indicator = document.createElement("div");
    indicator.classList.add("indicator");
    if (index === 0) indicator.classList.add("active");
    indicator.addEventListener("click", () => goToSlide(index));
    indicatorsContainer.appendChild(indicator);
  });

  const indicators = document.querySelectorAll(".indicator");

  // Update slides per view based on screen size
  function updateSlidesPerView() {
    if (window.innerWidth < 768) {
      slidesPerView = 1;
    } else if (window.innerWidth < 992) {
      slidesPerView = 2;
    } else {
      slidesPerView = 3;
    }
    goToSlide(currentIndex);
  }

  // Go to specific slide
  function goToSlide(index) {
    // Ensure index is within bounds
    if (index < 0) {
      index = totalSlides - slidesPerView;
    } else if (index > totalSlides - slidesPerView) {
      index = 0;
    }

    currentIndex = index;

    // Calculate transform value
    const slideWidth = 100 / slidesPerView;
    const translateX = -currentIndex * slideWidth;
    carousel.style.transform = `translateX(${translateX}%)`;

    // Update indicators
    indicators.forEach((indicator, i) => {
      indicator.classList.toggle("active", i === currentIndex);
    });
  }

  // Next slide
  function nextSlide() {
    goToSlide(currentIndex + 1);
  }

  // Previous slide
  function prevSlide() {
    goToSlide(currentIndex - 1);
  }

  // Event listeners
  prevBtn.addEventListener("click", prevSlide);
  nextBtn.addEventListener("click", nextSlide);

  // Auto slide
  let autoSlideInterval = setInterval(nextSlide, 4000);

  // Pause auto slide on hover
  const carouselContainer = document.querySelector(
    ".partners-carousel-container"
  );
  carouselContainer.addEventListener("mouseenter", () => {
    clearInterval(autoSlideInterval);
  });

  carouselContainer.addEventListener("mouseleave", () => {
    autoSlideInterval = setInterval(nextSlide, 4000);
  });

  // Update on resize
  window.addEventListener("resize", updateSlidesPerView);

  // Initialize
  updateSlidesPerView();
});
