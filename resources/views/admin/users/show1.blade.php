<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Details</title>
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
        <h2>User Details: {{ $user->uname }}</h2>

        <table>
            <tr>
                <th>Name</th>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $user->mail }}</td>
            </tr>
            <tr>
                <th>Username</th>
                <td>{{ $user->uname }}</td>
            </tr>
            <tr>
                <th>Birthdate</th>
                <td>{{ $user->bday }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $user->created_at }}</td>
            </tr>
            <tr>
                <th>Updated At</th>
                <td>{{ $user->updated_at }}</td>
            </tr>

            <!-- User Badge Section -->
            <tr>
                <th>Badge</th>
                <td>
                    @php
                        // Check if the user exists in the applications table
                        $badge = \App\Models\Application::where('username', $user->uname)->first() ? 'Savior' : 'None';
                    @endphp
                    <span class="badge {{ $badge == 'None' ? 'none' : '' }}">{{ $badge }}</span>
                </td>
            </tr>
        </table>

        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="margin-top:20px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete User</button>
        </form>
    </div>

</body>
</html>
