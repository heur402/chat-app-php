<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app">
        <div class="sidebar">
            <div class="user-info">
                <h3>Welcome, <?php echo htmlspecialchars($username); ?></h3>
                <a href="logout.php">Logout</a>
            </div>
            <div class="users-list" id="users-list">
                <!-- Users will be loaded here -->
            </div>
        </div>
        <div class="chat-container">
            <div class="chat-header" id="chat-header">
                <h3>Select a user to start chatting</h3>
            </div>
            <div class="chat-messages" id="chat-messages">
                <!-- Messages will be loaded here -->
            </div>
            <div class="chat-input" id="chat-input" style="display: none;">
                <input type="text" id="message-input" placeholder="Type a message...">
                <button id="send-button">Send</button>
            </div>
        </div>
    </div>
    <script>const currentUserId = <?php echo $_SESSION['user_id']; ?>;</script>
    <script src="script.js"></script>
</body>
</html>