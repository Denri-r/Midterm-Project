<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Portfolio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(10deg); }
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            
            .animate-fade-in-up {
                animation: fadeInUp 0.8s ease-out;
            }
            
            .glass-effect {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
        </style>
    </head>
    <body class="antialiased">
        <!-- Background Elements -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float" style="animation-delay: -2s;"></div>
            <div class="absolute top-20 left-20 w-32 h-32 bg-yellow-300/20 rounded-full blur-2xl animate-float" style="animation-delay: -4s;"></div>
            <div class="absolute bottom-32 right-32 w-24 h-24 bg-pink-300/20 rounded-full blur-2xl animate-float" style="animation-delay: -1s;"></div>
        </div>
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4 relative z-10">
            <!-- Logo Section -->
            <div class="animate-fade-in-up mb-8">
                <a href="/" class="flex flex-col items-center group">
                    <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300 border border-white/20">
                        <x-application-logo class="w-8 h-8 fill-current text-white" />
                    </div>
                    <h1 class="text-2xl font-bold text-white text-center">{{ config('app.name', 'Portfolio') }}</h1>
                    <p class="text-white/80 text-sm mt-1">Welcome back to your creative space</p>
                </a>
            </div>

            <!-- Main Content Card -->
            <div class="w-full sm:max-w-md animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="glass-effect rounded-3xl shadow-2xl p-8 border border-white/20">
                    {{ $slot }}
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-8 text-center animate-fade-in-up" style="animation-delay: 0.4s;">
                <p class="text-white/70 text-sm">
                    © {{ date('Y') }} {{ config('app.name', 'Portfolio') }}. Made with ❤️
                </p>
            </div>
        </div>
    </body>
</html>
