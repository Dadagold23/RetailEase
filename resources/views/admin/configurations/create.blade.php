@extends('layouts.admin')

@section('title', 'Create Device')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.devices.store') }}">
        @include('admin.devices.form')
    </form>
</div>
@endsection
