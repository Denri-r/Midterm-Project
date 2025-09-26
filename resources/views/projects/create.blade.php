@extends('layouts.app')

@section('content')
  <h1 class="h3 mb-3">Add Project</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('projects.store') }}" class="card p-3">
    @csrf

    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">URL</label>
      <input type="url" name="url" class="form-control" value="{{ old('url') }}" placeholder="https://example.com">
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">Save</button>
      <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
@endsection
