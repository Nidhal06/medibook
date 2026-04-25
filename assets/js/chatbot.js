const chatSessionId = getChatSessionId();
const defaultWelcomeMessage =
    "Bonjour, je suis l'assistant MediBook. Comment puis-je vous aider aujourd'hui ?";

function appendChatMessage(role, content) {
    const container = qs("#chatMessages");
    if (!container) return;

    const bubble = document.createElement("div");
    bubble.className = `bubble ${role}`;
    bubble.textContent = content;
    container.appendChild(bubble);
    container.scrollTop = container.scrollHeight;
}

function showTypingIndicator() {
    const container = qs("#chatMessages");
    const indicator = document.createElement("div");
    indicator.className = "bubble assistant";
    indicator.id = "typingIndicator";
    indicator.innerHTML =
        '<div class="typing"><span></span><span></span><span></span></div>';
    container.appendChild(indicator);
    container.scrollTop = container.scrollHeight;
}

function hideTypingIndicator() {
    const indicator = qs("#typingIndicator");
    if (indicator) indicator.remove();
}

async function loadChatHistory() {
    const response = await chargerJSON(
        `/api/chat/history.php?session_id=${encodeURIComponent(chatSessionId)}`,
    );
    const messages = response.data || [];
    messages.forEach((message) => {
        appendChatMessage(
            message.role === "USER" ? "user" : "assistant",
            message.content || "",
        );
    });

    return messages.length;
}

async function sendChatMessage(event) {
    event.preventDefault();
    const input = qs("#chatInput");
    const message = input.value.trim();
    if (!message) return;

    appendChatMessage("user", message);
    input.value = "";
    showTypingIndicator();

    const response = await envoyerDonnees("/api/chat/send.php", {
        message,
        session_id: chatSessionId,
    });

    hideTypingIndicator();
    if (response.reply) {
        appendChatMessage("assistant", response.reply);
        if (response.assistant_unavailable) {
            afficherAlerte(
                "Le service IA est indisponible pour le moment.",
                "info",
            );
        }
    } else {
        appendChatMessage(
            "assistant",
            response.error || "Une erreur est survenue.",
        );
    }
}

document.addEventListener("DOMContentLoaded", async () => {
    if (!qs("#chatMessages")) return;
    const historyCount = await loadChatHistory();
    if (historyCount === 0) {
        appendChatMessage("assistant", defaultWelcomeMessage);
    }
    qs("#chatForm").addEventListener("submit", sendChatMessage);
});
