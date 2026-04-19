<!-- Floating Chatbot Toggle Button -->
<div class="position-fixed shadow-lg d-flex align-items-center justify-content-center chatbot-pulse" 
     id="chatbot-toggle"
     style="bottom: 30px; right: 30px; width: 65px; height: 65px; border-radius: 50%; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); cursor: pointer; z-index: 1050; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
    <i class="bi bi-chat-right-dots-fill text-white fs-2"></i>
</div>

<!-- Chatbot Window -->
<div class="position-fixed shadow-2xl rounded-4 overflow-hidden d-none chatbot-window-animation"
     id="chatbot-window"
     style="bottom: 110px; right: 30px; width: 380px; max-width: calc(100vw - 60px); height: 550px; max-height: calc(100vh - 180px); z-index: 2000; display: flex; flex-direction: column; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
    
    <!-- Header -->
    <div class="text-white p-4 d-flex justify-content-between align-items-center flex-shrink-0" style="height: 85px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div class="d-flex align-items-center">
            <div class="bg-white p-2 rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-robot fs-4 text-primary"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold">UniConnect AI</h6>
                <small class="text-white-50 d-flex align-items-center">
                    <span class="d-inline-block bg-success rounded-circle me-1 animate-pulse" style="width: 8px; height: 8px;"></span>
                    Online
                </small>
            </div>
        </div>
        <button id="chatbot-close" class="btn btn-link text-white p-0 opacity-75 hover-opacity-100 transition-all border-0 shadow-none">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    <!-- Language Selector -->
    <div class="p-2 border-bottom bg-white-50 backdrop-blur-sm shadow-sm" style="z-index: 10;">
        <div class="input-group input-group-sm px-2">
            <span class="input-group-text bg-transparent border-0 text-muted p-0 me-2"><i class="bi bi-translate"></i></span>
            <select id="chat-lang" class="form-select border-0 bg-transparent fw-semibold text-secondary shadow-none p-0" style="cursor: pointer;">
                <option value="en">English (default)</option>
                <option value="ar">العربية (Arabic)</option>
                <option value="sd">سنڌي (Sindhi)</option>
                <option value="ur">اردو (Urdu)</option>
            </select>
        </div>
    </div>

    <!-- Messages Container -->
    <div id="chat-messages" class="flex-grow-1 p-4 overflow-auto custom-scrollbar d-flex flex-column gap-3" style="background: rgba(248, 249, 250, 0.4);">
        <div class="message-wrapper assistant">
            <div class="message-bubble assistant shadow-sm">
                👋 Hello! I'm your **UniConnect assistant**. <br><br>
                I can help you with **Scholarships**, **University admissions**, and how to use our **Eligibility Checker**. How can I help you today?
            </div>
            <div class="message-meta">Assistant • Now</div>
        </div>
    </div>

    <!-- Input Area -->
    <div class="p-3 bg-white border-top shadow-lg" style="margin-top: auto;">
        <div class="input-group bg-light rounded-pill p-1 border shadow-inner transition-all focus-within-shadow">
            <input type="text" id="chat-input" class="form-control border-0 bg-transparent px-4 py-2 shadow-none" placeholder="Ask me something..." style="font-size: 0.95rem;">
            <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center shadow-md p-0" 
                    id="chat-send" 
                    style="width: 42px; height: 42px; margin: 2px; transition: transform 0.2s ease;">
                <i class="bi bi-send-fill text-white fs-5"></i>
            </button>
        </div>
        <div class="text-center mt-2">
            <small class="text-muted opacity-50" style="font-size: 0.65rem; letter-spacing: 0.5px; text-transform: uppercase;">Powered by Groq LPU Engine</small>
        </div>
    </div>
</div>

<style>
    /* Styling & Animations */
    .chatbot-pulse {
        animation: pulse-blue 3s infinite;
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    @keyframes pulse-blue {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(79, 172, 254, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 15px rgba(79, 172, 254, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(79, 172, 254, 0); }
    }

    .chatbot-window-animation {
        transition: all 0.4s cubic-bezier(0.19, 1, 0.22, 1);
        transform: translateY(30px) scale(0.95);
        opacity: 0;
        pointer-events: none;
        display: none !important;
    }

    .chatbot-window-animation.show-window {
        transform: translateY(0) scale(1);
        opacity: 1;
        pointer-events: auto;
        display: flex !important;
    }

    .message-wrapper {
        margin-bottom: 5px;
        max-width: 85%;
        opacity: 0;
        transform: translateY(15px);
        animation: message-appear 0.4s forwards cubic-bezier(0.2, 0.8, 0.2, 1.15);
    }

    @keyframes message-appear {
        to { opacity: 1; transform: translateY(0); }
    }

    .message-wrapper.user {
        align-self: flex-end;
    }

    .message-bubble {
        padding: 14px 20px;
        border-radius: 22px;
        font-size: 0.95rem;
        line-height: 1.6;
        position: relative;
    }

    .message-bubble.assistant {
        background: white;
        color: #334155;
        border-bottom-left-radius: 4px;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .message-bubble.user {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
        border-bottom-right-radius: 4px;
        box-shadow: 0 5px 15px rgba(30, 60, 114, 0.15);
    }

    .message-meta {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 6px;
        padding: 0 8px;
        font-weight: 500;
    }

    .message-wrapper.user .message-meta {
        text-align: right;
    }

    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }

    /* Typing Dots Animation */
    .typing-dots {
        display: flex;
        gap: 5px;
        padding: 8px 10px;
        align-items: center;
    }
    .dots {
        width: 8px;
        height: 8px;
        background: #4facfe;
        border-radius: 50%;
        animation: typing-jump 1.4s infinite ease-in-out;
    }
    .dots:nth-child(1) { animation-delay: 0s; }
    .dots:nth-child(2) { animation-delay: 0.2s; }
    .dots:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typing-jump {
        0%, 100% { transform: translateY(0); opacity: 0.4; }
        50% { transform: translateY(-6px); opacity: 1; }
    }

    #chatbot-toggle:hover {
        transform: scale(1.08) rotate(5deg);
    }

    #chat-send:active {
        transform: scale(0.9);
    }

    .focus-within-shadow:focus-within {
        border-color: #4facfe !important;
        box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.15) !important;
    }

    .transition-all { transition: all 0.3s ease; }
    .hover-opacity-100:hover { opacity: 1 !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('chatbot-toggle');
    const closeBtn = document.getElementById('chatbot-close');
    const chatWindow = document.getElementById('chatbot-window');
    const sendBtn = document.getElementById('chat-send');
    const inputField = document.getElementById('chat-input');
    const messagesContainer = document.getElementById('chat-messages');

    // Toggle Chat Window logic
    function toggleChat() {
        if (chatWindow.classList.contains('d-none')) {
            chatWindow.classList.remove('d-none');
            setTimeout(() => {
                chatWindow.classList.add('show-window');
                inputField.focus();
            }, 10);
        } else {
            chatWindow.classList.remove('show-window');
            setTimeout(() => {
                chatWindow.classList.add('d-none');
            }, 400);
        }
    }

    toggleBtn.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    /**
     * Appends a message bubble with metadata.
     */
    function appendMessage(text, isUser = false) {
        const wrapper = document.createElement('div');
        wrapper.className = isUser ? 'message-wrapper user' : 'message-wrapper assistant';

        const bubble = document.createElement('div');
        bubble.className = isUser ? 'message-bubble user' : 'message-bubble assistant shadow-sm';
        
        // Handle markdown-like bolding for visual flair
        bubble.innerHTML = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
        
        const meta = document.createElement('div');
        meta.className = 'message-meta';
        const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        meta.textContent = (isUser ? 'You' : 'UniConnect AI') + ' • ' + now;

        wrapper.appendChild(bubble);
        wrapper.appendChild(meta);
        messagesContainer.appendChild(wrapper);
        
        // Trigger scroll with smooth behavior
        messagesContainer.scrollTo({
            top: messagesContainer.scrollHeight,
            behavior: 'smooth'
        });
        
        return wrapper;
    }

    /**
     * Shows the typing dots indicator.
     */
    function showTypingIndicator() {
        const wrapper = document.createElement('div');
        wrapper.id = 'typing-indicator';
        wrapper.className = 'message-wrapper assistant';
        wrapper.innerHTML = `
            <div class="message-bubble assistant shadow-sm" style="display: inline-block;">
                <div class="typing-dots">
                    <div class="dots"></div>
                    <div class="dots"></div>
                    <div class="dots"></div>
                </div>
            </div>
        `;
        messagesContainer.appendChild(wrapper);
        messagesContainer.scrollTo({
            top: messagesContainer.scrollHeight,
            behavior: 'smooth'
        });
        return wrapper;
    }

    /**
     * Main communication function.
     */
    async function sendMessageToBot() {
        const message = inputField.value.trim();
        if (!message) return;

        appendMessage(message, true);
        inputField.value = '';
        inputField.disabled = true;

        const typingIndicator = showTypingIndicator();

        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
            const language = document.getElementById('chat-lang').value;

            const response = await fetch("{{ route('chatbot.message') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ 
                    message: message,
                    language: language
                })
            });

            if (!response.ok) throw new Error(`HTTP_${response.status}`);

            const data = await response.json();
            if (typingIndicator) typingIndicator.remove();
            
            if (data.reply) {
                appendMessage(data.reply, false);
            } else {
                throw new Error('MISSING_REPLY');
            }

        } catch (error) {
            if (typingIndicator) typingIndicator.remove();
            console.error('Chatbot Error:', error);
            
            let errMsg = "⚠️ Network error. Please try again.";
            if (error.message === 'HTTP_419') errMsg = "⚠️ Session expired. Refresh page.";
            if (error.message === 'HTTP_500') errMsg = "⚠️ Server issue. Please wait.";
            
            appendMessage(errMsg, false);
        } finally {
            inputField.disabled = false;
            inputField.focus();
        }
    }

    sendBtn.addEventListener('click', sendMessageToBot);
    inputField.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessageToBot();
    });
});
</script>
