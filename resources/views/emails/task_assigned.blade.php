<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Assigned</title>
</head>
<body>
    <h2>Hello, {{ $task->assignedUser->name }} </h2>
    <p>{{ Auth::user()->name }} have assigned task to you</p>
    <h3>Here's the task information</h3>
    <b>Task Title : </b><p>{{ $task->title }}</p>
    <b>Task Notes : </b><p>{{ $task->notes }}</p>
</body>
</html>