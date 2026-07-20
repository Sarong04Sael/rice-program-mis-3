@extends('layouts.app')

@section('title', 'AI Assistant')
@section('header', '🤖 AI Assistant — DA Rice Program')

@section('content')

<div class="max-w-3xl mx-auto flex flex-col"
     style="height: calc(100vh - 180px)">

    {{-- ── INFO BANNER ──────────────────────────────── --}}
    <div class="bg-green-50 border border-green-200 rounded-2xl
                px-5 py-3 mb-4 flex items-start gap-3">
        <span class="text-2xl">🌾</span>
        <div>
            <p class="text-sm font-semibold text-green-800">
                DA Carmen Rice Program AI Assistant
            </p>
            <p class="text-xs text-green-600 mt-0.5">
                Ask me anything about the Rice Program,
                DA programs, farming tips, or system data.
                Pwede ka mag-type sa English, Filipino,
                o Bisaya!
            </p>
        </div>
    </div>

    {{-- ── CHAT WINDOW ──────────────────────────────── --}}
    <div id="chat-window"
         class="flex-1 bg-white rounded-2xl shadow p-5
                overflow-y-auto space-y-4 mb-4">

        {{-- Welcome message --}}
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-green-700 rounded-full
                        flex items-center justify-center
                        text-white text-sm shrink-0">
                AI
            </div>
            <div class="bg-green-50 border border-green-100
                        rounded-2xl rounded-tl-none px-4 py-3
                        max-w-lg">
                <p class="text-sm text-gray-700">
                    Hello! I'm your DA Rice Program AI Assistant.
                    I can help you with:
                </p>
                <ul class="text-sm text-gray-600 mt-2 space-y-1
                           list-none">
                    <li>🌾 Rice Program information & statistics</li>
                    <li>👨‍🌾 Farmer registration & RSBSA queries</li>
                    <li>🌱 Intervention programs (seeds, fertilizer,
                        machinery, training)</li>
                    <li>📋 How to use the MIS system</li>
                    <li>🏛️ DA programs, policies & contacts</li>
                </ul>
                <p class="text-xs text-gray-400 mt-2">
                    What would you like to know?
                </p>
            </div>
        </div>

    </div>

    {{-- ── SUGGESTED QUESTIONS ──────────────────────── --}}
    <div id="suggestions"
         class="flex flex-wrap gap-2 mb-4">
        @foreach([
            'How many farmers are registered?',
            'What interventions are available?',
            'What is RSBSA?',
            'What is RCEF program?',
            'How to add a farmer record?',
            'What barangays are covered?',
        ] as $suggestion)
        <button onclick="sendSuggestion('{{ $suggestion }}')"
            class="text-xs bg-white border border-green-300
                   text-green-700 px-3 py-1.5 rounded-full
                   hover:bg-green-50 transition shadow-sm">
            {{ $suggestion }}
        </button>
        @endforeach
    </div>

    {{-- ── INPUT BOX ────────────────────────────────── --}}
    <div class="bg-white rounded-2xl shadow p-3
                flex items-end gap-3">

        <textarea id="user-input"
            placeholder="Type your question here... (English, Filipino, or Bisaya)"
            rows="1"
            onInput="autoResize(this)"
            onkeydown="handleKeydown(event)"
            class="flex-1 border border-gray-200 rounded-xl px-4 py-2
                   text-sm resize-none focus:outline-none
                   focus:ring-2 focus:ring-green-500
                   max-h-32 overflow-y-auto">
        </textarea>

        <button id="send-btn"
            onclick="sendMessage()"
            class="bg-green-700 hover:bg-green-800 text-white
                   px-4 py-2 rounded-xl transition shrink-0
                   disabled:opacity-50 disabled:cursor-not-allowed">
            <span id="send-icon">➤</span>
            <span id="loading-icon" class="hidden">
                ⏳
            </span>
        </button>

    </div>

    {{-- ── DISCLAIMER ───────────────────────────────── --}}
    <p class="text-xs text-gray-400 text-center mt-2">
        AI responses are for informational purposes only.
        For official DA information, contact your local DA office.
    </p>

</div>

@endsection

@push('scripts')
<script>
// ── Chat history (for multi-turn conversation) ────────
let chatHistory = [];
let isLoading   = false;

// ── Send message ──────────────────────────────────────
async function sendMessage() {
    const input   = document.getElementById('user-input');
    const message = input.value.trim();

    if (!message || isLoading) return;

    // Hide suggestions after first message
    document.getElementById('suggestions')
        .classList.add('hidden');

    // Add user message to chat
    appendMessage('user', message);

    // Add to history
    chatHistory.push({ role: 'user', message: message });

    // Clear input
    input.value = '';
    input.style.height = 'auto';

    // Show loading
    setLoading(true);
    const loadingEl = appendTypingIndicator();

    try {
        const response = await fetch('{{ route("ai-assistant.chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({
                message: message,
                history: chatHistory.slice(-10), // Last 10 only
            }),
        });

        const data = await response.json();

        // Remove typing indicator
        loadingEl.remove();

        if (data.success) {
            // Add AI response to chat
            appendMessage('ai', data.response);

            // Add to history
            chatHistory.push({
                role:    'model',
                message: data.response,
            });
        } else {
            appendMessage('ai',
                'Sorry, something went wrong. Please try again.');
        }

    } catch (error) {
        loadingEl.remove();
        appendMessage('ai',
            'Sorry, I cannot connect to the AI service right now.');
    }

    setLoading(false);
}

// ── Append message to chat window ─────────────────────
function appendMessage(role, text) {
    const window = document.getElementById('chat-window');

    const isUser = role === 'user';

    const wrapper = document.createElement('div');
    wrapper.className = `flex items-start gap-3
        ${isUser ? 'flex-row-reverse' : ''}`;

    // Avatar
    const avatar = document.createElement('div');
    avatar.className = `w-8 h-8 rounded-full flex items-center
        justify-center text-sm shrink-0 font-medium
        ${isUser
            ? 'bg-blue-100 text-blue-700'
            : 'bg-green-700 text-white'}`;
    avatar.textContent = isUser ? '👤' : 'AI';

    // Bubble
    const bubble = document.createElement('div');
    bubble.className = `px-4 py-3 rounded-2xl max-w-lg text-sm
        leading-relaxed
        ${isUser
            ? 'bg-blue-600 text-white rounded-tr-none'
            : 'bg-green-50 border border-green-100 '
              + 'text-gray-700 rounded-tl-none'}`;

    // Convert markdown-like formatting
    bubble.innerHTML = formatMessage(text);

    wrapper.appendChild(avatar);
    wrapper.appendChild(bubble);
    window.appendChild(wrapper);

    // Scroll to bottom
    window.scrollTop = window.scrollHeight;
}

// ── Typing indicator ──────────────────────────────────
function appendTypingIndicator() {
    const window = document.getElementById('chat-window');

    const wrapper = document.createElement('div');
    wrapper.className = 'flex items-start gap-3';
    wrapper.id = 'typing-indicator';

    wrapper.innerHTML = `
        <div class="w-8 h-8 bg-green-700 rounded-full
                    flex items-center justify-center
                    text-white text-sm shrink-0">AI</div>
        <div class="bg-green-50 border border-green-100
                    rounded-2xl rounded-tl-none px-4 py-3">
            <div class="flex gap-1 items-center h-5">
                <div class="w-2 h-2 bg-green-400 rounded-full
                            animate-bounce"
                     style="animation-delay: 0ms"></div>
                <div class="w-2 h-2 bg-green-400 rounded-full
                            animate-bounce"
                     style="animation-delay: 150ms"></div>
                <div class="w-2 h-2 bg-green-400 rounded-full
                            animate-bounce"
                     style="animation-delay: 300ms"></div>
            </div>
        </div>`;

    window.appendChild(wrapper);
    window.scrollTop = window.scrollHeight;

    return wrapper;
}

// ── Format AI response (basic markdown) ───────────────
function formatMessage(text) {
    return text
        // Bold: **text**
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        // Italic: *text*
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        // Line breaks
        .replace(/\n/g, '<br>')
        // Bullet points: - item
        .replace(/^- (.+)/gm,
            '<span class="block pl-3 before:content-[\'•\'] '
            + 'before:mr-2 before:text-green-600">$1</span>');
}

// ── Auto-resize textarea ───────────────────────────────
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 128) + 'px';
}

// ── Handle Enter key ──────────────────────────────────
function handleKeydown(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
    }
}

// ── Send suggested question ───────────────────────────
function sendSuggestion(text) {
    document.getElementById('user-input').value = text;
    sendMessage();
}

// ── Toggle loading state ──────────────────────────────
function setLoading(state) {
    isLoading = state;
    const btn     = document.getElementById('send-btn');
    const sendIcon = document.getElementById('send-icon');
    const loadIcon = document.getElementById('loading-icon');

    btn.disabled = state;
    sendIcon.classList.toggle('hidden', state);
    loadIcon.classList.toggle('hidden', !state);
}
</script>
@endpush