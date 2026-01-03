<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        padding: 40px;
    }

    h1 {
        color: #333;
    }

    form {
        margin-bottom: 20px;
    }

    input[type="text"] {
        padding: 8px;
        width: 250px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        background-color: #007bff;
        color: white;
        cursor: pointer;
    }

    button:hover {
        background-color: #0056b3;
    }

    ul {
        list-style: none;
        padding: 0;
    }

    li {
        background: white;
        padding: 12px;
        margin-bottom: 10px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    a {
        text-decoration: none;
        color: #28a745;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    .delete-btn {
        background-color: #dc3545;
    }

    .delete-btn:hover {
        background-color: #b52a37;
    }

    .complete-btn {
        background-color: #28a745;
    }

    .complete-btn:hover {
        background-color: #1e7e34;
    }

    .status {
        font-weight: bold;
    }

    .pending {
        color: orange;
    }

    .completed {
        color: green;
    }


.priority-low { color: green; }
.priority-medium { color: orange; }
.priority-high { color: red; }

.edit-btn {
    background-color: #0d6efd; 
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    margin-right: 6px;
    display: inline-block;
}

.edit-btn:hover {
    background-color: #0b5ed7;
}


/* Priority dropdown styling */
select[name="priority"] {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
    cursor: pointer;
    background-color: #fff;
}


select[name="priority"] option[value="Low"] {
    color: green;
}

select[name="priority"] option[value="Medium"] {
    color: orange;
}

select[name="priority"] option[value="High"] {
    color: red;
}
form input,
form select,
form button {
    margin-right: 8px;
}


</style>

</head>
<body>

<h1>Task List</h1>
@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<!-- Add Task Form -->
<form action="/tasks" method="POST">
    @csrf

    <input type="text" name="title" placeholder="Enter task" required>

    <select name="priority" required>
        <option value="Low">Low</option>
        <option value="Medium" selected>Medium</option>
        <option value="High">High</option>
    </select>
<button type="submit">
    Add Task
</button>


</form>


<hr>

@if($tasks->count() > 0)
    <ul>
        @foreach($tasks as $task)
        
<li>
 <strong>{{ $task->title }}</strong>

<span class="priority-{{ strtolower($task->priority) }}">
    | Priority: {{ $task->priority }}
</span>

— <span class="status {{ strtolower($task->status) }}">
    {{ $task->status }}
</span>

   <a href="/tasks/{{ $task->id }}/edit" class="edit-btn">Edit</a>



    @if($task->status !== 'Completed')
        <form method="POST" action="/tasks/{{ $task->id }}/complete" style="display:inline;">
            @csrf
            @method('PATCH')
           <button type="submit" class="complete-btn">Mark Complete</button>

        </form>
    @endif

    <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">
        @csrf
        @method('DELETE')
<button type="submit" class="delete-btn">Delete</button>

    </form>
</li>


        @endforeach
    </ul>
@else
    <p>No tasks found.</p>
@endif

</body>
</html>
