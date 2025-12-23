<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check auth
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'passenger') {
    redirect("../auth/login.php");
}

$pageTitle = "Messages";
require '../includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">Messages</h1>
        <p class="page-subtitle">Communicate with companies</p>
    </div>

    <div class="messages-container">
        <!-- Conversations List -->
        <div class="messages-list">
            <div style="padding: 1rem; border-bottom: 1px solid var(--border-color);">
                <h3 style="font-size: 1rem; font-weight: 600;">Conversations</h3>
            </div>
            <div id="conversations-list">
                <div class="empty-state" style="padding: 2rem;">
                    <p>Loading conversations...</p>
                </div>
            </div>
        </div>

        <!-- Messages Content -->
        <div class="message-content">
            <div id="conversation-header" style="padding: 1rem; border-bottom: 1px solid var(--border-color); display: none;">
                <h3 id="conversation-name" style="font-size: 1rem; font-weight: 600;"></h3>
            </div>
            
            <div id="messages-container" style="padding: 1rem; height: 500px; overflow-y: auto; background: #f9fafb;">
                <div class="empty-state" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                    <div>
                        <div class="empty-state-icon">💬</div>
                        <h3>Select a conversation</h3>
                        <p>Choose a conversation from the list to start messaging</p>
                    </div>
                </div>
            </div>

            <!-- Send Message Form -->
            <div id="message-form" style="padding: 1.5rem; border-top: 1px solid var(--border-color); display: none; background: #fafafa;">
                <div style="display: flex; gap: 1rem; align-items: flex-end;">
                    <textarea id="message-input" class="form-input" rows="3" placeholder="Type your message here..." style="flex: 1; resize: both; min-height: 80px; max-height: 300px; min-width: 200px; font-size: 1rem; font-weight: 400; line-height: 1.6; padding: 1rem; border: 2px solid #e5e7eb; border-radius: 12px;"></textarea>
                    <button id="send-button" class="btn btn-primary" style="height: 50px; min-width: 100px; padding: 0 2rem; font-weight: 600; border-radius: 12px;">Send</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.messages-container {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 0;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    min-height: 650px;
}

.messages-list {
    border-right: 1px solid var(--border-color);
    overflow-y: auto;
}

.message-item {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    cursor: pointer;
    transition: background 0.2s;
}

.message-item:hover {
    background: var(--bg-secondary);
}

.message-item.active {
    background: var(--bg-secondary);
    border-left: 3px solid var(--primary-color);
}

.message-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.25rem;
}

.message-sender {
    font-weight: 600;
}

.message-time {
    font-size: 0.75rem;
    color: var(--text-secondary);
}

.message-preview {
    font-size: 0.875rem;
    color: var(--text-secondary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.message-bubble {
    margin-bottom: 1rem;
    padding: 1rem 1.25rem;
    border-radius: 18px;
    max-width: 75%;
    word-wrap: break-word;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.message-bubble.sent {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    margin-left: auto;
    text-align: right;
    border-bottom-right-radius: 4px;
}

.message-bubble.received {
    background: white;
    border: 1px solid #e5e7eb;
    border-bottom-left-radius: 4px;
}

.message-sender {
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
    opacity: 0.9;
}

.message-text {
    line-height: 1.6;
    white-space: pre-wrap;
    font-size: 0.95rem;
    font-weight: 500;
}

.message-time {
    font-size: 0.75rem;
    margin-top: 0.5rem;
    opacity: 0.7;
}

.message-text {
    margin: 0.5rem 0;
}

@media (max-width: 768px) {
    .messages-container {
        grid-template-columns: 1fr;
    }
    
    .messages-list {
        display: none;
    }
    
    .messages-list.show {
        display: block;
    }
}
</style>

<script>
// Messages system JavaScript
let currentConversationId = null;
let messageRefreshInterval = null;

// Escape HTML to prevent XSS
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Format message timestamp
function formatMessageTime(timestamp) {
    if (!timestamp) return '';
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

// Display messages in the chat area
function displayMessages(messages) {
    const container = document.getElementById('messages-container');
    if (!container) return;
    
    container.innerHTML = '';
    
    if (messages.length === 0) {
        container.innerHTML = '<div class="empty-state" style="height: 100%; display: flex; align-items: center; justify-content: center;"><p>No messages yet. Start the conversation!</p></div>';
        return;
    }
    
    messages.forEach(msg => {
        const bubble = document.createElement('div');
        bubble.className = `message-bubble ${msg.is_sender ? 'sent' : 'received'}`;
        bubble.innerHTML = `
            <div class="message-sender">${escapeHtml(msg.sender_name)}</div>
            <div class="message-text">${escapeHtml(msg.content)}</div>
            <div class="message-time">${formatMessageTime(msg.time)}</div>
        `;
        container.appendChild(bubble);
    });
    
    scrollToBottom();
}

// Load messages for a conversation
function loadMessages(conversationId) {
    currentConversationId = conversationId;
    
    fetch(`../api/message_api.php?action=get_messages&conversation_id=${conversationId}`)
        .then(response => response.json())
        .then(data => {
            console.log('Messages response:', data);
            if (data.success) {
                displayMessages(data.messages);
            } else {
                console.error('Error:', data.error);
            }
        })
        .catch(error => console.error('Error loading messages:', error));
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
        console.log('Send response:', data);
        if (data.success) {
            input.value = '';
            loadMessages(currentConversationId);
        } else {
            alert('Failed to send message: ' + data.error);
        }
    })
    .catch(error => console.error('Error sending message:', error));
}

// Select a conversation
function selectConversation(conversationId, name) {
    console.log('Selecting conversation:', conversationId, name);
    
    document.querySelectorAll('.message-item').forEach(item => {
        item.classList.remove('active');
    });
    
    event.target.closest('.message-item').classList.add('active');
    
    document.getElementById('conversation-header').style.display = 'block';
    document.getElementById('conversation-name').textContent = name;
    document.getElementById('message-form').style.display = 'block';
    
    loadMessages(conversationId);
    
    // Start auto-refresh
    if (messageRefreshInterval) {
        clearInterval(messageRefreshInterval);
    }
    messageRefreshInterval = setInterval(() => {
        loadMessages(conversationId);
    }, 5000); // Refresh every 5 seconds
}

// Load conversations
function loadConversations() {
    console.log('Loading conversations...');
    fetch('../api/message_api.php?action=get_conversations')
        .then(response => response.json())
        .then(data => {
            console.log('Conversations response:', data);
            const container = document.getElementById('conversations-list');
            if (data.success && data.conversations && data.conversations.length > 0) {
                container.innerHTML = '';
                data.conversations.forEach(conv => {
                    const item = document.createElement('div');
                    item.className = 'message-item';
                    item.setAttribute('data-receiver-id', conv.id);
                    item.onclick = () => selectConversation(conv.id, conv.name);
                    item.innerHTML = `
                        <div class="message-header">
                            <span class="message-sender">${escapeHtml(conv.name)}</span>
                            <span class="message-time">${formatMessageTime(conv.last_message_time)}</span>
                        </div>
                        <div class="message-preview">
                            ${escapeHtml(conv.last_message || 'No messages yet')}
                        </div>
                    `;
                    container.appendChild(item);
                });
            } else {
                container.innerHTML = '<div class="empty-state" style="padding: 2rem;"><p>No conversations yet</p></div>';
            }
        })
        .catch(error => {
            console.error('Error loading conversations:', error);
            const container = document.getElementById('conversations-list');
            container.innerHTML = '<div class="empty-state" style="padding: 2rem; color: red;"><p>Error loading conversations. Check console.</p></div>';
        });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing...');
    loadConversations();
    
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
    
    // Check if receiver_id is in URL (from flight_info page)
    const urlParams = new URLSearchParams(window.location.search);
    const receiverId = urlParams.get('receiver_id');
    if (receiverId) {
        console.log('Receiver ID from URL:', receiverId);
        // Load this conversation after conversations list is loaded
        setTimeout(() => {
            const conversationItem = document.querySelector(`[data-receiver-id="${receiverId}"]`);
            if (conversationItem) {
                conversationItem.click();
            }
        }, 500);
    }
});

// Clean up interval when leaving page
window.addEventListener('beforeunload', function() {
    if (messageRefreshInterval) {
        clearInterval(messageRefreshInterval);
    }
});
</script>

<?php require '../includes/footer.php'; ?>

