@extends('layouts.admin')

@section('title', 'Edit Tenant')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.tenants.update', $tenant) }}">
        @csrf
        @method('PUT')
        @include('admin.tenants.form')
    </form>
</div>
@endsection
