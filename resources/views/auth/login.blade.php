<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ENI Investment Platform — Login</title>
    <meta name="theme-color" content="#FFCD00" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    
    <style>
        :root {
            --eni-yellow: #FFCD00;
            --eni-dark-blue: #0B2241;
            --eni-charcoal: #121417;
            --radius: 16px;
        }
        
        * { 
            box-sizing: border-box; 
            margin: 0;
            padding: 0;
        }
        
        html, body {
            width: 100%;
            height: 100%;
        }
        
        body {
            font-family: Inter, ui-sans-serif, system-ui;
            background: var(--eni-charcoal);
            color: #ffffff;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding-bottom: 80px;
        }
        
        /* Background Pattern */
        .background-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('/back.jpg');
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            z-index: 1;
            -webkit-background-size: cover;
            -moz-background-size: cover;
            -o-background-size: cover;
        }
        
        .background-pattern::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            z-index: 3;
        }
        
        /* Mobile optimization */
        @media (max-width: 768px) {
            .background-pattern {
                background-attachment: scroll;
            }
        }
        
        @media (max-width: 480px) {
            .background-pattern {
                background-attachment: scroll;
            }
        }
        
        /* Login Container */
        .login-container {
            position: relative;
            z-index: 100;
            width: 100%;
            max-width: 320px;
            padding: 0 20px;
        }
        
        /* Hide elements */
        .eni-logo {
            display: none !important;
        }
        
        .login-title {
            display: none !important;
        }
        
        .login-subtitle {
            display: none !important;
        }
        
        .checkbox-container {
            display: flex !important;
            align-items: center;
            margin-bottom: 16px;
            margin-top: 8px;
        }
        
        .checkbox-input {
            margin-right: 8px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        
        .checkbox-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            cursor: pointer;
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 16px;
            margin-bottom: 8px;
        }
        
        .forgot-password a {
            color: var(--eni-yellow);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }
        
        .forgot-password a:hover {
            text-decoration: underline;
        }
        
        .register-link {
            text-align: center;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
        }
        
        .register-link a {
            color: var(--eni-yellow);
            text-decoration: none;
            font-weight: 600;
            margin-left: 4px;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
        
        .status-message {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 12px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 16px;
        }
        
        .form-label {
            display: none !important;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 14px;
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 8px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--eni-yellow);
            box-shadow: 0 0 0 3px rgba(255, 205, 0, 0.1);
            background: rgba(0, 0, 0, 0.5);
        }
        
        /* Error Messages */
        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
        }
        
        /* Login Button */
        .login-button {
            display: block;
            width: auto;
            padding: 10px 28px;
            background: var(--eni-yellow);
            color: var(--eni-dark-blue);
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 12px auto 0 auto;
        }
        
        .login-button:hover {
            background: #f4c430;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 205, 0, 0.3);
        }
        
        .login-button:active {
            transform: translateY(0);
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            body {
                padding-bottom: 60px;
            }
            
            .login-container {
                max-width: 280px;
            }
            
            .form-input {
                padding: 11px 12px;
                font-size: 14px;
            }
            
            .login-button {
                padding: 9px 24px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="background-pattern"></div>
    
    <div class="login-container">
        <!-- ENI Logo -->
        <div class="eni-logo">
            <img src="{{ asset('images/eni-logo.svg') }}" alt="ENI Logo" />
        </div>
        
        <!-- Title -->
        <h1 class="login-title">Welcome Back</h1>
        <p class="login-subtitle">Sign in to your investment account</p>
        
        <!-- Session Status -->
        @if (session('status'))
            <div class="status-message">
                {{ session('status') }}
            </div>
        @endif
        
        <!-- Suspension Error -->
        @error('suspended')
            <div class="error-message" style="margin-bottom: 16px; padding: 10px; background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; border-radius: 8px; color: #ef4444; text-align: center; font-size: 12px;">
                {{ $message }}
            </div>
        @enderror
        
        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- Email or Username -->
            <div class="form-group">
                <label for="email" class="form-label">Email or Username</label>
                <input 
                    id="email" 
                    class="form-input" 
                    type="text" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus 
                    autocomplete="username"
                    placeholder="Email or Username"
                />
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    id="password" 
                    class="form-input" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password"
                    placeholder="Password"
                />
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Remember Me -->
            <div class="checkbox-container">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="checkbox-input" 
                    name="remember"
                >
                <label for="remember_me" class="checkbox-label">Remember me for 30 days</label>
            </div>
            
            <!-- Login Button -->
            <button type="submit" class="login-button">
                Sign In
            </button>
            
            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <div class="forgot-password">
                    <a href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                </div>
            @endif
            
            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="register-link">
                    Don't have an account?
                    <a href="{{ route('register') }}">Create one now</a>
                </div>
            @endif
        </form>
    </div>
</body>
</html>
