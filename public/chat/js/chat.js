let currentRoomId = null;
let pusher = null;
let channel = null;

function connectPusher() {
    if (pusher) return;

    Pusher.logToConsole = false;

    pusher = new Pusher(window.VITE_PUSHER_APP_KEY || 'localkey', {
        wsHost: window.location.hostname,
        wsPort: window.VITE_PUSHER_PORT || 6001,
        forceTLS: (window.VITE_PUSHER_SCHEME || 'http') === 'https',
        enabledTransports: ['ws', 'wss'],
        disableStats: true,
        auth: {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }
    });
}

function openChat(id) {
    currentRoomId = id;
    document.getElementById('chatBody').innerHTML = '';

    subscribeToRoom(id);

    // Notify server that user opened the chat — mark messages as read
    fetch('/messages/mark-seen', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ room_id: id })
    });
}

/* SEND MESSAGE */
function sendMessage() {
    let msg = document.getElementById('message').value;
    if (!msg || !currentRoomId) return;

    appendMessage(msg, 'me');

    fetch('/messages/send', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ room_id: currentRoomId, message: msg })
    });

    document.getElementById('message').value = '';
}

/* APPEND MESSAGE */
function appendMessage(text, type, meta) {
    let div = document.createElement('div');
    div.className = 'message ' + type;
    div.innerText = text;
    if (meta && meta.id) div.dataset.id = meta.id;
    document.getElementById('chatBody').appendChild(div);
}

/* TYPING */
let typingTimer = null;
function sendTyping() {
    if (!currentRoomId) return;

    fetch('/chat/typing', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ room_id: currentRoomId })
    });
}

function subscribeToRoom(id) {
    connectPusher();

    // unsubscribe from previous channel
    if (channel) {
        try { pusher.unsubscribe(channel.name); } catch (e) { /*ignore*/ }
        channel = null;
    }

    // use presence channel so we can track online users
    channel = pusher.subscribe('presence-chat.' + id);

    channel.bind('pusher:subscription_succeeded', function (members) {
        renderOnline(members.members);
    });

    channel.bind('pusher:member_added', function (member) {
        addOnline(member.id, member.info);
    });

    channel.bind('pusher:member_removed', function (member) {
        removeOnline(member.id);
    });

    channel.bind('MessageSent', function (data) {
        // if message from self, show differently
        appendMessage(data.message.message, data.message.from_user_id === window.SESSION_USER_SL ? 'me' : 'other', data.message);
    });

    channel.bind('TypingEvent', function (data) {
        document.getElementById('typing').innerText = data.user + ' typing...';
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            document.getElementById('typing').innerText = '';
        }, 1000);
    });
}

function renderOnline(members) {
    // members: { id => { id, info } }
    let list = Object.values(members).map(m => `<div data-sl="${m.id}">${m.info.name}</div>`).join('');
    document.getElementById('onlineList').innerHTML = list;
}

function addOnline(id, info) {
    let div = document.createElement('div');
    div.dataset.sl = id;
    div.innerText = info.name;
    document.getElementById('onlineList').appendChild(div);
}

function removeOnline(id) {
    let el = document.querySelector(`#onlineList [data-sl='${id}']`);
    if (el) el.remove();
}

// Connect Pusher on page load
connectPusher();

