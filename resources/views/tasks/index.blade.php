<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

<style>
/* Page */
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #a6c0df;
    padding: 30px;
}

/* Heading */
h1 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

/* Top bar */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

/* Add task form */
.add-form {
    display: flex;
    gap: 10px;
}

.add-form input,
.add-form select {
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid #09050a;
    font-size: 15px;
}

.add-form button {
    padding: 10px 18px;
    background-color: #8e57db;
    color: white;
    border-radius: 6px;
     border: 1px solid #09050a;
    cursor: pointer;
}

.add-form button:hover {
    background-color: #a586b0;
}


/* Form container */
form {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
    margin-bottom: 25px;
}

/* Input field */
input[type="text"] {
    padding: 10px 14px;
    width: 280px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
    outline: none;
}

input[type="text"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0,123,255,0.15);
}

/* Dropdown */
select {
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
    cursor: pointer;
    background-color: white;
}

select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0,123,255,0.15);
}



form button:hover {
    background-color: #0b5ed7;
}


/* Search */
.search-box input {
    width: 260px;
    padding: 10px 15px;
    border-radius: 25px;
    border: 1px solid #ccc;
    font-size: 15px;
    outline: none;
}

.search-box input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13,110,253,0.15);
}

/* Table */
.task-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.task-table th {
    background: #c12aa0;
    color: white;
    padding: 14px;
    text-transform: uppercase;
    font-size: 13px;
}

.task-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eaeaea;
}

.task-table tr:nth-child(even) {
    background: #f9fafc;
}

.task-table tr:hover {
    background: #eef4ff;
}

/* Priority */
.priority-low { color: green; font-weight: bold; }
.priority-medium { color: orange; font-weight: bold; }
.priority-high { color: red; font-weight: bold; }

/* Status */
.status.pending { color: orange; font-weight: bold; }
.status.completed { color: green; font-weight: bold; }

/* Buttons */
.edit-btn {
    background: #0d6efd;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
}

.complete-btn {
    background: #198754;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
    border: none;
}

.delete-btn {
    background: #dc3545;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
    border: none;
}

form {
    display: inline;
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

<!-- Top bar -->
<div class="top-bar">

    <!-- Add Task -->
    <form action="/tasks" method="POST" class="add-form">
        @csrf
        <input type="text" name="title" placeholder="Enter task" required>

        <select name="priority" required>
            <option value="Low">Low</option>
            <option value="Medium" selected>Medium</option>
            <option value="High">High</option>
        </select>

        <button type="submit" id="addBtn">Add Task</button>

    </form>

    <!-- Search -->
    <div class="search-box">
        <input 
            type="text" 
            id="searchInput" 
            placeholder="Search tasks..."
            onkeyup="filterTasks()"
        >
    </div>

</div>

@if($tasks->count() > 0)

<table class="task-table">
    <thead>
        <tr>
            <th>Task</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>

            <td class="priority-{{ strtolower($task->priority) }}">
                {{ $task->priority }}
            </td>

            <td class="status {{ strtolower($task->status) }}">
                {{ $task->status }}
            </td>

            <td>
                <a href="/tasks/{{ $task->id }}/edit" class="edit-btn">Edit</a>

                @if($task->status !== 'Completed')
                <form method="POST" action="/tasks/{{ $task->id }}/complete">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="complete-btn">Complete</button>
                </form>
                @endif

                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@else
<p>No tasks found.</p>
@endif

<script>
function filterTasks() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll(".task-table tbody tr");

    rows.forEach(row => {
        let taskName = row.cells[0].innerText.toLowerCase();
        row.style.display = taskName.includes(input) ? "" : "none";
    });
}
</script>
<script>
document.querySelector('.add-form').addEventListener('submit', function () {
    document.getElementById('addBtn').disabled = true;
    document.getElementById('addBtn').innerText = 'Adding...';
});
</script>


</body>
</html>
