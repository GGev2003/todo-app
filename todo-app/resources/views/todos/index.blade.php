{{-- I read the instructions --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do App</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 40px 16px;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        h1 {
            font-size: 2rem;
            color: #1a1a2e;
            margin-bottom: 24px;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .form-row {
            display: flex;
            gap: 10px;
        }

        input[type="text"] {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus {
            border-color: #6366f1;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-primary {
            background: #6366f1;
            color: white;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-success {
            background: #10b981;
            color: white;
            padding: 6px 12px;
            font-size: 0.8rem;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            padding: 6px 12px;
            font-size: 0.8rem;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.9rem;
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .error-msg {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 6px;
        }

        .todo-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .todo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            background: #ffffff;
            transition: border-color 0.2s;
        }

        .todo-item.completed {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .todo-title {
            font-size: 1rem;
            color: #1a1a2e;
            flex: 1;
        }

        .todo-item.completed .todo-title {
            text-decoration: line-through;
            color: #94a3b8;
        }

        .todo-actions {
            display: flex;
            gap: 8px;
            margin-left: 12px;
        }

        .badge {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 20px;
            margin-left: 10px;
        }

        .badge-done {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .empty-state {
            text-align: center;
            color: #94a3b8;
            padding: 32px 0;
            font-size: 0.95rem;
        }

        .stats {
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📝 My To-Do List</h1>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    {{-- Add new todo form --}}
    <div class="card">
        <form action="{{ route('todos.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <input
                    type="text"
                    name="title"
                    placeholder="What do you need to do?"
                    value="{{ old('title') }}"
                    autofocus
                >
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
            @error('title')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </form>
    </div>

    {{-- Stats --}}
    @if($todos->count() > 0)
        <p class="stats">
            {{ $todos->where('is_completed', true)->count() }} of {{ $todos->count() }} completed
        </p>
    @endif

    {{-- Todo list --}}
    <div class="todo-list">
        @forelse($todos as $todo)
            <div class="todo-item {{ $todo->is_completed ? 'completed' : '' }}">
                <span class="todo-title">
                    {{ $todo->title }}
                    <span class="badge {{ $todo->is_completed ? 'badge-done' : 'badge-pending' }}">
                        {{ $todo->is_completed ? 'Done' : 'Pending' }}
                    </span>
                </span>

                <div class="todo-actions">
                    {{-- Toggle complete --}}
                    <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">
                            {{ $todo->is_completed ? 'Undo' : 'Done' }}
                        </button>
                    </form>

                    {{-- Delete --}}
                    <form action="{{ route('todos.destroy', $todo) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Delete this item?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                No to-do items yet. Add one above! ☝️
            </div>
        @endforelse
    </div>
</div>

</body>
</html>
