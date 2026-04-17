<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="{{ asset('css/index1.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container">
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="/admin/pets">Admin Home</a></li>
                    <!-- Add other admin links as needed -->
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- New Communicate with Adopters Button -->
        <div class="mb-4">
            <a href="/admin/questions" class="btn btn-primary">Communicate with Adopters</a>
        </div>

        <h2>All Users</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td><a href="{{ route('admin.users.show1', $user->id) }}">{{ $user->uname }}</a></td>
                        <td>
                            <!-- Change the Delete button to Show Details -->
                            <a href="{{ route('admin.users.show1', $user->id) }}" class="btn btn-primary">Show Details</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
