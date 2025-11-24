<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .onboarding-wrapper {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #09e5ab 0%, #2b5876 100%);
            color: white;
        }
        .onboarding-card {
            background: white;
            color: #333;
            padding: 40px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .step {
            display: none;
        }
        .step.active {
            display: block;
        }
        .step-icon {
            font-size: 60px;
            color: #09e5ab;
            margin-bottom: 20px;
        }
        .dots {
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .dot {
            height: 10px;
            width: 10px;
            background-color: #bbb;
            border-radius: 50%;
            display: inline-block;
            margin: 0 5px;
        }
        .dot.active {
            background-color: #09e5ab;
        }
    </style>
</head>
<body>

<div class="onboarding-wrapper">
    <div class="onboarding-card">
        
        <!-- Step 1: Welcome -->
        <div class="step active" id="step1">
            <div class="step-icon"><i class="fas fa-heartbeat"></i></div>
            <h2>Welcome to Doccure</h2>
            <p>Your AI-powered personal health assistant. Connect with doctors, get instant diagnosis, and manage your health.</p>
            <button class="btn btn-primary btn-block btn-lg mt-4" onclick="nextStep(2)">Get Started</button>
        </div>

        <!-- Step 2: AI Features -->
        <div class="step" id="step2">
            <div class="step-icon"><i class="fas fa-robot"></i></div>
            <h2>AI Digital Doctor</h2>
            <p>Use our advanced AI to analyze symptoms, transcribe voice notes, and get instant medical advice 24/7.</p>
            <button class="btn btn-primary btn-block btn-lg mt-4" onclick="nextStep(3)">Next</button>
        </div>

        <!-- Step 3: Permissions -->
        <div class="step" id="step3">
            <div class="step-icon"><i class="fas fa-microphone-alt"></i></div>
            <h2>Enable Permissions</h2>
            <p>To provide the best experience, we need access to your microphone for voice dictation and camera for video consultations.</p>
            <button class="btn btn-outline-primary btn-block mt-3" onclick="requestPermissions()">Enable Microphone & Camera</button>
            <button class="btn btn-primary btn-block btn-lg mt-4" onclick="finishOnboarding()">Start Using Doccure</button>
        </div>

        <div class="dots">
            <span class="dot active" id="dot1"></span>
            <span class="dot" id="dot2"></span>
            <span class="dot" id="dot3"></span>
        </div>

    </div>
</div>

<script>
    function nextStep(step) {
        document.querySelectorAll('.step').forEach(el => el.classList.remove('active'));
        document.getElementById('step' + step).classList.add('active');
        
        document.querySelectorAll('.dot').forEach(el => el.classList.remove('active'));
        document.getElementById('dot' + step).classList.add('active');
    }

    function requestPermissions() {
        navigator.mediaDevices.getUserMedia({ audio: true, video: true })
            .then(function(stream) {
                alert('Permissions granted!');
                stream.getTracks().forEach(track => track.stop()); // Stop immediately after check
            })
            .catch(function(err) {
                alert('Could not grant permissions: ' + err);
            });
    }

    function finishOnboarding() {
        window.location.href = '/onboarding/complete';
    }
</script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
