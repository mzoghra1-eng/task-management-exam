<!DOCTYPE html>
<html>
<head>
    <title>Tasks</title>
</head>
<body>

<h1>Tasks</h1>

<a href="{{ route('tasks.create') }}">Add Task</a>
<a href="{{ route('tasks.trashed') }}">View Deleted</a>

<br><br>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Status</th>
        <th>User</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    @foreach($tasks as $task)
    <tr>
        <td>{{ $task->id }}</td>
        <td>{{ $task->title }}</td>
        <td>{{ $task->status }}</td>
        <td>{{ $task->user->name ?? '' }}</td>
        <td>{{ $task->category->name ?? '' }}</td>
        <td>
            <a href="{{ route('tasks.show', $task->id) }}">Show</a>
            <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button>Delete</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>