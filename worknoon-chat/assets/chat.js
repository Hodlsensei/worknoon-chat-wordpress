document.addEventListener('DOMContentLoaded', function () {
    var wrap = document.querySelector('.worknoon-chat-wrap');
    if (!wrap) return;

    var token = localStorage.getItem('wn_token');
    var apiUrl = worknoonConfig.apiUrl;
    var socketUrl = worknoonConfig.socketUrl;
    var orderId = wrap.dataset.order || null;
    var productId = wrap.dataset.product || null;
    var conversationId = null;
    var socket = null;

    var messagesEl = document.getElementById('wn-messages');
    var inputEl = document.getElementById('wn-input');
    var sendBtn = document.getElementById('wn-send');
    var statusEl = document.getElementById('wn-status');

    if (!token) {
        if (messagesEl) messagesEl.innerHTML = '<div class="wn-chat-loading">Please <a href="/login" style="color:#6c63ff">log in</a> to chat.</div>';
        return;
    }

    // Connect socket
    if (typeof io !== 'undefined') {
        socket = io(socketUrl, { auth: { token: token } });
        socket.on('connect', function () {
            if (statusEl) statusEl.textContent = 'Online';
            statusEl.style.color = '#22c55e';
        });
        socket.on('disconnect', function () {
            if (statusEl) statusEl.textContent = 'Offline';
            statusEl.style.color = '#ef4444';
        });
        socket.on('message:new', function (msg) {
            appendMessage(msg);
        });
    }

    // Load or start conversation with first available agent
    fetch(apiUrl + '/users/agents', {
        headers: { 'Authorization': 'Bearer ' + token }
    })
    .then(r => r.json())
    .then(data => {
        if (data.agents && data.agents.length > 0) {
            var agentId = data.agents[0]._id;
            return fetch(apiUrl + '/conversations', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + token, 'Content-Type': 'application/json' },
                body: JSON.stringify({ participantId: agentId, orderId: orderId, productId: productId })
            });
        }
    })
    .then(r => r && r.json())
    .then(data => {
        if (data && data.conversation) {
            conversationId = data.conversation._id;
            if (socket) socket.emit('conversation:join', conversationId);
            loadMessages();
        } else {
            if (messagesEl) messagesEl.innerHTML = '<div class="wn-chat-loading">No agents available.</div>';
        }
    })
    .catch(() => {
        if (messagesEl) messagesEl.innerHTML = '<div class="wn-chat-loading">Could not connect to chat.</div>';
    });

    function loadMessages() {
        fetch(apiUrl + '/messages/' + conversationId, {
            headers: { 'Authorization': 'Bearer ' + token }
        })
        .then(r => r.json())
        .then(data => {
            if (messagesEl) messagesEl.innerHTML = '';
            (data.messages || []).forEach(appendMessage);
        });
    }

    function appendMessage(msg) {
        if (!messagesEl) return;
        var currentUser = JSON.parse(localStorage.getItem('wn_user') || '{}');
        var isMine = msg.sender && (msg.sender._id === currentUser.id || msg.sender._id === currentUser._id);
        var div = document.createElement('div');
        div.className = 'wn-msg ' + (isMine ? 'wn-msg-sent' : 'wn-msg-recv');
        var time = new Date(msg.createdAt).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        div.innerHTML = '<div>' + escHtml(msg.content) + '</div><div class="wn-msg-time">' + time + '</div>';
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function sendMessage() {
        if (!inputEl || !inputEl.value.trim() || !conversationId) return;
        var content = inputEl.value.trim();
        inputEl.value = '';
        if (socket) {
            socket.emit('message:send', { conversationId: conversationId, content: content, type: 'text' });
        }
    }

    if (sendBtn) sendBtn.addEventListener('click', sendMessage);
    if (inputEl) inputEl.addEventListener('keydown', function (e) { if (e.key === 'Enter') sendMessage(); });

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }
});
