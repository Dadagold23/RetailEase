@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">User</th>
                <th class="p-3 text-left">Action</th>
                <th class="p-3 text-left">Module</th>
                <th class="p-3 text-left">Record ID</th>
                <th class="p-3 text-left">IP</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($auditLogs as $auditLog)
                <tr class="border-t">
                    <td class="p-3">{{ $auditLog->user->name ?? 'System' }}</td>
                    <td class="p-3">{{ ucfirst($auditLog->action) }}</td>
                    <td class="p-3">{{ $auditLog->module }}</td>
                    <td class="p-3">{{ $auditLog->record_id ?? 'N/A' }}</td>
                    <td class="p-3">{{ $auditLog->ip_address ?? 'N/A' }}</td>
                    <td class="p-3">{{ $auditLog->created_at->format('Y-m-d H:i:s') }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.audit-logs.show', $auditLog) }}" class="text-blue-600">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No audit logs found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $auditLogs->links() }}</div>
@endsection
