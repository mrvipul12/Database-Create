<!DOCTYPE html>
<html>
<head>
    <title>Database Manager - Laravel</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 40px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        input { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 6px; }
        button { margin-top: 10px; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; }
        .create-btn { background: #007bff; color: white; }
        .create-btn:hover { background: #0056b3; }
        .delete-btn { background: #dc3545; color: white; }
        .delete-btn:hover { background: #a71d2a; }
        .alert { padding: 10px; border-radius: 6px; margin-top: 15px; text-align: center; }
        .success { background: #c6f6d5; color: #22543d; }
        .error { background: #fed7d7; color: #742a2a; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007bff; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Database Manager</h2>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('dbmanager.create') }}" method="POST">
            @csrf
            <label>Database Name:</label>
            <input type="text" name="database_name" placeholder="e.g. my_new_database" required>
            <button type="submit" class="create-btn">Create Database</button>
        </form>

        <h3 style="margin-top:30px;">📋 Existing Databases</h3>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Database Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($databases as $index => $db)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $db }}</td>
                        <td>
                            <form action="{{ route('dbmanager.delete', $db) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $db }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No databases found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
