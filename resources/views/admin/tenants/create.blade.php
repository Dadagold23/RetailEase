@extends('layouts.admin')

@section('title', 'Create Tenant')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.tenants.store') }}">
        @include('admin.tenants.form')
    </form>
</div>
@endsection
