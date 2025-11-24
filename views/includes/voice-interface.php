<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice-First Interface - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <style>
        .voice-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #09e5ab 0%, #00b894 100%);
            border: none;
            box-shadow: 0 4px 20px rgba(9, 229, 171, 0.4);
            cursor: pointer;
            z-index: 9998;
            transition: all 0.3s ease;
        }
        .voice-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(9, 229, 171, 0.6);
        }
        .voice-button.listening {
            animation: pulse 1.5s infinite;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.15); }
        }
        .voice-feedback {
            position: fixed;
            bottom: 120px;
            right: 30px;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            max-width: 300px;
            display: none;
            z-index: 9997;
        }
        .voice-feedback.show {
            display: block;
            animation: slideUp 0.3s ease-out;
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Voice-First Button (appears on all pages) -->
    <button id="voice-button" class="voice-button" title="Voice Command">
        <i class="fas fa-microphone" style="font-size: 30px; color: white;"></i>
    </button>

    <div id="voice-feedback" class="voice-feedback">
        <p id="voice-status">Click the microphone to start</p>
        <p id="voice-command" style="font-weight: bold; color: #09e5ab;"></p>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script>
        let recognition;
        let isListening = false;

        // Initialize Speech Recognition
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            recognition = new SpeechRecognition();
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.lang = 'en-US';

            recognition.onstart = function() {
                isListening = true;
                $('#voice-button').addClass('listening');
                $('#voice-status').text('Listening...');
                $('#voice-feedback').addClass('show');
            };

            recognition.onresult = function(event) {
                const command = event.results[0][0].transcript;
                $('#voice-command').text(command);
                processVoiceCommand(command);
            };

            recognition.onend = function() {
                isListening = false;
                $('#voice-button').removeClass('listening');
                setTimeout(() => {
                    $('#voice-feedback').removeClass('show');
                }, 3000);
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
                $('#voice-status').text('Error: ' + event.error);
            };
        }

        $('#voice-button').click(function() {
            if (!recognition) {
                alert('Speech recognition not supported in this browser');
                return;
            }

            if (isListening) {
                recognition.stop();
            } else {
                recognition.start();
            }
        });

        function processVoiceCommand(command) {
            const currentPage = window.location.pathname;

            $.post('/voice/command', {
                command: command,
                page: currentPage
            }, function(response) {
                $('#voice-status').text('Processing...');

                if (response.intent === 'navigate' && response.url) {
                    $('#voice-status').text('Navigating to ' + response.url);
                    setTimeout(() => {
                        window.location.href = response.url;
                    }, 1000);
                } else if (response.intent === 'search') {
                    $('#voice-status').text('Searching for: ' + response.query);
                    // Implement search functionality
                } else if (response.intent === 'ai_query') {
                    $('#voice-status').text('AI Response:');
                    $('#voice-command').text(response.response);
                    speak(response.response);
                } else {
                    $('#voice-status').text(response.message || 'Command not recognized');
                }
            });
        }

        function speak(text) {
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.rate = 0.9;
                utterance.pitch = 1;
                window.speechSynthesis.speak(utterance);
            }
        }

        // Voice note recording for messages
        function startVoiceNote() {
            navigator.mediaDevices.getUserMedia({ audio: true })
                .then(stream => {
                    const mediaRecorder = new MediaRecorder(stream);
                    const audioChunks = [];

                    mediaRecorder.ondataavailable = event => {
                        audioChunks.push(event.data);
                    };

                    mediaRecorder.onstop = () => {
                        const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                        uploadVoiceNote(audioBlob);
                    };

                    mediaRecorder.start();

                    // Stop after 60 seconds or when user clicks stop
                    setTimeout(() => {
                        if (mediaRecorder.state === 'recording') {
                            mediaRecorder.stop();
                        }
                    }, 60000);

                    // Store mediaRecorder globally to allow manual stop
                    window.currentRecorder = mediaRecorder;
                });
        }

        function uploadVoiceNote(audioBlob) {
            const formData = new FormData();
            formData.append('voice_note', audioBlob, 'voice_note.webm');

            $.ajax({
                url: '/voice/upload',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('Voice note uploaded:', response);
                    // Display voice note in chat or message
                }
            });
        }
    </script>
</body>
</html>
