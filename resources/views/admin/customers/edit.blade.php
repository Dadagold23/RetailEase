@extends('layouts.admin')

@section('title', 'Edit Device')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.devices.update', $device) }}">
        @csrf
        @method('PUT')
        @include('admin.devices.form')
    </form>
</div>
@endsection
