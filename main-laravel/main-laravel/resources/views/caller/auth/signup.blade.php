<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>SwiftDesk - Sign Up</title>
    <meta name="description" content="Create your SwiftDesk account" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 600px;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            margin: 20px;
        }

        /* Left Side - Signup Form */
        .auth-form-section {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-height: 90vh;
            overflow-y: auto;
        }

        .auth-header {
            margin-bottom: 40px;
        }

        .auth-logo {
            font-size: 28px;
            font-weight: 700;
            color: #10b981;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .auth-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .auth-subtitle {
            font-size: 15px;
            color: #64748b;
            font-weight: 400;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: all 0.2s ease;
            font-family: inherit;
            background: #ffffff;
        }

        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: #64748b;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 24px;
        }

        .terms-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .terms-checkbox label {
            font-size: 14px;
            color: #64748b;
            cursor: pointer;
            line-height: 1.5;
        }

        .terms-checkbox a {
            color: #10b981;
            text-decoration: none;
            font-weight: 500;
        }

        .terms-checkbox a:hover {
            color: #059669;
        }

        .btn-signup {
            width: 100%;
            padding: 14px 24px;
            font-size: 15px;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-signup:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 32px 0;
            color: #94a3b8;
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .divider span {
            padding: 0 16px;
        }

        .social-login {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn-social {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-social:hover {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .helper-text {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        /* Right Side - Illustration */
        .auth-illustration-section {
            flex: 1;
            background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .illustration-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .illustration-image {
            width: 100%;
            max-width: 450px;
            height: auto;
            border-radius: 16px;
        }

        .illustration-text {
            color: white;
            margin-top: 32px;
        }

        .illustration-text h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .illustration-text p {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* Decorative Elements */
        .auth-illustration-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
        }

        .auth-illustration-section::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .auth-container {
                flex-direction: column;
                max-width: 500px;
            }

            .auth-illustration-section {
                order: -1;
                padding: 40px;
                min-height: 300px;
            }

            .illustration-image {
                max-width: 300px;
            }

            .illustration-text h2 {
                font-size: 24px;
            }

            .illustration-text p {
                font-size: 14px;
            }

            .auth-form-section {
                padding: 40px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .auth-container {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
            }

            .auth-form-section {
                padding: 32px 24px;
            }

            .auth-title {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <!-- Left Side - Signup Form -->
        <div class="auth-form-section">
            <div class="auth-header">
                <div class="auth-logo">Swift Desk</div>
                <h1 class="auth-title">Create account</h1>
                <p class="auth-subtitle">Start your journey with us today</p>
            </div>

            <form id="formSignup" action="/signup" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="firstName" class="form-label">First name</label>
                        <input
                            type="text"
                            class="form-input"
                            id="firstName"
                            name="first_name"
                            placeholder="John"
                            required
                        />
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="lastName" class="form-label">Last name</label>
                        <input
                            type="text"
                            class="form-input"
                            id="lastName"
                            name="last_name"
                            placeholder="Doe"
                            required
                        />
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        type="email"
                        class="form-input"
                        id="email"
                        name="email"
                        placeholder="john.doe@example.com"
                        required
                    />
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-input"
                            id="password"
                            name="password"
                            placeholder="Create a strong password"
                            required
                        />
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword" class="form-label">Confirm password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-input"
                            id="confirmPassword"
                            name="password_confirmation"
                            placeholder="Confirm your password"
                            required
                        />
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="terms-checkbox">
                    <input type="checkbox" id="terms" name="terms" required />
                    <label for="terms">
                        I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-signup">Create account</button>

                <div class="divider">
                    <span>or sign up with</span>
                </div>

                <div class="social-login">
                    <a href="{{config('app.url')}}login/google/start" class="btn-social">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                    </a>
                </div>

                <p class="helper-text">
                    Already have an account? <a href="/" style="color: #10b981; font-weight: 500; text-decoration: none;">Sign in</a>
                </p>
            </form>
        </div>

        <!-- Right Side - Illustration -->
        <div class="auth-illustration-section">
            <div class="illustration-content">
                <img src="{{ asset('images/signup-illustration.png') }}" alt="Welcome" class="illustration-image" onerror="this.style.display='none'" />
                <div class="illustration-text">
                    <h2>Join Our Community</h2>
                    <p>Get started with your free account and unlock all features</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }

        // Password validation
        const form = document.getElementById('formSignup');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;

            if (!terms) {
                alert('Please accept the Terms of Service and Privacy Policy');
                return false;
            }

            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return false;
            }

            if (password.length < 8) {
                alert('Password must be at least 8 characters long!');
                return false;
            }

            // Demo success message
            alert('🎉 Account Created Successfully!\n\nWelcome, ' + firstName + ' ' + lastName + '!\n\nThis is a demo page. In a real application, your account would be created now.\n\nEmail: ' + email);
            
            // Optionally redirect to login page
            window.location.href = '/';
            
            return false;
        });
    </script>
</body>
</html>
