@extends('layouts.app')


@section('content')

    <div class="profile-public">
        <h2>{{ $user->name }}'s Public Profile</h2>

        <div class="profile-info">
            <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Profile Picture" class="avatar">
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>About:</strong> {{ $user->bio }}</p>
            <p><strong>Skills:</strong> {{ $user->skills }}</p>
            <p><strong>Experience:</strong> {{ $user->experience }}</p>
        </div>

        <div class="project-card">
            <h3>{{ $user->name }}'s Projects</h3>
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
        </div>
        <div class="blog-card">
            <h3>{{ $user->name }}'s Blogs</h3>
            @if(isset($blogs) && $blogs->count() > 0)
                @foreach($blogs as $blog)
                    <div class="blog-card">
                        <h4>{{ $blog->title }}</h4>
                        <p>{{ $blog->content }}</p>
                        <p><strong>Category:</strong> {{ $blog->category ?? 'N/A' }}</p>

                        @if(!empty($blog->image))
                            <img src="{{ asset( 'storage/'. $blog->image) }}" alt="Blog Image">
                        @endif

                        @if(!empty($blog->external_link))
                            <a href="{{ $blog->external_link }}" target="_blank">External Link</a>
                        @endif
                    </div>
                @endforeach
            @else
                <p>No blogs found.</p>
            @endif
        </div>


    </div>
@endsection
