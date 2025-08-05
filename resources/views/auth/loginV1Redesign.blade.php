<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 flex items-center justify-center p-4">
        <!-- Background Pattern -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full opacity-10 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-br from-indigo-400 to-pink-600 rounded-full opacity-10 blur-3xl"></div>
        </div>
        
        <div class="relative w-full max-w-md">
            <!-- Logo & Header -->
            <div class="text-center mb-8">
                <div class="bg-white p-4 rounded-2xl shadow-lg inline-block mb-6">
                    <div class="bg-gradient-to-br from-blue-600 to-purple-600 p-3 rounded-xl">
                        <i class="fas fa-boxes text-white text-2xl"></i>
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang</h1>
                <p class="text-gray-600">Masuk ke Sistem Inventaris</p>
            </div>
            
            <!-- Login Card -->
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="p-8 pb-6">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <i class="fas fa-sign-in-alt text-blue-600"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Login</h2>
                            <p class="text-gray-600 text-sm">Masukkan kredensial Anda</p>
                        </div>
                    </div>
                    
                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                            <div class="flex items-center space-x-2 text-green-700">
                                <i class="fas fa-check-circle"></i>
                                <span class="text-sm">{{ session('status') }}</span>
                            </div>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf
                        
                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-envelope text-blue-600"></i>
                                    <span>Email</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input id="email" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="username"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('email') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="nama@email.com">
                                <div class="absolute left-4 top-3.5 text-gray-400">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            @error('email')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-lock text-blue-600"></i>
                                    <span>Password</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input id="password" 
                                       type="password" 
                                       name="password" 
                                       required 
                                       autocomplete="current-password"
                                       class="w-full pl-12 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('password') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Masukkan password">
                                <div class="absolute left-4 top-3.5 text-gray-400">
                                    <i class="fas fa-key"></i>
                                </div>
                                <button type="button" 
                                        id="togglePassword"
                                        class="absolute right-4 top-3.5 text-gray-400 hover:text-gray-600 transition-colors">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="flex items-center space-x-2 cursor-pointer">
                                <input id="remember_me" 
                                       type="checkbox" 
                                       name="remember"
                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        
                        <!-- Login Button -->
                        <button type="submit" 
                                id="loginBtn"
                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Masuk</span>
                        </button>
                    </form>
                </div>
                
                <!-- Card Footer -->
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                    <div class="text-center">
                        <p class="text-gray-600 text-sm">
                            Sistem Inventaris Barang
                        </p>
                        <p class="text-gray-500 text-xs mt-1">
                            © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Additional Info -->
            <div class="mt-8 text-center">
                <div class="bg-white bg-opacity-80 backdrop-blur-sm rounded-2xl p-4 shadow-lg">
                    <div class="flex items-center justify-center space-x-6 text-sm text-gray-600">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-shield-alt text-green-600"></i>
                            <span>Aman</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-clock text-blue-600"></i>
                            <span>24/7</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-headset text-purple-600"></i>
                            <span>Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Loading Overlay -->
        <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-8 shadow-2xl">
                <div class="flex flex-col items-center space-y-4">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                    <div class="text-center">
                        <p class="font-semibold text-gray-800">Memproses Login...</p>
                        <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'password') {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        });
        
        // Form submission with loading
        const loginForm = document.querySelector('form');
        const loginBtn = document.getElementById('loginBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        loginForm.addEventListener('submit', function(e) {
            // Show loading
            loadingOverlay.classList.remove('hidden');
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Memproses...</span>';
        });
        
        // Auto-focus email field
        document.getElementById('email').focus();
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Enter to submit
            if (e.key === 'Enter' && !e.shiftKey) {
                const activeElement = document.activeElement;
                if (activeElement.tagName === 'INPUT') {
                    loginForm.submit();
                }
            }
        });
        
        // Real-time validation
        const emailInput = document.getElementById('email');
        const passwordInputField = document.getElementById('password');
        
        emailInput.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('border-red-300', 'ring-2', 'ring-red-100');
            } else {
                this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
            }
        });
        
        passwordInputField.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('border-red-300', 'ring-2', 'ring-red-100');
            } else {
                this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
            }
        });
        
        // Remove validation classes on input
        emailInput.addEventListener('input', function() {
            this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
        });
        
        passwordInputField.addEventListener('input', function() {
            this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
        });
        
        // Notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full`;
            
            const colors = {
                error: 'bg-red-100 border-l-4 border-red-500 text-red-700',
                success: 'bg-green-100 border-l-4 border-green-500 text-green-700',
                info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-700'
            };
            
            const icons = {
                error: 'fas fa-exclamation-circle',
                success: 'fas fa-check-circle',
                info: 'fas fa-info-circle'
            };
            
            notification.classList.add(...colors[type].split(' '));
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="${icons[type]}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Show notification
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Hide notification
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }
        
        // Show error notifications if there are validation errors
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                showNotification('{{ $error }}', 'error');
            @endforeach
        @endif
    </script>
    
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Input focus effects */
        input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Button hover effects */
        button:hover {
            transform: translateY(-1px);
        }
        
        /* Background animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</body>
</html>
