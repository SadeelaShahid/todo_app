<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #4a6fa5; }
        .btn-primary { background-color: #4a6fa5; border-color: #4a6fa5; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark px-3 mb-4">
        <span class="navbar-brand">To-Do App</span>
        <div>
            <a href="/tasks" class="text-white me-3">Home</a>
            <a href="#" class="text-white">About</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="text-center mb-1">My To-Do List</h2>
        <p class="text-center text-muted mb-4">Stay organized and get things done.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-4">
                <div class="card p-3 mb-4">
                    <h5>Add New Task</h5>
                    <form action="/tasks" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label>Task Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter task title" required>
                        </div>
                        <div class="mb-2">
                            <label>Task Description</label>
                            <textarea name="description" class="form-control" placeholder="Enter task description"></textarea>
                        </div>
                        <div class="mb-2">
                            <label>Due Date</label>
                            <input type="date" name="due_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Priority</label>
                            <select name="priority" class="form-select">
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                                <option value="Low">Low</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Task</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-3">
                    <h5>All Tasks</h5>
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tasks as $task)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $task->title }}</strong><br>
                                    <small>{{ $task->description }}</small>
                                </td>
                                <td>{{ $task->due_date }}</td>
                                <td>
                                    @if($task->priority == 'High')
                                        <span class="badge bg-danger">High</span>
                                    @elseif($task->priority == 'Medium')
                                        <span class="badge bg-warning text-dark">Medium</span>
                                    @else
                                        <span class="badge bg-success">Low</span>
                                    @endif
                                </td>
                                <td>
                                    @if($task->status == 'Pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-success">Completed</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Complete Button --}}
                                    <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="Completed">
                                        <button type="submit" class="btn btn-success btn-sm">✓</button>
                                    </form>
                                    {{-- Edit Button --}}
                                    <a href="/tasks/{{ $task->id }}/edit" class="btn btn-primary btn-sm">✏️</a>
                                    {{-- Delete Button --}}
                                    <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No tasks yet. Add one!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>