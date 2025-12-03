@extends('layouts.app')

@section('body-class', 'dashboard-page')

@section('content')
<div class="dashboard">
    <h2>Search Results for "{{ $query }}"</h2>

    <!-- Projects Results -->
    <h3>Projects</h3>
    @forelse($projects as $project)
        <div class="project-card">
            <h4>{{ $project->title }}</h4>
            <p>{{ $project->description }}</p>
            <p><strong>Technologies:</strong> {{ $project->technology_tags }}</p>
            <p><strong>Owner:</strong> {{ $project->user->name }}</p>
            @if($project->image)
                <img src="{{ asset($project->image) }}" alt="Project Image">
            @endif
            @if($project->github_link)
                <a href="{{ $project->github_link }}" target="_blank">GitHub</a>
            @endif
            @if($project->live_demo_link)
                <a href="{{ $project->live_demo_link }}" target="_blank">Live Demo</a>
            @endif
        </div>
    @empty
        <p>No projects found.</p>
    @endforelse

    <!-- Blogs Results -->
    <h3>Blogs</h3>
    @forelse($blogs as $blog)
        <div class="blog-card">
            <h4>{{ $blog->title }}</h4>
            <p>{{ \Illuminate\Support\Str::limit($blog->content, 150) }}</p>
            <p><strong>Category:</strong> {{ $blog->category }}</p>
            <p><strong>Author:</strong> {{ $blog->user->name }}</p>
            @if($blog->image)
                <img src="{{ asset($blog->image) }}" alt="Blog Image">
            @endif
            @if($blog->external_link)
                <a href="{{ $blog->external_link }}" target="_blank">Read More</a>
            @endif
        </div>
    @empty
        <p>No blogs found.</p>
    @endforelse
    <!-- Users -->
    <div class="users-section">
        <h3>Users / Public Profiles</h3>
        @if($users->count() > 0)
            @foreach($users as $user)
                <div class="user-card">
                    <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Profile Picture" class="avatar">
                    <p><strong>Name:</strong> <a href="{{ route('profile.public', $user->id) }}">{{ $user->name }}</a></p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                </div>
            @endforeach
            {{-- Projects --}}
            <div style="margin-top:12px;">
            <h4 style="margin:8px 0;">Projects ({{ $user->projects_count ?? $user->projects->count() }})</h4>

            @if(($user->projects ?? collect())->isNotEmpty())
                <ul style="margin:0 0 8px 18px;">
                @foreach($user->projects as $project)
                    <li>
                    @if(Route::has('projects.show'))
                        <a href="{{ route('projects.show', $project->id) }}">{{ $project->title }}</a>
                    @else
                        {{ $project->title }}
                    @endif
                    @if(!empty($project->created_at))
                        <small> — {{ $project->created_at->format('d M Y') }}</small>
                    @endif
                    </li>
                @endforeach
                </ul>

                @if(($user->projects_count ?? 0) > 3 && Route::has('profile.public'))
                <a href="{{ route('profile.public', $user) }}">View all projects →</a>
                @endif
            @else
                <p style="margin:0;color:#666;">No projects found.</p>
            @endif
            </div>

            {{-- Blogs --}}
            <div style="margin-top:12px;">
            <h4 style="margin:8px 0;">Blogs ({{ $user->blogs_count ?? $user->blogs->count() }})</h4>

            @if(($user->blogs ?? collect())->isNotEmpty())
                <ul style="margin:0 0 8px 18px;">
                @foreach($user->blogs as $blog)
                    <li>
                    @if(Route::has('blogs.show'))
                        <a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->title }}</a>
                    @else
                        {{ $blog->title }}
                    @endif
                    @if(!empty($blog->created_at))
                        <small> — {{ $blog->created_at->format('d M Y') }}</small>
                    @endif
                    </li>
                @endforeach
                </ul>

                @if(($user->blogs_count ?? 0) > 3 && Route::has('profile.public'))
                <a href="{{ route('profile.public', $user) }}">View all blogs →</a>
                @endif
            @else
                <p style="margin:0;color:#666;">No blogs found.</p>
            @endif
            </div>
        </div>
        
        @else
            <p>No users found.</p>
        @endif
    </div>
</div>
@endsection
