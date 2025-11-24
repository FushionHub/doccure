<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chat - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .chat-container {
            height: 600px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 20px;
            background: #f9f9f9;
        }
        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 10px;
        }
        .message.user {
            background: #09e5ab;
            color: white;
            text-align: right;
        }
        .message.ai {
            background: #e9ecef;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>AI Medical Assistant Chat</h2>
        <div class="chat-container" id="chat-container">
            <?php foreach ($messages as $msg): ?>
                <div class="message <?= $msg['is_ai_response'] ? 'ai' : 'user' ?>">
                    <strong><?= $msg['is_ai_response'] ? 'AI Doctor' : 'You' ?>:</strong>
                    <p><?= htmlspecialchars($msg['message']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="input-group mt-3">
            <input type="text" id="message-input" class="form-control" placeholder="Type your message...">
            <button id="send-btn" class="btn btn-primary">Send</button>
        </div>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script>
        $('#send-btn').click(function() {
            const msg = $('#message-input').val();
            if (!msg) return;

            $.post('/chat/send', {message: msg}, function(res) {
                $('#chat-container').append('<div class="message user"><strong>You:</strong><p>' + msg + '</p></div>');
                if (res.ai_response) {
                    $('#chat-container').append('<div class="message ai"><strong>AI Doctor:</strong><p>' + res.ai_response + '</p></div>');
                }
                $('#message-input').val('');
                $('#chat-container').scrollTop($('#chat-container')[0].scrollHeight);
            });
        });
    </script>
</body>
</html>
