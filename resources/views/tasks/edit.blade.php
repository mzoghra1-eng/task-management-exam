<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

<h1>Edit Task</h1>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    Title:<br>
    <input type="text" name="title" value="{{ $task->title }}"><br><br>

    Description:<br>
    <textarea name="description">{{ $task->description }}</textarea><br><br>

    Status:
    <select name="status">
        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
    </select><br><br>

    User:
    <select name="user_id">
        @foreach($users as $user)
            <option value="{{ $user->id }}" {{ $task->user_id == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select><br><br>

    Category:
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br><br>

    <button>Update</button>
</form>

<br>
<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>