<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Call Notifications - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <style>
        .notification-popup {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 350px;
            background: white;
            border: 2px solid #09e5ab;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            z-index: 9999;
            display: none;
        }
        .notification-popup.show {
            display: block;
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateX(400px); }
            to { transform: translateX(0); }
        }
        .ringing {
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    </style>
</head>
<body>
    <div id="notification-popup" class="notification-popup">
        <h4 class="ringing">📞 Incoming Call</h4>
        <p id="caller-name">Dr. John Doe</p>
        <p id="call-type">Video Call</p>
        <div class="mt-3">
            <button id="accept-call" class="btn btn-success btn-block">Accept</button>
            <button id="decline-call" class="btn btn-danger btn-block mt-2">Decline</button>
        </div>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script>
        // Poll for new call notifications
        setInterval(function() {
            $.get('/call/notifications', function(notifications) {
                if (notifications.length > 0) {
                    const call = notifications[0];
                    showCallNotification(call);
                }
            });
        }, 3000); // Check every 3 seconds

        function showCallNotification(call) {
            $('#caller-name').text(call.first_name + ' ' + call.last_name);
            $('#call-type').text(call.call_type === 'video' ? 'Video Call' : 'Voice Call');
            $('#notification-popup').addClass('show');

            // Play ringtone (mock)
            playRingtone();

            // Accept call
            $('#accept-call').off('click').on('click', function() {
                window.location.href = '/call/' + call.call_type + '?session=' + call.call_session_id;
                markAsRead(call.id);
            });

            // Decline call
            $('#decline-call').off('click').on('click', function() {
                $('#notification-popup').removeClass('show');
                markAsRead(call.id);
            });
        }

        function markAsRead(notificationId) {
            $.post('/call/notifications/read', {notification_id: notificationId});
        }

        function playRingtone() {
            // Mock ringtone - in production, use actual audio file
            // const audio = new Audio('/assets/audio/ringtone.mp3');
            // audio.play();
        }
    </script>
</body>
</html>
