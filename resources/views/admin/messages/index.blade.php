<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages</title>
    <link rel="stylesheet" href="{{ asset('css/msg.css') }}">
</head>
<body>
    <h1>Unanswered Questions</h1>
    <ul>
        @forelse ($messages as $message)
            <li>
                <strong>{{ $message->username }}:</strong> {{ $message->user_msg }}
                <form action="{{ route('admin.messages.reply', $message->userid) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <textarea name="admin_msg" placeholder="Write your reply" required></textarea>
                    <button type="submit">Reply</button>
                </form>
            </li>
        @empty
            <p>No unanswered questions found.</p>
        @endforelse
    </ul>
</body>
</html>
