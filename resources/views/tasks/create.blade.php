<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
</head>
<body>

<h1>Add Task</h1>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    Title: <br>
    <input type="text" name="title"><br><br>

    Description: <br>
    <textarea name="description"></textarea><br><br>

    Status:
    <select name="status">
        <option value="pending">Pending</option>
        <option value="completed">Completed</option>
    </select><br><br>

    User:
    <select name="user_id">
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select><br><br>

    Category:
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select><br><br>

    <button>Save</button>
</form>

<br>
<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>