document.addEventListener("DOMContentLoaded", function () {
  const carousel = document.getElementById("speakersCarousel");
  const prevBtn = document.getElementById("prevBtn");
  const nextBtn = document.getElementById("nextBtn");
  const dotsContainer = document.getElementById("carouselDots");

  if (!carousel || !prevBtn || !nextBtn) {
    console.log("Carousel elements missing");
    return;
  }

  // Hide dots container
  if (dotsContainer) {
    dotsContainer.style.display = "none";
  }

  const items = carousel.querySelectorAll(".speaker-carousel-item");
  let currentIndex = 0;
  let autoPlayInterval;
  const scrollDuration = 1000; // 1 second for slower scrolling
  const autoPlayDelay = 4000; // 4 seconds between slides

  // Function to update carousel position
  function updateCarousel(instant = false) {
    const itemWidth = items[0].offsetWidth + 30; // item width + gap
    const translateX = -currentIndex * itemWidth;

    if (instant) {
      carousel.style.transition = "none";
    } else {
      carousel.style.transition = `transform ${scrollDuration}ms ease-in-out`;
    }

    carousel.style.transform = `translateX(${translateX}px)`;
  }

  // Function to handle next slide
  function nextSlide() {
    currentIndex++;

    // Check if we've reached the end and need to loop
    if (currentIndex >= items.length) {
      // Instant jump to start for seamless loop
      setTimeout(() => {
        currentIndex = 0;
        updateCarousel(true);
      }, scrollDuration);
    }

    updateCarousel();
  }

  // Function to handle previous slide
  function prevSlide() {
    currentIndex--;

    // Check if we've reached the beginning and need to loop
    if (currentIndex < 0) {
      // Instant jump to end for seamless loop
      setTimeout(() => {
        currentIndex = items.length - 1;
        updateCarousel(true);
      }, scrollDuration);
    }

    updateCarousel();
  }

  // Event listeners for buttons
  prevBtn.addEventListener("click", function (e) {
    e.preventDefault();
    stopAutoPlay();
    prevSlide();
    startAutoPlay();
  });

  nextBtn.addEventListener("click", function (e) {
    e.preventDefault();
    stopAutoPlay();
    nextSlide();
    startAutoPlay();
  });

  // Auto-play functions
  function startAutoPlay() {
    stopAutoPlay(); // Clear any existing interval first
    autoPlayInterval = setInterval(nextSlide, autoPlayDelay);
  }

  function stopAutoPlay() {
    if (autoPlayInterval) {
      clearInterval(autoPlayInterval);
      autoPlayInterval = null;
    }
  }

  // Pause auto-play on hover
  const carouselContainer = document.querySelector(
    ".speakers-carousel-container"
  );
  if (carouselContainer) {
    carouselContainer.addEventListener("mouseenter", stopAutoPlay);
    carouselContainer.addEventListener("mouseleave", startAutoPlay);
  }

  // Handle window resize
  let resizeTimeout;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
      // Recalculate and update position on resize
      updateCarousel(true);
    }, 250);
  });

  // Initialize carousel
  function initializeCarousel() {
    // Set initial position
    updateCarousel(true);

    // Start auto-play
    setTimeout(() => {
      startAutoPlay();
    }, 1000); // Start after 1 second delay
  }

  // Start the carousel
  initializeCarousel();

  console.log("Carousel initialized - Scrolling one speaker at a time");
});
