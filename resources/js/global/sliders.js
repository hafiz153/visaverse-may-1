
import Swiper from "swiper/bundle";


// Initialize Swiper
const heroSlider = new Swiper(".hero-slider", {
  loop: false, // Keep loop false
  effect: "fade",
  pagination: {
      el: ".hero-slider-pagination",
      clickable: true,
  },
  allowTouchMove: false, // Disable manual sliding
  autoplay: false, // Prevent Swiper auto-sliding
});

// Get all slides and videos
const slides = document.querySelectorAll(".hero-slide");
const videos = document.querySelectorAll(".hero-slide video");
let progressInterval; // Store interval for clearing

// Function to update progress bar
function updateProgress(value) {
  document.documentElement.style.setProperty("--video-progress", `${value}%`);
}

// Function to track video progress
function trackVideoProgress(video) {
  clearInterval(progressInterval); // Clear existing progress updates

  const updateProgressBar = () => {
      if (!video.duration) return;
      const progress = (video.currentTime / video.duration) * 100;
      updateProgress(progress);
      if (!video.paused && !video.ended) {
          requestAnimationFrame(updateProgressBar);
      }
  };

  video.addEventListener("timeupdate", updateProgressBar);

  video.addEventListener("play", () => {
      updateProgress(0); // Reset progress at the start
      updateProgressBar(); // Start progress tracking
  });

  video.addEventListener("ended", () => {
      if (heroSlider.realIndex === slides.length - 1) {
          heroSlider.slideTo(0); // Go to first slide if on the last slide
      } else {
          heroSlider.allowSlideNext = true;
          heroSlider.slideNext();
      }
  });

  // Force restart video every time it's revisited
  video.currentTime = 0; // Reset video
  video.play().then(() => {
      heroSlider.allowSlideNext = false; // Prevent slide switching until video ends
  }).catch(err => console.warn("Video play warn:", err));
}

// Function to animate progress for images (0% to 100% in 3 seconds)
function animateImageProgress(duration = 3000) {
  let progress = 0;
  const intervalTime = 50; // Update every 50ms for smooth animation
  const step = (100 / (duration / intervalTime)); // Calculate step per interval

  clearInterval(progressInterval); // Clear any existing intervals
  progressInterval = setInterval(() => {
      progress += step;
      updateProgress(progress);
      if (progress >= 100) {
          clearInterval(progressInterval);
          if (heroSlider.realIndex === slides.length - 1) {
              heroSlider.slideTo(0); // Go to first slide if on the last slide
          } else {
              heroSlider.slideNext(); // Move to next slide after 3s
          }
      }
  }, intervalTime);
}


// Function to handle slide changes
async function handleSlideChange() {
  const currentSlide = slides[heroSlider.realIndex];
  const video = currentSlide.querySelector("video");
 const img = currentSlide.querySelector("img");
  // Pause and reset all videos
  videos.forEach((vid) => {
      vid.pause();
      vid.currentTime = 0;
  });

  if (video) {
      try {
          video.muted = true; // Ensure autoplay works in some browsers
          await video.play();
          trackVideoProgress(video);
      } catch (err) {
          console.warn("Video autoplay was blocked, waiting for user interaction...");
      }
  }

  if(img) {
    heroSlider.allowSlideNext = true; // Allow transition after 3s
    animateImageProgress(3000);
}
}

// Ensure first video/image starts progress on page load
window.addEventListener("load", () => {
  setTimeout(() => {
      const firstSlide = slides[0];
      const firstVideo = firstSlide?.querySelector("video");
      const firstImg = firstSlide?.querySelector("img");

      if (firstVideo) {
          firstVideo.currentTime = 0; // Reset video for fresh start
          firstVideo.play().then(() => {
              trackVideoProgress(firstVideo);
          }).catch(err => console.error("First video play error:", err));
      } else if (firstImg) {
          animateImageProgress(3000);
      }
  }, 500); // Small delay to ensure Swiper and video are ready
});

// Attach slide change event
heroSlider.on("slideChange", handleSlideChange);



const reviewSlider = new Swiper(".review-cards-slider", {
  spaceBetween: 20,
  // autoplay: {
  //   delay: 3000,
  // },
  loop: true,
  breakpoints: {
    1200: {
      slidesPerView: 4,
    },
    1024: {
      slidesPerView: 3,
    },
    768: {
      slidesPerView: 2,
    },
    600: {
      slidesPerView: 1.5,
    },
    450: {
      slidesPerView: 1,
    },
    360: {
      slidesPerView: 1,
    }
  },
  pagination: {
    el: ".review-swiper-pagination",
    clickable: true,
    type: "fraction",
  },
  navigation: {
    nextEl: ".review-swiper-next",
    prevEl: ".review-swiper-prev",
  },
});


// WELCOME CANADA SLIDERS 
const welcomeCardsSlider = new Swiper(".welcome-cards", {
  loop: true,
  navigation: {
    nextEl: ".welcome-swiper-next",
    prevEl: ".welcome-swiper-prev",
  },
  breakpoints: {
    1900: {
      slidesPerView: 5,
    },
    1440: {
      slidesPerView: 4,
    },
    1024: {
      slidesPerView: 3,
    },
    768: {
      slidesPerView: 2,
    },
    600: {
      slidesPerView: 1.5,
    },
    450: {
      slidesPerView: 1.2,
    },
    360: {
      slidesPerView: 1.1,
    },

  },
 
});


// WELCOME CANADA SLIDERS 
const WhatMakeUs = new Swiper(".what-make-us-cards", {
  loop: true,
  breakpoints: {
    1900: {
      slidesPerView: 5,
    },
    1440: {
      slidesPerView: 4,
    },
    1024: {
      slidesPerView: 3,
    },
    768: {
      slidesPerView: 2,
    },
    600: {
      slidesPerView: 1.5,
    },
    450: {
      slidesPerView: 1.2,
    },
    360: {
      slidesPerView: 1.1,
    },

  },
 
});



// WELCOME CANADA SLIDERS 
const whyUsSlier = new Swiper(".why-us-slider", {

  loop: true,
  breakpoints: {
    1900: {
      slidesPerView: 5,
      spaceBetween: 20,
    },
    1440: {
      slidesPerView: 5,
      spaceBetween: 20,
    },
    1024: {
      slidesPerView: 3.5,
      spaceBetween: 20,
    },
    768: {
      slidesPerView: 2.5,
      spaceBetween: 10,
    },
    600: {
      slidesPerView: 1.5,
      spaceBetween: 10,
    },
    450: {
      slidesPerView: 1.2,
      spaceBetween: 10,
    },
    360: {
      slidesPerView: 1.1,
      spaceBetween: 10,
    },

  },
 
});


/*

// Initialize Swiper
const heroSlider = new Swiper(".hero-slider", {
  loop: false, // Keep loop false
  effect: "fade",
  pagination: {
      el: ".hero-slider-pagination",
      clickable: true,
  },
  allowTouchMove: false, // Disable manual sliding
  autoplay: false, // Prevent Swiper auto-sliding
});

// Get all slides and videos
const slides = document.querySelectorAll(".hero-slide");
const videos = document.querySelectorAll(".hero-slide video");
let progressInterval; // Store interval for clearing

// Function to update progress bar
function updateProgress(value) {
  document.documentElement.style.setProperty("--video-progress", `${value}%`);
}

// Function to track video progress
function trackVideoProgress(video) {
  clearInterval(progressInterval); // Clear existing progress updates

  const updateProgressBar = () => {
      if (!video.duration) return;
      const progress = (video.currentTime / video.duration) * 100;
      updateProgress(progress);
      if (!video.paused && !video.ended) {
          requestAnimationFrame(updateProgressBar);
      }
  };

  video.addEventListener("timeupdate", updateProgressBar);

  video.addEventListener("play", () => {
      updateProgress(0); // Reset progress at the start
      updateProgressBar(); // Start progress tracking
  });

  video.addEventListener("ended", () => {
      if (heroSlider.realIndex === slides.length - 1) {
          heroSlider.slideTo(0); // Go to first slide if on the last slide
      } else {
          heroSlider.allowSlideNext = true;
          heroSlider.slideNext();
      }
  });

  // Force restart video every time it's revisited
  video.currentTime = 0; // Reset video
  video.play().then(() => {
      heroSlider.allowSlideNext = false; // Prevent slide switching until video ends
  }).catch(err => console.warn("Video play warn:", err));
}

// Function to animate progress for images (0% to 100% in 3 seconds)
function animateImageProgress(duration = 3000) {
  let progress = 0;
  const intervalTime = 50; // Update every 50ms for smooth animation
  const step = (100 / (duration / intervalTime)); // Calculate step per interval

  clearInterval(progressInterval); // Clear any existing intervals
  progressInterval = setInterval(() => {
      progress += step;
      updateProgress(progress);
      if (progress >= 100) {
          clearInterval(progressInterval);
          if (heroSlider.realIndex === slides.length - 1) {
              heroSlider.slideTo(0); // Go to first slide if on the last slide
          } else {
              heroSlider.slideNext(); // Move to next slide after 3s
          }
      }
  }, intervalTime);
}

// Function to handle slide changes
function handleSlideChange() {
  const currentSlide = slides[heroSlider.realIndex];
  const video = currentSlide.querySelector("video");
  const img = currentSlide.querySelector("img");

  // Reset progress and stop any running intervals
  updateProgress(0);
  clearInterval(progressInterval);

  // Pause all videos and reset them
  videos.forEach((vid) => {
      vid.pause();
      vid.currentTime = 0;
  });

  if (video) {
      trackVideoProgress(video);
  } else if (img) {
      heroSlider.allowSlideNext = true; // Allow transition after 3s
      animateImageProgress(3000);
  }
}

// Ensure first video/image starts progress on page load
window.addEventListener("load", () => {
  setTimeout(() => {
      const firstSlide = slides[0];
      const firstVideo = firstSlide.querySelector("video");
      const firstImg = firstSlide.querySelector("img");

      if (firstVideo) {
          firstVideo.currentTime = 0; // Reset video for fresh start
          firstVideo.play().then(() => {
              trackVideoProgress(firstVideo);
          }).catch(err => console.error("First video play error:", err));
      } else if (firstImg) {
          animateImageProgress(3000);
      }
  }, 500); // Small delay to ensure Swiper and video are ready
});

// Attach slide change event
heroSlider.on("slideChange", handleSlideChange);



*/