<x-app-layout>
    <x-slot name="header">
        <div class="relative overflow-hidden rounded-xl">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 opacity-90"></div>
            <div class="relative px-6 py-8 sm:px-8 sm:py-10 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-semibold">{{ __('Portfolio Dashboard') }}</h2>
                        <p class="text-white/80 text-sm mt-1">{{ __('Manage your projects and showcase your work.') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center px-3 py-2 bg-white/10 hover:bg-white/20 rounded-md text-sm text-white backdrop-blur transition">{{ __('View Projects') }}</a>
                        <a href="{{ route('projects.create') }}" class="inline-flex items-center px-3 py-2 bg-white text-blue-700 hover:bg-gray-100 rounded-md text-sm transition">{{ __('Add Project') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Quick stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-stretch">
                <div class="bg-white/80 backdrop-blur shadow-sm ring-1 ring-black/5 rounded-xl p-6 h-full">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-lg bg-blue-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5a2 2 0 0 0-2 2v14l4-4h12a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z"/></svg>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Total Projects') }}</div>
                            <div class="text-2xl font-semibold text-gray-900">{{ $projectCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white/80 backdrop-blur shadow-sm ring-1 ring-black/5 rounded-xl p-6 h-full">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-lg bg-violet-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-violet-600" viewBox="0 0 24 24" fill="currentColor"><path d="M3 6a3 3 0 0 1 3-3h2v6H6a3 3 0 0 1-3-3Zm5 9H6a3 3 0 1 0 0 6h2v-6Zm2 6h5a3 3 0 0 0 3-3v-3H10v6Zm10-9V9a3 3 0 0 0-3-3h-5v6h8Z"/></svg>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Added This Month') }}</div>
                            <div class="text-2xl font-semibold text-gray-900">{{ $projectMonthCount ?? 0 }}</div>
                        </div>
                    </div>
                </div>
                <div class="bg-white/80 backdrop-blur shadow-sm ring-1 ring-black/5 rounded-xl p-6 h-full">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-lg bg-emerald-50 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2ZM7 12l3 3 7-7-1.414-1.414L10 12.172 8.414 10.586 7 12Z"/></svg>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Account') }}</div>
                            <div class="text-2xl font-semibold text-gray-900">{{ __('Active') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile and quick actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white shadow-sm ring-1 ring-black/5 rounded-xl p-6 lg:col-span-2">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center text-xl font-semibold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-600">{{ Auth::user()->email }}</div>
                            <div class="text-xs text-gray-400 mt-1">{{ __('Member since') }} {{ optional(Auth::user()->created_at)->format('M d, Y') }}</div>
                        </div>
                    </div>
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <a href="{{ route('projects.create') }}" class="flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                            <span>+ {{ __('New Project') }}</span>
                        </a>
                        <a href="{{ route('projects.index') }}" class="flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gray-100 text-gray-800 hover:bg-gray-200 transition">
                            <span>{{ __('View All Projects') }}</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-white text-gray-800 ring-1 ring-black/10 hover:bg-gray-50 transition">
                            <span>{{ __('Edit Profile') }}</span>
                        </a>
                    </div>
                </div>
                <div class="bg-white shadow-sm ring-1 ring-black/5 rounded-xl p-6">
                    <h3 class="text-sm font-medium text-gray-900">{{ __('Tips') }}</h3>
                    <ul class="mt-3 text-sm text-gray-600 space-y-2 list-disc list-inside">
                        <li>{{ __('Use high-quality cover images for better visual impact.') }}</li>
                        <li>{{ __('Add clear descriptions and links for each project.') }}</li>
                        <li>{{ __('Keep your portfolio updated with your latest work.') }}</li>
                    </ul>
                </div>
            </div>

            <!-- Recent projects -->
            <div class="bg-white shadow-sm ring-1 ring-black/5 rounded-xl">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Recent Projects') }}</h3>
                        <a href="{{ route('projects.index') }}" class="text-sm text-blue-600 hover:underline">{{ __('See all') }}</a>
                    </div>
                    @if (($projects ?? collect())->isEmpty())
                        <div class="text-center py-12 text-gray-500">
                            {{ __('No projects yet. Create your first project to showcase here.') }}
                            <div class="mt-4">
                                <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 rounded-md text-sm text-white hover:bg-blue-700">{{ __('Add Project') }}</a>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($projects as $project)
                                <div class="group border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                                    @if ($project->cover_image)
                                        <img src="{{ Storage::url($project->cover_image) }}" alt="Cover image for {{ $project->name }}" class="h-44 w-full object-cover">
                                    @else
                                        <div class="h-44 w-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">{{ __('No image') }}</div>
                                    @endif
                                    <div class="p-4">
                                        <div class="font-medium text-gray-900 truncate" title="{{ $project->name }}">{{ Str::limit($project->name, 60) }}</div>
                                        @php $domain = $project->url ? parse_url($project->url, PHP_URL_HOST) : null; @endphp
                                        <div class="text-sm text-gray-500 h-10 mt-1">{{ Str::limit($project->description ?? '', 100) }}</div>
                                        <div class="mt-3 flex items-center justify-between">
                                            @if ($project->url)
                                                <a href="{{ $project->url }}" target="_blank" class="text-sm text-blue-600 hover:underline">{{ __('Open') }}</a>
                                            @else
                                                <span class="text-sm text-gray-400">{{ __('No link') }}</span>
                                            @endif
                                            <span class="text-xs text-gray-400">{{ $domain ?: '—' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
