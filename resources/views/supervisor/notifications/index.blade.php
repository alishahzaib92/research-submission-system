@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Page Heading --}}
    <h3>Notifications</h3>

    {{-- Check if there are any notifications --}}
    @if($notifications->count())
        {{-- Table listing all notifications --}}
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Message</th>
                    <th>When</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop through each notification --}}
                @foreach($notifications as $n)
                    <tr>
                        {{-- Notification message and related link --}}
                        <td>
                            <a href="{{ $n->data['url'] ?? '#' }}">
                                <strong>{{ $n->data['title'] ?? 'New' }}</strong><br>
                                <small>{{ $n->data['student'] ?? '' }}</small>
                            </a>
                        </td>

                        {{-- Human-readable timestamp (e.g., 2 hours ago) --}}
                        <td>{{ $n->created_at->diffForHumans() }}</td>

                        {{-- Button to mark notification as read --}}
                        <td>
                            <form action="{{ route('supervisor.notifications.read', $n->id) }}" method="POST" style="display:inline-block;">
                                @csrf {{-- CSRF protection --}}
                                <button class="btn btn-sm btn-outline-primary">Mark read</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination links for notifications list --}}
        {{ $notifications->links() }}

    @else
        {{-- Message if there are no notifications --}}
        <div class="alert alert-info">No notifications</div>
    @endif
</div>
@endsection
