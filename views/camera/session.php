<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camera Session - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <style>
        #video-container {
            position: relative;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }
        video {
            width: 100%;
            border: 2px solid #09e5ab;
            border-radius: 10px;
        }
        .thermal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Medical Camera Session</h2>
        <div class="row mb-3">
            <div class="col-md-12">
                <button id="start-video" class="btn btn-success">Start Video Call</button>
                <button id="start-thermal" class="btn btn-warning">Start Thermal Scan</button>
                <button id="start-xray" class="btn btn-info">Simulate X-Ray</button>
                <button id="stop-session" class="btn btn-danger">Stop Session</button>
            </div>
        </div>
        <div id="video-container">
            <video id="video-stream" autoplay></video>
            <canvas id="thermal-overlay" class="thermal-overlay"></canvas>
        </div>
        <div id="analysis-result" class="mt-3"></div>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script>
        let stream = null;
        let sessionId = null;

        $('#start-video').click(async function() {
            stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            document.getElementById('video-stream').srcObject = stream;
            
            $.post('/camera/start-session', {session_type: 'video'}, function(res) {
                sessionId = res.session_id;
                alert('Video session started');
            });
        });

        $('#start-thermal').click(async function() {
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
            document.getElementById('video-stream').srcObject = stream;
            
            // Simulate thermal overlay
            const canvas = document.getElementById('thermal-overlay');
            const ctx = canvas.getContext('2d');
            canvas.width = 800;
            canvas.height = 600;
            
            setInterval(() => {
                ctx.fillStyle = 'rgba(255, 0, 0, 0.3)';
                ctx.fillRect(Math.random() * 800, Math.random() * 600, 50, 50);
            }, 500);

            $.post('/camera/start-session', {session_type: 'thermal'}, function(res) {
                sessionId = res.session_id;
                alert('Thermal scan started');
            });
        });

        $('#stop-session').click(function() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
            if (sessionId) {
                $.post('/camera/end-session', {session_id: sessionId}, function() {
                    alert('Session ended');
                });
            }
        });
    </script>
</body>
</html>
