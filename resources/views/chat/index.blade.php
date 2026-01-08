<!DOCTYPE html>
<html>
<head>
    <title>Realtime Chat</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chat CSS -->
    <link href="{{ asset('chat/css/chat.css') }}" rel="stylesheet">

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
<div class="container-fluid">
    <div class="row vh-100">

        <!-- LEFT USER LIST -->
        <div class="col-4 border-end p-0">
            <div class="chat-users">
                <div class="p-3 fw-bold border-bottom">
                    Chats
                </div>

                <!-- User -->
                <div class="chat-user active" onclick="openChat(1)">
                    <div class="avatar">A</div>
                    <div>
                        <div class="name">Amit</div>
                        <div class="last-msg">Hello...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT CHAT AREA -->
        <div class="col-8 d-flex flex-column p-0">

            <!-- HEADER -->
            <div class="chat-header p-3 border-bottom">
                <b id="chatUser">Amit</b>
                <span id="typing" class="text-muted ms-2"></span>
            </div>

            <!-- MESSAGES -->
            <div class="chat-body flex-grow-1 p-3" id="chatBody">
                <!-- messages come here -->
            </div>

            <!-- INPUT -->
            <div class="chat-footer p-2 border-top">
                <div class="input-group">
                    <input type="text" id="message" class="form-control"
                           placeholder="Type a message"
                           onkeyup="sendTyping()">
                    <button class="btn btn-primary" onclick="sendMessage()">Send</button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    window.SESSION_USER_SL = "{{ session('usersl') }}";
    window.SESSION_USER_NAME = "{{ session('name') }}";
    window.VITE_PUSHER_APP_KEY = "{{ env('PUSHER_APP_KEY') }}";
    window.VITE_PUSHER_PORT = "{{ env('PUSHER_PORT', 6001) }}";
    window.VITE_PUSHER_SCHEME = "{{ env('PUSHER_SCHEME', 'http') }}";
</script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/dist/web/pusher.min.js"></script>
<script src="{{ asset('chat/js/chat.js') }}"></script>
</body>
</html>
