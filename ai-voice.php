<?php
// AI Voice Assistant - Voice-First Interface
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/seo.php';

$page_title = "AI Voice Assistant";
$seo_data = [
    'title' => 'AI Voice Assistant | Voice-First Healthcare | Doccure',
    'description' => 'Hands-free healthcare with AI voice assistant. Voice commands for appointments, prescriptions, health queries, and emergency services.',
    'keywords' => 'AI voice assistant, voice healthcare, voice commands, hands-free medical, voice first'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <?php generate_seo_meta($seo_data); ?>
    <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    
    <style>
        .voice-container { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .voice-box { background: white; border-radius: 20px; padding: 50px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .voice-orb { width: 200px; height: 200px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; }
        .voice-orb:hover { transform: scale(1.05); }
        .voice-orb.listening { animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7); } 50% { box-shadow: 0 0 0 30px rgba(102, 126, 234, 0); } }
        .voice-orb i { font-size: 80px; color: white; }
        .transcript { background: #f8f9fa; padding: 20px; border-radius: 10px; min-height: 100px; margin: 20px 0; }
        .response { background: #e3f2fd; padding: 20px; border-radius: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="voice-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="voice-box text-center">
                        <h2><i class="fas fa-microphone-alt"></i> AI Voice Assistant</h2>
                        <p class="text-muted">Tap the microphone and speak your health needs</p>
                        
                        <div class="voice-orb" id="voiceOrb">
                            <i class="fas fa-microphone"></i>
                        </div>
                        
                        <p id="status" class="text-muted">Tap to start listening...</p>
                        
                        <div class="transcript" id="transcript" style="display: none;">
                            <strong>You said:</strong>
                            <p id="transcriptText"></p>
                        </div>
                        
                        <div class="response" id="response" style="display: none;">
                            <strong>AI Response:</strong>
                            <p id="responseText"></p>
                        </div>
                        
                        <div class="mt-4">
                            <h6>Try saying:</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <button class="btn btn-outline-primary btn-sm btn-block" onclick="quickCommand('Book an appointment')">
                                        "Book an appointment"
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-outline-primary btn-sm btn-block" onclick="quickCommand('I need an ambulance')">
                                        "I need an ambulance"
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-outline-primary btn-sm btn-block" onclick="quickCommand('Find nearest hospital')">
                                        "Find nearest hospital"
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h6>Voice Commands Available:</h6>
                            <div class="row text-left">
                                <div class="col-md-6">
                                    <ul class="small">
                                        <li>"Book appointment with Dr. [Name]"</li>
                                        <li>"Call an ambulance"</li>
                                        <li>"Find nearest hospital"</li>
                                        <li>"Check my appointments"</li>
                                        <li>"Refill my prescription"</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="small">
                                        <li>"What are my symptoms?"</li>
                                        <li>"Track my health"</li>
                                        <li>"Order medicine"</li>
                                        <li>"Emergency help"</li>
                                        <li>"Medical records"</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    
    <script>
    const voiceOrb = document.getElementById('voiceOrb');
    const status = document.getElementById('status');
    const transcript = document.getElementById('transcript');
    const transcriptText = document.getElementById('transcriptText');
    const response = document.getElementById('response');
    const responseText = document.getElementById('responseText');
    
    let recognition;
    let isListening = false;
    
    // Check for browser support
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.continuous = false;
        recognition.interimResults = false;
        recognition.lang = 'en-US';
        
        recognition.onstart = function() {
            isListening = true;
            voiceOrb.classList.add('listening');
            status.textContent = 'Listening... Speak now';
        };
        
        recognition.onresult = function(event) {
            const speechResult = event.results[0][0].transcript;
            transcriptText.textContent = speechResult;
            transcript.style.display = 'block';
            
            // Process command
            processVoiceCommand(speechResult);
        };
        
        recognition.onerror = function(event) {
            status.textContent = 'Error: ' + event.error;
            voiceOrb.classList.remove('listening');
            isListening = false;
        };
        
        recognition.onend = function() {
            voiceOrb.classList.remove('listening');
            isListening = false;
            status.textContent = 'Tap to start listening...';
        };
    } else {
        status.textContent = 'Voice recognition not supported in this browser';
    }
    
    voiceOrb.addEventListener('click', function() {
        if (!isListening && recognition) {
            recognition.start();
        }
    });
    
    function quickCommand(command) {
        transcriptText.textContent = command;
        transcript.style.display = 'block';
        processVoiceCommand(command);
    }
    
    function processVoiceCommand(command) {
        // Send to AI for processing
        $.ajax({
            url: '<?= APP_URL ?>/api/voice-command.php',
            method: 'POST',
            data: { command: command },
            success: function(result) {
                responseText.textContent = result.response;
                response.style.display = 'block';
                
                // Speak response
                if ('speechSynthesis' in window) {
                    const utterance = new SpeechSynthesisUtterance(result.response);
                    utterance.rate = 0.9;
                    utterance.pitch = 1;
                    window.speechSynthesis.speak(utterance);
                }
                
                // Execute action if needed
                if (result.action) {
                    executeAction(result.action);
                }
            }
        });
    }
    
    function executeAction(action) {
        switch(action.type) {
            case 'redirect':
                setTimeout(() => window.location.href = action.url, 2000);
                break;
            case 'call_ambulance':
                window.location.href = '<?= APP_URL ?>/ambulance-booking.php';
                break;
            case 'find_hospital':
                window.location.href = '<?= APP_URL ?>/find-hospital.php';
                break;
        }
    }
    </script>
</body>
</html>
