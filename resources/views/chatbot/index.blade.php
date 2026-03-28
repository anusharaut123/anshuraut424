@extends('front.layout.app')

@section('main_content')
<div class="page-top">
    <div class="bg"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>AI Assistant</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="chatbot-container">
                    <div class="chatbot-header">
                        <h3><i class="fas fa-robot"></i> Hotel Assistant</h3>
                        <p>Ask me anything about our hotel, rooms, and booking process!</p>
                    </div>
                    
                    <div class="chatbot-messages" id="chatMessages">
                        <div class="message bot-message">
                            <div class="message-content">
                                <p>Hello! I'm your hotel assistant. How can I help you today?</p>
                            </div>
                            <div class="message-time">
                                <small>{{ now()->format('h:i A') }}</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="chatbot-input">
                        <form id="chatForm">
                            @csrf
                            <div class="input-group">
                                <input type="text" 
                                       id="messageInput" 
                                       name="message" 
                                       class="form-control" 
                                       placeholder="Type your message here..." 
                                       maxlength="1000"
                                       required>
                                <button type="submit" class="btn btn-primary" id="sendButton">
                                    <i class="fas fa-paper-plane"></i>
                                    <span>Send</span>
                                </button>
                            </div>
                        </form>
                        
                        <div class="typing-indicator" id="typingIndicator" style="display: none;">
                            <div class="typing-dots">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <small>AI is typing...</small>
                        </div>
                    </div>
                    
                    <div class="chatbot-suggestions">
                        <p class="suggestions-title">Quick Questions:</p>
                        <div class="suggestion-buttons">
                            <button class="btn btn-outline-secondary suggestion-btn" data-message="What rooms are available?">
                                Available Rooms
                            </button>
                            <button class="btn btn-outline-secondary suggestion-btn" data-message="Are Rooms comfortable?">
                                Room Comfort
                            </button>
                            <button class="btn btn-outline-secondary suggestion-btn" data-message="How much do your rooms cost?">
                                Room Prices
                            </button>
                            <button class="btn btn-outline-secondary suggestion-btn" data-message="What amenities do you offer?">
                                Amenities
                            </button>
                            <button class="btn btn-outline-secondary suggestion-btn" data-message="How do I make a booking?">
                                Booking Process
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.chatbot-container {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    margin: 20px 0;
}

.chatbot-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    text-align: center;
}

.chatbot-header h3 {
    margin: 0 0 10px 0;
    font-size: 24px;
}

.chatbot-header p {
    margin: 0;
    opacity: 0.9;
}

.chatbot-messages {
    height: 400px;
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
}

.message {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

.user-message {
    align-items: flex-end;
}

.bot-message {
    align-items: flex-start;
}

.message-content {
    max-width: 70%;
    padding: 12px 16px;
    border-radius: 18px;
    margin-bottom: 4px;
}

.user-message .message-content {
    background: #007bff;
    color: white;
    border-bottom-right-radius: 4px;
}

.bot-message .message-content {
    background: white;
    color: #333;
    border: 1px solid #e9ecef;
    border-bottom-left-radius: 4px;
}

.message-time {
    font-size: 12px;
    color: #6c757d;
}

.user-message .message-time {
    text-align: right;
}

.chatbot-input {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    background: white;
}

.chatbot-input .input-group {
    margin-bottom: 10px;
}

.chatbot-input .form-control {
    border-radius: 25px;
    border-right: none;
}

.chatbot-input .btn {
    border-radius: 25px;
    border-left: none;
}

.typing-indicator {
    display: flex;
    align-items: center;
    padding: 10px;
    color: #6c757d;
}

.typing-dots {
    display: flex;
    margin-right: 10px;
}

.typing-dots span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #6c757d;
    margin: 0 2px;
    animation: typing 1.4s infinite;
}

.typing-dots span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-dots span:nth-child(3) {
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

.chatbot-suggestions {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

.suggestions-title {
    margin-bottom: 15px;
    font-weight: 600;
    color: #495057;
}

.suggestion-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.suggestion-btn {
    border-radius: 20px;
    font-size: 14px;
    padding: 8px 16px;
    transition: all 0.3s ease;
}

.suggestion-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    border-radius: 4px;
    padding: 10px;
    margin: 10px 0;
}

@media (max-width: 768px) {
    .message-content {
        max-width: 85%;
    }
    
    .suggestion-buttons {
        flex-direction: column;
    }
    
    .suggestion-btn {
        width: 100%;
    }
}
</style>

<script>
$(document).ready(function() {
    const chatForm = $('#chatForm');
    const messageInput = $('#messageInput');
    const chatMessages = $('#chatMessages');
    const typingIndicator = $('#typingIndicator');
    const sendButton = $('#sendButton');
    
    // Handle form submission
    chatForm.on('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });
    
    // Handle suggestion buttons
    $('.suggestion-btn').on('click', function() {
        const message = $(this).data('message');
        messageInput.val(message);
        sendMessage();
    });
    
    function sendMessage() {
        const message = messageInput.val().trim();
        if (!message) return;
        
        // Add user message to chat
        addMessage(message, 'user');
        
        // Clear input and disable
        messageInput.val('');
        sendButton.prop('disabled', true);
        typingIndicator.show();
        
        // Send to server
        $.ajax({
            url: '{{ route("chat.send") }}',
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                message: message
            },
            success: function(response) {
                if (response.success) {
                    addMessage(response.response, 'bot');
                } else {
                    addMessage('Sorry, I encountered an error. Please try again.', 'bot', true);
                }
            },
            error: function(xhr) {
                let errorMessage = 'Sorry, I encountered an error. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                addMessage(errorMessage, 'bot', true);
            },
            complete: function() {
                typingIndicator.hide();
                sendButton.prop('disabled', false);
                messageInput.focus();
            }
        });
    }
    
    function addMessage(content, sender, isError = false) {
        const messageDiv = $('<div class="message ' + sender + '-message"></div>');
        const contentDiv = $('<div class="message-content"></div>');
        
        if (isError) {
            contentDiv.addClass('error-message');
        }
        
        contentDiv.html('<p>' + content + '</p>');
        messageDiv.append(contentDiv);
        
        const timeDiv = $('<div class="message-time"><small>' + new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) + '</small></div>');
        messageDiv.append(timeDiv);
        
        chatMessages.append(messageDiv);
        scrollToBottom();
    }
    
    function scrollToBottom() {
        chatMessages.scrollTop(chatMessages[0].scrollHeight);
    }
    
    // Focus input on load
    messageInput.focus();
});
</script>
@endsection
