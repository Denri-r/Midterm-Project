@extends('layouts.portfolio')

@section('content')
  <!-- Gradient header similar to dashboard -->
  <div class="relative overflow-hidden rounded-xl mb-6">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 opacity-90"></div>
    <div class="relative px-6 py-8 sm:px-8 sm:py-10 text-white">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-semibold">{{ __('Projects') }}</h1>
          <p class="text-white/80 text-sm mt-1">{{ $projects->count() }} {{ __('total') }}</p>
        </div>
        @auth
          <a href="{{ route('projects.create') }}" class="inline-flex items-center px-3 py-2 bg-white text-blue-700 hover:bg-gray-100 rounded-md text-sm transition">{{ __('Add Project') }}</a>
        @endauth
      </div>
    </div>
  </div>

  <!-- Content -->
  <div class="bg-white shadow-sm ring-1 ring-black/5 rounded-xl">
    <div class="p-6">
      @if ($projects->isEmpty())
        <div class="text-center py-12 text-gray-500">
          {{ __('No projects yet. Create your first project to showcase here.') }}
          <div class="mt-4">
            @auth
              <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 rounded-md text-sm text-white hover:bg-blue-700">{{ __('Add Project') }}</a>
            @endauth
          </div>
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          @foreach ($projects as $project)
            <div class="group border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
              @if ($project->cover_image)
                <img src="{{ Storage::url($project->cover_image) }}" alt="Cover image for {{ $project->name }}" class="h-44 w-full object-cover">
              @else
                <div class="h-44 w-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">{{ __('No image') }}</div>
              @endif
              <div class="p-4">
                <div class="font-medium text-gray-900 truncate" title="{{ $project->name }}">{{ Str::limit($project->name, 70) }}</div>
                @php $domain = $project->url ? parse_url($project->url, PHP_URL_HOST) : null; @endphp
                <div class="text-sm text-gray-500 h-12 mt-1">{{ Str::limit($project->description ?? '', 120) }}</div>
                <div class="mt-3 flex items-center justify-between">
                  @if ($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="text-sm text-blue-600 hover:underline">{{ __('Open') }}</a>
                  @else
                    <span class="text-sm text-gray-400">{{ __('No link') }}</span>
                  @endif
                  <span class="text-xs text-gray-400">{{ $domain ?: '—' }}</span>
                </div>
                @auth
                  <div class="mt-3 flex items-center gap-2">
                    <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center px-3 py-1.5 text-sm rounded-md bg-gray-100 text-gray-800 hover:bg-gray-200">{{ __('Edit') }}</a>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm rounded-md bg-red-50 text-red-600 hover:bg-red-100">{{ __('Delete') }}</button>
                    </form>
                  </div>
                @endauth
                <div class="mt-2 text-xs text-gray-400">{{ __('Added') }} {{ optional($project->created_at)->diffForHumans() }}</div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
@endsection
