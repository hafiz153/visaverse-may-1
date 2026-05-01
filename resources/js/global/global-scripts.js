import Datepicker from 'vanillajs-datepicker/Datepicker';


// FAQ 
const faqAccordionItems = document.querySelectorAll('.faq-accordion-item');

faqAccordionItems.forEach((faqAccordion) => {
    faqAccordion.addEventListener("click", () => {
        // Close all other accordions
        faqAccordionItems.forEach((item) => {
            if (item !== faqAccordion) {
                item.classList.remove('show');
            }
        });

        // Toggle the clicked accordion
        faqAccordion.classList.toggle('show');
    });
});



const elem = document.querySelector('input[name="date"]');
const icon = document.querySelector('.date-icon');

if (elem) {
    const datepicker = new Datepicker(elem, {
        autohide: true,
        format: 'yyyy-mm-dd',
    });
    if (icon) {
        // Show datepicker when icon is clicked
        icon.addEventListener('click', function () {
            datepicker.show();
        });

    }
}


    // --- Start of Datepicker Logic ---

    // 1. Find all date icons on the page.
    const dateIcons = document.querySelectorAll('.date-icon');

    // 2. Loop through each icon found.
    dateIcons.forEach(function(iconElement) {
        
        // 3. For each icon, find the input field that comes directly before it.
        // This is a robust way to link an icon to its input without needing extra classes.
        const inputElement = iconElement.previousElementSibling;

        // 4. Make sure we found an input field before proceeding.
        if (inputElement && inputElement.tagName === 'INPUT') {
            
            // 5. Initialize a new, separate Datepicker instance for this specific input.
            const datepicker = new Datepicker(inputElement, {
                autohide: true,
                format: 'yyyy-mm-dd',
                // You can add other options here, like buttonClass, etc.
            });

            // 6. Add a click event listener TO THE ICON.
            // When this specific icon is clicked, it will show the datepicker for its linked input.
            iconElement.addEventListener('click', function() {
                datepicker.show();
            });
        }
    });

    // --- End of Datepicker Logic ---

    // Your multi-step form logic can remain here...
    const stepFormContainer = document.getElementById('step-form-container');
    // ...etc.




// SCROLLING ISSUES 
const NAVBAR_OFFSET = -130; // Adjust for your fixed navbar height

  document.addEventListener("DOMContentLoaded", function () {
    const currentPath = window.location.pathname;
    const hash = window.location.hash?.substring(1);

    // Prevent browser from jumping to the anchor by default
    if (hash) {
      // Remove hash from URL temporarily to block native scroll
      const url = window.location.href.replace(window.location.hash, '');
      history.replaceState(null, '', url);
    }

    // Handle click on anchor links
    document.querySelectorAll('a[href*="#"]').forEach(link => {
      link.addEventListener("click", function (e) {
        const href = this.getAttribute("href");
        const [path, hashTarget] = href.split("#");

        if (!hashTarget) return;

        // Inter-page navigation
        if (path !== currentPath) {
          sessionStorage.setItem("pendingScrollTarget", hashTarget);
        } else {
          // Same-page scroll
          const el = document.getElementById(hashTarget);
          if (el) {
            e.preventDefault();
            const y = el.getBoundingClientRect().top + window.scrollY + NAVBAR_OFFSET;
            window.scrollTo({ top: y, behavior: "smooth" });
            history.pushState(null, null, `#${hashTarget}`);
          }
        }
      });
    });

    // On page load: handle stored scroll
    const pendingId = sessionStorage.getItem("pendingScrollTarget");
    const finalTargetId = pendingId || hash;

    if (finalTargetId) {
      const scrollToTarget = () => {
        const el = document.getElementById(finalTargetId);
        if (el) {
          const y = el.getBoundingClientRect().top + window.scrollY + NAVBAR_OFFSET;
          window.scrollTo({ top: y, behavior: "smooth" });

          // Update URL only if it came from sessionStorage
          if (pendingId) {
            history.replaceState(null, '', `#${finalTargetId}`);
            sessionStorage.removeItem("pendingScrollTarget");
          }
        }
      };

      // Delay scroll to let layout/rendering stabilize
      setTimeout(scrollToTarget, 100);
    }
  });
  

document.addEventListener("DOMContentLoaded", () => {
    const sections = document.querySelectorAll("section");
    const modalOverlay = document.querySelector(".modal-overlay");
    const closedPopups = new Set();

    function attachCloseButton(popup, popupId) {
        const closeBtn = popup.querySelector(".close, .popup-close");

        if (closeBtn && !closeBtn.dataset.listenerAttached) {
            closeBtn.addEventListener("click", () => closePopup(popup, popupId));
            closeBtn.dataset.listenerAttached = "true";
        }
    }

    function closePopup(popup, popupId) {
        popup.classList.remove("active");
        closedPopups.add(popupId);

        if (popup.dataset.type === "modal") {
            const otherOpenModals = document.querySelectorAll(".popup-ads-banner.modal.active");
            if (otherOpenModals.length <= 1) {
                document.documentElement.style.overflow = "";
                if (modalOverlay) modalOverlay.classList.remove("active");
            }
        }
    }

    // Close when clicking overlay
    if (modalOverlay && !modalOverlay.dataset.listenerAttached) {
        modalOverlay.addEventListener("click", () => {
            const openModals = document.querySelectorAll(".popup-ads-banner.modal.active");

            openModals.forEach(modal => {
                const popupId = `${modal.dataset.popupFor}-${modal.dataset.type}`;
                closePopup(modal, popupId);
            });

            document.documentElement.style.overflow = "";
            modalOverlay.classList.remove("active");
        });

        modalOverlay.dataset.listenerAttached = "true";
    }

    // Intersection Observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;

            const section = entry.target;
            const classList = Array.from(section.classList);

            classList.forEach(cls => {
                const relatedPopups = document.querySelectorAll(`.popup-ads-banner[data-popup-for="${cls}"]`);

                relatedPopups.forEach((popup, index) => {
                    const popupId = `${cls}-${popup.dataset.type}`;
                    if (closedPopups.has(popupId)) return;

                    popup.style.zIndex = 100000 + index;
                    popup.classList.add("active");

                    attachCloseButton(popup, popupId);

                    if (popup.dataset.type === "modal") {
                        document.documentElement.style.overflow = "hidden";
                        if (modalOverlay) modalOverlay.classList.add("active");
                    }
                });
            });
        });
    }, { threshold: 0.2 });

    sections.forEach(section => observer.observe(section));

    // Initial visibility check
function checkInitialVisibleSections() {
    sections.forEach(section => {
        const rect = section.getBoundingClientRect();
        const isVisible = rect.top < window.innerHeight && rect.bottom > 0;

        if (!isVisible) return;

        const classList = Array.from(section.classList);

        classList.forEach(cls => {
            const relatedPopups = document.querySelectorAll(`.popup-ads-banner[data-popup-for="${cls}"]`);

            relatedPopups.forEach((popup, index) => {
                const popupId = `${cls}-${popup.dataset.type}`;

                // Add 10-second delay before showing the popup
                setTimeout(() => {
                    // Check if popup was closed AFTER the timeout was scheduled
                    // This prevents the popup from showing again if user closed it during the delay
                    if (closedPopups.has(popupId)) return;

                    popup.style.zIndex = 100000 + index;
                    popup.classList.add("active");

                    attachCloseButton(popup, popupId);

                    if (popup.dataset.type === "modal") {
                        document.documentElement.style.overflow = "hidden";
                        if (modalOverlay) modalOverlay.classList.add("active");
                    }
                }, 10000); // 10 seconds delay
            });
        });
    });
}

    let attempts = 0;
    const maxAttempts = 20;

    function waitForAdsAndCheck() {
        const popupContainer = document.getElementById("popup-ads-container");
        const hasPopups = popupContainer && popupContainer.children.length > 0;

        if (hasPopups) {
            checkInitialVisibleSections();
        } else if (attempts < maxAttempts) {
            attempts++;
            setTimeout(waitForAdsAndCheck, 500);
        } else {
            checkInitialVisibleSections();
        }
    }

    setTimeout(waitForAdsAndCheck, 500);
});

  


  // Language Switcher 



const button = document.getElementById("language-switch-btn");
const menu = document.getElementById("languageMenu");

if (button && menu) {
  // Toggle dropdown on button click
  button.addEventListener("click", function (e) {
    e.preventDefault();
    e.stopPropagation(); // Prevent click from bubbling to document
    menu.style.display = menu.style.display === "block" ? "none" : "block";
  });

  // Close dropdown on clicking outside
  document.addEventListener("click", function (e) {
    if (!button.contains(e.target) && !menu.contains(e.target)) {
      menu.style.display = "none";
    }
  });


  menu.querySelectorAll("li").forEach(item => {
    item.addEventListener("click", () => {
      button.innerHTML = `
        ${item.innerText} 
        <span class="arrow">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_2661_1586)">
              <path d="M15.5 8L10 13L4.5 8" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <defs>
              <clipPath id="clip0_2661_1586">
                <rect width="20" height="20" fill="white"/>
              </clipPath>
            </defs>
          </svg>
        </span>`;
      menu.style.display = "none";
    });
  });

}
