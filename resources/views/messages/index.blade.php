<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Messages</title>
    <style>
        /* Basic Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Body Styling */
body {
  font-family: 'Arial', sans-serif;
  background-color: #f3e5f5; /* Light purple background */
  color: #4a148c; /* Deep purple text */
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  padding: 20px;
}

/* Container Styling */
.messages-container {
  background-color: #ffffff; /* White background */
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 600px;
}

/* Heading Styling */
.messages-container h1 {
  text-align: center;
  color: #6a1b9a; /* Purple heading */
  margin-bottom: 20px;
  font-size: 24px;
}

/* Message Box Styling */
.message {
  background-color: #ede7f6; /* Lighter purple */
  border-left: 5px solid #6a1b9a; /* Purple border */
  padding: 15px;
  margin-bottom: 15px;
  border-radius: 8px;
}

.message p {
  margin: 5px 0;
  font-size: 16px;
}

/* Button and Link Styling */
.messages-container a {
  display: inline-block;
  text-decoration: none;
  background-color: #6a1b9a; /* Purple button */
  color: #ffffff;
  padding: 10px 15px;
  border-radius: 5px;
  text-align: center;
  margin-top: 20px;
  transition: background-color 0.3s ease;
}

.messages-container a:hover {
  background-color: #8e24aa; /* Darker purple on hover */
}

        </style>
    
</head>
<body>
    <div class="messages-container">
    <h1>Your messages</h1>
        

        <!-- Display messages -->
        @if($messages->isNotEmpty())
            <ul>
                @foreach($messages as $message)
                <div class="message">
                        <p><strong>Username:</strong> {{ $message->username }}</p>
                        <p><strong>Message:</strong> {{ $message->user_msg }}</p>
                        <p><strong>Admin Reply:</strong> {{ $message->admin_msg ?? 'No reply yet.' }}</p>
                   
                </div>
                @endforeach
            </ul>
        @else
            <p>No messages found.</p>
        @endif

        <!-- Link to go back -->
        <!-- <a href="{{ route('messages.create') }}">Back to Check Replies</a> -->
    </div>
</body>
</html>