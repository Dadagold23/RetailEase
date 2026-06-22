@extends('layouts.admin')

@section('title', 'Notifications')

@section('content')
<div class="mb-4 flex justify-end">
    <form method="POST" action="#">
        @csrf
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Mark All Read</button>
    </form>
</div>

<div class="bg-white rounded shadow">
    @forelse($notifications as $notification)
        <div class="p-4 border-b {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-medium">{{ $notification->data['message'] ?? 'Notification' }}</p>
                    <p class="text-sm text-gray-500">{{ $notification->created_at->format('Y-m-d H:i:s') }}</p>
                </div>

                @if(!$notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button class="bg-gray-200 px-3 py-1 rounded text-sm">Mark Read</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="p-6 text-center text-gray-500">No notifications found.</div>
    @endforelse
</div>

<div class="mt-4">
    {{ $notifications->links() }}
</div>
@endsection
