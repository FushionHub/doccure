<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login with Facial Recognition - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <style>
        .face-container {
            position: relative;
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
        }
        #video {
            width: 100%;
            border-radius: 10px;
        }
        .face-overlay {
            position: absolute;
            top: 0;
            left: 0;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Login with Facial Recognition</h2>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Step 1: Enter Email</h4>
                <input type="email" id="email" class="form-control" placeholder="Your email">
                <button id="start-camera" class="btn btn-primary mt-3">Start Camera</button>
            </div>
            
            <div class="col-md-6">
                <h4>Step 2: Face Recognition</h4>
                <div class="face-container">
                    <video id="video" autoplay muted></video>
                    <canvas id="overlay" class="face-overlay"></canvas>
                </div>
                <button id="verify-face" class="btn btn-success mt-3" disabled>Verify Face</button>
            </div>
        </div>

        <div class="mt-4">
            <h5>Alternative Login Methods</h5>
            <button id="use-otp" class="btn btn-secondary">Login with OTP</button>
            <button id="use-password" class="btn btn-secondary">Login with Password</button>
        </div>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script>
        let faceDescriptor = null;

        // Load face-api models
        Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri('/assets/models'),
            faceapi.nets.faceLandmark68Net.loadFromUri('/assets/models'),
            faceapi.nets.faceRecognitionNet.loadFromUri('/assets/models')
        ]).then(() => {
            console.log('Face-api models loaded');
        });

        $('#start-camera').click(async function() {
            const email = $('#email').val();
            if (!email) {
                alert('Please enter your email');
                return;
            }

            // Start video stream
            const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
            const video = document.getElementById('video');
            video.srcObject = stream;

            // Detect face
            video.addEventListener('play', () => {
                const canvas = document.getElementById('overlay');
                const displaySize = { width: video.width, height: video.height };
                faceapi.matchDimensions(canvas, displaySize);

                setInterval(async () => {
                    const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks()
                        .withFaceDescriptors();

                    if (detections.length > 0) {
                        faceDescriptor = detections[0].descriptor;
                        $('#verify-face').prop('disabled', false);

                        // Draw detection
                        const resizedDetections = faceapi.resizeResults(detections, displaySize);
                        canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                        faceapi.draw.drawDetections(canvas, resizedDetections);
                        faceapi.draw.drawFaceLandmarks(canvas, resizedDetections);
                    }
                }, 100);
            });
        });

        $('#verify-face').click(function() {
            const email = $('#email').val();

            if (!faceDescriptor) {
                alert('No face detected');
                return;
            }

            $.post('/auth/verify-face', {
                email: email,
                face_descriptor: JSON.stringify(Array.from(faceDescriptor))
            }, function(response) {
                if (response.status === 'success') {
                    alert('Face verified! Logging in...');
                    window.location.href = '/';
                } else {
                    alert(response.error || 'Face not recognized');
                }
            });
        });

        $('#use-otp').click(function() {
            window.location.href = '/login-otp';
        });

        $('#use-password').click(function() {
            window.location.href = '/login';
        });
    </script>
</body>
</html>
