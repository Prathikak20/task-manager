<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
{
   $request->validate([
    'title' => 'required|min:3|unique:tasks,title',
    'priority' => 'required|in:Low,Medium,High',
]);


Task::create([
    'title' => $request->title,
    'priority' => $request->priority,
    'status' => 'Pending',
]);
Task::create([
    'title' => $request->title,
    'priority' => $request->priority,
    'status' => 'Pending',
]);


    return redirect('/tasks');
}


    public function destroy($id)
    {
        Task::find($id)->delete();
        return redirect('/tasks');
    }
    public function complete($id)
{
    $task = Task::find($id);
    $task->status = 'Completed';
    $task->save();

    return redirect('/tasks');
}
public function edit($id)
{
    $task = Task::find($id);
    return view('tasks.edit', compact('task'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|min:3'
    ]);

    $task = Task::find($id);
    $task->title = $request->title;
    $task->save();

    return redirect('/tasks');
}


}
