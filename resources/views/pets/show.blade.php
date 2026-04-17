<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Details</title>
    <link rel="stylesheet" href="{{ asset('css/petview.css') }}">
</head>

<body>
    <!-- Navbar -->
    <header class="navbar">
        <div class="container">
            <div class="navbar-left">
                <h1>Pet Details</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="/userhome">Home</a></li>
                    <li><a href="/caretips">Care Tips</a></li>
                    <li><a href="/contact">Contact</a></li>
                    <li><a href="/profile">Profile</a></li>
                    <li><a href="/logout">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Pet Details Section -->
    <section class="pet-details">
        <div class="container">
            <div class="pet-card">
                <div class="pet-image-container">
                    <img src="{{ $pet->photo ? asset('storage/' . $pet->photo) : asset('images/default-pet.png') }}" 
                         alt="{{ $pet->name }}" class="pet-image">
                </div>
                <div class="pet-info">
                    <h2 class="pet-name">{{ $pet->name }}</h2>
                    <ul class="pet-info-list">
                        <li><strong>Pet ID:</strong> {{ $pet->id }}</li>
                        <li><strong>Breed:</strong> {{ $pet->breed }}</li>
                        <li><strong>Age:</strong> {{ $pet->age }} years</li>
                        <li><strong>Size:</strong> {{ $pet->size }}</li>
                        <li><strong>Gender:</strong> {{ $pet->gender }}</li>
                        <li><strong>Health Status:</strong> {{ $pet->health_status }}</li>
                        <li><strong>Care Requirements:</strong> {{ $pet->care_requirements }}</li>
                        <li><strong>Adoption History:</strong> {{ ucfirst($pet->status) }}</li>
                        @if($pet->additional_notes)
                            <li><strong>Additional Notes:</strong> {{ $pet->additional_notes }}</li>
                        @endif
                    </ul>
                </div>
                <div class="buttons text-center">
                    <a href="/req_app" class="btn adopt-btn">Adopt This Pet</a>
                    <a href="/pets" class="btn back-btn">Back to All Pets</a>
                </div>
            </div>
        </div>
    </section>

</body>

</html>
