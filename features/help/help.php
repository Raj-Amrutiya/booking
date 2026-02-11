<?php
session_start();
include_once '../../includes/header.php';
?>

<div class="help-container">
    <div class="help-header">
        <h1>Help & Support</h1>
        <p class="lead">We're here to help you with any questions you might have</p>
        <div class="support-actions">
            <a href="submit_ticket.php" class="support-btn">
                <i class="fas fa-ticket-alt"></i>
                Submit a Ticket
            </a>
            <a href="tel:1800-123-4567" class="support-btn">
                <i class="fas fa-phone-alt"></i>
                Call Support
            </a>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="faq-section">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-question">
                    <h3>How can I track my inquiry?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>Once you submit an inquiry, you'll receive a confirmation email with a tracking number. You can use this number on our website to check the status of your inquiry.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>What is your response time?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>We aim to respond to all inquiries within 24 hours during business days. For urgent matters, please call our support line.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Do you offer international support?</h3>
                    <span class="toggle-icon">+</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, we provide support in multiple languages and have international phone lines available for our global customers.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Channels -->
    <div class="contact-channels">
        <h2>Other Ways to Reach Us</h2>
        <div class="channels-grid">
            <div class="channel-card">
                <i class="fas fa-envelope"></i>
                <h3>Email Support</h3>
                <p>bookany06@gmail.com</p>
                <span class="response-time">Response within 24 hours</span>
            </div>
            <div class="channel-card">
                <i class="fas fa-comments"></i>
                <h3>Live Chat</h3>
                <p>Available 24/7</p>
                <a href="http://localhost/booking-system/features/help/chatbot.php" class="location-btn">Start Chat</a>
            </div>
            <div class="channel-card location-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Visit Us</h3>
                <p>Marwadi University</p>
                <a href="https://maps.google.com/?q=Marwadi+University+Rajkot" target="_blank" class="location-btn">View on Map</a>
            </div>
        </div>
    </div>

    <!-- Chat Box -->
    <div class="chat-box" id="chatBox">
        <div class="chat-header">
            <div class="chat-title">
                <i class="fas fa-headset"></i>
                <span>Live Support</span>
            </div>
            <div class="chat-actions">
                <button class="minimize-btn" id="minimizeChat">
                    <i class="fas fa-minus"></i>
                </button>
                <button class="close-btn" id="closeChat">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="chat-body">
            <div class="chat-messages" id="chatMessages">
                <div class="message support">
                    <div class="message-content">
                        <p>👋 Hello! How can we help you today?</p>
                        <span class="message-time">Just now</span>
                    </div>
                </div>
            </div>
            <div class="chat-input">
                <input type="text" id="messageInput" placeholder="Type your message...">
                <button class="send-btn" id="sendMessage">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>
<style>
      *{
       font-family: 'Times New Roman';
    } 
.help-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.help-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 40px;
    background: linear-gradient(135deg, #1a202c 35%, #2a5298 100%);
    color: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.help-header h1 {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.help-header .lead {
    font-size: 1.2rem;
    margin-bottom: 30px;
    opacity: 0.9;
}

.support-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
}

.support-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    background: rgba(255,255,255,0.1);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

.support-btn:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-2px);
}

/* FAQ Section Styles */
.faq-section {
    margin: 50px 0;
}

.faq-section h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #1e3c72;
}

.faq-grid {
    display: grid;
    gap: 20px;
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.faq-question {
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    background: #f8f9fa;
    transition: background 0.3s ease;
}

.faq-question:hover {
    background: #f1f3f5;
}

.faq-question h3 {
    margin: 0;
    font-size: 1.1rem;
    color: #1e3c72;
}

.toggle-icon {
    font-size: 1.5rem;
    color: #1e3c72;
    transition: transform 0.3s ease;
}

.faq-item.active .toggle-icon {
    transform: rotate(45deg);
}

.faq-answer {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item.active .faq-answer {
    padding: 20px;
    max-height: 200px;
}

/* Contact Channels Styles */
.contact-channels {
    margin: 50px 0;
}

.contact-channels h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #1e3c72;
}

.channels-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.channel-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.channel-card:hover {
    transform: translateY(-5px);
}

.channel-card i {
    font-size: 2.5rem;
    color: #1e3c72;
    margin-bottom: 20px;
}

.channel-card h3 {
    margin-bottom: 10px;
    color: #1e3c72;
}

.channel-card p {
    color: #666;
    margin-bottom: 15px;
}

.response-time {
    display: block;
    font-size: 0.9rem;
    color: #888;
    margin-top: 10px;
}

.chat-btn, .location-btn {
    display: inline-block;
    padding: 8px 20px;
    background: #1e3c72;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.3s ease;
}

.chat-btn:hover, .location-btn:hover {
    background: #2a5298;
}

/* Responsive Design */
@media (max-width: 768px) {
    .help-header {
        padding: 30px 20px;
    }

    .support-actions {
        flex-direction: column;
    }

    .support-btn {
        width: 100%;
        justify-content: center;
    }

    .channels-grid {
        grid-template-columns: 1fr;
    }
}

.map-section {
    margin: 50px 0;
    padding: 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.map-section h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #1e3c72;
}

.map-container {
    position: relative;
    width: 100%;
    border-radius: 10px;
    overflow: hidden;
}

.map-container iframe {
    width: 100%;
    height: 450px;
    border: none;
    border-radius: 10px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .map-container iframe {
        height: 350px;
    }
    
    .map-section {
        margin: 30px 0;
        padding: 15px;
    }
}

.chat-box {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 350px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    display: none;
    z-index: 1000;
    overflow: hidden;
}

.chat-header {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chat-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.chat-actions {
    display: flex;
    gap: 10px;
}

.chat-actions button {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    padding: 5px;
    border-radius: 5px;
    transition: background 0.3s ease;
}

.chat-actions button:hover {
    background: rgba(255,255,255,0.1);
}

.chat-body {
    height: 400px;
    display: flex;
    flex-direction: column;
}

.chat-messages {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
}

.message {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

.message.user {
    align-items: flex-end;
}

.message.support {
    align-items: flex-start;
}

.message-content {
    max-width: 80%;
    padding: 10px 15px;
    border-radius: 15px;
    position: relative;
}

.message.user .message-content {
    background: #1e3c72;
    color: white;
    border-bottom-right-radius: 5px;
}

.message.support .message-content {
    background: #f0f2f5;
    color: #333;
    border-bottom-left-radius: 5px;
}

.message-time {
    font-size: 0.75rem;
    color: #888;
    margin-top: 5px;
}

.chat-input {
    padding: 15px;
    background: #f8f9fa;
    display: flex;
    gap: 10px;
    align-items: center;
    border-top: 1px solid #eee;
}

.chat-input input {
    flex: 1;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 20px;
    outline: none;
    transition: border-color 0.3s ease;
}

.chat-input input:focus {
    border-color: #1e3c72;
}

.send-btn {
    background: #1e3c72;
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.send-btn:hover {
    background: #2a5298;
    transform: scale(1.05);
}

/* Animation for chat box */
@keyframes slideUp {
    from {
        transform: translateY(100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.chat-box.active {
    display: block;
    animation: slideUp 0.3s ease-out;
}

/* Responsive Design */
@media (max-width: 768px) {
    .chat-box {
        width: 100%;
        height: 100%;
        bottom: 0;
        right: 0;
        border-radius: 0;
    }

    .chat-body {
        height: calc(100vh - 60px);
    }
}
</style>

<script>
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        const faqItem = question.parentElement;
        faqItem.classList.toggle('active');
    });
});

// Chat Box Functionality
document.querySelector('.chat-btn').addEventListener('click', () => {
    document.getElementById('chatBox').classList.add('active');
});

document.getElementById('closeChat').addEventListener('click', () => {
    document.getElementById('chatBox').classList.remove('active');
});

document.getElementById('minimizeChat').addEventListener('click', () => {
    const chatBody = document.querySelector('.chat-body');
    chatBody.style.display = chatBody.style.display === 'none' ? 'flex' : 'none';
});

document.getElementById('sendMessage').addEventListener('click', sendMessage);
document.getElementById('messageInput').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendMessage();
});

function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    
    if (message) {
        const chatMessages = document.getElementById('chatMessages');
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        chatMessages.innerHTML += `
            <div class="message user">
                <div class="message-content">
                    <p>${message}</p>
                    <span class="message-time">${time}</span>
                </div>
            </div>
        `;
        
        input.value = '';
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        // Simulate support response
        setTimeout(() => {
            chatMessages.innerHTML += `
                <div class="message support">
                    <div class="message-content">
                        <p>Thanks for your message! Our team will respond shortly.</p>
                        <span class="message-time">${time}</span>
                    </div>
                </div>
            `;
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 1000);
    }
}
</script>

<?php
include '../../includes/footer2.php';
?>