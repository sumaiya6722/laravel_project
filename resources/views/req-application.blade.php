<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form</title>
    <link rel="stylesheet" href="{{ asset('css/reqapp.css') }}">
    <script>
        function redirectToSuccessPage(event) {
            event.preventDefault(); // Prevent the default form submission behavior
            window.location.href = "/adoption-success"; // Redirect to the success page
        }
    </script>
</head>
<body>
    <div class="form-container">
        <h1>Application Form</h1>
        <!--<form id="application-form" onsubmit="redirectToSuccessPage(event)">-->
        <form id="application-form" action='req_app' method="POST">
            @csrf
            <!-- Full Name -->
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            
            <!-- Username -->
            <label for="username">Username:</label>
            <input type="varchar" id="username" name="username" placeholder="Enter your username" required>

            <!-- NID -->
            <label for="NID">NID:</label>
            <input type="int" id="NID" name="NID" placeholder="Enter your NID number" required>

            <!-- Email -->
            <label for="email">Email Address:</label>
            <input type="varchar" id="email" name="email" placeholder="Enter your email" required>

            <!-- Phone Number -->
            <label for="phone">Phone Number:</label>
            <input type="int" id="phone" name="phone" placeholder="Enter your phone number" required>
            
            <!-- Age -->
            <label for="age">Age:</label>
            <input type="int" id="age" name="age" placeholder="Enter your age" required>

            <!-- Date of Birth -->
            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" required>

            <!-- Passport number -->
            <label for="passport">Passport Number:</label>
            <input type="int" id="passport" name="passport" placeholder="Enter your passport number" required>

            <!-- Gender -->
            <label for="gender">Gender:</label>
            <input type="text" id="gender" name="gender" placeholder="Enter your gender" required>

            <!-- Pet ID -->
            <label for="petid">PetID:</label>
            <input type="int" id="petid" name="petid" placeholder="Enter the PetID number" required>

            <!-- Address -->
            <label for="address">Address:</label>
            <textarea id="varchar" name="address" rows="2" placeholder="Enter your address" required></textarea>

            <!-- Submit Button -->
            <button type="submit" class="submit-button">Submit Application</button>
        </form>
    </div>
</body>
</html>
