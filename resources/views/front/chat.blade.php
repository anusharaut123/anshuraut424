@extends('front.layout.app')

@section('title')
    AI Chat Support - {{ config('app.name') }}
@endsection

@section('main_content')
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-3 text-white mb-4 animated slideInDown">AI Chat Support</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">AI Chat Support</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Chat Container -->
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-robot me-2"></i>AI Hotel Booking Assistant</h5>
                    </div>
                    <div class="card-body p-0">
                        <!-- Chat Messages Area -->
                        <div id="chatMessages" class="chat-messages" style="height: 400px; overflow-y: auto; padding: 20px; background-color: #f8f9fa;">
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-comments fa-3x mb-3"></i>
                                <p>Start a conversation with our AI assistant!</p>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="quick-actions p-3 border-top">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button class="btn btn-sm btn-outline-primary" onclick="sendQuickMessage('What are your cancellation policies?')">
                                    <i class="fas fa-question-circle me-1"></i>Cancellation Policy
                                </button>
                                <button class="btn btn-sm btn-outline-success" onclick="sendQuickMessage('Can you recommend a room for a business traveler?')">
                                    <i class="fas fa-lightbulb me-1"></i>Room Recommendations
                                </button>
                                <button class="btn btn-sm btn-outline-info" onclick="sendQuickMessage('What amenities do you offer?')">
                                    <i class="fas fa-concierge-bell me-1"></i>Amenities
                                </button>
                                <button class="btn btn-sm btn-outline-warning" onclick="sendQuickMessage('Help me with the booking process')">
                                    <i class="fas fa-hands-helping me-1"></i>Booking Help
                                </button>
                            </div>
                        </div>
                        
                        <!-- Input Area -->
                        <div class="chat-input p-3 border-top bg-light">
                            <form id="chatForm" class="d-flex gap-2">
                                <input type="text" id="messageInput" class="form-control" placeholder="Type your message here..." maxlength="1000" required>
                                <button type="submit" class="btn btn-primary" id="sendBtn">
                                    <i class="fas fa-paper-plane"></i> Send
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Info Card -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="card-title"><i class="fas fa-info-circle me-2"></i>How can I help you?</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success me-2"></i>Booking assistance</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Room recommendations</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Policy information</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success me-2"></i>Travel tips</li>
                                    <li><i class="fas fa-check text-success me-2"></i>General inquiries</li>
                                    <li><i class="fas fa-check text-success me-2"></i>24/7 availability</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="d-none">
    <div class="d-flex justify-content-center align-items-center h-100">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.chat-messages {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
}

.chat-messages .message {
    margin-bottom: 15px;
    animation: fadeInUp 0.3s ease-in-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message.user {
    text-align: right;
}

.message.user .message-content {
    background: #007bff;
    color: white;
    border-radius: 18px 18px 4px 18px;
    padding: 10px 15px;
    display: inline-block;
    max-width: 70%;
    word-wrap: break-word;
}

.message.assistant .message-content {
    background: white;
    color: #333;
    border-radius: 18px 18px 18px 4px;
    padding: 10px 15px;
    display: inline-block;
    max-width: 70%;
    word-wrap: break-word;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.message-time {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 5px;
}

.typing-indicator {
    display: inline-block;
    padding: 10px 15px;
    background: white;
    border-radius: 18px 18px 18px 4px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.typing-indicator .dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #6c757d;
    margin: 0 2px;
    animation: typing 1.4s infinite;
}

.typing-indicator .dot:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator .dot:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% {
        transform: translateY(0);
    }
    30% {
        transform: translateY(-10px);
    }
}

.quick-actions .btn {
    transition: all 0.3s ease;
}

.quick-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>
@endpush

@push('scripts')
<script>
let conversationHistory = [];

document.getElementById('chatForm').addEventListener('submit', function(e) {
    e.preventDefault();
    sendMessage();
});

function sendMessage() {
    const messageInput = document.getElementById('messageInput');
    const message = messageInput.value.trim();
    
    if (message === '') return;
    
    // Add user message to chat
    addMessage('user', message);
    conversationHistory.push({ role: 'user', content: message });
    
    // Clear input
    messageInput.value = '';
    
    // Show typing indicator
    showTypingIndicator();
    
    // Send to server
    fetch('/chat/query', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            query: message
        })
    })
    .then(response => response.json())
    .then(data => {
        removeTypingIndicator();
        
        if (data.success) {
            addMessage('assistant', data.response);
            conversationHistory.push({ role: 'assistant', content: data.response });
        } else {
            addMessage('assistant', 'Sorry, I encountered an error. Please try again.');
        }
    })
    .catch(error => {
        removeTypingIndicator();
        addMessage('assistant', 'Sorry, I\'m having trouble connecting. Please try again later.');
        console.error('Error:', error);
    });
}

function sendQuickMessage(message) {
    document.getElementById('messageInput').value = message;
    sendMessage();
}

function addMessage(sender, content) {
    const chatMessages = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}`;
    
    const messageContent = document.createElement('div');
    messageContent.className = 'message-content';
    messageContent.textContent = content;
    
    const messageTime = document.createElement('div');
    messageTime.className = 'message-time';
    messageTime.textContent = new Date().toLocaleTimeString();
    
    messageDiv.appendChild(messageContent);
    messageDiv.appendChild(messageTime);
    
    // Remove welcome message if it exists
    const welcomeMessage = chatMessages.querySelector('.text-center');
    if (welcomeMessage) {
        welcomeMessage.remove();
    }
    
    chatMessages.appendChild(messageDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTypingIndicator() {
    const chatMessages = document.getElementById('chatMessages');
    const typingDiv = document.createElement('div');
    typingDiv.className = 'message assistant typing-indicator-container';
    typingDiv.id = 'typingIndicator';
    
    const typingContent = document.createElement('div');
    typingContent.className = 'typing-indicator';
    typingContent.innerHTML = '<span class="dot"></span><span class="dot"></span><span class="dot"></span>';
    
    typingDiv.appendChild(typingContent);
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTypingIndicator() {
    const typingIndicator = document.getElementById('typingIndicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

// Auto-focus on input
document.getElementById('messageInput').focus();
</script>
@endpush
