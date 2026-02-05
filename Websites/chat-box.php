<!-- Chat Icon -->
<div id="chat-button" onclick="toggleChat()">
    💬
</div>

<!-- Chat Window -->
<div id="chat-window">
    <div id="chat-header">
        <strong>Live Chat</strong>
        <span onclick="toggleChat()">✖</span>
    </div>

    <div id="chat-messages"></div>

    <form id="chat-form">
        <input type="text" id="chat-input" placeholder="Type your message..." required>
        <button type="submit">Send</button>
    </form>
</div>

<link rel="stylesheet" href="../Websites/chat-style.css">
<script src="../Websites/chat-script.js"></script>