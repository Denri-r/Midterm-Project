@extends('layouts.portfolio')

@section('content')
  <!-- Gradient header -->
  <div class="relative overflow-hidden rounded-xl mb-6">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 opacity-90"></div>
    <div class="relative px-6 py-8 sm:px-8 sm:py-10 text-white">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-semibold">{{ __('Edit Project') }}</h1>
          <p class="text-white/80 text-sm mt-1">{{ __('Update details or replace the cover image') }}</p>
        </div>
        <a href="{{ route('projects.index') }}" class="inline-flex items-center px-3 py-2 bg-white/10 hover:bg-white/20 rounded-md text-sm text-white backdrop-blur transition">{{ __('Back to Projects') }}</a>
      </div>
    </div>
  </div>

  @if ($errors->any())
    <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800 ring-1 ring-red-200">
      <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data" class="bg-white shadow-sm ring-1 ring-black/5 rounded-xl">
    @csrf
    @method('PUT')

    <div class="p-6 space-y-6">
      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Name') }} <span class="text-red-600">*</span></label>
        <input type="text" name="name" value="{{ old('name', $project->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
        <textarea name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $project->description) }}</textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('URL') }}</label>
        <input type="url" name="url" value="{{ old('url', $project->url) }}" placeholder="https://example.com" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Cover Image') }}</label>
        @if ($project->cover_image)
          <div class="mb-2">
            <img src="{{ Storage::url($project->cover_image) }}" alt="Current cover image" class="h-40 w-full object-cover rounded-md">
          </div>
        @endif
        <input type="file" name="cover_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-900 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
        <p class="mt-1 text-xs text-gray-500">{{ __('Upload a new image to replace the existing one (optional).') }}</p>
      </div>
    </div>

    <div class="border-t px-6 py-4 flex justify-end gap-2 bg-white rounded-b-xl">
      <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2 rounded-md text-sm bg-gray-100 text-gray-800 hover:bg-gray-200">{{ __('Cancel') }}</a>
      <button type="submit" class="inline-flex items-center px-4 py-2 rounded-md text-sm bg-blue-600 text-white hover:bg-blue-700">{{ __('Update Project') }}</button>
    </div>
  </form>
@endsection
