@extends('layouts.admin')

@section('content')

<style>
    body {
        background-color: #000; 
        color: #fff; 
    }

    a {
        color: #1E90FF; 
    }

    table {
        color: #fff; 
        border-color: #fff; 
    }

    th, td {
        border: 1px solid #fff; 
    }

    
    a:hover {
        color: #ffcc00;
    }
    .delete-btn {
        background-color: red;
        color: #fff; 
        border: none;
        padding: 5px 10px;
        cursor: pointer;
        border-radius: 4px;
    }

    .delete-btn:hover {
        background-color: darkred;
    }
    
</style>
<h2>Manage Projects</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>User</th>
        <th>Actions</th>
    </tr>
    @foreach($projects as $project)
    <tr>
        <td>{{ $project->id }}</td>
        <td>{{ $project->title }}</td>
        <td>{{ $project->user->name }}</td>
        <td>
            <form action="{{ route('admin.projects.delete', $project->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn" >Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $projects->links() }}
@endsection
