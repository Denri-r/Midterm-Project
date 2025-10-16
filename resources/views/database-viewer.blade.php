<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Viewer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">Database Contents</h1>
        
        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow-md mb-8 overflow-hidden">
            <div class="bg-blue-500 text-white px-6 py-3">
                <h2 class="text-xl font-semibold">Users Table ({{ $users->count() }} records)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">ID</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Name</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Email</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Facebook ID</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Avatar</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $user->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                @if($user->facebook_id)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                        {{ $user->facebook_id }}
                                    </span>
                                @else
                                    <span class="text-gray-400">None</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($user->avatar)
                                    <img src="{{ $user->avatar }}" alt="Avatar" class="w-8 h-8 rounded-full">
                                @else
                                    <span class="text-gray-400">None</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ Carbon\Carbon::parse($user->created_at)->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No users found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Projects Table -->
        <div class="bg-white rounded-lg shadow-md mb-8 overflow-hidden">
            <div class="bg-green-500 text-white px-6 py-3">
                <h2 class="text-xl font-semibold">Projects Table ({{ $projects->count() }} records)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">ID</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Name</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">User ID</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Description</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">URL</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-900">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($projects as $project)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $project->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $project->name }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-purple-100 text-purple-800">
                                    {{ $project->user_id ?: 'None' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ Str::limit($project->description ?? 'No description', 50) }}</td>
                            <td class="px-4 py-3">
                                @if($project->url)
                                    <a href="{{ $project->url }}" target="_blank" class="text-blue-600 hover:underline">
                                        {{ Str::limit($project->url, 30) }}
                                    </a>
                                @else
                                    <span class="text-gray-400">None</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ Carbon\Carbon::parse($project->created_at)->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No projects found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>