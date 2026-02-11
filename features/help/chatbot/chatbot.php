<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Global Styles */
    body {
      margin: 0;
      padding: 0;
      font-family: 'Times New Roman';
    }

    header {
      background-color: #007bff;
      color: #fff;
      padding: 20px;
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    /* Chat Window Styles */
    .chat-window {
      width: 500px;
      background-color: #f0f0f0;
      border-radius: 8px;
      overflow: hidden;
    }

    .chat-area {
      height: 400px;
      overflow-y: scroll;
      padding: 20px;
    }

    .chat-messages {
      display: flex;
      flex-direction: column;
    }

    .message {
      margin-bottom: 10px;
      background-color: #fff;
      padding: 10px;
      border-radius: 4px;
    }

    .user-input {
      display: flex;
      align-items: center;
      padding: 20px;
      background-color: #fff;
    }

    #message-input {
      flex-grow: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    #send-button {
      padding: 8px 16px;
      margin-left: 10px;
      background-color: #007bff;
      border: none;
      border-radius: 4px;
      color: #fff;
      cursor: pointer;
    }

    #send-button:hover {
      background-color: #0056b3;
    }
  </style>
  <title>Real-Time Chat Application</title>
</head>

<body>
  <header>
    <h1>Real-Time Chat Application</h1>
  </header>
  <div class="container">
    <div class="chat-window">
      <div class="chat-area">
        <div class="chat-messages">
        <?php
    // Connect to database
    $servername = "localhost";
    $username = "root"; // Your MySQL username
    $password = ""; // Your MySQL password
    $dbname = "chatbot"; // Your database name

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve user's question
        $user_question = $_POST['question'];

        // Query database for response
        $sql = "SELECT response FROM responses WHERE question = '$user_question'";
        $result = $conn->query($sql);

        echo "<p>User: $user_question</p>";

        if ($result->num_rows > 0) {
            // Output response if found in database
            $row = $result->fetch_assoc();
            $response = $row['response'];
            echo "<p>Chatbot: $response</p>";
        } else {
            // Default response if question not found in database
            echo "<p>Chatbot: I'm sorry, I don't understand that question.</p>";
        }
    }

    // Close connection
    $conn->close();
    ?>
        </div>
      </div>
      <div class="user-input">
        <form id="chat-form">
          <label for="message-input">Type a message:</label><br>
          <input type="text" id="message-input" name="message"><br>
          <button type="submit" id="send-button">Send</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Function to handle sending a message
    function sendMessage(event) {
      event.preventDefault();
      const messageInput = document.getElementById('message-input');
      const message = messageInput.value.trim();
      if (message !== '') {
        const chatMessages = document.querySelector('.chat-messages');
        const messageElement = document.createElement('div');
        messageElement.classList.add('message');
        messageElement.textContent = message;
        chatMessages.appendChild(messageElement);
        messageInput.value = '';
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Send message to PHP script using AJAX
        const formData = new FormData();
        formData.append('message', message);
        fetch('chatbot.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.text())
        .then(data => {
          const responseElement = document.createElement('div');
          responseElement.classList.add('message');
          responseElement.textContent = 'Chatbot: ' + data;
          chatMessages.appendChild(responseElement);
          chatMessages.scrollTop = chatMessages.scrollHeight;
        })
        .catch(error => console.error('Error:', error));
      }
    }

    // Event listener for form submission
    document.getElementById('chat-form').addEventListener('submit', sendMessage);
  </script>
</body>

</html>