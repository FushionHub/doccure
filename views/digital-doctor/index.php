<?php include dirname(__DIR__) . "/includes/header.php"; ?>

<body>
    <div class="main-wrapper">
        <?php include dirname(__DIR__) . "/includes/nav.php"; ?>

        <div class="breadcrumb-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-12 col-12">
                        <nav aria-label="breadcrumb" class="page-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Digital Doctor</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title">AI Digital Doctor</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>Symptom Checker</h4>
                                        <div class="form-group">
                                            <label>Describe your symptoms (or use microphone)</label>
                                            <textarea id="symptoms-input" class="form-control" rows="5"></textarea>
                                            <button id="mic-btn" class="btn btn-secondary mt-2"><i class="fas fa-microphone"></i> Dictate</button>
                                        </div>
                                        <button id="analyze-btn" class="btn btn-primary">Analyze Symptoms</button>
                                    </div>
                                    <div class="col-md-6">
                                        <h4>AI Analysis</h4>
                                        <div id="ai-result" class="alert alert-info" style="display:none;"></div>
                                        
                                        <div id="voice-response-section" style="display:none; margin-top: 20px;">
                                            <h5><i class="fas fa-volume-up"></i> Doctor's Voice Note</h5>
                                            <audio id="voice-player" controls style="width: 100%;">
                                                <source src="" type="audio/mpeg">
                                                Your browser does not support the audio element.
                                            </audio>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <h4>Chat with AI Assistant</h4>
                                        <div id="chat-box" style="height: 300px; overflow-y: scroll; border: 1px solid #ddd; padding: 10px; margin-bottom: 10px;">
                                            <!-- Chat messages -->
                                        </div>
                                        <div class="input-group">
                                            <input type="text" id="chat-input" class="form-control" placeholder="Ask a medical question...">
                                            <div class="input-group-append">
                                                <button id="send-chat-btn" class="btn btn-primary">Send</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include dirname(__DIR__) . "/includes/footer.php"; ?>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script>
        // Simple AI interaction scripts
        $('#analyze-btn').click(function() {
            const symptoms = $('#symptoms-input').val();
            $.ajax({
                url: '/digital-doctor/analyze',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({symptoms: symptoms}),
                success: function(res) {
                    $('#ai-result').show().html('<strong>Diagnosis:</strong> ' + res.diagnosis + '<br><strong>Recommendations:</strong> ' + res.recommendations.join(', ') + '<br><strong>Risk Level:</strong> ' + res.risk_level);
                    
                    // Simulate receiving a voice response URL (in real app, this comes from backend)
                    // For demo, we use a placeholder or the backend could return it
                    $('#voice-response-section').show();
                    $('#voice-player source').attr('src', '/assets/audio/sample_response.mp3');
                    $('#voice-player')[0].load();
                }
            });
        });

        $('#send-chat-btn').click(function() {
            const msg = $('#chat-input').val();
            $('#chat-box').append('<div class="text-right"><strong>You:</strong> ' + msg + '</div>');
            $('#chat-input').val('');
            
            $.ajax({
                url: '/digital-doctor/chat',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({message: msg}),
                success: function(res) {
                    $('#chat-box').append('<div class="text-left"><strong>AI:</strong> ' + res.response + '</div>');
                    $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                }
            });
        });
    </script>
</body>
</html>
