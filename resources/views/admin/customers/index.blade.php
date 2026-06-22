@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-semibold">Customers</h3>
    <a href="{{ route('admin.customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Customer</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Code</th>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Phone</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Points</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
                <tr class="border-t">
                    <td class="p-3">{{ $customer->customer_code }}</td>
                    <td class="p-3">{{ $customer->name }}</td>
                    <td class="p-3">{{ $customer->phone }}</td>
                    <td class="p-3">{{ $customer->email }}</td>
                    <td class="p-3">{{ $customer->loyalty_points }}</td>
                    <td class="p-3">{{ ucfirst($customer->status) }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.customers.show', $customer) }}" class="text-blue-600">View</a>
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="text-yellow-600">Edit</a>
                        <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No customers found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $customers->links() }}</div>
@endsection
