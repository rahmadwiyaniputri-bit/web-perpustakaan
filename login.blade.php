<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0d1b0d 0%, #1a2e1a 25%, #0f2d0f 50%, #1e3d1e 75%, #0d1b0d 100%);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating particles background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, rgba(0, 255, 0, 0.3), transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(0, 255, 0, 0.2), transparent),
                radial-gradient(1px 1px at 90px 40px, rgba(0, 255, 0, 0.4), transparent),
                radial-gradient(1px 1px at 130px 80px, rgba(0, 255, 0, 0.3), transparent);
            background-repeat: repeat;
            background-size: 150px 100px;
            animation: particleFloat 20s linear infinite;
            opacity: 0.7;
        }

        @keyframes particleFloat {
            0% { transform: translateY(0px) translateX(0px); }
            33% { transform: translateY(-20px) translateX(10px); }
            66% { transform: translateY(-10px) translateX(-5px); }
            100% { transform: translateY(0px) translateX(0px); }
        }

        .login-container {
            background: linear-gradient(145deg, rgba(13, 27, 13, 0.95), rgba(26, 46, 26, 0.9));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 255, 0, 0.3);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.5),
                0 0 60px rgba(0, 255, 0, 0.1),
                inset 0 1px 0 rgba(0, 255, 0, 0.2);
            max-width: 450px;
            width: 100%;
            position: relative;
            animation: containerPulse 4s ease-in-out infinite alternate;
        }

        @keyframes containerPulse {
            0% { 
                box-shadow: 
                    0 20px 40px rgba(0, 0, 0, 0.5),
                    0 0 40px rgba(0, 255, 0, 0.1),
                    inset 0 1px 0 rgba(0, 255, 0, 0.2);
            }
            100% { 
                box-shadow: 
                    0 25px 50px rgba(0, 0, 0, 0.6),
                    0 0 80px rgba(0, 255, 0, 0.2),
                    inset 0 1px 0 rgba(0, 255, 0, 0.3);
            }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #00ff00, #32ff32, #00cc00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 
                0 0 30px rgba(0, 255, 0, 0.6),
                0 0 60px rgba(0, 255, 0, 0.4),
                0 0 90px rgba(0, 255, 0, 0.2);
            animation: logoGlow 2s ease-in-out infinite alternate;
            position: relative;
        }

        @keyframes logoGlow {
            0% {
                box-shadow: 
                    0 0 20px rgba(0, 255, 0, 0.6),
                    0 0 40px rgba(0, 255, 0, 0.4),
                    0 0 60px rgba(0, 255, 0, 0.2);
                transform: scale(1);
            }
            100% {
                box-shadow: 
                    0 0 40px rgba(0, 255, 0, 0.8),
                    0 0 80px rgba(0, 255, 0, 0.6),
                    0 0 120px rgba(0, 255, 0, 0.4);
                transform: scale(1.05);
            }
        }

        .logo-icon i {
            color: #0d1b0d;
            font-size: 2.5rem;
            animation: iconRotate 8s linear infinite;
        }

        @keyframes iconRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .logo-title {
            color: #00ff00;
            font-size: 1.8rem;
            font-weight: 700;
            text-shadow: 0 0 20px rgba(0, 255, 0, 0.8);
            animation: titlePulse 3s ease-in-out infinite;
            margin-bottom: 0.5rem;
        }

        @keyframes titlePulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .logo-subtitle {
            color: rgba(0, 255, 0, 0.7);
            font-size: 0.9rem;
            font-weight: 300;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: block;
            color: rgba(0, 255, 0, 0.9);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-shadow: 0 0 10px rgba(0, 255, 0, 0.3);
        }

        .input-container {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: rgba(13, 27, 13, 0.8);
            border: 2px solid rgba(0, 255, 0, 0.3);
            border-radius: 12px;
            color: #00ff00;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #00ff00;
            box-shadow: 
                0 0 20px rgba(0, 255, 0, 0.4),
                inset 0 0 20px rgba(0, 255, 0, 0.1);
            background: rgba(13, 27, 13, 0.9);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: rgba(0, 255, 0, 0.5);
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(0, 255, 0, 0.6);
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus + .input-icon {
            color: #00ff00;
            text-shadow: 0 0 10px rgba(0, 255, 0, 0.8);
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .custom-checkbox {
            position: relative;
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 0.75rem;
        }

        .custom-checkbox input {
            opacity: 0;
            position: absolute;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            width: 20px;
            height: 20px;
            background: rgba(13, 27, 13, 0.8);
            border: 2px solid rgba(0, 255, 0, 0.3);
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .custom-checkbox input:checked + .checkmark {
            background: #00ff00;
            border-color: #00ff00;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.6);
        }

        .checkmark::after {
            content: '';
            position: absolute;
            display: none;
            left: 6px;
            top: 2px;
            width: 6px;
            height: 10px;
            border: solid #0d1b0d;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .custom-checkbox input:checked + .checkmark::after {
            display: block;
        }

        .checkbox-label {
            color: rgba(0, 255, 0, 0.8);
            font-size: 0.9rem;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, #00cc00, #00ff00, #32ff32);
            border: none;
            border-radius: 12px;
            color: #0d1b0d;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 
                0 8px 20px rgba(0, 255, 0, 0.3),
                0 0 40px rgba(0, 255, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 30px rgba(0, 255, 0, 0.4),
                0 0 60px rgba(0, 255, 0, 0.3);
        }

        .login-button:active {
            transform: translateY(0px);
        }

        .forgot-password {
            text-align: center;
            margin-top: 1.5rem;
        }

        .forgot-password a {
            color: rgba(0, 255, 0, 0.8);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .forgot-password a:hover {
            color: #00ff00;
            text-shadow: 0 0 10px rgba(0, 255, 0, 0.8);
        }

        .divider {
            margin: 2rem 0;
            position: relative;
            text-align: center;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 0, 0.3), transparent);
        }

        .divider span {
            background: linear-gradient(145deg, rgba(13, 27, 13, 0.95), rgba(26, 46, 26, 0.9));
            color: rgba(0, 255, 0, 0.7);
            padding: 0 1rem;
            font-size: 0.8rem;
        }

        .social-login {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .social-button {
            width: 50px;
            height: 50px;
            border: 2px solid rgba(0, 255, 0, 0.3);
            background: rgba(13, 27, 13, 0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(0, 255, 0, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .social-button:hover {
            border-color: #00ff00;
            color: #00ff00;
            background: rgba(0, 255, 0, 0.1);
            box-shadow: 0 0 20px rgba(0, 255, 0, 0.3);
            transform: translateY(-2px);
        }

        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(13, 27, 13, 0.9);
            border-radius: 20px;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(0, 255, 0, 0.3);
            border-top: 3px solid #00ff00;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            color: #00ff00;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        /* Error messages styling */
        .error-message {
            color: #ff6b6b;
            font-size: 0.8rem;
            margin-top: 0.5rem;
            text-shadow: 0 0 5px rgba(255, 107, 107, 0.3);
        }

        .session-status {
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid rgba(0, 255, 0, 0.3);
            color: rgba(0, 255, 0, 0.9);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }
        @media (max-width: 480px) {
            .login-container {
                padding: 2rem;
                margin: 1rem;
            }
            
            .logo-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h1 class="logo-title">SecureApp</h1>
            <p class="logo-subtitle">Professional Dashboard</p>
        </div>

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-container">
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" :value="old('email')" required autofocus autocomplete="username">
                    <i class="fas fa-envelope input-icon"></i>
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required autocomplete="current-password">
                    <i class="fas fa-key input-icon"></i>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="checkbox-container">
                <div class="custom-checkbox">
                    <input type="checkbox" id="remember" name="remember">
                    <span class="checkmark"></span>
                </div>
                <label class="checkbox-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="login-button">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>

            <div class="forgot-password">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" id="forgotPasswordLink">Forgot your password?</a>
                @endif
            </div>
        </form>

        <div class="divider">
            <span>or continue with</span>
        </div>

        <div class="social-login">
            <a href="#" class="social-button" title="Google">
                <i class="fab fa-google"></i>
            </a>
            <a href="#" class="social-button" title="GitHub">
                <i class="fab fa-github"></i>
            </a>
            <a href="#" class="social-button" title="Microsoft">
                <i class="fab fa-microsoft"></i>
            </a>
        </div>

        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner"></div>
            <div class="loading-text">Signing you in...</div>
        </div>
    </div>

    <script>
        // Form submission with loading effect
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading overlay
            document.getElementById('loadingOverlay').style.display = 'flex';
            
            // Simulate login process
            setTimeout(() => {
                document.getElementById('loadingOverlay').style.display = 'none';
                alert('Login functionality would be handled by your backend!');
            }, 2000);
        });

        // Forgot password animation
        document.getElementById('forgotPasswordLink').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Forgot password functionality would redirect to password reset page!');
        });

        // Enhanced input animations
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-icon').style.transform = 'translateY(-50%) scale(1.1)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.input-icon').style.transform = 'translateY(-50%) scale(1)';
            });
        });

        // Dynamic background particles
        function createParticle() {
            const particle = document.createElement('div');
            particle.style.position = 'absolute';
            particle.style.width = Math.random() * 4 + 1 + 'px';
            particle.style.height = particle.style.width;
            particle.style.background = 'rgba(0, 255, 0, ' + (Math.random() * 0.5 + 0.2) + ')';
            particle.style.borderRadius = '50%';
            particle.style.left = Math.random() * window.innerWidth + 'px';
            particle.style.top = window.innerHeight + 'px';
            particle.style.pointerEvents = 'none';
            particle.style.zIndex = '1';
            
            document.body.appendChild(particle);
            
            const animationDuration = Math.random() * 3000 + 2000;
            const horizontalMovement = (Math.random() - 0.5) * 100;
            
            particle.animate([
                {
                    transform: translateY(0px) translateX(0px),
                    opacity: 0
                },
                {
                    transform: translateY(-20px) translateX(${horizontalMovement * 0.3}px),
                    opacity: 1,
                    offset: 0.1
                },
                {
                    transform: translateY(${-window.innerHeight - 100}px) translateX(${horizontalMovement}px),
                    opacity: 0
                }
            ], {
                duration: animationDuration,
                easing: 'ease-out'
            }).addEventListener('finish', () => {
                particle.remove();
            });
        }

        // Create particles periodically
        setInterval(createParticle, 300);
    </script>
</body>
</html>