<!DOCTYPE html>
<html>
<head>
    <title>Deleted Tasks</title>
</head>
<body>

<h1>Deleted Tasks</h1>

<a href="{{ route('tasks.index') }}">Back</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Actions</th>
    </tr>

    @foreach($tasks as $task)
    <tr>
        <td>{{ $task->id }}</td>
        <td>{{ $task->title }}</td>
        <td>
            <form action="{{ route('tasks.restore', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PUT')
                <button>Restore</button>
            </form>

            <form action="{{ route('tasks.forceDelete', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button>Delete Forever</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>