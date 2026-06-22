@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')
        @include('admin.roles.form')
    </form>
</div>
@endsection

