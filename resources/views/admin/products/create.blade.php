@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')
<x-admin.page-header
    title="Create Product"
    subtitle="Add a new product to your RetailEase catalog."
/>

<x-admin.card title="Product Details" subtitle="Enter product information, pricing, stock, and category mapping.">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @include('admin.products.form')
    </form>
</x-admin.card>
@endsection
