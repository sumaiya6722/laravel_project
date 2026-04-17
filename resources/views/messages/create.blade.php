<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send a Message</title>
    <link rel="stylesheet" href="{{ asset('css/petcare.css') }}">
</head>
<body>
    <div class="form-container">
        <h1>Send a Message</h1>

        <!-- Display success message -->
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <form id="message-form" action="{{ route('messages.store') }}" method="post">
            @csrf
            <!-- Username -->
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>

            <!-- User Message -->
            <label for="user_msg">Your Message:</label>
            <textarea id="user_msg" name="user_msg" rows="4" placeholder="Type your message here" required></textarea>

            <!-- Submit Button -->
            <button type="submit">Send Message</button>
        </form>

        <div class="check-messages-link">
            <p>Already sent query to the admin?</p>
            <a href="{{ route('messages.index') }}">check the reply </a>
        </div>


</body>
</html>