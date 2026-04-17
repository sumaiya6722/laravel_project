@extends('layouts.admin')

@section('content')
    <div style="padding: 20px;">
        <h1>Applications</h1>

        <!-- Display Notification Bar -->
        @if(session('notificationType'))
            <div class="notification-bar {{ session('notificationType') }}">
                <p>{{ session('notificationMessage') }}</p>
                <button onclick="this.parentElement.style.display='none';">×</button>
            </div>
        @endif

        <!-- Applications Table -->
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>userID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $application)
                    <tr>
                        <td>{{ $application->userid }}</td>
                        <td>{{ $application->name }}</td>
                        <td>{{ $application->username }}</td>
                        <td>{{ $application->email }}</td>
                        <td>{{ $application->phone }}</td>
                        <td style="color: 
                            {{ $application->status == 'pending' ? 'orange' : '' }}
                            {{ $application->status == 'approved' ? 'green' : '' }}
                            {{ $application->status == 'rejected' ? 'red' : '' }};">
                            {{ ucfirst($application->status) }}
                        </td>
                        <td>
                            <!-- resources/views/admin/applications.blade.php -->
<form action="{{ route('admin.updateStatus', $application->userid) }}" method="POST">
    @csrf
    <select name="status" required>
        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ $application->status == 'approved' ? 'selected' : '' }}>Approved</option>
        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
    </select>
    <button type="submit">Update</button>
</form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center;">No applications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection