<?php 
// Include config
require_once __DIR__ . '/config.php';

// Include header
include __DIR__ . '/includes/header.php'; 
?>

<body>
    <div class="main-wrapper">
        <?php include __DIR__ . '/includes/nav.php'; ?>

        <!-- Breadcrumb -->
        <div class="breadcrumb-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-12 col-12">
                        <nav aria-label="breadcrumb" class="page-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/home">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pregnancy Care</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title">Pregnancy AI Assistant</h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Breadcrumb -->

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Sidebar -->
                    <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
                        <div class="profile-sidebar">
                            <div class="widget-profile pro-widget-content">
                                <div class="profile-info-widget">
                                    <a href="#" class="booking-doc-img">
                                        <img src="<?= APP_URL ?>/assets/img/patients/patient.jpg" alt="User Image">
                                    </a>
                                    <div class="profile-det-info">
                                        <h3>Pregnancy Tracker</h3>
                                        <div class="patient-details">
                                            <h5><i class="fas fa-baby"></i> Week <span id="current-week">12</span></h5>
                                            <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Due Date: 24 Oct 2025</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="dashboard-widget">
                                <nav class="dashboard-menu">
                                    <ul>
                                        <li class="active">
                                            <a href="#">
                                                <i class="fas fa-columns"></i>
                                                <span>Dashboard</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fas fa-calendar-check"></i>
                                                <span>Appointments</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fas fa-heartbeat"></i>
                                                <span>Vitals</span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <!-- /Sidebar -->

                    <div class="col-md-7 col-lg-8 col-xl-9">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Week-by-Week Guide</h4>
                                        <div class="form-group">
                                            <label>Select Week</label>
                                            <select class="form-control" id="week-selector">
                                                <?php for($i=1; $i<=40; $i++): ?>
                                                    <option value="<?= $i ?>" <?= $i==12 ? 'selected' : '' ?>>Week <?= $i ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        <div class="alert alert-info" id="week-advice">
                                            Loading advice...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card chat-window">
                                    <div class="card-header">
                                        <h4 class="card-title">Chat with Pregnancy AI</h4>
                                    </div>
                                    <div class="card-body chat-body" id="chat-box" style="height: 400px; overflow-y: auto; padding: 20px;">
                                        <div class="chat-line">
                                            <div class="chat-content">
                                                <span class="chat-date">System</span>
                                                <p>Hello! I'm your pregnancy assistant. Ask me anything about your pregnancy, diet, or symptoms.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="chat-input" placeholder="Type your question...">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" id="send-btn" type="button">Send</button>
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

        <?php include __DIR__ . '/includes/footer.php'; ?>
    </div>

    <!-- Scripts -->
    <script src="<?= APP_URL ?>/assets/js/jquery.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/popper.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/bootstrap.min.js"></script>
    <script src="<?= APP_URL ?>/assets/js/script.js"></script>

    <script>
        $(document).ready(function() {
            // Week Selector
            function updateWeekAdvice(week) {
                $.ajax({
                    url: '<?= APP_URL ?>/pregnancy_api.php',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ message: 'advice', week: week }),
                    success: function(response) {
                        $('#week-advice').text(response.response);
                        $('#current-week').text(week);
                    },
                    error: function(err) {
                        console.error("Error:", err);
                        $('#week-advice').text("Could not load advice. Please try again.");
                    }
                });
            }

            $('#week-selector').change(function() {
                updateWeekAdvice($(this).val());
            });

            // Initial load
            updateWeekAdvice(12);

            // Chat
            function sendMessage() {
                var message = $('#chat-input').val();
                if (!message) return;

                $('#chat-box').append('<div class="chat-line right"><div class="chat-content"><span class="chat-date">You</span><p>' + message + '</p></div></div>');
                $('#chat-input').val('');
                $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);

                $.ajax({
                    url: '<?= APP_URL ?>/pregnancy_api.php',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({ message: message }),
                    success: function(response) {
                        $('#chat-box').append('<div class="chat-line"><div class="chat-content"><span class="chat-date">AI Assistant</span><p>' + response.response + '</p></div></div>');
                        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                    },
                    error: function(err) {
                        $('#chat-box').append('<div class="chat-line"><div class="chat-content"><span class="chat-date">System</span><p>Error connecting to AI.</p></div></div>');
                    }
                });
            }

            $('#send-btn').click(sendMessage);
            $('#chat-input').keypress(function(e) {
                if (e.which == 13) sendMessage();
            });
        });
    </script>
    <style>
        .chat-line { margin-bottom: 15px; }
        .chat-line.right { text-align: right; }
        .chat-content { display: inline-block; padding: 10px 15px; border-radius: 10px; background: #f0f0f0; max-width: 80%; text-align: left; }
        .chat-line.right .chat-content { background: #007bff; color: white; }
        .chat-date { display: block; font-size: 12px; color: #888; margin-bottom: 5px; }
        .chat-line.right .chat-date { color: #eee; }
    </style>
</body>
</html>
