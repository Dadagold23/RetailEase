@extends('layouts.admin')

@section('title', 'Create Store')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.stores.store') }}">
        @include('admin.stores.form')
    </form>
</div>
@endsection
