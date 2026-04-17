<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Questions</title>
    <link rel="stylesheet" href="{{ asset('css/user-style.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container">
            <h1>User Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="/adoption-history">Go Back</a></li>
                    <li><a href="/user/questions">My Questions</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>My Questions and Answers</h2>

        @if($questions->isEmpty())
            <p>You have not asked any questions yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Answer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $question)
                        <tr>
                            <td>{{ $question->question }}</td>
                            <td>
                                @if($question->answers)
                                    {{ $question->answers }}
                                @else
                                    Someone will answer your question ASAP.
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>
