document.addEventListener('DOMContentLoaded', function() {
    let selectedUserId = null;
    let pollInterval = null;

    // Load users
    fetch('users.php')
        .then(response => response.json())
        .then(users => {
            const usersList = document.getElementById('users-list');
            users.forEach(user => {
                const userDiv = document.createElement('div');
                userDiv.className = 'user-item';
                userDiv.textContent = user.username;
                userDiv.dataset.id = user.id;
                userDiv.addEventListener('click', () => selectUser(user.id, user.username));
                usersList.appendChild(userDiv);
            });
        });

    // Select user
    function selectUser(userId, username) {
        selectedUserId = userId;
        document.getElementById('chat-header').innerHTML = `<h3>Chatting with ${username}</h3>`;
        document.getElementById('chat-input').style.display = 'flex';
        loadMessages();
        if (pollInterval) clearInterval(pollInterval);
        pollInterval = setInterval(loadMessages, 1000);
    }

    // Load messages
    function loadMessages() {
        if (!selectedUserId) return;
        fetch(`fetch.php?receiver_id=${selectedUserId}`)
            .then(response => response.json())
            .then(messages => {
                const messagesDiv = document.getElementById('chat-messages');
                messagesDiv.innerHTML = '';
                messages.forEach(msg => {
                    const msgDiv = document.createElement('div');
                    msgDiv.className = 'message ' + (msg.sender_id == currentUserId ? 'sent' : 'received');
                    msgDiv.textContent = msg.message;
                    messagesDiv.appendChild(msgDiv);
                });
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            });
    }

    // Send message
    document.getElementById('send-button').addEventListener('click', sendMessage);
    document.getElementById('message-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') sendMessage();
    });

    function sendMessage() {
        const messageInput = document.getElementById('message-input');
        const message = messageInput.value.trim();
        if (!message || !selectedUserId) return;

        fetch('send.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `receiver_id=${selectedUserId}&message=${encodeURIComponent(message)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                loadMessages();
            }
        });
    }
});