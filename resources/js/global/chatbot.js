const chatPopup = document.getElementById("chat-popup");
const chatClose = document.getElementById("close-chat");
const chatBox = document.getElementById("chatBox");
const chatInput = document.getElementById("chatInput");
const chatToggleBtn = document.getElementById("chat-btn");
const sendMessageBtn = document.getElementById("send-message-btn");
const closeBtn = document.querySelector(".indicator-close-btn");
const indicator = document.querySelector(".chat-bot-indicator");

if (closeBtn) {
    closeBtn.addEventListener("click", function () {
        indicator.style.display = "none";
    });
}

function toggleChat() {
    chatPopup.style.display =
        chatPopup.style.display === "flex" ? "none" : "flex";
    if (indicator) {
        indicator.style.display = "none";
    }
}

async function sendMessage() {
    const query = chatInput.value.trim();
    if (!query) return;

    // Call the updated appendMessage function without "You"
    appendMessage(query, "user-msg");

    // $("#disclaimer").hide();

    chatInput.value = "";
    try {
        const res = await fetch(
            "https://notionhive-visaverse-chatbot.hf.space/ask",
            {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ query }),
            }
        );

        const data = await res.json();

        // Call the updated appendMessageHTML function without "Noah"
        appendMessageHTML(data.answer, "bot-msg");
    } catch (err) {
        // Call the updated appendMessage function for the error message
        appendMessage("Sorry, I couldn’t fetch an answer.", "bot-msg");
    }
}

// Updated function: removed the 'sender' parameter
function appendMessage(text, className) {
    const div = document.createElement("div");
    div.className = `chat-msg ${className}`;
    // Updated innerHTML: no longer includes the sender span
    div.innerHTML = escapeHTML(text); // Assuming you have an escapeHTML function
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}

// Updated function: removed the 'sender' parameter
function appendMessageHTML(html, className) {
    const div = document.createElement("div");
    div.className = `chat-msg ${className}`;
    // Updated innerHTML: no longer includes the sender span
    div.innerHTML = html;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}

// This is important to prevent XSS attacks from user input.
function escapeHTML(str) {
    return str.replace(
        /[&<>'"]/g,
        (tag) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                "'": "&#39;",
                '"': "&quot;",
            }[tag] || tag)
    );
}

if (chatToggleBtn) {
    chatToggleBtn.addEventListener("click", toggleChat);
}
if (chatClose) {
    chatClose.addEventListener("click", toggleChat);
}

if (chatInput) {
    // Allow pressing Enter to send
    chatInput.addEventListener("keydown", function (e) {
        if (e.key === "Enter") sendMessage();
    });
}

if (sendMessageBtn) {
    sendMessageBtn.addEventListener("click", sendMessage);
}
