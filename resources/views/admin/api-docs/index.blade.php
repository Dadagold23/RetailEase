@extends('layouts.admin')

@section('title', 'API Documentation')

@section('content')
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Method</th>
                <th class="p-3 text-left">Endpoint</th>
                <th class="p-3 text-left">Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($docs as $doc)
                <tr class="border-t">
                    <td class="p-3">{{ $doc['method'] }}</td>
                    <td class="p-3"><code>{{ $doc['endpoint'] }}</code></td>
                    <td class="p-3">{{ $doc['description'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
