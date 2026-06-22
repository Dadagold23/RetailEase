@extends('layouts.admin')

@section('title', 'Edit Store')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.stores.update', $store) }}">
        @csrf
        @method('PUT')
        @include('admin.stores.form')
    </form>
</div>
@endsection
