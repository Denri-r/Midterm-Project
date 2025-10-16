@extends('layouts.portfolio')

@section('content')
<!-- Modern CSS animations -->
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
  
  @keyframes float {
    0%, 100% {
      transform: translateY(0px) rotate(0deg);
    }
    50% {
      transform: translateY(-10px) rotate(5deg);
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
  
  @keyframes sparkle {
    0%, 100% {
      opacity: 0.4;
      transform: scale(1);
    }
    50% {
      opacity: 1;
      transform: scale(1.2);
    }
  }
  
  .animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
  }
  
  .animate-float {
    animation: float 3s ease-in-out infinite;
  }
  
  .animate-gradient {
    background-size: 200% 200%;
    animation: gradientShift 8s ease infinite;
  }
  
  .animate-sparkle {
    animation: sparkle 2s ease-in-out infinite;
  }
</style>

<!-- Hero Section with Modern Design -->
<div class="relative min-h-[60vh] flex items-center justify-center overflow-hidden rounded-3xl mb-12 animate-fade-in-up">
  <!-- Dynamic Background -->
  <div class="absolute inset-0 animate-gradient bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-800"></div>
  
  <!-- Background Elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-float" style="animation-delay: -1s;"></div>
    <div class="absolute top-20 left-20 w-32 h-32 bg-yellow-300/20 rounded-full blur-2xl animate-sparkle"></div>
    <div class="absolute bottom-32 right-32 w-24 h-24 bg-pink-300/20 rounded-full blur-2xl animate-sparkle" style="animation-delay: -0.5s;"></div>
  </div>
  
  <!-- Content -->
  <div class="relative z-10 text-center px-6 py-16">
    <!-- Status Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 text-white text-sm font-medium mb-6">
      <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
      {{ __('Successfully Signed Out') }}
    </div>
    
    <!-- Main Heading -->
    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
      {{ __('See You Soon!') }}
    </h1>
    
    <!-- Subheading -->
    <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto leading-relaxed">
      {{ __('Thank you for visiting. Your session has been securely ended.') }}
    </p>
    
    <!-- Simple Message -->
    <div class="flex justify-center items-center">
      <div class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 text-white">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
        </svg>
        {{ __('Have a great day!') }}
      </div>
    </div>
  </div>
</div>

<!-- Feature Cards -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in-up" style="animation-delay: 0.3s;">
  <!-- Welcome Back Card -->
  <div class="lg:col-span-2 group">
    <div class="relative bg-white rounded-2xl shadow-sm border border-gray-100 p-8 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
      <!-- Card Icon -->
      <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
        </svg>
      </div>
      
      <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ __('Session Ended') }}</h2>
      <p class="text-gray-600 mb-6 leading-relaxed">
        {{ __('Your session has been securely ended. All your data remains safe and you can come back anytime to continue working on your projects.') }}
      </p>
      
      <div class="flex items-center gap-2 text-green-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span class="font-medium">{{ __('Logout Successful') }}</span>
      </div>
    </div>
  </div>
  
  <!-- Quick Tip Card -->
  <div class="group">
    <div class="relative bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 border border-purple-100 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 overflow-hidden">
      <!-- Background decoration -->
      <div class="absolute -top-6 -right-6 w-20 h-20 bg-gradient-to-br from-purple-400/20 to-blue-400/20 rounded-full blur-xl"></div>
      
      <div class="relative z-10">
        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
          </svg>
        </div>
        
        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ __('Security Notice') }}</h3>
        <p class="text-gray-700 text-sm leading-relaxed mb-4">
          {{ __('For your security, always remember to log out from shared computers. Your portfolio data is protected and will be available when you return.') }}
        </p>
        
        <div class="flex items-center gap-2 text-purple-600">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
          </svg>
          <span class="text-xs font-medium">{{ __('Data Protected') }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer Message -->
<div class="mt-16 text-center animate-fade-in-up" style="animation-delay: 0.6s;">
  <div class="inline-flex items-center gap-2 px-6 py-3 bg-gray-50 rounded-full border border-gray-200">
    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
    </svg>
    <span class="text-gray-600 font-medium">{{ __('Thanks for using our portfolio platform') }}</span>
  </div>
</div>
@endsection
