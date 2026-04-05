<!DOCTYPE html>
<html>
<head>
    <title>Show Task</title>
</head>
<body>

<h1>Task Details</h1>

<p>Title: {{ $task->title }}</p>
<p>Description: {{ $task->description }}</p>
<p>Status: {{ $task->status }}</p>
<p>User: {{ $task->user->name ?? '' }}</p>
<p>Category: {{ $task->category->name ?? '' }}</p>

<a href="{{ route('tasks.index') }}">Back</a>

</body>
</html>