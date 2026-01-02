<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>PIN Login - ENI Platform</title>
    <meta name="theme-color" content="#0B2241">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(180deg, #0B2241 0%, #061428 50%, #030B15 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(255, 205, 0, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 205, 0, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 40% 40%, rgba(59, 130, 246, 0.03) 0%, transparent 30%);
            pointer-events: none;
        }
        
        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        /* PIN Dot Animation */
        .pin-dot-container {
            position: relative;
        }
        
        .pin-dot-ring {
            position: absolute;
            inset: -3px;
            border-radius: 12px;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .pin-dot-container.active .pin-dot-ring {
            border-color: #FFCD00;
            animation: pulse-ring 1s ease-out infinite;
        }
        
        .pin-dot-container.filled .pin-dot-ring {
            border-color: #FFCD00;
            animation: none;
        }
        
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.2); opacity: 0; }
        }
        
        /* Dial Button Effects */
        .dial-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .dial-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 205, 0, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }
        
        .dial-btn:active::before {
            width: 200%;
            height: 200%;
        }
        
        .dial-btn:active {
            transform: scale(0.95);
        }
        
        /* Success Animation */
        @keyframes success-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
            50% { box-shadow: 0 0 0 20px rgba(34, 197, 94, 0); }
        }
        
        .success-animation {
            animation: success-pulse 0.6s ease-out;
        }
        
        /* Error Shake */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-8px); }
            20%, 40%, 60%, 80% { transform: translateX(8px); }
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        /* Glow Effects */
        .glow-yellow {
            box-shadow: 0 0 40px rgba(255, 205, 0, 0.15);
        }
        
        /* Loading Spinner */
        .spinner {
            width: 24px;
            height: 24px;
            border: 3px solid rgba(11, 34, 65, 0.3);
            border-top-color: #0B2241;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Slide Up Animation */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-slide-up {
            animation: slideUp 0.6s ease-out forwards;
        }
        
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }

        /* Hide scrollbar */
        body::-webkit-scrollbar { display: none; }
        body { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="text-white">
    <div class="bg-pattern"></div>
    
    <div class="min-h-screen flex flex-col items-center justify-center px-6 py-4 relative z-10">
        <!-- Logo & Header -->
        <div class="text-center mb-4 animate-slide-up">
            <div class="flex justify-center mb-3">
                <div class="relative">
                    <div class="absolute inset-0 bg-eni-yellow/20 blur-2xl rounded-full scale-150"></div>
                    <img src="{{ asset('images/eni-logo.svg') }}" alt="ENI" class="h-12 w-auto relative z-10">
                </div>
            </div>
            <h1 class="text-xl font-bold text-white mb-1">Welcome Back</h1>
            <p class="text-white/50 text-xs">Enter your PIN to access your account</p>
        </div>
        
        <!-- User Card -->
        <div class="w-full max-w-sm mb-4 animate-slide-up delay-100">
            <div class="glass-card rounded-xl p-3 glow-yellow">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-12 h-12 bg-gradient-to-br from-eni-yellow to-yellow-600 rounded-xl flex items-center justify-center shadow-lg shadow-eni-yellow/30">
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="w-full h-full rounded-xl object-cover">
                            @else
                                <span class="text-lg font-bold text-eni-dark">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-5 h-5 bg-green-500 rounded-lg border-2 border-[#0B2241] flex items-center justify-center">
                            <i class="fas fa-check text-[8px] text-white"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-white font-bold text-base truncate">{{ $user->name }}</h3>
                        <p class="text-white/40 text-xs truncate">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('pin.login') }}" id="pin-form" class="w-full max-w-sm">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->id }}">
            <input type="hidden" name="pin" id="pin-input" value="">
            
            <!-- PIN Display -->
            <div class="mb-5 animate-slide-up delay-200">
                <p class="text-center text-white/60 text-xs mb-3">Enter your 4-digit PIN</p>
                <div class="flex justify-center gap-3" id="pin-dots">
                    @for($i = 1; $i <= 4; $i++)
                    <div class="pin-dot-container w-12 h-12 rounded-xl bg-white/5 border-2 border-white/10 flex items-center justify-center transition-all duration-300" data-index="{{ $i }}">
                        <div class="pin-dot-ring rounded-xl"></div>
                        <div class="pin-dot w-3 h-3 rounded-full bg-eni-yellow opacity-0 transform scale-0 transition-all duration-200"></div>
                    </div>
                    @endfor
                </div>
                
                @error('pin')
                <div class="mt-3 text-center">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-red-500/10 border border-red-500/20">
                        <i class="fas fa-exclamation-circle text-red-400 text-xs"></i>
                        <p class="text-red-400 text-xs">{{ $message }}</p>
                    </div>
                </div>
                @enderror
            </div>
            
            <!-- Number Pad -->
            <div class="animate-slide-up delay-300">
                <div class="grid grid-cols-3 gap-2.5 max-w-[240px] mx-auto mb-4">
                    @foreach([1, 2, 3, 4, 5, 6, 7, 8, 9] as $num)
                    <button type="button" class="dial-btn aspect-square rounded-xl bg-white/5 hover:bg-eni-yellow/20 border border-white/10 hover:border-eni-yellow/50 text-white text-xl font-semibold transition-all duration-200 flex items-center justify-center" data-number="{{ $num }}">
                        {{ $num }}
                    </button>
                    @endforeach
                    
                    <!-- Empty Space -->
                    <div class="aspect-square"></div>
                    
                    <!-- Zero -->
                    <button type="button" class="dial-btn aspect-square rounded-xl bg-white/5 hover:bg-eni-yellow/20 border border-white/10 hover:border-eni-yellow/50 text-white text-xl font-semibold transition-all duration-200 flex items-center justify-center" data-number="0">
                        0
                    </button>
                    
                    <!-- Backspace -->
                    <button type="button" id="clear-btn" class="aspect-square rounded-xl bg-white/5 hover:bg-red-500/20 border border-white/10 hover:border-red-500/30 text-white/60 hover:text-red-400 transition-all duration-200 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="animate-slide-up delay-400">
                <button type="submit" id="login-btn" disabled
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-eni-yellow to-yellow-500 text-eni-dark font-bold text-base shadow-lg shadow-eni-yellow/25 hover:shadow-eni-yellow/40 transition-all duration-300 disabled:opacity-40 disabled:shadow-none disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <span id="btn-text">
                        <i class="fas fa-sign-in-alt mr-1.5"></i>
                        Login with PIN
                    </span>
                    <div id="btn-spinner" class="spinner hidden"></div>
                </button>
                
                <!-- Alternative Options -->
                <div class="flex gap-2 mt-3">
                    <button type="button" onclick="window.location.href='{{ route('login') }}'"
                            class="flex-1 py-2.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 text-white/70 hover:text-white text-xs font-medium transition-all duration-200">
                        <i class="fas fa-key mr-1.5"></i>
                        Use Password
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('pin.clear') }}'"
                            class="flex-1 py-2.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 text-white/70 hover:text-white text-xs font-medium transition-all duration-200">
                        <i class="fas fa-user-circle mr-1.5"></i>
                        Switch User
                    </button>
                </div>
            </div>
        </form>
        
        <!-- Security Badge -->
        <div class="mt-4 text-center animate-slide-up delay-400">
            <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/5 border border-white/10">
                <div class="w-6 h-6 rounded-full bg-green-500/20 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-green-400 text-xs"></i>
                </div>
                <div class="text-left">
                    <p class="text-white/70 text-[10px] font-medium">Bank-Grade Security</p>
                    <p class="text-white/40 text-[9px]">256-bit AES encryption</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pinInput = document.getElementById('pin-input');
            const pinDotContainers = document.querySelectorAll('.pin-dot-container');
            const dialBtns = document.querySelectorAll('.dial-btn');
            const clearBtn = document.getElementById('clear-btn');
            const loginBtn = document.getElementById('login-btn');
            const btnText = document.getElementById('btn-text');
            const btnSpinner = document.getElementById('btn-spinner');
            const form = document.getElementById('pin-form');
            const pinDotsContainer = document.getElementById('pin-dots');

            let currentPin = '';
            let isSubmitting = false;

            // Dial button click
            dialBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    if (isSubmitting || currentPin.length >= 4) return;
                    
                    const number = this.getAttribute('data-number');
                    currentPin += number;
                    updateDisplay();
                    
                    // Haptic feedback (if supported)
                    if (navigator.vibrate) {
                        navigator.vibrate(10);
                    }

                    // Auto-submit when 4 digits entered
                    if (currentPin.length === 4) {
                        pinInput.value = currentPin;
                        submitForm();
                    }
                });
            });

            // Clear button
            clearBtn.addEventListener('click', function() {
                if (isSubmitting || currentPin.length === 0) return;
                
                currentPin = currentPin.slice(0, -1);
                updateDisplay();
                
                if (navigator.vibrate) {
                    navigator.vibrate(5);
                }
            });

            // Keyboard support
            document.addEventListener('keydown', function(e) {
                if (isSubmitting) return;
                
                if (e.key >= '0' && e.key <= '9' && currentPin.length < 4) {
                    currentPin += e.key;
                    updateDisplay();

                    if (currentPin.length === 4) {
                        pinInput.value = currentPin;
                        submitForm();
                    }
                } else if (e.key === 'Backspace') {
                    e.preventDefault();
                    if (currentPin.length > 0) {
                        currentPin = currentPin.slice(0, -1);
                        updateDisplay();
                    }
                }
            });

            function updateDisplay() {
                pinDotContainers.forEach((container, index) => {
                    const dot = container.querySelector('.pin-dot');
                    
                    // Remove all states first
                    container.classList.remove('active', 'filled');
                    
                    if (index < currentPin.length) {
                        // Filled state
                        container.classList.add('filled');
                        dot.style.opacity = '1';
                        dot.style.transform = 'scale(1)';
                        container.style.borderColor = 'rgba(255, 205, 0, 0.5)';
                        container.style.background = 'rgba(255, 205, 0, 0.1)';
                    } else if (index === currentPin.length) {
                        // Active (next to fill)
                        container.classList.add('active');
                        dot.style.opacity = '0';
                        dot.style.transform = 'scale(0)';
                        container.style.borderColor = 'rgba(255, 255, 255, 0.2)';
                        container.style.background = 'rgba(255, 255, 255, 0.05)';
                    } else {
                        // Empty state
                        dot.style.opacity = '0';
                        dot.style.transform = 'scale(0)';
                        container.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                        container.style.background = 'rgba(255, 255, 255, 0.05)';
                    }
                });

                loginBtn.disabled = currentPin.length !== 4;
                pinInput.value = currentPin;
            }

            function submitForm() {
                if (isSubmitting) return;
                
                isSubmitting = true;
                
                // Show loading state
                btnText.classList.add('hidden');
                btnSpinner.classList.remove('hidden');
                loginBtn.disabled = true;
                
                // Disable all buttons
                dialBtns.forEach(btn => btn.disabled = true);
                clearBtn.disabled = true;
                
                // Add success animation to dots
                pinDotContainers.forEach(container => {
                    container.classList.add('success-animation');
                    container.style.borderColor = 'rgba(34, 197, 94, 0.5)';
                    container.style.background = 'rgba(34, 197, 94, 0.1)';
                });
                
                // Submit after brief delay for visual feedback
                setTimeout(() => {
                    form.submit();
                }, 400);
            }

            // Show error animation if there's an error
            @error('pin')
            pinDotsContainer.classList.add('shake');
            setTimeout(() => {
                pinDotsContainer.classList.remove('shake');
            }, 500);
            @enderror

            // Initialize display
            updateDisplay();
        });
    </script>
</body>
</html>
