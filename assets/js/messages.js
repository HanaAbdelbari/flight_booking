// Messages system JavaScript

let currentConversationId = null;
let messageRefreshInterval = null;

// Load messages for a conversation
function loadMessages(conversationId) {
    currentConversationId = conversationId;
    
    fetch(`../api/message_api.php?action=get_messages&conversation_id=${conversationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayMessages(data.messages);
                scrollToBottom();
            }
        })
        .catch(error => console.error('Error loading messages:', error));
}

// Display messages in the chat area
function displayMessages(messages) {
    const container = document.getElementById('messages-container');
    if (!container) return;
    
    container.innerHTML = '';
    
    if (messages.length === 0) {
        container.innerHTML = '<div class="empty-state"><p>No messages yet. Start the conversation!</p></div>';
        return;
    }
    
    messages.forEach(msg => {
        const bubble = document.createElement('div');
        bubble.className = `message-bubble ${msg.is_sender ? 'sent' : 'received'}`;
        bubble.innerHTML = `
            <div class="message-sender">${msg.sender_name}</div>
            <div class="message-text">${escapeHtml(msg.content)}</div>
            <div class="message-time">${formatMessageTime(msg.time)}</div>
        `;
        container.appendChild(bubble);
    });
}

// Send a message
function sendMessage() {
    const input = document.getElementById('message-input');
    const content = input.value.trim();
    
    if (!content || !currentConversationId) return;
    
    const formData = new FormData();
    formData.append('action', 'send_message');
    formData.append('receiver_id', currentConversationId);
    formData.append('content', content);
    
    fetch('../api/message_api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            loadMessages(currentConversationId);
        } else {
            alert('Failed to send message: ' + data.error);
        }
    })
    .catch(error => console.error('Error sending message:', error));
}

// Format message timestamp
function formatMessageTime(timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    
    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins}m ago`;
    if (diffMins < 1440) return `${Math.floor(diffMins / 60)}h ago`;
    
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

// Scroll to bottom of messages
function scrollToBottom() {
    const container = document.getElementById('messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Select a conversation
function selectConversation(conversationId, name) {
    document.querySelectorAll('.message-item').forEach(item => {
        item.classList.remove('active');
    });
    
    event.target.closest('.message-item').classList.add('active');
    
    document.getElementById('conversation-name').textContent = name;
    document.getElementById('message-form').style.display = 'flex';
    
    loadMessages(conversationId);
    
    // Start auto-refresh
    if (messageRefreshInterval) {
        clearInterval(messageRefreshInterval);
    }
    messageRefreshInterval = setInterval(() => {
        loadMessages(conversationId);
    }, 5000); // Refresh every 5 seconds
}

// Initialize messages page
document.addEventListener('DOMContentLoaded', function() {
    // Handle Enter key to send message
    const messageInput = document.getElementById('message-input');
    if (messageInput) {
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    }
    
    // Handle send button click
    const sendButton = document.getElementById('send-button');
    if (sendButton) {
        sendButton.addEventListener('click', sendMessage);
    }
    
    // Load initial conversation if set
    const urlParams = new URLSearchParams(window.location.search);
    const conversationId = urlParams.get('conversation_id');
    if (conversationId) {
        loadMessages(conversationId);
    }
});

// Clean up interval when leaving page
window.addEventListener('beforeunload', function() {
    if (messageRefreshInterval) {
        clearInterval(messageRefreshInterval);
    }
});

