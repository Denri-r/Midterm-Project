@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Projects</h1>
    <a class="btn btn-primary" href="{{ route('projects.create') }}">Add Project</a>
  </div>

  @if ($projects->isEmpty())
    <div class="alert alert-info">No projects yet. Add your first one!</div>
  @else
    <div class="row g-3">
      @foreach ($projects as $project)
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">{{ $project->name }}</h5>
              @if ($project->description)
                <p class="card-text">{{ Str::limit($project->description, 120) }}</p>
              @endif
              @if ($project->url)
                <a href="{{ $project->url }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
@endsection
