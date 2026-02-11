<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>ChatBot Support</title>
    <!-- Required resources -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        * {
            font-family: 'Times New Roman';
        }

        .nav-item.dropdown {
            position: relative;
        }

        .user-dropdown {
            display: none;
            position: absolute;
            right: 0;
            background-color: #fff;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            z-index: 1000;
            border-radius: 4px;
        }

        .user-dropdown a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .user-dropdown a:hover {
            background-color: #f8f9fa;
        }

        .user-dropdown .divider {
            height: 1px;
            background-color: #e9ecef;
            margin: 4px 0;
        }

        .nav-item.dropdown:hover .user-dropdown {
            display: block;
        }

        /* Header styles */
        .header-container {
            background-color: #343a40;
            color: white;
            padding: 10px 0;
        }

        /* Chatbot styles */
        .chatbot-body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }

        .chat-container {
            width: 400px;
            height: 600px;
            background-color: #1a202c;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            margin-top: 20px;
        }

        .chat-header {
            background-color: #1a202c;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background-color: white;
        }

        .message {
            max-width: 75%;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 1rem;
            line-height: 1.4;
            display: inline-block;
            word-wrap: break-word;
        }

        .message.sent {
            align-self: flex-end;
            background-color: #1a202c;
            color: white;
        }

        .message.received {
            align-self: flex-start;
            background-color: #f1f1f1;
            color: #333;
        }

        .chat-input {
            display: flex;
            padding: 20px;
            background-color: #1a202c;
        }

        .chat-input input {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            margin-right: 10px;
            font-size: 1rem;
        }

        .chat-input button {
            background-color: #1a202c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .chat-input button:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div class="chatbot-body">
    <div class="chat-container">
        <div class="chat-header">ChatBot Support</div>
        <div class="chat-box" id="chatBox">
            <div class="message received">
                Hello! How can I help you today?
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="chatInput" placeholder="Type your message...">
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>
    </div>
    <script>
        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (message !== '') {
                const chatBox = document.getElementById('chatBox');
                
                // Add user message
                const userMessage = document.createElement('div');
                userMessage.className = 'message sent';
                userMessage.textContent = message;
                chatBox.appendChild(userMessage);
                
                // Clear input
                input.value = '';
                
                // Scroll to bottom
                chatBox.scrollTop = chatBox.scrollHeight;
                
                // Simulate bot response
                setTimeout(() => {
                    const botMessage = document.createElement('div');
                    botMessage.className = 'message received';
                    botMessage.textContent = getBotResponse(message);
                    chatBox.appendChild(botMessage);
                    chatBox.scrollTop = chatBox.scrollHeight;
                }, 1000);
            }
        }

        function getBotResponse(message) {
            const responses = {
                "hello": "Hi there! How can I assist you today?",
                "hi": "Hello! How can I help you?",
                "how are you": "I'm just a bot, but I'm here to help you!",
                "what is your name": "I am the BookAny ChatBot.",
                "what can you do": "I can help you with information about our services, bookings, and more.",
                "tell me about your project": "BookAny is a comprehensive booking system that allows you to book various services such as flights, trains, buses, cabs, and more.",
                "how to book a service": "To book a service, go to the respective service page, fill in the required details, and proceed with the booking.",
                "contact support": "You can contact our support team via the Contact page or by emailing support@bookany.com.",
                "thank you": "You're welcome! If you have any other questions, feel free to ask.",
                "bye": "Goodbye! Have a great day!"
            };

            const lowerCaseMessage = message.toLowerCase();
            return responses[lowerCaseMessage] || "I'm sorry, I didn't understand that. Can you please rephrase?";
        }

        // Allow sending message with Enter key
        document.getElementById('chatInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    </script>
</body>
<?php

?>
</html>
