<!DOCTYPE html>
<html>
<head>
    <title>Simple Database Creator</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f5f5f5; }
        .box { background: white; padding: 25px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 2px 6px #ccc; }
        input, textarea { width: 100%; margin: 8px 0; padding: 10px; border-radius: 6px; border: 1px solid #ddd; }
        button { background: #2d89ef; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; }
        button:hover { background: #1d5ec2; }
        .alert { margin-top: 15px; padding: 10px; border-radius: 6px; }
        .success { background: #c8f7c5; color: #2d6a4f; }
        .error { background: #f9c0c0; color: #9b2226; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Create Database Table</h2>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('dbcreate.store') }}" method="POST">
            @csrf
            <label>Table Name:</label>
            <input type="text" name="table_name" placeholder="Example: users" required>

            <label>Fields (comma separated):</label>
            <input type="text" name="fields" placeholder="Example: name,email,phone" required>

            <button type="submit">Create Table</button>
        </form>
    </div>
</body>
</html>
