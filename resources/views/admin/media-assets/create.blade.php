@extends('layouts.admin')

@section('title', 'Create License')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.licenses.store') }}">
        @include('admin.licenses.form')
    </form>
</div>
@endsection
