<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Questions</title>
    <link rel="stylesheet" href="{{ asset('css/admin-style1.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="/admin/users">GO Back</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>Questions from Users</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $question)
                    <tr>
                        <td>{{ $question->id }}</td>
                        <td>{{ $question->username }}</td>
                        <td>{{ $question->question }}</td>
                        <td>
                            <form action="{{ route('admin.questions.answer', $question->id) }}" method="POST">
                                @csrf
                                <textarea name="answers" rows="2" cols="30">{{ $question->answers }}</textarea>
                        </td>
                        <td>
                                <button type="submit" class="btn btn-primary">Save Answer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
