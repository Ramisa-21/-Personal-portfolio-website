@extends('layouts.app')

@section('content')
    <div class="dashboard">
        <h2>Search Results</h2>

        <div class="projects">
            @if($projects->isEmpty())
                <p>No projects found.</p>
            @else
                @foreach ($projects as $project)
                    <div class="project-card">
                        <h4>{{ $project->title }}</h4>
                        <p>{{ $project->description }}</p>
                        <p><strong>Technologies:</strong> {{ $project->technology_tags }}</p>
                        <img src="{{ asset('storage/'.$project->image) }}" alt="Project Image">
                        <a href="{{ $project->github_link }}" target="_blank">View on GitHub</a>
                        <a href="{{ $project->live_demo_link }}" target="_blank">Live Demo</a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
