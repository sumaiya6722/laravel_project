<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        /* Add custom CSS here */
    </style>
</head>
<body>
    <div class="admin-sidebar">
        <!-- Admin sidebar content, navigation, etc. -->
    </div>

    <div class="admin-content">
        @yield('content') <!-- This will render the content from your views -->
    </div>
</body>
</html>