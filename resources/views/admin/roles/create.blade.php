@extends('layouts.admin')

@section('title', 'Create Role')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.roles.store') }}">
        @include('admin.roles.form')
    </form>
</div>
@endsection
