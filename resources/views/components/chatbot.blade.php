<!-- Floating Chatbot Toggle Button -->
<div class="position-fixed shadow-lg d-flex align-items-center justify-content-center" 
     id="chatbot-toggle"
     style="bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); cursor: pointer; z-index: 1000; transition: transform 0.2s;">
    <i class="bi bi-chat-dots-fill text-white fs-3"></i>
</div>

<!-- Chatbot Window -->
<div class="position-fixed shadow-lg rounded-4 overflow-hidden d-none glass-card"
     id="chatbot-window"
     style="bottom: 105px; right: 30px; width: 350px; height: 500px; z-index: 1000; display: flex; flex-direction: column; background: white;">
    
    <!-- Header -->
    <div class="text-white p-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
        <div class="d-flex align-items-center">
            <i class="bi bi-robot fs-4 me-2"></i>
            <h6 class="mb-0 fw-bold">UniConnect Assistant</h6>
        </div>
        <button id="chatbot-close" class="btn btn-sm text-white"><i class="bi bi-x-lg"></i></button>
    </div>

    <!-- Language Selector -->
    <div class="p-2 border-bottom bg-light">
        <select id="chat-lang" class="form-select form-select-sm border-0 shadow-sm fw-bold text-secondary">
            <option value="en">English</option>
            <option value="es">Español (Spanish)</option>
            <option value="fr">Français (French)</option>
            <option value="zh">中文 (Chinese)</option>
            <option value="ar">العربية (Arabic)</option>
        </select>
    </div>

    <!-- Messages Container -->
    <div id="chat-messages" class="flex-grow-1 p-3 overflow-auto" style="background: #f9fbfd;">
        <div class="mb-3 w-75">
            <div class="bg-primary text-white p-3 rounded-3 shadow-sm" style="border-bottom-left-radius: 0 !important;">
                Hello! I am your AI assistant. How can I help you regarding admissions or scholarships today?
            </div>
            <div class="text-muted small mt-1">Assistant</div>
        </div>
    </div>

    <!-- Input Area -->
    <div class="p-3 border-top bg-white">
        <div class="input-group">
            <input type="text" id="chat-input" class="form-control rounded-start-pill border-primary border-opacity-50" placeholder="Type a message...">
            <button class="btn btn-primary rounded-end-pill px-3" id="chat-send">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('chatbot-toggle');
    const closeBtn = document.getElementById('chatbot-close');
    const chatWindow = document.getElementById('chatbot-window');
    const sendBtn = document.getElementById('chat-send');
    const inputField = document.getElementById('chat-input');
    const messagesContainer = document.getElementById('chat-messages');
    const langSelect = document.getElementById('chat-lang');

    // Toggle logic
    toggleBtn.addEventListener('click', () => {
        chatWindow.classList.toggle('d-none');
        chatWindow.classList.toggle('d-flex');
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.classList.add('d-none');
        chatWindow.classList.remove('d-flex');
    });

    function addMessage(text, isUser = false) {
        const wrapper = document.createElement('div');
        wrapper.className = isUser ? 'mb-3 w-75 ms-auto' : 'mb-3 w-75';

        const bubble = document.createElement('div');
        bubble.className = isUser ? 'bg-light text-dark p-3 rounded-3 border shadow-sm' : 'bg-primary text-white p-3 rounded-3 shadow-sm';
        
        if (isUser) {
            bubble.style.borderBottomRightRadius = '0';
        } else {
            bubble.style.borderBottomLeftRadius = '0';
        }
        
        bubble.textContent = text;
        wrapper.appendChild(bubble);

        const label = document.createElement('div');
        label.className = isUser ? 'text-muted small mt-1 text-end' : 'text-muted small mt-1';
        label.textContent = isUser ? 'You' : 'Assistant';
        wrapper.appendChild(label);

        messagesContainer.appendChild(wrapper);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    async function sendMessage() {
        const text = inputField.value.trim();
        const lang = langSelect.value;
        if (!text) return;

        addMessage(text, true);
        inputField.value = '';
        inputField.disabled = true;

        // Fetch API request
        try {
            const response = await fetch("{{ route('chatbot.message') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: text, language: lang })
            });
            const data = await response.json();
            addMessage(data.data.reply, false);
        } catch (err) {
            addMessage("⚠️ Error: Could not connect to the assistant server.", false);
        } finally {
            inputField.disabled = false;
            inputField.focus();
        }
    }

    sendBtn.addEventListener('click', sendMessage);
    inputField.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });
});
</script>
