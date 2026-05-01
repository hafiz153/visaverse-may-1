document.addEventListener("DOMContentLoaded", function () {
    function initializeCardModals({ cardSelector, modalId, maxTextLength = 120, buttonLabel = "Read More" }) {
        const cards = document.querySelectorAll(cardSelector);
        const modal = document.getElementById(modalId);
        const modalContent = modal?.querySelector(".modal-content");
        // Ensure closeBtn is always accessible, even if modalContent is cleared
        const closeBtn = modal?.querySelector(".close-visa-modal");

        let scrollPosition = 0; // Variable to store the scroll position

        // Scroll Management Functions using position: fixed
        const disableScroll = () => {
            scrollPosition = window.scrollY; // Capture current scroll position
            document.body.style.top = `-${scrollPosition}px`; // Set top to negative scroll
            document.body.style.position = 'fixed'; // Fix body position
            document.body.style.width = '100%'; // Ensure body takes full width
            // Add padding-right to body to prevent content shift if scrollbar disappears
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            document.body.style.paddingRight = `${scrollbarWidth}px`;
        };

        const enableScroll = () => {
            document.body.style.position = ''; // Remove fixed position
            document.body.style.top = ''; // Remove top offset
            document.body.style.width = ''; // Remove width
            document.body.style.paddingRight = ''; // Remove padding
            window.scrollTo(0, scrollPosition); // Restore scroll position
        };

        // Truncate descriptions and add "Read More" button
        cards.forEach((card) => {
            const userDescription = card.querySelector(".user-description");
            if (userDescription) {
                const fullText = userDescription.innerText.trim();

                if (fullText.length > maxTextLength) {
                    const truncatedText = fullText.substring(0, maxTextLength) + "...";
                    userDescription.innerHTML = truncatedText + ` <button class="read-more-btn text-blue-600 hover:text-blue-800 font-medium cursor-pointer focus:outline-none">${buttonLabel}</button>`;
                }
            }
        });

        // Event listener for "Read More" buttons
        document.addEventListener("click", function (event) {
            if (event.target.classList.contains("read-more-btn")) {
                const card = event.target.closest(cardSelector);
                const template = card.querySelector("template");
                if (template && modal && modalContent) {
                    const templateContent = template.content.cloneNode(true);

                    // Clear modal content and re-append the close button and new content
                    modalContent.innerHTML = "";
                    modalContent.appendChild(closeBtn); // Re-append the existing close button
                    modalContent.appendChild(templateContent);

                    modal.classList.add("active");
                    disableScroll(); // Disable scroll when modal opens
                }
            }
        });

        // Close modal events
        modal?.addEventListener("click", function (event) {
            // Check if the click was outside the modal content area
            if (modalContent && !modalContent.contains(event.target) && modal.classList.contains("active")) {
                closeModal();
            }
        });

        closeBtn?.addEventListener("click", function () {
            closeModal();
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && modal && modal.classList.contains("active")) {
                closeModal();
            }
        });

        function closeModal() {
            if (modal) {
                modal.classList.remove("active");
                enableScroll(); // Enable scroll when modal closes
            }
        }
    }

    // Initialize for both types of cards
    initializeCardModals({
        cardSelector: ".leadership-card",
        modalId: "visa-modal",
        maxTextLength: 120,
        buttonLabel: "Read More",
    });

    initializeCardModals({
        cardSelector: ".member-card",
        modalId: "visa-modal",
        maxTextLength: 120,
        buttonLabel: "See Details",
    });
});