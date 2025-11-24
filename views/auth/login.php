<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Doccure</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .login-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .social-login-btn {
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-google {
            background: #DB4437;
            color: white;
        }
        .btn-linkedin {
            background: #0077B5;
            color: white;
        }
        .btn-apple {
            background: #000000;
            color: white;
        }
        .btn-microsoft {
            background: #00A4EF;
            color: white;
        }
        .btn-github {
            background: #333;
            color: white;
        }
        .social-login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
        }
        .divider span {
            background: white;
            padding: 0 15px;
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <h2 class="text-center mb-4">Welcome to Doccure</h2>
            
            <!-- Social Login Options -->
            <div class="social-logins">
                <button class="social-login-btn btn-google" onclick="loginWith('google')">
                    <i class="fab fa-google"></i> Continue with Google
                </button>
                
                <button class="social-login-btn btn-linkedin" onclick="loginWith('linkedin')">
                    <i class="fab fa-linkedin"></i> Continue with LinkedIn
                </button>
                
                <button class="social-login-btn btn-apple" onclick="loginWith('apple')">
                    <i class="fab fa-apple"></i> Continue with Apple
                </button>
                
                <button class="social-login-btn btn-microsoft" onclick="loginWith('microsoft')">
                    <i class="fab fa-microsoft"></i> Continue with Microsoft
                </button>
                
                <button class="social-login-btn btn-github" onclick="loginWith('github')">
                    <i class="fab fa-github"></i> Continue with GitHub
                </button>
            </div>

            <div class="divider">
                <span>OR</span>
            </div>

            <!-- Email/Password Login -->
            <form id="login-form">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <div class="divider">
                <span>Alternative Login Methods</span>
            </div>

            <!-- Alternative Login Methods -->
            <div class="text-center">
                <a href="/login-otp" class="btn btn-outline-primary btn-block">Login with OTP</a>
                <a href="/login-face" class="btn btn-outline-success btn-block">Login with Face Recognition</a>
            </div>

            <div class="text-center mt-3">
                <p>Don't have an account? <a href="/register">Sign up</a></p>
                <p><a href="/forgot-password">Forgot Password?</a></p>
            </div>
        </div>
    </div>

    <script src="/assets/js/jquery.min.js"></script>
    <script>
        function loginWith(provider) {
            // OAuth URLs for each provider
            const oauthUrls = {
                google: 'https://accounts.google.com/o/oauth2/v2/auth?client_id=' + encodeURIComponent('<?= $_ENV["GOOGLE_CLIENT_ID"] ?? "" ?>') + '&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/callback/google') + '&response_type=code&scope=email profile',
                
                linkedin: 'https://www.linkedin.com/oauth/v2/authorization?client_id=' + encodeURIComponent('<?= $_ENV["LINKEDIN_CLIENT_ID"] ?? "" ?>') + '&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/callback/linkedin') + '&response_type=code&scope=r_liteprofile r_emailaddress',
                
                apple: 'https://appleid.apple.com/auth/authorize?client_id=' + encodeURIComponent('<?= $_ENV["APPLE_CLIENT_ID"] ?? "" ?>') + '&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/callback/apple') + '&response_type=code&scope=name email&response_mode=form_post',
                
                microsoft: 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize?client_id=' + encodeURIComponent('<?= $_ENV["MICROSOFT_CLIENT_ID"] ?? "" ?>') + '&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/callback/microsoft') + '&response_type=code&scope=openid profile email',
                
                github: 'https://github.com/login/oauth/authorize?client_id=' + encodeURIComponent('<?= $_ENV["GITHUB_CLIENT_ID"] ?? "" ?>') + '&redirect_uri=' + encodeURIComponent(window.location.origin + '/auth/callback/github') + '&scope=user:email'
            };

            if (oauthUrls[provider]) {
                window.location.href = oauthUrls[provider];
            }
        }

        $('#login-form').submit(function(e) {
            e.preventDefault();
            
            const email = $('#email').val();
            const password = $('#password').val();

            $.post('/auth/login', {
                email: email,
                password: password
            }, function(response) {
                if (response.status === 'success') {
                    window.location.href = '/';
                } else if (response.status === '2fa_required') {
                    window.location.href = '/verify-2fa';
                } else {
                    alert(response.error || 'Login failed');
                }
            });
        });
    </script>
</body>
</html>
