/**********************************************************/
/********* ADJUSTING HEADER/MOBILE NAV HEIGHT *************/
/***********************************************************/
document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector(".header");
  const headerHeightAdjustor = document?.querySelector(".header-height");
  const mobileNav = document.querySelector(".mobile-nav");

  function updateHeights() {
      if (header) {
          const navHeight = header.offsetHeight;
          document.documentElement.style.setProperty('--header-height', `${navHeight}px`);
          if (headerHeightAdjustor) {
              headerHeightAdjustor.style.marginTop = `${navHeight}px`;
          }
          if (mobileNav) {
              mobileNav.style.top = `${navHeight}px`;
              mobileNav.style.height = `calc(100dvh - ${navHeight}px)`;
          }
      }
  }

  // Debounce function to limit the rate of execution
  function debounce(func, wait) {
      let timeout;
      return function (...args) {
          const context = this;
          clearTimeout(timeout);
          timeout = setTimeout(() => func.apply(context, args), wait);
      };
  }

  // Initial height set
  setTimeout(updateHeights, 100);

  // Update heights on window resize with debounce
  window.addEventListener("resize", debounce(updateHeights, 200));

  // Update heights on scroll with debounce
  window.addEventListener("scroll", debounce(updateHeights, 200));
});

document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.getElementById("menu-toggle");
  const mobileNav = document.getElementById("mobile-nav");
  const pageWrapper = document.querySelector("html");

  let navIsOpen = false;

  function closeMobileNav() {
    mobileNav.classList.remove("show");
    menuToggle.classList.remove("active");
    pageWrapper.style.height = "";
    pageWrapper.style.overflow = "";
    pageWrapper.removeAttribute("data-lenis-prevent");
    navIsOpen = false;
  }

  if (menuToggle && mobileNav) {
    menuToggle.addEventListener("click", function () {
      mobileNav.classList.toggle("show");
      menuToggle.classList.toggle("active");
      navIsOpen = !navIsOpen;

      if (navIsOpen) {
        pageWrapper.style.height = "100svh";
        pageWrapper.style.overflow = "hidden";
        pageWrapper.setAttribute("data-lenis-prevent", "true");
      } else {
        closeMobileNav();
      }
    });
  }

  // Mobile Menu dropdown toggle (does not close nav)
  const mobileDropdown = document.querySelectorAll('.mobile-dropdown-item');
  mobileDropdown.forEach((mainDropdown) => {
    mainDropdown.querySelector('.nav-link').addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();

      mobileDropdown.forEach((item) => {
        if (item !== mainDropdown) item.classList.remove('show');
      });

      mainDropdown.classList.toggle('show');
    });
  });

  // Sub-menu: accordion toggle only when there is nested content; leaf links must navigate.
  const subMobileDropdown = document.querySelectorAll('.sub-mobile-dropdown-item');
  subMobileDropdown.forEach((subMenuDropdown) => {
    const toggleLink = subMenuDropdown.querySelector('.nav-link');
    if (!toggleLink) {
      return;
    }

    const hasNestedPanel = subMenuDropdown.querySelector('.sub-mobile-dropdown-content');
    if (!hasNestedPanel) {
      toggleLink.addEventListener('click', () => {
        closeMobileNav();
      });
      return;
    }

    toggleLink.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();

      const siblings = subMenuDropdown.parentElement.querySelectorAll('.sub-mobile-dropdown-item');
      siblings.forEach((sibling) => {
        if (sibling !== subMenuDropdown) sibling.classList.remove('show');
      });

      subMenuDropdown.classList.toggle('show');
    });
  });

  // Actual link clicks inside the inner submenu should close the mobile nav
  const innerLinks = document.querySelectorAll('.sub-mobile-dropdown-content-inner .nav-link');
  innerLinks.forEach((link) => {
    link.addEventListener('click', () => {
      closeMobileNav();
    });
  });

  // Desktop Hover: Lock scroll on hover for sub-menus
  const desktopDropdownItems = document.querySelectorAll('.dropdown-item, .sub-menu');
  const mainArea = document.querySelector('.mainarea');
  
  desktopDropdownItems.forEach((item) => {
    item.addEventListener('mouseenter', () => {
      // Calculate scrollbar width safely before applying no-scroll
      if (!pageWrapper.classList.contains('no-scroll') && pageWrapper.style.overflow !== 'hidden') {
        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
      }
      
      pageWrapper.classList.add('no-scroll');
      pageWrapper.setAttribute('data-lenis-prevent', 'true');
      if (mainArea) {
        mainArea.classList.add('is-hover');
      }
    });
    item.addEventListener('mouseleave', () => {
      pageWrapper.classList.remove('no-scroll');
      pageWrapper.removeAttribute('data-lenis-prevent');
      if (mainArea) {
        mainArea.classList.remove('is-hover');
      }
    });
  });
});
