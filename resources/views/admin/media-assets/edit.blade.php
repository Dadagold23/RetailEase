@extends('layouts.admin')

@section('title', 'Edit License')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.licenses.update', $license) }}">
        @csrf
        @method('PUT')
        @include('admin.licenses.form')
    </form>
</div>
@endsection
