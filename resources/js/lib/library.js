// import Lenis from "lenis";

// // Initialize Lenis
// const lenis = new Lenis({
//     smooth: true
// });

// // Use requestAnimationFrame to continuously update the scroll
// function raf(time) {
//     lenis.raf(time);
//     requestAnimationFrame(raf);
// }

// requestAnimationFrame(raf);

// document.addEventListener("DOMContentLoaded", function () {
//     const leadershipCards = document.querySelectorAll(".leadership-card");
//     const modal = document.getElementById("visa-modal");
//     const modalContent = modal.querySelector(".modal-content");
//     const modalBody = modal.querySelector(".card-body"); // Targeting the scrollable body

//     // Function to disable Lenis scrolling
//     function disableLenisScroll() {
//         lenis.stop();
//         document.body.style.overflow = "hidden"; // Also disable native scrolling
//     }

//     // Function to enable Lenis scrolling
//     function enableLenisScroll() {
//         lenis.start();
//         document.body.style.overflow = ""; // Restore native scrolling
//     }

//     // Truncate text and add "Read More" button
//     leadershipCards.forEach((card) => {
//         const userDescription = card.querySelector(".user-description");
//         if (userDescription) {
//             const fullText = userDescription.innerText.trim();
//             const maxLength = 120; // Adjust character limit as needed

//             if (fullText.length > maxLength) {
//                 const truncatedText = fullText.substring(0, maxLength) + "...";
//                 userDescription.innerHTML = truncatedText + ' <button class="read-more-btn">Read More</button>';
//             }
//         }
//     });

//     // Add event listener for "Read More" buttons
//     document.addEventListener("click", function (event) {
//         if (event.target.classList.contains("read-more-btn")) {
//             const card = event.target.closest(".leadership-card");
//             const template = card.querySelector("template");

//             if (template) {
//                 const templateContent = template.content.cloneNode(true);
//                 modalContent.innerHTML = ""; // Clear previous content
//                 modalContent.appendChild(templateContent);
//                 modal.classList.add("active"); // Open modal
//                 disableLenisScroll(); // Disable Lenis scrolling
//             }
//         }
//     });

//     // Close modal when clicking outside the modal content
//     modal.addEventListener("click", function (event) {
//         if (!modalContent.contains(event.target)) {
//             modal.classList.remove("active");
//             enableLenisScroll(); // Enable Lenis scrolling
//         }
//     });

//     // Allow scrolling inside the modal while Lenis is disabled
//     modalBody.addEventListener("wheel", function (event) {
//         event.stopPropagation(); // Prevent Lenis from interfering with modal scrolling
//     });

//     modalBody.addEventListener("touchmove", function (event) {
//         event.stopPropagation(); // Same for touch devices
//     });
// });
