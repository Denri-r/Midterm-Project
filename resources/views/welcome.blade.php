@extends('layouts.portfolio')

@section('content')
<style>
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
  
  @keyframes float {
    0%, 100% {
      transform: translateY(0px) rotate(0deg);
    }
    50% {
      transform: translateY(-15px) rotate(3deg);
    }
  }
  
  @keyframes gradientShift {
    0%, 100% {
      background-position: 0% 50%;
    }
    50% {
      background-position: 100% 50%;
    }
  }
  
  @keyframes pulse {
    0%, 100% {
      opacity: 1;
    }
    50% {
      opacity: 0.5;
    }
  }
  
  .animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out;
  }
  
  .animate-float {
    animation: float 6s ease-in-out infinite;
  }
  
  .animate-gradient {
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
  }
  
  .animate-pulse-slow {
    animation: pulse 3s ease-in-out infinite;
  }
  
  .bg-mesh {
    background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0);
    background-size: 20px 20px;
  }
</style>

<!-- Hero Section -->
<div class="relative overflow-hidden">
  <!-- Background with animated gradient -->
  <div class="absolute inset-0 animate-gradient bg-gradient-to-br from-blue-600 via-purple-600 via-pink-500 to-orange-500"></div>
  
  <!-- Mesh overlay -->
  <div class="absolute inset-0 bg-mesh opacity-30"></div>
  
  <!-- Floating elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-float" style="animation-delay: -2s;"></div>
    <div class="absolute top-1/4 left-1/4 w-32 h-32 bg-yellow-300/20 rounded-full blur-2xl animate-float" style="animation-delay: -4s;"></div>
    <div class="absolute bottom-1/3 right-1/3 w-24 h-24 bg-pink-300/30 rounded-full blur-2xl animate-float" style="animation-delay: -1s;"></div>
  </div>
  
  <!-- Main content -->
  <div class="relative z-10 min-h-screen flex items-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      
      <!-- Main heading -->
      <div class="animate-fade-in-up">
        <div class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 text-white text-sm font-medium mb-8">
          <span class="w-2 h-2 bg-emerald-400 rounded-full mr-2 animate-pulse-slow"></span>
          Welcome to {{ config('app.name', 'Portfolio') }}
        </div>
        
        <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 leading-tight">
          Create Your
          <span class="block bg-gradient-to-r from-yellow-300 via-pink-300 to-purple-300 bg-clip-text text-transparent">
            Digital Story
          </span>
        </h1>
        
        <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-3xl mx-auto leading-relaxed">
          Showcase your work, share your passion, and build connections with a portfolio that truly represents who you are as a creative professional.
        </p>
      </div>
      
      <!-- Action buttons -->
      <div class="animate-fade-in-up flex flex-col sm:flex-row gap-4 justify-center items-center mb-16" style="animation-delay: 0.2s;">
        @guest
          <a href="{{ route('register') }}" 
             class="group inline-flex items-center gap-3 px-8 py-4 bg-white text-gray-900 hover:bg-gray-50 rounded-2xl font-bold text-lg transition-all duration-300 transform hover:scale-105 shadow-2xl hover:shadow-3xl">
            <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            Start Your Journey
          </a>
          
          <a href="{{ route('login') }}" 
             class="inline-flex items-center gap-3 px-8 py-4 bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm rounded-2xl font-semibold text-lg transition-all duration-300 border border-white/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
            </svg>
            Sign In
          </a>
        @endguest
        
        @auth
          <a href="{{ route('dashboard') }}" 
             class="group inline-flex items-center gap-3 px-8 py-4 bg-white text-gray-900 hover:bg-gray-50 rounded-2xl font-bold text-lg transition-all duration-300 transform hover:scale-105 shadow-2xl">
            <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
            </svg>
            Go to Dashboard
          </a>
        @endauth
        
        <a href="{{ route('projects.index') }}" 
           class="inline-flex items-center gap-3 px-8 py-4 bg-transparent hover:bg-white/10 text-white rounded-2xl font-semibold text-lg transition-all duration-300 border border-white/30">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
          </svg>
          Explore Work
        </a>
      </div>
      
      <!-- Feature highlights -->
      <div class="animate-fade-in-up grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto" style="animation-delay: 0.4s;">
        <div class="text-center">
          <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">Beautiful Design</h3>
          <p class="text-white/80 text-sm">Showcase your work with stunning, responsive layouts that adapt to any device.</p>
        </div>
        
        <div class="text-center">
          <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">Lightning Fast</h3>
          <p class="text-white/80 text-sm">Built with modern web technologies for optimal performance and scalability.</p>
        </div>
        
        <div class="text-center">
          <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">Secure & Private</h3>
          <p class="text-white/80 text-sm">Your data is protected with enterprise-level security and privacy controls.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Call to Action Section -->
<div class="relative py-20 overflow-hidden bg-white">
  <div class="relative z-10 max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
    <div class="animate-fade-in-up">
      <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
        Ready to Build Your 
        <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Dream Portfolio?</span>
      </h2>
      <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto leading-relaxed">
        Join thousands of creatives who are already showcasing their work and growing their careers with our platform.
      </p>
      
      @guest
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
          <a href="{{ route('register') }}" 
             class="group inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:from-blue-700 hover:to-purple-700 rounded-2xl font-bold text-lg transition-all duration-300 transform hover:scale-105 shadow-2xl">
            <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            Get Started Free
          </a>
          
          <a href="{{ route('projects.index') }}" 
             class="inline-flex items-center gap-3 px-10 py-5 bg-white hover:bg-gray-50 text-gray-700 rounded-2xl font-semibold text-lg transition-all duration-300 border border-gray-200 shadow-sm hover:shadow-md">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            See Examples
          </a>
        </div>
      @else
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
          <a href="{{ route('dashboard') }}" 
             class="group inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:from-blue-700 hover:to-purple-700 rounded-2xl font-bold text-lg transition-all duration-300 transform hover:scale-105 shadow-2xl">
            <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
            </svg>
            Go to Dashboard
          </a>
        </div>
      @endguest
    </div>
  </div>
</div>
@endsection