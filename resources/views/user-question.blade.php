<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Your Question</title>
    <link rel="stylesheet" href="{{ asset('css/user-question.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container">
            <h1>User Support</h1>
            
        </div>
    </header>

    <div class="container">
        <h2>Ask a Question</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('user.question.store') }}" method="POST">
            @csrf
            <div>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="question">Question:</label>
                <textarea id="question" name="question" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn">Submit</button>
        </form>

        <!-- New View Responses Button -->
        <div class="mt-3">
            <a href="/user/questions" class="btn">View Responses</a>
        </div>
    </div>

</body>
</html>
